import { useEffect, useMemo, useState } from 'react';
import { Link, useParams } from 'react-router-dom';
import {
  Check,
  ChevronLeft,
  ChevronRight,
  Film,
  Maximize2,
  MessageCircle,
  Minus,
  Pencil,
  PlayCircle,
  Plus,
  ShieldCheck,
  ShoppingBag,
  Sparkles,
  Star,
  Trash2,
  Truck,
  X,
} from 'lucide-react';
import { Navbar } from '../components/Navbar';
import { Footer } from '../components/Footer';
import { ProductCard } from '../components/ProductCard';
import { useStore } from '../hooks/useStore';
import { formatPKR, getProductVideoUrl } from '../data/catalog';

export function ProductDetailPage() {
  const { slug } = useParams();
  const {
    products,
    cart,
    setIsCartOpen,
    addToCart,
    openQuickBuy,
    getProductReviews,
    addProductReview,
    updateProductReview,
    deleteProductReview,
  } = useStore();

  const product = products.find((p) => p.slug === slug) || products[0];
  const related = products
    .filter((p) => p.category_slug === product.category_slug && p.id !== product.id)
    .slice(0, 4);

  const videoUrl = getProductVideoUrl(product);
  const reviews = useMemo(() => getProductReviews(product), [product, getProductReviews]);
  const avgRating = useMemo(() => {
    if (!reviews.length) return 5.0;
    const total = reviews.reduce((sum, r) => sum + (Number(r.rating) || 5), 0);
    return Number((total / reviews.length).toFixed(1));
  }, [reviews]);

  const inBagForProduct = useMemo(
    () => cart.filter((c) => c.slug === product.slug || c.productId === product.id),
    [cart, product.id, product.slug]
  );
  const inBagQty = useMemo(
    () => inBagForProduct.reduce((s, item) => s + item.quantity, 0),
    [inBagForProduct]
  );

  const safeImages = Array.isArray(product.image_urls) && product.image_urls.length > 0
    ? product.image_urls
    : ['/images/products/ap-1512-dhanak-ivory-blue.jpg'];
  const safeColors = Array.isArray(product.colors) && product.colors.length > 0
    ? product.colors
    : ['As Shown'];

  const [mediaMode, setMediaMode] = useState('image'); // 'image' | 'video'
  const [activeImageIdx, setActiveImageIdx] = useState(0);
  const [selectedColor, setSelectedColor] = useState(safeColors[0]);
  const [quantity, setQuantity] = useState(1);
  const [zoomOpen, setZoomOpen] = useState(false);

  const [revAuthor, setRevAuthor] = useState('');
  const [revCity, setRevCity] = useState('');
  const [revRating, setRevRating] = useState(5);
  const [revComment, setRevComment] = useState('');
  const [editingReviewId, setEditingReviewId] = useState(null);
  const [editComment, setEditComment] = useState('');
  const [editRating, setEditRating] = useState(5);

  useEffect(() => {
    setMediaMode('image');
    setActiveImageIdx(0);
    setSelectedColor((Array.isArray(product.colors) && product.colors[0]) || 'As Shown');
    setQuantity(1);
    setEditingReviewId(null);
    window.scrollTo(0, 0);
  }, [product.slug]);

  const handleBuyNow = () => {
    if (!product.in_stock || product.price === null) return;
    openQuickBuy(product, { color: selectedColor, quantity });
  };

  const handleReviewSubmit = async (e) => {
    e.preventDefault();
    if (!revComment.trim()) return;
    await addProductReview(product.slug, {
      author: revAuthor,
      city: revCity,
      rating: revRating,
      comment: revComment,
    });
    setRevAuthor('');
    setRevCity('');
    setRevRating(5);
    setRevComment('');
  };

  return (
    <div className="flex flex-col min-h-screen bg-white">
      <Navbar />

      <main className="flex-1 py-8 sm:py-12">
        <div className="max-w-7xl mx-auto px-4 sm:px-6">
          <nav className="text-xs text-slate-500 flex flex-wrap items-center gap-2 mb-8">
            <Link to="/" className="hover:text-plum-700">Home</Link>
            <span>/</span>
            <Link to="/shop/" className="hover:text-plum-700">Shop</Link>
            <span>/</span>
            <Link to={`/product-category/${product.category_slug}/`} className="hover:text-plum-700">
              {product.category}
            </Link>
            <span>/</span>
            <span className="text-slate-900 font-semibold">{product.code}</span>
          </nav>

          <div className="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12">
            {/* Gallery (Pictures + Showcase Video) */}
            <div className="lg:col-span-6">
              <div className="relative aspect-[3/4] rounded-2xl overflow-hidden border border-stone-border bg-white p-2">
                {mediaMode === 'video' ? (
                  <video
                    key={videoUrl}
                    src={videoUrl}
                    poster={safeImages[activeImageIdx] || safeImages[0]}
                    controls
                    autoPlay
                    playsInline
                    preload="auto"
                    className="w-full h-full object-contain bg-slate-950 rounded-xl"
                  />
                ) : (
                  <>
                    <img
                      src={safeImages[activeImageIdx] || safeImages[0]}
                      alt={`${product.code} — ${product.name}`}
                      onClick={() => setZoomOpen(true)}
                      className="w-full h-full object-contain cursor-zoom-in"
                    />
                    {safeImages.length > 1 && (
                      <>
                        <button
                          type="button"
                          onClick={(e) => {
                            e.stopPropagation();
                            setActiveImageIdx((i) => (i - 1 + safeImages.length) % safeImages.length);
                          }}
                          aria-label="Previous product image"
                          className="absolute left-3 top-1/2 -translate-y-1/2 bg-white/95 hover:bg-plum-950 hover:text-white border border-stone-border rounded-full p-2 shadow-md transition-colors cursor-pointer"
                        >
                          <ChevronLeft size={18} />
                        </button>
                        <button
                          type="button"
                          onClick={(e) => {
                            e.stopPropagation();
                            setActiveImageIdx((i) => (i + 1) % safeImages.length);
                          }}
                          aria-label="Next product image"
                          className="absolute right-3 top-1/2 -translate-y-1/2 bg-white/95 hover:bg-plum-950 hover:text-white border border-stone-border rounded-full p-2 shadow-md transition-colors cursor-pointer"
                        >
                          <ChevronRight size={18} />
                        </button>
                      </>
                    )}
                    <button
                      type="button"
                      onClick={() => setZoomOpen(true)}
                      aria-label="Zoom product image"
                      className="absolute bottom-4 right-4 bg-white/95 hover:bg-plum-950 hover:text-white border border-stone-border rounded-full p-2.5 shadow-md transition-colors cursor-pointer"
                    >
                      <Maximize2 size={16} />
                    </button>
                  </>
                )}

                <div className="absolute top-4 left-4 flex items-center gap-1.5 bg-white/95 backdrop-blur-sm border border-stone-border rounded-full p-1 shadow-sm">
                  <button
                    type="button"
                    onClick={() => setMediaMode('image')}
                    className={`px-3 py-1 rounded-full text-[11px] font-bold transition-colors cursor-pointer ${
                      mediaMode === 'image'
                        ? 'bg-plum-950 text-white'
                        : 'text-slate-700 hover:text-plum-700'
                    }`}
                  >
                    Photos ({safeImages.length})
                  </button>
                  <button
                    type="button"
                    onClick={() => setMediaMode('video')}
                    className={`inline-flex items-center gap-1 px-3 py-1 rounded-full text-[11px] font-bold transition-colors cursor-pointer ${
                      mediaMode === 'video'
                        ? 'bg-plum-950 text-white'
                        : 'text-slate-700 hover:text-plum-700'
                    }`}
                  >
                    <PlayCircle size={13} /> Video
                  </button>
                </div>
              </div>

              <div className="flex flex-wrap gap-3 mt-3">
                {safeImages.map((img, idx) => (
                  <button
                    key={img + idx}
                    type="button"
                    onClick={() => {
                      setMediaMode('image');
                      setActiveImageIdx(idx);
                    }}
                    className={`w-20 h-24 rounded-xl overflow-hidden border-2 bg-white p-1 cursor-pointer transition-all ${
                      mediaMode === 'image' && activeImageIdx === idx
                        ? 'border-plum-700 ring-2 ring-plum-100'
                        : 'border-stone-border opacity-75 hover:opacity-100'
                    }`}
                  >
                    <img src={img} alt="" className="w-full h-full object-contain" />
                  </button>
                ))}

                <button
                  type="button"
                  onClick={() => setMediaMode('video')}
                  className={`w-24 h-24 rounded-xl overflow-hidden border-2 bg-plum-950 text-white p-2 flex flex-col items-center justify-center gap-1.5 cursor-pointer transition-all ${
                    mediaMode === 'video'
                      ? 'border-gold-500 ring-2 ring-gold-300'
                      : 'border-stone-border opacity-90 hover:opacity-100'
                  }`}
                >
                  <Film size={20} className="text-gold-400" />
                  <span className="text-[10px] font-bold uppercase tracking-wider text-center leading-tight">
                    Collection Video
                  </span>
                </button>
              </div>
            </div>

            {/* Product Details & Specifications */}
            <div className="lg:col-span-6">
              <div className="flex flex-wrap items-center gap-2 mb-3">
                <span className="bg-plum-950 text-white text-[11px] font-bold uppercase tracking-wider px-3 py-1 rounded-full">
                  {product.pieces}
                </span>
                <span className="bg-ivory border border-stone-border text-plum-900 text-[11px] font-bold uppercase tracking-wider px-3 py-1 rounded-full">
                  {product.category}
                </span>
                <span
                  className={`text-[11px] font-bold px-3 py-1 rounded-full ${
                    product.in_stock
                      ? 'bg-emerald-50 text-emerald-800 border border-emerald-200'
                      : 'bg-amber-50 text-amber-800 border border-amber-200'
                  }`}
                >
                  {product.availability}
                </span>
              </div>

              <h1 className="font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-slate-900 leading-tight mb-2">
                {product.name}
              </h1>

              <div className="flex flex-wrap items-center gap-4 mb-5">
                <p className="text-xs font-bold text-slate-500 uppercase tracking-wider">
                  Design Code: <span className="text-slate-900">{product.code}</span> · Collection:{' '}
                  <span className="text-plum-700">{product.collection}</span>
                </p>
                <a
                  href="#reviews"
                  className="inline-flex items-center gap-1.5 text-xs font-bold text-amber-700 bg-amber-50 border border-amber-200 px-3 py-1 rounded-full hover:bg-amber-100 transition-colors"
                >
                  <Star size={12} className="fill-amber-500 text-amber-500" />
                  {avgRating} ({reviews.length} Reviews)
                </a>
              </div>

              {/* Price */}
              <div className="flex items-baseline gap-3 mb-5 pb-5 border-b border-stone-border">
                <span className="text-3xl font-extrabold text-slate-900">
                  {formatPKR(product.price)}
                </span>
                {product.regular_price && product.price && product.regular_price > product.price && (
                  <span className="text-lg text-slate-400 line-through">
                    {formatPKR(product.regular_price)}
                  </span>
                )}
              </div>

              <p className="text-slate-600 leading-relaxed mb-6">{product.description}</p>

              {/* Available Colors */}
              <div className="mb-6">
                <span className="text-xs font-extrabold uppercase tracking-wider text-slate-800 block mb-2">
                  Available Colors: <span className="text-plum-700">{selectedColor}</span>
                </span>
                <div className="flex flex-wrap gap-2">
                  {safeColors.map((color) => (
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

              {/* Quantity + Add to Cart + Buy Now */}
              <div className="flex flex-col sm:flex-row gap-3 mb-4">
                {product.in_stock && product.price !== null ? (
                  <>
                    <div className="inline-flex items-center justify-between border border-stone-border rounded-full px-3 py-2 bg-ivory sm:w-32 shrink-0">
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
                    <button
                      type="button"
                      onClick={() => addToCart(product, { color: selectedColor, quantity }, true)}
                      className="flex-[1.35] whitespace-nowrap inline-flex items-center justify-center gap-2 bg-plum-950 hover:bg-plum-700 text-white py-3.5 px-5 rounded-full text-[13px] font-bold transition-colors cursor-pointer"
                    >
                      <ShoppingBag size={15} />
                      Add to Cart &bull; {formatPKR(product.price * quantity)}
                    </button>
                    <button
                      type="button"
                      onClick={handleBuyNow}
                      className="flex-1 whitespace-nowrap inline-flex items-center justify-center gap-2 bg-gold-500 hover:bg-gold-600 text-white py-3.5 px-5 rounded-full text-[13px] font-bold transition-colors cursor-pointer"
                    >
                      Buy Now &rarr;
                    </button>
                  </>
                ) : (
                  <a
                    href={`https://wa.me/923348829157?text=${encodeURIComponent(
                      `Hello JT Collections, I would like to inquire about unstitched suit ${product.code} (${product.name}).`
                    )}`}
                    target="_blank"
                    rel="noreferrer"
                    className="flex-1 inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white py-3.5 px-6 rounded-full text-sm font-bold transition-colors"
                  >
                    <MessageCircle size={17} />
                    Order / Price Inquiry on WhatsApp
                  </a>
                )}
              </div>

              {inBagQty > 0 && product.price !== null && (
                <div className="mb-6 flex flex-wrap items-center justify-between gap-3 px-4 py-2.5 rounded-2xl bg-plum-50 border border-plum-200 text-xs">
                  <span className="font-semibold text-plum-950">
                    {inBagQty} {inBagQty === 1 ? 'suit' : 'suits'} currently in your bag (
                    {formatPKR(inBagForProduct.reduce((sum, i) => sum + i.price * i.quantity, 0))})
                  </span>
                  <div className="flex items-center gap-3">
                    <button
                      type="button"
                      onClick={() => setIsCartOpen(true)}
                      className="font-bold text-plum-700 hover:underline cursor-pointer"
                    >
                      Open Cart Drawer &rarr;
                    </button>
                    <Link to="/checkout/" className="font-bold text-gold-700 hover:underline">
                      Checkout
                    </Link>
                  </div>
                </div>
              )}

              {/* Comprehensive Unstitched Specifications Card */}
              <div className="bg-ivory border border-stone-border rounded-2xl p-5 sm:p-6 space-y-4">
                <h2 className="font-display text-2xl font-bold text-slate-900 flex items-center gap-2">
                  <Sparkles size={18} className="text-gold-600" />
                  Unstitched Suit Specifications
                </h2>

                <dl className="divide-y divide-stone-border/80 text-sm">
                  <div className="py-2.5 grid grid-cols-1 sm:grid-cols-3 gap-1">
                    <dt className="font-bold text-slate-700">Fabric &amp; Type</dt>
                    <dd className="sm:col-span-2 text-slate-800">
                      {product.fabric} — {product.pieces}
                    </dd>
                  </div>
                  <div className="py-2.5 grid grid-cols-1 sm:grid-cols-3 gap-1">
                    <dt className="font-bold text-slate-700">Shirt Details</dt>
                    <dd className="sm:col-span-2 text-slate-700">{product.shirt_details}</dd>
                  </div>
                  <div className="py-2.5 grid grid-cols-1 sm:grid-cols-3 gap-1">
                    <dt className="font-bold text-slate-700">Trouser Details</dt>
                    <dd className="sm:col-span-2 text-slate-700">{product.trouser_details}</dd>
                  </div>
                  <div className="py-2.5 grid grid-cols-1 sm:grid-cols-3 gap-1">
                    <dt className="font-bold text-slate-700">Dupatta / Shawl</dt>
                    <dd className="sm:col-span-2 text-slate-700">{product.dupatta_details}</dd>
                  </div>
                  <div className="py-2.5 grid grid-cols-1 sm:grid-cols-3 gap-1">
                    <dt className="font-bold text-slate-700">Embroidery</dt>
                    <dd className="sm:col-span-2 text-slate-700">{product.embroidery_details}</dd>
                  </div>
                  <div className="py-2.5 grid grid-cols-1 sm:grid-cols-3 gap-1">
                    <dt className="font-bold text-slate-700">Printing</dt>
                    <dd className="sm:col-span-2 text-slate-700">{product.printing_details}</dd>
                  </div>
                  <div className="py-2.5 grid grid-cols-1 sm:grid-cols-3 gap-1">
                    <dt className="font-bold text-slate-700">Care Instructions</dt>
                    <dd className="sm:col-span-2 text-slate-600 text-xs leading-relaxed">
                      {product.care_instructions}
                    </dd>
                  </div>
                </dl>

                <div className="flex flex-wrap gap-2 pt-1">
                  {(product.fabric_specs || []).map((spec) => (
                    <span
                      key={spec}
                      className="text-[11px] font-bold bg-white border border-stone-border px-3 py-1 rounded-full text-slate-700"
                    >
                      {spec}
                    </span>
                  ))}
                </div>
              </div>

              <div className="grid grid-cols-2 gap-3 mt-4 text-xs text-slate-600">
                <div className="flex items-center gap-2.5 p-3 rounded-xl bg-ivory border border-stone-border">
                  <Truck size={16} className="text-plum-700 shrink-0" />
                  <span>Nationwide COD Delivery (2–4 Days)</span>
                </div>
                <div className="flex items-center gap-2.5 p-3 rounded-xl bg-ivory border border-stone-border">
                  <ShieldCheck size={16} className="text-plum-700 shrink-0" />
                  <span>14-Day Unstitched Fabric Exchange</span>
                </div>
              </div>

              <div className="mt-3 flex flex-wrap items-center justify-between gap-2 px-4 py-2.5 rounded-xl bg-emerald-50/70 border border-emerald-200 text-xs">
                <a
                  href={`https://wa.me/923348829157?text=${encodeURIComponent(
                    `Hello JT Collections, I want to ask about ${product.code} (${product.name}).`
                  )}`}
                  target="_blank"
                  rel="noreferrer"
                  className="font-bold text-emerald-800 hover:underline inline-flex items-center gap-1.5"
                >
                  <MessageCircle size={14} /> WhatsApp: +92 334 8829157
                </a>
                <a
                  href="mailto:tayyabjavaid71@gmail.com"
                  className="font-semibold text-slate-700 hover:text-plum-700 hover:underline"
                >
                  tayyabjavaid71@gmail.com
                </a>
              </div>
            </div>
          </div>

          {/* Customer Reviews & Ratings */}
          <section id="reviews" className="mt-16 pt-12 border-t border-stone-border">
            <div className="grid grid-cols-1 lg:grid-cols-12 gap-10">
              <div className="lg:col-span-5">
                <span className="text-[11px] font-extrabold uppercase tracking-[0.2em] text-plum-700 block mb-1">
                  Verified Feedback
                </span>
                <h2 className="font-display text-3xl font-bold text-slate-900 mb-4">
                  Customer Reviews ({reviews.length})
                </h2>

                <div className="bg-ivory border border-stone-border rounded-2xl p-5 mb-6 flex items-center gap-5">
                  <div className="text-center pr-5 border-r border-stone-border">
                    <div className="text-4xl font-extrabold text-plum-950">{avgRating}</div>
                    <div className="flex items-center justify-center gap-0.5 my-1 text-amber-500">
                      {[1, 2, 3, 4, 5].map((s) => (
                        <Star
                          key={s}
                          size={14}
                          className={s <= Math.round(avgRating) ? 'fill-amber-500' : 'text-slate-300'}
                        />
                      ))}
                    </div>
                    <span className="text-[11px] text-slate-500 font-semibold">Out of 5.0</span>
                  </div>
                  <div className="flex-1 text-xs text-slate-600 space-y-1">
                    <p className="font-bold text-slate-900">Unstitched Fabric &amp; Craft Quality</p>
                    <p>Rated by buyers who ordered JT Collections suits across Lahore, Karachi &amp; Islamabad.</p>
                  </div>
                </div>

                <form
                  onSubmit={handleReviewSubmit}
                  className="bg-ivory border border-stone-border rounded-2xl p-5 space-y-4"
                >
                  <h3 className="font-display text-2xl font-bold text-slate-900">Write a Review</h3>
                  <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                      <label className="text-xs font-bold text-slate-700 block mb-1">Your Name *</label>
                      <input
                        type="text"
                        required
                        value={revAuthor}
                        onChange={(e) => setRevAuthor(e.target.value)}
                        placeholder="e.g. Sana Tariq"
                        className="w-full px-3.5 py-2 rounded-xl border border-stone-border bg-white text-sm"
                      />
                    </div>
                    <div>
                      <label className="text-xs font-bold text-slate-700 block mb-1">City</label>
                      <input
                        type="text"
                        value={revCity}
                        onChange={(e) => setRevCity(e.target.value)}
                        placeholder="e.g. Lahore"
                        className="w-full px-3.5 py-2 rounded-xl border border-stone-border bg-white text-sm"
                      />
                    </div>
                  </div>

                  <div>
                    <label className="text-xs font-bold text-slate-700 block mb-1">Rating</label>
                    <div className="flex items-center gap-1.5">
                      {[1, 2, 3, 4, 5].map((star) => (
                        <button
                          key={star}
                          type="button"
                          onClick={() => setRevRating(star)}
                          aria-label={`Rate ${star} stars`}
                          className="p-1 cursor-pointer"
                        >
                          <Star
                            size={20}
                            className={
                              star <= revRating
                                ? 'fill-amber-500 text-amber-500'
                                : 'text-slate-300 hover:text-amber-400'
                            }
                          />
                        </button>
                      ))}
                      <span className="text-xs font-semibold text-slate-500 ml-2">
                        {revRating} / 5
                      </span>
                    </div>
                  </div>

                  <div>
                    <label className="text-xs font-bold text-slate-700 block mb-1">Your Review *</label>
                    <textarea
                      required
                      rows={3}
                      value={revComment}
                      onChange={(e) => setRevComment(e.target.value)}
                      placeholder={`Share fabric, embroidery & color feedback for ${product.code}...`}
                      className="w-full px-3.5 py-2 rounded-xl border border-stone-border bg-white text-sm"
                    />
                  </div>

                  <button
                    type="submit"
                    className="w-full bg-plum-950 hover:bg-plum-700 text-white py-3 px-6 rounded-full text-xs font-bold uppercase tracking-wider transition-colors cursor-pointer"
                  >
                    Submit Review
                  </button>
                </form>
              </div>

              <div className="lg:col-span-7 space-y-4">
                {reviews.map((rev) => (
                  <article
                    key={rev.id}
                    className="p-5 rounded-2xl border border-stone-border bg-white shadow-xs"
                  >
                    <div className="flex flex-wrap items-center justify-between gap-2 mb-2">
                      <div>
                        <h4 className="font-bold text-slate-900 text-sm inline-flex items-center gap-2">
                          {rev.author}
                          {rev.verified && (
                            <span className="text-[10px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200 px-2 py-0.5 rounded-full">
                              Verified Buyer
                            </span>
                          )}
                        </h4>
                        <p className="text-xs text-slate-500">
                          {rev.city ? `${rev.city} · ` : ''}
                          {rev.date}
                        </p>
                      </div>
                      <div className="flex items-center gap-2">
                        <div className="flex items-center gap-0.5 text-amber-500">
                          {[1, 2, 3, 4, 5].map((s) => (
                            <Star
                              key={s}
                              size={14}
                              className={s <= rev.rating ? 'fill-amber-500' : 'text-slate-200'}
                            />
                          ))}
                        </div>
                        {rev.isEditable && editingReviewId !== rev.id && (
                          <div className="flex items-center gap-1 ml-2">
                            <button
                              type="button"
                              onClick={() => {
                                setEditingReviewId(rev.id);
                                setEditComment(rev.comment);
                                setEditRating(rev.rating);
                              }}
                              aria-label="Edit review"
                              className="p-1.5 rounded-full text-slate-400 hover:text-plum-700 hover:bg-ivory cursor-pointer"
                            >
                              <Pencil size={13} />
                            </button>
                            <button
                              type="button"
                              onClick={() => deleteProductReview(product.slug, rev.id)}
                              aria-label="Delete review"
                              className="p-1.5 rounded-full text-slate-400 hover:text-red-600 hover:bg-red-50 cursor-pointer"
                            >
                              <Trash2 size={13} />
                            </button>
                          </div>
                        )}
                      </div>
                    </div>

                    {editingReviewId === rev.id ? (
                      <div className="space-y-2.5 mt-2">
                        <div className="flex items-center gap-1">
                          {[1, 2, 3, 4, 5].map((star) => (
                            <button
                              key={star}
                              type="button"
                              onClick={() => setEditRating(star)}
                              className="p-0.5 cursor-pointer"
                            >
                              <Star
                                size={16}
                                className={star <= editRating ? 'fill-amber-500 text-amber-500' : 'text-slate-300'}
                              />
                            </button>
                          ))}
                        </div>
                        <textarea
                          rows={2}
                          value={editComment}
                          onChange={(e) => setEditComment(e.target.value)}
                          className="w-full px-3 py-2 rounded-xl border border-stone-border text-sm"
                        />
                        <div className="flex gap-2">
                          <button
                            type="button"
                            onClick={() => {
                              updateProductReview(product.slug, rev.id, {
                                comment: editComment,
                                rating: editRating,
                              });
                              setEditingReviewId(null);
                            }}
                            className="bg-plum-950 text-white px-4 py-1.5 rounded-full text-xs font-bold cursor-pointer"
                          >
                            Save
                          </button>
                          <button
                            type="button"
                            onClick={() => setEditingReviewId(null)}
                            className="border border-stone-border px-4 py-1.5 rounded-full text-xs font-bold text-slate-600 cursor-pointer"
                          >
                            Cancel
                          </button>
                        </div>
                      </div>
                    ) : (
                      <p className="text-sm text-slate-700 leading-relaxed">{rev.comment}</p>
                    )}
                  </article>
                ))}
              </div>
            </div>
          </section>

          {related.length > 0 && (
            <section className="mt-16 pt-12 border-t border-stone-border">
              <h2 className="font-display text-3xl font-bold text-slate-900 mb-7">
                Related {product.category} Unstitched Suits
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

      {zoomOpen && (
        <div
          className="fixed inset-0 z-50 bg-slate-950/85 flex items-center justify-center p-4"
          onClick={() => setZoomOpen(false)}
        >
          <button
            type="button"
            onClick={() => setZoomOpen(false)}
            aria-label="Close zoom"
            className="absolute top-5 right-5 bg-white text-slate-900 p-2.5 rounded-full shadow-lg cursor-pointer"
          >
            <X size={20} />
          </button>
          {safeImages.length > 1 && (
            <>
              <button
                type="button"
                onClick={(e) => {
                  e.stopPropagation();
                  setActiveImageIdx((i) => (i - 1 + safeImages.length) % safeImages.length);
                }}
                aria-label="Previous image"
                className="absolute left-4 sm:left-8 bg-white/95 text-slate-900 p-3 rounded-full shadow-lg cursor-pointer"
              >
                <ChevronLeft size={22} />
              </button>
              <button
                type="button"
                onClick={(e) => {
                  e.stopPropagation();
                  setActiveImageIdx((i) => (i + 1) % safeImages.length);
                }}
                aria-label="Next image"
                className="absolute right-4 sm:right-8 bg-white/95 text-slate-900 p-3 rounded-full shadow-lg cursor-pointer"
              >
                <ChevronRight size={22} />
              </button>
            </>
          )}
          <img
            src={safeImages[activeImageIdx] || safeImages[0]}
            alt={product.name}
            className="max-h-[90vh] max-w-full rounded-xl object-contain bg-white"
            onClick={(e) => e.stopPropagation()}
          />
        </div>
      )}

      <Footer />
    </div>
  );
}
