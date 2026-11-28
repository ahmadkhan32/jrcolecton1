import React from 'react';
import { Link } from 'react-router-dom';
import { useStore } from '../context/StoreContext';

export const Footer: React.FC = () => {
  const { dataSource } = useStore();

  return (
    <footer className="bg-[#140826] text-purple-100 pt-16 mt-auto">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 pb-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
        {/* Brand */}
        <div>
          <Link to="/" className="inline-flex items-center gap-3 mb-4">
            <img
              src="/logo.png"
              alt="JT Collections"
              className="h-11 w-auto bg-white rounded-xl p-1"
            />
            <span className="font-display text-xl font-bold tracking-[0.1em] text-white">
              JT COLLECTIONS
            </span>
          </Link>
          <p className="text-sm text-purple-200/75 leading-relaxed mb-4">
            Your Identity, Our Design — Luxury women&apos;s clothing collections in authentic Khadar,
            Lelan, and Dhank textiles crafted across Pakistan.
          </p>
          <div className="text-xs text-gold-400 space-y-1">
            <p>concierge@jtcolections.com</p>
            <p>+92 300 1234567</p>
          </div>
        </div>

        {/* Categories */}
        <div>
          <h4 className="text-xs font-extrabold uppercase tracking-[0.16em] text-gold-400 mb-4">
            Shop Categories
          </h4>
          <ul className="space-y-2.5 text-sm text-purple-200/80">
            <li><Link to="/shop/" className="hover:text-white transition-colors">All Products</Link></li>
            <li><Link to="/product-category/khadar/" className="hover:text-white transition-colors">Khadar</Link></li>
            <li><Link to="/product-category/lelan/" className="hover:text-white transition-colors">Lelan</Link></li>
            <li><Link to="/product-category/dhank/" className="hover:text-white transition-colors">Dhank</Link></li>
            <li><Link to="/new-arrivals/" className="hover:text-white transition-colors">New Arrivals</Link></li>
            <li><Link to="/best-sellers/" className="hover:text-white transition-colors">Best Sellers</Link></li>
          </ul>
        </div>

        {/* Company */}
        <div>
          <h4 className="text-xs font-extrabold uppercase tracking-[0.16em] text-gold-400 mb-4">
            Company
          </h4>
          <ul className="space-y-2.5 text-sm text-purple-200/80">
            <li><Link to="/about-us/" className="hover:text-white transition-colors">About Us</Link></li>
            <li><Link to="/our-story/" className="hover:text-white transition-colors">Our Story</Link></li>
            <li><Link to="/contact-us/" className="hover:text-white transition-colors">Contact Us</Link></li>
            <li><Link to="/my-account/" className="hover:text-white transition-colors">My Account</Link></li>
            <li><Link to="/cart/" className="hover:text-white transition-colors">Shopping Cart</Link></li>
          </ul>
        </div>

        {/* Customer Support */}
        <div>
          <h4 className="text-xs font-extrabold uppercase tracking-[0.16em] text-gold-400 mb-4">
            Customer Support
          </h4>
          <ul className="space-y-2.5 text-sm text-purple-200/80">
            <li><Link to="/shipping-policy/" className="hover:text-white transition-colors">Shipping Policy</Link></li>
            <li><Link to="/return-policy/" className="hover:text-white transition-colors">Return Policy</Link></li>
            <li><Link to="/privacy-policy/" className="hover:text-white transition-colors">Privacy Policy</Link></li>
            <li><Link to="/faqs/" className="hover:text-white transition-colors">FAQs</Link></li>
            <li><Link to="/checkout/" className="hover:text-white transition-colors">Checkout</Link></li>
          </ul>
        </div>
      </div>

      <div className="border-t border-white/10 py-5">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 flex flex-wrap items-center justify-between gap-3 text-xs text-purple-200/60">
          <p>&copy; {new Date().getFullYear()} JT Collections. All rights reserved.</p>
          <div className="flex items-center gap-4">
            <span>PKR Currency</span>
            <span>Cash on Delivery</span>
            <span>
              Catalog: {dataSource === 'wordpress' ? 'WordPress REST Synced' : 'Luxury Boutique Edition'}
            </span>
          </div>
        </div>
      </div>
    </footer>
  );
};
