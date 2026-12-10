import { Link } from 'react-router-dom';
import {
  ArrowRight,
  Headphones,
  MessageCircle,
  RefreshCw,
  ShieldCheck,
  Sparkles,
  Star,
  Truck,
} from 'lucide-react';
import { Navbar } from '../components/Navbar';
import { Footer } from '../components/Footer';
import { CategoryCard } from '../components/CategoryCard';
import { ProductCard } from '../components/ProductCard';
import { BotanicalCorner, SectionHeading } from '../components/BrandOrnament';
import { useStore } from '../hooks/useStore';
import { HERO_BANNER_IMAGE } from '../data/catalog';
import { HOME_TESTIMONIALS, STORE_CONTACT } from '../data/editorial';

export function HomePage() {
  const { categories, products } = useStore();
  const featured = products.filter((p) => p.is_featured).slice(0, 8);

  return (
    <div className="flex flex-col min-h-screen bg-white">
      <Navbar />

      <main className="flex-1">
        {/* HERO BANNER — Navy #071F35 + Gold #C99A45 + Editorial Portrait */}
        <section className="relative overflow-hidden bg-gradient-to-br from-navy-950 via-[#0A2642] to-[#0E3254] text-white py-12 sm:py-16 lg:py-20">
          <BotanicalCorner position="bottom-left" dark />

          <div className="relative max-w-7xl mx-auto px-4 sm:px-6 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div className="lg:col-span-7">
              <span className="inline-flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.24em] text-gold-400 mb-3">
                <Sparkles size={13} /> JT Collections &mdash; Your Identity, Our Design
              </span>
              <h1 className="font-display text-4xl sm:text-6xl font-bold leading-[1.06] mb-5 text-white">
                Winter Elegance,
                <br />
                <span className="text-gold-300">Woven for You</span>
              </h1>
              <p className="text-base sm:text-lg text-slate-200/90 leading-relaxed max-w-xl mb-8">
                Authentic unstitched 2-piece &amp; 3-piece embroidered suits across Dhanak, Khaddar,
                Linen, and Digital Karandi &mdash; crafted for bespoke tailoring across Pakistan.
              </p>

              <div className="flex flex-wrap gap-3 mb-7">
                <Link
                  to="/shop/"
                  className="inline-flex items-center gap-2 bg-gold-500 hover:bg-gold-600 text-white px-7 py-3.5 rounded-lg text-sm font-bold tracking-wide transition-colors shadow-lg"
                >
                  Shop Winter Collection ({products.length}) <ArrowRight size={16} />
                </Link>
                <a
                  href={STORE_CONTACT.whatsappUrl}
                  target="_blank"
                  rel="noreferrer"
                  className="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 border border-gold-400/50 text-white px-6 py-3.5 rounded-lg text-sm font-semibold transition-colors"
                >
                  <MessageCircle size={16} className="text-gold-400" />
                  WhatsApp {STORE_CONTACT.phone}
                </a>
              </div>

              <div className="flex flex-wrap gap-2">
                {categories.map((cat) => (
                  <Link
                    key={cat.slug}
                    to={cat.category_url}
                    className="px-4 py-1.5 rounded-full bg-white/10 hover:bg-gold-500 border border-white/20 hover:border-gold-500 text-xs font-semibold text-slate-100 hover:text-navy-950 transition-colors"
                  >
                    {cat.name} ({cat.product_count})
                  </Link>
                ))}
              </div>
            </div>

            <div className="lg:col-span-5 flex justify-center">
              <div className="w-full max-w-md rounded-2xl overflow-hidden border-2 border-gold-500/50 shadow-2xl bg-navy-900">
                <img
                  src={HERO_BANNER_IMAGE}
                  alt="JT Collections — Exclusive Embroidered Unstitched Collection 2026"
                  className="w-full h-auto object-contain"
                />
              </div>
            </div>
          </div>
        </section>

        {/* SHOP BY FABRIC — Ivory Botanical Showcase */}
        <section className="relative overflow-hidden py-14 sm:py-16 bg-ivory border-y border-stone-border">
          <BotanicalCorner position="top-left" />
          <BotanicalCorner position="top-right" />

          <div className="relative max-w-7xl mx-auto px-4 sm:px-6">
            <SectionHeading
              kicker="Unstitched Collections"
              title="Shop by Fabric"
              subtitle="Explore heavyweight winter Dhanak, pure woven Khaddar, digital Linen, and Karandi ensembles."
            />

            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
              {categories.map((cat) => (
                <CategoryCard key={cat.slug} category={cat} />
              ))}
            </div>
          </div>
        </section>

        {/* FEATURED COLLECTION */}
        <section className="py-14 sm:py-16 bg-white">
          <div className="max-w-7xl mx-auto px-4 sm:px-6">
            <SectionHeading
              kicker="Highlighted Arrivals"
              title="Featured Collection"
              subtitle="Exact catalog designs, generous fabric lengths, and authentic Pakistani craft."
            />

            <div className="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
              {featured.map((product) => (
                <ProductCard key={product.id} product={product} />
              ))}
            </div>

            <div className="text-center mt-10">
              <Link
                to="/shop/"
                className="inline-flex items-center gap-2 bg-navy-950 hover:bg-navy-800 text-white px-8 py-3.5 rounded-lg text-sm font-bold tracking-wide transition-colors"
              >
                Browse All {products.length} Unstitched Suits <ArrowRight size={16} />
              </Link>
            </div>
          </div>
        </section>

        {/* DARK NAVY TRUST & SERVICE BENEFITS BAND */}
        <section className="bg-navy-950 text-white py-9 border-y border-gold-500/25">
          <div className="max-w-7xl mx-auto px-4 sm:px-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            {[
              { icon: Truck, title: 'Free Delivery', sub: 'All Over Pakistan (Orders Rs. 5,000+)' },
              { icon: ShieldCheck, title: 'Secure Payments', sub: '100% Verified Cash on Delivery' },
              { icon: RefreshCw, title: '14-Day Exchange', sub: 'Hassle-Free Unstitched Return' },
              { icon: Headphones, title: 'Dedicated Support', sub: STORE_CONTACT.phone },
            ].map((item) => (
              <div
                key={item.title}
                className="flex items-center gap-4 p-3 rounded-xl bg-white/5 border border-white/10"
              >
                <div className="w-11 h-11 rounded-full bg-gold-500/15 border border-gold-500/40 flex items-center justify-center text-gold-400 shrink-0">
                  <item.icon size={20} />
                </div>
                <div>
                  <h3 className="font-display text-lg font-bold text-white leading-tight">
                    {item.title}
                  </h3>
                  <p className="text-xs text-slate-300">{item.sub}</p>
                </div>
              </div>
            ))}
          </div>
        </section>

        {/* WHAT OUR CUSTOMERS SAY */}
        <section className="relative overflow-hidden py-14 sm:py-16 bg-ivory border-b border-stone-border">
          <BotanicalCorner position="top-left" />
          <BotanicalCorner position="top-right" />

          <div className="relative max-w-7xl mx-auto px-4 sm:px-6">
            <SectionHeading
              kicker="Verified Buyer Stories"
              title="What Our Customers Say"
            />

            <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
              {HOME_TESTIMONIALS.map((t) => (
                <article
                  key={t.id}
                  className="bg-white border border-stone-border rounded-2xl p-6 shadow-xs flex items-start gap-4"
                >
                  <img
                    src={t.avatar}
                    alt={t.name}
                    className="w-14 h-14 rounded-full object-cover object-top border-2 border-gold-400 shrink-0"
                    loading="lazy"
                  />
                  <div>
                    <p className="text-sm text-slate-700 italic leading-relaxed mb-3">
                      &ldquo;{t.quote}&rdquo;
                    </p>
                    <p className="text-xs font-bold text-navy-950">
                      &mdash; {t.name} <span className="text-slate-500 font-normal">({t.city})</span>
                    </p>
                    <div className="flex items-center gap-0.5 text-gold-500 mt-1.5">
                      {[1, 2, 3, 4, 5].map((s) => (
                        <Star key={s} size={13} className="fill-gold-500 text-gold-500" />
                      ))}
                    </div>
                  </div>
                </article>
              ))}
            </div>
          </div>
        </section>
      </main>

      <Footer />
    </div>
  );
}
