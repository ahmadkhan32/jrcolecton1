import React from 'react';
import { Link } from 'react-router-dom';
import { Heart, Package, User } from 'lucide-react';
import { Navbar } from '../components/Navbar';
import { Footer } from '../components/Footer';
import { ProductCard } from '../components/ProductCard';
import { useStore } from '../context/StoreContext';
import { formatPKR } from '../data/catalog';

export const MyAccountPage: React.FC = () => {
  const { orders, wishlist, products } = useStore();
  const savedProducts = products.filter((p) => wishlist.includes(p.id));

  return (
    <div className="flex flex-col min-h-screen bg-white">
      <Navbar />
      <main className="flex-1 py-12">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 space-y-12">
          <div className="bg-ivory border border-stone-border rounded-3xl p-8 flex flex-wrap items-center justify-between gap-4">
            <div className="flex items-center gap-4">
              <div className="w-14 h-14 rounded-full bg-plum-950 text-white flex items-center justify-center">
                <User size={24} />
              </div>
              <div>
                <h1 className="font-display text-3xl sm:text-4xl font-bold text-slate-900">
                  My Account
                </h1>
                <p className="text-sm text-slate-600">
                  Track orders, manage saved Khadar, Lelan &amp; Dhank favorites.
                </p>
              </div>
            </div>
            <Link
              to="/shop/"
              className="bg-plum-950 text-white px-6 py-3 rounded-full text-xs font-bold uppercase tracking-wider"
            >
              Browse Shop
            </Link>
          </div>

          {/* Orders */}
          <section>
            <div className="flex items-center gap-2 mb-5">
              <Package size={20} className="text-plum-700" />
              <h2 className="font-display text-3xl font-bold">Recent Orders ({orders.length})</h2>
            </div>

            {orders.length === 0 ? (
              <div className="bg-ivory border border-stone-border rounded-2xl p-8 text-sm text-slate-600">
                You haven&apos;t placed an order in this browser session yet.
              </div>
            ) : (
              <div className="space-y-4">
                {orders.map((order) => (
                  <div
                    key={order.id}
                    className="border border-stone-border rounded-2xl p-6 bg-white flex flex-wrap items-center justify-between gap-4"
                  >
                    <div>
                      <p className="font-bold text-slate-900">
                        Order {order.id}{' '}
                        <span className="ml-2 text-xs bg-emerald-50 text-emerald-700 px-2.5 py-0.5 rounded-full">
                          {order.status}
                        </span>
                      </p>
                      <p className="text-xs text-slate-500 mt-1">
                        {new Date(order.createdAt).toLocaleString()} · {order.paymentMethod} ·{' '}
                        {order.city}
                      </p>
                    </div>
                    <strong className="text-lg">{formatPKR(order.total)}</strong>
                  </div>
                ))}
              </div>
            )}
          </section>

          {/* Wishlist */}
          <section>
            <div className="flex items-center gap-2 mb-5">
              <Heart size={20} className="text-plum-700" />
              <h2 className="font-display text-3xl font-bold">
                Saved Wishlist ({savedProducts.length})
              </h2>
            </div>
            {savedProducts.length === 0 ? (
              <div className="bg-ivory border border-stone-border rounded-2xl p-8 text-sm text-slate-600">
                Click the heart icon on any Khadar, Lelan, or Dhank piece to save it here.
              </div>
            ) : (
              <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                {savedProducts.map((p) => (
                  <ProductCard key={p.id} product={p} />
                ))}
              </div>
            )}
          </section>
        </div>
      </main>
      <Footer />
    </div>
  );
};
