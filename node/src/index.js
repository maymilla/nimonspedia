import express from 'express';
import { createServer } from 'http';
import cors from 'cors';
import dotenv from 'dotenv';
import cookieParser from 'cookie-parser';
import { initializeWebSocket } from './services/websocket.js';
import { initializeActiveAuctionTimeouts } from './controllers/auctionController.js';
import adminRoutes from './routes/admin.js';
import auctionRoutes from './routes/auction.js';
import pushRoutes from './routes/push.js';
import chatRoutes from './routes/chatRoutes.js';
import productRoutes from './routes/productRoutes.js';
import { fileURLToPath } from "url";
import path from "path";

// Load environment variables
dotenv.config();

const app = express();
const server = createServer(app);
const PORT = process.env.NODE_PORT || 3001;

// static untuk file upload
const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

app.use(
  "/uploads/chat",
  express.static(path.join(process.cwd(), "uploads", "chat"))
);


// Middleware
app.use(cors({
  origin: '*', // Configure properly in production
  credentials: true,
}));
app.use(cookieParser());
app.use(express.json());
app.use(express.urlencoded({ extended: true }));

// Request logging
app.use((req, res, next) => {
  console.log(`${req.method} ${req.path}`);
  next();
});

// Health check endpoint
app.get("/health", (req, res) => {
  res.json({
    status: "ok",
    service: "nimonspedia-node",
    timestamp: new Date(),
  });
});

// API Routes
app.use('/admin', adminRoutes);
app.use('/auctions', auctionRoutes);
app.use('/push', pushRoutes); // Push notification routes
app.use("/chat", chatRoutes);
app.use('/products', productRoutes);

// Webhook routes (for payment, etc.)
app.post("/webhook/payment", (req, res) => {
  // TODO: Implement payment webhook logic
  console.log("Payment webhook received:", req.body);
  res.json({ status: "received" });
});

// 404 handler
app.use((req, res) => {
  res.status(404).json({ error: "Not found" });
});

// Error handler
app.use((err, req, res, next) => {
  console.error("Error:", err);
  res.status(500).json({ error: "Internal server error" });
});

// Initialize WebSocket
initializeWebSocket(server);

// Initialize auction timeouts for active auctions
initializeActiveAuctionTimeouts();

// Start server
server.listen(PORT, () => {
  console.log(`🚀 Node.js server running on port ${PORT}`);
  console.log(`📡 WebSocket server ready at ws://localhost:${PORT}/ws/`);
  console.log(`🎯 Auction API available at http://localhost:${PORT}/auctions`);
});

// Graceful shutdown
process.on("SIGTERM", () => {
  console.log("SIGTERM received, shutting down gracefully...");
  server.close(() => {
    console.log("Server closed");
    process.exit(0);
  });
});
