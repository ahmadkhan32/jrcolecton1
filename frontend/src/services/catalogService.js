import {
  DEFAULT_NAV_MENU,
  DEFAULT_PRODUCTS,
  PRIMARY_CATEGORIES,
} from '../data/catalog';

const WP_BASE_URL = (import.meta.env.VITE_WP_API_URL || '').replace(/\/$/, '');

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

export async function fetchStorefrontData() {
  if (!WP_BASE_URL) {
    return {
      categories: PRIMARY_CATEGORIES,
      products: DEFAULT_PRODUCTS,
      navMenu: DEFAULT_NAV_MENU,
      source: 'local',
    };
  }

  try {
    const [catalogRes, menusRes] = await Promise.all([
      fetch(`${WP_BASE_URL}/wp-json/jt/v1/catalog`),
      fetch(`${WP_BASE_URL}/wp-json/jt/v1/menus`),
    ]);

    if (!catalogRes.ok) {
      throw new Error('WP REST catalog unavailable');
    }

    const catalogJson = await catalogRes.json();
    const menusJson = menusRes.ok ? await menusRes.json() : null;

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

    return {
      categories:
        Array.isArray(catalogJson.categories) && catalogJson.categories.length > 0
          ? catalogJson.categories
          : PRIMARY_CATEGORIES,
      products:
        Array.isArray(catalogJson.products) && catalogJson.products.length > 0
          ? catalogJson.products.map((p) => ({
              ...p,
              product_url: toRelativeAppPath(p.product_url || `/product/${p.slug}/`),
            }))
          : DEFAULT_PRODUCTS,
      navMenu: mappedMenu,
      source: 'wordpress',
    };
  } catch {
    return {
      categories: PRIMARY_CATEGORIES,
      products: DEFAULT_PRODUCTS,
      navMenu: DEFAULT_NAV_MENU,
      source: 'local',
    };
  }
}

export async function submitProductReview(slug, review) {
  if (!WP_BASE_URL || !slug) {
    return null;
  }
  try {
    const res = await fetch(`${WP_BASE_URL}/wp-json/jt/v1/products/${encodeURIComponent(slug)}/reviews`, {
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
    const res = await fetch(`${WP_BASE_URL}/wp-json/jt/v1/orders`, {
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
    });
    if (!res.ok) return null;
    return await res.json();
  } catch {
    return null;
  }
}
