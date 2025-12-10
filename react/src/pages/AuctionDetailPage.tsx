import { useState, useEffect } from 'react';
import { useParams, useNavigate } from 'react-router-dom';
import CountdownTimer from '../components/auction/CountdownTimer';
import BidForm from '../components/auction/BidForm';
import BidHistory from '../components/auction/BidHistory';
import api from '../services/api';
import { useWebSocket } from '../hooks/useWebSocket';

interface AuctionDetail {
  auction_id: number;
  product_id: number;
  product_name: string;
  product_description: string;
  product_image?: string;
  store_id: number;
  store_name: string;
  seller_id: number;
  starting_price: number;
  current_price: number;
  min_increment: number;
  quantity: number;
  start_time: string;
  end_time?: string;
  status: 'scheduled' | 'active' | 'ended' | 'cancelled';
  winner_id?: number;
  winner_name?: string;
  created_at: string;
}

interface Bid {
  bid_id: number;
  bidder_id: number;
  bidder_name: string;
  bid_amount: number;
  bid_time: string;
}

interface User {
  user_id: number;
  role: 'BUYER' | 'SELLER';
  balance: number;
}

export default function AuctionDetailPage() {
  const { auctionId } = useParams<{ auctionId: string }>();
  const navigate = useNavigate();
  const { socket, isConnected } = useWebSocket();

  const [auction, setAuction] = useState<AuctionDetail | null>(null);
  const [bids, setBids] = useState<Bid[]>([]);
  const [user, setUser] = useState<User | null>(null);
  const [isLoading, setIsLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);
  const [isSubmitting, setIsSubmitting] = useState(false);
  const [totalBidders, setTotalBidders] = useState(0);
  
  useEffect(() => {
    if (auctionId) {
      fetchAuctionDetail();
      fetchUserData();
    }
  }, [auctionId]);

  useEffect(() => {
    if (isConnected && auctionId) {
      // Join auction room
      socket().emit('auction:join', { auctionId: parseInt(auctionId) });

      // Listen for new bids
      socket().on('auction:bid', handleNewBid);

      // Listen for auction end
      socket().on('auction:ended', handleAuctionEnded);

      // Listen for bid success/error
      socket().on('auction:bid:success', handleBidSuccess);
      socket().on('auction:bid:error', handleBidError);

      return () => {
        socket().off('auction:bid', handleNewBid);
        socket().off('auction:ended', handleAuctionEnded);
        socket().off('auction:bid:success', handleBidSuccess);
        socket().off('auction:bid:error', handleBidError);
        socket().emit('auction:leave', { auctionId: parseInt(auctionId) });
      };
    }
  }, [isConnected, auctionId]);

  const fetchAuctionDetail = async () => {
    setIsLoading(true);
    setError(null);

    try {
      const response = await api.auctions.getById(Number(auctionId));
      setAuction(response.data.auction);
      setBids(response.data.bids || []);
      setTotalBidders(response.data.totalBidders || 0);

    } catch (err: any) {
      console.error('Error fetching auction:', err);
      setError(err.response?.data?.message || 'Gagal memuat detail lelang');
    } finally {
      setIsLoading(false);
    }
  };

  const fetchUserData = async () => {
    try {
      const response = await api.user.getProfile();
      setUser(response.data.user);
    } catch (err) {
      console.error('Error fetching user data:', err);
    }
  };

  const handleNewBid = (data: any) => {
    // Update current price and set end_time for countdown (NOW + 15 seconds)
    if (auction) {
      const newEndTime = new Date(Date.now() + (data.new_countdown || 15000)).toISOString();
      setAuction({ 
        ...auction, 
        current_price: data.bid_amount,
        end_time: newEndTime
      });
    }

    // Add bid to history (optimistic update)
    const newBid: Bid = {
      bid_id: data.bid_id || Date.now(),
      bidder_id: data.bidder_id,
      bidder_name: data.bidder_name,
      bid_amount: data.bid_amount,
      bid_time: data.bid_time || new Date().toISOString(),
    };

    setBids((prev) => [newBid, ...prev]);

    // Update user balance if it was their bid
    if (user && data.bidder_id === user.user_id) {
      setUser({ ...user, balance: user.balance - data.bid_amount });
    }
  };

  const handleAuctionEnded = (data: any) => {
    if (auction) {
      setAuction({
        ...auction,
        status: 'ended',
        winner_id: data.winner_id,
        winner_name: data.winner_name,
      });
    }
  };

  const handleBidSuccess = (data: any) => {
    setIsSubmitting(false);
    // Update user balance
    if (user) {
      setUser({ ...user, balance: data.new_balance });
    }
    console.log('✅ Bid placed successfully!');
  };

  const handleBidError = (data: any) => {
    setIsSubmitting(false);
    alert(data.message || 'Gagal memasang bid');
    console.error('❌ Bid error:', data.message);
  };

  const handleBidSubmit = async (bidAmount: number) => {
    if (!auction || !user) return;

    setIsSubmitting(true);

    try {
      // Emit bid via WebSocket
      socket().emit('auction:bid', {
        auctionId: parseInt(auctionId!),
        bidAmount,
      });

      // Success/error will be handled by WebSocket events
    } catch (err: any) {
      console.error('Error placing bid:', err);
      alert(err.response?.data?.message || 'Gagal memasang bid');
      setIsSubmitting(false);
    }
  };

  const handleEndAuction = async () => {
    if (!auction) return;

    const confirm = window.confirm(
      'Apakah Anda yakin ingin mengakhiri lelang ini? Tindakan ini tidak dapat dibatalkan.'
    );

    if (!confirm) return;

    try {
      // TODO: Uncomment when backend is ready
      // await api.post(`/node/auctions/${auctionId}/end`);
      
      alert('Lelang berhasil diakhiri');
      fetchAuctionDetail();
    } catch (err: any) {
      console.error('Error ending auction:', err);
      alert(err.response?.data?.message || 'Gagal mengakhiri lelang');
    }
  };

  const handleCancelAuction = async () => {
    if (!auction) return;

    const confirm = window.confirm(
      'Apakah Anda yakin ingin membatalkan lelang ini? Tindakan ini tidak dapat dibatalkan.'
    );

    if (!confirm) return;

    try {
      // TODO: Uncomment when backend is ready
      // await api.post(`/node/auctions/${auctionId}/cancel`);
      
      alert('Lelang berhasil dibatalkan');
      fetchAuctionDetail();
    } catch (err: any) {
      console.error('Error cancelling auction:', err);
      alert(err.response?.data?.message || 'Gagal membatalkan lelang');
    }
  };

  const formatPrice = (price: number) => {
    return new Intl.NumberFormat('id-ID', {
      style: 'currency',
      currency: 'IDR',
      minimumFractionDigits: 0,
    }).format(price);
  };

  const isSeller = user?.role === 'SELLER' && user?.user_id === auction?.seller_id;
  const isBuyer = user?.role === 'BUYER';
  const canBid = isBuyer && auction?.status === 'active';
  const canCancel = isSeller && auction?.status === 'active' && bids.length === 0;
  const canEnd = isSeller && auction?.status === 'active' && bids.length > 0;

  if (isLoading) {
    return (
      <div style={{ padding: '32px 24px' }}>
        <div className="animate-pulse">
          <div className="bg-gray-200 h-8 w-64 mb-6 rounded"></div>
          <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div className="lg:col-span-2 bg-gray-200 h-96 rounded"></div>
            <div className="bg-gray-200 h-96 rounded"></div>
          </div>
        </div>
      </div>
    );
  }

  if (error || !auction) {
    return (
      <div style={{ padding: '32px 24px', textAlign: 'center' }}>
        <h2 className="text-2xl font-bold text-red-600 mb-4">
          {error || 'Lelang tidak ditemukan'}
        </h2>
        <button
          onClick={() => navigate('/auction')}
          className="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700"
        >
          Kembali ke Daftar Lelang
        </button>
      </div>
    );
  }

  return (
    <div className="auction-detail-page">
      {!isConnected && auction?.status === 'active' && (
        <div className="auction-detail__connection-banner">
          Koneksi real-time terputus. Mencoba menghubungkan kembali...
        </div>
      )}

      <nav className="auction-detail__breadcrumb">
        <button onClick={() => navigate('/auction')} className="auction-detail__breadcrumb-link">
          Daftar Lelang
        </button>
        <span className="mx-2">/</span>
        <span>{auction.product_name}</span>
      </nav>

      {auction.status === 'ended' && (
        <div className="auction-detail__status-banner auction-detail__status-banner--ended">
          <h3 className="auction-detail__banner-title">Lelang Telah Berakhir</h3>
          {auction.winner_id ? (
            <p>
              Pemenang: <span className="font-semibold">{auction.winner_name}</span> dengan bid{' '}
              <span className="text-green-600 font-bold">
                {formatPrice(auction.current_price)}
              </span>
            </p>
          ) : (
            <p className="text-gray-600">Tidak ada pemenang</p>
          )}
        </div>
      )}

      {auction.status === 'cancelled' && (
        <div className="auction-detail__status-banner auction-detail__status-banner--cancelled">
          <h3 className="auction-detail__banner-title auction-detail__banner-title--cancelled">Lelang Dibatalkan</h3>
          <p className="text-gray-700">Lelang ini telah dibatalkan oleh penjual</p>
        </div>
      )}

      <div className="auction-detail__content-grid">
        <div className="auction-detail__column-left">
          <div className="auction-detail__info-box">
            <img
              src={auction.product_image || '/placeholder-product.png'}
              alt={auction.product_name}
              className="auction-detail__product-image"
            />
            <h1 className="auction-detail__product-title">{auction.product_name}</h1>
            <a
              href={`/store/${auction.store_id}`}
              className="text-blue-600 hover:underline mb-3 inline-block"
            >
              {auction.store_name}
            </a>
            <div className="mb-3 pb-3">
              <p className="text-sm text-gray-600">Kuantitas</p>
              <p className="font-semibold">{auction.quantity} unit</p>
            </div>
            <div>
              <h3 className="font-semibold mb-2">Deskripsi Produk</h3>
              <div
                className="prose prose-sm max-w-none text-gray-700"
                dangerouslySetInnerHTML={{ __html: auction.product_description }}
              ></div>
            </div>
          </div>
        </div>

        <div className="auction-detail__column-middle">
          <div className="auction-detail__info-box">
            <div className="auction-detail__info-header">
              <div className="auction-detail__info-title-row">
                <h2 className="auction-detail__info-title">Informasi Lelang</h2>
                
                {auction.status === 'active' && (
                  <div className={`auction-detail__status-badge ${auction.end_time ? 'auction-detail__status-badge--active-bidding' : 'auction-detail__status-badge--active'}`}>
                    {auction.end_time ? (
                      <>Berakhir dalam <CountdownTimer endTime={auction.end_time} onExpire={fetchAuctionDetail} /></>
                    ) : (
                      <CountdownTimer noBids={true} />
                    )}
                  </div>
                )}

                {auction.status === 'scheduled' && (
                  <div className="auction-detail__status-badge auction-detail__status-badge--scheduled">
                    Dimulai dalam <CountdownTimer endTime={auction.start_time} variant="scheduled" />
                  </div>
                )}
              </div>
              
              <div className="auction-detail__info-grid">
                <div>
                  <p className="auction-detail__info-item-label">Harga Awal</p>
                  <p className="auction-detail__info-item-value">{formatPrice(auction.starting_price)}</p>
                </div>
                <div>
                  <p className="auction-detail__info-item-label">Minimum Kenaikan</p>
                  <p className="auction-detail__info-item-value">{formatPrice(auction.min_increment)}</p>
                </div>
              </div>

              <div className="auction-detail__current-price-box">
                <p className="auction-detail__current-price-label">Harga Tertinggi Saat Ini</p>
                <p className="auction-detail__current-price-value">{formatPrice(auction.current_price)}</p>
              </div>
            </div>

            {canBid && user && (
              <div className="auction-detail__bid-section">
                <h3 className="auction-detail__bid-section-title">Pasang Bid Anda</h3>
                
                <div className="auction-detail__balance-box">
                  <div className="auction-detail__balance-grid">
                    <div>
                      <p className="auction-detail__balance-label">Saldo Anda:</p>
                      <p className="auction-detail__balance-value auction-detail__balance-value--balance">{formatPrice(user.balance)}</p>
                    </div>
                    <div>
                      <p className="auction-detail__balance-label">Minimum Bid:</p>
                      <p className="auction-detail__balance-value auction-detail__balance-value--minimum">
                        {formatPrice(auction.current_price + auction.min_increment)}
                      </p>
                    </div>
                  </div>
                </div>

                <BidForm
                  currentPrice={auction.current_price}
                  minIncrement={auction.min_increment}
                  userBalance={user.balance}
                  onBidSubmit={handleBidSubmit}
                  isSubmitting={isSubmitting}
                />
              </div>
            )}

            {isSeller && (
              <div>
                <h3 className="auction-detail__seller-actions-title">Kontrol Lelang</h3>
                {canCancel && (
                  <button
                    onClick={handleCancelAuction}
                    className="auction-detail__seller-button auction-detail__seller-button--cancel"
                  >
                    Batalkan Lelang
                  </button>
                )}
                {canEnd && (
                  <button
                    onClick={handleEndAuction}
                    className="auction-detail__seller-button auction-detail__seller-button--end"
                  >
                    Hentikan Lelang
                  </button>
                )}
                {!canCancel && !canEnd && auction.status === 'active' && (
                  <p className="auction-detail__seller-info">
                    Lelang sedang berjalan. Anda dapat mengakhiri lelang kapan saja.
                  </p>
                )}
              </div>
            )}

            {!isBuyer && !isSeller && auction.status === 'active' && (
              <div className="auction-detail__login-prompt">
                <p className="auction-detail__login-prompt-text">
                  Anda harus login sebagai pembeli untuk melakukan bid
                </p>
              </div>
            )}

          </div>
        </div>

        <div className="auction-detail__column-right">
          <BidHistory
            bids={bids}
            currentUserId={user?.user_id}
            totalBidders={totalBidders}
          />
        </div>
      </div>
    </div>
  );
}
