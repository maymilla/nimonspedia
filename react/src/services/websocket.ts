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

const getSessionId = () => {
  const match = document.cookie.match(/PHPSESSID=([^;]+)/);
  return match ? match[1] : null;
};

// Initialize WebSocket
export const initializeWebSocket = () => {
  if (socket) return socket;

  socket = io("/ws", {
    path: "/ws/socket.io",
    withCredentials: true,
    autoConnect: false,
    auth: {
      sessionId: getSessionId()
    },
    transports: ["websocket"],
  });

  socket.on("connect", () => {
    console.log("WebSocket connected:", socket?.id);
  });

  socket.on("disconnect", () => {
    console.log("WebSocket disconnected");
  });

  socket.on("connect_error", (error) => {
    console.error("WebSocket connection error:", error);
  });

  return socket;
};

export const getSocket = () => {
  if (!socket) {
    throw new Error("WebSocket not initialized. Call initializeWebSocket first.")
  }
  return socket;
};

export const connectWebSocket = () => {
  if (!socket) initializeWebSocket()

  if (socket) {
    socket.auth = { sessionId: getSessionId() }
    socket.connect()
    socket.on("connect", () => console.log("WebSocket connected with id:", socket?.id))
    socket.on("reconnect", () => console.log("Reconnected"))
  }
}

export const getChatRooms = () => {
  socket?.emit("chat:get_rooms");
};

export const onChatRooms = (callback: (rooms: ChatRoom[]) => void) => { 
  socket?.on("chat:rooms", callback);
};

export const joinChatRoom = (store_id: number, buyer_id: number) => {
  socket?.emit("chat:join", { store_id, buyer_id });
  socket?.emit("chat:joined", { store_id, buyer_id });
};

export const sendMessage = (store_id: number, buyer_id: number, message: string) => {
  socket?.emit("chat:message", { store_id, buyer_id, message });
};

export const sendTyping = (store_id: number, buyer_id: number, isTyping: boolean) => {
  socket?.emit("chat:typing", { store_id, buyer_id, isTyping })
}

export const onNewMessage = (callback: (data: { userId: number; message: string }) => void) => {
  socket?.on("chat:new_message", callback)
}

export const onChatJoined = (callback: (data: { userId: number }) => void) => {
  socket?.on("chat:joined", callback)
}

export const onReadUpdate = (callback: (data: { userId: number }) => void) => {
  socket?.on("chat:read_update", callback)
}

export const onTyping = (callback: (data: { userId: number; isTyping: boolean }) => void) => {
  socket?.on("chat:typing", callback)
}

export const onChatError = (callback: (error: Error) => void) => {
  socket?.on("chat:error", callback);
};

export const offNewMessage = () => {
  socket?.off("chat:new_message");
};

export const offTyping = () => {
  socket?.off("chat:typing");
};

export const removeAllListeners = () => {
  socket?.removeAllListeners();
};

export const disconnectWebSocket = () => {
  if (socket) {
    socket.disconnect();
    socket = null;
  }
};
