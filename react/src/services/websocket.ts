import { io, Socket } from 'socket.io-client';

let socket: Socket | null = null;

export const initializeWebSocket = () => {
  if (socket) {
    return socket;
  }

  socket = io('/ws', {
    path: '/ws/socket.io',
    withCredentials: true,
    autoConnect: false,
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
