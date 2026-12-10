import { Link } from 'react-router-dom';
import {
  ArrowRight,
  Headphones,
  RefreshCw,
  ShieldCheck,
  Star,
  Truck,
} from 'lucide-react';
import { Navbar } from '../components/Navbar';
import { Footer } from '../components/Footer';
import { HeroSlider } from '../components/HeroSlider';
import { CategoryCard } from '../components/CategoryCard';
import { ProductCard } from '../components/ProductCard';
import { BotanicalCorner, SectionHeading } from '../components/BrandOrnament';
import { useStore } from '../hooks/useStore';
import { HOME_TESTIMONIALS, STORE_CONTACT } from '../data/editorial';

export function HomePage() {
  const { categories, products, sliderData } = useStore();
  const featured = products.filter((p) => p.is_featured).slice(0, 8);

  return (
    <div className="flex flex-col min-h-screen bg-white">
      <Navbar />

      <main className="flex-1">
        {/* UNIFIED WORDPRESS-MANAGED HERO SLIDER (Images & Muted Autoplay Videos) */}
        <HeroSlider
          sliderData={sliderData}
          categories={categories}
          productCount={products.length}
        />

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

            <div className="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5 lg:gap-6">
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

            <div className="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2.5 sm:gap-4 lg:gap-5">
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
          <div className="max-w-7xl mx-auto px-4 sm:px-6 grid grid-cols-1 min-[480px]:grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-6">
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
