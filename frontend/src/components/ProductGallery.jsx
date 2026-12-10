import { useState } from 'react';
import { ChevronLeft, ChevronRight, Film, Heart, Maximize2, X } from 'lucide-react';
import { ProductVideo } from './ProductVideo';

export function ProductGallery({
  product,
  images = [],
  videos = [],
  wishlisted = false,
  onToggleWishlist,
}) {
  const safeImages =
    Array.isArray(images) && images.length > 0
      ? images
      : ['/images/products/ap-1512-dhanak-ivory-blue.jpg'];

  const safeVideos =
    Array.isArray(videos) && videos.length > 0
      ? videos
      : [
          {
            title: 'Video',
            mp4: '/videos/jt-fashion-showcase.mp4',
            webm: '',
            poster: safeImages[0],
          },
        ];

  const [mediaMode, setMediaMode] = useState('image'); // 'image' | 'video'
  const [activeImageIdx, setActiveImageIdx] = useState(0);
  const [activeVideoIdx, setActiveVideoIdx] = useState(0);
  const [zoomOpen, setZoomOpen] = useState(false);
  const [touchStartX, setTouchStartX] = useState(null);

  const currentVideo = safeVideos[activeVideoIdx] || safeVideos[0];

  const handleTouchStart = (e) => {
    setTouchStartX(e.touches?.[0]?.clientX ?? null);
  };

  const handleTouchEnd = (e) => {
    if (touchStartX === null || mediaMode !== 'image' || safeImages.length < 2) return;
    const endX = e.changedTouches?.[0]?.clientX ?? touchStartX;
    const diff = endX - touchStartX;
    if (Math.abs(diff) > 45) {
      if (diff > 0) {
        setActiveImageIdx((i) => (i - 1 + safeImages.length) % safeImages.length);
      } else {
        setActiveImageIdx((i) => (i + 1) % safeImages.length);
      }
    }
    setTouchStartX(null);
  };

  return (
    <>
      <div className="lg:col-span-6 flex flex-col-reverse sm:flex-row gap-3">
        {/* Left Vertical Thumbnail Column (Images + Ordered Video Entries) */}
        <div className="flex sm:flex-col gap-2.5 shrink-0 sm:w-20 overflow-x-auto sm:overflow-visible">
          {safeImages.map((img, idx) => (
            <button
              key={img + idx}
              type="button"
              onClick={() => {
                setMediaMode('image');
                setActiveImageIdx(idx);
              }}
              aria-label={`View photo ${idx + 1}`}
              className={`w-16 h-20 sm:w-20 sm:h-24 rounded-xl overflow-hidden border-2 bg-white p-1 shrink-0 cursor-pointer transition-all ${
                mediaMode === 'image' && activeImageIdx === idx
                  ? 'border-gold-500 ring-2 ring-gold-300/60'
                  : 'border-stone-border opacity-80 hover:opacity-100'
              }`}
            >
              <img src={img} alt="" className="w-full h-full object-contain" loading="lazy" />
            </button>
          ))}

          {safeVideos.map((vid, vIdx) => (
            <button
              key={(vid.mp4 || vid.webm || 'v') + vIdx}
              type="button"
              onClick={() => {
                setActiveVideoIdx(vIdx);
                setMediaMode('video');
              }}
              aria-label={vid.title || `Watch product video ${vIdx + 1}`}
              className={`w-16 h-20 sm:w-20 sm:h-24 rounded-xl overflow-hidden border-2 bg-navy-950 text-white p-1.5 shrink-0 flex flex-col items-center justify-center gap-1 cursor-pointer transition-all ${
                mediaMode === 'video' && activeVideoIdx === vIdx
                  ? 'border-gold-500 ring-2 ring-gold-300'
                  : 'border-stone-border opacity-90 hover:opacity-100'
              }`}
            >
              <Film size={18} className="text-gold-400" />
              <span className="text-[9.5px] font-bold uppercase tracking-wider text-center leading-tight">
                {safeVideos.length > 1 ? `Video ${vIdx + 1}` : 'Video'}
              </span>
            </button>
          ))}
        </div>

        {/* Large Main Responsive Media Box (Zero Blank Bottom Gap) */}
        <div
          data-mode="gallery"
          className="jt-img-frame flex-1 relative rounded-2xl overflow-hidden border border-stone-border bg-ivory-soft"
          onTouchStart={handleTouchStart}
          onTouchEnd={handleTouchEnd}
        >
          {/* Floating Image / Video Mode Pills */}
          <div className="absolute top-3 left-3 z-10 flex items-center gap-1.5">
            <button
              type="button"
              onClick={() => setMediaMode('image')}
              className={`px-3 py-1.5 rounded-full text-[11px] font-bold cursor-pointer transition-colors ${
                mediaMode === 'image'
                  ? 'bg-navy-950 text-white'
                  : 'bg-white/95 border border-stone-border text-navy-950 hover:border-gold-500'
              }`}
            >
              Photos ({safeImages.length})
            </button>
            <button
              type="button"
              onClick={() => setMediaMode('video')}
              className={`px-3 py-1.5 rounded-full text-[11px] font-bold cursor-pointer transition-colors ${
                mediaMode === 'video'
                  ? 'bg-gold-500 text-white'
                  : 'bg-white/95 border border-stone-border text-navy-950 hover:border-gold-500'
              }`}
            >
              &#9654; Videos ({safeVideos.length})
            </button>
          </div>

          {mediaMode === 'video' ? (
            <ProductVideo
              mp4={currentVideo.mp4}
              webm={currentVideo.webm}
              poster={currentVideo.poster || safeImages[activeImageIdx] || safeImages[0]}
              title={currentVideo.title || product.name}
            />
          ) : (
            <>
              <img
                src={safeImages[activeImageIdx] || safeImages[0]}
                alt={`${product.code} — ${product.name}`}
                onClick={() => setZoomOpen(true)}
                className="jt-frame-img cursor-zoom-in"
              />
              {safeImages.length > 1 && (
                <>
                  <button
                    type="button"
                    onClick={(e) => {
                      e.stopPropagation();
                      setActiveImageIdx((i) => (i - 1 + safeImages.length) % safeImages.length);
                    }}
                    aria-label="Previous product image"
                    className="absolute left-3 top-1/2 -translate-y-1/2 bg-white/95 hover:bg-navy-950 hover:text-white border border-stone-border rounded-full p-2 shadow-md transition-colors cursor-pointer"
                  >
                    <ChevronLeft size={18} />
                  </button>
                  <button
                    type="button"
                    onClick={(e) => {
                      e.stopPropagation();
                      setActiveImageIdx((i) => (i + 1) % safeImages.length);
                    }}
                    aria-label="Next product image"
                    className="absolute right-3 top-1/2 -translate-y-1/2 bg-white/95 hover:bg-navy-950 hover:text-white border border-stone-border rounded-full p-2 shadow-md transition-colors cursor-pointer"
                  >
                    <ChevronRight size={18} />
                  </button>
                </>
              )}
              <button
                type="button"
                onClick={() => setZoomOpen(true)}
                aria-label="Zoom suit image"
                className="absolute bottom-4 right-4 bg-white/95 border border-stone-border hover:border-gold-500 rounded-full p-2.5 shadow-sm text-navy-950 cursor-pointer"
              >
                <Maximize2 size={15} />
              </button>
            </>
          )}

          <button
            type="button"
            onClick={onToggleWishlist}
            aria-label="Toggle wishlist"
            className={`absolute top-4 right-4 w-9 h-9 rounded-full border flex items-center justify-center shadow-xs transition-colors cursor-pointer ${
              wishlisted
                ? 'bg-red-50 border-red-200 text-red-600'
                : 'bg-white/95 border-stone-border text-navy-950 hover:text-red-500'
            }`}
          >
            <Heart size={16} className={wishlisted ? 'fill-red-500' : ''} />
          </button>
        </div>
      </div>

      {/* Lightbox Zoom Modal */}
      {zoomOpen && (
        <div
          className="fixed inset-0 z-50 bg-navy-950/90 flex items-center justify-center p-4 sm:p-8"
          onClick={() => setZoomOpen(false)}
        >
          <button
            type="button"
            onClick={() => setZoomOpen(false)}
            aria-label="Close zoom viewer"
            className="absolute top-5 right-5 w-11 h-11 rounded-full bg-white text-navy-950 flex items-center justify-center shadow-lg cursor-pointer"
          >
            <X size={20} />
          </button>
          <img
            src={safeImages[activeImageIdx] || safeImages[0]}
            alt={product.name}
            onClick={(e) => e.stopPropagation()}
            className="max-w-full max-h-[88vh] object-contain rounded-xl bg-white"
          />
        </div>
      )}
    </>
  );
}
