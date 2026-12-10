# JT Collections — Unstitched Luxury Clothing E-commerce

**Your Identity, Our Design** — Full-featured unstitched luxury clothing e-commerce platform built with a **React.js + Vite + Tailwind CSS storefront** and an installable **WordPress PHP + WooCommerce custom theme**, showcasing **34 authentic suits** across **Dhanak**, **Khaddar**, **Linen**, and **Karandi** in a Navy (`#071F35`), Ivory (`#F8F3EA`), and Gold (`#C99A45`) aesthetic.

---

## Project Architecture

```text
JTColection1/
├── wordpress-theme/
│   ├── jt-collections/                  # Installable WordPress PHP + WooCommerce Theme (v2.8.0)
│   │   ├── style.css                    # Theme header + Navy/Ivory/Gold metadata
│   │   ├── screenshot.png               # Theme preview thumbnail
│   │   ├── functions.php                # Theme bootstrap & module loader
│   │   ├── header.php                   # Top announcement bar, search bar, desktop nav & Cart/Wishlist/Account icons
│   │   ├── footer.php                   # 4-column Navy footer, Newsletter, Quick Links, Slide-Over CartDrawer & Quick Buy Modal
│   │   ├── front-page.php               # Homepage (Hero, Shop by Fabric, Featured Suits, Benefits, Testimonials)
│   │   ├── archive-product.php          # WooCommerce Shop Archive with Left Filter Sidebar + Grid
│   │   ├── taxonomy-product_cat.php     # Collection Archives (Dhanak, Khaddar, Linen, Karandi + aliases)
│   │   ├── single-product.php           # PDP (Vertical Thumbnails, Video/Photo toggle, Zoom, Swatches, Add to Cart, Tabs, Related)
│   │   ├── home.php / single.php        # Editorial Blog listing & Single Story views
│   │   ├── page.php / index.php         # Standard & Cart/Checkout/My-Account WooCommerce page wrapper
│   │   ├── 404.php                      # Styled 404 Not Found page
│   │   ├── woocommerce/                 # Native WooCommerce template overrides (single-product, archive-product, taxonomy-product_cat)
│   │   ├── page-templates/              # Dedicated templates: About, Blog, Contact, Forgot Password, Login, My Account, Track Order, Wishlist
│   │   ├── template-parts/              # Modular homepage/card sections (hero, category-section, category-card, featured-products, product-card, benefits, testimonials)
│   │   ├── assets/
│   │   │   ├── css/ (theme.css, responsive.css)
│   │   │   ├── js/navigation.js         # PDP gallery/video switcher, CartDrawer AJAX CRUD, Quick Buy & Wishlist storage
│   │   │   ├── images/products/         # Product photography
│   │   │   └── videos/                  # Default runway video showcase (jt-fashion-showcase.mp4)
│   │   └── inc/
│   │       ├── theme-setup.php          # Brand palette Customizer controls, contact defaults, botanical corner motifs
│   │       ├── enqueue.php              # Playfair Display + Inter Google Fonts, CSS/JS & localized AJAX config
│   │       ├── class-jt-nav-walker.php  # Desktop & Mobile navigation walkers
│   │       ├── custom-post-types.php    # Customer Testimonials CPT
│   │       ├── demo-setup.php           # Automatic page provisioning, WooCommerce category creation & menu sync
│   │       ├── catalog-data.php         # Auto-synced 34-suit PHP dataset
│   │       ├── woocommerce.php          # Catalog lookup, Pakistan Checkout fields, Cart CRUD AJAX, virtual routes
│   │       ├── rest-api.php             # Headless REST API (/jt/v1/products, orders, contact, tracking, reviews)
│   │       ├── wc-importer.php          # Chunked WooCommerce importer + Product Edit Meta Box (Video Upload, Gallery, Specs)
│   │       └── admin-catalog-manager.php# Appearance -> JT Prices & Pictures CRUD manager (Upload Video from Computer, Multi-Photo, Prices)
│   └── jt-collections.zip               # Ready-to-upload WordPress Theme ZIP
├── frontend/                            # React.js (JSX) + Vite + Tailwind CSS Storefront
│   ├── public/images/products/          # Product photos & runway showcase video
│   ├── src/
│   │   ├── components/                  # BrandOrnament.jsx, Navbar.jsx, Footer.jsx, CategoryCard.jsx, ProductCard.jsx, CartDrawer.jsx, QuickBuyModal.jsx, Toast.jsx
│   │   ├── pages/                       # HomePage, ShopPage, ProductDetailPage, CartPage, CheckoutPage, MyAccountPage, WishlistPage, TrackOrderPage, AboutPage, ContactPage, BlogPage, AuthPages, NotFoundPage
│   │   ├── context/StoreContext.jsx     # Cart, Wishlist, Orders, Reviews & Account CRUD state
│   │   ├── hooks/useStore.js
│   │   ├── services/catalogService.js   # WordPress REST integration + local fallback
│   │   ├── data/                        # catalog.js (34 suits), editorial.js, pakistanLocations.js
│   │   ├── App.jsx / main.jsx / index.css
│   ├── package.json
│   └── vite.config.js
├── data/                                # products.json & products.csv
├── models/JTProduct.js
├── scripts/                             # sync-catalog.mjs, package-wp-theme.ps1
├── vercel.json
└── README.md
```

---

## Complete Storefront Pages (15 Distinct Screens)

| Screen | Route | Highlights |
| :--- | :--- | :--- |
| **Homepage** | `/` | Navy/Gold Winter Elegance hero, Shop by Fabric (Dhanak, Khaddar, Linen, Karandi), Featured Collection, Service Benefits, Testimonials |
| **Shop & Collections** | `/shop/`, `/product-category/:slug/` | Left filter sidebar (Fabric, Price Range, Color, Reset) + Search + Sort + Product Grid |
| **Product Details** | `/product/:slug/` | Left vertical thumbnails, Photos / Play Video toggle, Lightbox zoom, Wishlist, `3 Piece Includes` checklist, Swatches, Qty stepper, Add to Cart (opens Cart Drawer) + Buy Now COD modal, 3 tabs (Description, Reviews CRUD, Shipping), Related Suits |
| **Slide-Over Cart Drawer & Cart Page** | `/cart/` | Instant quantity `-`/`+`, item removal, subtotal/free shipping bar, Proceed to Checkout |
| **Checkout** | `/checkout/` | Pakistan province/city validation, Cash on Delivery / Bank Transfer, order confirmation |
| **My Account** | `/my-account/` | Dashboard summary, Recent Orders, Addresses, Account Details CRUD |
| **Wishlist** | `/wishlist/` | Saved suits grid with instant Add to Cart & Remove |
| **Track Order** | `/track-order/` | Order number lookup (`JT-10025` demo) with 4-step milestone tracker |
| **About Us** | `/about-us/` | Heritage craft story & pillar cards |
| **Contact Us** | `/contact/` | Direct WhatsApp (`+92 334 8829157`), Email (`tayyabjavaid71@gmail.com`) & inquiry form |
| **Blog & Story** | `/blog/`, `/blog/:slug/` | Fabric care guides, styling articles & individual post view |
| **Login / Register / Forgot Password** | `/login/`, `/forgot-password/` | Customer authentication & password reset flows |
| **404 Not Found** | `*` | Branded recovery page |

---

## WordPress Theme Installation & Admin CRUD

1. In WordPress Admin, go to **Appearance → Themes → Add New → Upload Theme** and upload `wordpress-theme/jt-collections.zip`.
2. Click **Activate** — pages (`Home`, `Shop`, `Cart`, `Checkout`, `Wishlist`, `Track Order`, `About Us`, `Blog`, `Contact`, `My Account`, `Login`, `Forgot Password`), WooCommerce categories, and navigation menus are provisioned automatically.
3. Visit **Appearance → JT Prices & Pictures** (or open any WooCommerce Product edit page) to update prices, stock status, multiple gallery pictures, or **upload showcase videos straight from your computer**.

---

## React.js Frontend Setup

```bash
cd frontend
npm install
npm run dev      # local development
npm run build    # production build
```

Optional WordPress REST API URL in `frontend/.env`:

```bash
VITE_WP_API_URL=https://jtcolections.com
```
