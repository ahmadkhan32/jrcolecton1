import { useState } from 'react';
import { Link } from 'react-router-dom';
import { CheckCircle2 } from 'lucide-react';
import { Navbar } from '../components/Navbar';
import { Footer } from '../components/Footer';
import { useStore } from '../hooks/useStore';
import { formatPKR } from '../data/catalog';
import {
  PAKISTAN_STATES,
  getCitiesForState,
  isValidPakistaniPhone,
} from '../data/pakistanLocations';

export function CheckoutPage() {
  const { cart, cartSubtotal, placeOrder } = useStore();
  const [customerName, setCustomerName] = useState('');
  const [phone, setPhone] = useState('');
  const [stateName, setStateName] = useState('Punjab');
  const [city, setCity] = useState('Lahore');
  const [address, setAddress] = useState('');
  const [phoneError, setPhoneError] = useState('');
  const [submitting, setSubmitting] = useState(false);
  const [confirmedOrder, setConfirmedOrder] = useState(null);

  const availableCities = getCitiesForState(stateName);
  const shippingFee = cartSubtotal >= 5000 || cartSubtotal === 0 ? 0 : 250;
  const total = cartSubtotal + shippingFee;

  const handleStateChange = (nextState) => {
    setStateName(nextState);
    const nextCities = getCitiesForState(nextState);
    setCity(nextCities[0] || '');
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    if (cart.length === 0) return;
    if (!isValidPakistaniPhone(phone)) {
      setPhoneError('Enter a valid Pakistani mobile number (e.g. 0334-8829157 or +92 334 8829157).');
      return;
    }
    setPhoneError('');
    setSubmitting(true);

    const order = await placeOrder({
      customerName: customerName.trim(),
      phone: phone.trim(),
      state: stateName,
      city,
      address: address.trim(),
      paymentMethod: 'Cash on Delivery (COD)',
      items: cart,
      subtotal: cartSubtotal,
      shippingFee,
      total,
    });
    setSubmitting(false);
    setConfirmedOrder(order);
  };

  return (
    <div className="flex flex-col min-h-screen bg-white">
      <Navbar />
      <main className="flex-1 py-10 sm:py-12">
        <div className="max-w-7xl mx-auto px-4 sm:px-6">
          <h1 className="font-display text-4xl sm:text-5xl font-bold text-slate-900 mb-8">
            Checkout
          </h1>

          {confirmedOrder ? (
            <div className="max-w-2xl mx-auto bg-ivory border border-stone-border rounded-3xl p-6 sm:p-10 text-center">
              <CheckCircle2 size={54} className="mx-auto text-emerald-600 mb-4" />
              <span className="text-xs font-extrabold uppercase tracking-[0.2em] text-plum-700">
                Order Confirmed
              </span>
              <h2 className="font-display text-4xl font-bold text-slate-900 mt-2 mb-3">
                Thank You, {confirmedOrder.customerName}
              </h2>
              <p className="text-sm text-slate-600 mb-6">
                Order <strong>#{confirmedOrder.wcOrderNumber || confirmedOrder.id}</strong> (
                {confirmedOrder.paymentMethod}) has been received for delivery to{' '}
                <strong>{confirmedOrder.address}</strong>, <strong>{confirmedOrder.city}</strong>,{' '}
                <strong>{confirmedOrder.state}</strong>.
              </p>
              <div className="bg-white border border-stone-border rounded-2xl p-5 text-left text-sm space-y-2 mb-6">
                {confirmedOrder.items.map((item) => (
                  <div key={`${item.productId}-${item.color}`} className="flex justify-between gap-2">
                    <span>
                      {item.code} ({item.pieces}) &times; {item.quantity}
                    </span>
                    <strong>{formatPKR(item.price * item.quantity)}</strong>
                  </div>
                ))}
                <div className="border-t border-stone-border pt-2 flex justify-between font-extrabold">
                  <span>Total (Cash on Delivery)</span>
                  <span>{formatPKR(confirmedOrder.total)}</span>
                </div>
              </div>
              <Link
                to="/shop/"
                className="inline-block bg-plum-950 text-white px-8 py-3.5 rounded-full text-xs font-bold uppercase tracking-wider"
              >
                Continue Shopping
              </Link>
            </div>
          ) : cart.length === 0 ? (
            <div className="bg-ivory border border-dashed border-stone-border rounded-3xl p-14 text-center">
              <p className="text-slate-600 mb-5">Your cart is currently empty.</p>
              <Link
                to="/shop/"
                className="inline-block bg-plum-950 text-white px-7 py-3 rounded-full text-sm font-bold"
              >
                Explore Unstitched Suits
              </Link>
            </div>
          ) : (
            <form onSubmit={handleSubmit} className="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">
              <div className="lg:col-span-7 bg-ivory border border-stone-border rounded-3xl p-5 sm:p-8 space-y-5">
                <div>
                  <span className="text-[11px] font-extrabold uppercase tracking-[0.2em] text-plum-700 block mb-1">
                    Cash on Delivery Across Pakistan
                  </span>
                  <h2 className="font-display text-2xl sm:text-3xl font-bold text-slate-900">
                    Delivery Information
                  </h2>
                </div>

                <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <label className="block text-xs font-bold uppercase tracking-wider text-slate-700">
                    Full Name *
                    <input
                      type="text"
                      required
                      value={customerName}
                      onChange={(e) => setCustomerName(e.target.value)}
                      placeholder="e.g. Ayesha Mansoor"
                      className="mt-1.5 w-full bg-white border border-stone-border rounded-xl px-4 py-3 text-sm font-normal focus:outline-none focus:border-plum-600"
                    />
                  </label>
                  <label className="block text-xs font-bold uppercase tracking-wider text-slate-700">
                    Pakistani Phone Number *
                    <input
                      type="tel"
                      required
                      value={phone}
                      onChange={(e) => {
                        setPhone(e.target.value);
                        if (phoneError) setPhoneError('');
                      }}
                      placeholder="0334-8829157 or +92 334 8829157"
                      className="mt-1.5 w-full bg-white border border-stone-border rounded-xl px-4 py-3 text-sm font-normal focus:outline-none focus:border-plum-600"
                    />
                    {phoneError && (
                      <span className="block text-[11px] font-semibold text-red-600 normal-case tracking-normal mt-1">
                        {phoneError}
                      </span>
                    )}
                  </label>
                </div>

                <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <label className="block text-xs font-bold uppercase tracking-wider text-slate-700">
                    Select State / Province (Pakistan) *
                    <select
                      required
                      value={stateName}
                      onChange={(e) => handleStateChange(e.target.value)}
                      className="mt-1.5 w-full bg-white border border-stone-border rounded-xl px-4 py-3 text-sm font-normal focus:outline-none focus:border-plum-600"
                    >
                      {PAKISTAN_STATES.map((st) => (
                        <option key={st.code} value={st.name}>
                          {st.name}
                        </option>
                      ))}
                    </select>
                  </label>
                  <label className="block text-xs font-bold uppercase tracking-wider text-slate-700">
                    Select City *
                    <select
                      required
                      value={city}
                      onChange={(e) => setCity(e.target.value)}
                      className="mt-1.5 w-full bg-white border border-stone-border rounded-xl px-4 py-3 text-sm font-normal focus:outline-none focus:border-plum-600"
                    >
                      {availableCities.map((c) => (
                        <option key={c} value={c}>
                          {c}
                        </option>
                      ))}
                    </select>
                  </label>
                </div>

                <label className="block text-xs font-bold uppercase tracking-wider text-slate-700">
                  Complete Delivery Address *
                  <textarea
                    rows={3}
                    required
                    value={address}
                    onChange={(e) => setAddress(e.target.value)}
                    placeholder="House No, Street, Block / Sector, Landmark"
                    className="mt-1.5 w-full bg-white border border-stone-border rounded-xl px-4 py-3 text-sm font-normal focus:outline-none focus:border-plum-600"
                  />
                </label>
              </div>

              <div className="lg:col-span-5">
                <div className="bg-white border border-stone-border rounded-3xl p-5 sm:p-8 lg:sticky lg:top-28">
                  <h2 className="font-display text-2xl font-bold text-slate-900 mb-5">
                    Order Summary
                  </h2>
                  <div className="space-y-3 mb-5 max-h-72 overflow-y-auto pr-1">
                    {cart.map((item) => (
                      <div
                        key={`${item.productId}-${item.color}`}
                        className="flex items-center justify-between gap-3 text-sm"
                      >
                        <div className="flex items-center gap-3 min-w-0">
                          <img
                            src={item.image_url}
                            alt={item.name}
                            className="w-12 h-14 rounded-lg object-contain bg-ivory border border-stone-border shrink-0"
                          />
                          <div className="min-w-0">
                            <p className="font-semibold text-slate-900 truncate">{item.name}</p>
                            <p className="text-xs text-slate-500">
                              {item.code} &middot; {item.color} &times; {item.quantity}
                            </p>
                          </div>
                        </div>
                        <span className="font-bold shrink-0">
                          {formatPKR(item.price * item.quantity)}
                        </span>
                      </div>
                    ))}
                  </div>

                  <div className="space-y-2.5 text-sm border-t border-stone-border pt-4 mb-5">
                    <div className="flex justify-between">
                      <span className="text-slate-600">Subtotal</span>
                      <span className="font-bold">{formatPKR(cartSubtotal)}</span>
                    </div>
                    <div className="flex justify-between">
                      <span className="text-slate-600">Delivery</span>
                      <span className="font-bold">
                        {shippingFee === 0 ? 'FREE' : formatPKR(shippingFee)}
                      </span>
                    </div>
                    <div className="flex justify-between text-base font-extrabold pt-2 border-t border-stone-border">
                      <span>Total (Cash on Delivery)</span>
                      <span>{formatPKR(total)}</span>
                    </div>
                  </div>

                  <button
                    type="submit"
                    disabled={submitting}
                    className="w-full bg-gold-500 hover:bg-gold-600 disabled:opacity-60 text-white py-4 rounded-full font-bold text-sm uppercase tracking-wider cursor-pointer"
                  >
                    {submitting ? 'Placing Order...' : `Place Order — ${formatPKR(total)}`}
                  </button>
                </div>
              </div>
            </form>
          )}
        </div>
      </main>
      <Footer />
    </div>
  );
}
