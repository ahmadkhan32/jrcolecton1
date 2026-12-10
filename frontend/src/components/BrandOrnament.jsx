export function BotanicalCorner({ position = 'top-left', dark = false, className = '' }) {
  const posClasses = {
    'top-left': 'top-0 left-0',
    'top-right': 'top-0 right-0 -scale-x-100',
    'bottom-left': 'bottom-0 left-0 -scale-y-100',
    'bottom-right': 'bottom-0 right-0 -scale-x-100 -scale-y-100',
  }[position] || 'top-0 left-0';

  const strokeColor = dark ? 'rgba(201,154,69,0.22)' : 'rgba(201,154,69,0.28)';

  return (
    <svg
      aria-hidden="true"
      viewBox="0 0 180 140"
      className={`pointer-events-none select-none absolute w-28 sm:w-40 h-auto ${posClasses} ${className}`}
      fill="none"
    >
      <path
        d="M8 8C42 18 68 42 82 78M14 4C54 10 92 26 122 52M4 34C32 48 52 72 64 108"
        stroke={strokeColor}
        strokeWidth="1.4"
        strokeLinecap="round"
      />
      <path
        d="M44 26C56 18 68 20 72 28C60 34 50 32 44 26ZM76 46C88 38 100 40 104 48C92 54 82 52 76 46ZM24 58C36 52 46 56 48 66C36 70 28 66 24 58ZM56 76C66 72 74 78 74 88C64 90 56 84 56 76Z"
        stroke={strokeColor}
        strokeWidth="1.2"
        fill={dark ? 'rgba(201,154,69,0.06)' : 'rgba(201,154,69,0.09)'}
      />
    </svg>
  );
}

export function SectionHeading({ kicker, title, align = 'center', subtitle }) {
  return (
    <div className={align === 'center' ? 'text-center mb-9' : 'mb-7'}>
      {kicker && (
        <span className="text-[11px] font-bold uppercase tracking-[0.22em] text-gold-600 block mb-1.5">
          {kicker}
        </span>
      )}
      <div
        className={`flex items-center gap-4 ${
          align === 'center' ? 'justify-center' : 'justify-start'
        }`}
      >
        {align === 'center' && (
          <span className="hidden sm:flex items-center gap-2 flex-1 max-w-44">
            <span className="h-px w-full bg-gold-500/45" />
            <span className="text-gold-500 text-xs">&#10022;</span>
          </span>
        )}
        <h2 className="font-display text-3xl sm:text-4xl font-bold text-navy-950 tracking-tight">
          {title}
        </h2>
        <span
          className={`hidden sm:flex items-center gap-2 flex-1 ${
            align === 'center' ? 'max-w-44' : 'max-w-64'
          }`}
        >
          <span className="text-gold-500 text-xs">&#10022;</span>
          <span className="h-px w-full bg-gold-500/45" />
        </span>
      </div>
      {subtitle && (
        <p
          className={`text-sm sm:text-base text-slate-600 mt-2 ${
            align === 'center' ? 'max-w-2xl mx-auto' : 'max-w-2xl'
          }`}
        >
          {subtitle}
        </p>
      )}
    </div>
  );
}

export function PageBanner({
  pageMedia,
  kicker,
  title,
  subtitle,
  darkDefault = false,
  children,
}) {
  const desktopImg = pageMedia?.bgImage || pageMedia?.desktopBanner || '';
  const mobileImg = pageMedia?.mobileBanner || desktopImg;
  const hasImg = Boolean(desktopImg);
  const bgColor = pageMedia?.bgColor || '';
  const resolvedTitle = pageMedia?.sectionHeading || title;
  const resolvedSub = pageMedia?.description || subtitle;
  const isDark = darkDefault || hasImg;

  return (
    <section
      className={`relative overflow-hidden border-b py-10 sm:py-12 ${
        darkDefault
          ? 'bg-navy-950 text-white border-gold-500/25'
          : 'bg-ivory border-stone-border text-navy-950'
      }`}
      style={bgColor ? { backgroundColor: bgColor } : undefined}
    >
      {hasImg && (
        <>
          <picture className="pointer-events-none">
            <source media="(max-width: 767px)" srcSet={mobileImg} />
            <img
              src={desktopImg}
              alt={resolvedTitle || 'JT Collections Banner'}
              className="absolute inset-0 w-full h-full object-cover object-center"
              loading="eager"
            />
          </picture>
          <div className="absolute inset-0 bg-navy-950/70" aria-hidden="true" />
        </>
      )}

      <BotanicalCorner position="top-left" dark={isDark} />
      <BotanicalCorner position="top-right" dark={isDark} />

      <div className="relative max-w-7xl mx-auto px-4 sm:px-6 text-center">
        {children}
        {kicker && (
          <span
            className={`text-[11px] font-bold uppercase tracking-[0.22em] block mb-1.5 ${
              isDark ? 'text-gold-400' : 'text-gold-600'
            }`}
          >
            {kicker}
          </span>
        )}
        <h1
          className={`font-display text-3xl sm:text-5xl font-bold tracking-tight ${
            isDark ? 'text-white' : 'text-navy-950'
          }`}
        >
          {resolvedTitle}
        </h1>
        {resolvedSub && (
          <p
            className={`text-sm sm:text-base mt-2 max-w-2xl mx-auto ${
              isDark ? 'text-slate-200' : 'text-slate-600'
            }`}
          >
            {resolvedSub}
          </p>
        )}
        {pageMedia?.ctaLabel && pageMedia?.ctaUrl && (
          <div className="mt-5">
            <a
              href={pageMedia.ctaUrl}
              className="inline-flex items-center gap-2 bg-gold-500 hover:bg-gold-600 text-white px-6 py-2.5 rounded-lg text-xs font-bold uppercase tracking-wider"
            >
              {pageMedia.ctaLabel}
            </a>
          </div>
        )}
      </div>
    </section>
  );
}
