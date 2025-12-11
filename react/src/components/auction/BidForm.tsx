import { useState, useEffect } from 'react';

interface BidFormProps {
  currentPrice: number;
  minIncrement: number;
  userBalance: number;
  onBidSubmit: (bidAmount: number) => void;
  isSubmitting?: boolean;
  disabled?: boolean;
}

export default function BidForm({
  currentPrice,
  minIncrement,
  userBalance,
  onBidSubmit,
  isSubmitting = false,
  disabled = false,
}: BidFormProps) {
  const [bidAmount, setBidAmount] = useState<string>('');
  const [error, setError] = useState<string>('');

  const minimumBid = currentPrice + minIncrement;

  useEffect(() => {
    // Auto-set minimum bid when current price changes
    setBidAmount(minimumBid.toString());
  }, [minimumBid]);

  const formatPrice = (price: number) => {
    return new Intl.NumberFormat('id-ID', {
      style: 'currency',
      currency: 'IDR',
      minimumFractionDigits: 0,
    }).format(price);
  };

  const validateBid = (amount: number): string | null => {
    if (amount < minimumBid) {
      return `Bid minimal ${formatPrice(minimumBid)}`;
    }
    if (amount > userBalance) {
      return 'Saldo tidak mencukupi';
    }
    if ((amount - currentPrice) % minIncrement !== 0) {
      return `Kenaikan harus kelipatan ${formatPrice(minIncrement)}`;
    }
    return null;
  };

  const handleBidChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    const value = e.target.value;
    setBidAmount(value);

    const numValue = parseInt(value);
    if (isNaN(numValue) || value === '') {
      setError('');
      return;
    }

    const validationError = validateBid(numValue);
    setError(validationError || '');
  };

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    const numValue = parseInt(bidAmount);

    if (isNaN(numValue)) {
      setError('Masukkan jumlah bid yang valid');
      return;
    }

    const validationError = validateBid(numValue);
    if (validationError) {
      setError(validationError);
      return;
    }

    onBidSubmit(numValue);
  };

  const quickBidButtons = [
    { label: 'Min Bid', value: minimumBid },
    { label: '+' + formatPrice(minIncrement * 2), value: minimumBid + minIncrement },
    { label: '+' + formatPrice(minIncrement * 5), value: minimumBid + minIncrement * 4 },
  ];

  return (
    <form onSubmit={handleSubmit} className="bid-form">
      <div className="mb-4">
        <label htmlFor="bidAmount" className="block text-base font-semibold mb-2">
          Masukkan Jumlah Bid Anda
        </label>
        <div className="relative">
          <input
            type="number"
            id="bidAmount"
            value={bidAmount}
            onChange={handleBidChange}
            className={`w-full px-4 py-4 text-xl border-2 rounded-lg ${
              error ? 'border-red-500' : 'border-gray-300 focus:border-green-500'
            }`}
            placeholder={`Minimal ${formatPrice(minimumBid)}`}
            min={minimumBid}
            step={minIncrement}
            disabled={disabled || isSubmitting}
            style={{ fontSize: '1.25rem', fontWeight: 600 }}
          />
        </div>
        {error && (
          <div className="mt-2 p-2 bg-red-50 border border-red-200 rounded text-sm text-red-600">
            {error}
          </div>
        )}
      </div>

      <div className="mb-4 flex gap-2">
        {quickBidButtons.map((btn) => (
          <button
            key={btn.label}
            type="button"
            onClick={() => {
              setBidAmount(btn.value.toString());
              setError(validateBid(btn.value) || '');
            }}
            className="flex-1 text-sm px-3 py-2 border-2 border-green-500 text-green-600 rounded-lg hover:bg-green-50 font-semibold disabled:opacity-50 disabled:cursor-not-allowed"
            disabled={disabled || isSubmitting || btn.value > userBalance}
          >
            {btn.label}
          </button>
        ))}
      </div>

      <button
        type="submit"
        disabled={disabled || isSubmitting || !!error || !bidAmount}
        className={`w-full py-4 px-6 rounded-lg font-bold text-lg transition-all ${
          disabled || isSubmitting || !!error || !bidAmount
            ? 'bg-gray-300 text-gray-500 cursor-not-allowed'
            : 'bg-green-600 text-white hover:bg-green-700 hover:shadow-lg'
        }`}
        style={{ fontSize: '1.125rem' }}
      >
        {isSubmitting ? 'Memproses Bid...' : 'Pasang Bid Sekarang'}
      </button>

      <p className="mt-4 text-sm text-gray-500 text-center">
        *Saldo akan dipotong saat bid dan dikembalikan jika terkalahkan.
      </p>
    </form>
  );
}
