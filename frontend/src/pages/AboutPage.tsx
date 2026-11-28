import React from 'react';
import { Link } from 'react-router-dom';
import { Navbar } from '../components/Navbar';
import { Footer } from '../components/Footer';

export const AboutPage: React.FC<{ variant?: 'about' | 'story' }> = ({ variant = 'about' }) => {
  const isStory = variant === 'story';

  return (
    <div className="flex flex-col min-h-screen bg-white">
      <Navbar />
      <main className="flex-1">
        <section className="bg-ivory border-b border-stone-border py-14">
          <div className="max-w-7xl mx-auto px-4 sm:px-6">
            <span className="text-[11px] font-extrabold uppercase tracking-[0.22em] text-plum-700 block mb-2">
              Your Identity, Our Design
            </span>
            <h1 className="font-display text-4xl sm:text-5xl font-bold text-slate-900">
              {isStory ? 'Our Story' : 'About JT Collections'}
            </h1>
            <p className="text-slate-600 mt-3 max-w-2xl">
              Crafting enduring Pakistani women&apos;s couture across Khadar, Lelan, and Dhank
              collections.
            </p>
          </div>
        </section>

        <section className="py-16">
          <div className="max-w-7xl mx-auto px-4 sm:px-6 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div className="lg:col-span-5">
              <img
                src="/images/khadar/khadar-category.jpg"
                alt="JT Collections Craftsmanship"
                className="w-full rounded-3xl aspect-[4/5] object-cover shadow-lg"
              />
            </div>
            <div className="lg:col-span-7 space-y-5 text-slate-700 leading-relaxed">
              <h2 className="font-display text-3xl sm:text-4xl font-bold text-slate-900">
                Heritage Looms, Modern Silhouettes
              </h2>
              <p>
                JT Collections was established with one guiding principle: <strong>Your Identity,
                Our Design</strong>. We believe seasonal South Asian textiles deserve meticulous
                weaving, refined embroidery proportions, and effortless wearability.
              </p>
              <p>
                Our signature catalog centers on three authentic fabrics — crisp winter-warm{' '}
                <strong>Khadar</strong>, flowing fluid <strong>Lelan</strong>, and rich zardozi-ready{' '}
                <strong>Dhank</strong> — available both unstitched and tailored in sizes XS through
                XL.
              </p>
              <div className="pt-2 flex flex-wrap gap-3">
                <Link
                  to="/product-category/khadar/"
                  className="bg-plum-950 text-white px-6 py-3 rounded-full text-xs font-bold uppercase tracking-wider"
                >
                  Shop Khadar
                </Link>
                <Link
                  to="/product-category/lelan/"
                  className="bg-ivory border border-stone-border text-slate-900 px-6 py-3 rounded-full text-xs font-bold uppercase tracking-wider"
                >
                  Shop Lelan
                </Link>
                <Link
                  to="/product-category/dhank/"
                  className="bg-ivory border border-stone-border text-slate-900 px-6 py-3 rounded-full text-xs font-bold uppercase tracking-wider"
                >
                  Shop Dhank
                </Link>
              </div>
            </div>
          </div>
        </section>
      </main>
      <Footer />
    </div>
  );
};
