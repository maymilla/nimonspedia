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
  message_id: number;
  store_id: number;
  buyer_id: number;
  sender_id: number;
  content: string;
  message_type: "text" | "image";
  product_id?: number | null;
  is_read?: boolean;
  created_at: string;
}


const ChatPage: React.FC = () => {
  const { isConnected, sendMessage, joinChatRoom, getChatRooms,
     onChatRooms, getMessages, sendTyping, onNewMessage, onChatJoined, 
     onReadUpdate, onTyping, onChatError, onSavedMessages, onSessionUser } = useWebSocket();

  const [rooms, setRooms] = useState<ChatRoom[]>([]);
  const [selectedRoom, setSelectedRoom] = useState<ChatRoom | null>(null);
  const [messages, setMessages] = useState<ChatMessage[]>([]);
  const [input, setInput] = useState("");
  const [isTyping, setIsTyping] = useState(false);
  const [otherUserTyping, setOtherUserTyping] = useState(false);
  const [error, setError] = useState<string | null>(null);
  const [isRoomsLoading, setIsRoomsLoading] = useState(true);
  
  const [isMessagesLoading, setIsMessagesLoading] = useState(false);
  const [myUserId, setMyUserId] = useState<number | null>(null);
  
  const messageEndRef = useRef<HTMLDivElement>(null);
  const typingTimeoutRef = useRef<ReturnType<typeof setTimeout> | null>(null);
  const fileInputRef = useRef<HTMLInputElement>(null);

  const params = new URLSearchParams(window.location.search);
  const initialStore = params.get("store_id");
  const initialBuyer = params.get("buyer_id");


  useEffect(() => {
    const off = onSessionUser((data) => {
      console.log("Session user ID:", data.userId);
      setMyUserId(data.userId);
    });
    return off;
  }, [onSessionUser]);

  const scrollToBottom = () => {
    messageEndRef.current?.scrollIntoView({ behavior: "smooth" });
  };

  useEffect(() => {
    scrollToBottom();
  }, [messages]);

  // const fetchChatRooms = useCallback(() => {
  //   if (!isConnected) {
  //     console.log(" Cannot fetch rooms: not connected");
  //     return;
  //   }

  //   console.log("Manually requesting chat rooms...");
  //   setIsRoomsLoading(true);
  //   getChatRooms()
  // }, [isConnected, getChatRooms]);

  useEffect(() => {
    if (!isConnected) return;

    console.log("Connected! Fetching chat rooms...");
    console.log("Requesting chat rooms...");

    // eslint-disable-next-line
    setIsRoomsLoading(true);
    getChatRooms();
  }, [isConnected, getChatRooms ]);

  const fetchMessages = useCallback(() => {
    if (!isConnected) {
      console.log("❌ Cannot fetch rooms: not connected");
      return;
    }

    if (!selectedRoom) {
      console.log("❌ Cannot fetch messages: no room selected");
      return;
    }

    console.log("📤 Manually requesting chat messages...");
    setIsMessagesLoading(true);
    getMessages(selectedRoom.store_id, selectedRoom.buyer_id)
  }, [isConnected, getMessages, selectedRoom]);

  const handleChatRooms = useCallback((roomsData: ChatRoom[]) => {
    console.log("Received chat rooms:", roomsData);
    setRooms(roomsData || []);
    setIsRoomsLoading(false);
  }, []);

  const handleChatError = useCallback((errorData: { message: string }) => {
    console.error("Chat error:", errorData);
    setError(errorData.message);
    setTimeout(() => setError(null), 5000);
  }, []);

  const handleNewMessage = useCallback((data: ChatMessage) => {
    console.log("New message received:", data);

    const newMsg: ChatMessage = {
      message_id: data.message_id,
      store_id: data.store_id,
      buyer_id: data.buyer_id,
      sender_id: data.sender_id,
      content: data.content,
      message_type: data.message_type,
      created_at: data.created_at || new Date().toISOString(),
    };


    setMessages((prev) => [...prev, newMsg]);
  }, []);

  const handleTyping = useCallback((data: { userId: number; isTyping: boolean }) => {
    console.log("Typing indicator:", data);
    setOtherUserTyping(data.isTyping);
  }, []);

  const handleJoined = useCallback((data: { userId: number }) => {
    console.log("User joined:", data);
  }, []);

  const handleReadUpdate = useCallback((data: { userId: number }) => {
    console.log("Read update:", data);
  }, []);

  useEffect(() => {
    if (!isConnected) return;

    console.log("Setting up chat event listeners...");

    const offRooms = onChatRooms(handleChatRooms);
    const offError = onChatError(handleChatError);

    return () => {
      console.log("Cleaning up chat event listeners...");
      offRooms();
      offError();
    };
  }, [isConnected, onChatRooms, onChatError, handleChatRooms, handleChatError]);


  useEffect(() => {
    if (!isConnected || !selectedRoom) return;

    console.log("Setting up room-specific listeners for:", selectedRoom);

    // eslint-disable-next-line
    setMessages([]);
    setOtherUserTyping(false);

    const offSaved = onSavedMessages((savedMessages: ChatMessage[]) => {
      const mapped: ChatMessage[] = savedMessages.map((m) => ({
        message_id: m.message_id,
        store_id: m.store_id,
        buyer_id: m.buyer_id,
        sender_id: m.sender_id,
        content: m.content,
        message_type: m.message_type,
        created_at: m.created_at,
      }));

      console.log("Setting saved messages:", mapped);
      setMessages(mapped);
      setIsMessagesLoading(false);
    });

    const offNew = onNewMessage(handleNewMessage);

    const offTyping = onTyping(handleTyping);
    const offJoined = onChatJoined(handleJoined);
    const offRead = onReadUpdate(handleReadUpdate);

    joinChatRoom(selectedRoom.store_id, selectedRoom.buyer_id);
    fetchMessages();

    return () => {
      console.log("Cleaning up room listeners");
      offSaved();
      offNew();
      offTyping();
      offJoined();
      offRead();
    };
  }, [
    isConnected,
    selectedRoom,
    onSavedMessages,
    onNewMessage,
    onTyping,
    onChatJoined,
    onReadUpdate,
    handleTyping,
    handleJoined,
    handleReadUpdate,
    joinChatRoom,
    getMessages,
    handleNewMessage,
    fetchMessages,
    myUserId
  ]);

  // Auto-scroll when messages change
  useEffect(() => {
    scrollToBottom();
  }, [messages]);

  const openRoom = useCallback(
    (room: ChatRoom) => {
      console.log("Opening room:", room);
      setSelectedRoom(room);
      setMessages([]);
      setOtherUserTyping(false);
    },
    []
  );

  useEffect(() => {
    if (!isConnected) return;
    if (!initialStore || !initialBuyer) return;
    if (rooms.length === 0) return;

    // Cari room yang sesuai
    const room = rooms.find(
      (r) =>
        String(r.store_id) === String(initialStore) &&
        String(r.buyer_id) === String(initialBuyer)
    );

    if (room) {
      console.log("🔍 Auto-opening room from URL:", room);
      // eslint-disable-next-line
      openRoom(room);
    }
  }, [rooms, isConnected, initialStore, initialBuyer, openRoom]);


  const handleInputChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    const value = e.target.value;
    setInput(value);

    if (!selectedRoom || !isConnected) return;

    if (value.length > 0 && !isTyping) {
      setIsTyping(true);
      sendTyping(selectedRoom.store_id, selectedRoom.buyer_id, true);
    }

    if (typingTimeoutRef.current) {
      clearTimeout(typingTimeoutRef.current);
    }

    typingTimeoutRef.current = setTimeout(() => {
      setIsTyping(false);
      if (selectedRoom && isConnected) {
        sendTyping(selectedRoom.store_id, selectedRoom.buyer_id, false);
      }
    }, 2000);
  };

  const handleSend = () => {
    if (!input.trim() || !selectedRoom || !isConnected) return;

    console.log("Sending message:", input);

    if (isTyping) {
      setIsTyping(false);
      sendTyping(selectedRoom.store_id, selectedRoom.buyer_id, false);
    }

    const newLocalMessage: ChatMessage = {
      message_id: 0,  // Temporary ID
      store_id: selectedRoom.store_id,
      buyer_id: selectedRoom.buyer_id,
      sender_id: myUserId || 0,
      content: input,
      message_type: "text",
      product_id: null,
      is_read: false,
      created_at: new Date().toISOString(),
    };

    setMessages((prev) => [...prev, newLocalMessage]);

    sendMessage(selectedRoom.store_id, selectedRoom.buyer_id, input);

    setInput("");
  };

  const handleKeyPress = (e: React.KeyboardEvent<HTMLInputElement>) => {
    if (e.key === "Enter" && !e.shiftKey) {
      e.preventDefault();
      handleSend();
    }
  };

  const handleImageUpload = async (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    if (!file || !selectedRoom || !isConnected) return;

    try {
      const formData = new FormData();
      formData.append("image", file);
      formData.append("store_id", String(selectedRoom.store_id));
      formData.append("buyer_id", String(selectedRoom.buyer_id));

      // sesuaikan base URL: kalau nginx sudah proxy /api ke node,
      // ini cukup "/api/chat/upload-image"
      const res = await fetch("/api/chat/upload-image", {
        method: "POST",
        body: formData,
        credentials: "include",
      });

      if (!res.ok) {
        const data = await res.json().catch(() => ({}));
        console.error("Upload gagal:", data);
        setError(data.message || "Gagal upload gambar");
        return;
      }

      // Tidak wajib update state di sini, karena WebSocket akan kirim
      // chat:new_message dengan message_type = "image".
      // Tapi kalau mau optimistik, bisa parse response:
      const { message } = await res.json();
      setMessages(prev => [...prev, message]);
      

      e.target.value = "";
    } catch (err) {
      console.error("Upload image error:", err);
      setError("Gagal upload gambar");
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
          <h3 style={{ margin: 0, color: "black" }}>Chat Rooms</h3>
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
          Status: {isConnected ? "Connected" : "Disconnected"} | Rooms:{" "}
          {rooms.length}
        </div>

        {isRoomsLoading ? (
          <p style={{ color: "black", padding: "20px", textAlign: "center" }}>
            Loading rooms...
          </p>
        ) : rooms.length === 0 ? (
          <p style={{ color: "black", padding: "20px", textAlign: "center" }}>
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
              <strong style={{ color: "black" }}>{room.store_name || room.buyer_name}</strong>
              <br />
              <small style={{ color: "black" }}>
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
              <h3 style={{ margin: 0, color: "black" }}>
                {selectedRoom.store_name || selectedRoom.buyer_name}
              </h3>
              {otherUserTyping && (
                <small style={{ color: "black" }}>sedang mengetik...</small>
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
            <p style={{ color: "black", margin: "auto", textAlign: "center" }}>
              Pilih room chat dari sidebar untuk memulai percakapan
            </p>
          )}

          {selectedRoom && isMessagesLoading && (
            <p style={{ color: "black", margin: "auto", textAlign: "center" }}>
              Memuat pesan...
            </p>
          )}

          {selectedRoom && !isMessagesLoading && messages.length === 0 && (
            <p style={{ color: "black", margin: "auto", textAlign: "center" }}>
              Belum ada pesan. Mulai percakapan sekarang!
            </p>
          )}

          {selectedRoom &&
            !isMessagesLoading &&
            messages.map((msg, idx: number) => {
              const isMe = myUserId !== null && msg.sender_id === myUserId;

              return (
                <div
                  key={msg.message_id ?? idx}
                  style={{
                    alignSelf: isMe ? "flex-end" : "flex-start",
                    background: isMe ? "#d1ffd6" : "#fff",
                    padding: "10px 12px",
                    borderRadius: "10px",
                    maxWidth: "60%",
                    border: "1px solid #ddd",
                    wordWrap: "break-word",
                    color: "black",
                  }}
                >
                  {msg.message_type === "text" && (
                    <div>{msg.content}</div>
                  )}

                  {msg.message_type === "image" && (
                    <img
                      src={msg.content}
                      alt="image message"
                      style={{
                        maxWidth: "200px",
                        borderRadius: "8px",
                        display: "block"
                      }}
                    />
                  )}

                  {msg.created_at && (
                    <small
                      style={{
                        display: "block",
                        marginTop: "4px",
                        color: "#888",
                        fontSize: "11px",
                        textAlign: isMe ? "right" : "left",
                      }}
                    >
                      {new Date(msg.created_at).toLocaleTimeString("id-ID", {
                        hour: "2-digit",
                        minute: "2-digit",
                      })}
                    </small>
                  )}
                </div>
              );
            })}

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
              type="file"
              accept="image/*"
              onChange={handleImageUpload}
              style={{ display: "none" }}
              ref={fileInputRef}
            />

            <button onClick={() => fileInputRef.current?.click()}>
              📎
            </button>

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
                background:"white",
                color:"black"   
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