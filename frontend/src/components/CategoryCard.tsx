import React from 'react';
import { Link } from 'react-router-dom';
import type { CategoryItem } from '../types/catalog';

export const CategoryCard: React.FC<{ category: CategoryItem }> = ({ category }) => {
  return (
    <article className="group bg-white border border-stone-border rounded-2xl overflow-hidden transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">
      <Link to={category.category_url} className="block">
        <div className="relative aspect-[4/5] overflow-hidden bg-ivory">
          <img
            src={category.image_url}
            alt={`${category.name} Clothing Collection`}
            className="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
            loading="lazy"
          />
          <span className="absolute top-3.5 right-3.5 bg-slate-900/80 text-white text-[11px] font-bold px-3 py-1 rounded-full">
            {category.product_count} Designs
          </span>
        </div>
        <div className="p-6">
          <span className="text-[11px] font-bold uppercase tracking-[0.16em] text-gold-600">
            {category.fabric}
          </span>
          <h3 className="font-display text-3xl font-bold text-slate-900 mt-1 mb-2">
            {category.name}
          </h3>
          <p className="text-sm text-slate-600 leading-relaxed mb-4 line-clamp-3">
            {category.description}
          </p>
          <span className="inline-flex items-center gap-1.5 text-sm font-bold text-plum-700 group-hover:gap-2.5 transition-all">
            Explore {category.name} &rarr;
          </span>
        </div>
      </Link>
    </article>
  );
};
