import { useState } from 'react';
import { Link, useLocation } from 'react-router-dom';
import { ChevronDown, Truck, X } from 'lucide-react';
import { useStore } from '../hooks/useStore';
import { STORE_CONTACT } from '../data/editorial';

export function Navigation({ mobileOpen, onCloseMobile }) {
  const { navMenu, cartCount, wishlistCount } = useStore();
  const [openDropdown, setOpenDropdown] = useState(null);
  const [mobileExpanded, setMobileExpanded] = useState({});
  const location = useLocation();

  const normPath = location.pathname.replace(/\/+$/, '') || '/';

  return (
    <>
      {/* Dedicated Dark Navy Navigation Menu Bar — Centered Desktop Menu via 3-Column Grid */}
      <nav
        className="hidden lg:block bg-navy-950 text-white border-t border-white/10"
        aria-label="Main navigation"
      >
        <div className="max-w-7xl mx-auto px-4 xl:px-6 grid grid-cols-[minmax(108px,1fr)_auto_minmax(108px,1fr)] items-center gap-2">
          <div aria-hidden="true" />

          <div className="flex items-center justify-center gap-0.5 xl:gap-1.5">
            {navMenu.map((item) => {
              const hasChildren = Boolean(item.children && item.children.length > 0);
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
                    aria-haspopup={hasChildren ? 'true' : undefined}
                    aria-expanded={hasChildren ? openDropdown === item.label : undefined}
                    className={`inline-flex items-center gap-1 px-2.5 xl:px-3.5 py-3 text-[12.5px] xl:text-[13px] font-semibold tracking-wide whitespace-nowrap transition-colors ${
                      isActive
                        ? 'bg-gold-500 text-navy-950 font-bold'
                        : 'text-slate-100 hover:text-gold-400'
                    }`}
                  >
                    {item.label}
                    {hasChildren && <ChevronDown size={13} className="opacity-80 shrink-0" />}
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

          <div className="flex justify-end">
            <Link
              to="/track-order/"
              className={`inline-flex items-center gap-1.5 text-xs font-semibold tracking-wide px-3 py-1.5 rounded-md border whitespace-nowrap transition-colors ${
                location.pathname.startsWith('/track-order')
                  ? 'border-gold-500 text-gold-400 bg-white/10'
                  : 'border-white/20 text-gold-300 hover:border-gold-400 hover:text-white'
              }`}
            >
              <Truck size={14} />
              Track Order
            </Link>
          </div>
        </div>
      </nav>

      {/* Mobile & Tablet Navigation Drawer */}
      {mobileOpen && (
        <div className="fixed inset-0 z-50 lg:hidden">
          <div
            className="absolute inset-0 bg-navy-950/60 backdrop-blur-xs"
            onClick={onCloseMobile}
          />
          <aside className="absolute right-0 top-0 bottom-0 w-80 max-w-[88vw] bg-white shadow-2xl flex flex-col">
            <div className="flex items-center justify-between px-4 py-3 bg-navy-950 text-white">
              <Link to="/" onClick={onCloseMobile} className="inline-flex items-center" aria-label="JT Collections Home">
                <img
                  src="/logo.png"
                  alt="JT Collections"
                  className="h-9 w-auto max-w-[165px] object-contain bg-white rounded-lg px-2 py-1 shadow-xs"
                />
              </Link>
              <button
                type="button"
                onClick={onCloseMobile}
                aria-label="Close mobile menu"
                className="p-2 rounded-lg hover:bg-white/10 cursor-pointer"
              >
                <X size={20} />
              </button>
            </div>

            <nav className="flex-1 overflow-y-auto px-4 py-4 space-y-1" aria-label="Mobile menu">
              {navMenu.map((item) => {
                const hasChildren = Boolean(item.children && item.children.length > 0);
                const isExpanded = Boolean(mobileExpanded[item.label]);

                return (
                  <div key={item.label} className="border-b border-stone-border/60 pb-1">
                    <div className="flex items-center justify-between">
                      <Link
                        to={item.url}
                        onClick={onCloseMobile}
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
                          aria-label={`Expand ${item.label} submenu`}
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
                            onClick={onCloseMobile}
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
                  onClick={onCloseMobile}
                  className="block py-2 px-2 text-sm font-semibold text-navy-950"
                >
                  Track Your Order
                </Link>
                <Link
                  to="/wishlist/"
                  onClick={onCloseMobile}
                  className="block py-2 px-2 text-sm font-semibold text-navy-950"
                >
                  My Wishlist ({wishlistCount})
                </Link>
                <Link
                  to="/my-account/"
                  onClick={onCloseMobile}
                  className="block py-2 px-2 text-sm font-semibold text-navy-950"
                >
                  My Account
                </Link>
              </div>
            </nav>

            <div className="p-4 border-t border-stone-border bg-ivory grid gap-2.5">
              <Link
                to="/cart/"
                onClick={onCloseMobile}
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
