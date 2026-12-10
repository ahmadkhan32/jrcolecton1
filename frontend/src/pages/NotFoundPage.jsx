import { Link } from 'react-router-dom';
import { ShoppingBag } from 'lucide-react';
import { Navbar } from '../components/Navbar';
import { Footer } from '../components/Footer';
import { BotanicalCorner } from '../components/BrandOrnament';

export function NotFoundPage() {
  return (
    <div className="flex flex-col min-h-screen bg-ivory-soft">
      <Navbar />
      <main className="flex-1 flex items-center justify-center relative overflow-hidden py-16 px-4">
        <BotanicalCorner position="top-left" />
        <BotanicalCorner position="top-right" />
        <div className="relative bg-white border border-stone-border rounded-2xl p-10 sm:p-14 max-w-lg w-full text-center shadow-xs">
          <div className="w-16 h-16 mx-auto mb-5 rounded-full bg-gold-500/15 border border-gold-500/40 flex items-center justify-center text-gold-600">
            <ShoppingBag size={30} />
          </div>
          <span className="text-xs font-bold uppercase tracking-[0.22em] text-gold-600 block mb-2">
            Error 404
          </span>
          <h1 className="font-display text-4xl font-bold text-navy-950 mb-3">
            Page Not Found
          </h1>
          <p className="text-sm text-slate-600 mb-7 leading-relaxed">
            The page or unstitched suit URL you requested may have moved or is temporarily
            unavailable.
          </p>
          <div className="flex flex-wrap justify-center gap-3">
            <Link
              to="/"
              className="bg-gold-500 hover:bg-gold-600 text-white px-7 py-3 rounded-lg text-sm font-bold transition-colors"
            >
              Back to Home
            </Link>
            <Link
              to="/shop/"
              className="border border-navy-950/25 text-navy-950 hover:border-navy-950 px-7 py-3 rounded-lg text-sm font-bold transition-colors"
            >
              Browse Shop
            </Link>
          </div>
        </div>
      </main>
      <Footer />
    </div>
  );
}
