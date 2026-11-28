import React, { useState } from 'react';
import { Link } from 'react-router-dom';
import { CheckCircle2 } from 'lucide-react';
import { Navbar } from '../components/Navbar';
import { Footer } from '../components/Footer';
import { useStore } from '../context/StoreContext';
import { formatPKR } from '../data/catalog';
import type { OrderRecord } from '../types/catalog';

export const CheckoutPage: React.FC = () => {
  const { cart, cartSubtotal, placeOrder } = useStore();
  const [customerName, setCustomerName] = useState('');
  const [phone, setPhone] = useState('');
  const [email, setEmail] = useState('');
  const [city, setCity] = useState('Lahore');
  const [address, setAddress] = useState('');
  const [paymentMethod, setPaymentMethod] = useState<'COD' | 'Bank Transfer'>('COD');
  const [confirmedOrder, setConfirmedOrder] = useState<OrderRecord | null>(null);

  const shippingFee = cartSubtotal >= 5000 || cartSubtotal === 0 ? 0 : 250;
  const total = cartSubtotal + shippingFee;

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (cart.length === 0) return;
    const order = placeOrder({
      customerName,
      phone,
      email,
      city,
      address,
      paymentMethod,
      items: cart,
      subtotal: cartSubtotal,
      shippingFee,
      total,
    });
    setConfirmedOrder(order);
  };

  return (
    <div className="flex flex-col min-h-screen bg-white">
      <Navbar />
      <main className="flex-1 py-12">
        <div className="max-w-7xl mx-auto px-4 sm:px-6">
          <h1 className="font-display text-4xl sm:text-5xl font-bold text-slate-900 mb-8">
            Checkout
          </h1>

          {confirmedOrder ? (
            <div className="max-w-2xl mx-auto bg-ivory border border-stone-border rounded-3xl p-8 sm:p-10 text-center">
              <CheckCircle2 size={54} className="mx-auto text-emerald-600 mb-4" />
              <span className="text-xs font-extrabold uppercase tracking-[0.2em] text-plum-700">
                Order Confirmed
              </span>
              <h2 className="font-display text-4xl font-bold text-slate-900 mt-2 mb-3">
                Thank You, {confirmedOrder.customerName}
              </h2>
              <p className="text-sm text-slate-600 mb-6">
                Order <strong>{confirmedOrder.id}</strong> ({confirmedOrder.paymentMethod}) has been
                received for delivery to {confirmedOrder.address}, {confirmedOrder.city}.
              </p>
              <div className="bg-white border border-stone-border rounded-2xl p-5 text-left text-sm space-y-2 mb-6">
                {confirmedOrder.items.map((item) => (
                  <div
                    key={`${item.productId}-${item.size}`}
                    className="flex justify-between"
                  >
                    <span>
                      {item.name} ({item.size}) × {item.quantity}
                    </span>
                    <strong>{formatPKR(item.price * item.quantity)}</strong>
                  </div>
                ))}
                <div className="border-t border-stone-border pt-2 flex justify-between font-extrabold">
                  <span>Total Paid / Due</span>
                  <span>{formatPKR(confirmedOrder.total)}</span>
                </div>
              </div>
              <div className="flex flex-wrap justify-center gap-3">
                <Link
                  to="/my-account/"
                  className="bg-plum-950 text-white px-7 py-3 rounded-full text-xs font-bold uppercase tracking-wider"
                >
                  View in My Account
                </Link>
                <Link
                  to="/shop/"
                  className="border border-stone-border bg-white text-slate-800 px-7 py-3 rounded-full text-xs font-bold uppercase tracking-wider"
                >
                  Continue Shopping
                </Link>
              </div>
            </div>
          ) : cart.length === 0 ? (
            <div className="bg-ivory border border-dashed border-stone-border rounded-3xl p-14 text-center">
              <p className="text-slate-600 mb-5">Your cart is currently empty.</p>
              <Link
                to="/shop/"
                className="inline-block bg-plum-950 text-white px-7 py-3 rounded-full text-sm font-bold"
              >
                Explore Shop
              </Link>
            </div>
          ) : (
            <form onSubmit={handleSubmit} className="grid grid-cols-1 lg:grid-cols-12 gap-10">
              <div className="lg:col-span-7 bg-ivory border border-stone-border rounded-3xl p-6 sm:p-8 space-y-5">
                <h2 className="font-display text-2xl font-bold text-slate-900">
                  Delivery Details
                </h2>

                <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <label className="block text-xs font-bold uppercase tracking-wider text-slate-700">
                    Full Name
                    <input
                      type="text"
                      required
                      value={customerName}
                      onChange={(e) => setCustomerName(e.target.value)}
                      placeholder="Ayesha Mansoor"
                      className="mt-1.5 w-full bg-white border border-stone-border rounded-xl px-4 py-3 text-sm font-normal"
                    />
                  </label>
                  <label className="block text-xs font-bold uppercase tracking-wider text-slate-700">
                    Phone / WhatsApp
                    <input
                      type="tel"
                      required
                      value={phone}
                      onChange={(e) => setPhone(e.target.value)}
                      placeholder="+92 300 1234567"
                      className="mt-1.5 w-full bg-white border border-stone-border rounded-xl px-4 py-3 text-sm font-normal"
                    />
                  </label>
                </div>

                <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <label className="block text-xs font-bold uppercase tracking-wider text-slate-700">
                    Email Address
                    <input
                      type="email"
                      required
                      value={email}
                      onChange={(e) => setEmail(e.target.value)}
                      placeholder="you@example.com"
                      className="mt-1.5 w-full bg-white border border-stone-border rounded-xl px-4 py-3 text-sm font-normal"
                    />
                  </label>
                  <label className="block text-xs font-bold uppercase tracking-wider text-slate-700">
                    City
                    <input
                      type="text"
                      required
                      value={city}
                      onChange={(e) => setCity(e.target.value)}
                      className="mt-1.5 w-full bg-white border border-stone-border rounded-xl px-4 py-3 text-sm font-normal"
                    />
                  </label>
                </div>

                <label className="block text-xs font-bold uppercase tracking-wider text-slate-700">
                  Complete Shipping Address
                  <textarea
                    rows={3}
                    required
                    value={address}
                    onChange={(e) => setAddress(e.target.value)}
                    placeholder="House / Street / Sector"
                    className="mt-1.5 w-full bg-white border border-stone-border rounded-xl px-4 py-3 text-sm font-normal"
                  />
                </label>

                <div>
                  <span className="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Payment Method
                  </span>
                  <div className="grid grid-cols-2 gap-3">
                    {(['COD', 'Bank Transfer'] as const).map((method) => (
                      <button
                        key={method}
                        type="button"
                        onClick={() => setPaymentMethod(method)}
                        className={`py-3 px-4 rounded-xl border text-sm font-bold cursor-pointer ${
                          paymentMethod === method
                            ? 'bg-plum-950 text-white border-plum-950'
                            : 'bg-white text-slate-700 border-stone-border'
                        }`}
                      >
                        {method === 'COD' ? 'Cash on Delivery (COD)' : 'Bank Transfer / IBFT'}
                      </button>
                    ))}
                  </div>
                </div>
              </div>

              <div className="lg:col-span-5">
                <div className="bg-white border border-stone-border rounded-3xl p-6 sm:p-8 sticky top-28">
                  <h2 className="font-display text-2xl font-bold text-slate-900 mb-5">
                    Order Summary
                  </h2>
                  <div className="space-y-3 mb-5 max-h-72 overflow-y-auto pr-1">
                    {cart.map((item) => (
                      <div
                        key={`${item.productId}-${item.size}-${item.color}`}
                        className="flex items-center justify-between gap-3 text-sm"
                      >
                        <div className="flex items-center gap-3 min-w-0">
                          <img
                            src={item.image_url}
                            alt={item.name}
                            className="w-12 h-14 rounded-lg object-cover bg-ivory shrink-0"
                          />
                          <div className="min-w-0">
                            <p className="font-semibold text-slate-900 truncate">{item.name}</p>
                            <p className="text-xs text-slate-500">
                              {item.size} · {item.color} × {item.quantity}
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
                      <span>Total</span>
                      <span>{formatPKR(total)}</span>
                    </div>
                  </div>

                  <button
                    type="submit"
                    className="w-full bg-gold-500 hover:bg-gold-600 text-white py-4 rounded-full font-bold text-sm uppercase tracking-wider cursor-pointer"
                  >
                    Place Order — {formatPKR(total)}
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
};
