import { useState } from 'react';
import { Link } from 'react-router-dom';
import { CheckCircle2 } from 'lucide-react';
import { Navbar } from '../components/Navbar';
import { Footer } from '../components/Footer';
import { BotanicalCorner, SectionHeading } from '../components/BrandOrnament';
import { useStore } from '../hooks/useStore';
import { formatPKR } from '../data/catalog';
import { STORE_CONTACT } from '../data/editorial';
import {
  PAKISTAN_STATES,
  getCitiesForState,
  isValidPakistaniPhone,
} from '../data/pakistanLocations';

export function CheckoutPage() {
  const { cart, cartSubtotal, placeOrder, accountState } = useStore();
  const [customerName, setCustomerName] = useState(
    accountState.isSignedIn ? accountState.user.name : ''
  );
  const [phone, setPhone] = useState('');
  const [email, setEmail] = useState(accountState.isSignedIn ? accountState.user.email : '');
  const [stateName, setStateName] = useState('Punjab');
  const [city, setCity] = useState('Lahore');
  const [address, setAddress] = useState('');
  const [paymentMethod, setPaymentMethod] = useState('Cash on Delivery (COD)');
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
      setPhoneError(`Enter a valid Pakistani mobile number (e.g. ${STORE_CONTACT.phone}).`);
      return;
    }
    setPhoneError('');
    setSubmitting(true);

    const order = await placeOrder({
      customerName: customerName.trim(),
      phone: phone.trim(),
      email: email.trim(),
      state: stateName,
      city,
      address: address.trim(),
      paymentMethod,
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
      <main className="flex-1">
        <section className="relative overflow-hidden bg-ivory border-b border-stone-border py-10">
          <BotanicalCorner position="top-left" />
          <BotanicalCorner position="top-right" />
          <div className="relative max-w-7xl mx-auto px-4 sm:px-6 text-center">
            <SectionHeading
              title="Checkout"
              subtitle="Complete your order securely with nationwide Cash on Delivery"
            />
          </div>
        </section>

        <section className="py-10 sm:py-12">
          <div className="max-w-7xl mx-auto px-4 sm:px-6">
            {confirmedOrder ? (
              <div className="max-w-2xl mx-auto bg-ivory border border-stone-border rounded-2xl p-6 sm:p-10 text-center">
                <CheckCircle2 size={54} className="mx-auto text-emerald-600 mb-4" />
                <span className="text-xs font-extrabold uppercase tracking-[0.2em] text-gold-600">
                  Order Confirmed
                </span>
                <h2 className="font-display text-4xl font-bold text-navy-950 mt-2 mb-3">
                  Thank You, {confirmedOrder.customerName}
                </h2>
                <p className="text-sm text-slate-600 mb-6">
                  Order <strong>#{confirmedOrder.wcOrderNumber || confirmedOrder.id}</strong> (
                  {confirmedOrder.paymentMethod}) has been recorded for{' '}
                  <strong>{confirmedOrder.address}</strong>, <strong>{confirmedOrder.city}</strong>,{' '}
                  <strong>{confirmedOrder.state}</strong>.
                </p>
                <div className="bg-white border border-stone-border rounded-xl p-5 text-left text-sm space-y-2 mb-6">
                  {confirmedOrder.items.map((item) => (
                    <div key={`${item.productId}-${item.color}`} className="flex justify-between gap-2">
                      <span>
                        {item.code} ({item.pieces}) &times; {item.quantity}
                      </span>
                      <strong>{formatPKR(item.price * item.quantity)}</strong>
                    </div>
                  ))}
                  <div className="border-t border-stone-border pt-2 flex justify-between font-extrabold text-navy-950">
                    <span>Total ({confirmedOrder.paymentMethod})</span>
                    <span>{formatPKR(confirmedOrder.total)}</span>
                  </div>
                </div>
                <div className="flex flex-wrap justify-center gap-3">
                  <Link
                    to={`/track-order/?order=${encodeURIComponent(
                      confirmedOrder.wcOrderNumber || confirmedOrder.id
                    )}`}
                    className="bg-gold-500 hover:bg-gold-600 text-white px-7 py-3 rounded-lg text-xs font-bold uppercase tracking-wider"
                  >
                    Track Your Order
                  </Link>
                  <Link
                    to="/shop/"
                    className="bg-navy-950 hover:bg-navy-800 text-white px-7 py-3 rounded-lg text-xs font-bold uppercase tracking-wider"
                  >
                    Continue Shopping
                  </Link>
                </div>
              </div>
            ) : cart.length === 0 ? (
              <div className="bg-ivory border border-dashed border-stone-border rounded-2xl p-14 text-center">
                <p className="text-slate-600 mb-5">Your cart is currently empty.</p>
                <Link
                  to="/shop/"
                  className="inline-block bg-navy-950 text-white px-7 py-3 rounded-lg text-sm font-bold"
                >
                  Explore Unstitched Suits
                </Link>
              </div>
            ) : (
              <form onSubmit={handleSubmit} className="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">
                <div className="lg:col-span-7 space-y-6">
                  {/* Step 1: Contact Information */}
                  <div className="bg-ivory border border-stone-border rounded-2xl p-5 sm:p-7 space-y-4">
                    <div className="flex items-center gap-2.5">
                      <span className="w-7 h-7 rounded-full bg-navy-950 text-white text-xs font-bold flex items-center justify-center">
                        1
                      </span>
                      <h2 className="font-display text-2xl font-bold text-navy-950">
                        Contact Information
                      </h2>
                    </div>

                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                      <label className="block text-xs font-bold uppercase tracking-wider text-navy-950">
                        Full Name *
                        <input
                          type="text"
                          required
                          value={customerName}
                          onChange={(e) => setCustomerName(e.target.value)}
                          placeholder="e.g. Ayesha Mansoor"
                          className="mt-1.5 w-full bg-white border border-stone-border rounded-lg px-4 py-2.5 text-sm font-normal focus:outline-none focus:border-gold-500"
                        />
                      </label>
                      <label className="block text-xs font-bold uppercase tracking-wider text-navy-950">
                        Pakistani Phone Number *
                        <input
                          type="tel"
                          required
                          value={phone}
                          onChange={(e) => {
                            setPhone(e.target.value);
                            if (phoneError) setPhoneError('');
                          }}
                          placeholder={STORE_CONTACT.phone}
                          className="mt-1.5 w-full bg-white border border-stone-border rounded-lg px-4 py-2.5 text-sm font-normal focus:outline-none focus:border-gold-500"
                        />
                        {phoneError && (
                          <span className="block text-[11px] font-semibold text-red-600 normal-case tracking-normal mt-1">
                            {phoneError}
                          </span>
                        )}
                      </label>
                    </div>

                    <label className="block text-xs font-bold uppercase tracking-wider text-navy-950">
                      Email Address (Optional for order updates)
                      <input
                        type="email"
                        value={email}
                        onChange={(e) => setEmail(e.target.value)}
                        placeholder={STORE_CONTACT.email}
                        className="mt-1.5 w-full bg-white border border-stone-border rounded-lg px-4 py-2.5 text-sm font-normal focus:outline-none focus:border-gold-500"
                      />
                    </label>
                  </div>

                  {/* Step 2: Shipping Address */}
                  <div className="bg-ivory border border-stone-border rounded-2xl p-5 sm:p-7 space-y-4">
                    <div className="flex items-center gap-2.5">
                      <span className="w-7 h-7 rounded-full bg-navy-950 text-white text-xs font-bold flex items-center justify-center">
                        2
                      </span>
                      <h2 className="font-display text-2xl font-bold text-navy-950">
                        Shipping Address
                      </h2>
                    </div>

                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                      <label className="block text-xs font-bold uppercase tracking-wider text-navy-950">
                        Province / State *
                        <select
                          required
                          value={stateName}
                          onChange={(e) => handleStateChange(e.target.value)}
                          className="mt-1.5 w-full bg-white border border-stone-border rounded-lg px-4 py-2.5 text-sm font-normal focus:outline-none focus:border-gold-500"
                        >
                          {PAKISTAN_STATES.map((st) => (
                            <option key={st.code} value={st.name}>
                              {st.name}
                            </option>
                          ))}
                        </select>
                      </label>
                      <label className="block text-xs font-bold uppercase tracking-wider text-navy-950">
                        City *
                        <select
                          required
                          value={city}
                          onChange={(e) => setCity(e.target.value)}
                          className="mt-1.5 w-full bg-white border border-stone-border rounded-lg px-4 py-2.5 text-sm font-normal focus:outline-none focus:border-gold-500"
                        >
                          {availableCities.map((c) => (
                            <option key={c} value={c}>
                              {c}
                            </option>
                          ))}
                        </select>
                      </label>
                    </div>

                    <label className="block text-xs font-bold uppercase tracking-wider text-navy-950">
                      Complete Delivery Address *
                      <textarea
                        rows={3}
                        required
                        value={address}
                        onChange={(e) => setAddress(e.target.value)}
                        placeholder="House No, Street, Block / Sector, Landmark"
                        className="mt-1.5 w-full bg-white border border-stone-border rounded-lg px-4 py-2.5 text-sm font-normal focus:outline-none focus:border-gold-500"
                      />
                    </label>
                  </div>
                </div>

                {/* Right: Order Summary + Payment Method */}
                <div className="lg:col-span-5">
                  <div className="bg-ivory border border-stone-border rounded-2xl p-5 sm:p-7 lg:sticky lg:top-28 space-y-5">
                    <h2 className="font-display text-2xl font-bold text-navy-950">
                      Order Summary
                    </h2>
                    <div className="space-y-3 max-h-64 overflow-y-auto pr-1">
                      {cart.map((item) => (
                        <div
                          key={`${item.productId}-${item.color}`}
                          className="flex items-center justify-between gap-3 text-sm bg-white p-2.5 rounded-xl border border-stone-border"
                        >
                          <div className="flex items-center gap-3 min-w-0">
                            <img
                              src={item.image_url}
                              alt={item.name}
                              className="w-12 h-14 rounded-md object-contain bg-ivory-soft border border-stone-border shrink-0"
                            />
                            <div className="min-w-0">
                              <p className="font-semibold text-navy-950 truncate">{item.name}</p>
                              <p className="text-xs text-slate-500">
                                {item.code} &middot; {item.color} &times; {item.quantity}
                              </p>
                            </div>
                          </div>
                          <span className="font-bold text-navy-950 shrink-0">
                            {formatPKR(item.price * item.quantity)}
                          </span>
                        </div>
                      ))}
                    </div>

                    <div className="space-y-2 text-sm border-t border-stone-border pt-4">
                      <div className="flex justify-between">
                        <span className="text-slate-600">Subtotal</span>
                        <span className="font-bold text-navy-950">{formatPKR(cartSubtotal)}</span>
                      </div>
                      <div className="flex justify-between">
                        <span className="text-slate-600">Delivery</span>
                        <span className="font-bold text-emerald-700">
                          {shippingFee === 0 ? 'FREE' : formatPKR(shippingFee)}
                        </span>
                      </div>
                      <div className="flex justify-between text-base font-extrabold text-navy-950 pt-2 border-t border-stone-border">
                        <span>Total</span>
                        <span>{formatPKR(total)}</span>
                      </div>
                    </div>

                    <div className="bg-white border border-stone-border rounded-xl p-4 space-y-2.5">
                      <h3 className="font-display text-lg font-bold text-navy-950">
                        Payment Method
                      </h3>
                      {[
                        {
                          value: 'Cash on Delivery (COD)',
                          desc: 'Pay cash safely when you receive your parcel',
                        },
                        {
                          value: 'Bank Transfer / JazzCash',
                          desc: `Account details confirmed on WhatsApp ${STORE_CONTACT.phone}`,
                        },
                      ].map((pm) => (
                        <label
                          key={pm.value}
                          className="flex items-start gap-2.5 text-xs cursor-pointer"
                        >
                          <input
                            type="radio"
                            name="paymentMethod"
                            checked={paymentMethod === pm.value}
                            onChange={() => setPaymentMethod(pm.value)}
                            className="mt-0.5 accent-[#071F35]"
                          />
                          <span>
                            <strong className="text-navy-950 block">{pm.value}</strong>
                            <span className="text-slate-500">{pm.desc}</span>
                          </span>
                        </label>
                      ))}
                    </div>

                    <button
                      type="submit"
                      disabled={submitting}
                      className="w-full bg-gold-500 hover:bg-gold-600 disabled:opacity-60 text-white py-3.5 rounded-lg font-bold text-sm uppercase tracking-wider cursor-pointer transition-colors"
                    >
                      {submitting ? 'Placing Order...' : `Place Order — ${formatPKR(total)}`}
                    </button>
                  </div>
                </div>
              </form>
            )}
          </div>
        </section>
      </main>
      <Footer />
    </div>
  );
}
