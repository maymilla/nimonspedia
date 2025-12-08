  import { useState, useEffect } from 'react';
import AuctionCard from '../components/auction/AuctionCard';
import useDebounce from '../hooks/useDebounce';
// import api from '../services/api'; // Uncomment when backend is ready

interface Auction {
  auction_id: number;
  product_id: number;
  product_name: string;
  product_image?: string;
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
  const [activeTab, setActiveTab] = useState<TabType>('active');
  const [auctions, setAuctions] = useState<Auction[]>([]);
  const [isLoading, setIsLoading] = useState(true);
  const [searchQuery, setSearchQuery] = useState('');
  const [currentPage, setCurrentPage] = useState(1);
  const [totalPages, setTotalPages] = useState(1);
  const [error, setError] = useState<string | null>(null);

  const debouncedSearch = useDebounce(searchQuery, 300);

  useEffect(() => {
    fetchAuctions();
  }, [activeTab, debouncedSearch, currentPage]);

  const fetchAuctions = async () => {
    setIsLoading(true);
    setError(null);

    try {
      // TODO: Remove this mock data when backend is ready
      // Simulating API delay
      await new Promise(resolve => setTimeout(resolve, 500));
      
      // Mock data for testing UI
      const mockAuctions: Auction[] = [
        {
          auction_id: 1,
          product_id: 101,
          product_name: 'iPhone 15 Pro Max 256GB',
          product_image: 'https://via.placeholder.com/300x200/03AC0E/ffffff?text=iPhone+15',
          store_name: 'Apple Store Official',
          current_price: 18500000,
          starting_price: 15000000,
          start_time: new Date(Date.now() - 3600000).toISOString(),
          end_time: new Date(Date.now() + 7200000).toISOString(),
          status: activeTab === 'active' ? 'active' : 'scheduled',
          bidders_count: 24,
        },
        {
          auction_id: 2,
          product_id: 102,
          product_name: 'MacBook Pro M3 14 inch',
          product_image: 'https://via.placeholder.com/300x200/1A73E8/ffffff?text=MacBook+Pro',
          store_name: 'Tech Paradise',
          current_price: 28000000,
          starting_price: 25000000,
          start_time: new Date(Date.now() - 1800000).toISOString(),
          end_time: new Date(Date.now() + 3600000).toISOString(),
          status: activeTab === 'active' ? 'active' : 'scheduled',
          bidders_count: 15,
        },
        {
          auction_id: 3,
          product_id: 103,
          product_name: 'Sony WH-1000XM5 Headphones',
          product_image: 'https://via.placeholder.com/300x200/E02954/ffffff?text=Sony+WH-1000XM5',
          store_name: 'Audio Heaven',
          current_price: 4200000,
          starting_price: 3500000,
          start_time: new Date(Date.now() - 7200000).toISOString(),
          end_time: new Date(Date.now() + 1800000).toISOString(),
          status: activeTab === 'active' ? 'active' : 'scheduled',
          bidders_count: 8,
        },
        {
          auction_id: 4,
          product_id: 104,
          product_name: 'Samsung Galaxy S24 Ultra',
          product_image: 'https://via.placeholder.com/300x200/FFA000/ffffff?text=Galaxy+S24',
          store_name: 'Samsung Official Store',
          current_price: 16800000,
          starting_price: 14000000,
          start_time: new Date(Date.now() + 3600000).toISOString(),
          end_time: new Date(Date.now() + 10800000).toISOString(),
          status: activeTab === 'active' ? 'active' : 'scheduled',
          bidders_count: 32,
        },
        {
          auction_id: 5,
          product_id: 105,
          product_name: 'iPad Pro 12.9 inch M2 WiFi',
          product_image: 'https://via.placeholder.com/300x200/03AC0E/ffffff?text=iPad+Pro',
          store_name: 'Gadget Corner',
          current_price: 14500000,
          starting_price: 12000000,
          start_time: new Date(Date.now() - 5400000).toISOString(),
          end_time: new Date(Date.now() + 900000).toISOString(),
          status: activeTab === 'active' ? 'active' : 'scheduled',
          bidders_count: 19,
        },
        {
          auction_id: 6,
          product_id: 106,
          product_name: 'Dell XPS 15 9530',
          product_image: 'https://via.placeholder.com/300x200/1A73E8/ffffff?text=Dell+XPS+15',
          store_name: 'Laptop World',
          current_price: 24000000,
          starting_price: 20000000,
          start_time: new Date(Date.now() - 900000).toISOString(),
          end_time: new Date(Date.now() + 5400000).toISOString(),
          status: activeTab === 'active' ? 'active' : 'scheduled',
          bidders_count: 11,
        },
      ];

      // Filter by search query
      const filtered = debouncedSearch
        ? mockAuctions.filter(
            (a) =>
              a.product_name.toLowerCase().includes(debouncedSearch.toLowerCase()) ||
              a.store_name.toLowerCase().includes(debouncedSearch.toLowerCase())
          )
        : mockAuctions;

      setAuctions(filtered);
      setTotalPages(1);

      /* 
      // Real API call (uncomment when backend is ready)
      const response = await api.get('/node/auctions', {
        params: {
          status: activeTab,
          search: debouncedSearch,
          page: currentPage,
          limit: 12,
        },
      });

      setAuctions(response.data.auctions || []);
      setTotalPages(response.data.totalPages || 1);
      */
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
    setCurrentPage(1); // Reset to first page on new search
  };

  const handleTabChange = (tab: TabType) => {
    setActiveTab(tab);
    setCurrentPage(1);
    setSearchQuery('');
  };

  const handlePageChange = (page: number) => {
    setCurrentPage(page);
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  const renderPagination = () => {
    const pages = [];
    const maxVisible = 5;
    let startPage = Math.max(1, currentPage - Math.floor(maxVisible / 2));
    let endPage = Math.min(totalPages, startPage + maxVisible - 1);

    if (endPage - startPage < maxVisible - 1) {
      startPage = Math.max(1, endPage - maxVisible + 1);
    }

    for (let i = startPage; i <= endPage; i++) {
      pages.push(
        <button
          key={i}
          onClick={() => handlePageChange(i)}
          className={`px-3 py-1 rounded ${
            i === currentPage
              ? 'bg-green-600 text-white'
              : 'bg-white text-gray-700 border hover:bg-gray-50'
          }`}
        >
          {i}
        </button>
      );
    }

    return (
      <div className="flex justify-center items-center gap-2 mt-8">
        <button
          onClick={() => handlePageChange(currentPage - 1)}
          disabled={currentPage === 1}
          className="px-3 py-1 rounded border bg-white disabled:opacity-50 disabled:cursor-not-allowed"
        >
          ← Prev
        </button>
        {startPage > 1 && (
          <>
            <button onClick={() => handlePageChange(1)} className="px-3 py-1 rounded border bg-white">
              1
            </button>
            {startPage > 2 && <span className="px-2">...</span>}
          </>
        )}
        {pages}
        {endPage < totalPages && (
          <>
            {endPage < totalPages - 1 && <span className="px-2">...</span>}
            <button
              onClick={() => handlePageChange(totalPages)}
              className="px-3 py-1 rounded border bg-white"
            >
              {totalPages}
            </button>
          </>
        )}
        <button
          onClick={() => handlePageChange(currentPage + 1)}
          disabled={currentPage === totalPages}
          className="px-3 py-1 rounded border bg-white disabled:opacity-50 disabled:cursor-not-allowed"
        >
          Next →
        </button>
      </div>
    );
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
          {renderPagination()}
        </>
      )}
    </div>
  );
}
