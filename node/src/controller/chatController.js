// node/src/controllers/chatController.js
import pool from "../config/database.js";
import { getIO } from "../services/websocket.js";

// asumsi kamu punya middleware HTTP auth yang set req.user
// { user_id, role }
export const uploadChatImageHandler = async (req, res) => {
  try {
    const { store_id, buyer_id } = req.body;
    const file = req.file;
    console.log("[upload] req.file", req.file);


    // Sesuaikan dengan middleware auth HTTP kamu
    const userId = req.user?.user_id;
    const userRole = req.user?.role;

    if (!userId) {
      return res.status(401).json({ message: "Unauthorized" });
    }

    if (!store_id || !buyer_id || !file) {
      return res
        .status(400)
        .json({ message: "store_id, buyer_id dan file image wajib diisi" });
    }

    const storeIdNum = Number(store_id);
    const buyerIdNum = Number(buyer_id);

    // (Opsional) validasi role sama seperti di chat:message
    if (userRole === "BUYER" && userId !== buyerIdNum) {
      return res.status(403).json({ message: "Unauthorized buyer" });
    }

    if (userRole === "SELLER") {
      const store = await pool.query(
        `SELECT user_id FROM Store WHERE store_id = $1`,
        [storeIdNum]
      );
      if (!store.rows[0] || store.rows[0].user_id !== userId) {
        return res.status(403).json({ message: "Unauthorized seller" });
      }
    }

    // path yang nantinya diakses client
    const relativePath = `/uploads/chat/${storeIdNum}/${buyerIdNum}/${file.filename}`;

    // Insert ke Chat_Messages
    const insertResult = await pool.query(
      `INSERT INTO Chat_Messages
        (store_id, buyer_id, sender_id, message_type, content, product_id)
       VALUES ($1, $2, $3, $4, $5, $6)
       RETURNING message_id, store_id, buyer_id, sender_id,
                 message_type, content, product_id, is_read, created_at`,
      [storeIdNum, buyerIdNum, userId, "image", relativePath, null]
    );

    const messageRow = insertResult.rows[0];

    // Update last_message_at di Chat_Room
    await pool.query(
      `UPDATE Chat_Room
         SET last_message_at = $3, updated_at = $3
       WHERE store_id = $1 AND buyer_id = $2`,
      [storeIdNum, buyerIdNum, messageRow.created_at]
    );

    // Broadcast ke room chat:store:buyer
    const io = getIO();
    const room = `chat:${storeIdNum}:${buyerIdNum}`;

    io.to(room).emit("chat:new_message", messageRow);

    return res.status(201).json({ message: messageRow });
  } catch (err) {
    console.error("[chat] upload image error:", err);
    return res.status(500).json({ message: "Gagal upload gambar." });
  }
};
