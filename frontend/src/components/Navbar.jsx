import { useState } from 'react';
import { Link, useLocation, useNavigate } from 'react-router-dom';
import {
  ChevronDown,
  Heart,
  Menu,
  Search,
  ShoppingBag,
  Truck,
  User,
  X,
} from 'lucide-react';
import { useStore } from '../hooks/useStore';
import { STORE_CONTACT } from '../data/editorial';

export function Navbar() {
  const { navMenu, cartCount, wishlistCount, setIsCartOpen, accountState } = useStore();
  const [mobileOpen, setMobileOpen] = useState(false);
  const [openDropdown, setOpenDropdown] = useState(null);
  const [mobileExpanded, setMobileExpanded] = useState({});
  const [searchQuery, setSearchQuery] = useState('');
  const location = useLocation();
  const navigate = useNavigate();

  const handleSearchSubmit = (e) => {
    e.preventDefault();
    const trimmed = searchQuery.trim();
    setMobileOpen(false);
    navigate(trimmed ? `/shop/?q=${encodeURIComponent(trimmed)}` : '/shop/');
  };

  return (
    <>
      {/* Top Navy Announcement Strip matching redesign screenshots */}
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

      {/* Main White Brand + Centered Search + Right Utility Icons + Navy Menu Bar */}
      <header className="sticky top-0 z-40 bg-white shadow-xs border-b border-stone-border">
        <div className="max-w-7xl mx-auto px-3 sm:px-6 py-3 flex items-center justify-between gap-3 md:gap-6">
          {/* Left: Mobile Menu Toggle + Brand Wordmark & Logo */}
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

        {/* Dedicated Dark Navy Navigation Menu Bar */}
        <nav className="hidden lg:block bg-navy-950 text-white" aria-label="Main navigation">
          <div className="max-w-7xl mx-auto px-6 flex items-center justify-between gap-4">
            <div className="flex items-center gap-1">
              {navMenu.map((item) => {
                const hasChildren = Boolean(item.children && item.children.length > 0);
                const normPath = location.pathname.replace(/\/+$/, '') || '/';
                const normItem = item.url.replace(/\/+$/, '') || '/';
                const isActive =
                  item.url === '/'
                    ? location.pathname === '/'
                    : normPath === normItem ||
                      (item.url === '/shop/' &&
                        (normPath === '/shop' || normPath.startsWith('/product-category')));

                return (
                  <div
                    key={item.label}
                    className="relative"
                    onMouseEnter={() => hasChildren && setOpenDropdown(item.label)}
                    onMouseLeave={() => hasChildren && setOpenDropdown(null)}
                  >
                    <Link
                      to={item.url}
                      className={`inline-flex items-center gap-1 px-3.5 py-3 text-[13px] font-semibold tracking-wide whitespace-nowrap transition-colors ${
                        isActive
                          ? 'bg-gold-500 text-navy-950 font-bold'
                          : 'text-slate-100 hover:text-gold-400'
                      }`}
                    >
                      {item.label}
                      {hasChildren && <ChevronDown size={13} className="opacity-80" />}
                    </Link>

                    {hasChildren && openDropdown === item.label && (
                      <div className="absolute left-0 top-full pt-0.5 z-50">
                        <div className="w-56 bg-white border border-stone-border rounded-xl shadow-xl p-2">
                          {item.children.map((child) => (
                            <Link
                              key={child.label}
                              to={child.url}
                              onClick={() => setOpenDropdown(null)}
                              className="block px-3.5 py-2.5 rounded-lg text-[13.5px] font-medium text-navy-950 hover:bg-ivory hover:text-gold-700 transition-colors"
                            >
                              {child.label}
                            </Link>
                          ))}
                        </div>
                      </div>
                    )}
                  </div>
                );
              })}
            </div>

            <Link
              to="/track-order/"
              className={`inline-flex items-center gap-1.5 text-xs font-semibold tracking-wide px-3 py-1.5 rounded-md border transition-colors ${
                location.pathname.startsWith('/track-order')
                  ? 'border-gold-500 text-gold-400 bg-white/10'
                  : 'border-white/20 text-gold-300 hover:border-gold-400 hover:text-white'
              }`}
            >
              <Truck size={14} />
              Track Order
            </Link>
          </div>
        </nav>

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

      {/* Mobile Navigation Drawer */}
      {mobileOpen && (
        <div className="fixed inset-0 z-50 lg:hidden">
          <div
            className="absolute inset-0 bg-navy-950/60 backdrop-blur-xs"
            onClick={() => setMobileOpen(false)}
          />
          <aside className="absolute right-0 top-0 bottom-0 w-80 max-w-[88vw] bg-white shadow-2xl flex flex-col">
            <div className="flex items-center justify-between px-5 py-3.5 bg-navy-950 text-white">
              <Link to="/" onClick={() => setMobileOpen(false)} className="inline-flex items-center gap-2">
                <span className="font-display text-lg font-bold">JT Collections</span>
              </Link>
              <button
                type="button"
                onClick={() => setMobileOpen(false)}
                aria-label="Close mobile menu"
                className="p-2 rounded-lg hover:bg-white/10 cursor-pointer"
              >
                <X size={20} />
              </button>
            </div>

            <nav className="flex-1 overflow-y-auto px-4 py-4 space-y-1">
              {navMenu.map((item) => {
                const hasChildren = Boolean(item.children && item.children.length > 0);
                const isExpanded = Boolean(mobileExpanded[item.label]);

                return (
                  <div key={item.label} className="border-b border-stone-border/60 pb-1">
                    <div className="flex items-center justify-between">
                      <Link
                        to={item.url}
                        onClick={() => setMobileOpen(false)}
                        className="flex-1 py-2.5 px-2 font-semibold text-[15px] text-navy-950"
                      >
                        {item.label}
                      </Link>
                      {hasChildren && (
                        <button
                          type="button"
                          onClick={() =>
                            setMobileExpanded((prev) => ({
                              ...prev,
                              [item.label]: !prev[item.label],
                            }))
                          }
                          aria-expanded={isExpanded}
                          className="w-8 h-8 rounded-lg bg-ivory border border-stone-border flex items-center justify-center cursor-pointer"
                        >
                          <ChevronDown
                            size={15}
                            className={`transition-transform ${isExpanded ? 'rotate-180' : ''}`}
                          />
                        </button>
                      )}
                    </div>

                    {hasChildren && isExpanded && (
                      <div className="pl-4 pb-2 space-y-1 border-l-2 border-gold-400 ml-2">
                        {item.children.map((child) => (
                          <Link
                            key={child.label}
                            to={child.url}
                            onClick={() => setMobileOpen(false)}
                            className="block py-1.5 px-2 text-sm text-slate-600 hover:text-navy-950"
                          >
                            {child.label}
                          </Link>
                        ))}
                      </div>
                    )}
                  </div>
                );
              })}

              <div className="pt-2 space-y-1">
                <Link
                  to="/track-order/"
                  onClick={() => setMobileOpen(false)}
                  className="block py-2 px-2 text-sm font-semibold text-navy-950"
                >
                  Track Your Order
                </Link>
                <Link
                  to="/wishlist/"
                  onClick={() => setMobileOpen(false)}
                  className="block py-2 px-2 text-sm font-semibold text-navy-950"
                >
                  My Wishlist ({wishlistCount})
                </Link>
                <Link
                  to="/my-account/"
                  onClick={() => setMobileOpen(false)}
                  className="block py-2 px-2 text-sm font-semibold text-navy-950"
                >
                  My Account
                </Link>
              </div>
            </nav>

            <div className="p-4 border-t border-stone-border bg-ivory grid gap-2.5">
              <Link
                to="/cart/"
                onClick={() => setMobileOpen(false)}
                className="w-full py-2.5 rounded-full bg-navy-950 text-white text-center text-sm font-bold"
              >
                View Cart ({cartCount})
              </Link>
              <a
                href={STORE_CONTACT.whatsappUrl}
                target="_blank"
                rel="noreferrer"
                className="w-full py-2.5 rounded-full bg-gold-500 text-white text-center text-sm font-bold"
              >
                WhatsApp {STORE_CONTACT.phone}
              </a>
            </div>
          </aside>
        </div>
      )}
    </>
  );
}
