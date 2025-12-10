import express from "express";
import multer from "multer";
import path from "path";
import { ensureChatUploadPath } from "../utils/file.js";
import pool from "../config/database.js";
import { getIO } from "../services/websocket.js";

const router = express.Router();

const storage = multer.diskStorage({
  destination: (req, file, cb) => {
    const { store_id, buyer_id } = req.body;
    console.log("[multer dest] body =", req.body);
    const dir = ensureChatUploadPath(store_id, buyer_id);
    console.log("[upload] saving to", dir);
    cb(null, dir);
  },

  filename: (req, file, cb) => {
    const ext = path.extname(file.originalname);
    const filename = Date.now() + ext;
    cb(null, filename);
  },
});

const upload = multer({ storage });

router.post("/upload-image", upload.single("image"), async (req, res) => {
  try {
    const { store_id, buyer_id, sender_id } = req.body;

    if (!req.file) {
      return res.status(400).json({ error: "No image uploaded" });
    }

    const imageUrl = `/uploads/chat/${store_id}/${buyer_id}/${req.file.filename}`;

    const result = await pool.query(
      `INSERT INTO Chat_Messages
        (store_id, buyer_id, sender_id, message_type, content)
       VALUES ($1, $2, $3, 'image', $4)
       RETURNING message_id, created_at`,
      [store_id, buyer_id, sender_id, imageUrl]
    );

    const saved = result.rows[0];

    // Emit WebSocket event
    const io = getIO();
    const room = `chat:${store_id}:${buyer_id}`;

    io.to(room).emit("chat:new_message", {
      message_id: saved.message_id,
      store_id,
      buyer_id,
      sender_id,
      content: imageUrl,
      message_type: "image",
      created_at: saved.created_at,
    });

    res.json({
      success: true,
      url: imageUrl,
    });

  } catch (err) {
    console.error("Upload error:", err);
    res.status(500).json({ error: "Image upload failed" });
  }
});

export default router;
