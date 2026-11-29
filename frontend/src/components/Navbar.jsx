import { useState } from 'react';
import { Link, useLocation, useNavigate } from 'react-router-dom';
import { ChevronDown, Menu, Phone, Search, ShoppingBag, X } from 'lucide-react';
import { useStore } from '../hooks/useStore';

export function Navbar() {
  const { navMenu, cartCount, setIsCartOpen } = useStore();
  const [mobileOpen, setMobileOpen] = useState(false);
  const [openDropdown, setOpenDropdown] = useState(null);
  const [mobileExpanded, setMobileExpanded] = useState({});
  const [searchOpen, setSearchOpen] = useState(false);
  const [searchQuery, setSearchQuery] = useState('');
  const location = useLocation();
  const navigate = useNavigate();

  const handleSearchSubmit = (e) => {
    e.preventDefault();
    const trimmed = searchQuery.trim();
    setSearchOpen(false);
    navigate(trimmed ? `/shop/?q=${encodeURIComponent(trimmed)}` : '/shop/');
  };

  return (
    <>
      <div className="bg-plum-950 text-purple-100 py-2 px-3 sm:px-4 text-center text-[10px] sm:text-[11px] font-semibold uppercase tracking-[0.12em] leading-snug">
        JT Collections &middot; Unstitched Winter Fabrics &middot; Nationwide Cash on Delivery
      </div>

      <header className="sticky top-0 z-40 bg-white/95 backdrop-blur-md [-webkit-backdrop-filter:blur(12px)] border-b border-stone-border shadow-xs">
        {/* Top Row: Left Utility / Mobile Toggle | Center JT Logo | Right Search & Cart */}
        <div className="max-w-7xl mx-auto px-3 sm:px-6 py-2.5 sm:py-3 grid grid-cols-3 items-center gap-2">
          {/* Left slot */}
          <div className="flex items-center gap-2">
            <button
              type="button"
              onClick={() => setMobileOpen(true)}
              aria-label="Open menu"
              className="lg:hidden w-10 h-10 rounded-xl border border-stone-border flex items-center justify-center text-slate-800 hover:border-plum-600 cursor-pointer"
            >
              <Menu size={20} />
            </button>
            <a
              href="https://wa.me/923001234567"
              target="_blank"
              rel="noreferrer"
              className="hidden lg:inline-flex items-center gap-2 text-xs font-semibold text-slate-600 hover:text-plum-700 transition-colors"
            >
              <Phone size={14} className="text-gold-600" />
              <span>Pakistan COD &middot; +92 300 1234567</span>
            </a>
          </div>

          {/* Center Slot: Proper Proportional JT Collections Logo */}
          <div className="flex justify-center">
            <Link
              to="/"
              className="inline-flex items-center justify-center py-0.5 rounded-xl focus:outline-none"
              aria-label="JT Collections Home"
            >
              <img
                src="/logo.png"
                alt="JT Collections — Your Identity, Our Design"
                className="h-14 sm:h-16 md:h-[80px] w-auto max-w-[230px] object-contain transition-transform duration-200 hover:scale-[1.02]"
              />
            </Link>
          </div>

          {/* Right Slot: Search & Cart */}
          <div className="flex items-center justify-end gap-2">
            <button
              type="button"
              onClick={() => setSearchOpen((v) => !v)}
              aria-label="Search unstitched suits"
              className="w-10 h-10 rounded-full border border-stone-border flex items-center justify-center text-slate-700 hover:border-plum-600 hover:text-plum-700 cursor-pointer"
            >
              <Search size={17} />
            </button>

            <button
              type="button"
              onClick={() => setIsCartOpen(true)}
              aria-label="Open shopping cart"
              className="inline-flex items-center gap-2 bg-plum-950 hover:bg-plum-700 text-white px-3.5 sm:px-4 py-2.5 rounded-full text-xs font-bold tracking-wide transition-colors cursor-pointer"
            >
              <ShoppingBag size={15} />
              <span className="hidden sm:inline">Cart</span>
              <span className="bg-gold-500 text-white min-w-5 h-5 px-1.5 rounded-full inline-flex items-center justify-center text-[11px] font-extrabold">
                {cartCount}
              </span>
            </button>
          </div>
        </div>

        {/* Dedicated Full-Width Navigation Menu Bar cleanly under Logo Header */}
        <nav
          className="hidden lg:block border-t border-stone-border/80 bg-ivory/75"
          aria-label="Main navigation"
        >
          <div className="max-w-7xl mx-auto px-6 flex items-center justify-center gap-1 xl:gap-2">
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
                    className={`inline-flex items-center gap-1 px-3.5 xl:px-4 py-3 text-[13px] font-bold uppercase tracking-[0.06em] border-b-2 transition-colors whitespace-nowrap ${
                      isActive
                        ? 'text-plum-800 border-gold-500'
                        : 'text-slate-700 border-transparent hover:text-plum-700 hover:border-plum-300'
                    }`}
                  >
                    {item.label}
                    {hasChildren && <ChevronDown size={13} className="opacity-70" />}
                  </Link>

                  {hasChildren && openDropdown === item.label && (
                    <div className="absolute left-0 top-full pt-0.5 z-50">
                      <div className="w-56 bg-white border border-stone-border rounded-2xl shadow-xl p-2">
                        {item.children.map((child) => (
                          <Link
                            key={child.label}
                            to={child.url}
                            onClick={() => setOpenDropdown(null)}
                            className="block px-3.5 py-2.5 rounded-xl text-[13.5px] font-medium text-slate-700 hover:bg-plum-50 hover:text-plum-700 transition-colors"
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
        </nav>

        {searchOpen && (
          <div className="border-t border-stone-border bg-ivory py-3.5 px-4">
            <form onSubmit={handleSearchSubmit} className="max-w-2xl mx-auto flex gap-2.5">
              <input
                type="search"
                value={searchQuery}
                onChange={(e) => setSearchQuery(e.target.value)}
                placeholder="Search by code (e.g. AP-1512, D-6739), Dhanak, Khaddar, Linen..."
                autoFocus
                className="flex-1 bg-white border border-stone-border rounded-full px-5 py-2.5 text-sm focus:outline-none focus:border-plum-600"
              />
              <button
                type="submit"
                className="bg-plum-950 hover:bg-plum-700 text-white px-6 py-2.5 rounded-full text-xs font-bold uppercase tracking-wider cursor-pointer"
              >
                Search
              </button>
            </form>
          </div>
        )}
      </header>

      {mobileOpen && (
        <div className="fixed inset-0 z-50 lg:hidden">
          <div
            className="absolute inset-0 bg-slate-950/55 backdrop-blur-xs"
            onClick={() => setMobileOpen(false)}
          />
          <aside className="absolute right-0 top-0 bottom-0 w-80 max-w-[88vw] bg-white shadow-2xl flex flex-col">
            <div className="flex items-center justify-between px-5 py-3.5 border-b border-stone-border">
              <Link to="/" onClick={() => setMobileOpen(false)} className="inline-flex items-center">
                <img src="/logo.png" alt="JT Collections" className="h-12 w-auto object-contain" />
              </Link>
              <button
                type="button"
                onClick={() => setMobileOpen(false)}
                aria-label="Close mobile menu"
                className="p-2 rounded-lg hover:bg-ivory cursor-pointer"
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
                        className="flex-1 py-2.5 px-2 font-semibold text-[15px] text-slate-800"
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
                      <div className="pl-4 pb-2 space-y-1 border-l-2 border-plum-100 ml-2">
                        {item.children.map((child) => (
                          <Link
                            key={child.label}
                            to={child.url}
                            onClick={() => setMobileOpen(false)}
                            className="block py-1.5 px-2 text-sm text-slate-600 hover:text-plum-700"
                          >
                            {child.label}
                          </Link>
                        ))}
                      </div>
                    )}
                  </div>
                );
              })}
            </nav>

            <div className="p-4 border-t border-stone-border grid gap-2.5">
              <Link
                to="/cart/"
                onClick={() => setMobileOpen(false)}
                className="w-full py-3 rounded-full bg-plum-950 text-white text-center text-sm font-bold"
              >
                View Cart ({cartCount})
              </Link>
              <Link
                to="/contact/"
                onClick={() => setMobileOpen(false)}
                className="w-full py-3 rounded-full border border-stone-border text-slate-800 text-center text-sm font-bold"
              >
                Contact / WhatsApp
              </Link>
            </div>
          </aside>
        </div>
      )}
    </>
  );
}
