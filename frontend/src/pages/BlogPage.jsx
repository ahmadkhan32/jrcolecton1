import { Link, useParams } from 'react-router-dom';
import { ArrowLeft, Calendar, Clock } from 'lucide-react';
import { Navbar } from '../components/Navbar';
import { Footer } from '../components/Footer';
import { BotanicalCorner, SectionHeading } from '../components/BrandOrnament';
import { BLOG_POSTS } from '../data/editorial';

export function BlogPage() {
  return (
    <div className="flex flex-col min-h-screen bg-white">
      <Navbar />
      <main className="flex-1">
        <section className="relative overflow-hidden bg-ivory border-b border-stone-border py-10">
          <BotanicalCorner position="top-left" />
          <BotanicalCorner position="top-right" />
          <div className="relative max-w-7xl mx-auto px-4 sm:px-6 text-center">
            <SectionHeading
              kicker="Fashion Tips & Latest Trends"
              title="Our Blog"
              subtitle="Care guides, seasonal styling inspiration, and fabric spotlights for JT Collections"
            />
          </div>
        </section>

        <section className="py-12">
          <div className="max-w-7xl mx-auto px-4 sm:px-6 grid grid-cols-1 md:grid-cols-3 gap-7">
            {BLOG_POSTS.map((post) => (
              <article
                key={post.slug}
                className="bg-white border border-stone-border rounded-2xl overflow-hidden flex flex-col hover:border-gold-400 transition-all hover:shadow-lg"
              >
                <Link to={`/blog/${post.slug}/`} className="block aspect-[4/3] bg-ivory-soft overflow-hidden">
                  <img
                    src={post.image}
                    alt={post.title}
                    className="w-full h-full object-cover object-top hover:scale-105 transition-transform duration-500"
                    loading="lazy"
                  />
                </Link>
                <div className="p-6 flex flex-col flex-1">
                  <div className="flex items-center gap-3 text-[11px] font-bold uppercase tracking-wider text-gold-600 mb-2">
                    <span>{post.category}</span>
                    <span>&middot;</span>
                    <span>{post.readTime}</span>
                  </div>
                  <Link to={`/blog/${post.slug}/`}>
                    <h2 className="font-display text-2xl font-bold text-navy-950 hover:text-gold-600 transition-colors mb-2 leading-snug">
                      {post.title}
                    </h2>
                  </Link>
                  <p className="text-sm text-slate-600 leading-relaxed mb-5 flex-1">
                    {post.excerpt}
                  </p>
                  <Link
                    to={`/blog/${post.slug}/`}
                    className="text-xs font-bold uppercase tracking-wider text-navy-950 hover:text-gold-600"
                  >
                    Read Full Guide &rarr;
                  </Link>
                </div>
              </article>
            ))}
          </div>
        </section>
      </main>
      <Footer />
    </div>
  );
}

export function SingleBlogPage() {
  const { slug } = useParams();
  const post = BLOG_POSTS.find((p) => p.slug === slug) || BLOG_POSTS[0];

  return (
    <div className="flex flex-col min-h-screen bg-white">
      <Navbar />
      <main className="flex-1 py-10">
        <article className="max-w-3xl mx-auto px-4 sm:px-6 space-y-6">
          <Link
            to="/blog/"
            className="inline-flex items-center gap-1.5 text-xs font-bold text-navy-950 hover:text-gold-600"
          >
            <ArrowLeft size={14} /> Back to Blog
          </Link>

          <div>
            <span className="text-xs font-bold uppercase tracking-wider text-gold-600">
              {post.category}
            </span>
            <h1 className="font-display text-3xl sm:text-5xl font-bold text-navy-950 mt-2 leading-tight">
              {post.title}
            </h1>
            <div className="flex items-center gap-4 text-xs text-slate-500 mt-3">
              <span className="inline-flex items-center gap-1">
                <Calendar size={13} /> {post.date}
              </span>
              <span className="inline-flex items-center gap-1">
                <Clock size={13} /> {post.readTime}
              </span>
            </div>
          </div>

          <img
            src={post.image}
            alt={post.title}
            className="w-full max-h-[520px] object-contain bg-ivory border border-stone-border rounded-2xl p-2"
          />

          <div className="space-y-4 text-slate-700 leading-relaxed text-base">
            {post.content.map((para, idx) => (
              <p key={idx}>{para}</p>
            ))}
          </div>

          <div className="bg-ivory border border-stone-border rounded-2xl p-6 flex flex-wrap items-center justify-between gap-4">
            <div>
              <h3 className="font-display text-2xl font-bold text-navy-950">
                Ready to browse featured designs?
              </h3>
              <p className="text-sm text-slate-600">Explore our unstitched winter collection.</p>
            </div>
            <Link
              to="/shop/"
              className="bg-gold-500 hover:bg-gold-600 text-white px-6 py-3 rounded-lg text-xs font-bold uppercase tracking-wider"
            >
              Visit Shop
            </Link>
          </div>
        </article>
      </main>
      <Footer />
    </div>
  );
}
