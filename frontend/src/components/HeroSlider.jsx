import { useEffect, useMemo, useState } from 'react';
import { ChevronLeft, ChevronRight } from 'lucide-react';
import { BotanicalCorner } from './BrandOrnament';
import { HeroSlide } from './HeroSlide';
import { VideoSlide } from './VideoSlide';

export function HeroSlider({ sliderData, categories = [], productCount = 34 }) {
  const settings = sliderData?.settings || {
    mode: 'mixed',
    autoplay: true,
    interval: 6000,
    pauseOnHover: true,
    showArrows: true,
    showDots: true,
  };

  const slides = useMemo(() => {
    const raw = Array.isArray(sliderData?.slides) ? sliderData.slides : [];
    const today = new Date().toISOString().slice(0, 10);
    const active = raw
      .filter((s) => s && s.active !== false)
      .filter((s) => {
        if (s.startDate && today < s.startDate) return false;
        if (s.endDate && today > s.endDate) return false;
        return true;
      })
      .sort((a, b) => (Number(a.order) || 0) - (Number(b.order) || 0));

    if (settings.mode && settings.mode !== 'mixed') {
      const filtered = active.filter((s) => s.mediaType === settings.mode);
      if (filtered.length > 0) return filtered;
    }
    return active;
  }, [sliderData, settings.mode]);

  const [currentIdx, setCurrentIdx] = useState(0);
  const [isPaused, setIsPaused] = useState(false);

  const safeIdx = slides.length > 0 ? currentIdx % slides.length : 0;
  const activeSlide = slides[safeIdx] || null;

  useEffect(() => {
    if (slides.length < 2 || !settings.autoplay || isPaused) return undefined;
    if (
      typeof window !== 'undefined' &&
      window.matchMedia &&
      window.matchMedia('(prefers-reduced-motion: reduce)').matches
    ) {
      return undefined;
    }
    const timer = setInterval(() => {
      setCurrentIdx((prev) => (prev + 1) % slides.length);
    }, Math.max(2500, Number(settings.interval) || 6000));
    return () => clearInterval(timer);
  }, [slides.length, settings.autoplay, settings.interval, isPaused]);

  if (!activeSlide) {
    return null;
  }

  const isVideoSlide =
    activeSlide.mediaType === 'video' && Boolean(activeSlide.mp4Url || activeSlide.webmUrl);

  return (
    <section
      className="relative overflow-hidden bg-gradient-to-br from-navy-950 via-[#0A2642] to-[#0E3254] text-white py-12 sm:py-16 lg:py-20"
      style={activeSlide.bgColor ? { backgroundColor: activeSlide.bgColor } : undefined}
      onMouseEnter={() => settings.pauseOnHover && setIsPaused(true)}
      onMouseLeave={() => settings.pauseOnHover && setIsPaused(false)}
      aria-label="Homepage Featured Slider"
    >
      <BotanicalCorner position="bottom-left" dark />

      {isVideoSlide ? (
        <VideoSlide
          slide={activeSlide}
          categories={categories}
          productCount={productCount}
          isFirst={safeIdx === 0}
          isActive
        />
      ) : (
        <HeroSlide
          slide={activeSlide}
          categories={categories}
          productCount={productCount}
          isFirst={safeIdx === 0}
        />
      )}

      {slides.length > 1 && settings.showArrows !== false && (
        <>
          <button
            type="button"
            onClick={() => setCurrentIdx((safeIdx - 1 + slides.length) % slides.length)}
            aria-label="Previous hero slide"
            className="hidden sm:inline-flex items-center justify-center w-10 h-10 rounded-full bg-navy-950/75 hover:bg-gold-500 text-white hover:text-navy-950 border border-white/30 hover:border-gold-500 absolute left-3 xl:left-6 top-1/2 -translate-y-1/2 z-10 transition-colors cursor-pointer"
          >
            <ChevronLeft size={20} />
          </button>
          <button
            type="button"
            onClick={() => setCurrentIdx((safeIdx + 1) % slides.length)}
            aria-label="Next hero slide"
            className="hidden sm:inline-flex items-center justify-center w-10 h-10 rounded-full bg-navy-950/75 hover:bg-gold-500 text-white hover:text-navy-950 border border-white/30 hover:border-gold-500 absolute right-3 xl:right-6 top-1/2 -translate-y-1/2 z-10 transition-colors cursor-pointer"
          >
            <ChevronRight size={20} />
          </button>
        </>
      )}

      {slides.length > 1 && settings.showDots !== false && (
        <div
          className="relative z-10 flex items-center justify-center gap-2 mt-7"
          role="tablist"
          aria-label="Slider pagination"
        >
          {slides.map((s, idx) => (
            <button
              key={s.id || idx}
              type="button"
              onClick={() => setCurrentIdx(idx)}
              aria-label={`Slide ${idx + 1}: ${s.heading || ''}`}
              className={`h-2.5 rounded-full transition-all cursor-pointer ${
                idx === safeIdx
                  ? 'w-7 bg-gold-500 border border-gold-400'
                  : 'w-2.5 bg-white/30 hover:bg-white/60 border border-white/40'
              }`}
            />
          ))}
        </div>
      )}
    </section>
  );
}
