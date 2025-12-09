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
    console.log("✅ WebSocket connected with id:", socket?.id);
    console.log("🚀 Socket is connected, ready to emit events");
    socket?.emit("chat:get_rooms");
  });

  socket.on("disconnect", (reason) => {
    console.log("❌ WebSocket disconnected. Reason:", reason);
  });

  socket.on("connect_error", (error) => {
    console.error("🚨 WebSocket connection error:", error.message);
  });

  return socket;
};

export const getSocket = () => {
  if (!socket) {
    throw new Error("WebSocket not initialized. Call initializeWebSocket first.");
  }
  return socket;
};

export const connectWebSocket = (): Promise<void> => {
  return new Promise((resolve, reject) => {
    if (!socket) initializeWebSocket();

    if (socket) {
      // Always update auth with fresh session ID
      const sessionId = getSessionId();
      if (sessionId) {
        console.log("📋 Using session ID from JavaScript:", sessionId);
        socket.auth = { sessionId };
      } else {
        console.log("📋 No session ID from JavaScript - relying on cookie headers");
        // Server will extract from cookie headers automatically
        socket.auth = { sessionId: null };
      }
      
      // Setup one-time connect listener
      socket.once("connect", () => {
        console.log("✅ WebSocket connected successfully with id:", socket?.id);
        console.log("✅ Transport:", socket?.io?.engine?.transport?.name);
        resolve();
      });

      socket.once("connect_error", (error) => {
        console.error("🚨 Connection error:", error.message);
        reject(error);
      });

      // Handle disconnect
      socket.on("disconnect", (reason) => {
        console.log("❌ Disconnected. Reason:", reason);
        
        // Auto-reconnect on certain disconnect reasons
        if (reason === "io server disconnect") {
          // Server forcefully disconnected, try reconnecting
          console.log("🔄 Server disconnected, attempting reconnect...");
          setTimeout(() => {
            if (socket) {
              socket.auth = { sessionId: getSessionId() };
              socket.connect();
            }
          }, 1000);
        }
      });

      // Connect if not already connected
      if (!socket.connected) {
        console.log("📡 Initiating connection...");
        socket.connect();
      } else {
        console.log("✅ Already connected");
        resolve();
      }
    } else {
      reject(new Error("Failed to initialize socket"));
    }
  });
};

export const getChatRooms = () => {
  if (!socket) {
    console.error("❌ Cannot get chat rooms: socket not initialized");
    return;
  }
  
  if (!socket.connected) {
    console.error("❌ Cannot get chat rooms: socket not connected");
    return;
  }

  console.log("📤 Emitting chat:get_rooms event...");
  socket.emit("chat:get_rooms");
  console.log("✅ chat:get_rooms emitted");
};

export const onChatRooms = (callback: (rooms: ChatRoom[]) => void) => {
  if (!socket) {
    console.error("❌ Cannot listen to chat:rooms: socket not initialized");
    return;
  }
  
  console.log("👂 Setting up listener for chat:rooms");
  socket.on("chat:rooms", (rooms) => {
    console.log("📨 Received chat:rooms event");
    console.log("📨 Type of rooms:", typeof rooms);
    console.log("📨 Is Array:", Array.isArray(rooms));
    console.log("📨 Data:", rooms);
    callback(rooms);
  });
};

export const joinChatRoom = (store_id: number, buyer_id: number) => {
  if (!socket?.connected) {
    console.error("❌ Cannot join room: socket not connected");
    return;
  }
  
  console.log(`📤 Joining room: store=${store_id}, buyer=${buyer_id}`);
  socket.emit("chat:join", { store_id, buyer_id });
  socket.emit("chat:joined", { store_id, buyer_id });
};

export const getMessages = (store_id: number, buyer_id: number) => {
  if (!socket) {
    console.error("❌ Cannot get chat messages: socket not initialized");
    return;
  }
  
  if (!socket.connected) {
    console.error("❌ Cannot get chat messages: socket not connected");
    return;
  }

  console.log("📤 Emitting chat:get_messages event...");
  socket.emit("chat:get_messages", { store_id, buyer_id });
  console.log("✅ chat:get_messages emitted");
};

export const sendMessage = (store_id: number, buyer_id: number, message: string) => {
  if (!socket?.connected) {
    console.error("❌ Cannot send message: socket not connected");
    return;
  }
  
  console.log(`📤 Sending message to room: store=${store_id}, buyer=${buyer_id}`);
  socket.emit("chat:new_message", { store_id, buyer_id, message });
};

export const sendTyping = (store_id: number, buyer_id: number, isTyping: boolean) => {
  if (!socket?.connected) return;
  socket.emit("chat:typing", { store_id, buyer_id, isTyping });
};

export const onNewMessage = (callback: (data: { userId: number; message: string }) => void) => {
  socket?.on("chat:new_message", callback);
};

export const onChatJoined = (callback: (data: { userId: number }) => void) => {
  socket?.on("chat:joined", callback);
};

export const onReadUpdate = (callback: (data: { userId: number }) => void) => {
  socket?.on("chat:read_update", callback);
};

export const onTyping = (callback: (data: { userId: number; isTyping: boolean }) => void) => {
  socket?.on("chat:typing", callback);
};

export const onChatError = (callback: (error: { message: string }) => void) => {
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