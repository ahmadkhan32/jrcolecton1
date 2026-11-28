# JT Collections — Luxury Fashion Ecommerce

**Your Identity, Our Design** — Complete e-commerce monorepo featuring:

1. **React.js Luxury Storefront (`frontend/`)** — Vite + React 19 + TypeScript + Tailwind CSS storefront deployed on Vercel, with optional WordPress REST API synchronization (`VITE_WP_API_URL`).
2. **WordPress & WooCommerce PHP Theme (`wordpress-theme/jt-collections/` + `wordpress-theme/jt-collections.zip`)** — Classic PHP WordPress theme with full **Appearance → Themes**, **Appearance → Menus** (multi-level Shop, Company, Customer Support dropdowns + expandable mobile menu), **Appearance → Customize**, **Appearance → Widgets**, WooCommerce `Khadar`, `Lelan`, and `Dhank` category/product templates, and headless REST API endpoints (`/wp-json/jt/v1/*`).
3. **Structured Catalog & Schema (`data/` & `models/JTProduct.js`)** — JSON, CSV, and Mongoose schemas covering `Khadar`, `Lelan`, and `Dhank`.

---

## Primary Clothing Categories & Routes

| Page | URL |
| :--- | :--- |
| Home | `/` |
| Shop | `/shop/` |
| Khadar | `/product-category/khadar/` |
| Lelan | `/product-category/lelan/` |
| Dhank | `/product-category/dhank/` |
| New Arrivals | `/new-arrivals/` |
| Best Sellers | `/best-sellers/` |
| Product Detail | `/product/:slug/` |
| About Us / Our Story | `/about-us/`, `/our-story/` |
| Contact Us | `/contact-us/` |
| Cart / Checkout / My Account | `/cart/`, `/checkout/`, `/my-account/` |
| Policies & FAQs | `/shipping-policy/`, `/return-policy/`, `/privacy-policy/`, `/faqs/` |

---

## Installing the WordPress PHP Theme

1. Upload `wordpress-theme/jt-collections.zip` in **WordPress Admin → Appearance → Themes → Add New → Upload Theme** and click **Activate**.
2. Upon activation, the theme automatically creates:
   - Navigation menus (**JT Primary Navigation**, **JT Footer Categories**, **JT Footer Company**, **JT Footer Support**) visible and editable under **Appearance → Menus**.
   - Pages (`Home`, `Shop`, `New Arrivals`, `Best Sellers`, `About Us`, `Contact Us`, `Our Story`, `Shipping Policy`, `Return Policy`, `Privacy Policy`, `FAQs`, `Cart`, `Checkout`, `My Account`).
   - WooCommerce `product_cat` categories: **Khadar**, **Lelan**, and **Dhank**.
3. You can also visit **Appearance → JT Theme Setup** anytime to re-sync menus, pages, or categories.

---

## Running & Building the React.js Frontend

```bash
cd frontend
npm install
npm run dev      # local development
npm run build    # production bundle
```

To connect the React storefront to a live WordPress + WooCommerce backend running this theme, set:

```bash
VITE_WP_API_URL=https://your-wordpress-site.com
```
