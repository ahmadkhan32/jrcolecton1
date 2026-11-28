import React, { useState } from 'react';
import { Link, useLocation, useNavigate } from 'react-router-dom';
import {
  ChevronDown,
  Menu,
  Search,
  ShoppingBag,
  User,
  X,
} from 'lucide-react';
import { useStore } from '../context/StoreContext';

const ANNOUNCEMENTS = [
  'Your Identity, Our Design — Signature Khadar, Lelan & Dhank Collections Live Now',
  'Complimentary Nationwide Delivery on Orders Above PKR 5,000',
  'Stitched (XS–XL) & 3-Piece Unstitched Ensembles Available',
  '14-Day Easy Returns & Cash on Delivery Across Pakistan',
];

export const Navbar: React.FC = () => {
  const { navMenu, cartCount, setIsCartOpen } = useStore();
  const [mobileOpen, setMobileOpen] = useState(false);
  const [openDropdown, setOpenDropdown] = useState<string | null>(null);
  const [mobileExpanded, setMobileExpanded] = useState<Record<string, boolean>>({});
  const [searchOpen, setSearchOpen] = useState(false);
  const [searchQuery, setSearchQuery] = useState('');
  const location = useLocation();
  const navigate = useNavigate();

  const handleSearchSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    const trimmed = searchQuery.trim();
    setSearchOpen(false);
    navigate(trimmed ? `/shop/?q=${encodeURIComponent(trimmed)}` : '/shop/');
  };

  const toggleMobileSection = (label: string) => {
    setMobileExpanded((prev) => ({ ...prev, [label]: !prev[label] }));
  };

  return (
    <>
      {/* Top Announcement Marquee */}
      <div className="bg-plum-950 text-purple-100 py-2 overflow-hidden relative select-none">
        <div className="flex w-max animate-marquee">
          {[...ANNOUNCEMENTS, ...ANNOUNCEMENTS].map((msg, idx) => (
            <span
              key={idx}
              className="text-[11px] font-semibold uppercase tracking-[0.14em] whitespace-nowrap px-8 flex items-center gap-6"
            >
              {msg}
              <span className="text-gold-400">•</span>
            </span>
          ))}
        </div>
      </div>

      {/* Main Sticky Header */}
      <header className="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-stone-border">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 h-20 flex items-center justify-between gap-4">
          {/* Brand Logo */}
          <Link to="/" className="flex items-center gap-2.5 shrink-0 group">
            <img
              src="/logo.png"
              alt="JT Collections"
              className="h-10 xl:h-12 w-auto object-contain"
            />
            <div className="hidden sm:flex flex-col leading-none">
              <span className="font-display text-lg xl:text-xl font-bold tracking-[0.1em] text-plum-950 whitespace-nowrap">
                JT COLLECTIONS
              </span>
              <span className="hidden xl:block text-[9.5px] font-bold uppercase tracking-[0.18em] text-gold-600 mt-1 whitespace-nowrap">
                Your Identity, Our Design
              </span>
            </div>
          </Link>

          {/* Desktop Navigation with Dropdown Menus */}
          <nav className="hidden lg:flex items-center gap-0.5 min-w-0" aria-label="Main navigation">
            {navMenu.map((item) => {
              const hasChildren = Boolean(item.children && item.children.length > 0);
              const isActive =
                item.url === '/'
                  ? location.pathname === '/'
                  : location.pathname.startsWith(item.url.replace(/\/$/, ''));

              return (
                <div
                  key={item.label}
                  className="relative"
                  onMouseEnter={() => hasChildren && setOpenDropdown(item.label)}
                  onMouseLeave={() => hasChildren && setOpenDropdown(null)}
                >
                  <Link
                    to={item.url}
                    className={`inline-flex items-center gap-1 px-2 xl:px-2.5 py-2 rounded-lg text-[12.5px] xl:text-[13.5px] font-semibold transition-colors whitespace-nowrap ${
                      isActive
                        ? 'text-plum-700 bg-plum-50'
                        : 'text-slate-800 hover:text-plum-700 hover:bg-plum-50/60'
                    }`}
                  >
                    {item.label}
                    {hasChildren && <ChevronDown size={12} className="opacity-70" />}
                  </Link>

                  {hasChildren && openDropdown === item.label && (
                    <div className="absolute left-0 top-full pt-1.5 z-50">
                      <div className="w-52 bg-white border border-stone-border rounded-2xl shadow-xl p-2">
                        {item.children!.map((child) => (
                          <Link
                            key={child.label}
                            to={child.url}
                            onClick={() => setOpenDropdown(null)}
                            className="block px-3.5 py-2 rounded-xl text-[13.5px] font-medium text-slate-700 hover:bg-plum-50 hover:text-plum-700 transition-colors"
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
          </nav>

          {/* Utility Buttons */}
          <div className="flex items-center gap-2 shrink-0">
            <button
              type="button"
              onClick={() => setSearchOpen((v) => !v)}
              aria-label="Search catalog"
              className="w-9 h-9 rounded-full border border-stone-border flex items-center justify-center text-slate-700 hover:border-plum-600 hover:text-plum-700 transition-colors cursor-pointer"
            >
              <Search size={16} />
            </button>

            <Link
              to="/my-account/"
              aria-label="My Account"
              className="hidden sm:flex w-9 h-9 rounded-full border border-stone-border items-center justify-center text-slate-700 hover:border-plum-600 hover:text-plum-700 transition-colors"
            >
              <User size={16} />
            </Link>

            <button
              type="button"
              onClick={() => setIsCartOpen(true)}
              aria-label="Open shopping cart"
              className="inline-flex items-center gap-1.5 bg-plum-950 hover:bg-plum-700 text-white px-3.5 py-2 rounded-full text-xs font-bold tracking-wide transition-colors cursor-pointer"
            >
              <ShoppingBag size={15} />
              <span className="hidden xl:inline">Cart</span>
              <span className="bg-gold-500 text-white min-w-5 h-5 px-1.5 rounded-full inline-flex items-center justify-center text-[11px] font-extrabold">
                {cartCount}
              </span>
            </button>

            <button
              type="button"
              onClick={() => setMobileOpen(true)}
              aria-label="Open menu"
              className="lg:hidden w-10 h-10 rounded-xl border border-stone-border flex items-center justify-center text-slate-800 cursor-pointer"
            >
              <Menu size={20} />
            </button>
          </div>
        </div>

        {/* Search Drawer Bar */}
        {searchOpen && (
          <div className="border-t border-stone-border bg-ivory py-3.5 px-4">
            <form onSubmit={handleSearchSubmit} className="max-w-2xl mx-auto flex gap-2.5">
              <input
                type="search"
                value={searchQuery}
                onChange={(e) => setSearchQuery(e.target.value)}
                placeholder="Search Khadar, Lelan, Dhank suits or SKU..."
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

      {/* Mobile Navigation Drawer with Expandable Dropdowns */}
      {mobileOpen && (
        <div className="fixed inset-0 z-50 lg:hidden">
          <div
            className="absolute inset-0 bg-slate-950/55 backdrop-blur-xs"
            onClick={() => setMobileOpen(false)}
          />
          <aside className="absolute right-0 top-0 bottom-0 w-80 max-w-[88vw] bg-white shadow-2xl flex flex-col">
            <div className="flex items-center justify-between px-5 py-4 border-b border-stone-border">
              <span className="font-display text-xl font-bold tracking-widest text-plum-950">
                JT COLLECTIONS
              </span>
              <button
                type="button"
                onClick={() => setMobileOpen(false)}
                aria-label="Close mobile menu"
                className="p-1.5 rounded-lg hover:bg-ivory cursor-pointer"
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
                          onClick={() => toggleMobileSection(item.label)}
                          aria-expanded={isExpanded}
                          aria-label={`Toggle ${item.label} submenu`}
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
                        {item.children!.map((child) => (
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
                to="/my-account/"
                onClick={() => setMobileOpen(false)}
                className="w-full py-3 rounded-full border border-stone-border text-slate-800 text-center text-sm font-bold"
              >
                My Account
              </Link>
            </div>
          </aside>
        </div>
      )}
    </>
  );
};
