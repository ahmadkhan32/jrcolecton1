import React, { useMemo, useState } from 'react';
import { Link, useSearchParams } from 'react-router-dom';
import { Search } from 'lucide-react';
import { Navbar } from '../components/Navbar';
import { Footer } from '../components/Footer';
import { CategoryCard } from '../components/CategoryCard';
import { ProductCard } from '../components/ProductCard';
import { useStore } from '../context/StoreContext';

export const ShopPage: React.FC = () => {
  const { categories, products } = useStore();
  const [searchParams, setSearchParams] = useSearchParams();

  const initialCat = searchParams.get('category') || '';
  const initialFilter = searchParams.get('filter') || '';
  const initialQuery = searchParams.get('q') || '';

  const [selectedCategory, setSelectedCategory] = useState(initialCat);
  const [selectedFilter, setSelectedFilter] = useState(initialFilter);
  const [searchTerm, setSearchTerm] = useState(initialQuery);
  const [sortBy, setSortBy] = useState<'featured' | 'price-asc' | 'price-desc'>('featured');
  const [inStockOnly, setInStockOnly] = useState(false);

  const filteredProducts = useMemo(() => {
    const q = searchTerm.trim().toLowerCase();
    const list = products.filter((p) => {
      if (selectedCategory && p.category_slug !== selectedCategory.toLowerCase()) return false;
      if (selectedFilter === 'new' && !p.is_new_arrival) return false;
      if (selectedFilter === 'bestseller' && !p.is_best_seller) return false;
      if (selectedFilter === 'offer' && !p.is_offer) return false;
      if (inStockOnly && !p.in_stock) return false;
      if (
        q &&
        !`${p.name} ${p.category} ${p.fabric} ${p.sku} ${p.description}`.toLowerCase().includes(q)
      ) {
        return false;
      }
      return true;
    });

    if (sortBy === 'price-asc') return [...list].sort((a, b) => a.price - b.price);
    if (sortBy === 'price-desc') return [...list].sort((a, b) => b.price - a.price);
    return list;
  }, [products, selectedCategory, selectedFilter, inStockOnly, searchTerm, sortBy]);

  const resetAll = () => {
    setSelectedCategory('');
    setSelectedFilter('');
    setSearchTerm('');
    setInStockOnly(false);
    setSortBy('featured');
    setSearchParams({});
  };

  return (
    <div className="flex flex-col min-h-screen bg-white">
      <Navbar />

      <main className="flex-1">
        {/* Page Header */}
        <section className="bg-ivory border-b border-stone-border py-12">
          <div className="max-w-7xl mx-auto px-4 sm:px-6">
            <nav className="text-xs text-slate-500 flex items-center gap-2 mb-3">
              <Link to="/" className="hover:text-plum-700">Home</Link>
              <span>/</span>
              <span className="text-slate-900 font-semibold">Shop</span>
            </nav>
            <h1 className="font-display text-4xl sm:text-5xl font-bold text-slate-900">
              Shop JT Collections
            </h1>
            <p className="text-slate-600 mt-2 max-w-2xl">
              Explore our complete fashion boutique across Khadar, Lelan, and Dhank collections.
            </p>
          </div>
        </section>

        {/* Three Primary Clothing Categories visible on Shop Page */}
        <section className="py-12 bg-ivory/60 border-b border-stone-border">
          <div className="max-w-7xl mx-auto px-4 sm:px-6">
            <div className="mb-7">
              <span className="text-[11px] font-extrabold uppercase tracking-[0.22em] text-plum-700 block mb-1">
                Primary Collections
              </span>
              <h2 className="font-display text-3xl font-bold text-slate-900">
                Khadar · Lelan · Dhank
              </h2>
            </div>
            <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
              {categories.map((cat) => (
                <CategoryCard key={cat.slug} category={cat} />
              ))}
            </div>
          </div>
        </section>

        {/* Filters & Product Grid */}
        <section className="py-12">
          <div className="max-w-7xl mx-auto px-4 sm:px-6">
            <div className="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-8 pb-6 border-b border-stone-border">
              {/* Filter Pills */}
              <div className="flex flex-wrap items-center gap-2">
                <button
                  type="button"
                  onClick={() => {
                    setSelectedCategory('');
                    setSelectedFilter('');
                  }}
                  className={`px-4 py-2 rounded-full text-xs font-bold border transition-colors cursor-pointer ${
                    !selectedCategory && !selectedFilter
                      ? 'bg-plum-950 text-white border-plum-950'
                      : 'bg-white text-slate-700 border-stone-border hover:border-plum-600'
                  }`}
                >
                  All Products
                </button>
                {categories.map((cat) => (
                  <button
                    key={cat.slug}
                    type="button"
                    onClick={() => setSelectedCategory(cat.slug)}
                    className={`px-4 py-2 rounded-full text-xs font-bold border transition-colors cursor-pointer ${
                      selectedCategory === cat.slug
                        ? 'bg-plum-950 text-white border-plum-950'
                        : 'bg-white text-slate-700 border-stone-border hover:border-plum-600'
                    }`}
                  >
                    {cat.name}
                  </button>
                ))}
                {[
                  { key: 'new', label: 'New Arrivals' },
                  { key: 'bestseller', label: 'Best Sellers' },
                  { key: 'offer', label: 'Product Offers' },
                ].map((f) => (
                  <button
                    key={f.key}
                    type="button"
                    onClick={() => setSelectedFilter(selectedFilter === f.key ? '' : f.key)}
                    className={`px-4 py-2 rounded-full text-xs font-bold border transition-colors cursor-pointer ${
                      selectedFilter === f.key
                        ? 'bg-gold-500 text-white border-gold-500'
                        : 'bg-white text-slate-700 border-stone-border hover:border-gold-500'
                    }`}
                  >
                    {f.label}
                  </button>
                ))}
              </div>

              {/* Search, Stock & Sort */}
              <div className="flex flex-wrap items-center gap-3">
                <div className="relative">
                  <Search size={15} className="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400" />
                  <input
                    type="search"
                    value={searchTerm}
                    onChange={(e) => setSearchTerm(e.target.value)}
                    placeholder="Search suits..."
                    className="pl-9 pr-4 py-2 text-xs rounded-full border border-stone-border bg-white focus:outline-none focus:border-plum-600"
                  />
                </div>

                <label className="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-700 cursor-pointer">
                  <input
                    type="checkbox"
                    checked={inStockOnly}
                    onChange={(e) => setInStockOnly(e.target.checked)}
                    className="rounded border-stone-border accent-plum-700"
                  />
                  In stock only
                </label>

                <select
                  value={sortBy}
                  onChange={(e) => setSortBy(e.target.value as 'featured' | 'price-asc' | 'price-desc')}
                  aria-label="Sort products"
                  className="text-xs font-semibold border border-stone-border rounded-full px-3.5 py-2 bg-white"
                >
                  <option value="featured">Sort: Featured</option>
                  <option value="price-asc">Price: Low to High</option>
                  <option value="price-desc">Price: High to Low</option>
                </select>
              </div>
            </div>

            {filteredProducts.length > 0 ? (
              <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                {filteredProducts.map((product) => (
                  <ProductCard key={product.id} product={product} />
                ))}
              </div>
            ) : (
              <div className="py-20 text-center bg-ivory rounded-3xl border border-dashed border-stone-border">
                <h3 className="font-display text-3xl font-bold text-slate-900 mb-2">
                  No matching garments
                </h3>
                <p className="text-sm text-slate-600 mb-6">
                  Adjust your filters or reset to browse all Khadar, Lelan, and Dhank suites.
                </p>
                <button
                  type="button"
                  onClick={resetAll}
                  className="bg-plum-950 text-white px-7 py-3 rounded-full text-xs font-bold uppercase tracking-wider cursor-pointer"
                >
                  Reset All Filters
                </button>
              </div>
            )}
          </div>
        </section>
      </main>

      <Footer />
    </div>
  );
};
