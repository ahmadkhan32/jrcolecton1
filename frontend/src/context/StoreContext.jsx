import { createContext, useEffect, useMemo, useState } from 'react';
import {
  DEFAULT_NAV_MENU,
  DEFAULT_PRODUCTS,
  PRIMARY_CATEGORIES,
} from '../data/catalog';
import { fetchStorefrontData } from '../services/catalogService';

export const StoreContext = createContext(undefined);

const CART_STORAGE_KEY = 'jt_collections_unstitched_cart_v2';
const ORDERS_STORAGE_KEY = 'jt_collections_unstitched_orders_v2';

export function StoreProvider({ children }) {
  const [categories, setCategories] = useState(PRIMARY_CATEGORIES);
  const [products, setProducts] = useState(DEFAULT_PRODUCTS);
  const [navMenu, setNavMenu] = useState(DEFAULT_NAV_MENU);
  const [dataSource, setDataSource] = useState('local');

  const [cart, setCart] = useState(() => {
    try {
      const saved = localStorage.getItem(CART_STORAGE_KEY);
      return saved ? JSON.parse(saved) : [];
    } catch {
      return [];
    }
  });

  const [orders, setOrders] = useState(() => {
    try {
      const saved = localStorage.getItem(ORDERS_STORAGE_KEY);
      return saved ? JSON.parse(saved) : [];
    } catch {
      return [];
    }
  });

  const [isCartOpen, setIsCartOpen] = useState(false);
  const [toastMessage, setToastMessage] = useState(null);

  useEffect(() => {
    let active = true;
    fetchStorefrontData().then((res) => {
      if (!active) return;
      setCategories(res.categories);
      setProducts(res.products);
      setNavMenu(res.navMenu);
      setDataSource(res.source);
    });
    return () => {
      active = false;
    };
  }, []);

  useEffect(() => {
    try {
      localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(cart));
    } catch {
      // Ignore storage quota issues.
    }
  }, [cart]);

  useEffect(() => {
    try {
      localStorage.setItem(ORDERS_STORAGE_KEY, JSON.stringify(orders));
    } catch {
      // Ignore storage quota issues.
    }
  }, [orders]);

  const showToast = (msg) => {
    setToastMessage(msg);
    window.setTimeout(() => {
      setToastMessage((prev) => (prev === msg ? null : prev));
    }, 3200);
  };

  const addToCart = (product, options = {}, openDrawer = true) => {
    if (!product.in_stock || product.price === null) return;
    const color = options.color || product.colors[0] || 'As Shown';
    const qty = Math.max(1, options.quantity || 1);

    setCart((prev) => {
      const idx = prev.findIndex(
        (item) => item.productId === product.id && item.color === color
      );
      if (idx >= 0) {
        const updated = [...prev];
        updated[idx] = { ...updated[idx], quantity: updated[idx].quantity + qty };
        return updated;
      }
      return [
        ...prev,
        {
          productId: product.id,
          code: product.code,
          slug: product.slug,
          name: product.name,
          category: product.category,
          pieces: product.pieces,
          price: product.price,
          image_url: product.image_urls[0],
          color,
          quantity: qty,
        },
      ];
    });

    showToast(`${product.code} added to bag`);
    if (openDrawer) {
      setIsCartOpen(true);
    }
  };

  const updateQuantity = (productId, color, quantity) => {
    if (quantity <= 0) {
      removeFromCart(productId, color);
      return;
    }
    setCart((prev) =>
      prev.map((item) =>
        item.productId === productId && item.color === color
          ? { ...item, quantity }
          : item
      )
    );
  };

  const removeFromCart = (productId, color) => {
    setCart((prev) =>
      prev.filter((item) => !(item.productId === productId && item.color === color))
    );
  };

  const clearCart = () => setCart([]);

  const placeOrder = (orderInput) => {
    const newOrder = {
      ...orderInput,
      id: `JT-${Math.floor(100000 + Math.random() * 900000)}`,
      createdAt: new Date().toISOString(),
      status: 'Confirmed',
    };
    setOrders((prev) => [newOrder, ...prev]);
    setCart([]);
    return newOrder;
  };

  const cartCount = useMemo(() => cart.reduce((sum, item) => sum + item.quantity, 0), [cart]);
  const cartSubtotal = useMemo(
    () => cart.reduce((sum, item) => sum + item.price * item.quantity, 0),
    [cart]
  );

  return (
    <StoreContext.Provider
      value={{
        categories,
        products,
        navMenu,
        dataSource,
        cart,
        cartCount,
        cartSubtotal,
        isCartOpen,
        setIsCartOpen,
        addToCart,
        updateQuantity,
        removeFromCart,
        clearCart,
        orders,
        placeOrder,
        toastMessage,
        showToast,
      }}
    >
      {children}
    </StoreContext.Provider>
  );
}
