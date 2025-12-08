import jwt from 'jsonwebtoken';
import redisClient from '../config/redis.js';

// JWT verification for Admin routes ONLY
export const verifyJWT = (req, res, next) => {
  // Try to get token from Authorization header or cookie
  let token = req.headers.authorization?.split(' ')[1]; // Bearer <token>
  
  if (!token) {
    // Try to get from cookie
    token = req.cookies?.auth_token;
  }

  if (!token) {
    return res.status(401).json({ error: 'No token provided' });
  }

  try {
    const decoded = jwt.verify(token, process.env.JWT_SECRET || 'your-secret-key');
    req.user = {
      user_id: decoded.user_id,
      role: decoded.role,
      email: decoded.email,
    };
    next();
  } catch (error) {
    return res.status(401).json({ error: 'Invalid or expired token' });
  }
};

// Verify user is ADMIN (use after verifyJWT)
export const verifyAdminRole = (req, res, next) => {
  if (req.user.role !== 'ADMIN') {
    return res.status(403).json({ error: 'Access denied. Admin only.' });
  }
  next();
};

// Verify PHP session from Redis (for WebSocket and Auction APIs)
export const verifySession = async (sessionId) => {
  try {
    const sessionKey = `PHPREDIS_SESSION:${sessionId}`;
    const sessionData = await redisClient.get(sessionKey);

    if (!sessionData) {
      return null;
    }

    // Parse PHP session data (simplified - you may need a proper PHP session parser)
    // For now, we assume session data contains user_id and role
    const parsedSession = parsePhpSession(sessionData);
    
    // Reject ADMIN from using WebSocket/Auctions
    if (parsedSession && parsedSession.role === 'ADMIN') {
      return null;
    }
    
    return parsedSession;
  } catch (error) {
    console.error('Session verification error:', error);
    return null;
  }
};

// Simple PHP session parser (you may need to enhance this)
function parsePhpSession(sessionString) {
  try {
    // PHP session format: key|value;key|value;
    const data = {};
    const matches = sessionString.matchAll(/(\w+)\|([^;]+);/g);
    
    for (const match of matches) {
      const key = match[1];
      let value = match[2];
      
      // Try to parse serialized values
      if (value.startsWith('s:')) {
        // String format - s:length:"value"
        const stringMatch = value.match(/s:\d+:"(.+)"/);
        value = stringMatch ? stringMatch[1] : value;
      } else if (value.startsWith('i:')) {
        // Integer format - i:value;
        value = parseInt(value.substring(2));
      }
      
      data[key] = value;
    }
    
    return data;
  } catch (error) {
    console.error('Error parsing PHP session:', error);
    return null;
  }
}
