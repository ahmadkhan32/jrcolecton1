import React, { useState } from 'react';
import { Link } from 'react-router-dom';
import { ArrowRight, RefreshCw, ShieldCheck, Sparkles, Truck } from 'lucide-react';
import { Navbar } from '../components/Navbar';
import { Footer } from '../components/Footer';
import { CategoryCard } from '../components/CategoryCard';
import { ProductCard } from '../components/ProductCard';
import { useStore } from '../context/StoreContext';

export const HomePage: React.FC = () => {
  const { categories, products, testimonials, showToast } = useStore();
  const [newsletterEmail, setNewsletterEmail] = useState('');

  const featuredProducts = products.filter((p) => p.is_featured).slice(0, 4);
  const newArrivals = products.filter((p) => p.is_new_arrival).slice(0, 4);
  const bestSellers = products.filter((p) => p.is_best_seller).slice(0, 4);
  const productOffers = products.filter((p) => p.is_offer).slice(0, 4);

  const handleNewsletter = (e: React.FormEvent) => {
    e.preventDefault();
    if (!newsletterEmail.trim()) return;
    showToast('Welcome to JT Collections! Your seasonal preview invite is confirmed.');
    setNewsletterEmail('');
  };

  return (
    <div className="flex flex-col min-h-screen bg-white">
      <Navbar />

      <main className="flex-1">
        {/* HERO SECTION */}
        <section className="relative min-h-[580px] flex items-center bg-[#1D0736] overflow-hidden">
          <img
            src="/images/hero/hero-banner.jpg"
            alt="JT Collections — Your Identity, Our Design"
            className="absolute inset-0 w-full h-full object-cover object-right"
          />
          <div
            className="absolute inset-0"
            style={{
              background:
                'linear-gradient(90deg, rgba(24,6,46,0.95) 0%, rgba(24,6,46,0.78) 46%, rgba(24,6,46,0.18) 100%)',
            }}
          />

          <div className="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 py-20 w-full">
            <div className="max-w-xl text-white">
              <span className="inline-flex items-center gap-2 text-[11px] font-extrabold uppercase tracking-[0.26em] text-gold-400 mb-4">
                <Sparkles size={13} /> Luxury Pakistani Couture
              </span>
              <h1 className="font-display text-5xl sm:text-6xl lg:text-7xl font-bold leading-[1.03] mb-5">
                Your Identity, Our Design
              </h1>
              <p className="text-base sm:text-lg text-purple-100/85 leading-relaxed mb-8">
                Premium clothing collections crafted in signature Khadar, Lelan, and Dhank fabrics
                for effortless seasonal elegance.
              </p>

              <div className="flex flex-wrap gap-3 mb-7">
                <Link
                  to="/shop/"
                  className="inline-flex items-center gap-2 bg-gold-500 hover:bg-gold-600 text-white px-7 py-3.5 rounded-full text-sm font-bold tracking-wide transition-colors shadow-lg"
                >
                  Explore Collections <ArrowRight size={16} />
                </Link>
                <Link
                  to="/product-category/khadar/"
                  className="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 border border-white/30 text-white px-6 py-3.5 rounded-full text-sm font-semibold transition-colors"
                >
                  Shop Khadar, Lelan &amp; Dhank
                </Link>
              </div>

              <div className="flex flex-wrap gap-2">
                {categories.map((cat) => (
                  <Link
                    key={cat.slug}
                    to={cat.category_url}
                    className="px-4 py-1.5 rounded-full bg-white/10 hover:bg-gold-500 border border-white/20 hover:border-gold-500 text-xs font-bold text-purple-50 transition-colors"
                  >
                    {cat.name}
                  </Link>
                ))}
              </div>
            </div>
          </div>
        </section>

        {/* TRUST BAR */}
        <section className="border-b border-stone-border bg-white py-6">
          <div className="max-w-7xl mx-auto px-4 sm:px-6 grid grid-cols-2 lg:grid-cols-4 gap-4">
            {[
              { icon: Sparkles, title: 'Authentic Fabrics', sub: 'Signature Khadar, Lelan & Dhank' },
              { icon: Truck, title: 'Free Delivery', sub: 'On orders above PKR 5,000' },
              { icon: ShieldCheck, title: 'Cash on Delivery', sub: 'Nationwide secure checkout' },
              { icon: RefreshCw, title: '14-Day Returns', sub: 'Easy size & fabric exchange' },
            ].map((item) => (
              <div
                key={item.title}
                className="flex items-center gap-3.5 p-3.5 rounded-2xl bg-ivory border border-stone-border/70"
              >
                <div className="w-10 h-10 rounded-full bg-white border border-stone-border flex items-center justify-center text-plum-700 shrink-0">
                  <item.icon size={18} />
                </div>
                <div>
                  <h4 className="font-sans text-sm font-bold text-slate-900">{item.title}</h4>
                  <p className="text-xs text-slate-500">{item.sub}</p>
                </div>
              </div>
            ))}
          </div>
        </section>

        {/* SHOP BY CATEGORY (KHADAR, LELAN, DHANK) */}
        <section className="py-16 sm:py-20 bg-ivory" id="shop-by-category">
          <div className="max-w-7xl mx-auto px-4 sm:px-6">
            <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
              <div>
                <span className="text-[11px] font-extrabold uppercase tracking-[0.22em] text-plum-700 block mb-1.5">
                  Signature Textiles
                </span>
                <h2 className="font-display text-3xl sm:text-4xl font-bold text-slate-900">
                  Shop by Category
                </h2>
                <p className="text-sm sm:text-base text-slate-600 mt-1.5 max-w-xl">
                  Discover our three primary clothing collections — Khadar, Lelan, and Dhank — each
                  with its own texture, drape, and heritage needlework.
                </p>
              </div>
              <Link
                to="/shop/"
                className="inline-flex items-center gap-1.5 text-sm font-bold text-plum-700 hover:text-plum-900 whitespace-nowrap"
              >
                View Full Shop <ArrowRight size={15} />
              </Link>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-3 gap-7">
              {categories.map((cat) => (
                <CategoryCard key={cat.slug} category={cat} />
              ))}
            </div>
          </div>
        </section>

        {/* FEATURED PRODUCTS */}
        <section className="py-16 sm:py-20 bg-white">
          <div className="max-w-7xl mx-auto px-4 sm:px-6">
            <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
              <div>
                <span className="text-[11px] font-extrabold uppercase tracking-[0.22em] text-plum-700 block mb-1.5">
                  Curated Highlights
                </span>
                <h2 className="font-display text-3xl sm:text-4xl font-bold text-slate-900">
                  Featured Products
                </h2>
                <p className="text-sm text-slate-600 mt-1">
                  Hand-selected signature pieces from our latest seasonal weave.
                </p>
              </div>
              <Link
                to="/shop/"
                className="inline-flex items-center gap-1.5 text-sm font-bold text-plum-700 hover:text-plum-900"
              >
                Shop All Pieces <ArrowRight size={15} />
              </Link>
            </div>

            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
              {featuredProducts.map((product) => (
                <ProductCard key={product.id} product={product} />
              ))}
            </div>
          </div>
        </section>

        {/* NEW ARRIVALS */}
        <section className="py-16 sm:py-20 bg-ivory border-y border-stone-border">
          <div className="max-w-7xl mx-auto px-4 sm:px-6">
            <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
              <div>
                <span className="text-[11px] font-extrabold uppercase tracking-[0.22em] text-plum-700 block mb-1.5">
                  Just Dropped
                </span>
                <h2 className="font-display text-3xl sm:text-4xl font-bold text-slate-900">
                  New Arrivals
                </h2>
                <p className="text-sm text-slate-600 mt-1">
                  Fresh winter Khadar, Lelan, and Dhank silhouettes released this season.
                </p>
              </div>
              <Link
                to="/new-arrivals/"
                className="inline-flex items-center gap-1.5 text-sm font-bold text-plum-700 hover:text-plum-900"
              >
                View New Arrivals <ArrowRight size={15} />
              </Link>
            </div>

            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
              {newArrivals.map((product) => (
                <ProductCard key={product.id} product={product} />
              ))}
            </div>
          </div>
        </section>

        {/* BEST SELLERS */}
        <section className="py-16 sm:py-20 bg-white">
          <div className="max-w-7xl mx-auto px-4 sm:px-6">
            <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
              <div>
                <span className="text-[11px] font-extrabold uppercase tracking-[0.22em] text-plum-700 block mb-1.5">
                  Client Favorites
                </span>
                <h2 className="font-display text-3xl sm:text-4xl font-bold text-slate-900">
                  Best Sellers
                </h2>
                <p className="text-sm text-slate-600 mt-1">
                  Most-requested ensembles loved by women across Pakistan.
                </p>
              </div>
              <Link
                to="/best-sellers/"
                className="inline-flex items-center gap-1.5 text-sm font-bold text-plum-700 hover:text-plum-900"
              >
                View Best Sellers <ArrowRight size={15} />
              </Link>
            </div>

            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
              {bestSellers.map((product) => (
                <ProductCard key={product.id} product={product} />
              ))}
            </div>
          </div>
        </section>

        {/* PRODUCT OFFERS */}
        <section className="py-16 sm:py-20 bg-gradient-to-br from-[#240944] to-plum-700 text-white">
          <div className="max-w-7xl mx-auto px-4 sm:px-6">
            <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
              <div>
                <span className="text-[11px] font-extrabold uppercase tracking-[0.22em] text-gold-400 block mb-1.5">
                  Seasonal Privileges
                </span>
                <h2 className="font-display text-3xl sm:text-4xl font-bold text-white">
                  Product Offers
                </h2>
                <p className="text-sm text-purple-100/80 mt-1">
                  Special seasonal pricing on select embroidered 3-piece couture suits.
                </p>
              </div>
              <Link
                to="/shop/?filter=offer"
                className="inline-flex items-center gap-2 bg-gold-500 hover:bg-gold-600 text-white px-6 py-3 rounded-full text-xs font-bold uppercase tracking-wider transition-colors w-fit"
              >
                Shop All Offers <ArrowRight size={14} />
              </Link>
            </div>

            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
              {productOffers.map((product) => (
                <ProductCard key={product.id} product={product} />
              ))}
            </div>
          </div>
        </section>

        {/* ABOUT JT COLLECTIONS */}
        <section className="py-16 sm:py-20 bg-white">
          <div className="max-w-7xl mx-auto px-4 sm:px-6 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div className="lg:col-span-5">
              <img
                src="/images/dhank/dhank-plum.jpg"
                alt="About JT Collections"
                className="w-full rounded-3xl aspect-[4/5] object-cover shadow-xl"
                loading="lazy"
              />
            </div>
            <div className="lg:col-span-7">
              <span className="text-[11px] font-extrabold uppercase tracking-[0.22em] text-plum-700 block mb-2">
                Our Atelier Heritage
              </span>
              <h2 className="font-display text-4xl sm:text-5xl font-bold text-slate-900 mb-5">
                About JT Collections
              </h2>
              <p className="text-lg text-slate-800 leading-relaxed mb-4">
                Guided by our philosophy — <strong>Your Identity, Our Design</strong> — JT
                Collections crafts luxury Pakistani women&apos;s wear centered around three signature
                textiles: <strong>Khadar</strong>, <strong>Lelan</strong>, and <strong>Dhank</strong>.
              </p>
              <p className="text-slate-600 leading-relaxed mb-8">
                Every three-piece suit undergoes strict fabric GSM inspection, color-fast dyeing, and
                detailed embroidery finishing. Choose ready-to-wear sizes from XS to XL or classic
                unstitched fabric lengths tailored to your silhouette.
              </p>

              <div className="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
                {[
                  { title: 'Verified Weaves', desc: 'Pure Khadar, Lelan & Dhank textiles' },
                  { title: 'Tailored Choices', desc: 'Stitched XS–XL & Unstitched' },
                  { title: 'Nationwide Care', desc: 'Cash on Delivery & 14-day returns' },
                ].map((p) => (
                  <div
                    key={p.title}
                    className="p-4 rounded-2xl bg-ivory border border-stone-border"
                  >
                    <h4 className="font-sans text-sm font-bold text-slate-900 mb-1">{p.title}</h4>
                    <p className="text-xs text-slate-600">{p.desc}</p>
                  </div>
                ))}
              </div>

              <Link
                to="/about-us/"
                className="inline-flex items-center gap-2 bg-plum-950 hover:bg-plum-700 text-white px-7 py-3.5 rounded-full text-sm font-bold transition-colors"
              >
                Read Our Story <ArrowRight size={15} />
              </Link>
            </div>
          </div>
        </section>

        {/* CUSTOMER REVIEWS */}
        <section className="py-16 sm:py-20 bg-ivory border-t border-stone-border">
          <div className="max-w-7xl mx-auto px-4 sm:px-6">
            <div className="text-center max-w-2xl mx-auto mb-12">
              <span className="text-[11px] font-extrabold uppercase tracking-[0.22em] text-plum-700 block mb-2">
                Verified Experiences
              </span>
              <h2 className="font-display text-3xl sm:text-4xl font-bold text-slate-900">
                Customer Reviews
              </h2>
              <p className="text-sm text-slate-600 mt-1.5">
                Real feedback from women wearing JT Collections across Lahore, Islamabad, and
                Karachi.
              </p>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
              {testimonials.map((review) => (
                <blockquote
                  key={review.id}
                  className="bg-white border border-stone-border rounded-2xl p-7 shadow-xs flex flex-col justify-between"
                >
                  <div>
                    <div className="text-amber-500 text-base mb-3">
                      {'★'.repeat(review.rating)}
                    </div>
                    <p className="text-slate-700 italic leading-relaxed mb-6">
                      &ldquo;{review.quote}&rdquo;
                    </p>
                  </div>
                  <footer>
                    <p className="font-bold text-sm text-slate-900">{review.name}</p>
                    <p className="text-xs text-slate-500">
                      {review.collection} · {review.location}
                    </p>
                  </footer>
                </blockquote>
              ))}
            </div>
          </div>
        </section>

        {/* NEWSLETTER */}
        <section className="py-16 bg-white">
          <div className="max-w-7xl mx-auto px-4 sm:px-6">
            <div className="bg-gradient-to-r from-[#240944] to-plum-700 rounded-3xl p-8 sm:p-12 text-white flex flex-col lg:flex-row lg:items-center justify-between gap-8">
              <div className="max-w-lg">
                <span className="text-[11px] font-extrabold uppercase tracking-[0.22em] text-gold-400 block mb-1.5">
                  Private Atelier List
                </span>
                <h2 className="font-display text-3xl sm:text-4xl font-bold mb-2">
                  Subscribe to JT Collections
                </h2>
                <p className="text-sm text-purple-100/80">
                  Get early invitations to new Khadar, Lelan, and Dhank releases plus seasonal
                  member offers.
                </p>
              </div>

              <form onSubmit={handleNewsletter} className="flex flex-col sm:flex-row gap-3 w-full lg:w-auto lg:min-w-[420px]">
                <input
                  type="email"
                  required
                  value={newsletterEmail}
                  onChange={(e) => setNewsletterEmail(e.target.value)}
                  placeholder="Enter your email address"
                  className="flex-1 bg-white/15 border border-white/25 rounded-full px-5 py-3.5 text-sm text-white placeholder-purple-200 focus:outline-none focus:bg-white/20"
                />
                <button
                  type="submit"
                  className="bg-gold-500 hover:bg-gold-600 text-white px-7 py-3.5 rounded-full text-sm font-bold whitespace-nowrap cursor-pointer"
                >
                  Subscribe
                </button>
              </form>
            </div>
          </div>
        </section>
      </main>

      <Footer />
    </div>
  );
};
