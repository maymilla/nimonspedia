import { useState, useEffect, useRef } from "react";

import {
  connectWebSocket,
  joinChatRoom,
  sendMessage as wsSendMessage,
  onNewMessage,
  onChatRooms,
  removeAllListeners,
} from "../services/websocket";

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
}


const ChatPage: React.FC = () => {
  const [rooms, setRooms] = useState<ChatRoom[]>([]);
  const [selectedRoom, setSelectedRoom] = useState<ChatRoom | null>(null);
  const [messages, setMessages] = useState<ChatMessage[]>([]);
  const [input, setInput] = useState("");

  const messageEndRef = useRef<HTMLDivElement>(null);

  const scrollToBottom = () => {
    messageEndRef.current?.scrollIntoView({ behavior: "smooth" });
  };

  useEffect(() => {
    connectWebSocket();

    onChatRooms((roomsData: ChatRoom[]) => {
      setRooms(roomsData);
    });

    return () => {
      removeAllListeners();
    };
  }, []);

  useEffect(() => {
    onNewMessage((data: IncomingMessagePayload) => {
      if (!selectedRoom) return;

      const newMsg: ChatMessage = {
        sender_id: data.userId,
        content: data.message,
      };

      setMessages((prev) => [...prev, newMsg]);
      scrollToBottom();
    });
  }, [selectedRoom]);

  const openRoom = (room: ChatRoom) => {
    setSelectedRoom(room);
    setMessages([]);

    joinChatRoom(room.store_id, room.buyer_id);
  };

  const handleSend = () => {
    if (!input.trim() || !selectedRoom) return;

    const newLocalMessage: ChatMessage = {
      sender_id: "me",
      content: input,
    };

    wsSendMessage(selectedRoom.store_id, selectedRoom.buyer_id, input);

    setMessages((prev) => [...prev, newLocalMessage]);
    setInput("");
    scrollToBottom();
  };

  return (
    <div style={{ display: "flex", height: "100vh", background: "#f6f6f6" }}>
      {/* Sidebar */}
      <div
        style={{
          width: "280px",
          background: "#fff",
          borderRight: "1px solid #ddd",
          padding: "10px",
          overflowY: "auto",
        }}
      >
        <h3>Chat Rooms</h3>

        {rooms.map((room) => (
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
            }}
          >
            <strong>{room.store_name || room.buyer_name}</strong>
            <br />
            <small>{room.last_message_at || "Belum ada chat"}</small>
          </div>
        ))}
      </div>

      {/* Chat Window */}
      <div style={{ flexGrow: 1, display: "flex", flexDirection: "column" }}>
        {/* Header */}
        <div
          style={{
            padding: "15px",
            borderBottom: "1px solid #ddd",
            background: "#fff",
          }}
        >
          {selectedRoom ? (
            <h3>
              Chat dengan {selectedRoom.store_name || selectedRoom.buyer_name}
            </h3>
          ) : (
            <h3>Belum ada ruang chat yang dipilih</h3>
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
            <p style={{ color: "#777", margin: "auto" }}>
              Pilih room chat dari sidebar untuk memulai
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
                }}
              >
                {msg.content}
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
              onChange={(e) => setInput(e.target.value)}
              onKeyDown={(e) => e.key === "Enter" && handleSend()}
              placeholder="Ketik pesan..."
              style={{
                flexGrow: 1,
                padding: "10px",
                border: "1px solid #ccc",
                borderRadius: "6px",
              }}
            />
            <button
              onClick={handleSend}
              style={{
                marginLeft: "10px",
                padding: "10px 16px",
                borderRadius: "6px",
                border: "none",
                background: "#4a63ff",
                color: "white",
                cursor: "pointer",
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
