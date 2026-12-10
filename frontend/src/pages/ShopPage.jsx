import { useEffect, useMemo, useState } from 'react';
import { Link, useNavigate, useParams, useSearchParams } from 'react-router-dom';
import { RotateCcw, Search, SlidersHorizontal } from 'lucide-react';
import { Navbar } from '../components/Navbar';
import { Footer } from '../components/Footer';
import { ProductCard } from '../components/ProductCard';
import { BotanicalCorner } from '../components/BrandOrnament';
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
  const { categories, products } = useStore();
  const { slug: routeCategorySlug } = useParams();
  const [searchParams] = useSearchParams();
  const navigate = useNavigate();

  const paramCat = (routeCategorySlug || searchParams.get('category') || '').toLowerCase();
  const normalizedParamCat = SLUG_ALIAS[paramCat] || paramCat;
  const paramQuery = searchParams.get('q') || '';

  const [selectedCategory, setSelectedCategory] = useState(normalizedParamCat);
  const [piecesFilter, setPiecesFilter] = useState('');
  const [searchTerm, setSearchTerm] = useState(paramQuery);
  const [sortBy, setSortBy] = useState('featured');
  const [maxPrice, setMaxPrice] = useState(10000);
  const [selectedColorToken, setSelectedColorToken] = useState('');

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
  };

  return (
    <div className="flex flex-col min-h-screen bg-white">
      <Navbar />

      <main className="flex-1">
        {/* Navy Banner Header matching Screenshot #2 */}
        <section className="relative overflow-hidden bg-navy-950 text-white py-10 sm:py-12 border-b border-gold-500/25">
          <BotanicalCorner position="top-left" dark />
          <BotanicalCorner position="top-right" dark />
          <div className="relative max-w-7xl mx-auto px-4 sm:px-6 text-center">
            <nav className="text-xs text-slate-300 flex items-center justify-center gap-2 mb-2.5">
              <Link to="/" className="hover:text-gold-400">Home</Link>
              <span>/</span>
              <span className="text-gold-300 font-semibold">
                {activeCategoryObj ? `${activeCategoryObj.name} Collection` : 'Shop Collections'}
              </span>
            </nav>
            <h1 className="font-display text-4xl sm:text-5xl font-bold text-white">
              {activeCategoryObj ? `${activeCategoryObj.name} Collection` : 'Our Collections'}
            </h1>
            <p className="text-slate-300 mt-2 max-w-2xl mx-auto text-sm sm:text-base">
              {activeCategoryObj
                ? activeCategoryObj.description
                : `Discover all ${products.length} unstitched embroidered 2-piece & 3-piece clothing styles across Pakistan.`}
            </p>
          </div>
        </section>

        <section className="py-10 bg-ivory-soft">
          <div className="max-w-7xl mx-auto px-4 sm:px-6 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            {/* LEFT FILTER SIDEBAR */}
            <aside className="lg:col-span-3 bg-white border border-stone-border rounded-2xl p-5 space-y-6 lg:sticky lg:top-28">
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
                      onClick={() => setPiecesFilter(pc)}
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
                  onChange={(e) => setMaxPrice(Number(e.target.value))}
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
                        onClick={() =>
                          setSelectedColorToken(active ? '' : clr.token)
                        }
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
            <div className="lg:col-span-9">
              <div className="bg-white border border-stone-border rounded-2xl p-4 mb-6 flex flex-wrap items-center justify-between gap-4">
                <p className="text-sm font-semibold text-navy-950">
                  Showing <span className="font-extrabold">{filteredProducts.length}</span> of{' '}
                  {products.length} unstitched suits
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
                      onChange={(e) => setSearchTerm(e.target.value)}
                      placeholder="Code or name..."
                      className="pl-8 pr-3 py-2 text-xs rounded-lg border border-stone-border bg-ivory-soft focus:outline-none focus:border-gold-500"
                    />
                  </div>

                  <select
                    value={sortBy}
                    onChange={(e) => setSortBy(e.target.value)}
                    aria-label="Sort unstitched suits"
                    className="text-xs font-semibold border border-stone-border rounded-lg px-3 py-2 bg-white text-navy-950"
                  >
                    <option value="featured">Default sorting</option>
                    <option value="price-asc">Price: Low to High</option>
                    <option value="price-desc">Price: High to Low</option>
                  </select>
                </div>
              </div>

              {filteredProducts.length > 0 ? (
                <div className="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-5">
                  {filteredProducts.map((product) => (
                    <ProductCard key={product.id} product={product} />
                  ))}
                </div>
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
