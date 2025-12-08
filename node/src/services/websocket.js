import { Server } from 'socket.io';
import { verifySession } from '../middleware/auth.js';
import { resetAuctionTimeout } from '../controllers/auctionController.js';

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

    // Auction event handlers
    socket.on('auction:join', (data) => {
      const { auctionId } = data;
      socket.join(`auction:${auctionId}`);
      console.log(`User ${socket.userId} joined auction ${auctionId}`);
    });

    socket.on('auction:leave', (data) => {
      const { auctionId } = data;
      socket.leave(`auction:${auctionId}`);
      console.log(`User ${socket.userId} left auction ${auctionId}`);
    });

    // Note: auction:bid is handled via REST API, not WebSocket
    // The API will broadcast the bid event after processing

    // Chat event handlers
    socket.on('chat:join', (data) => {
      // TODO: Implement chat room join logic
      console.log('Chat join:', data);
    });

    socket.on('chat:message', (data) => {
      // TODO: Implement chat message logic
      console.log('Chat message:', data);
    });

    socket.on('chat:typing', (data) => {
      // TODO: Implement typing indicator logic
      console.log('Typing:', data);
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
