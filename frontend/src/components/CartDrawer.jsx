import { Link } from 'react-router-dom';
import { Minus, Plus, ShoppingBag, Trash2, X } from 'lucide-react';
import { useStore } from '../hooks/useStore';
import { formatPKR } from '../data/catalog';

const FREE_SHIPPING_THRESHOLD = 5000;

export function CartDrawer() {
  const {
    cart,
    cartCount,
    cartSubtotal,
    isCartOpen,
    setIsCartOpen,
    updateQuantity,
    removeFromCart,
    clearCart,
  } = useStore();

  if (!isCartOpen) return null;

  const remaining = Math.max(0, FREE_SHIPPING_THRESHOLD - cartSubtotal);
  const shippingFee = cartSubtotal >= FREE_SHIPPING_THRESHOLD || cartSubtotal === 0 ? 0 : 250;
  const progressPct = Math.min(100, Math.round((cartSubtotal / FREE_SHIPPING_THRESHOLD) * 100));

  return (
    <div className="fixed inset-0 z-50">
      <div
        className="absolute inset-0 bg-slate-950/50 backdrop-blur-xs"
        onClick={() => setIsCartOpen(false)}
      />
      <aside
        className="absolute right-0 top-0 bottom-0 w-full max-w-md bg-white shadow-2xl flex flex-col"
        role="dialog"
        aria-modal="true"
        aria-label="Shopping Bag Drawer"
      >
        <div className="flex items-center justify-between px-6 py-5 border-b border-stone-border">
          <div className="flex items-center gap-2.5">
            <ShoppingBag size={20} className="text-plum-700" />
            <h3 className="font-display text-2xl font-bold text-slate-900">
              Your Bag ({cartCount})
            </h3>
          </div>
          <div className="flex items-center gap-2">
            {cart.length > 0 && (
              <button
                type="button"
                onClick={clearCart}
                className="text-[11px] font-bold uppercase tracking-wider text-slate-500 hover:text-red-600 px-2 py-1 rounded-full cursor-pointer"
              >
                Clear All
              </button>
            )}
            <button
              type="button"
              onClick={() => setIsCartOpen(false)}
              aria-label="Close bag"
              className="p-2 rounded-full hover:bg-ivory cursor-pointer"
            >
              <X size={20} />
            </button>
          </div>
        </div>

        <div className="px-6 py-3.5 bg-ivory border-b border-stone-border">
          <p className="text-xs font-semibold text-slate-700 mb-2">
            {remaining === 0
              ? 'Complimentary nationwide delivery unlocked!'
              : `Add ${formatPKR(remaining)} more for free delivery`}
          </p>
          <div className="h-1.5 bg-stone-border rounded-full overflow-hidden">
            <div
              className="h-full bg-gold-500 transition-all duration-300"
              style={{ width: `${progressPct}%` }}
            />
          </div>
        </div>

        <div className="flex-1 overflow-y-auto px-6 py-5 space-y-4">
          {cart.length === 0 ? (
            <div className="text-center py-16">
              <ShoppingBag size={40} className="mx-auto text-slate-300 mb-3" />
              <p className="font-semibold text-slate-700 mb-1">Your shopping bag is empty</p>
              <p className="text-sm text-slate-500 mb-6">
                Explore unstitched Dhanak, Khaddar, Linen &amp; Karandi suits.
              </p>
              <Link
                to="/shop/"
                onClick={() => setIsCartOpen(false)}
                className="inline-block bg-plum-950 text-white px-6 py-3 rounded-full text-xs font-bold uppercase tracking-wider"
              >
                Explore Shop
              </Link>
            </div>
          ) : (
            cart.map((item) => (
              <div
                key={`${item.productId}-${item.color}`}
                className="flex gap-4 pb-4 border-b border-stone-border"
              >
                <Link
                  to={`/product/${item.slug}/`}
                  onClick={() => setIsCartOpen(false)}
                  className="shrink-0"
                >
                  <img
                    src={item.image_url}
                    alt={item.name}
                    className="w-20 h-24 rounded-xl object-contain bg-ivory border border-stone-border"
                  />
                </Link>
                <div className="flex-1 min-w-0">
                  <Link
                    to={`/product/${item.slug}/`}
                    onClick={() => setIsCartOpen(false)}
                    className="font-bold text-sm text-slate-900 hover:text-plum-700 line-clamp-1"
                  >
                    {item.name}
                  </Link>
                  <p className="text-xs text-slate-500 mt-0.5">
                    {item.code} &middot; {item.pieces} &middot; {item.color}
                  </p>
                  <div className="flex items-baseline justify-between gap-2 mt-1.5">
                    <span className="text-xs text-slate-500">
                      {formatPKR(item.price)} &times; {item.quantity}
                    </span>
                    <span className="font-extrabold text-sm text-slate-900">
                      {formatPKR(item.price * item.quantity)}
                    </span>
                  </div>
                  <div className="flex items-center justify-between mt-2.5">
                    <div className="inline-flex items-center border border-stone-border rounded-full bg-ivory">
                      <button
                        type="button"
                        onClick={() => updateQuantity(item.productId, item.color, item.quantity - 1)}
                        className="p-1.5 hover:text-plum-700 cursor-pointer"
                        aria-label="Decrease quantity"
                      >
                        <Minus size={13} />
                      </button>
                      <span className="px-2.5 text-xs font-bold">{item.quantity}</span>
                      <button
                        type="button"
                        onClick={() => updateQuantity(item.productId, item.color, item.quantity + 1)}
                        className="p-1.5 hover:text-plum-700 cursor-pointer"
                        aria-label="Increase quantity"
                      >
                        <Plus size={13} />
                      </button>
                    </div>
                    <button
                      type="button"
                      onClick={() => removeFromCart(item.productId, item.color)}
                      className="inline-flex items-center gap-1 text-xs text-slate-400 hover:text-red-600 cursor-pointer"
                      aria-label="Remove item"
                    >
                      <Trash2 size={14} />
                      <span>Remove</span>
                    </button>
                  </div>
                </div>
              </div>
            ))
          )}
        </div>

        {cart.length > 0 && (
          <div className="p-6 border-t border-stone-border bg-ivory space-y-3">
            <div className="space-y-1.5 text-xs">
              <div className="flex items-center justify-between text-slate-600">
                <span>Subtotal ({cartCount} {cartCount === 1 ? 'suit' : 'suits'})</span>
                <span className="font-bold text-slate-900">{formatPKR(cartSubtotal)}</span>
              </div>
              <div className="flex items-center justify-between text-slate-600">
                <span>Nationwide COD Delivery</span>
                <span className="font-bold text-emerald-700">
                  {shippingFee === 0 ? 'FREE' : formatPKR(shippingFee)}
                </span>
              </div>
              <div className="flex items-center justify-between text-sm pt-2 border-t border-stone-border">
                <span className="font-bold text-slate-900">Estimated Total</span>
                <span className="text-lg font-extrabold text-plum-950">
                  {formatPKR(cartSubtotal + shippingFee)}
                </span>
              </div>
            </div>
            <div className="grid grid-cols-2 gap-3 pt-1">
              <Link
                to="/cart/"
                onClick={() => setIsCartOpen(false)}
                className="py-3 rounded-full border border-stone-border bg-white text-center text-xs font-bold uppercase tracking-wider text-slate-800 hover:border-plum-600"
              >
                View Cart
              </Link>
              <Link
                to="/checkout/"
                onClick={() => setIsCartOpen(false)}
                className="py-3 rounded-full bg-gold-500 hover:bg-gold-600 text-white text-center text-xs font-bold uppercase tracking-wider"
              >
                Proceed to Checkout &rarr;
              </Link>
            </div>
          </div>
        )}
      </aside>
    </div>
  );
}
