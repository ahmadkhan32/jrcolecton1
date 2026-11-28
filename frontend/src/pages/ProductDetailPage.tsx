import React, { useEffect, useState } from 'react';
import { Link, useNavigate, useParams } from 'react-router-dom';
import {
  Check,
  Heart,
  Minus,
  Plus,
  Ruler,
  ShieldCheck,
  ShoppingBag,
  Truck,
  X,
} from 'lucide-react';
import { Navbar } from '../components/Navbar';
import { Footer } from '../components/Footer';
import { ProductCard } from '../components/ProductCard';
import { useStore } from '../context/StoreContext';
import { formatPKR } from '../data/catalog';

const SIZE_CHART = [
  { size: 'XS', chest: '34"', waist: '28"', length: '38"' },
  { size: 'S', chest: '36"', waist: '30"', length: '39"' },
  { size: 'M', chest: '38"', waist: '32"', length: '40"' },
  { size: 'L', chest: '41"', waist: '35"', length: '41"' },
  { size: 'XL', chest: '44"', waist: '38"', length: '42"' },
  { size: 'Unstitched', chest: '3m Shirt', waist: '2.5m Trouser', length: '2.5m Shawl' },
];

export const ProductDetailPage: React.FC = () => {
  const { slug } = useParams<{ slug: string }>();
  const { products, addToCart, wishlist, toggleWishlist } = useStore();
  const navigate = useNavigate();

  const product = products.find((p) => p.slug === slug) || products[0];
  const related = products
    .filter((p) => p.category_slug === product.category_slug && p.id !== product.id)
    .slice(0, 4);

  const [activeImageIdx, setActiveImageIdx] = useState(0);
  const [selectedSize, setSelectedSize] = useState(product.sizes[0] || 'M');
  const [selectedColor, setSelectedColor] = useState(product.colors[0] || 'Signature');
  const [quantity, setQuantity] = useState(1);
  const [activeTab, setActiveTab] = useState<'description' | 'care' | 'shipping'>('description');
  const [showSizeGuide, setShowSizeGuide] = useState(false);

  useEffect(() => {
    setActiveImageIdx(0);
    setSelectedSize(product.sizes[0] || 'M');
    setSelectedColor(product.colors[0] || 'Signature');
    setQuantity(1);
    window.scrollTo(0, 0);
  }, [product]);

  const isWishlisted = wishlist.includes(product.id);
  const discountPct =
    product.regular_price && product.regular_price > product.price
      ? Math.round(((product.regular_price - product.price) / product.regular_price) * 100)
      : 0;

  const handleBuyNow = () => {
    if (!product.in_stock) return;
    addToCart(product, { size: selectedSize, color: selectedColor, quantity }, false);
    navigate('/checkout/');
  };

  return (
    <div className="flex flex-col min-h-screen bg-white">
      <Navbar />

      <main className="flex-1 py-10 sm:py-14">
        <div className="max-w-7xl mx-auto px-4 sm:px-6">
          {/* Breadcrumb */}
          <nav className="text-xs text-slate-500 flex flex-wrap items-center gap-2 mb-8">
            <Link to="/" className="hover:text-plum-700">Home</Link>
            <span>/</span>
            <Link to="/shop/" className="hover:text-plum-700">Shop</Link>
            <span>/</span>
            <Link to={`/product-category/${product.category_slug}/`} className="hover:text-plum-700">
              {product.category}
            </Link>
            <span>/</span>
            <span className="text-slate-900 font-semibold">{product.name}</span>
          </nav>

          {/* Product Grid */}
          <div className="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14">
            {/* Gallery */}
            <div className="lg:col-span-6">
              <div className="aspect-[4/5] rounded-2xl overflow-hidden border border-stone-border bg-ivory">
                <img
                  src={product.image_urls[activeImageIdx] || product.image_urls[0]}
                  alt={product.name}
                  className="w-full h-full object-cover"
                />
              </div>
              {product.image_urls.length > 1 && (
                <div className="flex gap-3 mt-3">
                  {product.image_urls.map((img, idx) => (
                    <button
                      key={img + idx}
                      type="button"
                      onClick={() => setActiveImageIdx(idx)}
                      className={`w-20 h-24 rounded-xl overflow-hidden border-2 cursor-pointer transition-all ${
                        activeImageIdx === idx
                          ? 'border-plum-700 ring-2 ring-plum-100'
                          : 'border-stone-border opacity-75 hover:opacity-100'
                      }`}
                    >
                      <img src={img} alt="" className="w-full h-full object-cover" />
                    </button>
                  ))}
                </div>
              )}
            </div>

            {/* Info */}
            <div className="lg:col-span-6">
              <div className="flex flex-wrap items-center justify-between gap-2 mb-3">
                <div className="flex items-center gap-2.5">
                  <Link
                    to={`/product-category/${product.category_slug}/`}
                    className="text-xs font-extrabold uppercase tracking-[0.2em] text-plum-700"
                  >
                    {product.category} Collection
                  </Link>
                  <span
                    className={`text-[11px] font-bold px-3 py-1 rounded-full ${
                      product.in_stock
                        ? 'bg-emerald-50 text-emerald-800 border border-emerald-200'
                        : 'bg-red-50 text-red-700 border border-red-200'
                    }`}
                  >
                    {product.availability}
                  </span>
                </div>
                <button
                  type="button"
                  onClick={() => toggleWishlist(product.id)}
                  className="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-plum-700 cursor-pointer"
                >
                  <Heart size={15} fill={isWishlisted ? 'currentColor' : 'none'} />
                  {isWishlisted ? 'Saved' : 'Save'}
                </button>
              </div>

              <h1 className="font-display text-3xl sm:text-5xl font-bold text-slate-900 leading-tight mb-3">
                {product.name}
              </h1>

              <div className="flex flex-wrap items-center gap-4 text-xs text-slate-500 mb-5">
                {product.rating !== null && (
                  <span className="text-amber-700 font-bold">
                    &#9733; {product.rating.toFixed(1)} ({product.review_count} Reviews)
                  </span>
                )}
                <span>SKU: <strong className="text-slate-700">{product.sku}</strong></span>
                <span>Brand: <strong className="text-slate-700">{product.brand}</strong></span>
              </div>

              <div className="flex items-baseline gap-3 mb-5">
                <span className="text-3xl font-extrabold text-slate-900">
                  {formatPKR(product.price)}
                </span>
                {product.regular_price && product.regular_price > product.price && (
                  <>
                    <span className="text-lg text-slate-400 line-through">
                      {formatPKR(product.regular_price)}
                    </span>
                    <span className="bg-red-600 text-white text-[11px] font-bold px-2.5 py-1 rounded-full">
                      Save {discountPct}%
                    </span>
                  </>
                )}
              </div>

              <p className="text-slate-600 leading-relaxed mb-6">{product.description}</p>

              {/* Quick Specs */}
              <div className="grid grid-cols-2 gap-3 bg-ivory border border-stone-border rounded-2xl p-4 mb-6 text-sm">
                <div>
                  <span className="text-[11px] uppercase tracking-wider text-slate-500 block">
                    Fabric
                  </span>
                  <strong className="text-slate-900">{product.fabric}</strong>
                </div>
                <div>
                  <span className="text-[11px] uppercase tracking-wider text-slate-500 block">
                    Category
                  </span>
                  <strong className="text-slate-900">{product.category}</strong>
                </div>
                <div>
                  <span className="text-[11px] uppercase tracking-wider text-slate-500 block">
                    Availability
                  </span>
                  <strong className="text-slate-900">{product.availability}</strong>
                </div>
                <div>
                  <span className="text-[11px] uppercase tracking-wider text-slate-500 block">
                    Currency
                  </span>
                  <strong className="text-slate-900">{product.currency}</strong>
                </div>
              </div>

              {/* Size Selector */}
              <div className="mb-5">
                <div className="flex items-center justify-between mb-2">
                  <span className="text-xs font-extrabold uppercase tracking-wider text-slate-800">
                    Select Size: <span className="text-plum-700">{selectedSize}</span>
                  </span>
                  <button
                    type="button"
                    onClick={() => setShowSizeGuide(true)}
                    className="inline-flex items-center gap-1 text-xs font-bold text-plum-700 hover:underline cursor-pointer"
                  >
                    <Ruler size={13} /> Size Guide
                  </button>
                </div>
                <div className="flex flex-wrap gap-2">
                  {product.sizes.map((size) => (
                    <button
                      key={size}
                      type="button"
                      onClick={() => setSelectedSize(size)}
                      className={`px-4 py-2 rounded-xl text-xs font-bold border transition-all cursor-pointer ${
                        selectedSize === size
                          ? 'bg-plum-950 text-white border-plum-950 shadow-sm'
                          : 'bg-white text-slate-700 border-stone-border hover:border-plum-600'
                      }`}
                    >
                      {size}
                    </button>
                  ))}
                </div>
              </div>

              {/* Color Selector */}
              {product.colors.length > 0 && (
                <div className="mb-6">
                  <span className="text-xs font-extrabold uppercase tracking-wider text-slate-800 block mb-2">
                    Color Variant: <span className="text-plum-700">{selectedColor}</span>
                  </span>
                  <div className="flex flex-wrap gap-2">
                    {product.colors.map((color) => (
                      <button
                        key={color}
                        type="button"
                        onClick={() => setSelectedColor(color)}
                        className={`inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold border transition-all cursor-pointer ${
                          selectedColor === color
                            ? 'bg-plum-50 text-plum-900 border-plum-700'
                            : 'bg-white text-slate-700 border-stone-border hover:border-plum-600'
                        }`}
                      >
                        {selectedColor === color && <Check size={13} />}
                        {color}
                      </button>
                    ))}
                  </div>
                </div>
              )}

              {/* Quantity + Add to Cart + Buy Now */}
              <div className="flex flex-col sm:flex-row gap-3 mb-6">
                <div className="inline-flex items-center justify-between border border-stone-border rounded-full px-3 py-2 bg-ivory sm:w-36">
                  <button
                    type="button"
                    onClick={() => setQuantity((q) => Math.max(1, q - 1))}
                    className="p-1.5 text-slate-700 hover:text-plum-700 cursor-pointer"
                    aria-label="Decrease quantity"
                  >
                    <Minus size={15} />
                  </button>
                  <span className="font-bold text-sm">{quantity}</span>
                  <button
                    type="button"
                    onClick={() => setQuantity((q) => q + 1)}
                    className="p-1.5 text-slate-700 hover:text-plum-700 cursor-pointer"
                    aria-label="Increase quantity"
                  >
                    <Plus size={15} />
                  </button>
                </div>

                {product.in_stock ? (
                  <>
                    <button
                      type="button"
                      onClick={() =>
                        addToCart(product, {
                          size: selectedSize,
                          color: selectedColor,
                          quantity,
                        })
                      }
                      className="flex-1 inline-flex items-center justify-center gap-2 bg-plum-950 hover:bg-plum-700 text-white py-3.5 px-6 rounded-full text-sm font-bold transition-colors cursor-pointer"
                    >
                      <ShoppingBag size={16} />
                      Add to Cart
                    </button>
                    <button
                      type="button"
                      onClick={handleBuyNow}
                      className="flex-1 inline-flex items-center justify-center gap-2 bg-gold-500 hover:bg-gold-600 text-white py-3.5 px-6 rounded-full text-sm font-bold transition-colors cursor-pointer"
                    >
                      Buy Now &rarr;
                    </button>
                  </>
                ) : (
                  <button
                    type="button"
                    disabled
                    className="flex-1 bg-slate-200 text-slate-500 py-3.5 px-6 rounded-full text-sm font-bold cursor-not-allowed"
                  >
                    Currently Out of Stock
                  </button>
                )}
              </div>

              {/* Delivery reassurance */}
              <div className="grid grid-cols-2 gap-3 text-xs text-slate-600">
                <div className="flex items-center gap-2.5 p-3 rounded-xl bg-ivory border border-stone-border">
                  <Truck size={17} className="text-plum-700 shrink-0" />
                  <span>Dispatched within 24–48 hours nationwide</span>
                </div>
                <div className="flex items-center gap-2.5 p-3 rounded-xl bg-ivory border border-stone-border">
                  <ShieldCheck size={17} className="text-plum-700 shrink-0" />
                  <span>14-day hassle-free exchange guarantee</span>
                </div>
              </div>
            </div>
          </div>

          {/* Detail Tabs */}
          <div className="mt-14 border-t border-stone-border pt-10">
            <div className="flex flex-wrap gap-2 mb-6">
              {[
                { id: 'description', label: 'Details & Includes' },
                { id: 'care', label: 'Fabric & Care' },
                { id: 'shipping', label: 'Shipping & Returns' },
              ].map((t) => (
                <button
                  key={t.id}
                  type="button"
                  onClick={() => setActiveTab(t.id as 'description' | 'care' | 'shipping')}
                  className={`px-5 py-2.5 rounded-full text-xs font-bold cursor-pointer ${
                    activeTab === t.id
                      ? 'bg-plum-950 text-white'
                      : 'bg-ivory text-slate-700 hover:bg-plum-50'
                  }`}
                >
                  {t.label}
                </button>
              ))}
            </div>

            <div className="bg-ivory border border-stone-border rounded-2xl p-6 sm:p-8 text-sm text-slate-700 leading-relaxed">
              {activeTab === 'description' && (
                <div>
                  <p className="mb-3">{product.description}</p>
                  {product.includes && (
                    <ul className="list-disc pl-5 space-y-1">
                      {product.includes.map((inc) => (
                        <li key={inc}>{inc}</li>
                      ))}
                    </ul>
                  )}
                </div>
              )}
              {activeTab === 'care' && (
                <p>
                  <strong>Fabric:</strong> {product.fabric}.{' '}
                  {product.care_instructions ||
                    'Dry clean or gentle cold wash inside-out recommended.'}
                </p>
              )}
              {activeTab === 'shipping' && (
                <p>
                  Complimentary nationwide delivery on orders above PKR 5,000 (PKR 250 standard
                  courier below threshold). Cash on Delivery is available across Pakistan with a
                  14-day easy exchange policy.
                </p>
              )}
            </div>
          </div>

          {/* Related Products */}
          {related.length > 0 && (
            <section className="mt-16">
              <h2 className="font-display text-3xl font-bold text-slate-900 mb-7">
                More from {product.category}
              </h2>
              <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                {related.map((p) => (
                  <ProductCard key={p.id} product={p} />
                ))}
              </div>
            </section>
          )}
        </div>
      </main>

      {/* Size Guide Modal */}
      {showSizeGuide && (
        <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60">
          <div className="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl">
            <div className="flex items-center justify-between mb-4">
              <h3 className="font-display text-2xl font-bold">JT Collections Size Guide</h3>
              <button
                type="button"
                onClick={() => setShowSizeGuide(false)}
                className="p-1.5 rounded-lg hover:bg-ivory cursor-pointer"
              >
                <X size={20} />
              </button>
            </div>
            <table className="w-full text-sm border-collapse">
              <thead>
                <tr className="bg-plum-950 text-white text-left">
                  <th className="p-3 rounded-tl-xl">Size</th>
                  <th className="p-3">Chest</th>
                  <th className="p-3">Waist</th>
                  <th className="p-3 rounded-tr-xl">Shirt / Notes</th>
                </tr>
              </thead>
              <tbody>
                {SIZE_CHART.map((row) => (
                  <tr key={row.size} className="border-b border-stone-border">
                    <td className="p-3 font-bold">{row.size}</td>
                    <td className="p-3">{row.chest}</td>
                    <td className="p-3">{row.waist}</td>
                    <td className="p-3">{row.length}</td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        </div>
      )}

      <Footer />
    </div>
  );
};
