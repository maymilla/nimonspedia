import { useEffect, useState } from 'react';

interface CountdownTimerProps {
  endTime?: string | null;
  variant?: 'active' | 'scheduled';
  onExpire?: () => void;
  noBids?: boolean; // For active auctions with no bids yet
}

export default function CountdownTimer({
  endTime,
  onExpire,
  noBids = false,
}: CountdownTimerProps) {
  const [timeLeft, setTimeLeft] = useState<{
    days: number;
    hours: number;
    minutes: number;
    seconds: number;
    total: number;
  }>({ days: 0, hours: 0, minutes: 0, seconds: 0, total: 0 });

  useEffect(() => {
    if (!endTime || noBids) return;

    const calculateTimeLeft = () => {
      const endTimestamp = new Date(endTime).getTime();
      const now = Date.now();
      const difference = endTimestamp - now;

      if (difference <= 0) {
        setTimeLeft({ days: 0, hours: 0, minutes: 0, seconds: 0, total: 0 });
        if (onExpire) onExpire();
        return;
      }

      const days = Math.floor(difference / (1000 * 60 * 60 * 24));
      const hours = Math.floor((difference % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
      const minutes = Math.floor((difference % (1000 * 60 * 60)) / (1000 * 60));
      const seconds = Math.floor((difference % (1000 * 60)) / 1000);

      setTimeLeft({ days, hours, minutes, seconds, total: difference });
    };

    calculateTimeLeft();
    const interval = setInterval(calculateTimeLeft, 1000);

    return () => clearInterval(interval);
  }, [endTime, onExpire, noBids]);

  // Show "Mulai bid pertama" for active auctions with no bids
  if (noBids) {
    return <span style={{ fontWeight: 600 }}>Mulai bid pertama</span>;
  }

  const formatTime = () => {
    const parts = [];
    if (timeLeft.days > 0) parts.push(`${timeLeft.days}h`);
    if (timeLeft.hours > 0 || timeLeft.days > 0) parts.push(`${timeLeft.hours}j`);
    if (timeLeft.minutes > 0 || timeLeft.hours > 0 || timeLeft.days > 0)
      parts.push(`${timeLeft.minutes}m`);
    parts.push(`${timeLeft.seconds}d`);
    return parts.join(' ');
  };

  if (timeLeft.total === 0) {
    return <span style={{ fontWeight: 600 }}>0 Detik</span>;
  }

  return <span style={{ fontWeight: 600 }}>{formatTime()}</span>;
}
