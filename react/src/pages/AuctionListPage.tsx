  import { useState, useEffect } from 'react';
import AuctionCard from '../components/auction/AuctionCard';
import useDebounce from '../hooks/useDebounce';
import { useFeatureFlag } from '../hooks/useFeatureFlag';
import { useWebSocket } from '../hooks/useWebSocket';
import api from '../services/api';

interface Auction {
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
}

type TabType = 'active' | 'scheduled';

export default function AuctionListPage() {

  // cek feature flag auction enabled
  useFeatureFlag('auction_enabled');

  const { socket, isConnected } = useWebSocket();

  const [activeTab, setActiveTab] = useState<TabType>('active');
  const [auctions, setAuctions] = useState<Auction[]>([]);
  const [isLoading, setIsLoading] = useState(true);
  const [searchQuery, setSearchQuery] = useState('');
  const [cursor, setCursor] = useState<number | null>(null);
  const [cursorHistory, setCursorHistory] = useState<(number | null)[]>([null]); // Stack of previous cursors
  const [hasMore, setHasMore] = useState(false);
  const [error, setError] = useState<string | null>(null);

  const debouncedSearch = useDebounce(searchQuery, 300);

  useEffect(() => {
    fetchAuctions();
  }, [activeTab, debouncedSearch, cursor]);

  // Listen for auction status changes via WebSocket
  useEffect(() => {
    if (!isConnected) return;

    const handleAuctionStarted = (data: any) => {
      console.log('🚀 Auction started:', data);
      
      // If we're on the scheduled tab and an auction just started, refresh
      if (activeTab === 'scheduled') {
        fetchAuctions();
      }
      
      // If we're on the active tab and an auction just started, add it
      if (activeTab === 'active') {
        fetchAuctions();
      }
    };

    socket.on('auction:started', handleAuctionStarted);

    return () => {
      socket.off('auction:started', handleAuctionStarted);
    };
  }, [isConnected, activeTab, socket]);

  const fetchAuctions = async () => {
    setIsLoading(true);
    setError(null);

    try {      
      const response = await api.auctions.getAll({
        status: activeTab,
        search: debouncedSearch,
        cursor: cursor || undefined,
        limit: 12,
      });

      setAuctions(response.data.auctions || []);
      setHasMore(response.data.has_more || false);
      
    } catch (err: any) {
      console.error('Error fetching auctions:', err);
      setError(err.response?.data?.message || 'Gagal memuat data lelang');
      setAuctions([]);
    } finally {
      setIsLoading(false);
    }
  };

  const handleSearchChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    setSearchQuery(e.target.value);
    setCursor(null);
    setCursorHistory([null]); // Reset history on new search
  };

  const handleTabChange = (tab: TabType) => {
    setActiveTab(tab);
    setCursor(null);
    setCursorHistory([null]);
    setSearchQuery('');
  };

  const handleNextPage = () => {
    if (!hasMore || isLoading) return;
    
    // Get next_cursor from the last auction
    const nextCursor = auctions.length > 0 ? auctions[auctions.length - 1].auction_id : null;
    
    // Save current cursor to history before moving forward
    setCursorHistory(prev => [...prev, cursor]);
    setCursor(nextCursor);
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  const handlePrevPage = () => {
    if (cursorHistory.length <= 1 || isLoading) return;
    
    // Pop the last cursor from history
    const newHistory = [...cursorHistory];
    newHistory.pop();
    const prevCursor = newHistory[newHistory.length - 1];
    
    setCursorHistory(newHistory);
    setCursor(prevCursor);
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  return (
    <div className="auction-list-page max-w-7xl mx-auto px-4 py-8">
      {/* Header */}
      <div className="mb-6">
        <h1 className="text-3xl font-bold mb-2">Lelang Nimonspedia</h1>
        <p className="text-gray-600">Temukan produk menarik dengan harga terbaik melalui lelang</p>
      </div>

      {/* Tabs */}
      <div className="flex gap-2 mb-6 border-b">
        <button
          onClick={() => handleTabChange('active')}
          className={`px-6 py-3 font-semibold ${
            activeTab === 'active'
              ? 'border-b-2 border-green-600 text-green-600'
              : 'text-gray-600 hover:text-gray-800'
          }`}
        >
          Lelang Aktif
        </button>
        <button
          onClick={() => handleTabChange('scheduled')}
          className={`px-6 py-3 font-semibold ${
            activeTab === 'scheduled'
              ? 'border-b-2 border-green-600 text-green-600'
              : 'text-gray-600 hover:text-gray-800'
          }`}
        >
          Lelang Akan Datang
        </button>
      </div>

      {/* Search Bar */}
      <div className="mb-6">
        <input
          type="text"
          placeholder="Cari berdasarkan nama produk atau toko..."
          value={searchQuery}
          onChange={handleSearchChange}
          className="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500"
        />
      </div>

      {/* Loading State */}
      {isLoading && (
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
          {[...Array(8)].map((_, i) => (
            <div key={i} className="auction-card animate-pulse" style={{ minHeight: '400px' }}>
              <div className="bg-gray-200 h-48 rounded-t-lg"></div>
              <div className="px-4 pb-4 flex-1 flex flex-col">
                <div className="bg-gray-200 h-6 rounded mb-2"></div>
                <div className="bg-gray-200 h-4 rounded mb-4"></div>
                <div className="border-t pt-3 mt-auto">
                  <div className="bg-gray-200 h-5 rounded mb-2"></div>
                  <div className="bg-gray-200 h-8 rounded mb-2"></div>
                  <div className="bg-gray-200 h-4 rounded w-2/3"></div>
                </div>
              </div>
            </div>
          ))}
        </div>
      )}

      {/* Error State */}
      {error && !isLoading && (
        <div className="text-center py-12">
          <p className="text-red-600 mb-4">{error}</p>
          <button
            onClick={fetchAuctions}
            className="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700"
          >
            Coba Lagi
          </button>
        </div>
      )}

      {/* Empty State */}
      {!isLoading && !error && auctions.length === 0 && (
        <div className="text-center py-12">
          <p className="text-gray-500 text-lg mb-2">
            {searchQuery
              ? `Tidak ada lelang yang cocok dengan "${searchQuery}"`
              : activeTab === 'active'
              ? 'Belum ada lelang aktif saat ini'
              : 'Belum ada lelang yang dijadwalkan'}
          </p>
          {searchQuery && (
            <button
              onClick={() => setSearchQuery('')}
              className="text-green-600 hover:underline"
            >
              Hapus pencarian
            </button>
          )}
        </div>
      )}

      {/* Auction Grid */}
      {!isLoading && !error && auctions.length > 0 && (
        <>
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            {auctions.map((auction) => (
              <AuctionCard key={auction.auction_id} auction={auction} />
            ))}
          </div>

          {/* Pagination */}
          <div className="flex justify-center items-center gap-4 mt-8">
            <button
              onClick={handlePrevPage}
              disabled={cursorHistory.length <= 1 || isLoading}
              className="px-4 py-2 rounded border bg-white text-gray-700 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              ← Previous
            </button>
            
            <span className="text-gray-600">
              Page {cursorHistory.length}
            </span>
            
            <button
              onClick={handleNextPage}
              disabled={!hasMore || isLoading}
              className="px-4 py-2 rounded border bg-white text-gray-700 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              Next →
            </button>
          </div>
        </>
      )}
    </div>
  );
}
