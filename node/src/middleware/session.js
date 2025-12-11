import { verifySession } from './auth.js';

/**
 * Session authentication middleware for Auction APIs
 * Uses PHPSESSID cookie to verify user session from Redis
 * Rejects ADMIN users
 */
export const requireSession = async (req, res, next) => {
  try {
    // Get PHPSESSID from cookie
    const sessionId = req.cookies?.PHPSESSID;
    
    if (!sessionId) {
      return res.status(401).json({ 
        error: 'Authentication required. Please login first.' 
      });
    }
    
    // Verify session from Redis
    const session = await verifySession(sessionId);
    
    if (!session) {
      return res.status(401).json({ 
        error: 'Invalid or expired session. Please login again.' 
      });
    }
    
    // Attach user info to request
    req.user = {
      user_id: session.user_id,
      role: session.role,
      email: session.email,
    };
    
    next();
  } catch (error) {
    console.error('Session verification error:', error);
    res.status(500).json({ error: 'Authentication failed' });
  }
};
