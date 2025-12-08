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
    // Update current price
    if (auction) {
      setAuction({ ...auction, current_price: data.bid_amount });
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
    <div className="auction-detail-page" style={{ padding: '32px 24px' }}>
      {/* WebSocket Connection Status - Top Banner */}
      {!isConnected && auction?.status === 'active' && (
        <div style={{
          position: 'fixed',
          top: 0,
          left: 0,
          right: 0,
          backgroundColor: 'var(--warning-light)',
          borderBottom: '1px solid var(--warning)',
          padding: '8px 16px',
          textAlign: 'center',
          fontSize: '0.875rem',
          color: 'var(--warning-dark)',
          zIndex: 1000
        }}>
          Koneksi real-time terputus. Mencoba menghubungkan kembali...
        </div>
      )}

      {/* Breadcrumb */}
      <nav className="mb-6 text-sm text-gray-600">
        <button onClick={() => navigate('/auction')} className="hover:text-green-600">
          Daftar Lelang
        </button>
        <span className="mx-2">/</span>
        <span>{auction.product_name}</span>
      </nav>

      {/* Status Banner */}
      {auction.status === 'ended' && (
        <div className="bg-gray-100 border border-gray-300 rounded-lg p-4 mb-6">
          <h3 className="font-semibold text-lg mb-2">Lelang Telah Berakhir</h3>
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
        <div className="bg-red-100 border border-red-300 rounded-lg p-4 mb-6">
          <h3 className="font-semibold text-lg text-red-700">Lelang Dibatalkan</h3>
          <p className="text-gray-700">Lelang ini telah dibatalkan oleh penjual</p>
        </div>
      )}

      {/* Main Content Grid - 3 Columns */}
      <div style={{ display: 'flex', gap: '24px', marginBottom: '24px', width: '100%' }}>
        {/* Left Column - Product Info (25% width) */}
        <div style={{ flex: '0 0 25%', minWidth: '280px' }}>
          <div className="bg-white border rounded-lg p-4">
            <img
              src={auction.product_image || '/placeholder-product.png'}
              alt={auction.product_name}
              style={{ width: '100%', height: '400px', objectFit: 'cover', borderRadius: '8px', marginBottom: '16px' }}
            />
            <h1 className="text-2xl font-bold mb-2">{auction.product_name}</h1>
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

        {/* Middle Column - Auction Info & Bid Section (45% width) */}
        <div style={{ flex: '0 0 45%', minWidth: '380px' }}>
          <div className="bg-white border rounded-lg p-4">
            {/* Auction Information Header */}
            <div className="mb-4 pb-4 border-b">
              <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'flex-start', marginBottom: '16px' }}>
                <h2 className="font-bold text-2xl">Informasi Lelang</h2>
                
                {/* Countdown Badge - Top Right */}
                {auction.status === 'active' && auction.end_time && (
                  <div style={{ 
                    backgroundColor: 'var(--danger)', 
                    color: 'white', 
                    padding: '8px 16px', 
                    borderRadius: '6px',
                    fontSize: '0.875rem',
                    fontWeight: 600
                  }}>
                    Berakhir dalam <CountdownTimer endTime={auction.end_time} onExpire={fetchAuctionDetail} />
                  </div>
                )}

                {auction.status === 'scheduled' && (
                  <div style={{ 
                    backgroundColor: 'var(--info)', 
                    color: 'white', 
                    padding: '8px 16px', 
                    borderRadius: '6px',
                    fontSize: '0.875rem',
                    fontWeight: 600
                  }}>
                    Dimulai dalam <CountdownTimer endTime={auction.start_time} variant="scheduled" />
                  </div>
                )}
              </div>
              
              <div style={{ display: 'grid', gridTemplateColumns: '1fr 1fr', gap: '16px', marginBottom: '16px' }}>
                <div>
                  <p className="text-sm text-gray-600 mb-1">Harga Awal</p>
                  <p className="font-semibold text-lg">{formatPrice(auction.starting_price)}</p>
                </div>
                <div>
                  <p className="text-sm text-gray-600 mb-1">Minimum Kenaikan</p>
                  <p className="font-semibold text-lg">{formatPrice(auction.min_increment)}</p>
                </div>
              </div>

              <div className="text-center bg-gray-50 border rounded-lg p-4">
                <p className="text-sm text-gray-600 mb-1">Harga Tertinggi Saat Ini</p>
                <p className="font-bold text-green-600 text-3xl">{formatPrice(auction.current_price)}</p>
              </div>
            </div>

            {/* Bid Form (Buyer Only) */}
            {canBid && user && (
              <div className="bg-gray-50 border rounded-lg p-4 mb-4">
                <h3 className="font-bold text-xl mb-4">Pasang Bid Anda</h3>
                
                <div className="bg-white rounded-lg p-4 mb-4">
                  <div style={{ display: 'grid', gridTemplateColumns: '1fr 1fr', gap: '24px' }}>
                    <div>
                      <p className="text-gray-600 text-sm">Saldo Anda:</p>
                      <p className="text-2xl font-semibold">{formatPrice(user.balance)}</p>
                    </div>
                    <div>
                      <p className="text-gray-600 text-sm">Minimum Bid:</p>
                      <p className="text-2xl font-semibold text-blue-600">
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

            {/* Seller Actions */}
            {isSeller && (
              <div>
                <h3 className="font-bold text-xl mb-4">Kontrol Lelang</h3>
                {canCancel && (
                  <button
                    onClick={handleCancelAuction}
                    className="w-full py-3 px-4 bg-red-600 text-white rounded-lg hover:bg-red-700 mb-3 font-semibold"
                  >
                    Batalkan Lelang
                  </button>
                )}
                {canEnd && (
                  <button
                    onClick={handleEndAuction}
                    className="w-full py-3 px-4 bg-orange-600 text-white rounded-lg hover:bg-orange-700 font-semibold"
                  >
                    Hentikan Lelang
                  </button>
                )}
                {!canCancel && !canEnd && auction.status === 'active' && (
                  <p className="text-gray-600 text-sm">
                    Lelang sedang berjalan. Anda dapat mengakhiri lelang kapan saja.
                  </p>
                )}
              </div>
            )}

            {/* Not Buyer Message */}
            {!isBuyer && !isSeller && auction.status === 'active' && (
              <div className="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <p className="text-sm text-blue-800 text-center">
                  Anda harus login sebagai pembeli untuk melakukan bid
                </p>
              </div>
            )}

          </div>
        </div>

        {/* Right Column - Bid History (flexible width) */}
        <div style={{ flex: '1', minWidth: '250px' }}>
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
