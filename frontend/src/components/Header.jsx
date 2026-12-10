import { useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { Heart, Menu, Search, ShoppingBag, Truck, User } from 'lucide-react';
import { useStore } from '../hooks/useStore';
import { STORE_CONTACT } from '../data/editorial';
import { Navigation } from './Navigation';

export function Header() {
  const { cartCount, wishlistCount, setIsCartOpen, accountState } = useStore();
  const [mobileOpen, setMobileOpen] = useState(false);
  const [searchQuery, setSearchQuery] = useState('');
  const navigate = useNavigate();

  const handleSearchSubmit = (e) => {
    e.preventDefault();
    const trimmed = searchQuery.trim();
    setMobileOpen(false);
    navigate(trimmed ? `/shop/?q=${encodeURIComponent(trimmed)}` : '/shop/');
  };

  return (
    <>
      {/* Top Navy Announcement Strip */}
      <div className="bg-navy-950 text-slate-100 py-2 px-3 sm:px-6 text-[11px] font-medium border-b border-white/10">
        <div className="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2 text-center">
          <span className="inline-flex items-center gap-1.5 mx-auto sm:mx-0">
            <Truck size={13} className="text-gold-400" />
            Free Delivery All Over Pakistan (Orders Rs. 5,000+)
          </span>
          <span className="hidden md:inline text-gold-300">
            14-Day Unstitched Fabric Exchange
          </span>
          <div className="flex items-center gap-4 mx-auto sm:mx-0">
            <a
              href={STORE_CONTACT.whatsappUrl}
              target="_blank"
              rel="noreferrer"
              className="hover:text-gold-400 transition-colors"
            >
              WhatsApp: {STORE_CONTACT.phone}
            </a>
            <a
              href={`mailto:${STORE_CONTACT.email}`}
              className="hidden lg:inline hover:text-gold-400 transition-colors"
            >
              {STORE_CONTACT.email}
            </a>
          </div>
        </div>
      </div>

      {/* Main White Brand + Search + Utility Icons + Centered Navy Menu */}
      <header className="sticky top-0 z-40 bg-white shadow-xs border-b border-stone-border">
        <div className="max-w-7xl mx-auto px-3 sm:px-6 py-3 flex items-center justify-between gap-3 md:gap-6">
          {/* Left: Mobile Toggle + Brand Wordmark & Logo */}
          <div className="flex items-center gap-2.5 shrink-0">
            <button
              type="button"
              onClick={() => setMobileOpen(true)}
              aria-label="Open menu"
              className="lg:hidden w-10 h-10 rounded-xl border border-stone-border flex items-center justify-center text-navy-950 hover:border-gold-500 cursor-pointer"
            >
              <Menu size={20} />
            </button>

            <Link
              to="/"
              className="flex items-center gap-2.5 group focus:outline-none"
              aria-label="JT Collections Home"
            >
              <img
                src="/logo.png"
                alt="JT Collections"
                className="h-11 sm:h-12 w-auto object-contain shrink-0"
              />
              <div className="hidden sm:block leading-tight">
                <span className="font-display text-xl md:text-2xl font-bold text-navy-950 tracking-tight block">
                  JT Collections
                </span>
                <span className="font-display italic text-[11.5px] text-gold-600 block">
                  Your Identity, Our Design
                </span>
              </div>
            </Link>
          </div>

          {/* Center: Prominent Search Input + Gold Search Button */}
          <form
            onSubmit={handleSearchSubmit}
            className="hidden md:flex flex-1 max-w-lg items-center border border-stone-border rounded-lg overflow-hidden bg-ivory-soft focus-within:border-gold-500 transition-colors"
          >
            <input
              type="search"
              value={searchQuery}
              onChange={(e) => setSearchQuery(e.target.value)}
              placeholder="Search for suits (AP-1512, D-6717, Dhanak, Khaddar)..."
              aria-label="Search products"
              className="flex-1 bg-transparent px-4 py-2 text-sm text-navy-950 placeholder:text-slate-400 focus:outline-none"
            />
            <button
              type="submit"
              aria-label="Submit search"
              className="bg-gold-500 hover:bg-gold-600 text-white px-4 py-2.5 flex items-center justify-center transition-colors cursor-pointer"
            >
              <Search size={17} />
            </button>
          </form>

          {/* Right: Account, Wishlist, and Bag Drawer Trigger */}
          <div className="flex items-center gap-2 sm:gap-3 shrink-0">
            <Link
              to="/my-account/"
              aria-label={accountState.isSignedIn ? 'My Account' : 'Account'}
              className="w-10 h-10 rounded-full border border-stone-border hover:border-gold-500 flex items-center justify-center text-navy-950 hover:text-gold-600 transition-colors"
              title={accountState.isSignedIn ? accountState.user.name : 'My Account'}
            >
              <User size={18} />
            </Link>

            <Link
              to="/wishlist/"
              aria-label="Wishlist"
              className="relative w-10 h-10 rounded-full border border-stone-border hover:border-gold-500 flex items-center justify-center text-navy-950 hover:text-gold-600 transition-colors"
              title="My Wishlist"
            >
              <Heart size={18} />
              {wishlistCount > 0 && (
                <span className="absolute -top-1 -right-1 bg-navy-950 text-white min-w-[18px] h-[18px] px-1 rounded-full inline-flex items-center justify-center text-[10px] font-bold">
                  {wishlistCount}
                </span>
              )}
            </Link>

            <button
              type="button"
              onClick={() => setIsCartOpen(true)}
              aria-label="Open shopping cart"
              className="relative inline-flex items-center gap-2 bg-navy-950 hover:bg-navy-800 text-white px-3.5 py-2.5 rounded-full text-xs font-bold tracking-wide transition-colors cursor-pointer"
            >
              <ShoppingBag size={16} />
              <span className="hidden sm:inline">Cart</span>
              <span className="bg-gold-500 text-white min-w-5 h-5 px-1.5 rounded-full inline-flex items-center justify-center text-[11px] font-extrabold">
                {cartCount}
              </span>
            </button>
          </div>
        </div>

        {/* Navigation Component (Centered Desktop Menu + Mobile Drawer) */}
        <Navigation mobileOpen={mobileOpen} onCloseMobile={() => setMobileOpen(false)} />

        {/* Mobile Search Bar */}
        <div className="md:hidden border-t border-stone-border/70 bg-ivory-soft px-3 py-2">
          <form
            onSubmit={handleSearchSubmit}
            className="flex items-center border border-stone-border rounded-lg overflow-hidden bg-white"
          >
            <input
              type="search"
              value={searchQuery}
              onChange={(e) => setSearchQuery(e.target.value)}
              placeholder="Search suit code or fabric..."
              className="flex-1 px-3 py-1.5 text-xs focus:outline-none"
            />
            <button
              type="submit"
              aria-label="Search"
              className="bg-gold-500 text-white px-3 py-2 cursor-pointer"
            >
              <Search size={15} />
            </button>
          </form>
        </div>
      </header>
    </>
  );
}
