import express from 'express';
import { requireSession } from '../middleware/session.js';
import pool from '../config/database.js';

const router = express.Router();

// Check if push notifications are enabled
const isPushEnabled = !!(process.env.VAPID_PUBLIC_KEY && process.env.VAPID_PRIVATE_KEY);

// Get VAPID public key (for client-side subscription)
router.get('/vapid-public-key', (req, res) => {
  if (!isPushEnabled) {
    return res.status(503).json({ 
      error: 'Push notifications not configured',
      message: 'VAPID keys are missing. Please configure push notifications.'
    });
  }

  res.json({
    publicKey: process.env.VAPID_PUBLIC_KEY
  });
});

// Subscribe to push notifications
router.post('/subscribe', requireSession, async (req, res) => {
  try {
    const { endpoint, keys } = req.body;
    const userId = req.user.user_id;

    if (!endpoint || !keys || !keys.p256dh || !keys.auth) {
      return res.status(400).json({ error: 'Invalid subscription data' });
    }

    // Check if subscription already exists
    const existingQuery = `
      SELECT subscription_id FROM Push_Subscriptions
      WHERE user_id = $1 AND endpoint = $2
    `;
    const existingResult = await pool.query(existingQuery, [userId, endpoint]);

    if (existingResult.rows.length > 0) {
      // Update existing subscription
      await pool.query(
        `UPDATE Push_Subscriptions 
         SET p256dh_key = $1, auth_key = $2 
         WHERE subscription_id = $3`,
        [keys.p256dh, keys.auth, existingResult.rows[0].subscription_id]
      );

      return res.json({
        success: true,
        message: 'Subscription updated',
        subscriptionId: existingResult.rows[0].subscription_id
      });
    }

    // Insert new subscription
    const insertQuery = `
      INSERT INTO Push_Subscriptions (user_id, endpoint, p256dh_key, auth_key)
      VALUES ($1, $2, $3, $4)
      RETURNING subscription_id
    `;
    const insertResult = await pool.query(insertQuery, [
      userId,
      endpoint,
      keys.p256dh,
      keys.auth
    ]);

    // Initialize preferences if not exists
    const preferencesCheck = await pool.query(
      'SELECT user_id FROM Push_Preferences WHERE user_id = $1',
      [userId]
    );

    if (preferencesCheck.rows.length === 0) {
      await pool.query(
        `INSERT INTO Push_Preferences (user_id, chat_enabled, auction_enabled, order_enabled)
         VALUES ($1, true, true, true)`,
        [userId]
      );
    }

    res.json({
      success: true,
      message: 'Subscription created',
      subscriptionId: insertResult.rows[0].subscription_id
    });
  } catch (error) {
    console.error('Error subscribing to push:', error);
    res.status(500).json({ error: 'Failed to subscribe to push notifications' });
  }
});

// Unsubscribe from push notifications
router.delete('/unsubscribe', requireSession, async (req, res) => {
  try {
    const { endpoint } = req.body;
    const userId = req.user.user_id;

    if (!endpoint) {
      return res.status(400).json({ error: 'Endpoint is required' });
    }

    const result = await pool.query(
      'DELETE FROM Push_Subscriptions WHERE user_id = $1 AND endpoint = $2 RETURNING subscription_id',
      [userId, endpoint]
    );

    if (result.rows.length === 0) {
      return res.status(404).json({ error: 'Subscription not found' });
    }

    res.json({
      success: true,
      message: 'Unsubscribed successfully'
    });
  } catch (error) {
    console.error('Error unsubscribing from push:', error);
    res.status(500).json({ error: 'Failed to unsubscribe from push notifications' });
  }
});

// Get push notification preferences
router.get('/preferences', requireSession, async (req, res) => {
  try {
    const userId = req.user.user_id;

    const result = await pool.query(
      'SELECT chat_enabled, auction_enabled, order_enabled FROM Push_Preferences WHERE user_id = $1',
      [userId]
    );

    if (result.rows.length === 0) {
      // Return defaults if no preferences exist
      return res.json({
        chat_enabled: true,
        auction_enabled: true,
        order_enabled: true
      });
    }

    res.json(result.rows[0]);
  } catch (error) {
    console.error('Error fetching push preferences:', error);
    res.status(500).json({ error: 'Failed to fetch preferences' });
  }
});

// Update push notification preferences
router.put('/preferences', requireSession, async (req, res) => {
  try {
    const userId = req.user.user_id;
    const { chat_enabled, auction_enabled, order_enabled } = req.body;

    // Validate boolean values
    if (
      typeof chat_enabled !== 'boolean' ||
      typeof auction_enabled !== 'boolean' ||
      typeof order_enabled !== 'boolean'
    ) {
      return res.status(400).json({ error: 'All preferences must be boolean values' });
    }

    // Check if preferences exist
    const existingResult = await pool.query(
      'SELECT user_id FROM Push_Preferences WHERE user_id = $1',
      [userId]
    );

    if (existingResult.rows.length === 0) {
      // Insert new preferences
      await pool.query(
        `INSERT INTO Push_Preferences (user_id, chat_enabled, auction_enabled, order_enabled)
         VALUES ($1, $2, $3, $4)`,
        [userId, chat_enabled, auction_enabled, order_enabled]
      );
    } else {
      // Update existing preferences
      await pool.query(
        `UPDATE Push_Preferences 
         SET chat_enabled = $1, auction_enabled = $2, order_enabled = $3, updated_at = NOW()
         WHERE user_id = $4`,
        [chat_enabled, auction_enabled, order_enabled, userId]
      );
    }

    res.json({
      success: true,
      message: 'Preferences updated successfully',
      preferences: {
        chat_enabled,
        auction_enabled,
        order_enabled
      }
    });
  } catch (error) {
    console.error('Error updating push preferences:', error);
    res.status(500).json({ error: 'Failed to update preferences' });
  }
});

// Send order status notification (called by PHP backend)
router.post('/send-order-notification', async (req, res) => {
  try {
    const { order_id, buyer_id, seller_id, status, product_name, total_price, reason } = req.body;

    if (!order_id || !buyer_id || !status) {
      return res.status(400).json({ error: 'Missing required fields' });
    }

    // Import push service
    const { sendPushNotification, createNotificationPayload } = await import('../services/push.js');

    // Determine who receives the notification and create appropriate payload
    let recipientId;
    let statusMessage;
    
    switch (status) {
      case 'approved':
        recipientId = buyer_id;
        statusMessage = `telah disetujui oleh penjual. Pesanan akan segera diproses.`;
        break;
      case 'rejected':
        recipientId = buyer_id;
        statusMessage = `ditolak oleh penjual. ${reason ? 'Alasan: ' + reason : ''}`;
        break;
      case 'on_delivery':
        recipientId = buyer_id;
        statusMessage = `sedang dalam pengiriman. Pesanan akan segera sampai.`;
        break;
      case 'received':
        recipientId = seller_id;
        statusMessage = `telah diterima oleh pembeli.`;
        break;
      default:
        return res.status(400).json({ error: 'Invalid order status' });
    }

    const payload = createNotificationPayload('order_status', {
      orderId: order_id,
      status,
      statusMessage,
      productName: product_name,
      totalPrice: total_price,
      isSeller: status === 'received' // Only seller gets 'received' notification
    });

    const result = await sendPushNotification(recipientId, payload, 'order');

    res.json({
      success: true,
      message: 'Order notification sent',
      result
    });
  } catch (error) {
    console.error('Error sending order notification:', error);
    res.status(500).json({ 
      error: 'Failed to send order notification',
      details: error.message 
    });
  }
});

export default router;
