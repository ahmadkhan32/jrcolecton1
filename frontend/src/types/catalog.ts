export type CategorySlug = 'khadar' | 'lelan' | 'dhank';

export interface CategoryItem {
  id: string;
  name: string;
  slug: CategorySlug;
  description: string;
  fabric: string;
  image_url: string;
  category_url: string;
  product_count: number;
}

export interface ProductItem {
  id: string;
  name: string;
  slug: string;
  category: 'Khadar' | 'Lelan' | 'Dhank';
  category_slug: CategorySlug;
  description: string;
  price: number;
  regular_price: number | null;
  currency: 'PKR';
  sku: string;
  fabric: string;
  sizes: string[];
  colors: string[];
  availability: 'In stock' | 'Out of stock';
  in_stock: boolean;
  stock: number;
  image_urls: string[];
  product_url: string;
  rating: number | null;
  review_count: number;
  brand: 'JT Collections';
  is_featured: boolean;
  is_new_arrival: boolean;
  is_best_seller: boolean;
  is_offer: boolean;
  includes?: string[];
  care_instructions?: string;
}

export interface NavItem {
  label: string;
  url: string;
  children?: { label: string; url: string }[];
}

export interface TestimonialItem {
  id: string;
  name: string;
  location: string;
  collection: string;
  rating: number;
  quote: string;
}

export interface CartLineItem {
  productId: string;
  slug: string;
  name: string;
  category: string;
  price: number;
  image_url: string;
  size: string;
  color: string;
  quantity: number;
}

export interface OrderRecord {
  id: string;
  createdAt: string;
  customerName: string;
  phone: string;
  email: string;
  city: string;
  address: string;
  paymentMethod: 'COD' | 'Bank Transfer';
  items: CartLineItem[];
  subtotal: number;
  shippingFee: number;
  total: number;
  status: 'Confirmed' | 'Processing';
}
