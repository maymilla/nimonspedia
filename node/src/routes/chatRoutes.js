import express from "express";
import multer from "multer";
import path from "path";
import { ensureChatUploadPath } from "../utils/file.js";
import { uploadChatImage, getAvailableStoresForChat, createOrGetChatRoom } from "../controller/chatController.js";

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

router.post("/upload-image", upload.single("image"), uploadChatImage);
router.get("/available-stores", getAvailableStoresForChat);
router.post("/rooms", express.json(), createOrGetChatRoom);

export default router;
