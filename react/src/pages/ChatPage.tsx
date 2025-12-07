import { useState, useEffect, useRef } from "react";
import type { KeyboardEvent, ChangeEvent } from "react";
import { useParams } from "react-router-dom";

import {
  initializeWebSocket,
  connectWebSocket,
  joinChatRoom,
  sendMessage as wsSendMessage,
  sendTyping,
  onNewMessage,
  onTyping,
  onChatError,
  removeAllListeners,
} from "../services/websocket";

import "../App.css";

interface Message {
  id: number;
  text: string;
  type: "left" | "right";
}

export default function ChatPage() {
  const [inputMessage, setInputMessage] = useState<string>("");
  const [messages, setMessages] = useState<Message[]>([]);
  const [typingUser, setTypingUser] = useState<boolean>(false);
  const [error, setError] = useState<string>("");

  const messagesEndRef = useRef<HTMLDivElement | null>(null);
  const MAX_MESSAGE_LENGTH = 500;

  const { store_id, buyer_id } = useParams<{ store_id: string; buyer_id: string }>();
  const myUserId = buyer_id;

  const scrollToBottom = () => {
    setTimeout(() => {
      messagesEndRef.current?.scrollIntoView({ behavior: "smooth" });
    }, 50);
  };

  useEffect(scrollToBottom, [messages]);

  useEffect(() => {
    initializeWebSocket();
    connectWebSocket();

    if (!store_id || !buyer_id) {
      console.error("store_id atau buyer_id tidak ditemukan.");
      return;
    }

    joinChatRoom(store_id, buyer_id);

    onNewMessage((data) => {
      setMessages((prev) => [
        ...prev,
        {
          id: Date.now(),
          text: data.message,
          type: data.userId === myUserId ? "right" : "left",
        },
      ]);
    });

    onTyping((data) => {
      if (data.userId !== myUserId) {
        setTypingUser(data.isTyping);
        if (data.isTyping) {
          setTimeout(() => setTypingUser(false), 1500);
        }
      }
    });

    onChatError((err) => {
      setError(err.message || "Terjadi kesalahan.");
    });

    return () => {
      removeAllListeners();
    };
  }, [store_id, buyer_id]);

  const sendMessage = () => {
    if (!inputMessage.trim()) {
      setError("Pesan tidak boleh kosong.");
      return;
    }

    const msg = inputMessage.trim();
    setInputMessage("");

    setMessages((prev) => [
      ...prev,
      { id: Date.now(), text: msg, type: "right" },
    ]);

    wsSendMessage(store_id!, buyer_id!, msg);
  };

  const handleKeyPress = (e: KeyboardEvent<HTMLInputElement>) => {
    if (e.key === "Enter") sendMessage();
  };

  const handleInputChange = (e: ChangeEvent<HTMLInputElement>) => {
    const value = e.target.value;

    if (value.length > MAX_MESSAGE_LENGTH) return;

    setInputMessage(value);
    setError("");

    sendTyping(store_id!, buyer_id!, true);

    if (value.length > MAX_MESSAGE_LENGTH - 50) {
      setError(`${MAX_MESSAGE_LENGTH - value.length} karakter tersisa`);
    }
  };

  return (
    <div className="chat-container">

      {/* CHAT LIST / SIDEBAR (tidak dihapus) */}
      <div className="chat-list">
        <div className="chat-header">Chat</div>

        <div className="room">
          <div>
            <div className="room-name">Nimon Shop</div>
            <div className="room-preview">Halo, ada yang bisa dibantu?</div>
          </div>
          <div className="timestamp">2m</div>
        </div>

        <div className="room">
          <div>
            <div className="room-name">Banana Store</div>
            <div className="room-preview">Sip bro!</div>
          </div>
          <div className="timestamp">10m</div>
        </div>
      </div>

      {/* CHAT ROOM */}
      <div className="chat-room">
        <div className="chat-title">Chat</div>

        <div className="messages">
          {messages.map((msg) => (
            <div key={msg.id} className={`message ${msg.type}`}>
              {msg.text}
            </div>
          ))}

          {typingUser && (
            <div className="message left typing-indicator">Sedang mengetik...</div>
          )}

          <div ref={messagesEndRef} />
        </div>

        <div className="input-area">
          {error && <div className="error-message">{error}</div>}

          <div className="input-and-button">
            <input
              type="text"
              value={inputMessage}
              onChange={handleInputChange}
              onKeyPress={handleKeyPress}
              placeholder="Tulis pesan..."
            />
            <button onClick={sendMessage}>Kirim</button>
          </div>
        </div>
      </div>
    </div>
  );
}