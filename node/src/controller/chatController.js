import pool from "../config/database.js";
import { getIO } from "../services/websocket.js";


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
