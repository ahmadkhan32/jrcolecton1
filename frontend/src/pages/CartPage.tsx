import React from 'react';
import { Link } from 'react-router-dom';
import { Minus, Plus, ShoppingBag, Trash2 } from 'lucide-react';
import { Navbar } from '../components/Navbar';
import { Footer } from '../components/Footer';
import { useStore } from '../context/StoreContext';
import { formatPKR } from '../data/catalog';

export const CartPage: React.FC = () => {
  const { cart, cartSubtotal, updateQuantity, removeFromCart } = useStore();
  const shipping = cartSubtotal >= 5000 || cartSubtotal === 0 ? 0 : 250;

  return (
    <div className="flex flex-col min-h-screen bg-white">
      <Navbar />
      <main className="flex-1 py-12">
        <div className="max-w-7xl mx-auto px-4 sm:px-6">
          <h1 className="font-display text-4xl sm:text-5xl font-bold text-slate-900 mb-8">
            Shopping Cart
          </h1>

          {cart.length === 0 ? (
            <div className="bg-ivory border border-dashed border-stone-border rounded-3xl p-16 text-center">
              <ShoppingBag size={44} className="mx-auto text-slate-300 mb-4" />
              <h2 className="font-display text-3xl font-bold mb-2">Your bag is empty</h2>
              <p className="text-slate-600 mb-6">
                Discover signature Khadar, Lelan, and Dhank couture pieces.
              </p>
              <Link
                to="/shop/"
                className="inline-block bg-plum-950 text-white px-8 py-3.5 rounded-full text-sm font-bold"
              >
                Browse Collections
              </Link>
            </div>
          ) : (
            <div className="grid grid-cols-1 lg:grid-cols-12 gap-10">
              <div className="lg:col-span-8 space-y-4">
                {cart.map((item) => (
                  <div
                    key={`${item.productId}-${item.size}-${item.color}`}
                    className="flex gap-5 p-5 rounded-2xl border border-stone-border bg-white"
                  >
                    <img
                      src={item.image_url}
                      alt={item.name}
                      className="w-24 h-28 rounded-xl object-cover bg-ivory shrink-0"
                    />
                    <div className="flex-1 min-w-0">
                      <div className="flex items-start justify-between gap-4">
                        <div>
                          <Link
                            to={`/product/${item.slug}/`}
                            className="font-bold text-slate-900 hover:text-plum-700"
                          >
                            {item.name}
                          </Link>
                          <p className="text-xs text-slate-500 mt-1">
                            {item.category} · Size: {item.size} · Color: {item.color}
                          </p>
                        </div>
                        <button
                          type="button"
                          onClick={() => removeFromCart(item.productId, item.size, item.color)}
                          className="text-slate-400 hover:text-red-600 cursor-pointer"
                          aria-label="Remove item"
                        >
                          <Trash2 size={17} />
                        </button>
                      </div>

                      <div className="flex items-center justify-between mt-4">
                        <div className="inline-flex items-center border border-stone-border rounded-full">
                          <button
                            type="button"
                            onClick={() =>
                              updateQuantity(
                                item.productId,
                                item.size,
                                item.color,
                                item.quantity - 1
                              )
                            }
                            className="p-2 cursor-pointer"
                          >
                            <Minus size={14} />
                          </button>
                          <span className="px-3 text-sm font-bold">{item.quantity}</span>
                          <button
                            type="button"
                            onClick={() =>
                              updateQuantity(
                                item.productId,
                                item.size,
                                item.color,
                                item.quantity + 1
                              )
                            }
                            className="p-2 cursor-pointer"
                          >
                            <Plus size={14} />
                          </button>
                        </div>
                        <span className="font-extrabold text-slate-900">
                          {formatPKR(item.price * item.quantity)}
                        </span>
                      </div>
                    </div>
                  </div>
                ))}
              </div>

              <div className="lg:col-span-4">
                <div className="bg-ivory border border-stone-border rounded-2xl p-6 sticky top-28">
                  <h2 className="font-display text-2xl font-bold mb-4">Order Summary</h2>
                  <div className="space-y-3 text-sm border-b border-stone-border pb-4 mb-4">
                    <div className="flex justify-between">
                      <span className="text-slate-600">Subtotal</span>
                      <span className="font-bold">{formatPKR(cartSubtotal)}</span>
                    </div>
                    <div className="flex justify-between">
                      <span className="text-slate-600">Shipping</span>
                      <span className="font-bold">
                        {shipping === 0 ? 'FREE' : formatPKR(shipping)}
                      </span>
                    </div>
                  </div>
                  <div className="flex justify-between items-baseline mb-6">
                    <span className="font-bold">Total</span>
                    <span className="text-2xl font-extrabold text-slate-900">
                      {formatPKR(cartSubtotal + shipping)}
                    </span>
                  </div>
                  <Link
                    to="/checkout/"
                    className="block w-full text-center bg-gold-500 hover:bg-gold-600 text-white py-3.5 rounded-full font-bold text-sm"
                  >
                    Proceed to Checkout &rarr;
                  </Link>
                </div>
              </div>
            </div>
          )}
        </div>
      </main>
      <Footer />
    </div>
  );
};
