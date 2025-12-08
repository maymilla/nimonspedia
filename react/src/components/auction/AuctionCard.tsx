import { useNavigate } from 'react-router-dom';
import CountdownTimer from './CountdownTimer.tsx';

interface AuctionCardProps {
  auction: {
    auction_id: number;
    product_id: number;
    product_name: string;
    product_image?: string;
    store_id: number;
    store_name: string;
    current_price: number;
    starting_price: number;
    start_time: string;
    end_time?: string;
    status: 'scheduled' | 'active' | 'ended' | 'cancelled';
    bidders_count?: number;
  };
}

export default function AuctionCard({ auction }: AuctionCardProps) {
  const navigate = useNavigate();

  const handleClick = (e: React.MouseEvent) => {
    // Don't navigate if clicking on the store link
    if ((e.target as HTMLElement).closest('a')) {
      return;
    }
    navigate(`/auction/${auction.auction_id}`);
  };

  const formatPrice = (price: number) => {
    return new Intl.NumberFormat('id-ID', {
      style: 'currency',
      currency: 'IDR',
      minimumFractionDigits: 0,
    }).format(price);
  };

  const getStatusBadge = () => {
    const badges = {
      scheduled: { text: 'AKAN DATANG', color: 'white', bgColor: 'var(--info)' },
      active: { text: 'LIVE', color: 'white', bgColor: 'var(--danger)' },
      ended: { text: 'BERAKHIR', color: 'white', bgColor: 'var(--neutral-600)' },
      cancelled: { text: 'DIBATALKAN', color: 'white', bgColor: 'var(--neutral-600)' },
    };
    const badge = badges[auction.status];
    return (
      <div 
        style={{
          position: 'absolute',
          top: '12px',
          left: '12px',
          backgroundColor: badge.bgColor,
          color: badge.color,
          padding: '6px 12px',
          borderRadius: '6px',
          fontSize: '0.75rem',
          fontWeight: '700',
          display: 'flex',
          alignItems: 'center',
          gap: '6px',
          zIndex: 10,
        }}
      >
        {auction.status === 'active' && (
          <span style={{
            width: '8px',
            height: '8px',
            borderRadius: '50%',
            backgroundColor: 'white',
            display: 'inline-block',
          }}></span>
        )}
        {badge.text}
      </div>
    );
  };

  return (
    <div
      onClick={handleClick}
      className="auction-card cursor-pointer"
    >
      <div style={{ position: 'relative', overflow: 'hidden' }}>
        <img
          src={auction.product_image || '/placeholder-product.png'}
          alt={auction.product_name}
          style={{ width: '100%', height: '220px', objectFit: 'cover', display: 'block' }}
        />
        
        {/* Status Badge - Top Left */}
        {getStatusBadge()}
        
        {/* Countdown Timer Overlay - Bottom Left for Active Auctions */}
        {auction.status === 'active' && auction.end_time && (
          <div style={{
            position: 'absolute',
            bottom: '12px',
            left: '12px',
            backgroundColor: 'var(--danger)',
            color: 'white',
            padding: '8px 12px',
            borderRadius: '6px',
            fontSize: '0.875rem',
            fontWeight: '700',
            zIndex: 10,
          }}>
            <div style={{ display: 'flex', flexDirection: 'column', alignItems: 'flex-start' }}>
              <span style={{ fontSize: '0.65rem', marginBottom: '2px' }}>Berakhir dalam</span>
              <CountdownTimer endTime={auction.end_time} />
            </div>
          </div>
        )}
        
        {/* Scheduled Timer Overlay */}
        {auction.status === 'scheduled' && (
          <div style={{
            position: 'absolute',
            bottom: '12px',
            left: '12px',
            backgroundColor: 'var(--info)',
            color: 'white',
            padding: '8px 12px',
            borderRadius: '6px',
            fontSize: '0.875rem',
            fontWeight: '700',
            zIndex: 10,
          }}>
            <div style={{ display: 'flex', flexDirection: 'column', alignItems: 'flex-start' }}>
              <span style={{ fontSize: '0.65rem', marginBottom: '2px' }}>Dimulai dalam</span>
              <CountdownTimer endTime={auction.start_time} variant="scheduled" />
            </div>
          </div>
        )}
      </div>

      <div className="p-4">
        {/* Product Name */}
        <h3 className="font-semibold mb-2" style={{ 
          fontSize: '0.95rem', 
          lineHeight: '1.4',
          color: 'var(--text-primary)',
          maxHeight: '2.8em',
          overflow: 'hidden',
        }}>
          {auction.product_name}
        </h3>
        
        {/* Store Name */}
        <a 
          href={`/store/${auction.store_id}`}
          className="hover:underline block mb-3"
          style={{ color: 'var(--text-secondary)', fontSize: '0.8125rem' }}
        >
          {auction.store_name}
        </a>

        {/* Price and Bidders Row */}
        <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'flex-end' }}>
          <div>
            <p style={{ fontSize: '0.6875rem', color: 'var(--neutral-500)', marginBottom: '4px' }}>
              {auction.status === 'active' ? 'Harga Saat Ini' : 'Harga Awal'}
            </p>
            <p className="font-bold" style={{ fontSize: '1.125rem', color: 'var(--success)' }}>
              {formatPrice(auction.current_price || auction.starting_price)}
            </p>
          </div>
          
          {/* Bidders Count */}
          {auction.bidders_count !== undefined && auction.bidders_count > 0 && (
            <p style={{ fontSize: '0.6875rem', color: 'var(--neutral-500)', textAlign: 'right' }}>
              {auction.bidders_count} orang telah<br />melakukan bid
            </p>
          )}
        </div>
      </div>
    </div>
  );
}
