import { Link } from 'react-router-dom';

export function CategoryCard({ category }) {
  return (
    <article className="group bg-white border border-stone-border rounded-2xl overflow-hidden transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">
      <Link to={category.category_url} className="block">
        <div className="relative aspect-[3/4] overflow-hidden bg-white p-1.5 border-b border-stone-border/60">
          <img
            src={category.image_url}
            alt={`${category.name} Unstitched Collection`}
            className="w-full h-full object-contain transition-transform duration-500 group-hover:scale-[1.03]"
            loading="lazy"
          />
          <span className="absolute top-3 right-3 bg-slate-900/85 text-white text-[11px] font-bold px-3 py-1 rounded-full">
            {category.product_count} Suits
          </span>
        </div>
        <div className="p-5">
          <span className="text-[11px] font-bold uppercase tracking-[0.14em] text-gold-600">
            {category.fabric}
          </span>
          <h3 className="font-display text-2xl font-bold text-slate-900 mt-1 mb-1.5">
            {category.name}
          </h3>
          <p className="text-xs sm:text-sm text-slate-600 leading-relaxed mb-3 line-clamp-2">
            {category.description}
          </p>
          <span className="inline-flex items-center gap-1.5 text-xs font-bold text-plum-700 group-hover:gap-2.5 transition-all">
            View {category.name} &rarr;
          </span>
        </div>
      </Link>
    </article>
  );
}
