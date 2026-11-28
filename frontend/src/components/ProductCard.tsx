import React from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { Heart, ShoppingBag } from 'lucide-react';
import { useStore } from '../context/StoreContext';
import { formatPKR } from '../data/catalog';
import type { ProductItem } from '../types/catalog';

export const ProductCard: React.FC<{ product: ProductItem }> = ({ product }) => {
  const { addToCart, wishlist, toggleWishlist } = useStore();
  const navigate = useNavigate();
  const isWishlisted = wishlist.includes(product.id);

  const discountPct =
    product.regular_price && product.regular_price > product.price
      ? Math.round(((product.regular_price - product.price) / product.regular_price) * 100)
      : 0;

  const handleBuyNow = () => {
    if (!product.in_stock) return;
    addToCart(product, { size: product.sizes[0], color: product.colors[0], quantity: 1 }, false);
    navigate('/checkout/');
  };

  return (
    <article className="group bg-white border border-stone-border rounded-2xl overflow-hidden flex flex-col transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">
      <div className="relative aspect-[4/5] bg-ivory overflow-hidden">
        <Link to={`/product/${product.slug}/`} className="block w-full h-full">
          <img
            src={product.image_urls[0]}
            alt={product.name}
            className="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
            loading="lazy"
          />
        </Link>

        {/* Badges */}
        <div className="absolute top-3 left-3 flex flex-wrap gap-1.5">
          {discountPct > 0 && (
            <span className="bg-red-600 text-white text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-1 rounded-full">
              {discountPct}% OFF
            </span>
          )}
          {!discountPct && product.is_new_arrival && (
            <span className="bg-plum-700 text-white text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-1 rounded-full">
              New
            </span>
          )}
          <span
            className={`text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-1 rounded-full ${
              product.in_stock
                ? 'bg-white/95 text-emerald-800'
                : 'bg-red-100 text-red-800'
            }`}
          >
            {product.availability}
          </span>
        </div>

        {/* Wishlist */}
        <button
          type="button"
          onClick={() => toggleWishlist(product.id)}
          aria-label={isWishlisted ? 'Remove from wishlist' : 'Save to wishlist'}
          className={`absolute top-3 right-3 w-9 h-9 rounded-full flex items-center justify-center shadow-sm transition-colors cursor-pointer ${
            isWishlisted
              ? 'bg-plum-700 text-white'
              : 'bg-white/90 text-slate-700 hover:text-plum-700'
          }`}
        >
          <Heart size={15} fill={isWishlisted ? 'currentColor' : 'none'} />
        </button>
      </div>

      <div className="p-4 flex flex-col flex-1">
        <div className="flex items-center justify-between text-xs mb-1">
          <Link
            to={`/product-category/${product.category_slug}/`}
            className="text-[11px] font-bold uppercase tracking-wider text-plum-700 hover:underline"
          >
            {product.category}
          </Link>
          {product.rating !== null && (
            <span className="text-amber-700 font-bold">
              &#9733; {product.rating.toFixed(1)}{' '}
              <span className="text-slate-400 font-normal">({product.review_count})</span>
            </span>
          )}
        </div>

        <Link to={`/product/${product.slug}/`}>
          <h3 className="font-sans text-[15px] font-bold text-slate-900 leading-snug line-clamp-1 hover:text-plum-700 transition-colors">
            {product.name}
          </h3>
        </Link>

        <p className="text-xs text-slate-500 mt-0.5 mb-3">{product.fabric}</p>

        <div className="flex items-baseline gap-2 mb-4">
          <span className="text-base font-extrabold text-slate-900">
            {formatPKR(product.price)}
          </span>
          {product.regular_price && product.regular_price > product.price && (
            <span className="text-xs text-slate-400 line-through">
              {formatPKR(product.regular_price)}
            </span>
          )}
        </div>

        <div className="mt-auto grid grid-cols-2 gap-2">
          {product.in_stock ? (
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
            <button
              type="button"
              disabled
              className="col-span-2 bg-slate-200 text-slate-500 text-xs font-bold py-2.5 rounded-full cursor-not-allowed"
            >
              Out of Stock
            </button>
          )}
        </div>
      </div>
    </article>
  );
};
