import { Server } from 'socket.io';
import { verifySession } from '../middleware/auth.js';

import pool from '..config/database.js';

let io;

export const initializeWebSocket = (server) => {
  io = new Server(server, {
    path: '/ws/socket.io',
    cors: {
      origin: '*', // Configure this properly in production
      methods: ['GET', 'POST'],
      credentials: true,
    },
  });

  // Middleware: Authenticate WebSocket connections using PHP session
  io.use(async (socket, next) => {
    try {
      const sessionId = socket.handshake.auth.sessionId || socket.handshake.headers.cookie?.match(/PHPSESSID=([^;]+)/)?.[1];
      
      if (!sessionId) {
        return next(new Error('Authentication error: No session'));
      }

      const session = await verifySession(sessionId);
      
      if (!session || !session.user_id) {
        return next(new Error('Authentication error: Invalid session'));
      }

      // Attach user info to socket
      socket.userId = session.user_id;
      socket.userRole = session.role;
      
      next();
    } catch (error) {
      next(new Error('Authentication error'));
    }
  });

  io.on('connection', (socket) => {
    console.log(`✅ User connected: ${socket.userId} (${socket.userRole})`);

    // Join user to their personal room
    socket.join(`user:${socket.userId}`);

    // Chat event handlers
    socket.on('chat:join', ({store_id, buyer_id}) => {
      const room = `chat:${store_id}:${buyer_id}`;
      socket.join(room);

      console.log(`User ${socket.userId} joined chat room ${room}`);
    });

    socket.on('chat:message', async ({store_id, buyer_id, message}) => {
      const result = await pool.query(
        "SELECT is_enabled FROM User_Feature_Access WHERE user_id = $1 AND feature_name = 'chat_enabled'",
        [socket.userId]
      );

      const can_chat = result.rows[0]?.is_enabled ?? true;

      if (!can_chat) {
        socket.emit('chat:error', { message: 'Anda tidak memiliki hak untuk chat.' });
        return;
      }

      if (socket.userRole === "BUYER" && socket.userId !== buyer_id) {
          return socket.emit("chat:error", { message: "Unauthorized buyer." });
      }

      if (socket.userRole === "SELLER") {
        const store = await pool.query("SELECT store_id FROM store WHERE store_id = $1", [store_id]);
        if (store.rows[0].store_id !== socket.userId) {
          return socket.emit("chat:error", { message: "Unauthorized seller." });
        }
      }

      const room = `chat:${store_id}:${buyer_id}`;
      io.to(room).emit('chat:new_message', {userId: socket.userId, message});
      console.log(`Message from ${socket.userId} in room ${room}: ${message}`);
    });

    socket.on('chat:typing', ({store_id, buyer_id, isTyping}) => {
      const room = `chat:${store_id}:${buyer_id}`;
      socket.to(room).emit("chat:typing", { userId: socket.userId, isTyping });
    });

    socket.on('chat:joined', ({store_id, buyer_id}) => {
      const room = `chat:${store_id}:${buyer_id}`;
      socket.to(room).emit("chat:joined", { userId: socket.userId });
    });

    socket.on('chat:read', ({store_id, buyer_id}) => {
      const room = `chat:${store_id}:${buyer_id}`;
      socket.to(room).emit("chat:read_update", { userId: socket.userId });
    });

    // Auction event handlers
    socket.on('auction:join', (data) => {
      // TODO: Implement auction join logic
      console.log('Auction join:', data);
    });

    socket.on('auction:bid', (data) => {
      // TODO: Implement bid logic
      console.log('Auction bid:', data);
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
