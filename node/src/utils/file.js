import fs from "fs";
import path from "path";

export function ensureChatUploadPath(store_id, buyer_id) {
  const baseDir = path.join(process.cwd(), "uploads", "chat");
  const dir = path.join(baseDir, String(store_id), String(buyer_id));

  if (!fs.existsSync(dir)) {
    fs.mkdirSync(dir, { recursive: true });
  }

  console.log("[upload] saving to dir:", dir); 
  return dir;
}
