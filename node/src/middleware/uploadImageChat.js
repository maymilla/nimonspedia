import multer from "multer";
import path from "path";
import fs from "fs";

const uploadsBaseDir = path.join(process.cwd(), "uploads", "chat");

const storage = multer.diskStorage({
  destination: (req, file, cb) => {
    const { store_id, buyer_id } = req.body;

    // fallback biar gak null
    const storeId = store_id || "unknown_store";
    const buyerId = buyer_id || "unknown_buyer";

    const dest = path.join(uploadsBaseDir, String(storeId), String(buyerId));

    fs.mkdirSync(dest, { recursive: true });
    cb(null, dest);
  },
  filename: (req, file, cb) => {
    const ext = path.extname(file.originalname) || ".jpg";
    const unique = Date.now() + "-" + Math.round(Math.random() * 1e9);
    cb(null, unique + ext);
  },
});

const fileFilter = (req, file, cb) => {
  if (!file.mimetype.startsWith("image/")) {
    return cb(new Error("File harus berupa gambar"), false);
  }
  cb(null, true);
};

export const uploadChatImage = multer({
  storage,
  fileFilter,
  limits: { fileSize: 5 * 1024 * 1024 }, // 5MB
});
