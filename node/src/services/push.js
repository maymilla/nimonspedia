import webpush from 'web-push';
import pool from '../config/database.js';
import dotenv from 'dotenv';

dotenv.config();

// Configure VAPID details
// Check if push notifications are enabled (VAPID keys configured)
const isPushEnabled = !!(process.env.VAPID_PUBLIC_KEY && process.env.VAPID_PRIVATE_KEY);

if (isPushEnabled) {
  webpush.setVapidDetails(
    process.env.VAPID_EMAIL || 'mailto:admin@nimonspedia.com',
    process.env.VAPID_PUBLIC_KEY,
    process.env.VAPID_PRIVATE_KEY
  );
  console.log('Push notifications enabled');
} else {
  console.warn('Push notifications disabled - VAPID keys not configured');
}

/**
 * Send push notification to a user
 * @param {number} userId - User ID to send notification to
 * @param {object} payload - Notification payload
 * @param {string} notificationType - Type of notification (chat, auction, order)
 */
export const sendPushNotification = async (userId, payload, notificationType) => {
  // Skip if push notifications are not enabled
  if (!isPushEnabled) {
    return { sent: 0, failed: 0, skipped: 1, reason: 'Push notifications not configured' };
  }

  try {
    // Get user's push preferences
    const preferencesQuery = `
      SELECT * FROM Push_Preferences
      WHERE user_id = $1
    `;
    const preferencesResult = await pool.query(preferencesQuery, [userId]);
    
    // Check if user has preferences set and if this notification type is enabled
    if (preferencesResult.rows.length > 0) {
      const preferences = preferencesResult.rows[0];
      
      // Map notification types to preference columns
      const preferenceMap = {
        chat: 'chat_enabled',
        auction: 'auction_enabled',
        order: 'order_enabled'
      };
      
      const preferenceKey = preferenceMap[notificationType];
      
      // If preference exists and is disabled, don't send notification
      if (preferenceKey && !preferences[preferenceKey]) {
        console.log(`Push notification skipped for user ${userId} - ${notificationType} disabled`);
        return { sent: 0, failed: 0, skipped: 1 };
      }
    }

    // Get all push subscriptions for this user
    const subscriptionsQuery = `
      SELECT subscription_id, endpoint, p256dh_key, auth_key
      FROM Push_Subscriptions
      WHERE user_id = $1
    `;
    const subscriptionsResult = await pool.query(subscriptionsQuery, [userId]);

    if (subscriptionsResult.rows.length === 0) {
      console.log(`No push subscriptions found for user ${userId}`);
      return { sent: 0, failed: 0, skipped: 0 };
    }

    const pushPromises = subscriptionsResult.rows.map(async (subscription) => {
      const pushSubscription = {
        endpoint: subscription.endpoint,
        keys: {
          p256dh: subscription.p256dh_key,
          auth: subscription.auth_key
        }
      };

      try {
        const payloadString = JSON.stringify(payload);
        console.log(`Sending push notification to user ${userId}:`, payloadString);
        
        await webpush.sendNotification(
          pushSubscription,
          payloadString
        );
        console.log(`Push notification sent to user ${userId} (subscription ${subscription.subscription_id})`);
        return { success: true };
      } catch (error) {
        console.error(`Failed to send push to subscription ${subscription.subscription_id}:`, error.message);
        
        // If subscription is invalid or expired, delete it
        if (error.statusCode === 410 || error.statusCode === 404) {
          await pool.query(
            'DELETE FROM Push_Subscriptions WHERE subscription_id = $1',
            [subscription.subscription_id]
          );
          console.log(`Deleted invalid subscription ${subscription.subscription_id}`);
        }
        
        return { success: false };
      }
    });

    const results = await Promise.all(pushPromises);
    const sent = results.filter(r => r.success).length;
    const failed = results.filter(r => !r.success).length;

    return { sent, failed, skipped: 0 };
  } catch (error) {
    console.error('Error sending push notification:', error);
    throw error;
  }
};

/**
 * Send notification to multiple users
 * @param {number[]} userIds - Array of user IDs
 * @param {object} payload - Notification payload
 * @param {string} notificationType - Type of notification
 */
export const sendPushToUsers = async (userIds, payload, notificationType) => {
  const results = await Promise.all(
    userIds.map(userId => sendPushNotification(userId, payload, notificationType))
  );

  const summary = results.reduce(
    (acc, result) => ({
      sent: acc.sent + result.sent,
      failed: acc.failed + result.failed,
      skipped: acc.skipped + result.skipped
    }),
    { sent: 0, failed: 0, skipped: 0 }
  );

  console.log(`Push notification summary: ${summary.sent} sent, ${summary.failed} failed, ${summary.skipped} skipped`);
  return summary;
};

/**
 * Create notification payload
 */
export const createNotificationPayload = (type, data) => {
  const payloads = {
    chat: {
      title: `${data.senderName} mengirim pesan`,
      body: data.message,
      icon: '/icon-192.png',
      badge: '/badge-72.png',
      tag: `chat-${data.roomId}-${data.messageId}`,
      data: {
        type: 'chat',
        roomId: data.roomId,
        storeId: data.storeId,
        buyerId: data.buyerId,
        url: `/chat?store_id=${data.storeId}&buyer_id=${data.buyerId}`
      }
    },
    
    auction_outbid: {
      title: 'Anda Terkalahkan!',
      body: `Bid Anda untuk ${data.productName} telah terkalahkan. Bid baru: Rp ${Number(data.newBidAmount || 0).toLocaleString('id-ID')}`,
      icon: '/icon-192.png',
      badge: '/badge-72.png',
      tag: `auction-${data.auctionId}`,
      data: {
        type: 'auction',
        auctionId: data.auctionId,
        url: `/auction/${data.auctionId}`
      }
    },
    
    auction_win: {
      title: 'Selamat! Anda Menang Lelang!',
      body: `Anda memenangkan lelang ${data.productName} dengan bid Rp ${Number(data.winningBid || 0).toLocaleString('id-ID')}`,
      icon: '/icon-192.png',
      badge: '/badge-72.png',
      tag: `auction-${data.auctionId}`,
      data: {
        type: 'auction',
        auctionId: data.auctionId,
        url: `/auction/${data.auctionId}`
      }
    },
    
    auction_ending_soon: {
      title: 'Lelang Hampir Berakhir!',
      body: `Lelang ${data.productName} akan berakhir dalam ${data.timeRemaining}`,
      icon: '/icon-192.png',
      badge: '/badge-72.png',
      tag: `auction-${data.auctionId}`,
      data: {
        type: 'auction',
        auctionId: data.auctionId,
        url: `/auction/${data.auctionId}`
      }
    },
    
    order_status: {
      title: `Pesanan ${data.status === 'approved' ? 'Disetujui' : data.status === 'rejected' ? 'Ditolak' : data.status === 'on_delivery' ? 'Sedang Dikirim' : 'Diterima'}`,
      body: `Pesanan #${data.orderId} ${data.statusMessage}`,
      icon: '/icon-192.png',
      badge: '/badge-72.png',
      tag: `order-${data.orderId}`,
      data: {
        type: 'order',
        orderId: data.orderId,
        url: data.isSeller ? `/ordermanagement` : `/orderhistory`
      }
    }
  };

  return payloads[type] || {
    title: 'Notifikasi Baru',
    body: data.message || 'Anda memiliki notifikasi baru',
    icon: '/icon-192.png',
    data: { type: 'general' }
  };
};

export default {
  sendPushNotification,
  sendPushToUsers,
  createNotificationPayload
};
