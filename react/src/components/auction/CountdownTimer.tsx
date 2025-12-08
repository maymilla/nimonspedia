import { useEffect, useState } from 'react';

interface CountdownTimerProps {
  endTime: string;
  variant?: 'active' | 'scheduled';
  onExpire?: () => void;
}

export default function CountdownTimer({
  endTime,
  onExpire,
}: CountdownTimerProps) {
  const [timeLeft, setTimeLeft] = useState<{
    days: number;
    hours: number;
    minutes: number;
    seconds: number;
    total: number;
  }>({ days: 0, hours: 0, minutes: 0, seconds: 0, total: 0 });

  useEffect(() => {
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
  }, [endTime, onExpire]);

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
