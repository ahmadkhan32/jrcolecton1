import { Link } from 'react-router-dom';
import { ArrowRight, MessageCircle, RefreshCw, ShieldCheck, Sparkles, Truck } from 'lucide-react';
import { Navbar } from '../components/Navbar';
import { Footer } from '../components/Footer';
import { CategoryCard } from '../components/CategoryCard';
import { ProductCard } from '../components/ProductCard';
import { useStore } from '../hooks/useStore';
import { HERO_BANNER_IMAGE } from '../data/catalog';

export function HomePage() {
  const { categories, products } = useStore();
  const featured = products.filter((p) => p.is_featured).slice(0, 8);

  return (
    <div className="flex flex-col min-h-screen bg-white">
      <Navbar />

      <main className="flex-1">
        {/* HERO BANNER — uses the user's exclusive collection image */}
        <section className="bg-gradient-to-br from-[#1D0736] via-[#2C0B4E] to-[#3B0764] text-white py-12 sm:py-16">
          <div className="max-w-7xl mx-auto px-4 sm:px-6 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div className="lg:col-span-7">
              <span className="inline-flex items-center gap-2 text-[11px] font-extrabold uppercase tracking-[0.24em] text-gold-400 mb-4">
                <Sparkles size={13} /> JT Collections — Unstitched Winter 2026
              </span>
              <h1 className="font-display text-5xl sm:text-6xl font-bold leading-[1.05] mb-5">
                Your Identity, Our Design
              </h1>
              <p className="text-base sm:text-lg text-purple-100/85 leading-relaxed max-w-xl mb-8">
                Authentic unstitched 2-piece &amp; 3-piece embroidered suits across Dhanak, Khaddar,
                Linen, and Digital Karandi — ready for custom tailoring.
              </p>

              <div className="flex flex-wrap gap-3 mb-7">
                <Link
                  to="/shop/"
                  className="inline-flex items-center gap-2 bg-gold-500 hover:bg-gold-600 text-white px-7 py-3.5 rounded-full text-sm font-bold tracking-wide transition-colors shadow-lg"
                >
                  Shop All Unstitched ({products.length}) <ArrowRight size={16} />
                </Link>
                <a
                  href="https://wa.me/923001234567"
                  target="_blank"
                  rel="noreferrer"
                  className="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 border border-white/30 text-white px-6 py-3.5 rounded-full text-sm font-semibold transition-colors"
                >
                  <MessageCircle size={16} /> Order on WhatsApp
                </a>
              </div>

              <div className="flex flex-wrap gap-2">
                {categories.map((cat) => (
                  <Link
                    key={cat.slug}
                    to={cat.category_url}
                    className="px-4 py-1.5 rounded-full bg-white/10 hover:bg-gold-500 border border-white/20 hover:border-gold-500 text-xs font-bold text-purple-50 transition-colors"
                  >
                    {cat.name} ({cat.product_count})
                  </Link>
                ))}
              </div>
            </div>

            <div className="lg:col-span-5 flex justify-center">
              <div className="w-full max-w-md rounded-3xl overflow-hidden border-2 border-gold-500/40 shadow-2xl bg-white/5">
                <img
                  src={HERO_BANNER_IMAGE}
                  alt="JT Collection — Exclusive Embroidered Unstitched Collection 2026"
                  className="w-full h-auto object-contain"
                />
              </div>
            </div>
          </div>
        </section>

        {/* TRUST BAR */}
        <section className="border-b border-stone-border bg-white py-5">
          <div className="max-w-7xl mx-auto px-4 sm:px-6 grid grid-cols-2 lg:grid-cols-4 gap-4">
            {[
              { icon: Sparkles, title: '100% Unstitched', sub: 'Custom tailoring fabric lengths' },
              { icon: Truck, title: 'Free Delivery', sub: 'On orders above Rs. 5,000' },
              { icon: ShieldCheck, title: 'Cash on Delivery', sub: 'Nationwide COD across Pakistan' },
              { icon: RefreshCw, title: '14-Day Exchange', sub: 'Unused unstitched fabric policy' },
            ].map((item) => (
              <div
                key={item.title}
                className="flex items-center gap-3 p-3 rounded-2xl bg-ivory border border-stone-border/70"
              >
                <div className="w-10 h-10 rounded-full bg-white border border-stone-border flex items-center justify-center text-plum-700 shrink-0">
                  <item.icon size={17} />
                </div>
                <div>
                  <h4 className="font-sans text-sm font-bold text-slate-900">{item.title}</h4>
                  <p className="text-xs text-slate-500">{item.sub}</p>
                </div>
              </div>
            ))}
          </div>
        </section>

        {/* COLLECTIONS BY FABRIC */}
        <section className="py-14 sm:py-18 bg-ivory">
          <div className="max-w-7xl mx-auto px-4 sm:px-6">
            <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-9">
              <div>
                <span className="text-[11px] font-extrabold uppercase tracking-[0.22em] text-plum-700 block mb-1">
                  Unstitched Collections
                </span>
                <h2 className="font-display text-3xl sm:text-4xl font-bold text-slate-900">
                  Shop by Fabric
                </h2>
              </div>
              <Link
                to="/shop/"
                className="inline-flex items-center gap-1.5 text-sm font-bold text-plum-700 hover:text-plum-900"
              >
                Browse All {products.length} Suits <ArrowRight size={15} />
              </Link>
            </div>

            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
              {categories.map((cat) => (
                <CategoryCard key={cat.slug} category={cat} />
              ))}
            </div>
          </div>
        </section>

        {/* FEATURED UNSTITCHED SUITS */}
        <section className="py-14 sm:py-18 bg-white">
          <div className="max-w-7xl mx-auto px-4 sm:px-6">
            <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-9">
              <div>
                <span className="text-[11px] font-extrabold uppercase tracking-[0.22em] text-plum-700 block mb-1">
                  Featured Suits
                </span>
                <h2 className="font-display text-3xl sm:text-4xl font-bold text-slate-900">
                  Highlighted Unstitched Designs
                </h2>
              </div>
              <Link
                to="/shop/"
                className="inline-flex items-center gap-1.5 bg-plum-950 hover:bg-plum-700 text-white px-5 py-2.5 rounded-full text-xs font-bold uppercase tracking-wider w-fit"
              >
                View All {products.length} Products <ArrowRight size={14} />
              </Link>
            </div>

            <div className="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
              {featured.map((product) => (
                <ProductCard key={product.id} product={product} />
              ))}
            </div>
          </div>
        </section>
      </main>

      <Footer />
    </div>
  );
}
