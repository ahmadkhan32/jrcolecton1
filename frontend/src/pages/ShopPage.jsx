import { useEffect, useMemo, useState } from 'react';
import { Link, useNavigate, useParams, useSearchParams } from 'react-router-dom';
import { Search } from 'lucide-react';
import { Navbar } from '../components/Navbar';
import { Footer } from '../components/Footer';
import { ProductCard } from '../components/ProductCard';
import { useStore } from '../hooks/useStore';

const SLUG_ALIAS = {
  dhank: 'dhanak',
  khadar: 'khaddar',
  lelan: 'linen',
};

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
  }, [products, selectedCategory, piecesFilter, searchTerm, sortBy]);

  const selectCategory = (slug) => {
    setSelectedCategory(slug);
    const qSuffix = searchTerm.trim() ? `?q=${encodeURIComponent(searchTerm.trim())}` : '';
    if (slug) {
      navigate(`/product-category/${slug}/${qSuffix}`);
    } else {
      navigate(`/shop/${qSuffix}`);
    }
  };

  return (
    <div className="flex flex-col min-h-screen bg-white">
      <Navbar />

      <main className="flex-1">
        <section className="bg-ivory border-b border-stone-border py-10 sm:py-12">
          <div className="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
              <nav className="text-xs text-slate-500 flex items-center gap-2 mb-2.5">
                <Link to="/" className="hover:text-plum-700">Home</Link>
                <span>/</span>
                <span className="text-slate-900 font-semibold">
                  {activeCategoryObj ? `${activeCategoryObj.name} Unstitched` : 'Shop Unstitched'}
                </span>
              </nav>
              <h1 className="font-display text-4xl sm:text-5xl font-bold text-slate-900">
                {activeCategoryObj ? `${activeCategoryObj.name} Collection` : 'All Unstitched Suits'}
              </h1>
              <p className="text-slate-600 mt-1.5 max-w-2xl text-sm sm:text-base">
                {activeCategoryObj
                  ? activeCategoryObj.description
                  : `Browse all ${products.length} unstitched embroidered 2-piece & 3-piece clothing designs from our collection.`}
              </p>
            </div>
            <div className="text-sm font-bold text-plum-950 bg-white border border-stone-border px-5 py-3 rounded-2xl w-fit">
              Showing {filteredProducts.length} Unstitched Suits
            </div>
          </div>
        </section>

        <section className="py-10">
          <div className="max-w-7xl mx-auto px-4 sm:px-6">
            <div className="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-8 pb-6 border-b border-stone-border">
              <div className="flex flex-wrap items-center gap-2">
                <button
                  type="button"
                  onClick={() => selectCategory('')}
                  className={`px-4 py-2 rounded-full text-xs font-bold border transition-colors cursor-pointer ${
                    !selectedCategory
                      ? 'bg-plum-950 text-white border-plum-950'
                      : 'bg-white text-slate-700 border-stone-border hover:border-plum-600'
                  }`}
                >
                  All ({products.length})
                </button>
                {categories.map((cat) => (
                  <button
                    key={cat.slug}
                    type="button"
                    onClick={() => selectCategory(cat.slug)}
                    className={`px-4 py-2 rounded-full text-xs font-bold border transition-colors cursor-pointer ${
                      selectedCategory === cat.slug
                        ? 'bg-plum-950 text-white border-plum-950'
                        : 'bg-white text-slate-700 border-stone-border hover:border-plum-600'
                    }`}
                  >
                    {cat.name} ({cat.product_count})
                  </button>
                ))}
                {['3-Piece Unstitched', '2-Piece Unstitched'].map((pc) => (
                  <button
                    key={pc}
                    type="button"
                    onClick={() => setPiecesFilter(piecesFilter === pc ? '' : pc)}
                    className={`px-3.5 py-2 rounded-full text-xs font-bold border transition-colors cursor-pointer ${
                      piecesFilter === pc
                        ? 'bg-gold-500 text-white border-gold-500'
                        : 'bg-white text-slate-700 border-stone-border hover:border-gold-500'
                    }`}
                  >
                    {pc.replace(' Unstitched', '')}
                  </button>
                ))}
              </div>

              <div className="flex flex-wrap items-center gap-3">
                <div className="relative">
                  <Search size={15} className="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400" />
                  <input
                    type="search"
                    value={searchTerm}
                    onChange={(e) => setSearchTerm(e.target.value)}
                    placeholder="Search code or color..."
                    className="pl-9 pr-4 py-2 text-xs rounded-full border border-stone-border bg-white focus:outline-none focus:border-plum-600"
                  />
                </div>

                <select
                  value={sortBy}
                  onChange={(e) => setSortBy(e.target.value)}
                  aria-label="Sort unstitched suits"
                  className="text-xs font-semibold border border-stone-border rounded-full px-3.5 py-2 bg-white"
                >
                  <option value="featured">Sort: Featured</option>
                  <option value="price-asc">Price: Low to High</option>
                  <option value="price-desc">Price: High to Low</option>
                </select>
              </div>
            </div>

            {filteredProducts.length > 0 ? (
              <div className="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
                {filteredProducts.map((product) => (
                  <ProductCard key={product.id} product={product} />
                ))}
              </div>
            ) : (
              <div className="py-16 text-center bg-ivory rounded-3xl border border-dashed border-stone-border">
                <h3 className="font-display text-3xl font-bold text-slate-900 mb-2">
                  No matching suits found
                </h3>
                <p className="text-sm text-slate-600 mb-6">
                  Clear filters to browse all unstitched collections.
                </p>
                <button
                  type="button"
                  onClick={() => {
                    selectCategory('');
                    setPiecesFilter('');
                    setSearchTerm('');
                  }}
                  className="bg-plum-950 text-white px-7 py-3 rounded-full text-xs font-bold uppercase tracking-wider cursor-pointer"
                >
                  Reset Filters
                </button>
              </div>
            )}
          </div>
        </section>
      </main>

      <Footer />
    </div>
  );
}
