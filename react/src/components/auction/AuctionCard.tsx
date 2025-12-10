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
      scheduled: 'AKAN DATANG',
      active: 'LIVE',
      ended: 'BERAKHIR',
      cancelled: 'DIBATALKAN',
    };
    
    return (
      <div className={`auction-card__status-badge auction-card__status-badge--${auction.status}`}>
        {auction.status === 'active' && <span className="auction-card__status-indicator"></span>}
        {badges[auction.status]}
      </div>
    );
  };

  return (
    <div onClick={handleClick} className="auction-card cursor-pointer">
      <div className="auction-card__image-container">
        <img
          src={auction.product_image || '/placeholder-product.png'}
          alt={auction.product_name}
          className="auction-card__image"
        />
        
        {getStatusBadge()}
        
        {auction.status === 'active' && (
          <div className="auction-card__overlay auction-card__overlay--active">
            {Number(auction.bidders_count || 0) === 0 ? (
              <span>Mulai bid pertama</span>
            ) : (
              <span>Lelang sedang berlangsung</span>
            )}
          </div>
        )}
        
        {auction.status === 'scheduled' && (
          <div className="auction-card__overlay auction-card__overlay--scheduled">
            <div className="auction-card__timer-wrapper">
              <span className="auction-card__timer-label">Dimulai dalam</span>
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
