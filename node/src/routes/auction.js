import express from 'express';
import { requireSession } from '../middleware/session.js';
import {
  getAuctions,
  getAuctionDetail,
  getBidHistory,
  placeBid,
  cancelAuction,
  endAuction,
} from '../controllers/auctionController.js';

const router = express.Router();

// Public routes
router.get('/', getAuctions);
router.get('/:auctionId', getAuctionDetail);
router.get('/:auctionId/bids', getBidHistory);

// Protected routes (require PHP session via PHPSESSID cookie, NOT JWT)
router.post('/:auctionId/bid', requireSession, placeBid);
router.post('/:auctionId/cancel', requireSession, cancelAuction);
router.post('/:auctionId/end', requireSession, endAuction);

export default router;
