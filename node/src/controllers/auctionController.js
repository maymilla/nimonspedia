import pool from '../config/database.js';
import { getIO } from '../services/websocket.js';
import { sendPushNotification, createNotificationPayload } from '../services/push.js';

// Store auction timeouts for 15-second countdown
const auctionTimeouts = new Map();

// Get auctions list with pagination and search
export const getAuctions = async (req, res) => {
  try {
    const { status = 'active', search = '', page = 1, limit = 12 } = req.query;
    const offset = (parseInt(page) - 1) * parseInt(limit);

    let query = `
      SELECT 
        a.auction_id,
        a.product_id,
        p.product_name,
        p.main_image_path as product_image,
        s.store_id,
        s.store_name,
        a.current_price,
        a.starting_price,
        a.start_time,
        a.status,
        COUNT(DISTINCT ab.bidder_id) as bidders_count
      FROM Auctions a
      JOIN Product p ON a.product_id = p.product_id
      JOIN Store s ON p.store_id = s.store_id
      LEFT JOIN Auction_Bids ab ON a.auction_id = ab.auction_id
      WHERE a.status = $1
        AND p.deleted_at IS NULL
    `;

    const params = [status];

    if (search) {
      query += ` AND (p.product_name ILIKE $${params.length + 1} OR s.store_name ILIKE $${params.length + 1})`;
      params.push(`%${search}%`);
    }

    query += `
      GROUP BY a.auction_id, p.product_id, p.product_name, p.main_image_path, s.store_id, s.store_name
      ORDER BY 
        CASE 
          WHEN a.status = 'scheduled' THEN a.start_time 
          ELSE a.created_at 
        END ASC
      LIMIT $${params.length + 1} OFFSET $${params.length + 2}
    `;

    params.push(parseInt(limit), offset);

    const result = await pool.query(query, params);

    // Get total count
    let countQuery = `
      SELECT COUNT(*) as total
      FROM Auctions a
      JOIN Product p ON a.product_id = p.product_id
      JOIN Store s ON p.store_id = s.store_id
      WHERE a.status = $1
        AND p.deleted_at IS NULL
    `;

    const countParams = [status];

    if (search) {
      countQuery += ` AND (p.product_name ILIKE $2 OR s.store_name ILIKE $2)`;
      countParams.push(`%${search}%`);
    }

    const countResult = await pool.query(countQuery, countParams);
    const totalItems = parseInt(countResult.rows[0].total);
    const totalPages = Math.ceil(totalItems / parseInt(limit));

    res.json({
      auctions: result.rows,
      totalPages,
      currentPage: parseInt(page),
      totalItems,
    });
  } catch (error) {
    console.error('Error fetching auctions:', error);
    res.status(500).json({ error: 'Failed to fetch auctions' });
  }
};

// Get auction detail with bids
export const getAuctionDetail = async (req, res) => {
  try {
    const { auctionId } = req.params;

    // Get auction with product and store info
    const auctionQuery = `
      SELECT 
        a.*,
        p.product_name,
        p.description as product_description,
        p.main_image_path as product_image,
        p.store_id,
        s.store_name,
        u.user_id as seller_id,
        winner.name as winner_name
      FROM Auctions a
      JOIN Product p ON a.product_id = p.product_id
      JOIN Store s ON p.store_id = s.store_id
      JOIN "User" u ON s.user_id = u.user_id
      LEFT JOIN "User" winner ON a.winner_id = winner.user_id
      WHERE a.auction_id = $1 AND p.deleted_at IS NULL
    `;

    const auctionResult = await pool.query(auctionQuery, [auctionId]);

    if (auctionResult.rows.length === 0) {
      return res.status(404).json({ error: 'Auction not found' });
    }

    const auction = auctionResult.rows[0];

    // Get latest 10 bids
    const bidsQuery = `
      SELECT 
        ab.bid_id,
        ab.bidder_id,
        CASE 
          WHEN ab.bidder_id = $1 THEN 'Anda'
          ELSE u.name
        END as bidder_name,
        ab.bid_amount,
        ab.bid_time
      FROM Auction_Bids ab
      JOIN "User" u ON ab.bidder_id = u.user_id
      WHERE ab.auction_id = $2
      ORDER BY ab.bid_time DESC
      LIMIT 10
    `;

    const userId = req.user?.user_id || 0;
    const bidsResult = await pool.query(bidsQuery, [userId, auctionId]);

    // Get total bidders count
    const biddersQuery = `
      SELECT COUNT(DISTINCT bidder_id) as total_bidders
      FROM Auction_Bids
      WHERE auction_id = $1
    `;

    const biddersResult = await pool.query(biddersQuery, [auctionId]);

    res.json({
      auction,
      bids: bidsResult.rows,
      totalBidders: parseInt(biddersResult.rows[0].total_bidders),
    });
  } catch (error) {
    console.error('Error fetching auction detail:', error);
    res.status(500).json({ error: 'Failed to fetch auction detail' });
  }
};

// Get bid history with pagination
export const getBidHistory = async (req, res) => {
  try {
    const { auctionId } = req.params;
    const { page = 1, limit = 10 } = req.query;
    const offset = (parseInt(page) - 1) * parseInt(limit);

    const bidsQuery = `
      SELECT 
        ab.bid_id,
        ab.bidder_id,
        CASE 
          WHEN ab.bidder_id = $1 THEN 'Anda'
          ELSE u.name
        END as bidder_name,
        ab.bid_amount,
        ab.bid_time
      FROM Auction_Bids ab
      JOIN "User" u ON ab.bidder_id = u.user_id
      WHERE ab.auction_id = $2
      ORDER BY ab.bid_time DESC
      LIMIT $3 OFFSET $4
    `;

    const userId = req.user?.user_id || 0;
    const result = await pool.query(bidsQuery, [userId, auctionId, parseInt(limit), offset]);

    // Get total bidders
    const countQuery = `
      SELECT COUNT(DISTINCT bidder_id) as total_bidders, COUNT(*) as total_bids
      FROM Auction_Bids
      WHERE auction_id = $1
    `;

    const countResult = await pool.query(countQuery, [auctionId]);

    res.json({
      bids: result.rows,
      totalBidders: parseInt(countResult.rows[0].total_bidders),
      hasMore: offset + result.rows.length < parseInt(countResult.rows[0].total_bids),
    });
  } catch (error) {
    console.error('Error fetching bid history:', error);
    res.status(500).json({ error: 'Failed to fetch bid history' });
  }
};

// Place a bid
export const placeBid = async (req, res) => {
  const client = await pool.connect();

  try {
    const { auctionId } = req.params;
    const { bid_amount } = req.body;
    const userId = req.user.user_id;

    await client.query('BEGIN');

    // Get auction details with lock
    const auctionQuery = `
      SELECT a.*, p.store_id, s.user_id as seller_id
      FROM Auctions a
      JOIN Product p ON a.product_id = p.product_id
      JOIN Store s ON p.store_id = s.store_id
      WHERE a.auction_id = $1
      FOR UPDATE
    `;

    const auctionResult = await client.query(auctionQuery, [auctionId]);

    if (auctionResult.rows.length === 0) {
      await client.query('ROLLBACK');
      return res.status(404).json({ error: 'Auction not found' });
    }

    const auction = auctionResult.rows[0];

    // Validation checks
    if (auction.status !== 'active') {
      await client.query('ROLLBACK');
      return res.status(400).json({ error: 'Auction is not active' });
    }

    if (userId === auction.seller_id) {
      await client.query('ROLLBACK');
      return res.status(400).json({ error: 'Seller cannot bid on own auction' });
    }

    const minBid = auction.current_price + auction.min_increment;
    if (bid_amount < minBid) {
      await client.query('ROLLBACK');
      return res.status(400).json({ error: `Minimum bid is ${minBid}` });
    }

    // Get user balance with lock
    const userQuery = `SELECT balance FROM "User" WHERE user_id = $1 FOR UPDATE`;
    const userResult = await client.query(userQuery, [userId]);

    if (userResult.rows.length === 0) {
      await client.query('ROLLBACK');
      return res.status(404).json({ error: 'User not found' });
    }

    const userBalance = userResult.rows[0].balance;

    if (userBalance < bid_amount) {
      await client.query('ROLLBACK');
      return res.status(400).json({ error: 'Insufficient balance' });
    }

    // Get previous highest bidder
    const prevBidQuery = `
      SELECT bidder_id, bid_amount
      FROM Auction_Bids
      WHERE auction_id = $1
      ORDER BY bid_amount DESC, bid_time DESC
      LIMIT 1
    `;

    const prevBidResult = await client.query(prevBidQuery, [auctionId]);
    let refundedUserId = null;
    let refundAmount = null;

    // Refund previous highest bidder
    if (prevBidResult.rows.length > 0) {
      const prevBid = prevBidResult.rows[0];
      refundedUserId = prevBid.bidder_id;
      refundAmount = prevBid.bid_amount;

      await client.query(
        `UPDATE "User" SET balance = balance + $1 WHERE user_id = $2`,
        [refundAmount, refundedUserId]
      );
    }

    // Deduct balance from new bidder
    await client.query(
      `UPDATE "User" SET balance = balance - $1 WHERE user_id = $2`,
      [bid_amount, userId]
    );

    // Insert new bid
    const insertBidQuery = `
      INSERT INTO Auction_Bids (auction_id, bidder_id, bid_amount)
      VALUES ($1, $2, $3)
      RETURNING bid_id, bid_time
    `;

    const bidResult = await client.query(insertBidQuery, [auctionId, userId, bid_amount]);
    const newBid = bidResult.rows[0];

    // Update auction current price
    await client.query(
      `UPDATE Auctions SET current_price = $1 WHERE auction_id = $2`,
      [bid_amount, auctionId]
    );

    await client.query('COMMIT');

    // Get bidder name
    const bidderNameQuery = `SELECT name FROM "User" WHERE user_id = $1`;
    const bidderNameResult = await client.query(bidderNameQuery, [userId]);
    const bidderName = bidderNameResult.rows[0].name;

    // Broadcast bid event via WebSocket
    const io = getIO();
    io.to(`auction:${auctionId}`).emit('auction:bid', {
      auction_id: parseInt(auctionId),
      bid_id: newBid.bid_id,
      bidder_id: userId,
      bidder_name: bidderName,
      bid_amount: bid_amount,
      bid_time: newBid.bid_time,
      new_countdown: 15000, // Reset countdown to 15 seconds
    });

    // Reset 15-second countdown
    resetAuctionTimeout(auctionId);

    // Get new balance
    const newBalanceResult = await client.query(
      `SELECT balance FROM "User" WHERE user_id = $1`,
      [userId]
    );

    res.json({
      success: true,
      bid: {
        bid_id: newBid.bid_id,
        auction_id: parseInt(auctionId),
        bidder_id: userId,
        bid_amount: bid_amount,
        bid_time: newBid.bid_time,
      },
      new_balance: newBalanceResult.rows[0].balance,
      refunded_user_id: refundedUserId,
      refund_amount: refundAmount,
    });
  } catch (error) {
    await client.query('ROLLBACK');
    console.error('Error placing bid:', error);
    res.status(500).json({ error: 'Failed to place bid' });
  } finally {
    client.release();
  }
};

// Place bid via WebSocket (for real-time bidding)
export const placeBidViaWebSocket = async (socket, auctionId, bidAmount) => {
  const client = await pool.connect();

  try {
    const userId = socket.userId;

    await client.query('BEGIN');

    // Get auction details with lock
    const auctionQuery = `
      SELECT a.*, p.store_id, p.product_name, s.user_id as seller_id
      FROM Auctions a
      JOIN Product p ON a.product_id = p.product_id
      JOIN Store s ON p.store_id = s.store_id
      WHERE a.auction_id = $1
      FOR UPDATE
    `;

    const auctionResult = await client.query(auctionQuery, [auctionId]);

    if (auctionResult.rows.length === 0) {
      await client.query('ROLLBACK');
      throw new Error('Auction not found');
    }

    const auction = auctionResult.rows[0];

    // Validation checks
    if (auction.status !== 'active') {
      await client.query('ROLLBACK');
      throw new Error('Auction is not active');
    }

    if (userId === auction.seller_id) {
      await client.query('ROLLBACK');
      throw new Error('Seller cannot bid on own auction');
    }

    const minBid = auction.current_price + auction.min_increment;
    if (bidAmount < minBid) {
      await client.query('ROLLBACK');
      throw new Error(`Minimum bid is ${minBid}`);
    }

    // Get user balance with lock
    const userQuery = `SELECT balance, name FROM "User" WHERE user_id = $1 FOR UPDATE`;
    const userResult = await client.query(userQuery, [userId]);

    if (userResult.rows.length === 0) {
      await client.query('ROLLBACK');
      throw new Error('User not found');
    }

    const { balance: userBalance, name: bidderName } = userResult.rows[0];

    if (userBalance < bidAmount) {
      await client.query('ROLLBACK');
      throw new Error('Insufficient balance');
    }

    // Get previous highest bidder
    const prevBidQuery = `
      SELECT bidder_id, bid_amount
      FROM Auction_Bids
      WHERE auction_id = $1
      ORDER BY bid_amount DESC, bid_time DESC
      LIMIT 1
    `;

    const prevBidResult = await client.query(prevBidQuery, [auctionId]);
    let refundedUserId = null;
    let refundAmount = null;

    // Refund previous highest bidder
    if (prevBidResult.rows.length > 0) {
      const prevBid = prevBidResult.rows[0];
      refundedUserId = prevBid.bidder_id;
      refundAmount = prevBid.bid_amount;

      await client.query(
        `UPDATE "User" SET balance = balance + $1 WHERE user_id = $2`,
        [refundAmount, refundedUserId]
      );

      // Send outbid notification to previous highest bidder
      if (refundedUserId !== userId) {
        const outbidPayload = createNotificationPayload('auction_outbid', {
          productName: auction.product_name,
          newBidAmount: Number(bidAmount),
          auctionId: auction.auction_id
        });

        sendPushNotification(refundedUserId, outbidPayload, 'auction').catch(err => {
          console.error('Failed to send outbid notification:', err);
        });
      }
    }

    // Deduct balance from new bidder
    await client.query(
      `UPDATE "User" SET balance = balance - $1 WHERE user_id = $2`,
      [bidAmount, userId]
    );

    // Insert new bid
    const insertBidQuery = `
      INSERT INTO Auction_Bids (auction_id, bidder_id, bid_amount)
      VALUES ($1, $2, $3)
      RETURNING bid_id, bid_time
    `;

    const bidResult = await client.query(insertBidQuery, [auctionId, userId, bidAmount]);
    const newBid = bidResult.rows[0];

    // Update auction current price
    await client.query(
      `UPDATE Auctions SET current_price = $1 WHERE auction_id = $2`,
      [bidAmount, auctionId]
    );

    await client.query('COMMIT');

    // Get new balance
    const newBalanceResult = await client.query(
      `SELECT balance FROM "User" WHERE user_id = $1`,
      [userId]
    );

    // Broadcast bid event via WebSocket to all users in auction room
    const io = getIO();
    io.to(`auction:${auctionId}`).emit('auction:bid', {
      auction_id: parseInt(auctionId),
      bid_id: newBid.bid_id,
      bidder_id: userId,
      bidder_name: bidderName,
      bid_amount: bidAmount,
      bid_time: newBid.bid_time,
      new_countdown: 15000, // Reset countdown to 15 seconds
    });

    // Send success response to the bidder
    socket.emit('auction:bid:success', {
      bid_id: newBid.bid_id,
      new_balance: newBalanceResult.rows[0].balance,
    });

    // Reset 15-second countdown
    resetAuctionTimeout(auctionId);

    console.log(`✅ Bid placed: User ${userId} bid ${bidAmount} on auction ${auctionId}`);
  } catch (error) {
    await client.query('ROLLBACK');
    console.error('Error placing bid via WebSocket:', error);
    throw error;
  } finally {
    client.release();
  }
};

// Cancel auction (seller only, no bids)
export const cancelAuction = async (req, res) => {
  const client = await pool.connect();

  try {
    const { auctionId } = req.params;
    const userId = req.user.user_id;

    await client.query('BEGIN');

    // Get auction with seller check
    const auctionQuery = `
      SELECT a.*, s.user_id as seller_id
      FROM Auctions a
      JOIN Product p ON a.product_id = p.product_id
      JOIN Store s ON p.store_id = s.store_id
      WHERE a.auction_id = $1
      FOR UPDATE
    `;

    const auctionResult = await client.query(auctionQuery, [auctionId]);

    if (auctionResult.rows.length === 0) {
      await client.query('ROLLBACK');
      return res.status(404).json({ error: 'Auction not found' });
    }

    const auction = auctionResult.rows[0];

    if (auction.seller_id !== userId) {
      await client.query('ROLLBACK');
      return res.status(403).json({ error: 'Only seller can cancel auction' });
    }

    if (auction.status === 'ended' || auction.status === 'cancelled') {
      await client.query('ROLLBACK');
      return res.status(400).json({ error: 'Auction already ended or cancelled' });
    }

    // Check if there are any bids
    const bidCountQuery = `SELECT COUNT(*) as count FROM Auction_Bids WHERE auction_id = $1`;
    const bidCountResult = await client.query(bidCountQuery, [auctionId]);

    if (parseInt(bidCountResult.rows[0].count) > 0) {
      await client.query('ROLLBACK');
      return res.status(400).json({ error: 'Cannot cancel auction with existing bids' });
    }

    // Update auction status
    await client.query(
      `UPDATE Auctions SET status = 'cancelled' WHERE auction_id = $1`,
      [auctionId]
    );

    await client.query('COMMIT');

    // Clear timeout if exists
    clearAuctionTimeout(auctionId);

    res.json({ success: true, message: 'Auction cancelled successfully' });
  } catch (error) {
    await client.query('ROLLBACK');
    console.error('Error cancelling auction:', error);
    res.status(500).json({ error: 'Failed to cancel auction' });
  } finally {
    client.release();
  }
};

// End auction (seller only, with bids)
export const endAuction = async (req, res) => {
  const client = await pool.connect();

  try {
    const { auctionId } = req.params;
    const userId = req.user.user_id;

    await client.query('BEGIN');

    // Get auction with seller check
    const auctionQuery = `
      SELECT a.*, s.user_id as seller_id, s.store_id, p.product_name
      FROM Auctions a
      JOIN Product p ON a.product_id = p.product_id
      JOIN Store s ON p.store_id = s.store_id
      WHERE a.auction_id = $1
      FOR UPDATE
    `;

    const auctionResult = await client.query(auctionQuery, [auctionId]);

    if (auctionResult.rows.length === 0) {
      await client.query('ROLLBACK');
      return res.status(404).json({ error: 'Auction not found' });
    }

    const auction = auctionResult.rows[0];

    if (auction.seller_id !== userId) {
      await client.query('ROLLBACK');
      return res.status(403).json({ error: 'Only seller can end auction' });
    }

    if (auction.status !== 'active') {
      await client.query('ROLLBACK');
      return res.status(400).json({ error: 'Auction is not active' });
    }

    // Get highest bidder
    const highestBidQuery = `
      SELECT bidder_id, bid_amount
      FROM Auction_Bids
      WHERE auction_id = $1
      ORDER BY bid_amount DESC, bid_time DESC
      LIMIT 1
    `;

    const highestBidResult = await client.query(highestBidQuery, [auctionId]);

    if (highestBidResult.rows.length === 0) {
      await client.query('ROLLBACK');
      return res.status(400).json({ error: 'No bids found' });
    }

    const highestBid = highestBidResult.rows[0];
    const winnerId = highestBid.bidder_id;
    const finalPrice = highestBid.bid_amount;

    // Update auction status and set winner
    await client.query(
      `UPDATE Auctions SET status = 'ended', winner_id = $1, end_time = NOW() WHERE auction_id = $2`,
      [winnerId, auctionId]
    );

    // Get winner's address
    const winnerQuery = `SELECT name, address FROM "User" WHERE user_id = $1`;
    const winnerResult = await client.query(winnerQuery, [winnerId]);
    const winner = winnerResult.rows[0];

    // Create order with status 'approved'
    const orderQuery = `
      INSERT INTO Orders (buyer_id, store_id, total_price, shipping_address, status, confirmed_at)
      VALUES ($1, $2, $3, $4, 'approved', NOW())
      RETURNING order_id
    `;

    const orderResult = await client.query(orderQuery, [
      winnerId,
      auction.store_id,
      finalPrice,
      winner.address,
    ]);

    const orderId = orderResult.rows[0].order_id;

    // Create order item
    await client.query(
      `INSERT INTO Order_Items (order_id, product_id, quantity, price_at_order, subtotal)
       VALUES ($1, $2, $3, $4, $5)`,
      [orderId, auction.product_id, auction.quantity, finalPrice, finalPrice]
    );

    await client.query('COMMIT');

    // Clear timeout
    clearAuctionTimeout(auctionId);

    // Broadcast auction ended event
    const io = getIO();
    io.to(`auction:${auctionId}`).emit('auction:ended', {
      auction_id: parseInt(auctionId),
      winner_id: winnerId,
      winner_name: winner.name,
      final_price: finalPrice,
    });

    res.json({
      success: true,
      winner_id: winnerId,
      order_id: orderId,
      message: 'Auction ended successfully',
    });
  } catch (error) {
    await client.query('ROLLBACK');
    console.error('Error ending auction:', error);
    res.status(500).json({ error: 'Failed to end auction' });
  } finally {
    client.release();
  }
};

// Internal function to end auction automatically (15s timeout)
export const autoEndAuction = async (auctionId) => {
  const client = await pool.connect();

  try {
    await client.query('BEGIN');

    const auctionQuery = `
      SELECT a.*, s.store_id, p.product_name
      FROM Auctions a
      JOIN Product p ON a.product_id = p.product_id
      JOIN Store s ON p.store_id = s.store_id
      WHERE a.auction_id = $1 AND a.status = 'active'
      FOR UPDATE
    `;

    const auctionResult = await client.query(auctionQuery, [auctionId]);

    if (auctionResult.rows.length === 0) {
      await client.query('ROLLBACK');
      return;
    }

    const auction = auctionResult.rows[0];

    // Get highest bidder
    const highestBidQuery = `
      SELECT bidder_id, bid_amount
      FROM Auction_Bids
      WHERE auction_id = $1
      ORDER BY bid_amount DESC, bid_time DESC
      LIMIT 1
    `;

    const highestBidResult = await client.query(highestBidQuery, [auctionId]);

    if (highestBidResult.rows.length === 0) {
      await client.query('ROLLBACK');
      return;
    }

    const highestBid = highestBidResult.rows[0];
    const winnerId = highestBid.bidder_id;
    const finalPrice = highestBid.bid_amount;

    // Update auction
    await client.query(
      `UPDATE Auctions SET status = 'ended', winner_id = $1, end_time = NOW() WHERE auction_id = $2`,
      [winnerId, auctionId]
    );

    // Get winner's info
    const winnerQuery = `SELECT name, address FROM "User" WHERE user_id = $1`;
    const winnerResult = await client.query(winnerQuery, [winnerId]);
    const winner = winnerResult.rows[0];

    // Create order
    const orderQuery = `
      INSERT INTO Orders (buyer_id, store_id, total_price, shipping_address, status, confirmed_at)
      VALUES ($1, $2, $3, $4, 'approved', NOW())
      RETURNING order_id
    `;

    const orderResult = await client.query(orderQuery, [
      winnerId,
      auction.store_id,
      finalPrice,
      winner.address,
    ]);

    // Create order item
    await client.query(
      `INSERT INTO Order_Items (order_id, product_id, quantity, price_at_order, subtotal)
       VALUES ($1, $2, $3, $4, $5)`,
      [orderResult.rows[0].order_id, auction.product_id, auction.quantity, finalPrice, finalPrice]
    );

    await client.query('COMMIT');

    // Send push notification to winner
    const winNotification = createNotificationPayload('auction_win', {
      productName: auction.product_name,
      winningBid: Number(finalPrice),
      auctionId: auction.auction_id
    });

    sendPushNotification(winnerId, winNotification, 'auction').catch(err => {
      console.error('Failed to send win notification:', err);
    });

    // Send push notification to seller
    const orderNotification = createNotificationPayload('order_status', {
      orderId: orderResult.rows[0].order_id,
      status: 'approved',
      statusMessage: `Lelang ${auction.product_name} berhasil! Silakan kirim pesanan.`,
      isSeller: true
    });

    sendPushNotification(auction.seller_id, orderNotification, 'order').catch(err => {
      console.error('Failed to send seller notification:', err);
    });

    // Broadcast
    const io = getIO();
    io.to(`auction:${auctionId}`).emit('auction:ended', {
      auction_id: parseInt(auctionId),
      winner_id: winnerId,
      winner_name: winner.name,
      final_price: finalPrice,
    });

    console.log(`✅ Auction ${auctionId} auto-ended. Winner: ${winner.name}`);
  } catch (error) {
    await client.query('ROLLBACK');
    console.error('Error auto-ending auction:', error);
  } finally {
    client.release();
  }
};

// Helper functions for timeout management
export const resetAuctionTimeout = (auctionId) => {
  clearAuctionTimeout(auctionId);

  // Send "ending soon" notification at 10 seconds remaining
  const endingSoonTimeout = setTimeout(async () => {
    try {
      const auctionQuery = `
        SELECT a.auction_id, a.product_id, p.product_name, s.user_id as seller_id
        FROM Auctions a
        JOIN Product p ON a.product_id = p.product_id
        JOIN Store s ON p.store_id = s.store_id
        WHERE a.auction_id = $1 AND a.status = 'active'
      `;
      const result = await pool.query(auctionQuery, [auctionId]);
      
      if (result.rows.length > 0) {
        const auction = result.rows[0];
        
        // Get all bidders to notify them
        const biddersQuery = `
          SELECT DISTINCT bidder_id 
          FROM Auction_Bids 
          WHERE auction_id = $1
        `;
        const biddersResult = await pool.query(biddersQuery, [auctionId]);
        
        const endingSoonNotification = createNotificationPayload('auction_ending_soon', {
          productName: auction.product_name,
          timeRemaining: '10 detik',
          auctionId: auction.auction_id
        });
        
        // Notify all bidders
        for (const bidder of biddersResult.rows) {
          sendPushNotification(bidder.bidder_id, endingSoonNotification, 'auction').catch(err => {
            console.error('Failed to send ending soon notification:', err);
          });
        }
        
        // Also notify seller
        sendPushNotification(auction.seller_id, endingSoonNotification, 'auction').catch(err => {
          console.error('Failed to send ending soon notification to seller:', err);
        });
      }
    } catch (error) {
      console.error('Error sending ending soon notification:', error);
    }
  }, 5000); // 10 seconds before end (at 5 seconds remaining)

  const timeout = setTimeout(() => {
    autoEndAuction(auctionId);
  }, 15000); // 15 seconds

  auctionTimeouts.set(parseInt(auctionId), { endTimeout: timeout, endingSoonTimeout });
};

export const clearAuctionTimeout = (auctionId) => {
  const timeouts = auctionTimeouts.get(parseInt(auctionId));
  if (timeouts) {
    if (typeof timeouts === 'object') {
      // New format with both timeouts
      clearTimeout(timeouts.endTimeout);
      clearTimeout(timeouts.endingSoonTimeout);
    } else {
      // Old format (single timeout)
      clearTimeout(timeouts);
    }
    auctionTimeouts.delete(parseInt(auctionId));
  }
};

// Get auction countdown data (for WebSocket broadcast)
export const getAuctionCountdown = async (auctionId) => {
  try {
    // Check if auction has bids to determine if countdown is active
    const bidQuery = `
      SELECT MAX(bid_time) as last_bid_time
      FROM Auction_Bids
      WHERE auction_id = $1
    `;
    
    const bidResult = await pool.query(bidQuery, [auctionId]);
    
    if (!bidResult.rows[0].last_bid_time) {
      // No bids yet - no countdown
      return {
        has_countdown: false,
        countdown_ms: null
      };
    }
    
    // Calculate remaining time
    const lastBidTime = new Date(bidResult.rows[0].last_bid_time).getTime();
    const timeSinceLastBid = Date.now() - lastBidTime;
    const remainingTime = Math.max(0, 15000 - timeSinceLastBid);
    
    return {
      has_countdown: true,
      countdown_ms: remainingTime
    };
  } catch (error) {
    console.error('Error getting auction countdown:', error);
    return {
      has_countdown: false,
      countdown_ms: null
    };
  }
};

// Initialize active auction timeouts on server start
export const initializeActiveAuctionTimeouts = async () => {
  try {
    // Only set countdown for auctions that already have at least 1 bid
    const query = `
      SELECT a.auction_id, MAX(ab.bid_time) as last_bid_time
      FROM Auctions a
      JOIN Auction_Bids ab ON a.auction_id = ab.auction_id
      WHERE a.status = 'active'
      GROUP BY a.auction_id
    `;

    const result = await pool.query(query);

    result.rows.forEach((row) => {
      const timeSinceLastBid = Date.now() - new Date(row.last_bid_time).getTime();
      const remainingTime = Math.max(0, 15000 - timeSinceLastBid);

      if (remainingTime > 0) {
        const timeout = setTimeout(() => {
          autoEndAuction(row.auction_id);
        }, remainingTime);

        auctionTimeouts.set(row.auction_id, timeout);
        console.log(`⏰ Auction ${row.auction_id} timeout set for ${remainingTime}ms (has bids)`);
      } else {
        // Already past 15 seconds, end immediately
        autoEndAuction(row.auction_id);
      }
    });

    console.log(`✅ Initialized ${result.rows.length} auction countdowns (auctions with bids only)`);
  } catch (error) {
    console.error('Error initializing auction timeouts:', error);
  }
};
