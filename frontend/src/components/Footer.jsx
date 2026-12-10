import { useState } from 'react';
import { Link } from 'react-router-dom';
import { MessageCircle } from 'lucide-react';
import { useStore } from '../hooks/useStore';
import { STORE_CONTACT } from '../data/editorial';
import { BotanicalCorner } from './BrandOrnament';

export function Footer() {
  const { dataSource, showToast } = useStore();
  const [newsletterEmail, setNewsletterEmail] = useState('');
  const [subscribed, setSubscribed] = useState(false);

  const handleSubscribe = (e) => {
    e.preventDefault();
    if (!newsletterEmail.trim()) return;
    setSubscribed(true);
    setNewsletterEmail('');
    showToast('Welcome to JT Collections seasonal updates!');
  };

  return (
    <footer className="relative overflow-hidden bg-navy-950 text-slate-200 pt-14 mt-auto">
      <BotanicalCorner position="bottom-left" dark />
      <BotanicalCorner position="bottom-right" dark />

      <div className="relative max-w-7xl mx-auto px-4 sm:px-6 pb-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-8 lg:gap-10">
        {/* Column 1: Brand Identity + Contact */}
        <div className="lg:col-span-4">
          <Link to="/" className="inline-flex items-center mb-4">
            <img
              src="/logo.png"
              alt="JT Collections — Your Identity, Our Design"
              className="h-14 w-auto max-w-[240px] object-contain bg-white/95 border border-gold-500/35 rounded-xl px-3.5 py-2 shadow-sm"
            />
            <span className="sr-only">JT Collections — Your Identity, Our Design</span>
          </Link>
          <p className="text-xs sm:text-sm text-slate-300 leading-relaxed mb-4 max-w-sm">
            Premium Pakistani unstitched women&apos;s clothing in Dhanak, Khaddar, Linen, and Digital
            Karandi — woven for timeless elegance across every season.
          </p>
          <div className="text-xs text-gold-300 space-y-1.5">
            <p>
              <a
                href={STORE_CONTACT.whatsappUrl}
                target="_blank"
                rel="noreferrer"
                className="hover:text-white transition-colors"
              >
                WhatsApp: {STORE_CONTACT.phone}
              </a>
            </p>
            <p>
              <a
                href={`mailto:${STORE_CONTACT.email}`}
                className="hover:text-white transition-colors"
              >
                Email: {STORE_CONTACT.email}
              </a>
            </p>
          </div>
        </div>

        {/* Column 2: Quick Links */}
        <div className="lg:col-span-2">
          <h4 className="font-display text-base font-bold text-white mb-4">Quick Links</h4>
          <ul className="space-y-2.5 text-sm text-slate-300">
            <li><Link to="/" className="hover:text-gold-400 transition-colors">Home</Link></li>
            <li><Link to="/shop/" className="hover:text-gold-400 transition-colors">Shop</Link></li>
            <li><Link to="/about-us/" className="hover:text-gold-400 transition-colors">About Us</Link></li>
            <li><Link to="/blog/" className="hover:text-gold-400 transition-colors">Blog &amp; Tips</Link></li>
            <li><Link to="/contact/" className="hover:text-gold-400 transition-colors">Contact Us</Link></li>
          </ul>
        </div>

        {/* Column 3: Customer Care */}
        <div className="lg:col-span-2">
          <h4 className="font-display text-base font-bold text-white mb-4">Customer Care</h4>
          <ul className="space-y-2.5 text-sm text-slate-300">
            <li><Link to="/track-order/" className="hover:text-gold-400 transition-colors">Track Order</Link></li>
            <li><Link to="/wishlist/" className="hover:text-gold-400 transition-colors">My Wishlist</Link></li>
            <li><Link to="/my-account/" className="hover:text-gold-400 transition-colors">My Account</Link></li>
            <li><Link to="/faq/" className="hover:text-gold-400 transition-colors">FAQ &amp; Care Guide</Link></li>
            <li><Link to="/shipping-policy/" className="hover:text-gold-400 transition-colors">Shipping Policy</Link></li>
            <li><Link to="/returns-policy/" className="hover:text-gold-400 transition-colors">Returns &amp; Exchange</Link></li>
            <li><Link to="/privacy-policy/" className="hover:text-gold-400 transition-colors">Privacy Policy</Link></li>
          </ul>
        </div>

        {/* Column 4: Newsletter */}
        <div className="lg:col-span-4">
          <h4 className="font-display text-base font-bold text-white mb-2">Newsletter</h4>
          <p className="text-xs text-slate-300 mb-3 leading-relaxed">
            Subscribe to get updates on new unstitched arrivals and exclusive seasonal offers.
          </p>
          <form onSubmit={handleSubscribe} className="flex gap-2">
            <input
              type="email"
              required
              value={newsletterEmail}
              onChange={(e) => setNewsletterEmail(e.target.value)}
              placeholder="Your Email Address"
              aria-label="Email address for newsletter"
              className="flex-1 min-w-0 bg-white text-navy-950 rounded-md px-3.5 py-2.5 text-xs focus:outline-none"
            />
            <button
              type="submit"
              className="bg-gold-500 hover:bg-gold-600 text-white px-4 py-2.5 rounded-md text-xs font-bold shrink-0 cursor-pointer transition-colors"
            >
              Subscribe
            </button>
          </form>
          {subscribed && (
            <p className="text-xs text-gold-300 mt-2 font-medium">
              Subscribed! Watch for new seasonal dispatches.
            </p>
          )}
        </div>
      </div>

      {/* Bottom Legal & Payment Strip */}
      <div className="relative border-t border-white/10 py-4 bg-black/20">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-400">
          <p>&copy; {new Date().getFullYear()} JT Collections. All Rights Reserved.</p>
          <div className="flex flex-wrap items-center gap-4">
            <Link to="/returns-policy/" className="hover:text-gold-400">14-Day Exchange Policy</Link>
            <span>&middot;</span>
            <Link to="/privacy-policy/" className="hover:text-gold-400">Privacy Policy</Link>
            <span>&middot;</span>
            <Link to="/shipping-policy/" className="hover:text-gold-400">Nationwide Cash on Delivery</Link>
            <span>&middot;</span>
            <span>{dataSource === 'wordpress' ? 'WooCommerce Sync Active' : 'JT Boutique'}</span>
          </div>
        </div>
      </div>

      {/* Persistent WhatsApp Order & Support Button across all pages */}
      <a
        href={`${STORE_CONTACT.whatsappUrl}?text=${encodeURIComponent(
          'Hello JT Collections, I would like help ordering an unstitched suit.'
        )}`}
        target="_blank"
        rel="noreferrer"
        aria-label={`Chat on WhatsApp ${STORE_CONTACT.phone}`}
        className="fixed bottom-4 right-3.5 sm:left-4 sm:right-auto z-40 inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white p-3 sm:px-4 sm:py-2.5 rounded-full shadow-lg text-xs font-bold tracking-wide transition-transform hover:scale-105"
      >
        <MessageCircle size={18} className="shrink-0" />
        <span className="hidden sm:inline">WhatsApp {STORE_CONTACT.phone}</span>
      </a>
    </footer>
  );
}
