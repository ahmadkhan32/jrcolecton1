import { Link } from 'react-router-dom';
import { MessageCircle, ShoppingBag } from 'lucide-react';
import { useStore } from '../hooks/useStore';
import { formatPKR } from '../data/catalog';

export function ProductCard({ product }) {
  const { addToCart, openQuickBuy } = useStore();
  const images = Array.isArray(product.image_urls) && product.image_urls.length > 0
    ? product.image_urls
    : ['/images/products/ap-1512-dhanak-ivory-blue.jpg'];
  const defaultColor = (Array.isArray(product.colors) && product.colors[0]) || 'As Shown';

  const handleBuyNow = () => {
    if (!product.in_stock || product.price === null) return;
    openQuickBuy(product, { color: defaultColor, quantity: 1 });
  };

  return (
    <article className="group bg-white border border-stone-border rounded-2xl overflow-hidden flex flex-col transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">
      <div className="relative aspect-[3/4] bg-white p-1.5 border-b border-stone-border/60 overflow-hidden">
        <Link to={`/product/${product.slug}/`} className="block w-full h-full relative">
          <img
            src={images[0]}
            alt={`${product.code} - ${product.name}`}
            className="w-full h-full object-contain transition-transform duration-500 group-hover:scale-[1.03]"
            loading="lazy"
          />
          {images.length > 1 && (
            <img
              src={images[1]}
              alt=""
              className="hidden sm:block absolute inset-0 w-full h-full object-contain bg-white opacity-0 transition-opacity duration-300 group-hover:opacity-100"
              loading="lazy"
            />
          )}
        </Link>

        <div className="absolute top-3 left-3 flex flex-wrap gap-1.5">
          <span className="bg-plum-950/90 text-white text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full">
            {product.pieces}
          </span>
          {images.length > 1 && (
            <span className="bg-white/95 text-slate-800 border border-stone-border text-[10px] font-bold px-2 py-1 rounded-full">
              {images.length} Photos
            </span>
          )}
        </div>
      </div>

      <div className="p-4 flex flex-col flex-1">
        <div className="flex items-center justify-between gap-2 text-[11px] mb-1">
          <Link
            to={`/product-category/${product.category_slug}/`}
            className="font-bold uppercase tracking-wider text-plum-700 hover:underline"
          >
            {product.category}
          </Link>
          <span className="text-slate-500 font-semibold truncate">{product.code}</span>
        </div>

        <Link to={`/product/${product.slug}/`}>
          <h3 className="font-sans text-[14.5px] font-bold text-slate-900 leading-snug line-clamp-2 hover:text-plum-700 transition-colors mb-1">
            {product.name}
          </h3>
        </Link>

        <p className="text-xs text-slate-500 mb-3 line-clamp-1">{product.fabric}</p>

        <div className="flex items-baseline gap-2 mb-4">
          <span className="text-base font-extrabold text-slate-900">
            {formatPKR(product.price)}
          </span>
          {product.regular_price && product.price && product.regular_price > product.price && (
            <span className="text-xs text-slate-400 line-through">
              {formatPKR(product.regular_price)}
            </span>
          )}
        </div>

        <div className="mt-auto grid grid-cols-2 gap-2">
          {product.in_stock && product.price !== null ? (
            <>
              <button
                type="button"
                onClick={() => addToCart(product)}
                className="inline-flex items-center justify-center gap-1.5 bg-plum-950 hover:bg-plum-700 text-white text-xs font-bold py-2.5 px-3 rounded-full transition-colors cursor-pointer"
              >
                <ShoppingBag size={13} />
                Add to Cart
              </button>
              <button
                type="button"
                onClick={handleBuyNow}
                className="inline-flex items-center justify-center border border-stone-border hover:border-plum-600 text-slate-800 hover:text-plum-700 text-xs font-bold py-2.5 px-3 rounded-full transition-colors cursor-pointer"
              >
                Buy Now
              </button>
            </>
          ) : (
            <a
              href={`https://wa.me/923001234567?text=${encodeURIComponent(
                `Hello JT Collections, please share price & details for Unstitched Suit ${product.code} (${product.name}).`
              )}`}
              target="_blank"
              rel="noreferrer"
              className="col-span-2 inline-flex items-center justify-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold py-2.5 px-3 rounded-full transition-colors"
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
