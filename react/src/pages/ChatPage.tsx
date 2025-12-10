import { useState, useEffect, useRef, useCallback } from "react";
import { useWebSocket } from "../hooks/useWebSocket";
import "../App.css";

export interface ChatRoomBase {
  store_id: number;
  buyer_id: number;
  last_message_at: string | null;
  last_message_preview?: string | null;
  unread_count?: number;
  store_logo_url?: string | null;
  buyer_avatar_url?: string | null;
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
  message_type: "text" | "image" | "product";
  product_id?: number | null;
  is_read?: boolean;
  created_at: string;
}

const PAGE_SIZE = 50;

const formatRelativeTime = (iso: string | null) => {
  if (!iso) return "";
  const date = new Date(iso);
  const now = new Date();

  const diffMs = now.getTime() - date.getTime();
  const diffMinutes = Math.floor(diffMs / (1000 * 60));
  const diffHours = Math.floor(diffMinutes / 60);
  const diffDays = Math.floor(diffHours / 24);

  if (diffMinutes < 1) return "Baru saja";
  if (diffMinutes < 60) return `${diffMinutes} menit lalu`;
  if (diffHours < 24) return `${diffHours} jam lalu`;
  if (diffDays === 1) return "Kemarin";

  const sameYear = now.getFullYear() === date.getFullYear();
  return date.toLocaleDateString("id-ID", {
    day: "2-digit",
    month: "short",
    ...(sameYear ? {} : { year: "numeric" }),
  });
};

const truncate = (text: string | null | undefined, max: number) => {
  if (!text) return "";
  return text.length > max ? text.slice(0, max) + "…" : text;
};

const ChatPage: React.FC = () => {
  const {
    isConnected,
    sendMessage,
    sendProductMessage,
    joinChatRoom,
    getChatRooms,
    onChatRooms,
    getMessages,
    sendTyping,
    onNewMessage,
    onChatJoined,
    onReadUpdate,
    onTyping,
    onChatError,
    onSavedMessages,
    onSessionUser,
    sendRead,
  } = useWebSocket();

  const [rooms, setRooms] = useState<ChatRoom[]>([]);
  const [selectedRoom, setSelectedRoom] = useState<ChatRoom | null>(null);

  // semua pesan di room aktif
  const [allMessages, setAllMessages] = useState<ChatMessage[]>([]);
  // pesan yang ditampilkan (window terakhir)
  const [messages, setMessages] = useState<ChatMessage[]>([]);
  const [visibleCount, setVisibleCount] = useState(PAGE_SIZE);

  const [input, setInput] = useState("");
  const [isTyping, setIsTyping] = useState(false);

  const [otherUserTyping, setOtherUserTyping] = useState(false);
  const [typingLabel, setTypingLabel] = useState<string | null>(null);

  const [error, setError] = useState<string | null>(null);
  const [isRoomsLoading, setIsRoomsLoading] = useState(true);
  const [isMessagesLoading, setIsMessagesLoading] = useState(false);
  const [isLoadingOlder, setIsLoadingOlder] = useState(false);

  const [myUserId, setMyUserId] = useState<number | null>(null);

  const [searchTerm, setSearchTerm] = useState("");
  const [debouncedSearch, setDebouncedSearch] = useState("");
  const [productSent, setProductSent] = useState(false);


  // TODO
  const [isBuyer] = useState<boolean>(true);

  const messageEndRef = useRef<HTMLDivElement>(null);
  const messagesContainerRef = useRef<HTMLDivElement>(null);
  const typingTimeoutRef = useRef<ReturnType<typeof setTimeout> | null>(null);
  const typingIndicatorTimeoutRef = useRef<ReturnType<
    typeof setTimeout
  > | null>(null);
  const fileInputRef = useRef<HTMLInputElement>(null);
  const autoOpenedRef = useRef(false);
  const lastReadRef = useRef<string | null>(null);

  const params = new URLSearchParams(window.location.search);
  const initialStore = params.get("store_id");
  const initialBuyer = params.get("buyer_id");
  const initialProductId = params.get("product_id");
  const initialProductName = params.get("product_name");
  const initialProductImage = params.get("product_image");
  const initialProductPrice = params.get("product_price");

  useEffect(() => {
    const off = onSessionUser((data: { userId: number }) => {
      console.log("Session user ID:", data.userId);
      setMyUserId(data.userId);
    });
    return off;
  }, [onSessionUser]);

  const scrollToBottom = () => {
    messageEndRef.current?.scrollIntoView({ behavior: "smooth" });
  };

  const prevMessagesLengthRef = useRef(0);

  useEffect(() => {
    if (!isLoadingOlder && messages.length > prevMessagesLengthRef.current) {
      scrollToBottom();
    }
    prevMessagesLengthRef.current = messages.length;
  }, [messages, isLoadingOlder]);

  const openRoom = useCallback((room: ChatRoom) => {
    console.log("Opening room:", room);
    setSelectedRoom(room);
    setAllMessages([]);
    setMessages([]);
    setVisibleCount(PAGE_SIZE);
    setOtherUserTyping(false);
    setProductSent(false);

    setRooms((prev) =>
      prev.map((r) =>
        r.store_id === room.store_id && r.buyer_id === room.buyer_id
          ? { ...r, unread_count: 0 }
          : r
      )
    );
  }, []);

  useEffect(() => {
    if (!isConnected) return;

    console.log("Connected! Fetching chat rooms...");
    // eslint-disable-next-line
    setIsRoomsLoading(true);
    getChatRooms();
  }, [isConnected, getChatRooms]);

  const computeVisibleMessages = useCallback(
    (all: ChatMessage[], count: number) => {
      const safeCount = Math.min(count, all.length);
      const start = Math.max(0, all.length - safeCount);
      return all.slice(start);
    },
    []
  );

  const fetchMessages = useCallback(() => {
    if (!isConnected) {
      console.log("Cannot fetch rooms: not connected");
      return;
    }
    if (!selectedRoom) {
      console.log("annot fetch messages: no room selected");
      return;
    }

    console.log("Manually requesting chat messages...");
    setIsMessagesLoading(true);
    setVisibleCount(PAGE_SIZE);
    getMessages(selectedRoom.store_id, selectedRoom.buyer_id);
  }, [isConnected, getMessages, selectedRoom]);

  const handleChatRooms = useCallback((roomsData: ChatRoom[]) => {
    console.log("Received chat rooms:", roomsData);

    const sorted = [...(roomsData || [])].sort((a, b) => {
      const ta = a.last_message_at ? new Date(a.last_message_at).getTime() : 0;
      const tb = b.last_message_at ? new Date(b.last_message_at).getTime() : 0;
      return tb - ta;
    });

    setRooms(sorted);
    setIsRoomsLoading(false);

    if (
      !autoOpenedRef.current &&
      initialStore &&
      initialBuyer
    ) {
      const room = roomsData.find(
        (r) =>
          String(r.store_id) === String(initialStore) &&
          String(r.buyer_id) === String(initialBuyer)
      );

      if (room) {
        console.log("🔍 Auto-opening room from URL (handleChatRooms):", room);
        openRoom(room);
        autoOpenedRef.current = true; 
      }
    }
  }, [initialBuyer, initialStore, openRoom]);

  const handleChatError = useCallback((errorData: { message: string }) => {
    console.error("Chat error:", errorData);
    setError(errorData.message);
    setTimeout(() => setError(null), 5000);
  }, []);

  const handleNewMessage = useCallback(
    (data: ChatMessage) => {
      console.log("New message received:", data);

      const newMsg: ChatMessage = {
        message_id: Number(data.message_id),
        store_id: Number(data.store_id),
        buyer_id: Number(data.buyer_id),
        sender_id: Number(data.sender_id),
        content: data.content,
        message_type: data.message_type,
        product_id: data.product_id,
        is_read: data.is_read,
        created_at: data.created_at || new Date().toISOString(),
      };

      setAllMessages((prevAll) => [...prevAll, newMsg]);

      setMessages((prevMsgs) => [...prevMsgs, newMsg]);

      setRooms((prevRooms) => {
        const updated = prevRooms.map((room) => {
          if (
            room.store_id === data.store_id &&
            room.buyer_id === data.buyer_id
          ) {
            const isIncoming =
              myUserId !== null && data.sender_id !== myUserId;
            const isActive =
              selectedRoom &&
              selectedRoom.store_id === room.store_id &&
              selectedRoom.buyer_id === room.buyer_id;

            return {
              ...room,
              last_message_at: newMsg.created_at,
              last_message_preview:
                newMsg.message_type === "text"
                  ? newMsg.content
                  : "[Gambar]",
              unread_count:
                isIncoming && !isActive
                  ? (room.unread_count || 0) + 1
                  : room.unread_count,
            };
          }
          return room;
        });

        return [...updated].sort((a, b) => {
          const ta = a.last_message_at
            ? new Date(a.last_message_at).getTime()
            : 0;
          const tb = b.last_message_at
            ? new Date(b.last_message_at).getTime()
            : 0;
          return tb - ta;
        });
      });
    },
    [myUserId, selectedRoom]  
  );


  const handleTyping = useCallback(
    (data: { userId: number; isTyping: boolean }) => {
      console.log("Typing indicator:", data);
      if (!selectedRoom) return;

      const otherName =
        selectedRoom.store_name || selectedRoom.buyer_name || "Pengguna";

      if (data.isTyping) {
        setOtherUserTyping(true);
        setTypingLabel(`${otherName} sedang mengetik…`);

        if (typingIndicatorTimeoutRef.current) {
          clearTimeout(typingIndicatorTimeoutRef.current);
        }
        typingIndicatorTimeoutRef.current = setTimeout(() => {
          setOtherUserTyping(false);
          setTypingLabel(null);
        }, 3000);
      } else {
        setOtherUserTyping(false);
        setTypingLabel(null);
      }
    },
    [selectedRoom]
  );

  const handleJoined = useCallback((data: { userId: number }) => {
    console.log("User joined:", data);
  }, []);

  const handleReadUpdate = useCallback(
    (data: { store_id: number; buyer_id: number; reader_id: number }) => {
      console.log("Read update:", data);
      if (!selectedRoom || !myUserId) return;

      // pastikan event ini untuk room yang lagi kebuka
      if (
        data.store_id !== selectedRoom.store_id ||
        data.buyer_id !== selectedRoom.buyer_id
      ) {
        return;
      }

      // kalau yang baca adalah kita sendiri, yaudah
      if (data.reader_id === myUserId) return;

      // update semua pesan yang dikirim oleh kita di allMessages dan messages
      setAllMessages((prevAll) =>
        prevAll.map((msg) =>
          msg.sender_id === myUserId ? { ...msg, is_read: true } : msg
        )
      );

      setMessages((prevMsgs) =>
        prevMsgs.map((msg) =>
          msg.sender_id === myUserId ? { ...msg, is_read: true } : msg
        )
      );
    },
    [selectedRoom, myUserId]  
  );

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
    setAllMessages([]);
    setMessages([]);
    setOtherUserTyping(false);

    const offSaved = onSavedMessages((savedMessages: ChatMessage[]) => {
      const sorted = [...savedMessages].sort((a, b) => {
        const ta = new Date(a.created_at).getTime();
        const tb = new Date(b.created_at).getTime();
        return ta - tb;
      });

      setAllMessages(sorted);

      const initialCount = Math.min(PAGE_SIZE, sorted.length);
      setVisibleCount(initialCount);
      setMessages(computeVisibleMessages(sorted, initialCount));

      // Update preview untuk room ini
      const last = sorted[sorted.length - 1];
      if (last) {
        setRooms((prevRooms) =>
          prevRooms.map((room) =>
            room.store_id === selectedRoom.store_id &&
            room.buyer_id === selectedRoom.buyer_id
              ? {
                  ...room,
                  last_message_at: last.created_at,
                  last_message_preview:
                    last.message_type === "text"
                      ? last.content
                      : "[Gambar]",
                }
              : room
          )
        );
      }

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
    isConnected, selectedRoom,onSavedMessages, onNewMessage,
    onTyping, onChatJoined, onReadUpdate, handleTyping, handleJoined, handleReadUpdate, 
    joinChatRoom, handleNewMessage, fetchMessages, computeVisibleMessages,
  ]);

  useEffect(() => {
    const t = setTimeout(() => {
      setDebouncedSearch(searchTerm.trim().toLowerCase());
    }, 300);
    return () => clearTimeout(t);
  }, [searchTerm]);

  useEffect(() => {
    if (!selectedRoom || !isConnected || !myUserId) return;
    if (!messages.length) return;

    const lastMsg = messages[messages.length - 1];

    // kalau pesan terakhir dari kita sendiri, ga usah kirim read
    if (lastMsg.sender_id === myUserId) return;

    const key = `${selectedRoom.store_id}:${selectedRoom.buyer_id}:${lastMsg.message_id}`;

    // kalau sudah pernah kirim read untuk message terakhir ini, jangan kirim lagi
    if (lastReadRef.current === key) return;

    lastReadRef.current = key;
    sendRead(selectedRoom.store_id, selectedRoom.buyer_id);
  }, [messages, selectedRoom, isConnected, myUserId, sendRead]);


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
    if (!input.trim() || !selectedRoom || !isConnected || !myUserId) return;

    console.log("Sending message:", input);

    if (isTyping) {
      setIsTyping(false);
      sendTyping(selectedRoom.store_id, selectedRoom.buyer_id, false);
    }

    // kalau chat dibuka dari halaman produk & produk belum dikirim, kirim dulu ---
    const isRoomFromProduct =
      initialStore &&
      initialBuyer &&
      initialProductId &&
      String(selectedRoom.store_id) === initialStore &&
      String(selectedRoom.buyer_id) === initialBuyer;

    if (isRoomFromProduct && !productSent) {
      console.log("Sending product first before text message");

      sendProductMessage(
        selectedRoom.store_id,
        selectedRoom.buyer_id,
        Number(initialProductId)
      );

      setProductSent(true);;
    }

    // kirim pesan text + optimistic UI ---
    const optimisticMsg: ChatMessage = {
      message_id: Date.now(), // temporary
      store_id: selectedRoom.store_id,
      buyer_id: selectedRoom.buyer_id,
      sender_id: myUserId,
      content: input,
      message_type: "text",
      product_id: null,
      is_read: false,
      created_at: new Date().toISOString(),
    };

    setAllMessages((prevAll) => {
      const newAll = [...prevAll, optimisticMsg];
      setMessages(computeVisibleMessages(newAll, visibleCount));
      return newAll;
    });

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
      formData.append("store_id", String(selectedRoom.store_id));
      formData.append("buyer_id", String(selectedRoom.buyer_id));
      formData.append("sender_id", String(myUserId));
      formData.append("image", file);

      const res = await fetch("/api/node/chat/upload-image", {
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

      // WebSocket akan kirim chat:new_message → kita ga perlu update manual
      e.target.value = "";
    } catch (err) {
      console.error("Upload image error:", err);
      setError("Gagal upload gambar");
    }
  };

  const handleMessagesScroll = (e: React.UIEvent<HTMLDivElement>) => {
    const el = e.currentTarget;
    if (el.scrollTop === 0 && allMessages.length > visibleCount && !isLoadingOlder) {
      setIsLoadingOlder(true);
      setTimeout(() => {
        setVisibleCount((prev) => {
          const newCount = Math.min(prev + PAGE_SIZE, allMessages.length);
          setMessages(computeVisibleMessages(allMessages, newCount));
          return newCount;
        });
        setIsLoadingOlder(false);
      }, 200); // wait sedikit
    }
  };

  const filteredRooms = rooms
    .filter((room) => {
      if (!debouncedSearch) return true;
      const name = (room.store_name || room.buyer_name || "").toLowerCase();
      return name.includes(debouncedSearch);
    })
    .sort((a, b) => {
      const ta = a.last_message_at ? new Date(a.last_message_at).getTime() : 0;
      const tb = b.last_message_at ? new Date(b.last_message_at).getTime() : 0;
      return tb - ta;
    });

  const shouldShowProductPreview =
    !!selectedRoom &&
    !!initialStore &&
    !!initialBuyer &&
    !!initialProductId &&
    String(selectedRoom.store_id) === initialStore &&
    String(selectedRoom.buyer_id) === initialBuyer &&
    !productSent && // ⬅️ pakai state, bukan ref
    !messages.some(
      (m) =>
        m.message_type === "product" &&
        m.product_id === Number(initialProductId)
    );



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

      {/* SIDEBAR */}
      <div
        style={{
          width: "320px",
          background: "#fff",
          borderRight: "1px solid #ddd",
          padding: "10px",
          overflowY: "auto",
          marginTop: !isConnected ? "40px" : "0",
          display: "flex",
          flexDirection: "column",
        }}
      >
        {/* Header + Chat Baru */}
        <div
          style={{
            display: "flex",
            justifyContent: "space-between",
            alignItems: "center",
            marginBottom: "10px",
          }}
        >
          <h3 style={{ margin: 0, color: "black" }}>Chat</h3>
          {isBuyer && (
            <button
              type="button"
              style={{
                padding: "6px 10px",
                borderRadius: "6px",
                border: "1px solid #4a63ff",
                background: "#4a63ff",
                color: "#fff",
                fontSize: "12px",
                cursor: "pointer",
              }}
              // TODO: buka modal "Chat Baru"
              onClick={() => alert("TODO: Modal 'Chat Baru' belum dihubungkan")}
            >
              Chat Baru
            </button>
          )}
        </div>

        {/* Search Box */}
        <div style={{ marginBottom: "10px" }}>
          <input
            type="text"
            placeholder="Cari toko / pembeli..."
            value={searchTerm}
            onChange={(e) => setSearchTerm(e.target.value)}
            style={{
              width: "100%",
              padding: "8px 10px",
              borderRadius: "6px",
              border: "1px solid #ccc",
              fontSize: "13px",
              background: "#f9f9f9",
            }}
          />
        </div>

        {/* Debug info */}
        <div
          style={{
            fontSize: "11px",
            color: "#888",
            marginBottom: "10px",
            padding: "6px 8px",
            background: "#f9f9f9",
            borderRadius: "4px",
          }}
        >
          Status: {isConnected ? "Connected" : "Disconnected"} | Rooms:{" "}
          {rooms.length}
        </div>

        {/* Room List / Empty State */}
        <div style={{ flexGrow: 1 }}>
          {isRoomsLoading ? (
            <p
              style={{ color: "black", padding: "20px", textAlign: "center" }}
            >
              Loading rooms...
            </p>
          ) : filteredRooms.length === 0 ? (
            <div
              style={{
                padding: "20px",
                textAlign: "center",
                color: "#555",
              }}
            >
              <p style={{ marginBottom: "8px" }}>Belum ada percakapan.</p>
              {isBuyer && (
                <button
                  type="button"
                  style={{
                    padding: "8px 14px",
                    borderRadius: "6px",
                    border: "none",
                    background: "#4a63ff",
                    color: "#fff",
                    fontSize: "13px",
                    cursor: "pointer",
                  }}
                  onClick={() =>
                    alert("TODO: Mulai Chat – buka modal pilih toko")
                  }
                >
                  Mulai Chat
                </button>
              )}
            </div>
          ) : (
            filteredRooms.map((room) => {
              const isActive =
                selectedRoom?.store_id === room.store_id &&
                selectedRoom?.buyer_id === room.buyer_id;

              const name = room.store_name || room.buyer_name || "Unknown";
              const timeLabel = formatRelativeTime(room.last_message_at);
              const preview = truncate(room.last_message_preview, 50);

              return (
                <div
                  key={`${room.store_id}-${room.buyer_id}`}
                  onClick={() => openRoom(room)}
                  style={{
                    display: "flex",
                    alignItems: "center",
                    padding: "10px",
                    marginBottom: "6px",
                    borderRadius: "8px",
                    background: isActive ? "#e8ecff" : "#f9f9f9",
                    cursor: "pointer",
                    border: isActive ? "1px solid #4a63ff" : "1px solid #ddd",
                    transition: "background 0.2s, border 0.2s",
                  }}
                >
                  {/* Avatar placeholder (logo toko / avatar buyer) */}
                  <div
                    style={{
                      width: 40,
                      height: 40,
                      borderRadius: "50%",
                      background: "#ddd",
                      marginRight: 10,
                      overflow: "hidden",
                      flexShrink: 0,
                    }}
                  >
                    {/* TODO: pakai logo store */}
                  </div>

                  {/* Text */}
                  <div style={{ flexGrow: 1, minWidth: 0 }}>
                    <div
                      style={{
                        display: "flex",
                        justifyContent: "space-between",
                        marginBottom: 4,
                      }}
                    >
                      <strong
                        style={{
                          color: "black",
                          fontSize: "14px",
                          whiteSpace: "nowrap",
                          overflow: "hidden",
                          textOverflow: "ellipsis",
                          marginRight: 8,
                        }}
                      >
                        {name}
                      </strong>
                      <span
                        style={{
                          fontSize: "11px",
                          color: "#888",
                          flexShrink: 0,
                        }}
                      >
                        {timeLabel}
                      </span>
                    </div>
                    <div
                      style={{
                        display: "flex",
                        justifyContent: "space-between",
                        alignItems: "center",
                      }}
                    >
                      <span
                        style={{
                          fontSize: "12px",
                          color: "#666",
                          whiteSpace: "nowrap",
                          overflow: "hidden",
                          textOverflow: "ellipsis",
                          marginRight: 8,
                        }}
                      >
                        {preview || "Belum ada pesan"}
                      </span>

                      {room.unread_count && room.unread_count > 0 && (
                        <span
                          style={{
                            minWidth: 18,
                            padding: "2px 6px",
                            borderRadius: "999px",
                            background: "#ff4d4f",
                            color: "#fff",
                            fontSize: "11px",
                            textAlign: "center",
                          }}
                        >
                          {room.unread_count}
                        </span>
                      )}
                    </div>
                  </div>
                </div>
              );
            })
          )}
        </div>
      </div>

      {/* MAIN PANEL */}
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
            padding: "12px 16px",
            borderBottom: "1px solid #ddd",
            background: "#fff",
            display: "flex",
            alignItems: "center",
            gap: 10,
          }}
        >
          {selectedRoom ? (
            <>
              {/* Avatar header */}
              <div
                style={{
                  width: 36,
                  height: 36,
                  borderRadius: "50%",
                  background: "#ddd",
                  flexShrink: 0,
                }}
              />
              <div style={{ display: "flex", flexDirection: "column" }}>
                <h3 style={{ margin: 0, color: "black", fontSize: 16 }}>
                  {selectedRoom.store_name || selectedRoom.buyer_name}
                </h3>
                {typingLabel && (
                  <small style={{ color: "#4a63ff" }}>{typingLabel}</small>
                )}
              </div>
            </>
          ) : (
            <h3 style={{ margin: 0 }}>Pilih chat room</h3>
          )}
        </div>

        {/* Messages */} 
        <div
          ref={messagesContainerRef}
          onScroll={handleMessagesScroll}
          style={{
            flexGrow: 1,
            padding: "16px",
            overflowY: "auto",
            display: "flex",
            flexDirection: "column",
            gap: "10px",
            background: "#eef0f3",
          }}
        >
          
          {!selectedRoom && (
            <p style={{ color: "black", margin: "auto", textAlign: "center" }}>
              Pilih room chat dari sidebar untuk memulai percakapan
            </p>
          )}

          {selectedRoom && isMessagesLoading && (
            <div style={{ width: "100%" }}>
              {/* Skeleton 3 bubble */}
              {[0, 1, 2].map((i) => (
                <div
                  key={i}
                  style={{
                    marginBottom: 10,
                    display: "flex",
                    justifyContent: i % 2 === 0 ? "flex-start" : "flex-end",
                  }}
                >
                  <div
                    style={{
                      width: "60%",
                      height: 40,
                      borderRadius: 10,
                      background:
                        "linear-gradient(90deg, #e0e0e0 25%, #f0f0f0 50%, #e0e0e0 75%)",
                      backgroundSize: "200% 100%",
                      animation: "loading-pulse 1.4s ease infinite",
                    }}
                  />
                </div>
              ))}
            </div>
          )}

          {selectedRoom &&
            !isMessagesLoading &&
            messages.length === 0 && (
              <p
                style={{ color: "black", margin: "auto", textAlign: "center" }}
              >
                Belum ada pesan. Mulai percakapan sekarang!
              </p>
            )}

            {selectedRoom && shouldShowProductPreview && (
              <div
                style={{
                  alignSelf: "flex-start",
                  maxWidth: "70%",
                  display: "flex",
                  flexDirection: "column",
                }}
              >
                <div
                  style={{
                    background: "#ffffff",
                    borderRadius: 14,
                    border: "1px solid #ddd",
                    padding: "10px 12px",
                    display: "flex",
                    gap: 10,
                  }}
                >
                  {initialProductImage && (
                    <img
                      src={initialProductImage}
                      alt={initialProductName || "Produk"}
                      style={{
                        width: 56,
                        height: 56,
                        borderRadius: 8,
                        objectFit: "cover",
                        flexShrink: 0,
                      }}
                    />
                  )}
                  <div style={{ flex: 1, minWidth: 0 }}>
                    <div
                      style={{
                        fontSize: 13,
                        fontWeight: 600,
                        color: "#000",
                        marginBottom: 4,
                      }}
                    >
                      {initialProductName || `Produk #${initialProductId}`}
                    </div>
                    {initialProductPrice && (
                      <div
                        style={{
                          fontSize: 13,
                          color: "#4a63ff",
                          marginBottom: 4,
                        }}
                      >
                        Rp {Number(initialProductPrice).toLocaleString("id-ID")}
                      </div>
                    )}
                    <div style={{ fontSize: 12, color: "#666" }}>
                      Produk yang kamu tanyakan
                    </div>
                  </div>
                </div>
                <small
                  style={{
                    marginTop: 4,
                    color: "#999",
                    fontSize: 11,
                  }}
                >
                  Produk akan ikut terkirim bersama pesan pertama kamu
                </small>
              </div>
            )}


          {selectedRoom &&
            !isMessagesLoading &&
            messages.map((msg) => {
              const isMe = myUserId !== null && msg.sender_id === myUserId;
              const isRead = !!msg.is_read; 
              const statusIcon = isMe ? (isRead ? "✓✓" : "✓") : "";

              if (msg.message_type === "product") {
                return (
                  <div
                    key={msg.message_id}
                    style={{
                      alignSelf: "flex-start",
                      maxWidth: "70%",
                      display: "flex",
                      flexDirection: "column",
                    }}
                  >
                    <div
                      style={{
                        background: "#ffffff",
                        borderRadius: 14,
                        border: "1px solid #ddd",
                        padding: "10px 12px",
                      }}
                    >
                      <div
                        style={{
                          fontSize: 12,
                          color: "#666",
                          marginBottom: 4,
                        }}
                      >
                        Produk yang dibicarakan
                      </div>
                      <div
                        style={{
                          fontSize: 13,
                          fontWeight: 600,
                          color: "#000",
                        }}
                      >
                        Produk #{msg.product_id}
                      </div>
                    </div>
                    {msg.created_at && (
                      <small
                        style={{
                          marginTop: 4,
                          color: "#666",
                          fontSize: 11,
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
              }

              return (
                <div
                  key={msg.message_id}
                  style={{
                    alignSelf: isMe ? "flex-end" : "flex-start",
                    maxWidth: "65%",
                    display: "flex",
                    flexDirection: "column",
                    alignItems: isMe ? "flex-end" : "flex-start",
                  }}
                >
                  <div
                    style={{
                      background: isMe ? "#4a63ff" : "#ffffff",
                      color: isMe ? "#fff" : "#000",
                      padding: "8px 12px",
                      borderRadius: 14,
                      border: isMe ? "none" : "1px solid #ddd",
                      wordWrap: "break-word",
                    }}
                  >
                    {msg.message_type === "text" && <div>{msg.content}</div>}

                    {msg.message_type === "image" && (
                      <img
                        src={msg.content}
                        alt="image message"
                        style={{
                          maxWidth: "220px",
                          borderRadius: "8px",
                          display: "block",
                        }}
                      />
                    )}
                  </div>
                  {msg.created_at && (
                    <small
                      style={{
                        marginTop: 4,
                        color: "#666",
                        fontSize: 11,
                        display: "flex",
                        alignItems: "center",
                        gap: 4,
                      }}
                    >
                      {statusIcon && (
                        <span
                          style={{
                            color: isRead ? "#6ceaeaff" : "#b4b4b4ff",
                          }}
                        >
                          {statusIcon}
                        </span>
                      )}
                      <span>
                        {new Date(msg.created_at).toLocaleTimeString("id-ID", {
                          hour: "2-digit",
                          minute: "2-digit",
                        })}
                      </span>
                    </small>
                  )}
                </div>
              );
            })}

          {selectedRoom && otherUserTyping && (
            <div
              style={{
                alignSelf: "flex-start",
                background: "#ffffff",
                color: "#000",
                padding: "8px 12px",
                borderRadius: 14,
                border: "1px solid #ddd",
                maxWidth: "50%",
                wordWrap: "break-word",
                fontStyle: "italic",
              }}
            >
              Sedang mengetik...
            </div>
          )}

          <div ref={messageEndRef} />
        </div>

        {/* Input */}
        {selectedRoom && (
          <div
            style={{
              display: "flex",
              padding: "10px 12px",
              borderTop: "1px solid #ddd",
              background: "#fff",
              alignItems: "center",
              gap: 8,
            }}
          >
            <input
              type="file"
              accept="image/*"
              onChange={handleImageUpload}
              style={{ display: "none" }}
              ref={fileInputRef}
            />

            <button
              type="button"
              onClick={() => fileInputRef.current?.click()}
              style={{
                border: "none",
                background: "transparent",
                fontSize: 20,
                cursor: "pointer",
              }}
            >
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
                padding: "8px 10px",
                border: "1px solid #ccc",
                borderRadius: "16px",
                outline: "none",
                opacity: !isConnected ? 0.6 : 1,
                background: "white",
                color: "black",
                fontSize: 14,
              }}
            />
            <button
              onClick={handleSend}
              disabled={!input.trim() || !isConnected}
              style={{
                padding: "8px 14px",
                borderRadius: "16px",
                border: "none",
                background:
                  input.trim() && isConnected ? "#4a63ff" : "#ccc",
                color: "white",
                cursor:
                  input.trim() && isConnected ? "pointer" : "not-allowed",
                fontSize: 14,
              }}
            >
              Kirim
            </button>
          </div>
        )}
      </div>
    </div>
  );
};

export default ChatPage;
