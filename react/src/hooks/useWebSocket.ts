import { useEffect, useState, useCallback } from 'react';
import { initializeWebSocket, getSocket } from '../services/websocket';
import type { ChatMessage, ChatRoom, } from '../pages/ChatPage';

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
    // eslint-disable-next-line 
    setIsConnected(socket.connected);

    return () => {
      socket.off('connect', handleConnect);
      socket.off('disconnect', handleDisconnect);
      // Don't disconnect socket on unmount - keep it alive for other components
    };
  }, []);

  const socket = getSocket();

  const getChatRooms = useCallback(() => {
    if (!socket) {
      console.error("Cannot get chat rooms: socket not initialized");
      return;
    }
    
    if (!socket.connected) {
      console.error("Cannot get chat rooms: socket not connected");
      return;
    }
  
    console.log("Emitting chat:get_rooms event...");
    socket.emit("chat:get_rooms");
    console.log("chat:get_rooms emitted");
  }, [socket]);

  const onChatRooms = useCallback(
    (callback: (rooms: ChatRoom[]) => void) => {
      const socket = getSocket();

      const handler = (rooms: ChatRoom[]) => {
        console.log("Received chat:rooms", rooms);
        callback(rooms);
      };

      socket.on("chat:rooms", handler);

      return () => {
        socket.off("chat:rooms", handler);
      };
    },
    []
  );

  const joinChatRoom = useCallback((store_id: number, buyer_id: number) => {
    const socket = getSocket();
    if (!socket.connected) {
      console.error("❌ Cannot join room: socket not connected");
      return;
    }

    console.log(`Joining room: store=${store_id}, buyer=${buyer_id}`);
    socket.emit("chat:join", { store_id, buyer_id });
    socket.emit("chat:joined", { store_id, buyer_id });
  }, []);

  const getMessages = useCallback((store_id: number, buyer_id: number) => {
    const socket = getSocket();
    if (!socket.connected) {
      console.error("❌ Cannot get messages: socket not connected");
      return;
    }

    console.log("Emitting chat:get_messages event...");
    socket.emit("chat:get_messages", { store_id, buyer_id });
  }, []);

  const sendMessage = useCallback((store_id: number, buyer_id: number, message: string) => {
      const socket = getSocket();
      if (!socket.connected) {
        console.error("Cannot send message: socket not connected");
        return;
      }

      console.log(
        `Sending message to room (chat:message): store=${store_id}, buyer=${buyer_id}`
      );

      const message_type = "text";
      const product_id = null;
      socket.emit("chat:message", { store_id, buyer_id, message, message_type, product_id });
    },
    []
  );

  const sendProductMessage = useCallback((store_id: number, buyer_id: number, product_id: number) => {
    const socket = getSocket();
    if (!socket.connected) {
      console.error("Cannot send product message: socket not connected");
      return;
    }

    console.log(
      `Sending product message: store=${store_id}, buyer=${buyer_id}, product=${product_id}`
    );
    socket.emit("chat:message", {
      store_id,
      buyer_id,
      message: "",
      message_type: "item_preview",
      product_id,
    });
  },
  []
);


  const sendTyping = useCallback((store_id: number, buyer_id: number, isTyping: boolean) => {
      const socket = getSocket();
      if (!socket.connected) return;

      socket.emit("chat:typing", { store_id, buyer_id, isTyping });
    },
    []
  );

  const onSessionUser = useCallback((callback: (data: { userId: number; role: "BUYER" | "SELLER" | "ADMIN"  }) => void) => {
      const socket = getSocket();
      socket.on("session:user", callback);

      return () => {
        socket.off("session:user", callback);
      };
    },[]);

  const onSavedMessages = useCallback((callback: (data: ChatMessage[]) => void) => {
      const socket = getSocket();

      const handler = (data: ChatMessage[]) => {
        console.log("Received chat:saved_messages", data);
        callback(data);
      };
      

      socket.on("chat:saved_messages", handler);
      return () => {
        socket.off("chat:saved_messages", handler);
      };
    },
    []
  );

  const onNewMessage = useCallback(
    (callback: (data: ChatMessage) => void) => {
      const socket = getSocket();

      const handler = (data: ChatMessage) => {
        console.log("[client] chat:new_message received:", data);
        callback(data);
      };

      socket.on("chat:new_message", handler);

      return () => {
        socket.off("chat:new_message", handler);
      };
    },
    []
  );

  const sendRead = useCallback((store_id: number, buyer_id: number) => {
    const socket = getSocket();
    if (!socket.connected) {
      console.error("Cannot send read update: socket not connected");
      return;
    }

    console.log(`Sending read update: store=${store_id}, buyer=${buyer_id}`);
    socket.emit("chat:read", { store_id, buyer_id });
  }, []);


  const onChatJoined = useCallback( (callback: (data: { userId: number }) => void) => {
      const socket = getSocket();
      socket.on("chat:joined", callback);

      return () => {
        socket.off("chat:joined", callback);
      };
    },
    []
  );

  const onReadUpdate = useCallback(
    (handler: (data: { store_id: number; buyer_id: number; reader_id: number }) => void) => {
      const socket = getSocket();

      const fn = (data: { store_id: number; buyer_id: number; reader_id: number }) =>
        handler(data);

      socket.on("chat:read_update", fn);

      return () => {
        socket.off("chat:read_update", fn);
      };
    },
    [] 
  );


  const onTyping = useCallback(
    (callback: (data: { userId: number; isTyping: boolean; store_id: number; buyer_id: number }) => void) => {
      const socket = getSocket();

      const handler = (data: { userId: number; isTyping: boolean; store_id: number; buyer_id: number }) => {
        callback(data);
      };

      socket.on("chat:typing", handler);

      return () => {
        socket.off("chat:typing", handler);
      };
    },
    []
  );

  const onChatError = useCallback((callback: (error: { message: string }) => void) => {
      const socket = getSocket();
      socket.on("chat:error", callback);

      return () => {
        socket.off("chat:error", callback);
      };
    },
    []
  );

  const onRoomsRefresh = useCallback(
    (callback: () => void) => {
      const socket = getSocket();

      const handler = () => {
        console.log("Received chat:rooms_refresh");
        callback();
      };

      socket.on("chat:rooms_refresh", handler);

      return () => {
        socket.off("chat:rooms_refresh", handler);
      };
    },
    []
  );

  const onRoomUpdate = useCallback((callback: (data: { store_id: number; buyer_id: number; last_message_at: string; last_message_preview: string; }) => void) => {
      const socket = getSocket();

      socket.on("chat:room_update", callback);

      return () => {
        socket.off("chat:room_update", callback);
      };
    },
    []
  );

 const onChatForbidden = useCallback((callback: (d: { message: string; reason?: string | null }) => void) => {
    const socket = getSocket();
    const handler = (d: { message: string; reason?: string | null }) => {
      callback(d);
    };
    socket.on("chat:forbidden", handler);
    return () => {
      socket.off("chat:forbidden", handler);
    };
  },
  []
);


  return { isConnected, socket, sendMessage, sendProductMessage, joinChatRoom, getChatRooms, onChatRooms, getMessages, sendTyping, onChatForbidden,
    onNewMessage, onChatJoined, onReadUpdate, onTyping, onChatError, onSavedMessages, onSessionUser, sendRead, onRoomsRefresh, onRoomUpdate  };
};
