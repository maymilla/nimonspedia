import { useEffect, useState } from 'react';
import { initializeWebSocket, getSocket } from '../services/websocket';

export const useWebSocket = () => {
  const [isConnected, setIsConnected] = useState(false);

  useEffect(() => {
    const socket = initializeWebSocket();

    const handleConnect = () => {
      console.log('✅ WebSocket connected in useWebSocket');
      setIsConnected(true);
    };
    
    const handleDisconnect = () => {
      console.log('❌ WebSocket disconnected in useWebSocket');
      setIsConnected(false);
    };

    socket.on('connect', handleConnect);
    socket.on('disconnect', handleDisconnect);

    // Set initial connection state
    setIsConnected(socket.connected);

    return () => {
      socket.off('connect', handleConnect);
      socket.off('disconnect', handleDisconnect);
      // Don't disconnect socket on unmount - keep it alive for other components
    };
  }, []);

  return { isConnected, socket: getSocket };
};
