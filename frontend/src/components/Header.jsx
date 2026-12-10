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
        <div className="max-w-7xl mx-auto px-3 sm:px-6 py-2.5 sm:py-3 grid grid-cols-[1fr_auto_1fr] lg:flex items-center justify-between gap-2 sm:gap-4 lg:gap-6">
          {/* Left: Mobile Toggle (col 1 on mobile/tablet) */}
          <button
            type="button"
            onClick={() => setMobileOpen(true)}
            aria-label="Open menu"
            className="lg:hidden justify-self-start w-9 h-9 sm:w-10 sm:h-10 rounded-xl border border-stone-border flex items-center justify-center text-navy-950 hover:border-gold-500 cursor-pointer shrink-0"
          >
            <Menu size={20} />
          </button>

          {/* Mathematically Centered Mobile Logo / Left Desktop Logo */}
          <Link
            to="/"
            className="justify-self-center lg:justify-self-auto inline-flex items-center justify-center group focus:outline-none shrink-0"
            aria-label="JT Collections Home"
          >
            <img
              src="/logo.png"
              alt="JT Collections — Your Identity, Our Design"
              className="h-9 min-[380px]:h-10 sm:h-11 lg:h-12 w-auto max-w-[132px] min-[380px]:max-w-[168px] sm:max-w-[205px] object-contain shrink-0"
            />
            <span className="sr-only">JT Collections — Your Identity, Our Design</span>
          </Link>

          {/* Center: Prominent Search Input + Gold Search Button (Desktop) */}
          <form
            onSubmit={handleSearchSubmit}
            className="hidden lg:flex flex-1 max-w-lg items-center border border-stone-border rounded-lg overflow-hidden bg-ivory-soft focus-within:border-gold-500 transition-colors"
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
          <div className="justify-self-end flex items-center gap-1 min-[380px]:gap-1.5 sm:gap-2.5 shrink-0">
            <Link
              to="/my-account/"
              aria-label={accountState.isSignedIn ? 'My Account' : 'Account'}
              className="w-8 h-8 min-[380px]:w-9 min-[380px]:h-9 sm:w-10 sm:h-10 rounded-full border border-stone-border hover:border-gold-500 flex items-center justify-center text-navy-950 hover:text-gold-600 transition-colors shrink-0"
              title={accountState.isSignedIn ? accountState.user.name : 'My Account'}
            >
              <User size={17} />
            </Link>

            <Link
              to="/wishlist/"
              aria-label="Wishlist"
              className="relative hidden min-[400px]:flex w-9 h-9 sm:w-10 sm:h-10 rounded-full border border-stone-border hover:border-gold-500 items-center justify-center text-navy-950 hover:text-gold-600 transition-colors shrink-0"
              title="My Wishlist"
            >
              <Heart size={17} />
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
              className="relative inline-flex items-center gap-1.5 sm:gap-2 bg-navy-950 hover:bg-navy-800 text-white px-2.5 sm:px-3.5 py-2 sm:py-2.5 rounded-full text-xs font-bold tracking-wide transition-colors cursor-pointer shrink-0"
            >
              <ShoppingBag size={15} />
              <span className="hidden sm:inline">Cart</span>
              <span className="bg-gold-500 text-white min-w-5 h-5 px-1.5 rounded-full inline-flex items-center justify-center text-[11px] font-extrabold">
                {cartCount}
              </span>
            </button>
          </div>
        </div>

        {/* Navigation Component (Centered Desktop Menu + Mobile Drawer) */}
        <Navigation mobileOpen={mobileOpen} onCloseMobile={() => setMobileOpen(false)} />

        {/* Mobile & Tablet Search Bar */}
        <div className="lg:hidden border-t border-stone-border/70 bg-ivory-soft px-3 py-2">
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
