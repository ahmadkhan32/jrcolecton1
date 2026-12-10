import { Link } from 'react-router-dom';
import { ArrowRight, MessageCircle, Sparkles } from 'lucide-react';
import { STORE_CONTACT } from '../data/editorial';

function SmartCtaLink({ url, label, className, isSecondary = false }) {
  if (!label || !url) return null;
  const isExternal = url.startsWith('http://') || url.startsWith('https://');
  const relative = (() => {
    if (!isExternal) return url;
    try {
      const u = new URL(url);
      if (u.hostname.includes('jtcolections.com') || u.hostname.includes('jt-collections-store')) {
        return u.pathname + u.search;
      }
      return null;
    } catch {
      return null;
    }
  })();

  if (relative) {
    return (
      <Link to={relative} className={className}>
        {label} {!isSecondary && <ArrowRight size={16} />}
      </Link>
    );
  }

  return (
    <a href={url} target="_blank" rel="noreferrer" className={className}>
      {url.includes('wa.me') && <MessageCircle size={16} className="text-gold-400" />}
      {label} {!isSecondary && <ArrowRight size={16} />}
    </a>
  );
}

export function HeroSlide({ slide, categories = [], productCount = 34, isFirst = false }) {
  const HeadingTag = isFirst ? 'h1' : 'h2';
  const align = slide.textAlign || 'left';
  const alignClasses =
    align === 'center'
      ? 'text-center items-center'
      : align === 'right'
        ? 'text-right items-end'
        : 'text-left items-start';
  const btnAlign =
    align === 'center' ? 'justify-center' : align === 'right' ? 'justify-end' : 'justify-start';

  const deskImg = slide.desktopImage || slide.posterUrl || '/images/products/jt-hero-exclusive-collection.jpg';
  const mobImg = slide.mobileImage || deskImg;
  const focal = slide.focalPosition || 'center top';

  return (
    <div className="relative max-w-7xl mx-auto px-4 sm:px-14 xl:px-16 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
      <div className={`lg:col-span-7 flex flex-col ${alignClasses}`}>
        {slide.eyebrow && (
          <span className="inline-flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.24em] text-gold-400 mb-3">
            <Sparkles size={13} /> {slide.eyebrow}
          </span>
        )}

        <HeadingTag className="font-display text-[32px] min-[380px]:text-4xl sm:text-5xl lg:text-6xl font-bold leading-[1.08] mb-3.5 sm:mb-4 text-white">
          {slide.heading}
        </HeadingTag>

        {slide.subheading && (
          <p className="text-[11px] sm:text-sm font-bold uppercase tracking-[0.18em] text-gold-300 mb-3">
            {slide.subheading}
          </p>
        )}

        {slide.description && (
          <p className="text-sm sm:text-lg text-slate-200/90 leading-relaxed max-w-xl mb-6 sm:mb-8">
            {slide.description}
          </p>
        )}

        <div className={`flex flex-wrap gap-2.5 sm:gap-3 mb-6 sm:mb-7 ${btnAlign}`}>
          <SmartCtaLink
            url={slide.primaryUrl || '/shop/'}
            label={
              slide.primaryLabel
                ? slide.primaryLabel.includes('Winter Collection') && !slide.primaryLabel.includes('(')
                  ? `${slide.primaryLabel} (${productCount})`
                  : slide.primaryLabel
                : `Shop Winter Collection (${productCount})`
            }
            className="inline-flex items-center gap-2 bg-gold-500 hover:bg-gold-600 text-white px-5 sm:px-7 py-3 sm:py-3.5 rounded-lg text-xs sm:text-sm font-bold tracking-wide transition-colors shadow-lg"
          />

          <SmartCtaLink
            url={slide.secondaryUrl || STORE_CONTACT.whatsappUrl}
            label={slide.secondaryLabel || `WhatsApp ${STORE_CONTACT.phone}`}
            isSecondary
            className="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 border border-gold-400/50 text-white px-5 sm:px-6 py-3 sm:py-3.5 rounded-lg text-xs sm:text-sm font-semibold transition-colors"
          />
        </div>

        <div className={`flex flex-wrap gap-2 ${btnAlign}`}>
          {categories.map((cat) => (
            <Link
              key={cat.slug}
              to={cat.category_url}
              className="px-4 py-1.5 rounded-full bg-white/10 hover:bg-gold-500 border border-white/20 hover:border-gold-500 text-xs font-semibold text-slate-100 hover:text-navy-950 transition-colors"
            >
              {cat.name} ({cat.product_count})
            </Link>
          ))}
        </div>
      </div>

      <div className="lg:col-span-5 flex justify-center">
        <div className="w-full max-w-md rounded-2xl overflow-hidden border-2 border-gold-500/50 shadow-2xl bg-navy-900">
          <picture>
            <source media="(max-width: 767px)" srcSet={mobImg} />
            <img
              src={deskImg}
              alt={slide.heading || 'JT Collections Exclusive Ensemble'}
              loading={isFirst ? 'eager' : 'lazy'}
              style={{ objectPosition: focal }}
              className="w-full h-auto object-contain"
            />
          </picture>
        </div>
      </div>
    </div>
  );
}
