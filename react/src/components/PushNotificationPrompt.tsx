import { useState, useEffect } from 'react';
import { usePushNotifications } from '../hooks/usePushNotifications';
import '../styles/push-notification-prompt.css';

export default function PushNotificationPrompt() {
  const [showPrompt, setShowPrompt] = useState(false);
  const [isDismissed, setIsDismissed] = useState(false);
  const { 
    isSupported, 
    isSubscribed, 
    permission, 
    subscribe, 
    isLoading 
  } = usePushNotifications();

  useEffect(() => {
    // Check if user has dismissed the prompt before
    const dismissed = localStorage.getItem('push_notification_dismissed');
    
    // Show prompt if:
    // 1. Push is supported
    // 2. User is not subscribed
    // 3. Permission is not denied
    // 4. User hasn't dismissed it
    if (isSupported && !isSubscribed && permission !== 'denied' && !dismissed) {
      // Delay showing prompt by 5 seconds to not be intrusive
      const timer = setTimeout(() => {
        setShowPrompt(true);
      }, 5000);

      return () => clearTimeout(timer);
    }
  }, [isSupported, isSubscribed, permission]);

  const handleEnable = async () => {
    const success = await subscribe();
    if (success) {
      setShowPrompt(false);
    }
  };

  const handleDismiss = () => {
    setShowPrompt(false);
    setIsDismissed(true);
    localStorage.setItem('push_notification_dismissed', 'true');
  };

  const handleLater = () => {
    setShowPrompt(false);
    // Don't save to localStorage so it shows again on next visit
  };

  if (!showPrompt || isDismissed) {
    return null;
  }

  return (
    <div className="push-notification-overlay">
      <div className="push-notification-prompt">
        <div className="push-notification-icon">🔔</div>
        <h3 className="push-notification-title">Aktifkan Notifikasi?</h3>
        <p className="push-notification-description">
          Dapatkan notifikasi real-time untuk:
        </p>
        <ul className="push-notification-features">
          <li>Status lelang dan bid baru</li>
          <li>Perubahan status pesanan</li>
          <li>Pesan chat dari penjual/pembeli</li>
        </ul>
        <div className="push-notification-actions">
          <button 
            onClick={handleEnable}
            disabled={isLoading}
            className="push-notification-button push-notification-button--primary"
          >
            {isLoading ? 'Mengaktifkan...' : 'Aktifkan Notifikasi'}
          </button>
          <button 
            onClick={handleLater}
            className="push-notification-button push-notification-button--secondary"
          >
            Nanti Saja
          </button>
          <button 
            onClick={handleDismiss}
            className="push-notification-button push-notification-button--text"
          >
            Jangan Tanya Lagi
          </button>
        </div>
      </div>
    </div>
  );
}
