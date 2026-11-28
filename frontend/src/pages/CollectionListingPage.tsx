import React from 'react';
import { Link } from 'react-router-dom';
import { Navbar } from '../components/Navbar';
import { Footer } from '../components/Footer';
import { ProductCard } from '../components/ProductCard';
import { useStore } from '../context/StoreContext';

export const CollectionListingPage: React.FC<{ mode: 'new-arrivals' | 'best-sellers' }> = ({
  mode,
}) => {
  const { products } = useStore();

  const isNew = mode === 'new-arrivals';
  const list = products.filter((p) => (isNew ? p.is_new_arrival : p.is_best_seller));

  return (
    <div className="flex flex-col min-h-screen bg-white">
      <Navbar />
      <main className="flex-1">
        <section className="bg-ivory border-b border-stone-border py-12">
          <div className="max-w-7xl mx-auto px-4 sm:px-6">
            <nav className="text-xs text-slate-500 flex items-center gap-2 mb-3">
              <Link to="/" className="hover:text-plum-700">Home</Link>
              <span>/</span>
              <span className="text-slate-900 font-semibold">
                {isNew ? 'New Arrivals' : 'Best Sellers'}
              </span>
            </nav>
            <h1 className="font-display text-4xl sm:text-5xl font-bold text-slate-900">
              {isNew ? 'New Arrivals' : 'Best Sellers'}
            </h1>
            <p className="text-slate-600 mt-2 max-w-xl">
              {isNew
                ? 'Fresh seasonal Khadar, Lelan, and Dhank suites designed for modern elegance.'
                : 'Most-loved three-piece luxury ensembles chosen by our returning clients.'}
            </p>
          </div>
        </section>

        <section className="py-14">
          <div className="max-w-7xl mx-auto px-4 sm:px-6">
            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
              {list.map((product) => (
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
