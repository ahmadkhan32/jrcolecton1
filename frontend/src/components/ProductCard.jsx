import { Link } from 'react-router-dom';
import { Heart, MessageCircle, ShoppingBag } from 'lucide-react';
import { useStore } from '../hooks/useStore';
import { formatPKR } from '../data/catalog';
import { STORE_CONTACT } from '../data/editorial';
import { ImageFrame } from './ImageFrame';

export function ProductCard({ product }) {
  const { addToCart, openQuickBuy, toggleWishlist, isInWishlist } = useStore();
  const images =
    Array.isArray(product.image_urls) && product.image_urls.length > 0
      ? product.image_urls
      : ['/images/products/ap-1512-dhanak-ivory-blue.jpg'];
  const defaultColor = (Array.isArray(product.colors) && product.colors[0]) || 'As Shown';
  const wishlisted = isInWishlist(product.slug);

  const handleBuyNow = () => {
    if (!product.in_stock || product.price === null) return;
    openQuickBuy(product, { color: defaultColor, quantity: 1 });
  };

  return (
    <article className="group bg-white border border-stone-border rounded-2xl overflow-hidden flex flex-col h-full transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:border-gold-400">
      <ImageFrame
        src={images[0]}
        hoverSrc={images.length > 1 ? images[1] : undefined}
        alt={`${product.code} - ${product.name}`}
        to={`/product/${product.slug}/`}
        mode="product"
        className="border-b border-stone-border/60"
        imgClassName="transition-transform duration-500 group-hover:scale-[1.03]"
      >
        <div className="absolute top-2 left-2 right-11 sm:top-2.5 sm:left-2.5 sm:right-12 flex flex-wrap gap-1 pointer-events-none">
          <span className="bg-navy-950/90 text-white text-[9px] sm:text-[10px] font-bold uppercase tracking-wider px-2 sm:px-2.5 py-0.5 sm:py-1 rounded-full max-w-full truncate">
            {product.pieces}
          </span>
          {images.length > 1 && (
            <span className="hidden min-[440px]:inline-flex bg-white/95 text-navy-950 border border-stone-border text-[9px] sm:text-[10px] font-bold px-2 py-0.5 sm:py-1 rounded-full">
              {images.length} Photos
            </span>
          )}
        </div>

        <button
          type="button"
          onClick={() => toggleWishlist(product)}
          aria-label={wishlisted ? 'Remove from wishlist' : 'Save to wishlist'}
          className={`absolute top-2.5 right-2.5 w-8 h-8 rounded-full border shadow-xs flex items-center justify-center transition-colors cursor-pointer ${
            wishlisted
              ? 'bg-red-50 border-red-200 text-red-600'
              : 'bg-white/95 border-stone-border text-slate-600 hover:text-red-500'
          }`}
        >
          <Heart size={15} className={wishlisted ? 'fill-red-500 text-red-500' : ''} />
        </button>
      </ImageFrame>

      <div className="p-2.5 sm:p-4 flex flex-col flex-1">
        <div className="flex items-center justify-between gap-1.5 sm:gap-2 text-[10px] sm:text-[11px] mb-1">
          <Link
            to={`/product-category/${product.category_slug}/`}
            className="font-bold uppercase tracking-wider text-gold-600 hover:underline truncate"
          >
            {product.category}
          </Link>
          <span className="text-slate-500 font-semibold truncate shrink-0">{product.code}</span>
        </div>

        <Link to={`/product/${product.slug}/`}>
          <h3 className="font-sans text-[13px] sm:text-[14.5px] font-bold text-navy-950 leading-snug line-clamp-2 hover:text-gold-600 transition-colors mb-1">
            {product.name}
          </h3>
        </Link>

        <p className="text-[11px] sm:text-xs text-slate-500 mb-2 sm:mb-3 line-clamp-1">
          {product.fabric}
        </p>

        <div className="flex flex-wrap items-baseline gap-1.5 sm:gap-2 mb-3 sm:mb-4">
          <span className="text-sm sm:text-base font-extrabold text-navy-950">
            {formatPKR(product.price)}
          </span>
          {product.regular_price && product.price && product.regular_price > product.price && (
            <span className="text-[11px] sm:text-xs text-slate-400 line-through">
              {formatPKR(product.regular_price)}
            </span>
          )}
        </div>

        <div className="mt-auto grid grid-cols-1 min-[400px]:grid-cols-2 gap-1.5 sm:gap-2">
          {product.in_stock && product.price !== null ? (
            <>
              <button
                type="button"
                onClick={() => addToCart(product)}
                className="inline-flex items-center justify-center gap-1 sm:gap-1.5 bg-gold-500 hover:bg-gold-600 text-white text-[11px] sm:text-xs font-bold py-2 sm:py-2.5 px-2 sm:px-3 rounded-lg transition-colors cursor-pointer whitespace-nowrap min-w-0"
              >
                <ShoppingBag size={13} className="shrink-0" />
                Add to Cart
              </button>
              <button
                type="button"
                onClick={handleBuyNow}
                className="inline-flex items-center justify-center border border-navy-950/25 hover:border-navy-950 hover:bg-navy-950 hover:text-white text-navy-950 text-[11px] sm:text-xs font-bold py-2 sm:py-2.5 px-2 sm:px-3 rounded-lg transition-colors cursor-pointer whitespace-nowrap min-w-0"
              >
                Buy Now
              </button>
            </>
          ) : (
            <a
              href={`${STORE_CONTACT.whatsappUrl}?text=${encodeURIComponent(
                `Hello JT Collections, please share price & details for Unstitched Suit ${product.code} (${product.name}).`
              )}`}
              target="_blank"
              rel="noreferrer"
              className="col-span-2 inline-flex items-center justify-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold py-2.5 px-3 rounded-lg transition-colors"
            >
              <MessageCircle size={13} />
              WhatsApp for Price
            </a>
          )}
        </div>
      </div>
    </article>
  );
}
