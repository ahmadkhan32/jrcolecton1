import { Link } from 'react-router-dom';
import { ArrowLeft, Minus, Plus, ShoppingBag, Trash2 } from 'lucide-react';
import { Navbar } from '../components/Navbar';
import { Footer } from '../components/Footer';
import { BotanicalCorner, SectionHeading } from '../components/BrandOrnament';
import { useStore } from '../hooks/useStore';
import { formatPKR } from '../data/catalog';

export function CartPage() {
  const { cart, cartSubtotal, updateQuantity, removeFromCart, clearCart } = useStore();
  const shipping = cartSubtotal >= 5000 || cartSubtotal === 0 ? 0 : 250;

  return (
    <div className="flex flex-col min-h-screen bg-white">
      <Navbar />
      <main className="flex-1">
        <section className="relative overflow-hidden bg-ivory border-b border-stone-border py-10">
          <BotanicalCorner position="top-left" />
          <BotanicalCorner position="top-right" />
          <div className="relative max-w-7xl mx-auto px-4 sm:px-6 text-center">
            <SectionHeading
              title="Your Cart"
              subtitle="Review your selected unstitched suits before Cash on Delivery checkout"
            />
          </div>
        </section>

        <section className="py-10 sm:py-12">
          <div className="max-w-7xl mx-auto px-4 sm:px-6">
            {cart.length === 0 ? (
              <div className="bg-ivory border border-dashed border-stone-border rounded-2xl p-14 text-center">
                <ShoppingBag size={46} className="mx-auto text-slate-300 mb-4" />
                <h2 className="font-display text-3xl font-bold text-navy-950 mb-2">
                  Your shopping bag is empty
                </h2>
                <p className="text-slate-600 mb-6">
                  Explore unstitched Dhanak, Khaddar, Linen &amp; Karandi designs.
                </p>
                <Link
                  to="/shop/"
                  className="inline-block bg-navy-950 hover:bg-navy-800 text-white px-8 py-3.5 rounded-lg text-sm font-bold"
                >
                  Browse Unstitched Suits
                </Link>
              </div>
            ) : (
              <div className="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <div className="lg:col-span-8 space-y-4">
                  <div className="hidden md:grid grid-cols-12 gap-4 px-5 py-3 bg-ivory border border-stone-border rounded-xl text-xs font-bold uppercase tracking-wider text-navy-950">
                    <div className="col-span-6">Product</div>
                    <div className="col-span-2 text-center">Price</div>
                    <div className="col-span-2 text-center">Quantity</div>
                    <div className="col-span-2 text-right">Total</div>
                  </div>

                  {cart.map((item) => (
                    <div
                      key={`${item.productId}-${item.color}`}
                      className="grid grid-cols-1 md:grid-cols-12 gap-4 items-center p-4 sm:p-5 rounded-xl border border-stone-border bg-white"
                    >
                      <div className="md:col-span-6 flex items-center gap-4 min-w-0">
                        <Link to={`/product/${item.slug}/`} className="shrink-0">
                          <img
                            src={item.image_url}
                            alt={item.name}
                            className="w-20 h-24 rounded-lg object-contain bg-ivory-soft border border-stone-border"
                          />
                        </Link>
                        <div className="min-w-0">
                          <Link
                            to={`/product/${item.slug}/`}
                            className="font-bold text-sm text-navy-950 hover:text-gold-600 line-clamp-2 block"
                          >
                            {item.name}
                          </Link>
                          <p className="text-xs text-slate-500 mt-1">
                            {item.code} &middot; {item.pieces}
                          </p>
                          <p className="text-xs text-gold-700 font-semibold mt-0.5">
                            Color: {item.color}
                          </p>
                        </div>
                      </div>

                      <div className="md:col-span-2 flex justify-between md:justify-center text-sm font-semibold text-navy-950">
                        <span className="md:hidden text-slate-500">Price:</span>
                        {formatPKR(item.price)}
                      </div>

                      <div className="md:col-span-2 flex justify-between md:justify-center items-center">
                        <span className="md:hidden text-sm text-slate-500">Quantity:</span>
                        <div className="inline-flex items-center border border-stone-border rounded-lg bg-ivory-soft">
                          <button
                            type="button"
                            onClick={() =>
                              updateQuantity(item.productId, item.color, item.quantity - 1)
                            }
                            className="p-2 text-navy-950 hover:text-gold-600 cursor-pointer"
                            aria-label="Decrease quantity"
                          >
                            <Minus size={13} />
                          </button>
                          <span className="px-2.5 text-xs font-bold">{item.quantity}</span>
                          <button
                            type="button"
                            onClick={() =>
                              updateQuantity(item.productId, item.color, item.quantity + 1)
                            }
                            className="p-2 text-navy-950 hover:text-gold-600 cursor-pointer"
                            aria-label="Increase quantity"
                          >
                            <Plus size={13} />
                          </button>
                        </div>
                      </div>

                      <div className="md:col-span-2 flex items-center justify-between md:justify-end gap-3">
                        <span className="font-extrabold text-sm text-navy-950">
                          {formatPKR(item.price * item.quantity)}
                        </span>
                        <button
                          type="button"
                          onClick={() => removeFromCart(item.productId, item.color)}
                          className="text-slate-400 hover:text-red-600 cursor-pointer"
                          aria-label="Remove item"
                        >
                          <Trash2 size={16} />
                        </button>
                      </div>
                    </div>
                  ))}

                  <div className="flex flex-wrap items-center justify-between gap-3 pt-2">
                    <Link
                      to="/shop/"
                      className="inline-flex items-center gap-2 border border-stone-border bg-white hover:border-navy-950 text-navy-950 px-5 py-2.5 rounded-lg text-xs font-bold"
                    >
                      <ArrowLeft size={14} /> Continue Shopping
                    </Link>
                    <button
                      type="button"
                      onClick={clearCart}
                      className="border border-stone-border text-slate-600 hover:text-red-600 hover:border-red-300 px-5 py-2.5 rounded-lg text-xs font-bold cursor-pointer"
                    >
                      Clear Cart
                    </button>
                  </div>
                </div>

                <div className="lg:col-span-4">
                  <div className="bg-ivory border border-stone-border rounded-2xl p-6 lg:sticky lg:top-28">
                    <h2 className="font-display text-2xl font-bold text-navy-950 mb-4">
                      Order Summary
                    </h2>
                    <div className="space-y-3 text-sm border-b border-stone-border pb-4 mb-4">
                      <div className="flex justify-between">
                        <span className="text-slate-600">Subtotal</span>
                        <span className="font-bold text-navy-950">{formatPKR(cartSubtotal)}</span>
                      </div>
                      <div className="flex justify-between">
                        <span className="text-slate-600">Nationwide COD Delivery</span>
                        <span className="font-bold text-emerald-700">
                          {shipping === 0 ? 'FREE' : formatPKR(shipping)}
                        </span>
                      </div>
                    </div>
                    <div className="flex justify-between items-baseline mb-6">
                      <span className="font-bold text-navy-950">Total</span>
                      <span className="text-2xl font-extrabold text-navy-950">
                        {formatPKR(cartSubtotal + shipping)}
                      </span>
                    </div>
                    <Link
                      to="/checkout/"
                      className="block w-full text-center bg-gold-500 hover:bg-gold-600 text-white py-3.5 rounded-lg font-bold text-sm transition-colors"
                    >
                      Proceed to Checkout &rarr;
                    </Link>
                  </div>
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
