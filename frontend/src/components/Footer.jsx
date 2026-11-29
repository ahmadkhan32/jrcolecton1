import { Link } from 'react-router-dom';
import { useStore } from '../hooks/useStore';

export function Footer() {
  const { dataSource } = useStore();

  return (
    <footer className="bg-[#140826] text-purple-100 pt-14 mt-auto">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 pb-10 grid grid-cols-1 md:grid-cols-3 gap-10">
        <div>
          <Link to="/" className="inline-flex items-center gap-3 mb-4">
            <img src="/logo.png" alt="JT Collections" className="h-11 w-auto bg-white rounded-xl p-1" />
            <span className="font-display text-xl font-bold tracking-[0.1em] text-white">
              JT COLLECTIONS
            </span>
          </Link>
          <p className="text-sm text-purple-200/75 leading-relaxed mb-4 max-w-sm">
            Your Identity, Our Design — Unstitched 2-piece &amp; 3-piece women&apos;s clothing in
            Dhanak, Khaddar, Linen, and Karandi.
          </p>
          <div className="text-xs text-gold-400 space-y-1">
            <p>WhatsApp: +92 300 1234567</p>
            <p>Email: concierge@jtcolections.com</p>
          </div>
        </div>

        <div>
          <h4 className="text-xs font-extrabold uppercase tracking-[0.16em] text-gold-400 mb-4">
            Unstitched Collections
          </h4>
          <ul className="space-y-2.5 text-sm text-purple-200/80">
            <li><Link to="/shop/" className="hover:text-white transition-colors">All Unstitched Suits</Link></li>
            <li><Link to="/product-category/dhanak/" className="hover:text-white transition-colors">Dhanak Collection</Link></li>
            <li><Link to="/product-category/khaddar/" className="hover:text-white transition-colors">Khaddar Collection</Link></li>
            <li><Link to="/product-category/linen/" className="hover:text-white transition-colors">Linen Collection</Link></li>
            <li><Link to="/product-category/karandi/" className="hover:text-white transition-colors">Karandi &amp; Winter</Link></li>
          </ul>
        </div>

        <div>
          <h4 className="text-xs font-extrabold uppercase tracking-[0.16em] text-gold-400 mb-4">
            Store &amp; Orders
          </h4>
          <ul className="space-y-2.5 text-sm text-purple-200/80">
            <li><Link to="/" className="hover:text-white transition-colors">Home</Link></li>
            <li><Link to="/shop/" className="hover:text-white transition-colors">Shop</Link></li>
            <li><Link to="/cart/" className="hover:text-white transition-colors">Cart</Link></li>
            <li><Link to="/checkout/" className="hover:text-white transition-colors">Checkout</Link></li>
            <li><Link to="/contact/" className="hover:text-white transition-colors">Contact &amp; WhatsApp</Link></li>
          </ul>
        </div>
      </div>

      <div className="border-t border-white/10 py-5">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 flex flex-wrap items-center justify-between gap-3 text-xs text-purple-200/60">
          <p>&copy; {new Date().getFullYear()} JT Collections — All Unstitched Clothing. All rights reserved.</p>
          <span>
            Catalog: {dataSource === 'wordpress' ? 'WordPress WooCommerce REST API' : 'JT Collections Boutique'}
          </span>
        </div>
      </div>
    </footer>
  );
}
