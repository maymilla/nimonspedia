import { Server } from 'socket.io';
import { verifySession } from '../middleware/auth.js';
import { getAuctionCountdown } from '../controllers/auctionController.js';
import { sendPushNotification, createNotificationPayload } from '../services/push.js';

import pool from '../config/database.js';

let io;

export const initializeWebSocket = (server) => {
  io = new Server(server, {
    path: '/ws/socket.io',
    cors: {
      origin: ["http://localhost:3000", "https://localhost:8080"],
      methods: ['GET', 'POST'],
      credentials: true,
    },
  });

  console.log("[WS SERVER] Socket.IO initialized with path:", io._opts.path);

  io.engine.on("connection_error", (err) => {
    console.error("[WS SERVER] ENGINE connection_error:");
    console.error("  code   :", err.code);
    console.error("  message:", err.message);
    console.error("  context:", err.context);
  });
  

  // Middleware: Authenticate WebSocket connections using PHP session
  io.use(async (socket, next) => {
    console.log("[WS SERVER] Incoming socket.io connection attempt");
    console.log("[WS SERVER]   headers.cookie:", socket.handshake.headers.cookie);
    console.log("[WS SERVER]   auth:", socket.handshake.auth);
    console.log("[WS] Incoming connection...");
    console.log("[WS] Headers:", socket.handshake.headers);
    console.log("[WS] Auth:", socket.handshake.auth);

    try {
      const sessionId =
        socket.handshake.auth.sessionId ||
        socket.handshake.headers.cookie?.match(/PHPSESSID=([^;]+)/)?.[1];

      console.log("[WS] Extracted sessionId:", sessionId);

      if (!sessionId) {
        console.log("[WS] No sessionId found");
        return next(new Error("Authentication error: No session"));
      }

      const session = await verifySession(sessionId);
      console.log("[WS] Session lookup result:", session);

      if (!session?.user_id) {
        console.log("[WS] Session invalid");
        return next(new Error("Authentication error: Invalid session"));
      }

      socket.userId = session.user_id;
      socket.userRole = session.role;

      console.log("[WS] Auth success for user:", socket.userId);
      next();
    } catch (err) {
      console.error("[WS] Auth middleware error:", err);
      next(new Error("Authentication error"));
    }
  });

  const getFeatureAccess = async (userId, featureName) => {
    const result = await pool.query(
      `
      SELECT user_id, is_enabled, reason
      FROM User_Feature_Access
      WHERE feature_name = $1
        AND (user_id = $2 OR user_id IS NULL)
      ORDER BY (user_id IS NULL) ASC, updated_at DESC
      LIMIT 1
      `,
      [featureName, userId]
    );

    if (result.rows.length === 0) {
      return { enabled: true, reason: null, source: "default" };
    }

    const row = result.rows[0];
    return {
      enabled: !!row.is_enabled,
      reason: row.reason || null,
      source: row.user_id ? "user" : "global",
    };
  };

  const ensureChatAllowed = (socket) => {
    if (socket.canChat === false) {
      socket.emit("chat:forbidden", {
        message: "Anda tidak memiliki hak untuk chat.",
        reason: socket.chatBlockReason,
      });
      return false;
    }
    return true;
  };

  io.on('connection', async (socket) => {
    console.log(` User connected: ${socket.userId} (${socket.userRole})`);
    console.log("[WS] Connected on namespace:", socket.nsp.name);

    const chatAccess = await getFeatureAccess(socket.userId, "chat_enabled");
    socket.canChat = chatAccess.enabled;
    socket.chatBlockReason = chatAccess.reason;

    if (!chatAccess.enabled) {
      socket.emit("chat:forbidden", {
        message: "Anda tidak memiliki hak untuk chat.",
        reason: chatAccess.reason,
      });
      return; 
    }

    socket.emit("session:user", { userId: socket.userId, role: socket.userRole });

    // Join user to their personal room
    socket.join(`user:${socket.userId}`);

    // Auction event handlers
    socket.on('auction:join', async (data) => {
      const { auctionId } = data;
      socket.join(`auction:${auctionId}`);
      console.log(`User ${socket.userId} joined auction ${auctionId}`);
      
      // Send current countdown state to the user joining
      try {
        const countdownData = await getAuctionCountdown(auctionId);
        
        socket.emit('auction:countdown', {
          auction_id: parseInt(auctionId),
          ...countdownData
        });
      } catch (error) {
        console.error('Error sending countdown data:', error);
      }
    });

    socket.on('auction:leave', (data) => {
      const { auctionId } = data;
      socket.leave(`auction:${auctionId}`);
      console.log(`User ${socket.userId} left auction ${auctionId}`);
    });

    // Handle bid placement via WebSocket
    socket.on('auction:bid', async (data) => {
      try {
        const { auctionId, bidAmount } = data;
        
        // Import and call the placeBid controller function
        const { placeBidViaWebSocket } = await import('../controllers/auctionController.js');
        
        await placeBidViaWebSocket(socket, auctionId, bidAmount);
      } catch (error) {
        console.error('Error handling bid:', error);
        socket.emit('auction:bid:error', {
          message: error.message || 'Failed to place bid',
        });
      }
    });

    socket.on("chat:get_rooms", async () => {
      if (!ensureChatAllowed(socket)) return;
      console.log(`\n[WS SERVER] === CHAT:GET_ROOMS EVENT ===`);
      console.log(`[WS SERVER] Requested by User ID: ${socket.userId}`);
      console.log(`[WS SERVER] Role: ${socket.userRole}`);

      try {
        let rooms = [];

        if (socket.userRole === "BUYER") {
          console.log(`[WS SERVER] 🛒 Fetching rooms for BUYER...`);
          
          const result = await pool.query(`
            SELECT cr.store_id, cr.buyer_id, s.store_name, cr.last_message_at,
              m.content AS last_message_preview, m.message_type AS last_message_type
            FROM Chat_Room cr
            JOIN Store s ON s.store_id = cr.store_id
            LEFT JOIN LATERAL (
              SELECT content, message_type FROM Chat_Messages
              WHERE store_id = cr.store_id AND buyer_id = cr.buyer_id
              ORDER BY created_at DESC LIMIT 1
            ) m ON TRUE
            WHERE cr.buyer_id = $1
            ORDER BY cr.last_message_at DESC NULLS LAST, cr.created_at DESC;
          `, [socket.userId]);

          console.log(`[WS SERVER] Query result rows:`, result.rows.length);
          console.log(`[WS SERVER] Data:`, JSON.stringify(result.rows, null, 2));
          
          rooms = result.rows;
        } 
        else if (socket.userRole === "SELLER") {
          console.log(`[WS SERVER] Fetching rooms for SELLER...`);
          
          const result = await pool.query(`
            SELECT cr.store_id, cr.buyer_id, u.name AS buyer_name, cr.last_message_at,
              m.content AS last_message_preview, m.message_type AS last_message_type
            FROM Chat_Room cr
            JOIN Store st ON st.store_id = cr.store_id
            JOIN "User" u ON u.user_id = cr.buyer_id
            LEFT JOIN LATERAL (
              SELECT content, message_type FROM Chat_Messages
              WHERE store_id = cr.store_id AND buyer_id = cr.buyer_id
              ORDER BY created_at DESC LIMIT 1
            ) m ON TRUE
            WHERE st.user_id = $1
            ORDER BY cr.last_message_at DESC NULLS LAST, cr.created_at DESC;
          `, [socket.userId]);

          console.log(`[WS SERVER] query result rows:`, result.rows.length);
          console.log(`[WS SERVER] Data:`, JSON.stringify(result.rows, null, 2));
          
          rooms = result.rows;
        } 
        else {
          console.log(`[WS SERVER] Unknown role: ${socket.userRole}`);
        }

        console.log(`[WS SERVER] Emitting 'chat:rooms' with ${rooms.length} rooms`);
        socket.emit("chat:rooms", rooms);
        console.log(`[WS SERVER] Successfully emitted chat:rooms`);

      } catch (error) {
        console.error(`[WS SERVER] ERROR in chat:get_rooms:`, error);
        console.error(`[WS SERVER] Error stack:`, error.stack);
        socket.emit("chat:error", { message: "Gagal mengambil ruang chat" });
      }
    });

    socket.on("chat:join", ({ store_id, buyer_id }) => {  
      if (!ensureChatAllowed(socket)) return;
      const room = `chat:${store_id}:${buyer_id}`;
      socket.join(room);
      console.log(`[WS] User ${socket.userId} JOINED room ${room}`);
    });

    socket.on("chat:get_messages", async ({ store_id, buyer_id }) => {
      if (!ensureChatAllowed(socket)) return;
      console.log("\n[WS] === chat:get_messages RECEIVED ===");
      console.log("[WS] From user:", socket.userId, "role:", socket.userRole);
      console.log("[WS] Payload:", { store_id, buyer_id });

      try {
        if (socket.userRole === "BUYER" && socket.userId !== buyer_id) {
          console.log("[WS] Unauthorized BUYER:", socket.userId, "!= buyer_id", buyer_id);
          socket.emit("chat:error", { message: "Unauthorized buyer." });
          return;
        }
        if (socket.userRole === "SELLER") {
          const store = await pool.query(
            `SELECT user_id FROM Store WHERE store_id = $1`,
            [store_id]
          );    
          if (!store.rows[0]) {
            console.log("[WS] Store not found for store_id:", store_id);
            socket.emit("chat:error", { message: "Store tidak ditemukan." });
            return;
          }
          if (store.rows[0].user_id !== socket.userId) {
            console.log(
              "[WS] Unauthorized SELLER. store.user_id=",
              store.rows[0].user_id,
              "socket.userId=",
              socket.userId
            );
            socket.emit("chat:error", { message: "Unauthorized seller." });
            return;
          }
        }
        const result = await pool.query(
          `SELECT message_id, store_id, buyer_id, sender_id, message_type, content, product_id, is_read, created_at
          FROM Chat_Messages
          WHERE store_id = $1 AND buyer_id = $2
          ORDER BY created_at ASC`,
          [store_id, buyer_id]
        );
        // console.log("📤 Loaded messages:", result.rows);

        socket.emit("chat:saved_messages", result.rows);  
      } catch (error) {
        console.error("[WS] Error in chat:get_messages:", error);
        socket.emit("chat:error", { message: "Failed to get messages." });
      }
    });

    socket.on("chat:message", async ({ store_id, buyer_id, message, message_type, product_id }) => {
      if (!ensureChatAllowed(socket)) return;
      console.log("\n[WS] === chat:new_message RECEIVED ===");
      console.log("[WS] From user:", socket.userId, "role:", socket.userRole);
      console.log("[WS] Payload:", { store_id, buyer_id, message, message_type, product_id });

      try {
        const featureResult = await pool.query(
          `SELECT is_enabled
          FROM User_Feature_Access
          WHERE user_id = $1 AND feature_name = 'chat_enabled'`,
          [socket.userId]
        );
        const can_chat = featureResult.rows[0]?.is_enabled ?? true;
        console.log("[WS] can_chat:", can_chat);

        if (!can_chat) {
          socket.emit("chat:error", { message: "Anda tidak memiliki hak untuk chat." });
          return;
        }

        if (socket.userRole === "BUYER" && socket.userId !== buyer_id) {
          console.log("[WS] Unauthorized BUYER:", socket.userId, "!= buyer_id", buyer_id);
          socket.emit("chat:error", { message: "Unauthorized buyer." });
          return;
        }

        if (socket.userRole === "SELLER") {
          const store = await pool.query(
            `SELECT user_id FROM Store WHERE store_id = $1`,
            [store_id]
          );

          if (!store.rows[0]) {
            console.log("[WS] Store not found for store_id:", store_id);
            socket.emit("chat:error", { message: "Store tidak ditemukan." });
            return;
          }

          if (store.rows[0].user_id !== socket.userId) {
            console.log(
              "[WS] Unauthorized SELLER. store.user_id=",
              store.rows[0].user_id,
              "socket.userId=",
              socket.userId
            );
            socket.emit("chat:error", { message: "Unauthorized seller." });
            return;
          }
        }

        const roomResult = await pool.query(
          `SELECT 1 FROM Chat_Room WHERE store_id = $1 AND buyer_id = $2`,
          [store_id, buyer_id]
        );

        if (roomResult.rowCount === 0) {
          console.log("[WS] Chat_Room belum ada, membuat baru...");
          await pool.query(
            `INSERT INTO Chat_Room (store_id, buyer_id, last_message_at)
            VALUES ($1, $2, now())
            ON CONFLICT (store_id, buyer_id)
            DO UPDATE SET last_message_at = EXCLUDED.last_message_at`,
            [store_id, buyer_id]
          );
        }

        const content = message_type === "text" ? message : (message || "");

        console.log("[WS] Inserting message into Chat_Messages...");
        const resultInsert = await pool.query(
          `INSERT INTO Chat_Messages
            (store_id, buyer_id, sender_id, message_type, content, product_id)
          VALUES ($1, $2, $3, $4, $5, $6)
          RETURNING message_id, store_id, buyer_id, sender_id, message_type, content, product_id, is_read, created_at`,
          [store_id, buyer_id, socket.userId, message_type, content, product_id || null]
        );

        const insertedMessage = resultInsert.rows[0];
        console.log("[WS] Inserted message:", insertedMessage);

        await pool.query(
          `UPDATE Chat_Room
          SET last_message_at = $3, updated_at = $3
          WHERE store_id = $1 AND buyer_id = $2`,
          [store_id, buyer_id, insertedMessage.created_at]
        );

        const room = `chat:${store_id}:${buyer_id}`;
        socket.to(room).emit("chat:new_message", {
          message_id: insertedMessage.message_id,
          store_id: insertedMessage.store_id,
          buyer_id: insertedMessage.buyer_id,
          sender_id: insertedMessage.sender_id,
          message_type: insertedMessage.message_type,
          product_id: insertedMessage.product_id,
          content: insertedMessage.content,
          created_at: insertedMessage.created_at,
        });

        const sellerResult = await pool.query(
          `SELECT u.user_id
          FROM "User" u
          JOIN Store s ON u.user_id = s.user_id
          WHERE s.store_id = $1`,
          [store_id]
        );

        if (sellerResult.rows.length === 0) {
          console.error('[CHAT PUSH] Seller not found for store:', store_id);
          return;
        }

        const sellerId = sellerResult.rows[0].user_id;

        const receiverId = socket.userId === buyer_id ? sellerId : buyer_id;

        let preview;
        switch (insertedMessage.message_type) {
          case "image":
            preview = "📷 Gambar";
            break;
          case "item_preview":
            preview = "🛒 Produk";
            break;
          default:
            preview = insertedMessage.content.length > 50 ? insertedMessage.content.slice(0, 50) + "…" : insertedMessage.content;
        }

        io.to(`user:${receiverId}`).emit("chat:room_update", {
          store_id,
          buyer_id,
          last_message_at: insertedMessage.created_at,
          last_message_preview: preview,
        });

        const senderRes = await pool.query(
          `SELECT name FROM "User" WHERE user_id = $1`,
          [socket.userId]
        );

        let notificationMessage;
        switch (insertedMessage.message_type) {
          case 'image':
            notificationMessage = '📷 Mengirim gambar';
            break;
          case 'item_preview':
            notificationMessage = '🛒 Mengirim produk';
            break;
          default:
            notificationMessage = insertedMessage.content;
        }

        // kirim push
        sendPushNotification(
          receiverId,
          createNotificationPayload('chat', {
            senderName: senderRes.rows[0].name,
            message: notificationMessage,
            roomId: `${store_id}:${buyer_id}`,
            storeId: store_id,
            buyerId: buyer_id
          }),
          'chat'
        ).catch(err => console.error('Chat push failed:', err));


        console.log(`[WS] Message from ${socket.userId} in room ${room}: ${message}`);
      } catch (err) {
        console.error("[WS] ERROR in chat:message:", err);
        socket.emit("chat:error", { message: "Gagal mengirim pesan." });
      }
    });


    socket.on('chat:typing', ({store_id, buyer_id, isTyping}) => {
      const room = `chat:${store_id}:${buyer_id}`;
      socket.to(room).emit("chat:typing", { userId: socket.userId, isTyping, store_id, buyer_id });
    });

    socket.on('chat:joined', ({store_id, buyer_id}) => {
      const room = `chat:${store_id}:${buyer_id}`;
      socket.to(room).emit("chat:joined", { userId: socket.userId });
    });

    socket.on('chat:read', async ({ store_id, buyer_id }) => {
      const room = `chat:${store_id}:${buyer_id}`;

      try {
        await pool.query(
          `UPDATE Chat_Messages
          SET is_read = TRUE
          WHERE store_id = $1
            AND buyer_id = $2
            AND sender_id <> $3
            AND is_read = FALSE`,
          [store_id, buyer_id, socket.userId]
        );

        io.to(room).emit("chat:read_update", {
          store_id,
          buyer_id,
          reader_id: socket.userId,
        });
      } catch (err) {
        console.error("[WS] Error in chat:read:", err);
      }
    });


    socket.on('disconnect', () => {
      console.log(`❌ User disconnected: ${socket.userId}`);
    });
  });

  return io;
};

export const getIO = () => {
  if (!io) {
    throw new Error('Socket.io not initialized');
  }
  return io;
};
