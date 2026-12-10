import { Link } from 'react-router-dom';

export function ImageFrame({
  src,
  hoverSrc,
  alt,
  to,
  mode = 'product',
  className = '',
  imgClassName = '',
  loading = 'lazy',
  onClick,
  children,
}) {
  const imageNode = (
    <>
      <img
        src={src}
        alt={alt}
        loading={loading}
        onClick={onClick}
        className={`jt-frame-img ${imgClassName}`}
      />
      {hoverSrc && (
        <img
          src={hoverSrc}
          alt=""
          loading="lazy"
          className="jt-frame-img hidden sm:block absolute inset-0 bg-ivory-soft opacity-0 transition-opacity duration-300 group-hover:opacity-100"
        />
      )}
    </>
  );

  return (
    <div
      data-mode={mode}
      className={`jt-img-frame relative w-full bg-ivory-soft overflow-hidden ${className}`}
    >
      {to ? (
        <Link to={to} className="block w-full h-full relative">
          {imageNode}
        </Link>
      ) : (
        imageNode
      )}
      {children}
    </div>
  );
}
