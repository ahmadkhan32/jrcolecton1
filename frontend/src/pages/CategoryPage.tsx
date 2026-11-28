import React from 'react';
import { Link, useParams } from 'react-router-dom';
import { Navbar } from '../components/Navbar';
import { Footer } from '../components/Footer';
import { ProductCard } from '../components/ProductCard';
import { useStore } from '../context/StoreContext';

export const CategoryPage: React.FC = () => {
  const { slug } = useParams<{ slug: string }>();
  const { categories, products } = useStore();

  const normalizedSlug = (slug || 'khadar').toLowerCase();
  const activeCategory =
    categories.find((c) => c.slug === normalizedSlug) || categories[0];

  const categoryProducts = products.filter(
    (p) => p.category_slug === activeCategory.slug
  );

  return (
    <div className="flex flex-col min-h-screen bg-white">
      <Navbar />

      <main className="flex-1">
        {/* Category Hero Banner */}
        <section className="bg-ivory border-b border-stone-border py-12 sm:py-16">
          <div className="max-w-7xl mx-auto px-4 sm:px-6 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div className="lg:col-span-7">
              <nav className="text-xs text-slate-500 flex items-center gap-2 mb-3">
                <Link to="/" className="hover:text-plum-700">Home</Link>
                <span>/</span>
                <Link to="/shop/" className="hover:text-plum-700">Shop</Link>
                <span>/</span>
                <span className="text-slate-900 font-semibold">{activeCategory.name}</span>
              </nav>
              <span className="text-[11px] font-extrabold uppercase tracking-[0.22em] text-gold-600 block mb-2">
                {activeCategory.fabric}
              </span>
              <h1 className="font-display text-4xl sm:text-5xl font-bold text-slate-900 mb-4">
                {activeCategory.name} Collection
              </h1>
              <p className="text-slate-600 text-base leading-relaxed max-w-xl mb-6">
                {activeCategory.description}
              </p>

              {/* Category Switcher */}
              <div className="flex flex-wrap gap-2">
                {categories.map((cat) => (
                  <Link
                    key={cat.slug}
                    to={cat.category_url}
                    className={`px-4 py-2 rounded-full text-xs font-bold border transition-colors ${
                      cat.slug === activeCategory.slug
                        ? 'bg-plum-950 text-white border-plum-950'
                        : 'bg-white text-slate-700 border-stone-border hover:border-plum-600'
                    }`}
                  >
                    {cat.name} ({cat.product_count})
                  </Link>
                ))}
              </div>
            </div>

            <div className="lg:col-span-5">
              <img
                src={activeCategory.image_url}
                alt={`${activeCategory.name} Category`}
                className="w-full rounded-2xl aspect-[4/3] object-cover shadow-lg border border-stone-border"
              />
            </div>
          </div>
        </section>

        {/* Product Listing */}
        <section className="py-14">
          <div className="max-w-7xl mx-auto px-4 sm:px-6">
            <div className="flex items-center justify-between mb-8">
              <h2 className="font-display text-3xl font-bold text-slate-900">
                {activeCategory.name} Suits &amp; Ensembles
              </h2>
              <span className="text-sm text-slate-500 font-semibold">
                {categoryProducts.length} Products
              </span>
            </div>

            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
              {categoryProducts.map((product) => (
                <ProductCard key={product.id} product={product} />
              ))}
            </div>
          </div>
        </section>
      </main>

      <Footer />
    </div>
  );
};
