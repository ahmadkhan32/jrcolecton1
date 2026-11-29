# JT Collections — Unstitched Luxury Clothing E-commerce

**Your Identity, Our Design** — Lightweight unstitched clothing e-commerce platform built with a **React.js (pure `.jsx`/`.js`) frontend** and an installable **WordPress PHP + WooCommerce theme**, featuring all 36 actual clothing photographs and printed catalog prices from your uploaded collection.

---

## Project Architecture

```
JTColection1/
├── wordpress-theme/
│   ├── jt-collections/              # Installable WordPress PHP + WooCommerce Theme
│   │   ├── style.css
│   │   ├── screenshot.png
│   │   ├── functions.php
│   │   ├── header.php
│   │   ├── footer.php
│   │   ├── front-page.php
│   │   ├── archive-product.php
│   │   ├── single-product.php
│   │   ├── taxonomy-product_cat.php
│   │   ├── page.php
│   │   ├── assets/
│   │   │   ├── css/ (theme.css, responsive.css)
│   │   │   ├── js/navigation.js
│   │   │   └── images/products/     # All 36 uploaded clothing images
│   │   ├── template-parts/
│   │   └── inc/ (theme-setup.php, demo-setup.php, woocommerce.php, catalog-data.php, rest-api.php)
│   └── jt-collections.zip           # Ready-to-upload WordPress Theme ZIP
├── frontend/                        # Pure React.js (.jsx / .js) + Vite + Tailwind Storefront
│   ├── public/images/products/      # All 36 uploaded clothing images
│   ├── src/
│   │   ├── components/              # Navbar.jsx, Footer.jsx, CategoryCard.jsx, ProductCard.jsx, CartDrawer.jsx, Toast.jsx
│   │   ├── pages/                   # HomePage.jsx, ShopPage.jsx, ProductDetailPage.jsx, CartPage.jsx, CheckoutPage.jsx, ContactPage.jsx
│   │   ├── services/                # catalogService.js (WordPress REST sync + local catalog)
│   │   ├── hooks/                   # useStore.js
│   │   ├── context/                 # StoreContext.jsx
│   │   ├── data/                    # catalog.js (34 unstitched suits across Dhanak, Khaddar, Linen, Karandi)
│   │   ├── App.jsx
│   │   └── main.jsx
│   ├── package.json
│   └── vite.config.js
├── data/                            # products.json & products.csv
├── models/JTProduct.js
├── vercel.json
└── README.md
```

---

## Lightweight Pages

| Page | URL | Features |
| :--- | :--- | :--- |
| **Home** | `/` | Exclusive hero banner, fabric collections (Dhanak, Khaddar, Linen, Karandi), featured unstitched suits |
| **Shop** | `/shop/` | All 34 unstitched suits, fabric/piece filters, search by design code, price sorting |
| **Product Details** | `/product/:slug/` | Gallery & zoom, exact PKR price, shirt/trouser/dupatta specs, embroidery & printing, colors, care instructions, Add to Cart, Buy Now, related suits |
| **Cart / Checkout** | `/cart/`, `/checkout/` | Quantity controls, totals, Cash on Delivery / Bank Transfer customer form |
| **Contact** | `/contact/` | Direct WhatsApp ordering & concierge form |

---

## WordPress Theme Installation

1. In WordPress Admin, go to **Appearance → Themes → Add New → Upload Theme** and upload `wordpress-theme/jt-collections.zip`.
2. Click **Activate** — pages (`Home`, `Shop`, `Cart`, `Checkout`, `Contact`), **Appearance → Menus** navigation hierarchies, and WooCommerce categories (`Dhanak`, `Khaddar`, `Linen`, `Karandi`) are automatically configured.
3. Visit **Appearance → JT Theme Setup** anytime to inspect status or re-sync menus.

---

## React.js Frontend Setup

```bash
cd frontend
npm install
npm run dev      # local development
npm run build    # production build
```

Optional WordPress REST API connection in `frontend/.env`:

```bash
VITE_WP_API_URL=https://your-wordpress-site.com
```
