import { useState } from 'react';

export function ProductVideo({ mp4, webm, poster, title = 'Product Video' }) {
  const [hasError, setHasError] = useState(false);

  if (hasError || (!mp4 && !webm)) {
    return (
      <img
        src={poster || '/images/products/ap-1512-dhanak-ivory-blue.jpg'}
        alt={title}
        className="w-full h-full object-contain bg-navy-950 rounded-xl"
      />
    );
  }

  return (
    <video
      key={mp4 || webm}
      poster={poster}
      controls
      muted
      playsInline
      preload="metadata"
      autoPlay
      onError={() => setHasError(true)}
      className="w-full h-full object-contain bg-navy-950 rounded-xl"
    >
      {mp4 && <source src={mp4} type="video/mp4" />}
      {webm && <source src={webm} type="video/webm" />}
    </video>
  );
}
