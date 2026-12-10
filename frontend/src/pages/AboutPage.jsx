import { Link } from 'react-router-dom';
import { Check, MessageCircle } from 'lucide-react';
import { Navbar } from '../components/Navbar';
import { Footer } from '../components/Footer';
import { BotanicalCorner, SectionHeading } from '../components/BrandOrnament';
import { HERO_BANNER_IMAGE } from '../data/catalog';
import { STORE_CONTACT } from '../data/editorial';
import { useStore } from '../hooks/useStore';

export function AboutPage() {
  const { categories } = useStore();

  return (
    <div className="flex flex-col min-h-screen bg-white">
      <Navbar />
      <main className="flex-1">
        <section className="relative overflow-hidden bg-ivory border-b border-stone-border py-10">
          <BotanicalCorner position="top-left" />
          <BotanicalCorner position="top-right" />
          <div className="relative max-w-7xl mx-auto px-4 sm:px-6 text-center">
            <SectionHeading
              kicker="Our Story"
              title="About Us"
              subtitle="JT Collections — Your Identity, Our Design"
            />
          </div>
        </section>

        <section className="py-12">
          <div className="max-w-7xl mx-auto px-4 sm:px-6 space-y-14">
            <div className="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center bg-ivory border border-stone-border rounded-2xl p-6 sm:p-10">
              <div className="lg:col-span-7 space-y-5">
                <h2 className="font-display text-3xl sm:text-4xl font-bold text-navy-950">
                  Crafted in Pakistan for Timeless Unstitched Elegance
                </h2>
                <p className="text-slate-700 leading-relaxed">
                  <strong>JT Collections</strong> is your dedicated destination for premium Pakistani
                  women&apos;s unstitched winter &amp; luxury fabrics. Every 2-piece and 3-piece
                  ensemble across Dhanak, Khaddar, Linen, and Digital Karandi is curated for crisp
                  embroidery, generous stitching yardage, and rich heritage tones.
                </p>

                <ul className="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                  {[
                    'Premium Unstitched Fabrics',
                    'Transparent PKR Pricing',
                    'Nationwide COD Delivery',
                    `Dedicated Support (${STORE_CONTACT.phone})`,
                  ].map((hl) => (
                    <li
                      key={hl}
                      className="flex items-center gap-2.5 text-sm font-bold text-navy-950 bg-white border border-stone-border rounded-xl px-4 py-3"
                    >
                      <span className="w-6 h-6 rounded-full bg-gold-500 text-white flex items-center justify-center shrink-0">
                        <Check size={13} />
                      </span>
                      {hl}
                    </li>
                  ))}
                </ul>

                <div className="flex flex-wrap gap-3 pt-2">
                  <Link
                    to="/shop/"
                    className="bg-navy-950 hover:bg-navy-800 text-white px-7 py-3 rounded-lg text-sm font-bold"
                  >
                    Explore Our Shop
                  </Link>
                  <a
                    href={STORE_CONTACT.whatsappUrl}
                    target="_blank"
                    rel="noreferrer"
                    className="inline-flex items-center gap-2 bg-gold-500 hover:bg-gold-600 text-white px-6 py-3 rounded-lg text-sm font-bold"
                  >
                    <MessageCircle size={16} /> WhatsApp {STORE_CONTACT.phone}
                  </a>
                </div>
              </div>

              <div className="lg:col-span-5">
                <img
                  src={HERO_BANNER_IMAGE}
                  alt="JT Collections Portrait Showcase"
                  className="w-full rounded-2xl border-2 border-gold-400/60 shadow-lg object-cover"
                />
              </div>
            </div>

            <div>
              <SectionHeading
                kicker="Fabric Craftsmanship"
                title="Our Signature Unstitched Collections"
              />
              <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                {categories.map((cat) => (
                  <Link
                    key={cat.slug}
                    to={cat.category_url}
                    className="bg-white border border-stone-border rounded-2xl p-5 hover:border-gold-500 transition-colors"
                  >
                    <span className="text-[11px] font-bold uppercase tracking-wider text-gold-600 block mb-1">
                      {cat.product_count} Designs
                    </span>
                    <h3 className="font-display text-2xl font-bold text-navy-950 mb-2">
                      {cat.name}
                    </h3>
                    <p className="text-xs text-slate-600 leading-relaxed">{cat.description}</p>
                  </Link>
                ))}
              </div>
            </div>
          </div>
        </section>
      </main>
      <Footer />
    </div>
  );
}
