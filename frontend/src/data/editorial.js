export const STORE_CONTACT = {
  brand: 'JT Collections',
  tagline: 'Your Identity, Our Design',
  phone: '+92 334 8829157',
  whatsappDigits: '923348829157',
  whatsappUrl: 'https://wa.me/923348829157',
  email: 'tayyabjavaid71@gmail.com',
  address: 'Lahore, Pakistan — Nationwide Cash on Delivery',
  hours: 'Mon – Sat, 10:00 AM – 8:00 PM PKT',
};

export const HOME_TESTIMONIALS = [
  {
    id: 'test-1',
    name: 'Ayesha Mansoor',
    city: 'Lahore',
    collection: 'Dhanak 3PC',
    avatar: '/images/products/ap-1512-dhanak-ivory-blue.jpg',
    rating: 5,
    quote:
      'Absolutely love the heavyweight winter fabric and embroidery finishing. AP-1512 arrived neatly packed within 3 days on Cash on Delivery.',
  },
  {
    id: 'test-2',
    name: 'Saira Khan',
    city: 'Islamabad',
    collection: 'Khaddar 3PC',
    avatar: '/images/products/d-6739-khaddar-olive-gold.jpg',
    rating: 5,
    quote:
      'Elegant pure Khaddar weave and generous unstitched length for custom tailoring. Colors matched the catalog images 100%.',
  },
  {
    id: 'test-3',
    name: 'Mehwish Ali',
    city: 'Karachi',
    collection: 'Linen & Karandi',
    avatar: '/images/products/my-835-linen-eggplant-floral.jpg',
    rating: 5,
    quote:
      'Beautiful collection and responsive support on WhatsApp. The digital print dupatta and neckline embroidery feel genuinely premium.',
  },
];

export const BLOG_POSTS = [
  {
    slug: 'winter-fashion-trends-2026-unstitched-dhanak',
    title: 'Winter Fashion Trends 2026: Embroidered Dhanak & Shawls',
    category: 'Seasonal Trends',
    date: '2026-11-24',
    readTime: '4 min read',
    image: '/images/products/ap-1512-dhanak-ivory-blue.jpg',
    excerpt:
      'Discover why laser-cut boring daman and digital-print wool shawls lead Pakistani winter unstitched styling this season.',
    content: [
      'Unstitched Dhanak remains the cornerstone of Pakistani winter wardrobes because it balances structured fall with crisp warmth.',
      'This season features intricate laser-cut boring work along the shirt daman paired with contrasting wool or pashmina-blend shawls. Ivory mixed with slate blue (AP-1512) and forest emerald over black (MY-8062A) offer effortless day-to-evening versatility.',
      'When sending Dhanak suits for stitching, ask your tailor for clean fabric-backed finishing on laser-cut borders so embroidery threads stay flat after pressing.',
    ],
  },
  {
    slug: 'how-to-choose-pure-winter-khaddar',
    title: 'How to Choose & Care for Pure Winter Khaddar Suits',
    category: 'Fabric Care Guide',
    date: '2026-11-18',
    readTime: '5 min read',
    image: '/images/products/d-6739-khaddar-olive-gold.jpg',
    excerpt:
      'Learn what makes heavyweight woven Khaddar special and our pre-stitching soak checklist to keep colors rich year after year.',
    content: [
      'Authentic winter Khaddar is spun and woven for breathability with substantial slub texture that softens noticeably with wear.',
      'Before cutting or stitching any unstitched Khaddar suit—such as D-6739 Olive Gold or D-6717 Sage Mint—soak the shirt and trouser fabric separately in lukewarm water for 2 hours to allow natural shrinkage to settle cleanly.',
      'Always dry dyed dark shades inside-out in indirect shade and steam-press at moderate heat rather than scorching dry metal.',
    ],
  },
  {
    slug: 'styling-tips-linen-and-karandi-occasions',
    title: 'Linen vs Digital Karandi: Styling Tips for Every Occasion',
    category: 'Style Guide',
    date: '2026-11-10',
    readTime: '4 min read',
    image: '/images/products/zc-5-karandi-ivory-violet.jpg',
    excerpt:
      'How to pair embroidered Linen and Digital Karandi 3-piece unstitched ensembles for crisp formal dinners and daytime wear.',
    content: [
      'Soft winter Linen drapes smoothly for clean A-line cuts and wide trousers, while Digital Karandi brings subtle self-textured slub dimension ideal for statement botanical prints like ZC-5 Ivory & Violet.',
      'Pair darker embroidered Linen designs (MY-835 Royal Eggplant) with delicate pearl buttons and contrast organza piping along cuffs to elevate unstitched fabrics into bespoke boutique silhouettes.',
    ],
  },
];

export const SAMPLE_TRACKABLE_ORDERS = {
  'JT-10025': {
    id: 'JT-10025',
    customerName: 'Ayesha Khan',
    phone: '+92 334 8829157',
    city: 'Lahore',
    state: 'Punjab',
    address: 'House 123, Block H, Gulberg II, Lahore',
    paymentMethod: 'Cash on Delivery (COD)',
    createdAt: '2026-11-28T10:15:00Z',
    stageIndex: 2, // 0: Placed, 1: Shipped, 2: Out for Delivery, 3: Delivered
    courier: 'JT Express COD / TCS Nationwide',
    total: 5500,
    items: [
      {
        code: 'AP-1512',
        name: 'Ivory & Slate Blue Embroidered Dhanak 3PC',
        color: 'Ivory Cream',
        quantity: 1,
        price: 5500,
      },
    ],
  },
};

export const DEFAULT_SLIDER_DATA = {
  settings: {
    mode: 'mixed',
    autoplay: true,
    interval: 6000,
    pauseOnHover: true,
    showArrows: true,
    showDots: true,
  },
  slides: [
    {
      id: 'slide-1',
      mediaType: 'image',
      desktopImage: '/images/products/jt-hero-exclusive-collection.jpg',
      mobileImage: '/images/products/jt-hero-exclusive-collection.jpg',
      posterUrl: '/images/products/jt-hero-exclusive-collection.jpg',
      eyebrow: 'JT Collections — Your Identity, Our Design',
      heading: 'Winter Elegance, Woven for You',
      subheading: 'Premium Unstitched Collections',
      description:
        'Authentic unstitched 2-piece & 3-piece embroidered suits across Dhanak, Khaddar, Linen, and Digital Karandi — crafted for bespoke tailoring across Pakistan.',
      primaryLabel: 'Shop Winter Collection',
      primaryUrl: '/shop/',
      secondaryLabel: `WhatsApp ${STORE_CONTACT.phone}`,
      secondaryUrl: STORE_CONTACT.whatsappUrl,
      bgColor: '#071F35',
      textAlign: 'left',
      focalPosition: 'center top',
      order: 1,
      active: true,
    },
    {
      id: 'slide-2',
      mediaType: 'video',
      desktopImage: '/images/products/ap-1512-dhanak-ivory-blue.jpg',
      mobileImage: '/images/products/ap-1512-dhanak-ivory-blue.jpg',
      mp4Url: '/videos/jt-fashion-showcase.mp4',
      webmUrl: '',
      posterUrl: '/images/products/ap-1512-dhanak-ivory-blue.jpg',
      eyebrow: 'Runway Motion Showcase',
      heading: 'Intricate Embroidery in Every Thread',
      subheading: 'Dhanak, Khaddar & Digital Linen',
      description:
        'Laser-cut boring daman, warm shawls, and signature winter weaves with nationwide Cash on Delivery.',
      primaryLabel: 'Explore Dhanak',
      primaryUrl: '/product-category/dhanak/',
      secondaryLabel: 'Browse All Suits',
      secondaryUrl: '/shop/',
      bgColor: '#071F35',
      textAlign: 'left',
      focalPosition: 'center center',
      order: 2,
      active: true,
    },
  ],
};
