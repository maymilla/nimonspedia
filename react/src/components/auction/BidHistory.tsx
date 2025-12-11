import { useState } from 'react';

interface Bid {
  bid_id: number;
  bidder_id: number;
  bidder_name: string;
  bid_amount: number;
  bid_time: string;
  is_current_user?: boolean;
}

interface BidHistoryProps {
  bids: Bid[];
  currentUserId?: number;
  totalBidders?: number;
  onLoadMore?: () => void;
  hasMore?: boolean;
  isLoading?: boolean;
}

export default function BidHistory({
  bids,
  currentUserId,
  totalBidders,
  onLoadMore,
  hasMore = false,
  isLoading = false,
}: BidHistoryProps) {
  const [showAll, setShowAll] = useState(false);

  const formatPrice = (price: number) => {
    return new Intl.NumberFormat('id-ID', {
      style: 'currency',
      currency: 'IDR',
      minimumFractionDigits: 0,
    }).format(price);
  };

  const formatTime = (timestamp: string) => {
    const date = new Date(timestamp);
    const now = new Date();
    const diffMs = now.getTime() - date.getTime();
    const diffMins = Math.floor(diffMs / 60000);

    if (diffMins < 1) return 'Baru saja';
    if (diffMins < 60) return `${diffMins} menit lalu`;
    if (diffMins < 1440) return `${Math.floor(diffMins / 60)} jam lalu`;
    
    return date.toLocaleDateString('id-ID', {
      day: 'numeric',
      month: 'short',
      hour: '2-digit',
      minute: '2-digit',
    });
  };

  const displayedBids = showAll ? bids : bids.slice(0, 10);

  if (bids.length === 0) {
    return (
      <div className="bid-history bg-white border rounded-lg p-4">
        <h3 className="font-semibold mb-3">Riwayat Bid</h3>
        <p className="text-gray-500 text-center py-8">Belum ada bid untuk lelang ini</p>
      </div>
    );
  }

  return (
    <div className="bid-history bg-white border rounded-lg">
      <div className="p-4">
        <div className="flex justify-between items-center mb-3">
          <h3 className="font-semibold">Riwayat Bid</h3>
          {totalBidders !== undefined && (
            <span className="text-sm text-gray-600">
              {totalBidders} pembeli
            </span>
          )}
        </div>

        <div className="overflow-x-auto">
        <table className="w-full text-sm">
          <thead className="bg-gray-50 border-b">
            <tr>
              <th className="text-left px-3 py-2">Pembeli</th>
              <th className="text-right px-3 py-2">Jumlah Bid</th>
              <th className="text-right px-3 py-2">Waktu</th>
            </tr>
          </thead>
          <tbody>
            {displayedBids.map((bid, index) => {
              const isCurrentUser = currentUserId && bid.bidder_id === currentUserId;
              const isHighestBid = index === 0;

              return (
                <tr
                  key={bid.bid_id}
                  className={`border-b last:border-b-0 ${
                    isCurrentUser ? 'bg-blue-50' : ''
                  } ${isHighestBid ? 'font-semibold' : ''}`}
                >
                  <td className="px-3 py-2">
                    <div className="flex items-center gap-2">
                      {isCurrentUser ? (
                        <span className="text-blue-600">Anda</span>
                      ) : (
                        <span>{bid.bidder_name || 'Pembeli Anonim'}</span>
                      )}
                      {isHighestBid && (
                        <span className="text-xs bg-green-500 text-white px-2 py-0.5 rounded">
                          Tertinggi
                        </span>
                      )}
                    </div>
                  </td>
                  <td className="text-right px-3 py-2 text-green-600">
                    {formatPrice(bid.bid_amount)}
                  </td>
                  <td className="text-right px-3 py-2 text-gray-600">
                    {formatTime(bid.bid_time)}
                  </td>
                </tr>
              );
            })}
          </tbody>
        </table>
      </div>

      {bids.length > 10 && !showAll && (
        <button
          onClick={() => setShowAll(true)}
          className="w-full mt-3 py-2 text-sm text-blue-600 hover:bg-blue-50 rounded"
        >
          Tampilkan Semua ({bids.length} bid)
        </button>
      )}

      {showAll && hasMore && onLoadMore && (
        <button
          onClick={onLoadMore}
          disabled={isLoading}
          className="w-full mt-3 py-2 text-sm text-blue-600 hover:bg-blue-50 rounded disabled:text-gray-400"
        >
          {isLoading ? 'Memuat...' : 'Muat Lebih Banyak'}
        </button>
      )}

      {showAll && bids.length > 10 && (
        <button
          onClick={() => setShowAll(false)}
          className="w-full mt-2 py-2 text-sm text-gray-600 hover:bg-gray-50 rounded"
        >
          Tampilkan Lebih Sedikit
        </button>
      )}
      </div>
    </div>
  );
}
