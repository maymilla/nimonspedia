import { io, Socket } from "socket.io-client";

export interface ChatRoomBase {
  store_id: number;
  buyer_id: number;
  last_message_at: string | null;
}

export interface SellerChatRoom extends ChatRoomBase {
  buyer_name: string;
  store_name?: never;
}

export interface BuyerChatRoom extends ChatRoomBase {
  store_name: string;
  buyer_name?: never;
}

export type ChatRoom = SellerChatRoom | BuyerChatRoom;

let socket: Socket | null = null;

// Initialize WebSocket
export const initializeWebSocket = () => {
  if (socket) return socket;

  socket = io('', {
    path: '/ws/socket.io',
    withCredentials: true,
    autoConnect: false,
    auth: {
      sessionId: document.cookie.match(/PHPSESSID=([^;]+)/)?.[1]
    },
  });

  console.log("WebSocket PATH CLIENT:", socket.io.opts.path);
  
  socket.on("connect", () => {
    console.log("WebSocket connected with id:", socket?.id);
    console.log("Socket is connected, ready to emit events");
  });

  socket.on("disconnect", (reason) => {
    console.log("WebSocket disconnected. Reason:", reason);
  });

  socket.on("connect_error", (error) => {
    console.error("WebSocket connection error:", error.message);
  });

  return socket;
};

export const getSocket = () => {
  if (!socket) {
    return initializeWebSocket();
  }
  return socket;
};

export const disconnectWebSocket = () => {
  if (socket) {
    socket.disconnect();
    socket = null;
  }
};