import pool from "../config/database.js";
import { getIO } from "../services/websocket.js";
import { sendPushNotification, createNotificationPayload } from '../services/push.js';

export const uploadChatImage = async (req, res) => {
  try {
    const { store_id, buyer_id, sender_id } = req.body;

    if (!store_id || !buyer_id || !sender_id) {
      return res.status(400).json({ error: "store_id, buyer_id, dan sender_id wajib diisi" });
    }
    if (!req.file) {
      return res.status(400).json({ error: "No image uploaded" });
    }

    const imageUrl = `/uploads/chat/${store_id}/${buyer_id}/${req.file.filename}`;

    // Simpan ke DB
    const result = await pool.query(
      `INSERT INTO Chat_Messages
        (store_id, buyer_id, sender_id, message_type, content)
       VALUES ($1, $2, $3, 'image', $4)
       RETURNING message_id, store_id, buyer_id, sender_id, message_type, content, is_read, created_at`,
      [store_id, buyer_id, sender_id, imageUrl]
    );

    const saved = result.rows[0];

    const io = getIO();
    const room = `chat:${saved.store_id}:${saved.buyer_id}`;
    io.to(room).emit("chat:new_message", {
      message_id: saved.message_id,
      store_id: Number(saved.store_id),
      buyer_id: Number(saved.buyer_id),
      sender_id: Number(saved.sender_id),
      message_type: saved.message_type,
      content: saved.content,
      is_read: saved.is_read,
      created_at: saved.created_at,
    });

    const receiverId = saved.sender_id === buyer_id ? storeOwnerId : buyer_id;

    const senderRes = await pool.query(
      `SELECT name FROM "User" WHERE user_id = $1`,
      [saved.sender_id]
    );

    const payload = createNotificationPayload('chat', {
      senderName: senderRes.rows[0].name,
      message: saved.message_type === 'image' ? '📷 Mengirim gambar' : saved.content,
      roomId: `${saved.store_id}:${saved.buyer_id}`,
      storeId: saved.store_id,
      buyerId: saved.buyer_id,
      messageId: new Date().toISOString(),
    });

    sendPushNotification(receiverId, payload, 'chat')
      .catch(err => console.error('Chat push failed:', err));

    return res.json({
      success: true,
      url: imageUrl,
      message: {
        message_id: saved.message_id,
        store_id: Number(saved.store_id),
        buyer_id: Number(saved.buyer_id),
        sender_id: Number(saved.sender_id),
        message_type: saved.message_type,
        content: saved.content,
        is_read: saved.is_read,
        created_at: saved.created_at,
      },
    });
  } catch (err) {
    console.error("Upload image controller error:", err);
    return res.status(500).json({ error: "Image upload failed" });
  }
};

export const getAvailableStoresForChat = async (req, res) => {
  try {
    const buyerIdFromUser = req.user?.user_id;
    const buyerIdFromQuery = req.query.buyer_id;
    const buyerId = Number(buyerIdFromUser || buyerIdFromQuery);

    if (!buyerId) return res.status(401).json({ error: "Unauthorized" });

    const sql = `
      SELECT s.store_id, s.store_name, s.store_logo_path
      FROM Store s
      WHERE NOT EXISTS (
        SELECT 1 FROM Chat_Room cr
        WHERE cr.store_id = s.store_id
          AND cr.buyer_id = $1
      )
      ORDER BY s.store_name ASC
    `;
    const result = await pool.query(sql, [buyerId]);
    res.json({ stores: result.rows });
  } catch (err) {
    console.error("Error getAvailableStoresForChat:", err);
    res.status(500).json({ error: "Failed to fetch stores" });
  }
};


export const createOrGetChatRoom = async (req, res) => {
  try {
    const { store_id, buyer_id } = req.body;

    if (!buyer_id) return res.status(401).json({ error: "Unauthorized" });

    if (!store_id) return res.status(400).json({ error: "store_id is required" });

    const storeRes = await pool.query(
      `SELECT store_id, store_name, user_id FROM Store WHERE store_id = $1`,
      [store_id]
    );
    if (!storeRes.rows[0]) return res.status(404).json({ error: "Store not found" });

    const seller_id = storeRes.rows[0].user_id;

    await pool.query(
      `INSERT INTO Chat_Room (store_id, buyer_id, last_message_at)
       VALUES ($1, $2, NULL)
       ON CONFLICT (store_id, buyer_id)
       DO UPDATE SET updated_at = NOW()`,
      [store_id, buyer_id]
    );

    const roomRes = await pool.query(
      `SELECT cr.store_id, cr.buyer_id, cr.last_message_at, s.store_name
       FROM Chat_Room cr
       JOIN Store s ON s.store_id = cr.store_id
       WHERE cr.store_id = $1 AND cr.buyer_id = $2`,
      [store_id, buyer_id]
    );

    const io = getIO();

    io.to(`user:${seller_id}`).emit("chat:rooms_refresh");
    io.to(`user:${buyer_id}`).emit("chat:rooms_refresh");
    console.log("[CHAT] refresh emitted to:", `user:${seller_id}`, "buyer:", `user:${buyer_id}`);

    res.json({ room: roomRes.rows[0] });
  } catch (err) {
    console.error("Error createOrGetChatRoom:", err);
    res.status(500).json({ error: "Failed to create chat room" });
  }
};
