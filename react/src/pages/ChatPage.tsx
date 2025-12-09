import { useState, useEffect, useRef, useCallback } from "react";
import { useWebSocket } from "../hooks/useWebSocket";
import "../App.css";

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

export interface ChatMessage {
  sender_id: number | "me";
  content: string;
  created_at?: string;
}

export interface IncomingMessagePayload {
  userId: number;
  message: string;
  created_at?: string;
}

const ChatPage: React.FC = () => {
  const { socket, isConnected } = useWebSocket();

  const [rooms, setRooms] = useState<ChatRoom[]>([]);
  const [selectedRoom, setSelectedRoom] = useState<ChatRoom | null>(null);
  const [messages, setMessages] = useState<ChatMessage[]>([]);
  const [input, setInput] = useState("");
  const [isTyping, setIsTyping] = useState(false);
  const [otherUserTyping, setOtherUserTyping] = useState(false);
  const [error, setError] = useState<string | null>(null);
  const [isLoading, setIsLoading] = useState(true);

  const messageEndRef = useRef<HTMLDivElement>(null);
  const typingTimeoutRef = useRef<ReturnType<typeof setTimeout> | null>(null);

  const scrollToBottom = () => {
    messageEndRef.current?.scrollIntoView({ behavior: "smooth" });
  };

  // Auto-scroll when messages change
  useEffect(() => {
    scrollToBottom();
  }, [messages]);

  const fetchChatRooms = useCallback(() => {
    if (!isConnected) {
      console.log("❌ Cannot fetch rooms: not connected");
      return;
    }

    console.log("📤 Manually requesting chat rooms...");
    setIsLoading(true);
    socket().emit("chat:get_rooms");
  }, [isConnected, socket]);

  // Fetch chat rooms when connected
  useEffect(() => {
    if (!isConnected) return;

    console.log("🔌 Connected! Fetching chat rooms...");
    console.log("📤 Requesting chat rooms...");
    // eslint-disable-next-line react-hooks/set-state-in-effect
    setIsLoading(true);
    socket().emit("chat:get_rooms");
  }, [isConnected, socket]);

  // Handler functions with useCallback
  const handleChatRooms = useCallback((roomsData: ChatRoom[]) => {
    console.log("✅ Received chat rooms:", roomsData);
    setRooms(roomsData || []);
    setIsLoading(false);
  }, []);

  const handleChatError = useCallback((errorData: { message: string }) => {
    console.error("❌ Chat error:", errorData);
    setError(errorData.message);
    setTimeout(() => setError(null), 5000);
  }, []);

  const handleNewMessage = useCallback((data: IncomingMessagePayload) => {
    console.log("📨 New message received:", data);

    const newMsg: ChatMessage = {
      sender_id: data.userId,
      content: data.message,
      created_at: data.created_at || new Date().toISOString(),
    };

    setMessages((prev) => [...prev, newMsg]);
  }, []);

  const handleTyping = useCallback((data: { userId: number; isTyping: boolean }) => {
    console.log("⌨️ Typing indicator:", data);
    setOtherUserTyping(data.isTyping);
  }, []);

  const handleJoined = useCallback((data: { userId: number }) => {
    console.log("👋 User joined:", data);
  }, []);

  const handleReadUpdate = useCallback((data: { userId: number }) => {
    console.log("✅ Read update:", data);
  }, []);

  // Setup event listeners
  useEffect(() => {
    if (!isConnected) return;

    console.log("👂 Setting up chat event listeners...");

    // Listen for chat rooms
    socket().on("chat:rooms", handleChatRooms);

    // Listen for errors
    socket().on("chat:error", handleChatError);

    return () => {
      console.log("🧹 Cleaning up chat event listeners...");
      socket().off("chat:rooms", handleChatRooms);
      socket().off("chat:error", handleChatError);
    };
  }, [isConnected, socket, handleChatRooms, handleChatError]);

  // Setup room-specific listeners
  useEffect(() => {
    if (!isConnected || !selectedRoom) return;

    console.log("👂 Setting up room-specific listeners for:", selectedRoom);

    socket().on("chat:new_message", handleNewMessage);
    socket().on("chat:typing", handleTyping);
    socket().on("chat:joined", handleJoined);
    socket().on("chat:read_update", handleReadUpdate);

    // Join room
    socket().emit("chat:join", {
      store_id: selectedRoom.store_id,
      buyer_id: selectedRoom.buyer_id,
    });

    socket().emit("chat:joined", {
      store_id: selectedRoom.store_id,
      buyer_id: selectedRoom.buyer_id,
    });

    return () => {
      console.log("🧹 Cleaning up room listeners");
      socket().off("chat:new_message", handleNewMessage);
      socket().off("chat:typing", handleTyping);
      socket().off("chat:joined", handleJoined);
      socket().off("chat:read_update", handleReadUpdate);
    };
  }, [isConnected, socket, selectedRoom, handleNewMessage, handleTyping, handleJoined, handleReadUpdate]);

  // Auto-scroll when messages change
  useEffect(() => {
    scrollToBottom();
  }, [messages]);

  const openRoom = useCallback(
    (room: ChatRoom) => {
      console.log("🚪 Opening room:", room);
      setSelectedRoom(room);
      setMessages([]);
      setOtherUserTyping(false);
    },
    []
  );

  const handleInputChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    const value = e.target.value;
    setInput(value);

    if (!selectedRoom || !isConnected) return;

    // Send typing indicator
    if (value.length > 0 && !isTyping) {
      setIsTyping(true);
      socket().emit("chat:typing", {
        store_id: selectedRoom.store_id,
        buyer_id: selectedRoom.buyer_id,
        isTyping: true,
      });
    }

    // Clear previous timeout
    if (typingTimeoutRef.current) {
      clearTimeout(typingTimeoutRef.current);
    }

    // Stop typing after 2 seconds of inactivity
    typingTimeoutRef.current = setTimeout(() => {
      setIsTyping(false);
      if (selectedRoom && isConnected) {
        socket().emit("chat:typing", {
          store_id: selectedRoom.store_id,
          buyer_id: selectedRoom.buyer_id,
          isTyping: false,
        });
      }
    }, 2000);
  };

  const handleSend = () => {
    if (!input.trim() || !selectedRoom || !isConnected) return;

    console.log("📤 Sending message:", input);

    // Stop typing indicator
    if (isTyping) {
      setIsTyping(false);
      socket().emit("chat:typing", {
        store_id: selectedRoom.store_id,
        buyer_id: selectedRoom.buyer_id,
        isTyping: false,
      });
    }

    // Add message optimistically to UI
    const newLocalMessage: ChatMessage = {
      sender_id: "me",
      content: input,
      created_at: new Date().toISOString(),
    };

    setMessages((prev) => [...prev, newLocalMessage]);

    // Send via WebSocket
    // socket.sendMessage(selectedRoom.store_id, selectedRoom.buyer_id, input);

    setInput("");
  };

  const handleKeyPress = (e: React.KeyboardEvent<HTMLInputElement>) => {
    if (e.key === "Enter" && !e.shiftKey) {
      e.preventDefault();
      handleSend();
    }
  };

  return (
    <div style={{ display: "flex", height: "100vh", background: "#f6f6f6" }}>
      {/* Connection Status Banner */}
      {!isConnected && (
        <div
          style={{
            position: "fixed",
            top: 0,
            left: 0,
            right: 0,
            backgroundColor: "#ff6b6b",
            color: "white",
            padding: "8px 16px",
            textAlign: "center",
            fontSize: "0.875rem",
            zIndex: 1000,
          }}
        >
          ⚠️ Koneksi terputus. Mencoba menghubungkan kembali...
        </div>
      )}

      {/* Error Toast */}
      {error && (
        <div
          style={{
            position: "fixed",
            top: isConnected ? 10 : 50,
            left: "50%",
            transform: "translateX(-50%)",
            padding: "12px 20px",
            background: "#ff6b6b",
            color: "white",
            borderRadius: "6px",
            zIndex: 1000,
            boxShadow: "0 2px 8px rgba(0,0,0,0.2)",
          }}
        >
          {error}
        </div>
      )}

      {/* Sidebar */}
      <div
        style={{
          width: "280px",
          background: "#fff",
          borderRight: "1px solid #ddd",
          padding: "10px",
          overflowY: "auto",
          marginTop: !isConnected ? "40px" : "0",
        }}
      >
        <div
          style={{
            display: "flex",
            justifyContent: "space-between",
            alignItems: "center",
            marginBottom: "15px",
          }}
        >
          <h3 style={{ margin: 0 }}>Chat Rooms</h3>
          <button
            onClick={fetchChatRooms}
            disabled={isLoading || !isConnected}
            style={{
              padding: "5px 10px",
              borderRadius: "4px",
              border: "1px solid #4a63ff",
              background: "white",
              color: "#4a63ff",
              cursor: isLoading || !isConnected ? "not-allowed" : "pointer",
              fontSize: "12px",
              opacity: isLoading || !isConnected ? 0.6 : 1,
            }}
          >
            {isLoading ? "Loading..." : "Refresh"}
          </button>
        </div>

        {/* Debug info */}
        <div
          style={{
            fontSize: "11px",
            color: "#888",
            marginBottom: "10px",
            padding: "8px",
            background: "#f9f9f9",
            borderRadius: "4px",
          }}
        >
          Status: {isConnected ? "✅ Connected" : "❌ Disconnected"} | Rooms:{" "}
          {rooms.length}
        </div>

        {isLoading ? (
          <p style={{ color: "#777", padding: "20px", textAlign: "center" }}>
            Loading rooms...
          </p>
        ) : rooms.length === 0 ? (
          <p style={{ color: "#777", padding: "20px", textAlign: "center" }}>
            Tidak ada chat room.
            <br />
            {!isConnected && "Menunggu koneksi..."}
          </p>
        ) : (
          rooms.map((room) => (
            <div
              key={`${room.store_id}-${room.buyer_id}`}
              onClick={() => openRoom(room)}
              style={{
                padding: "12px",
                marginBottom: "6px",
                borderRadius: "6px",
                background:
                  selectedRoom?.store_id === room.store_id &&
                  selectedRoom?.buyer_id === room.buyer_id
                    ? "#e8ecff"
                    : "#f9f9f9",
                cursor: "pointer",
                border: "1px solid #ddd",
                transition: "background 0.2s",
              }}
              onMouseEnter={(e) => {
                if (
                  !(
                    selectedRoom?.store_id === room.store_id &&
                    selectedRoom?.buyer_id === room.buyer_id
                  )
                ) {
                  e.currentTarget.style.background = "#f0f0f0";
                }
              }}
              onMouseLeave={(e) => {
                if (
                  !(
                    selectedRoom?.store_id === room.store_id &&
                    selectedRoom?.buyer_id === room.buyer_id
                  )
                ) {
                  e.currentTarget.style.background = "#f9f9f9";
                }
              }}
            >
              <strong>{room.store_name || room.buyer_name}</strong>
              <br />
              <small style={{ color: "#888" }}>
                {room.last_message_at
                  ? new Date(room.last_message_at).toLocaleString("id-ID", {
                      day: "2-digit",
                      month: "short",
                      hour: "2-digit",
                      minute: "2-digit",
                    })
                  : "Belum ada chat"}
              </small>
            </div>
          ))
        )}
      </div>

      {/* Chat Window */}
      <div
        style={{
          flexGrow: 1,
          display: "flex",
          flexDirection: "column",
          marginTop: !isConnected ? "40px" : "0",
        }}
      >
        {/* Header */}
        <div
          style={{
            padding: "15px",
            borderBottom: "1px solid #ddd",
            background: "#fff",
          }}
        >
          {selectedRoom ? (
            <>
              <h3 style={{ margin: 0 }}>
                {selectedRoom.store_name || selectedRoom.buyer_name}
              </h3>
              {otherUserTyping && (
                <small style={{ color: "#4a63ff" }}>sedang mengetik...</small>
              )}
            </>
          ) : (
            <h3 style={{ margin: 0 }}>Pilih chat room</h3>
          )}
        </div>

        {/* Messages */}
        <div
          style={{
            flexGrow: 1,
            padding: "20px",
            overflowY: "auto",
            display: "flex",
            flexDirection: "column",
            gap: "10px",
          }}
        >
          {!selectedRoom && (
            <p style={{ color: "#777", margin: "auto", textAlign: "center" }}>
              Pilih room chat dari sidebar untuk memulai percakapan
            </p>
          )}

          {selectedRoom && messages.length === 0 && (
            <p style={{ color: "#777", margin: "auto", textAlign: "center" }}>
              Belum ada pesan. Mulai percakapan sekarang!
            </p>
          )}

          {selectedRoom &&
            messages.map((msg, idx) => (
              <div
                key={idx}
                style={{
                  alignSelf:
                    msg.sender_id === "me" ? "flex-end" : "flex-start",
                  background: msg.sender_id === "me" ? "#d1ffd6" : "#fff",
                  padding: "10px 12px",
                  borderRadius: "10px",
                  maxWidth: "60%",
                  border: "1px solid #ddd",
                  wordWrap: "break-word",
                }}
              >
                <div>{msg.content}</div>
                {msg.created_at && (
                  <small
                    style={{
                      display: "block",
                      marginTop: "4px",
                      color: "#888",
                      fontSize: "11px",
                    }}
                  >
                    {new Date(msg.created_at).toLocaleTimeString("id-ID", {
                      hour: "2-digit",
                      minute: "2-digit",
                    })}
                  </small>
                )}
              </div>
            ))}

          <div ref={messageEndRef} />
        </div>

        {/* Input */}
        {selectedRoom && (
          <div
            style={{
              display: "flex",
              padding: "12px",
              borderTop: "1px solid #ddd",
              background: "#fff",
            }}
          >
            <input
              value={input}
              onChange={handleInputChange}
              onKeyDown={handleKeyPress}
              placeholder="Ketik pesan..."
              disabled={!isConnected}
              style={{
                flexGrow: 1,
                padding: "10px",
                border: "1px solid #ccc",
                borderRadius: "6px",
                outline: "none",
                opacity: !isConnected ? 0.6 : 1,
              }}
            />
            <button
              onClick={handleSend}
              disabled={!input.trim() || !isConnected}
              style={{
                marginLeft: "10px",
                padding: "10px 16px",
                borderRadius: "6px",
                border: "none",
                background:
                  input.trim() && isConnected ? "#4a63ff" : "#ccc",
                color: "white",
                cursor:
                  input.trim() && isConnected ? "pointer" : "not-allowed",
                transition: "background 0.2s",
              }}
            >
              Send
            </button>
          </div>
        )}
      </div>
    </div>
  );
};

export default ChatPage;