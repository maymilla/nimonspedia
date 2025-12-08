import { useState, useEffect } from 'react';
import { useParams, useNavigate } from 'react-router-dom';
import CountdownTimer from '../components/auction/CountdownTimer';
import BidForm from '../components/auction/BidForm';
import BidHistory from '../components/auction/BidHistory';
// import api from '../services/api'; // Uncomment when backend is ready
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
  
  // MOCK: Toggle between buyer and seller view for testing
  const [mockUserRole, setMockUserRole] = useState<'BUYER' | 'SELLER'>('BUYER');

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

      return () => {
        socket().off('auction:bid', handleNewBid);
        socket().off('auction:ended', handleAuctionEnded);
        socket().emit('auction:leave', { auctionId: parseInt(auctionId) });
      };
    }
  }, [isConnected, auctionId]);

  const fetchAuctionDetail = async () => {
    setIsLoading(true);
    setError(null);

    try {
      // TODO: Remove this mock data when backend is ready
      await new Promise(resolve => setTimeout(resolve, 300));

      // Mock auction data
      const mockAuction: AuctionDetail = {
        auction_id: parseInt(auctionId || '1'),
        product_id: 101,
        product_name: 'iPhone 15 Pro Max 256GB - Blue Titanium',
        product_description: `
          <h3>Spesifikasi:</h3>
          <ul>
            <li>Layar: Super Retina XDR 6.7 inch</li>
            <li>Chip: A17 Pro dengan Neural Engine</li>
            <li>Kamera: Triple camera 48MP + 12MP + 12MP</li>
            <li>Storage: 256GB</li>
            <li>Baterai: Up to 29 hours video playback</li>
            <li>Material: Titanium Grade 5</li>
          </ul>
          <h3>Kondisi:</h3>
          <p>Brand new, sealed box. Garansi resmi Apple Indonesia 1 tahun.</p>
          <h3>Kelengkapan:</h3>
          <ul>
            <li>Box original</li>
            <li>Kabel USB-C</li>
            <li>Dokumentasi</li>
            <li>Sticker Apple</li>
          </ul>
        `,
        product_image: 'https://via.placeholder.com/600x400/03AC0E/ffffff?text=iPhone+15+Pro+Max',
        store_id: 5,
        store_name: 'Apple Store Official',
        seller_id: mockUserRole === 'SELLER' ? 100 : 999,
        starting_price: 15000000,
        current_price: 18500000,
        min_increment: 100000,
        quantity: 1,
        start_time: new Date(Date.now() - 3600000).toISOString(),
        end_time: new Date(Date.now() + 7200000).toISOString(),
        status: 'active',
        created_at: new Date(Date.now() - 86400000).toISOString(),
      };

      // Mock bids
      const mockBids: Bid[] = [
        {
          bid_id: 5,
          bidder_id: mockUserRole === 'BUYER' ? 100 : 201,
          bidder_name: mockUserRole === 'BUYER' ? 'Anda' : 'John Doe',
          bid_amount: 18500000,
          bid_time: new Date(Date.now() - 300000).toISOString(),
        },
        {
          bid_id: 4,
          bidder_id: 202,
          bidder_name: 'Jane Smith',
          bid_amount: 18400000,
          bid_time: new Date(Date.now() - 600000).toISOString(),
        },
        {
          bid_id: 3,
          bidder_id: mockUserRole === 'BUYER' ? 100 : 203,
          bidder_name: mockUserRole === 'BUYER' ? 'Anda' : 'Bob Wilson',
          bid_amount: 18200000,
          bid_time: new Date(Date.now() - 900000).toISOString(),
        },
        {
          bid_id: 2,
          bidder_id: 204,
          bidder_name: 'Alice Brown',
          bid_amount: 17800000,
          bid_time: new Date(Date.now() - 1200000).toISOString(),
        },
        {
          bid_id: 1,
          bidder_id: 205,
          bidder_name: 'Charlie Davis',
          bid_amount: 17500000,
          bid_time: new Date(Date.now() - 1500000).toISOString(),
        },
      ];

      setAuction(mockAuction);
      setBids(mockBids);
      setTotalBidders(5);

      /*
      // Real API call (uncomment when backend is ready)
      const response = await api.get(`/node/auctions/${auctionId}`);
      setAuction(response.data.auction);
      setBids(response.data.bids || []);
      setTotalBidders(response.data.totalBidders || 0);
      */
    } catch (err: any) {
      console.error('Error fetching auction:', err);
      setError(err.response?.data?.message || 'Gagal memuat detail lelang');
    } finally {
      setIsLoading(false);
    }
  };

  const fetchUserData = async () => {
    try {
      // TODO: Remove this mock data when backend is ready
      const mockUser: User = {
        user_id: 100,
        role: mockUserRole,
        balance: 25000000,
      };

      setUser(mockUser);

      /*
      // Real API call (uncomment when backend is ready)
      const response = await api.get('/php/user/profile');
      setUser(response.data.user);
      */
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

  const handleBidSubmit = async (bidAmount: number) => {
    if (!auction || !user) return;

    setIsSubmitting(true);

    try {
      // Emit bid via WebSocket
      socket().emit('auction:bid', {
        auctionId: parseInt(auctionId!),
        bidAmount,
      });

      // Optimistic update will be handled by handleNewBid event
    } catch (err: any) {
      console.error('Error placing bid:', err);
      alert(err.response?.data?.message || 'Gagal memasang bid');
    } finally {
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

      {/* MOCK: Toggle View Button - Remove when backend is ready */}
      <div className="mb-4 flex justify-end">
        <button
          onClick={() => {
            setMockUserRole(mockUserRole === 'BUYER' ? 'SELLER' : 'BUYER');
            fetchAuctionDetail();
            fetchUserData();
          }}
          className="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600"
        >
          🔄 Toggle View: {mockUserRole === 'BUYER' ? 'BUYER' : 'SELLER'}
        </button>
      </div>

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
              href={`/stores/${auction.store_name}`}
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
