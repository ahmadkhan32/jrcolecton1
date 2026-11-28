import {
  DEFAULT_NAV_MENU,
  DEFAULT_PRODUCTS,
  PRIMARY_CATEGORIES,
  TESTIMONIALS,
} from '../data/catalog';
import type { CategoryItem, NavItem, ProductItem, TestimonialItem } from '../types/catalog';

interface WpCatalogPayload {
  categories?: CategoryItem[];
  products?: ProductItem[];
  testimonials?: TestimonialItem[];
}

interface WpMenuNode {
  title?: string;
  label?: string;
  url?: string;
  children?: WpMenuNode[];
}

const WP_BASE_URL = (import.meta.env.VITE_WP_API_URL as string | undefined)?.replace(/\/$/, '') || '';

function toRelativeAppPath(url: string): string {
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

export async function fetchStorefrontData(): Promise<{
  categories: CategoryItem[];
  products: ProductItem[];
  testimonials: TestimonialItem[];
  navMenu: NavItem[];
  source: 'wordpress' | 'local';
}> {
  if (!WP_BASE_URL) {
    return {
      categories: PRIMARY_CATEGORIES,
      products: DEFAULT_PRODUCTS,
      testimonials: TESTIMONIALS,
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

    const catalogJson = (await catalogRes.json()) as WpCatalogPayload;
    const menusJson = menusRes.ok ? ((await menusRes.json()) as { primary?: WpMenuNode[] }) : null;

    const mappedMenu: NavItem[] =
      menusJson?.primary && menusJson.primary.length > 0
        ? menusJson.primary.map((item) => ({
            label: item.title || item.label || 'Link',
            url: toRelativeAppPath(item.url || '/'),
            children: item.children?.map((child) => ({
              label: child.title || child.label || 'Item',
              url: toRelativeAppPath(child.url || '/'),
            })),
          }))
        : DEFAULT_NAV_MENU;

    return {
      categories:
        catalogJson.categories && catalogJson.categories.length > 0
          ? catalogJson.categories
          : PRIMARY_CATEGORIES,
      products:
        catalogJson.products && catalogJson.products.length > 0
          ? catalogJson.products.map((p) => ({
              ...p,
              product_url: toRelativeAppPath(p.product_url || `/product/${p.slug}/`),
            }))
          : DEFAULT_PRODUCTS,
      testimonials:
        catalogJson.testimonials && catalogJson.testimonials.length > 0
          ? catalogJson.testimonials
          : TESTIMONIALS,
      navMenu: mappedMenu,
      source: 'wordpress',
    };
  } catch {
    return {
      categories: PRIMARY_CATEGORIES,
      products: DEFAULT_PRODUCTS,
      testimonials: TESTIMONIALS,
      navMenu: DEFAULT_NAV_MENU,
      source: 'local',
    };
  }
}
