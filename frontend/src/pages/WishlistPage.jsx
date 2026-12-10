import { Link } from 'react-router-dom';
import { Heart, ShoppingBag, Trash2 } from 'lucide-react';
import { Navbar } from '../components/Navbar';
import { Footer } from '../components/Footer';
import { BotanicalCorner, SectionHeading } from '../components/BrandOrnament';
import { useStore } from '../hooks/useStore';
import { formatPKR } from '../data/catalog';

export function WishlistPage() {
  const { wishlistProducts, toggleWishlist, addToCart } = useStore();

  return (
    <div className="flex flex-col min-h-screen bg-white">
      <Navbar />
      <main className="flex-1">
        <section className="relative overflow-hidden bg-ivory border-b border-stone-border py-10">
          <BotanicalCorner position="top-left" />
          <BotanicalCorner position="top-right" />
          <div className="relative max-w-7xl mx-auto px-4 sm:px-6 text-center">
            <SectionHeading
              title="My Wishlist"
              subtitle="Save your favorite unstitched Dhanak, Khaddar, Linen & Karandi suits"
            />
          </div>
        </section>

        <section className="py-12">
          <div className="max-w-7xl mx-auto px-4 sm:px-6">
            {wishlistProducts.length === 0 ? (
              <div className="bg-ivory border border-dashed border-stone-border rounded-2xl p-14 text-center">
                <Heart size={44} className="mx-auto text-slate-300 mb-3" />
                <h2 className="font-display text-3xl font-bold text-navy-950 mb-2">
                  Your wishlist is currently empty
                </h2>
                <p className="text-sm text-slate-600 mb-6">
                  Tap the heart icon on any suit to save it for quick access later.
                </p>
                <Link
                  to="/shop/"
                  className="inline-block bg-navy-950 hover:bg-navy-800 text-white px-7 py-3 rounded-lg text-sm font-bold"
                >
                  Browse Collections
                </Link>
              </div>
            ) : (
              <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                {wishlistProducts.map((product) => (
                  <article
                    key={product.id}
                    className="bg-white border border-stone-border rounded-2xl overflow-hidden flex flex-col shadow-xs"
                  >
                    <div className="relative aspect-[3/4] bg-white p-2 border-b border-stone-border/60">
                      <Link to={`/product/${product.slug}/`} className="block w-full h-full">
                        <img
                          src={product.image_urls[0]}
                          alt={product.name}
                          className="w-full h-full object-contain"
                        />
                      </Link>
                      <button
                        type="button"
                        onClick={() => toggleWishlist(product)}
                        aria-label="Remove from wishlist"
                        className="absolute top-3 right-3 w-8 h-8 rounded-full bg-red-50 border border-red-200 text-red-600 flex items-center justify-center cursor-pointer"
                      >
                        <Heart size={15} className="fill-red-500 text-red-500" />
                      </button>
                    </div>
                    <div className="p-4 flex flex-col flex-1">
                      <span className="text-[11px] font-bold uppercase tracking-wider text-gold-600 mb-1">
                        {product.code} &middot; {product.category}
                      </span>
                      <Link
                        to={`/product/${product.slug}/`}
                        className="font-bold text-sm text-navy-950 hover:text-gold-600 line-clamp-2 mb-2"
                      >
                        {product.name}
                      </Link>
                      <div className="flex items-baseline gap-2 mb-4">
                        <span className="text-base font-extrabold text-navy-950">
                          {formatPKR(product.price)}
                        </span>
                        {product.regular_price && product.regular_price > product.price && (
                          <span className="text-xs text-slate-400 line-through">
                            {formatPKR(product.regular_price)}
                          </span>
                        )}
                      </div>

                      <div className="mt-auto flex items-center gap-2">
                        <button
                          type="button"
                          onClick={() => addToCart(product)}
                          className="flex-1 inline-flex items-center justify-center gap-1.5 bg-navy-950 hover:bg-navy-800 text-white text-xs font-bold py-2.5 px-3 rounded-lg cursor-pointer"
                        >
                          <ShoppingBag size={13} /> Add to Cart
                        </button>
                        <button
                          type="button"
                          onClick={() => toggleWishlist(product)}
                          aria-label="Delete item from wishlist"
                          className="p-2.5 rounded-lg border border-stone-border text-slate-400 hover:text-red-600 hover:border-red-300 cursor-pointer"
                        >
                          <Trash2 size={14} />
                        </button>
                      </div>
                    </div>
                  </article>
                ))}
              </div>
            )}
          </div>
        </section>
      </main>
      <Footer />
    </div>
  );
}
