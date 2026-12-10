import { useEffect, useState } from 'react';
import { CheckCircle2, Minus, Plus, ShieldCheck, Truck, X } from 'lucide-react';
import { Link } from 'react-router-dom';
import { useStore } from '../hooks/useStore';
import { formatPKR } from '../data/catalog';
import { STORE_CONTACT } from '../data/editorial';
import {
  PAKISTAN_STATES,
  getCitiesForState,
  isValidPakistaniPhone,
} from '../data/pakistanLocations';

export function QuickBuyModal() {
  const { quickBuyItem, setQuickBuyItem, placeOrder } = useStore();

  const [quantity, setQuantity] = useState(1);
  const [selectedColor, setSelectedColor] = useState('');
  const [customerName, setCustomerName] = useState('');
  const [phone, setPhone] = useState('');
  const [address, setAddress] = useState('');
  const [stateName, setStateName] = useState('Punjab');
  const [city, setCity] = useState('Lahore');
  const [phoneError, setPhoneError] = useState('');
  const [submitting, setSubmitting] = useState(false);
  const [confirmedOrder, setConfirmedOrder] = useState(null);

  useEffect(() => {
    if (quickBuyItem?.product) {
      setQuantity(Math.max(1, quickBuyItem.quantity || 1));
      setSelectedColor(
        quickBuyItem.color || quickBuyItem.product.colors?.[0] || 'As Shown'
      );
      setPhoneError('');
      setConfirmedOrder(null);
      setSubmitting(false);
    }
  }, [quickBuyItem]);

  if (!quickBuyItem?.product) return null;

  const { product } = quickBuyItem;
  const availableCities = getCitiesForState(stateName);
  const subtotal = (product.price || 0) * quantity;
  const shippingFee = subtotal >= 5000 || subtotal === 0 ? 0 : 250;
  const total = subtotal + shippingFee;

  const handleStateChange = (nextState) => {
    setStateName(nextState);
    const nextCities = getCitiesForState(nextState);
    setCity(nextCities[0] || '');
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    if (!isValidPakistaniPhone(phone)) {
      setPhoneError(`Enter a valid Pakistani mobile number (e.g. ${STORE_CONTACT.phone}).`);
      return;
    }
    setPhoneError('');
    setSubmitting(true);

    const itemEntry = {
      productId: product.id,
      code: product.code,
      slug: product.slug,
      name: product.name,
      category: product.category,
      pieces: product.pieces,
      price: product.price,
      image_url: product.image_urls[0],
      color: selectedColor,
      quantity,
    };

    const order = await placeOrder({
      customerName: customerName.trim(),
      phone: phone.trim(),
      address: address.trim(),
      state: stateName,
      city,
      paymentMethod: 'Cash on Delivery (COD)',
      items: [itemEntry],
      subtotal,
      shippingFee,
      total,
      clearExistingCart: false,
    });

    setSubmitting(false);
    setConfirmedOrder(order);
  };

  const closeModal = () => {
    setQuickBuyItem(null);
    setConfirmedOrder(null);
  };

  return (
    <div
      className="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-navy-950/65 backdrop-blur-xs overflow-y-auto"
      onClick={closeModal}
      role="dialog"
      aria-modal="true"
      aria-label="Quick Buy Now Order"
    >
      <div
        className="relative w-full max-w-lg bg-white rounded-2xl shadow-2xl border border-stone-border overflow-hidden my-auto max-h-[94vh] flex flex-col"
        onClick={(e) => e.stopPropagation()}
      >
        <div className="flex items-center justify-between px-5 sm:px-6 py-4 bg-navy-950 text-white shrink-0">
          <div>
            <span className="text-[10px] font-extrabold uppercase tracking-[0.2em] text-gold-400 block">
              Express Cash on Delivery
            </span>
            <h3 className="font-display text-2xl font-bold leading-tight">Quick Buy Now</h3>
          </div>
          <button
            type="button"
            onClick={closeModal}
            aria-label="Close quick buy popup"
            className="p-2 rounded-full bg-white/10 hover:bg-white/20 text-white cursor-pointer"
          >
            <X size={18} />
          </button>
        </div>

        <div className="p-5 sm:p-6 overflow-y-auto space-y-5">
          {confirmedOrder ? (
            <div className="text-center py-4 space-y-4">
              <img
                src="/logo.png"
                alt="JT Collections — Your Identity, Our Design"
                className="h-10 w-auto object-contain mx-auto"
              />
              <CheckCircle2 size={48} className="mx-auto text-emerald-600" />
              <div>
                <span className="text-[11px] font-extrabold uppercase tracking-[0.2em] text-gold-600">
                  Order Placed Successfully
                </span>
                <h4 className="font-display text-3xl font-bold text-navy-950 mt-1">
                  Thank You, {confirmedOrder.customerName}
                </h4>
              </div>
              <p className="text-sm text-slate-600">
                Order <strong>#{confirmedOrder.wcOrderNumber || confirmedOrder.id}</strong> (Cash on
                Delivery) has been received for <strong>{confirmedOrder.address}</strong>,{' '}
                <strong>{confirmedOrder.city}</strong>, <strong>{confirmedOrder.state}</strong>.
              </p>

              <div className="bg-ivory border border-stone-border rounded-xl p-4 text-left text-sm space-y-2">
                <div className="flex justify-between gap-2">
                  <span>
                    {product.code} ({selectedColor}) &times; {quantity}
                  </span>
                  <strong>{formatPKR(subtotal)}</strong>
                </div>
                <div className="flex justify-between gap-2 text-slate-600">
                  <span>Nationwide Delivery</span>
                  <strong>{shippingFee === 0 ? 'FREE' : formatPKR(shippingFee)}</strong>
                </div>
                <div className="flex justify-between gap-2 pt-2 border-t border-stone-border font-extrabold text-navy-950">
                  <span>Payable on Delivery</span>
                  <span>{formatPKR(total)}</span>
                </div>
              </div>

              <div className="grid grid-cols-2 gap-3">
                <Link
                  to={`/track-order/?order=${encodeURIComponent(
                    confirmedOrder.wcOrderNumber || confirmedOrder.id
                  )}`}
                  onClick={closeModal}
                  className="py-3 rounded-lg border border-navy-950/25 text-navy-950 text-xs font-bold uppercase tracking-wider text-center"
                >
                  Track Order
                </Link>
                <button
                  type="button"
                  onClick={closeModal}
                  className="bg-navy-950 hover:bg-navy-800 text-white py-3 rounded-lg text-xs font-bold uppercase tracking-wider cursor-pointer"
                >
                  Continue Shopping
                </button>
              </div>
            </div>
          ) : (
            <form onSubmit={handleSubmit} className="space-y-4">
              <div className="flex items-center gap-3.5 p-3.5 rounded-xl bg-ivory border border-stone-border">
                <img
                  src={product.image_urls[0]}
                  alt={product.name}
                  className="w-16 h-20 rounded-lg object-contain bg-white border border-stone-border shrink-0"
                />
                <div className="flex-1 min-w-0">
                  <p className="text-[11px] font-bold uppercase tracking-wider text-gold-600">
                    {product.code} &middot; {product.pieces}
                  </p>
                  <h4 className="font-bold text-sm text-navy-950 line-clamp-1">
                    {product.name}
                  </h4>
                  <div className="flex flex-wrap items-center justify-between gap-2 mt-2">
                    <span className="font-extrabold text-sm text-navy-950">
                      {formatPKR(product.price)}
                    </span>
                    <div className="inline-flex items-center border border-stone-border rounded-lg bg-white px-1.5 py-0.5">
                      <button
                        type="button"
                        onClick={() => setQuantity((q) => Math.max(1, q - 1))}
                        className="p-1 text-navy-950 cursor-pointer"
                        aria-label="Decrease quantity"
                      >
                        <Minus size={12} />
                      </button>
                      <span className="px-2 text-xs font-bold">{quantity}</span>
                      <button
                        type="button"
                        onClick={() => setQuantity((q) => q + 1)}
                        className="p-1 text-navy-950 cursor-pointer"
                        aria-label="Increase quantity"
                      >
                        <Plus size={12} />
                      </button>
                    </div>
                  </div>
                </div>
              </div>

              {product.colors?.length > 1 && (
                <div>
                  <span className="text-xs font-bold uppercase tracking-wider text-slate-700 block mb-1.5">
                    Color
                  </span>
                  <div className="flex flex-wrap gap-1.5">
                    {product.colors.map((clr) => (
                      <button
                        key={clr}
                        type="button"
                        onClick={() => setSelectedColor(clr)}
                        className={`px-3 py-1 rounded-lg text-xs font-bold border cursor-pointer ${
                          selectedColor === clr
                            ? 'bg-navy-950 text-white border-navy-950'
                            : 'bg-white text-slate-700 border-stone-border'
                        }`}
                      >
                        {clr}
                      </button>
                    ))}
                  </div>
                </div>
              )}

              <div>
                <label className="text-xs font-bold uppercase tracking-wider text-slate-700 block mb-1">
                  Full Name *
                </label>
                <input
                  type="text"
                  required
                  value={customerName}
                  onChange={(e) => setCustomerName(e.target.value)}
                  placeholder="e.g. Ayesha Khan"
                  className="w-full px-3.5 py-2.5 rounded-lg border border-stone-border bg-white text-sm focus:outline-none focus:border-gold-500"
                />
              </div>

              <div>
                <label className="text-xs font-bold uppercase tracking-wider text-slate-700 block mb-1">
                  Pakistani Phone Number *
                </label>
                <input
                  type="tel"
                  required
                  value={phone}
                  onChange={(e) => {
                    setPhone(e.target.value);
                    if (phoneError) setPhoneError('');
                  }}
                  placeholder={STORE_CONTACT.phone}
                  className="w-full px-3.5 py-2.5 rounded-lg border border-stone-border bg-white text-sm focus:outline-none focus:border-gold-500"
                />
                {phoneError && (
                  <p className="text-xs font-semibold text-red-600 mt-1">{phoneError}</p>
                )}
              </div>

              <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                  <label className="text-xs font-bold uppercase tracking-wider text-slate-700 block mb-1">
                    State / Province (Pakistan) *
                  </label>
                  <select
                    required
                    value={stateName}
                    onChange={(e) => handleStateChange(e.target.value)}
                    className="w-full px-3.5 py-2.5 rounded-lg border border-stone-border bg-white text-sm focus:outline-none focus:border-gold-500"
                  >
                    {PAKISTAN_STATES.map((st) => (
                      <option key={st.code} value={st.name}>
                        {st.name}
                      </option>
                    ))}
                  </select>
                </div>

                <div>
                  <label className="text-xs font-bold uppercase tracking-wider text-slate-700 block mb-1">
                    City *
                  </label>
                  <select
                    required
                    value={city}
                    onChange={(e) => setCity(e.target.value)}
                    className="w-full px-3.5 py-2.5 rounded-lg border border-stone-border bg-white text-sm focus:outline-none focus:border-gold-500"
                  >
                    {availableCities.map((c) => (
                      <option key={c} value={c}>
                        {c}
                      </option>
                    ))}
                  </select>
                </div>
              </div>

              <div>
                <label className="text-xs font-bold uppercase tracking-wider text-slate-700 block mb-1">
                  Delivery Address *
                </label>
                <textarea
                  rows={2}
                  required
                  value={address}
                  onChange={(e) => setAddress(e.target.value)}
                  placeholder="House No, Street, Block / Sector, Landmark"
                  className="w-full px-3.5 py-2.5 rounded-lg border border-stone-border bg-white text-sm focus:outline-none focus:border-gold-500"
                />
              </div>

              <div className="bg-ivory border border-stone-border rounded-xl p-3.5 text-xs space-y-1.5">
                <div className="flex justify-between text-slate-600">
                  <span className="inline-flex items-center gap-1.5">
                    <Truck size={14} className="text-navy-950" /> Delivery Fee
                  </span>
                  <strong className="text-navy-950">
                    {shippingFee === 0 ? 'FREE' : formatPKR(shippingFee)}
                  </strong>
                </div>
                <div className="flex justify-between text-sm font-extrabold text-navy-950 pt-1 border-t border-stone-border">
                  <span>Total Payable (COD)</span>
                  <span>{formatPKR(total)}</span>
                </div>
              </div>

              <button
                type="submit"
                disabled={submitting}
                className="w-full inline-flex items-center justify-center gap-2 bg-gold-500 hover:bg-gold-600 disabled:opacity-60 text-white py-3.5 px-6 rounded-lg text-sm font-bold uppercase tracking-wider transition-colors cursor-pointer"
              >
                <ShieldCheck size={16} />
                {submitting ? 'Placing Order...' : `Confirm Order — ${formatPKR(total)}`}
              </button>
            </form>
          )}
        </div>
      </div>
    </div>
  );
}
