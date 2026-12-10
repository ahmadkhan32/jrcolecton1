import { useEffect, useState } from 'react';
import { useSearchParams } from 'react-router-dom';
import { CheckCircle2, MessageCircle, Package, Search, Truck } from 'lucide-react';
import { Navbar } from '../components/Navbar';
import { Footer } from '../components/Footer';
import { BotanicalCorner, SectionHeading } from '../components/BrandOrnament';
import { useStore } from '../hooks/useStore';
import { formatPKR } from '../data/catalog';
import { SAMPLE_TRACKABLE_ORDERS, STORE_CONTACT } from '../data/editorial';
import { trackOrderInWordPress } from '../services/catalogService';

const TRACK_STEPS = [
  { label: 'Order Placed', desc: 'Received & confirmed for dispatch' },
  { label: 'Packed & Shipped', desc: 'Dispatched from JT Collections studio' },
  { label: 'Out for Delivery', desc: 'Rider en route to your city address' },
  { label: 'Delivered', desc: 'Cash on Delivery parcel completed' },
];

export function TrackOrderPage() {
  const { orders } = useStore();
  const [searchParams] = useSearchParams();
  const initialQuery = searchParams.get('order') || '';

  const [orderInput, setOrderInput] = useState(initialQuery || 'JT-10025');
  const [trackingResult, setTrackingResult] = useState(null);
  const [searching, setSearching] = useState(false);
  const [notFoundMsg, setNotFoundMsg] = useState('');

  const performLookup = async (rawOrderId) => {
    const clean = String(rawOrderId || '').replace(/^#/, '').trim();
    if (!clean) return;
    setSearching(true);
    setNotFoundMsg('');

    // 1. Check live placed orders in StoreContext
    const localMatch = orders.find(
      (o) =>
        String(o.id).toLowerCase() === clean.toLowerCase() ||
        String(o.wcOrderNumber || '').toLowerCase() === clean.toLowerCase()
    );
    if (localMatch) {
      setTrackingResult({
        id: localMatch.wcOrderNumber || localMatch.id,
        customerName: localMatch.customerName,
        city: `${localMatch.city}, ${localMatch.state}`,
        address: localMatch.address,
        createdAt: localMatch.createdAt,
        total: localMatch.total,
        stageIndex: typeof localMatch.stageIndex === 'number' ? localMatch.stageIndex : 1,
        courier: 'JT Express Cash on Delivery',
        items: localMatch.items || [],
      });
      setSearching(false);
      return;
    }

    // 2. Check live WordPress / WooCommerce REST endpoint
    const wpTrack = await trackOrderInWordPress(clean);
    if (wpTrack && wpTrack.ok) {
      setTrackingResult(wpTrack);
      setSearching(false);
      return;
    }

    // 3. Check sample demo tracking order
    const sample = SAMPLE_TRACKABLE_ORDERS[clean.toUpperCase()];
    if (sample) {
      setTrackingResult({
        ...sample,
        city: `${sample.city}, ${sample.state}`,
      });
      setSearching(false);
      return;
    }

    setTrackingResult(null);
    setNotFoundMsg(`Order #${clean} was not found. Contact WhatsApp ${STORE_CONTACT.phone} for live dispatch status.`);
    setSearching(false);
  };

  useEffect(() => {
    performLookup(initialQuery || 'JT-10025');
  }, [initialQuery]);

  const handleSubmit = (e) => {
    e.preventDefault();
    performLookup(orderInput);
  };

  const quickNumbers = [
    ...orders.slice(0, 3).map((o) => String(o.wcOrderNumber || o.id)),
    'JT-10025',
  ];

  return (
    <div className="flex flex-col min-h-screen bg-white">
      <Navbar />
      <main className="flex-1">
        <section className="relative overflow-hidden bg-ivory border-b border-stone-border py-10">
          <BotanicalCorner position="top-left" />
          <BotanicalCorner position="top-right" />
          <div className="relative max-w-7xl mx-auto px-4 sm:px-6 text-center">
            <SectionHeading
              title="Track Your Order"
              subtitle="Enter your order number to follow live dispatch progress across Pakistan"
            />
          </div>
        </section>

        <section className="py-12">
          <div className="max-w-3xl mx-auto px-4 sm:px-6 space-y-8">
            <div className="bg-ivory border border-stone-border rounded-2xl p-6 sm:p-8 shadow-xs">
              <form onSubmit={handleSubmit} className="space-y-4">
                <label className="block text-xs font-bold uppercase tracking-wider text-navy-950">
                  Order Number *
                  <div className="mt-2 flex flex-col sm:flex-row gap-3">
                    <input
                      type="text"
                      required
                      value={orderInput}
                      onChange={(e) => setOrderInput(e.target.value)}
                      placeholder="e.g. JT-10025 or WooCommerce Order #"
                      className="flex-1 bg-white border border-stone-border rounded-lg px-4 py-3 text-sm font-normal focus:outline-none focus:border-gold-500"
                    />
                    <button
                      type="submit"
                      disabled={searching}
                      className="inline-flex items-center justify-center gap-2 bg-navy-950 hover:bg-navy-800 text-white px-7 py-3 rounded-lg text-sm font-bold cursor-pointer shrink-0"
                    >
                      <Search size={15} />
                      {searching ? 'Checking...' : 'Track Order'}
                    </button>
                  </div>
                </label>

                <div className="flex flex-wrap items-center gap-2 text-xs">
                  <span className="text-slate-500 font-semibold">Recent / Sample:</span>
                  {Array.from(new Set(quickNumbers)).map((num) => (
                    <button
                      key={num}
                      type="button"
                      onClick={() => {
                        setOrderInput(num);
                        performLookup(num);
                      }}
                      className="px-3 py-1 rounded-full bg-white border border-stone-border text-navy-950 font-semibold hover:border-gold-500 cursor-pointer"
                    >
                      #{num}
                    </button>
                  ))}
                </div>
              </form>

              {notFoundMsg && (
                <div className="mt-5 p-4 rounded-xl bg-amber-50 border border-amber-200 text-sm text-amber-900">
                  {notFoundMsg}
                </div>
              )}
            </div>

            {trackingResult && (
              <div className="bg-white border border-stone-border rounded-2xl p-6 sm:p-8 shadow-xs space-y-6">
                <div className="flex flex-wrap items-center justify-between gap-4 pb-5 border-b border-stone-border">
                  <div>
                    <span className="text-xs font-bold uppercase tracking-wider text-gold-600 block">
                      Order Reference
                    </span>
                    <h2 className="font-display text-3xl font-bold text-navy-950">
                      #{trackingResult.id}
                    </h2>
                    <p className="text-xs text-slate-500 mt-1">
                      Recipient: <strong>{trackingResult.customerName}</strong> &middot;{' '}
                      {trackingResult.city}
                    </p>
                  </div>
                  <div className="text-right">
                    <span className="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-800 border border-emerald-200 px-3 py-1 rounded-full text-xs font-bold">
                      <Truck size={13} />
                      {TRACK_STEPS[trackingResult.stageIndex]?.label || 'Processing'}
                    </span>
                    <p className="text-sm font-extrabold text-navy-950 mt-2">
                      COD Total: {formatPKR(trackingResult.total)}
                    </p>
                  </div>
                </div>

                {/* 4-Step Progress Milestone Bar matching Screenshot #8 */}
                <div className="grid grid-cols-1 sm:grid-cols-4 gap-4 py-2">
                  {TRACK_STEPS.map((step, idx) => {
                    const completed = idx <= (trackingResult.stageIndex ?? 0);
                    return (
                      <div key={step.label} className="relative flex flex-col items-center text-center">
                        <div
                          className={`w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm border-2 mb-2 ${
                            completed
                              ? 'bg-emerald-600 border-emerald-600 text-white'
                              : 'bg-ivory border-stone-border text-slate-400'
                          }`}
                        >
                          {completed ? <CheckCircle2 size={18} /> : <Package size={16} />}
                        </div>
                        <h3
                          className={`text-xs font-bold ${
                            completed ? 'text-navy-950' : 'text-slate-400'
                          }`}
                        >
                          {step.label}
                        </h3>
                        <p className="text-[11px] text-slate-500 mt-0.5">{step.desc}</p>
                      </div>
                    );
                  })}
                </div>

                <div className="bg-ivory border border-stone-border rounded-xl p-4 flex flex-wrap items-center justify-between gap-3 text-xs">
                  <span className="text-slate-600">
                    Need help with parcel <strong>#{trackingResult.id}</strong>?
                  </span>
                  <a
                    href={`${STORE_CONTACT.whatsappUrl}?text=${encodeURIComponent(
                      `Hello JT Collections, please share dispatch update for Order #${trackingResult.id}.`
                    )}`}
                    target="_blank"
                    rel="noreferrer"
                    className="inline-flex items-center gap-1.5 font-bold text-emerald-700 hover:underline"
                  >
                    <MessageCircle size={14} /> WhatsApp Support ({STORE_CONTACT.phone})
                  </a>
                </div>
              </div>
            )}
          </div>
        </section>
      </main>
      <Footer />
    </div>
  );
}
