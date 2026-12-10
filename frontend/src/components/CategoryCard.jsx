import { Link } from 'react-router-dom';
import { ArrowRight } from 'lucide-react';

export function CategoryCard({ category }) {
  return (
    <article className="group bg-white border border-stone-border rounded-2xl overflow-hidden transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:border-gold-400">
      <Link to={category.category_url} className="block relative">
        <div className="relative aspect-[3/4] overflow-hidden bg-ivory-soft">
          <img
            src={category.image_url}
            alt={`${category.name} Unstitched Collection`}
            className="w-full h-full object-cover object-top transition-transform duration-500 group-hover:scale-105"
            loading="lazy"
          />
          <span className="absolute top-3 right-3 bg-navy-950/90 text-gold-300 text-[11px] font-bold px-3 py-1 rounded-full border border-gold-500/40">
            {category.product_count} Suits
          </span>
          <div className="absolute inset-x-0 bottom-0 bg-gradient-to-t from-navy-950 via-navy-950/80 to-transparent p-4 pt-10 text-white">
            <span className="text-[10px] font-bold uppercase tracking-[0.16em] text-gold-400 block mb-0.5">
              {category.fabric}
            </span>
            <div className="flex items-center justify-between gap-2">
              <h3 className="font-display text-2xl font-bold text-white">{category.name}</h3>
              <ArrowRight
                size={18}
                className="text-gold-400 transition-transform group-hover:translate-x-1"
              />
            </div>
          </div>
        </div>
      </Link>
    </article>
  );
}
