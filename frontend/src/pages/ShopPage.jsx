import { useEffect, useMemo, useRef, useState } from 'react';
import { Link, useNavigate, useParams, useSearchParams } from 'react-router-dom';
import { ChevronLeft, ChevronRight, RotateCcw, Search, SlidersHorizontal } from 'lucide-react';
import { Navbar } from '../components/Navbar';
import { Footer } from '../components/Footer';
import { ProductCard } from '../components/ProductCard';
import { PageBanner } from '../components/BrandOrnament';
import { useStore } from '../hooks/useStore';

const SLUG_ALIAS = {
  dhank: 'dhanak',
  khadar: 'khaddar',
  lelan: 'linen',
};

const COLOR_FILTERS = [
  { label: 'Black', token: 'black', hex: '#111827' },
  { label: 'Ivory', token: 'ivory', hex: '#F3EAD8' },
  { label: 'Maroon', token: 'maroon', hex: '#7F1D1D' },
  { label: 'Navy', token: 'navy', hex: '#0F2942' },
  { label: 'Emerald', token: 'emerald', hex: '#065F46' },
  { label: 'Peach / Coral', token: 'peach', hex: '#E89575' },
  { label: 'Olive', token: 'olive', hex: '#556B2F' },
  { label: 'Plum', token: 'plum', hex: '#581C87' },
];

export function ShopPage() {
  const { categories, products, getPageMedia } = useStore();
  const { slug: routeCategorySlug } = useParams();
  const [searchParams, setSearchParams] = useSearchParams();
  const navigate = useNavigate();
  const gridTopRef = useRef(null);

  const paramCat = (routeCategorySlug || searchParams.get('category') || '').toLowerCase();
  const normalizedParamCat = SLUG_ALIAS[paramCat] || paramCat;
  const paramQuery = searchParams.get('q') || '';
  const urlPage = Math.max(1, parseInt(searchParams.get('page') || '1', 10) || 1);

  const [isMobile, setIsMobile] = useState(() =>
    typeof window !== 'undefined' ? window.matchMedia('(max-width: 767px)').matches : false
  );
  const [selectedCategory, setSelectedCategory] = useState(normalizedParamCat);
  const [piecesFilter, setPiecesFilter] = useState('');
  const [searchTerm, setSearchTerm] = useState(paramQuery);
  const [sortBy, setSortBy] = useState('featured');
  const [maxPrice, setMaxPrice] = useState(10000);
  const [selectedColorToken, setSelectedColorToken] = useState('');
  const [mobileFiltersOpen, setMobileFiltersOpen] = useState(false);

  useEffect(() => {
    if (typeof window === 'undefined') return undefined;
    const mq = window.matchMedia('(max-width: 767px)');
    const onChange = (e) => setIsMobile(e.matches);
    mq.addEventListener('change', onChange);
    return () => mq.removeEventListener('change', onChange);
  }, []);

  useEffect(() => {
    setSelectedCategory(normalizedParamCat);
  }, [normalizedParamCat]);

  useEffect(() => {
    setSearchTerm(paramQuery);
  }, [paramQuery]);

  const activeCategoryObj = categories.find((c) => c.slug === selectedCategory) || null;

  const filteredProducts = useMemo(() => {
    const q = searchTerm.trim().toLowerCase();
    const list = products.filter((p) => {
      if (selectedCategory && p.category_slug !== selectedCategory) return false;
      if (piecesFilter && p.pieces !== piecesFilter) return false;
      if (p.price !== null && p.price > maxPrice) return false;
      if (selectedColorToken) {
        const colorsJoined = `${(p.colors || []).join(' ')} ${p.name}`.toLowerCase();
        if (!colorsJoined.includes(selectedColorToken)) return false;
      }
      if (
        q &&
        !`${p.name} ${p.code} ${p.category} ${p.fabric} ${(p.colors || []).join(' ')} ${p.description}`
          .toLowerCase()
          .includes(q)
      ) {
        return false;
      }
      return true;
    });

    if (sortBy === 'price-asc') {
      return [...list].sort((a, b) => (a.price ?? 999999) - (b.price ?? 999999));
    }
    if (sortBy === 'price-desc') {
      return [...list].sort((a, b) => (b.price ?? 0) - (a.price ?? 0));
    }
    return list;
  }, [products, selectedCategory, piecesFilter, searchTerm, sortBy, maxPrice, selectedColorToken]);

  const clearPageParam = () => {
    if (searchParams.has('page')) {
      const next = new URLSearchParams(searchParams);
      next.delete('page');
      setSearchParams(next, { replace: true });
    }
  };

  const perPage = isMobile ? 6 : filteredProducts.length || 6;
  const totalPages = Math.max(1, Math.ceil(filteredProducts.length / perPage));
  const currentPage = Math.min(urlPage, totalPages);

  const paginatedProducts = useMemo(() => {
    if (!isMobile) return filteredProducts;
    const start = (currentPage - 1) * 6;
    return filteredProducts.slice(start, start + 6);
  }, [isMobile, filteredProducts, currentPage]);

  const startItem = filteredProducts.length === 0 ? 0 : (currentPage - 1) * perPage + 1;
  const endItem = Math.min(filteredProducts.length, startItem + paginatedProducts.length - 1);

  const pageNumbers = useMemo(() => {
    if (totalPages <= 5) {
      return Array.from({ length: totalPages }, (_, i) => i + 1);
    }
    const items = [1];
    const start = Math.max(2, currentPage - 1);
    const end = Math.min(totalPages - 1, currentPage + 1);
    if (start > 2) items.push('ellipsis-left');
    for (let i = start; i <= end; i += 1) items.push(i);
    if (end < totalPages - 1) items.push('ellipsis-right');
    items.push(totalPages);
    return items;
  }, [currentPage, totalPages]);

  const goToPage = (nextPage) => {
    const safePage = Math.max(1, Math.min(totalPages, nextPage));
    const next = new URLSearchParams(searchParams);
    if (safePage <= 1) {
      next.delete('page');
    } else {
      next.set('page', String(safePage));
    }
    setSearchParams(next);
    if (gridTopRef.current) {
      gridTopRef.current.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  };

  const selectCategory = (slug) => {
    setSelectedCategory(slug);
    const qSuffix = searchTerm.trim() ? `?q=${encodeURIComponent(searchTerm.trim())}` : '';
    if (slug) {
      navigate(`/product-category/${slug}/${qSuffix}`);
    } else {
      navigate(`/shop/${qSuffix}`);
    }
  };

  const resetAllFilters = () => {
    selectCategory('');
    setPiecesFilter('');
    setSearchTerm('');
    setMaxPrice(10000);
    setSelectedColorToken('');
    setSortBy('featured');
    clearPageParam();
  };

  return (
    <div className="flex flex-col min-h-screen bg-white">
      <Navbar />

      <main className="flex-1">
        {/* Banner Header synced dynamically with WordPress Page Media */}
        <PageBanner
          darkDefault
          pageMedia={getPageMedia(selectedCategory || 'shop')}
          title={activeCategoryObj ? `${activeCategoryObj.name} Collection` : 'Our Collections'}
          subtitle={
            activeCategoryObj
              ? activeCategoryObj.description
              : `Discover all ${products.length} unstitched embroidered 2-piece & 3-piece clothing styles across Pakistan.`
          }
        >
          <nav className="text-xs text-slate-300 flex items-center justify-center gap-2 mb-2.5">
            <Link to="/" className="hover:text-gold-400">Home</Link>
            <span>/</span>
            <span className="text-gold-300 font-semibold">
              {activeCategoryObj ? `${activeCategoryObj.name} Collection` : 'Shop Collections'}
            </span>
          </nav>
        </PageBanner>

        <section className="py-7 sm:py-10 bg-ivory-soft">
          <div className="max-w-7xl mx-auto px-3 sm:px-6 grid grid-cols-1 lg:grid-cols-12 gap-5 lg:gap-8 items-start">
            {/* Mobile Compact Filter Toggle */}
            <div className="lg:hidden flex items-center justify-between gap-3 bg-white border border-stone-border rounded-xl px-4 py-3">
              <button
                type="button"
                onClick={() => setMobileFiltersOpen((prev) => !prev)}
                aria-expanded={mobileFiltersOpen}
                className="inline-flex items-center gap-2 font-display text-base font-bold text-navy-950 cursor-pointer"
              >
                <SlidersHorizontal size={16} className="text-gold-600" />
                {mobileFiltersOpen ? 'Hide Filters' : 'Filter Suits (Category, Cut, Price, Color)'}
              </button>
              <button
                type="button"
                onClick={resetAllFilters}
                className="inline-flex items-center gap-1 text-xs font-semibold text-gold-600 hover:underline cursor-pointer shrink-0"
              >
                <RotateCcw size={12} /> Reset
              </button>
            </div>

            {/* LEFT FILTER SIDEBAR */}
            <aside
              className={`${
                mobileFiltersOpen ? 'block' : 'hidden'
              } lg:block lg:col-span-3 bg-white border border-stone-border rounded-2xl p-5 space-y-6 lg:sticky lg:top-28`}
            >
              <div className="flex items-center justify-between pb-3 border-b border-stone-border">
                <span className="inline-flex items-center gap-2 font-display text-xl font-bold text-navy-950">
                  <SlidersHorizontal size={17} className="text-gold-600" />
                  Filters
                </span>
                <button
                  type="button"
                  onClick={resetAllFilters}
                  className="inline-flex items-center gap-1 text-xs font-semibold text-gold-600 hover:underline cursor-pointer"
                >
                  <RotateCcw size={12} /> Reset
                </button>
              </div>

              {/* Categories */}
              <div>
                <h2 className="font-display text-lg font-bold text-navy-950 mb-3">Categories</h2>
                <ul className="space-y-1.5 text-sm">
                  <li>
                    <button
                      type="button"
                      onClick={() => selectCategory('')}
                      className={`w-full flex items-center justify-between px-3 py-2 rounded-lg text-left transition-colors cursor-pointer ${
                        !selectedCategory
                          ? 'bg-navy-950 text-white font-bold'
                          : 'text-slate-700 hover:bg-ivory'
                      }`}
                    >
                      <span>All Unstitched</span>
                      <span className="text-xs opacity-80">({products.length})</span>
                    </button>
                  </li>
                  {categories.map((cat) => (
                    <li key={cat.slug}>
                      <button
                        type="button"
                        onClick={() => selectCategory(cat.slug)}
                        className={`w-full flex items-center justify-between px-3 py-2 rounded-lg text-left transition-colors cursor-pointer ${
                          selectedCategory === cat.slug
                            ? 'bg-navy-950 text-white font-bold'
                            : 'text-slate-700 hover:bg-ivory'
                        }`}
                      >
                        <span>{cat.name}</span>
                        <span className="text-xs opacity-80">({cat.product_count})</span>
                      </button>
                    </li>
                  ))}
                </ul>
              </div>

              {/* Pieces Filter */}
              <div>
                <h2 className="font-display text-lg font-bold text-navy-950 mb-3">Suit Cut</h2>
                <div className="flex flex-wrap gap-2">
                  {['', '3-Piece Unstitched', '2-Piece Unstitched'].map((pc) => (
                    <button
                      key={pc || 'all'}
                      type="button"
                      onClick={() => {
                        setPiecesFilter(pc);
                        clearPageParam();
                      }}
                      className={`px-3 py-1.5 rounded-lg text-xs font-semibold border cursor-pointer transition-colors ${
                        piecesFilter === pc
                          ? 'bg-gold-500 text-white border-gold-500'
                          : 'bg-ivory-soft text-slate-700 border-stone-border hover:border-gold-500'
                      }`}
                    >
                      {pc ? pc.replace(' Unstitched', '') : 'All Cuts'}
                    </button>
                  ))}
                </div>
              </div>

              {/* Filter by Price */}
              <div>
                <div className="flex items-center justify-between mb-2">
                  <h2 className="font-display text-lg font-bold text-navy-950">Filter by Price</h2>
                  <span className="text-xs font-bold text-gold-600">
                    Up to Rs. {maxPrice.toLocaleString('en-PK')}
                  </span>
                </div>
                <input
                  type="range"
                  min="3000"
                  max="10000"
                  step="500"
                  value={maxPrice}
                  onChange={(e) => {
                    setMaxPrice(Number(e.target.value));
                    clearPageParam();
                  }}
                  aria-label="Maximum PKR price"
                  className="w-full accent-[#C99A45] cursor-pointer"
                />
                <div className="flex justify-between text-[11px] text-slate-500 mt-1">
                  <span>Rs. 3,000</span>
                  <span>Rs. 10,000</span>
                </div>
              </div>

              {/* Filter by Color */}
              <div>
                <h2 className="font-display text-lg font-bold text-navy-950 mb-3">Color</h2>
                <div className="flex flex-wrap gap-2">
                  {COLOR_FILTERS.map((clr) => {
                    const active = selectedColorToken === clr.token;
                    return (
                      <button
                        key={clr.token}
                        type="button"
                        onClick={() => {
                          setSelectedColorToken(active ? '' : clr.token);
                          clearPageParam();
                        }}
                        title={clr.label}
                        className={`w-7 h-7 rounded-full border-2 transition-transform cursor-pointer ${
                          active
                            ? 'scale-110 border-gold-500 ring-2 ring-gold-300'
                            : 'border-stone-border hover:scale-105'
                        }`}
                        style={{ backgroundColor: clr.hex }}
                        aria-label={`Filter by ${clr.label}`}
                      />
                    );
                  })}
                </div>
              </div>
            </aside>

            {/* RIGHT MAIN PRODUCT GRID */}
            <div ref={gridTopRef} className="lg:col-span-9 scroll-mt-24">
              <div className="bg-white border border-stone-border rounded-2xl p-4 mb-6 flex flex-wrap items-center justify-between gap-4">
                <p className="text-sm font-semibold text-navy-950">
                  Showing{' '}
                  <span className="font-extrabold">
                    {isMobile && filteredProducts.length > 0
                      ? `${startItem}–${endItem} of ${filteredProducts.length}`
                      : filteredProducts.length}
                  </span>{' '}
                  of {products.length} unstitched suits
                </p>

                <div className="flex flex-wrap items-center gap-3">
                  <div className="relative">
                    <Search
                      size={14}
                      className="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"
                    />
                    <input
                      type="search"
                      value={searchTerm}
                      onChange={(e) => {
                        setSearchTerm(e.target.value);
                        clearPageParam();
                      }}
                      placeholder="Code or name..."
                      className="pl-8 pr-3 py-2 text-xs rounded-lg border border-stone-border bg-ivory-soft focus:outline-none focus:border-gold-500"
                    />
                  </div>

                  <select
                    value={sortBy}
                    onChange={(e) => {
                      setSortBy(e.target.value);
                      clearPageParam();
                    }}
                    aria-label="Sort unstitched suits"
                    className="text-xs font-semibold border border-stone-border rounded-lg px-3 py-2 bg-white text-navy-950"
                  >
                    <option value="featured">Default sorting</option>
                    <option value="price-asc">Price: Low to High</option>
                    <option value="price-desc">Price: High to Low</option>
                  </select>
                </div>
              </div>

              {paginatedProducts.length > 0 ? (
                <>
                  <div className="grid grid-cols-2 md:grid-cols-3 gap-2.5 sm:gap-4 lg:gap-5">
                    {paginatedProducts.map((product) => (
                      <ProductCard key={product.id} product={product} />
                    ))}
                  </div>

                  {/* Mobile 6-Per-Page Pagination (3 rows x 2 cards) */}
                  {isMobile && totalPages > 1 && (
                    <nav
                      aria-label="Mobile product pagination"
                      className="mt-7 pt-5 border-t border-stone-border flex flex-col items-center gap-3"
                    >
                      <p className="text-xs text-slate-600">
                        Page <strong className="text-navy-950">{currentPage}</strong> of{' '}
                        <strong className="text-navy-950">{totalPages}</strong> &middot; Showing{' '}
                        {startItem}&ndash;{endItem} of {filteredProducts.length} suits
                      </p>

                      <div className="flex flex-wrap items-center justify-center gap-1.5">
                        <button
                          type="button"
                          onClick={() => goToPage(currentPage - 1)}
                          disabled={currentPage <= 1}
                          aria-label="Previous page"
                          className={`inline-flex items-center gap-1 px-3 h-9 rounded-lg border text-xs font-bold transition-colors ${
                            currentPage <= 1
                              ? 'border-stone-border/60 text-slate-400 bg-slate-50 cursor-not-allowed'
                              : 'border-stone-border bg-white text-navy-950 hover:border-gold-500 hover:text-gold-600 cursor-pointer'
                          }`}
                        >
                          <ChevronLeft size={14} /> Prev
                        </button>

                        {pageNumbers.map((item) =>
                          typeof item === 'string' ? (
                            <span
                              key={item}
                              className="px-1.5 text-slate-400 font-bold text-xs"
                              aria-hidden="true"
                            >
                              ...
                            </span>
                          ) : (
                            <button
                              key={item}
                              type="button"
                              onClick={() => goToPage(item)}
                              aria-current={item === currentPage ? 'page' : undefined}
                              className={`min-w-9 h-9 px-2.5 rounded-lg border text-xs font-bold transition-colors cursor-pointer ${
                                item === currentPage
                                  ? 'bg-navy-950 border-navy-950 text-gold-400'
                                  : 'bg-white border-stone-border text-navy-950 hover:border-gold-500 hover:text-gold-600'
                              }`}
                            >
                              {item}
                            </button>
                          )
                        )}

                        <button
                          type="button"
                          onClick={() => goToPage(currentPage + 1)}
                          disabled={currentPage >= totalPages}
                          aria-label="Next page"
                          className={`inline-flex items-center gap-1 px-3 h-9 rounded-lg border text-xs font-bold transition-colors ${
                            currentPage >= totalPages
                              ? 'border-stone-border/60 text-slate-400 bg-slate-50 cursor-not-allowed'
                              : 'border-stone-border bg-white text-navy-950 hover:border-gold-500 hover:text-gold-600 cursor-pointer'
                          }`}
                        >
                          Next <ChevronRight size={14} />
                        </button>
                      </div>
                    </nav>
                  )}
                </>
              ) : (
                <div className="py-16 text-center bg-white rounded-2xl border border-dashed border-stone-border">
                  <h3 className="font-display text-3xl font-bold text-navy-950 mb-2">
                    No matching suits found
                  </h3>
                  <p className="text-sm text-slate-600 mb-6">
                    Reset filters to browse all unstitched Dhanak, Khaddar, Linen &amp; Karandi designs.
                  </p>
                  <button
                    type="button"
                    onClick={resetAllFilters}
                    className="bg-navy-950 text-white px-7 py-3 rounded-lg text-xs font-bold uppercase tracking-wider cursor-pointer"
                  >
                    Reset Filters
                  </button>
                </div>
              )}
            </div>
          </div>
        </section>
      </main>

      <Footer />
    </div>
  );
}
