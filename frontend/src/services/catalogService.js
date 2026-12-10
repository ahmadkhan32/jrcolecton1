import {
  DEFAULT_NAV_MENU,
  DEFAULT_PRODUCTS,
  PRIMARY_CATEGORIES,
  getProductVideoUrl,
} from '../data/catalog';
import { DEFAULT_SLIDER_DATA } from '../data/editorial';

const WP_BASE_URL = (import.meta.env.VITE_WP_API_URL || 'https://jtcolections.com').replace(/\/$/, '');

function toRelativeAppPath(url) {
  if (!url) return '/';
  try {
    if (url.startsWith('http://') || url.startsWith('https://')) {
      const parsed = new URL(url);
      return parsed.pathname + parsed.search;
    }
    return url;
  } catch {
    return url;
  }
}

function getBaseFileStem(url) {
  const clean = String(url || '').split('?')[0].split('/').pop() || '';
  return clean.replace(/-\d+x\d+(?=\.[a-z0-9]+$)/i, '').toLowerCase();
}

function normalizeKey(val) {
  return String(val || '').trim().toLowerCase();
}

function stripSlugSuffix(slug) {
  return normalizeKey(slug).replace(/-\d+$/, '');
}

function dedupImages(list) {
  const seen = new Set();
  const out = [];
  for (const url of list || []) {
    if (!url) continue;
    const stem = getBaseFileStem(url);
    const key = stem || url;
    if (!seen.has(key)) {
      seen.add(key);
      out.push(url);
    }
  }
  return out;
}

function mergeStarterWithLiveWpProduct(starter, wpProd) {
  const starterImages = Array.isArray(starter.image_urls) ? starter.image_urls : [];
  const starterStems = new Set(starterImages.map(getBaseFileStem));
  const wpImages = Array.isArray(wpProd.image_urls) ? wpProd.image_urls.filter(Boolean) : [];

  // Preserve verified local starter images unless admin uploaded brand-new images or added extra gallery photos.
  const hasCustomOrExtraImages =
    wpImages.length > starterImages.length ||
    wpImages.some((img) => {
      const stem = getBaseFileStem(img);
      return stem && !starterStems.has(stem);
    });

  const mergedImages = dedupImages(
    hasCustomOrExtraImages
      ? wpImages.map((img) => {
          const stem = getBaseFileStem(img);
          const localMatch = starterImages.find((s) => getBaseFileStem(s) === stem);
          return localMatch || img;
        })
      : starterImages
  );

  return {
    ...starter,
    id: wpProd.id || starter.id,
    price: wpProd.price !== undefined ? wpProd.price : starter.price,
    regular_price: wpProd.regular_price !== undefined ? wpProd.regular_price : starter.regular_price,
    availability: wpProd.availability || starter.availability,
    in_stock: typeof wpProd.in_stock === 'boolean' ? wpProd.in_stock : starter.in_stock,
    description: wpProd.description || starter.description,
    colors: Array.isArray(wpProd.colors) && wpProd.colors.length > 0 ? wpProd.colors : starter.colors,
    fabric_specs:
      Array.isArray(wpProd.fabric_specs) && wpProd.fabric_specs.length > 0
        ? wpProd.fabric_specs
        : starter.fabric_specs,
    reviews: Array.isArray(wpProd.reviews) && wpProd.reviews.length > 0 ? wpProd.reviews : starter.reviews,
    image_urls: mergedImages,
    video_url:
      wpProd.video_url && !wpProd.video_url.includes('jt-fashion-showcase.mp4')
        ? wpProd.video_url
        : starter.video_url || getProductVideoUrl(starter),
    video_gallery:
      Array.isArray(wpProd.video_gallery) && wpProd.video_gallery.length > 0
        ? wpProd.video_gallery
        : [
            {
              title: 'Runway Showcase',
              mp4:
                wpProd.video_url && !wpProd.video_url.includes('jt-fashion-showcase.mp4')
                  ? wpProd.video_url
                  : starter.video_url || getProductVideoUrl(starter),
              webm: '',
              poster: mergedImages[0] || '/images/products/ap-1512-dhanak-ivory-blue.jpg',
            },
          ],
    product_url: `/product/${starter.slug}/`,
  };
}

function normalizeCustomWpProduct(wpProd) {
  const images =
    Array.isArray(wpProd.image_urls) && wpProd.image_urls.length > 0
      ? wpProd.image_urls.filter(Boolean)
      : ['/images/products/ap-1512-dhanak-ivory-blue.jpg'];
  return {
    ...wpProd,
    slug: wpProd.slug,
    code: wpProd.code || wpProd.sku || String(wpProd.slug || '').toUpperCase(),
    category: wpProd.category || 'Unstitched',
    category_slug: wpProd.category_slug || 'dhanak',
    collection: wpProd.collection || 'JT Collections',
    pieces: wpProd.pieces || '3-Piece Unstitched',
    fabric: wpProd.fabric || wpProd.category || 'Winter Unstitched',
    colors: Array.isArray(wpProd.colors) && wpProd.colors.length > 0 ? wpProd.colors : ['As Shown'],
    fabric_specs:
      Array.isArray(wpProd.fabric_specs) && wpProd.fabric_specs.length > 0
        ? wpProd.fabric_specs
        : [wpProd.pieces || '3-Piece Unstitched', wpProd.fabric || 'Unstitched Fabric', 'Custom Tailoring Ready'],
    shirt_details: wpProd.shirt_details || 'Embroidered Unstitched Shirt',
    trouser_details: wpProd.trouser_details || 'Matching Unstitched Trouser',
    dupatta_details: wpProd.dupatta_details || 'Printed / Embroidered Dupatta or Shawl',
    embroidery_details: wpProd.embroidery_details || 'Detailed Unstitched Embroidery',
    printing_details: wpProd.printing_details || 'Seasonal Digital Print',
    care_instructions:
      wpProd.care_instructions ||
      'Do not use bleach. Wash colored fabric separately from white. Iron at moderate temperature.',
    availability: wpProd.availability || (wpProd.in_stock ? 'In stock' : 'Out of stock'),
    image_urls: images,
    video_url: wpProd.video_url || getProductVideoUrl(wpProd),
    video_gallery:
      Array.isArray(wpProd.video_gallery) && wpProd.video_gallery.length > 0
        ? wpProd.video_gallery
        : [
            {
              title: 'Product Video',
              mp4: wpProd.video_url || getProductVideoUrl(wpProd),
              webm: '',
              poster: images[0],
            },
          ],
    product_url: toRelativeAppPath(wpProd.product_url || `/product/${wpProd.slug}/`),
  };
}

async function fetchWithTimeout(url, options = {}, timeoutMs = 4500) {
  const controller = new AbortController();
  const id = window.setTimeout(() => controller.abort(), timeoutMs);
  try {
    return await fetch(url, { ...options, signal: controller.signal });
  } finally {
    window.clearTimeout(id);
  }
}

export async function fetchStorefrontData() {
  if (!WP_BASE_URL) {
    return {
      categories: PRIMARY_CATEGORIES,
      products: DEFAULT_PRODUCTS,
      navMenu: DEFAULT_NAV_MENU,
      sliderData: DEFAULT_SLIDER_DATA,
      pagesMedia: {},
      source: 'local',
    };
  }

  try {
    const [catalogRes, menusRes, sliderRes, pagesRes, imgSettingsRes] = await Promise.all([
      fetchWithTimeout(`${WP_BASE_URL}/wp-json/jt/v1/catalog`),
      fetchWithTimeout(`${WP_BASE_URL}/wp-json/jt/v1/menus`).catch(() => null),
      fetchWithTimeout(`${WP_BASE_URL}/wp-json/jt/v1/slider`).catch(() => null),
      fetchWithTimeout(`${WP_BASE_URL}/wp-json/jt/v1/pages-media`).catch(() => null),
      fetchWithTimeout(`${WP_BASE_URL}/wp-json/jt/v1/image-settings`).catch(() => null),
    ]);

    if (!catalogRes || !catalogRes.ok) {
      throw new Error('WP REST catalog unavailable');
    }

    const catalogJson = await catalogRes.json();
    const menusJson = menusRes && menusRes.ok ? await menusRes.json() : null;
    const sliderJson = sliderRes && sliderRes.ok ? await sliderRes.json() : null;
    const pagesJson = pagesRes && pagesRes.ok ? await pagesRes.json() : null;
    const imgSettingsJson = imgSettingsRes && imgSettingsRes.ok ? await imgSettingsRes.json() : null;

    const mappedMenu =
      menusJson && Array.isArray(menusJson.primary) && menusJson.primary.length > 0
        ? menusJson.primary.map((item) => ({
            label: item.title || item.label || 'Link',
            url: toRelativeAppPath(item.url || '/'),
            children: Array.isArray(item.children)
              ? item.children.map((child) => ({
                  label: child.title || child.label || 'Item',
                  url: toRelativeAppPath(child.url || '/'),
                }))
              : undefined,
          }))
        : DEFAULT_NAV_MENU;

    const wpProducts = Array.isArray(catalogJson.products) ? catalogJson.products : [];
    const wpBySlug = new Map();
    const wpBySku = new Map();
    const wpByName = new Map();
    for (const wp of wpProducts) {
      if (!wp || !wp.slug) continue;
      if (!wpBySlug.has(normalizeKey(wp.slug))) wpBySlug.set(normalizeKey(wp.slug), wp);
      if (wp.sku && !wpBySku.has(normalizeKey(wp.sku))) wpBySku.set(normalizeKey(wp.sku), wp);
      if (wp.name && !wpByName.has(normalizeKey(wp.name))) wpByName.set(normalizeKey(wp.name), wp);
    }

    const seenSlugs = new Set();
    const seenBaseSlugs = new Set();
    const seenSkus = new Set();
    const seenNames = new Set();

    const mergedStarter = DEFAULT_PRODUCTS.map((starter) => {
      const wpMatch =
        wpBySlug.get(normalizeKey(starter.slug)) ||
        (starter.sku && wpBySku.get(normalizeKey(starter.sku))) ||
        wpByName.get(normalizeKey(starter.name));
      seenSlugs.add(normalizeKey(starter.slug));
      seenBaseSlugs.add(stripSlugSuffix(starter.slug));
      if (starter.sku) seenSkus.add(normalizeKey(starter.sku));
      if (starter.code) seenSkus.add(normalizeKey(starter.code));
      if (starter.name) seenNames.add(normalizeKey(starter.name));
      return wpMatch ? mergeStarterWithLiveWpProduct(starter, wpMatch) : starter;
    });

    // Include any unique new products created manually in WordPress WooCommerce Admin (zero duplicate merge!).
    const customWpProducts = [];
    for (const wpProd of wpProducts) {
      if (!wpProd || !wpProd.slug) continue;
      const slugKey = normalizeKey(wpProd.slug);
      const baseSlugKey = stripSlugSuffix(wpProd.slug);
      const skuKey = normalizeKey(wpProd.sku || wpProd.code);
      const nameKey = normalizeKey(wpProd.name);

      if (
        seenSlugs.has(slugKey) ||
        seenBaseSlugs.has(baseSlugKey) ||
        (skuKey && seenSkus.has(skuKey)) ||
        (nameKey && seenNames.has(nameKey))
      ) {
        continue;
      }

      seenSlugs.add(slugKey);
      seenBaseSlugs.add(baseSlugKey);
      if (skuKey) seenSkus.add(skuKey);
      if (nameKey) seenNames.add(nameKey);
      customWpProducts.push(normalizeCustomWpProduct(wpProd));
    }

    const allProducts = [...mergedStarter, ...customWpProducts];

    const mergedCategories = PRIMARY_CATEGORIES.map((cat) => {
      const matchingCount = allProducts.filter((p) => p.category_slug === cat.slug).length;
      return {
        ...cat,
        product_count: matchingCount > 0 ? matchingCount : cat.product_count,
      };
    });

    const resolvedSlider =
      sliderJson && Array.isArray(sliderJson.slides) && sliderJson.slides.length > 0
        ? sliderJson
        : Array.isArray(catalogJson.slides) && catalogJson.slides.length > 0
          ? {
              settings: catalogJson.slider_settings || DEFAULT_SLIDER_DATA.settings,
              slides: catalogJson.slides,
            }
          : DEFAULT_SLIDER_DATA;

    const resolvedPagesMedia =
      pagesJson && typeof pagesJson === 'object'
        ? pagesJson
        : catalogJson.pages_media && typeof catalogJson.pages_media === 'object'
          ? catalogJson.pages_media
          : {};

    const resolvedImageSettings =
      imgSettingsJson && typeof imgSettingsJson === 'object'
        ? imgSettingsJson
        : catalogJson.image_settings && typeof catalogJson.image_settings === 'object'
          ? catalogJson.image_settings
          : null;

    return {
      categories: mergedCategories,
      products: allProducts,
      navMenu: mappedMenu,
      sliderData: resolvedSlider,
      pagesMedia: resolvedPagesMedia,
      imageSettings: resolvedImageSettings,
      source: 'wordpress',
    };
  } catch {
    return {
      categories: PRIMARY_CATEGORIES,
      products: DEFAULT_PRODUCTS,
      navMenu: DEFAULT_NAV_MENU,
      sliderData: DEFAULT_SLIDER_DATA,
      pagesMedia: {},
      source: 'local',
    };
  }
}

export async function submitProductReview(slug, review) {
  if (!WP_BASE_URL || !slug) {
    return null;
  }
  try {
    const res = await fetchWithTimeout(`${WP_BASE_URL}/wp-json/jt/v1/products/${encodeURIComponent(slug)}/reviews`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(review),
    });
    if (!res.ok) return null;
    return await res.json();
  } catch {
    return null;
  }
}

export async function submitOrderToWordPress(orderInput) {
  if (!WP_BASE_URL) {
    return null;
  }
  try {
    const res = await fetchWithTimeout(`${WP_BASE_URL}/wp-json/jt/v1/orders`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        customerName: orderInput.customerName,
        phone: orderInput.phone,
        address: orderInput.address,
        state: orderInput.state,
        city: orderInput.city,
        paymentMethod: orderInput.paymentMethod || 'COD',
        items: (orderInput.items || []).map((item) => ({
          productId: item.productId,
          code: item.code,
          slug: item.slug,
          name: item.name,
          color: item.color,
          quantity: item.quantity,
          price: item.price,
        })),
      }),
    }, 8000);
    if (!res.ok) return null;
    return await res.json();
  } catch {
    return null;
  }
}

export async function trackOrderInWordPress(orderNumber) {
  if (!WP_BASE_URL || !orderNumber) {
    return null;
  }
  try {
    const res = await fetchWithTimeout(
      `${WP_BASE_URL}/wp-json/jt/v1/orders/track?order=${encodeURIComponent(orderNumber.trim())}`,
      {},
      5000
    );
    if (!res.ok) return null;
    return await res.json();
  } catch {
    return null;
  }
}

export async function submitContactInquiry(payload) {
  if (!WP_BASE_URL) {
    return null;
  }
  try {
    const res = await fetchWithTimeout(
      `${WP_BASE_URL}/wp-json/jt/v1/contact`,
      {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload),
      },
      5000
    );
    if (!res.ok) return null;
    return await res.json();
  } catch {
    return null;
  }
}
