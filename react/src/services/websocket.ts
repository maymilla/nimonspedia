import { io, Socket } from 'socket.io-client';

let socket: Socket | null = null;

export const initializeWebSocket = () => {
  if (socket) {
    // If socket exists but is disconnected, reconnect it
    if (!socket.connected) {
      socket.connect();
    }
    return socket;
  }

  // In Docker, WebSocket connects through Nginx at /ws
  // Nginx proxies this to Node.js container
  socket = io('', {
    path: '/ws/socket.io',
    withCredentials: true,
    autoConnect: true, // Changed to true so it connects immediately
    reconnection: true,
    reconnectionDelay: 1000,
    reconnectionAttempts: 5,
    auth: {
      // Send PHP session ID for authentication
      sessionId: document.cookie.match(/PHPSESSID=([^;]+)/)?.[1]
    },
  });

  socket.on('connect', () => {
    console.log('✅ WebSocket connected');
  });

  socket.on('disconnect', () => {
    console.log('❌ WebSocket disconnected');
  });

  socket.on('connect_error', (error) => {
    console.error('WebSocket connection error:', error);
  });

  return socket;
};

export const getSocket = () => {
  if (!socket) {
    throw new Error('WebSocket not initialized. Call initializeWebSocket first.');
  }
  return socket;
};

export const disconnectWebSocket = () => {
  if (socket) {
    socket.disconnect();
    socket = null;
  }
};
