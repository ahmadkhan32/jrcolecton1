import { createContext, useEffect, useMemo, useState } from 'react';
import {
  DEFAULT_NAV_MENU,
  DEFAULT_PRODUCTS,
  DEFAULT_PRODUCT_REVIEWS,
  PRIMARY_CATEGORIES,
} from '../data/catalog';
import {
  fetchStorefrontData,
  submitOrderToWordPress,
  submitProductReview,
} from '../services/catalogService';

export const StoreContext = createContext(undefined);

const CART_STORAGE_KEY = 'jt_collections_unstitched_cart_v2';
const ORDERS_STORAGE_KEY = 'jt_collections_unstitched_orders_v2';
const REVIEWS_STORAGE_KEY = 'jt_collections_unstitched_reviews_v1';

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

  const [customReviews, setCustomReviews] = useState(() => {
    try {
      const saved = localStorage.getItem(REVIEWS_STORAGE_KEY);
      return saved ? JSON.parse(saved) : {};
    } catch {
      return {};
    }
  });

  const [isCartOpen, setIsCartOpen] = useState(false);
  const [quickBuyItem, setQuickBuyItem] = useState(null);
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

  useEffect(() => {
    try {
      localStorage.setItem(REVIEWS_STORAGE_KEY, JSON.stringify(customReviews));
    } catch {
      // Ignore storage quota issues.
    }
  }, [customReviews]);

  const showToast = (msg) => {
    setToastMessage(msg);
    window.setTimeout(() => {
      setToastMessage((prev) => (prev === msg ? null : prev));
    }, 3200);
  };

  const addToCart = (product, options = {}, openDrawer = true) => {
    if (!product || !product.in_stock || product.price === null) return;
    const color = options.color || product.colors?.[0] || 'As Shown';
    const qty = Math.max(1, options.quantity || 1);

    setCart((prev) => {
      const idx = prev.findIndex(
        (item) =>
          (item.slug && product.slug ? item.slug === product.slug : item.productId === product.id) &&
          item.color === color
      );
      if (idx >= 0) {
        const updated = [...prev];
        updated[idx] = {
          ...updated[idx],
          productId: product.id || updated[idx].productId,
          price: product.price,
          quantity: updated[idx].quantity + qty,
        };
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
          image_url: product.image_urls?.[0] || '/images/products/ap-1512-dhanak-ivory-blue.jpg',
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

  const openQuickBuy = (product, options = {}) => {
    if (!product || !product.in_stock || product.price === null) return;
    setIsCartOpen(false);
    setQuickBuyItem({
      product,
      color: options.color || product.colors?.[0] || 'As Shown',
      quantity: Math.max(1, options.quantity || 1),
    });
  };

  const placeOrder = async (orderInput) => {
    const remoteRes = await submitOrderToWordPress(orderInput);
    const orderId =
      remoteRes && remoteRes.order_number
        ? String(remoteRes.order_number)
        : `JT-${Math.floor(100000 + Math.random() * 900000)}`;

    const newOrder = {
      ...orderInput,
      id: orderId,
      wcOrderId: remoteRes?.order_id || null,
      wcOrderNumber: remoteRes?.order_number || null,
      createdAt: new Date().toISOString(),
      status: remoteRes?.status || 'Confirmed',
    };
    setOrders((prev) => [newOrder, ...prev]);
    if (orderInput.clearExistingCart !== false) {
      setCart([]);
    }
    showToast(`Order #${orderId} confirmed!`);
    return newOrder;
  };

  const getProductReviews = (product) => {
    if (!product) return DEFAULT_PRODUCT_REVIEWS;
    const localList = (customReviews[product.slug] || []).map((r) => ({
      ...r,
      isEditable: true,
    }));
    const apiList = Array.isArray(product.reviews) ? product.reviews : [];
    return [...localList, ...(apiList.length > 0 ? apiList : DEFAULT_PRODUCT_REVIEWS)];
  };

  const addProductReview = async (productSlug, input) => {
    const newReview = {
      id: `rev-${Date.now()}`,
      author: input.author.trim() || 'Verified Customer',
      city: input.city?.trim() || 'Pakistan',
      rating: Math.min(5, Math.max(1, Number(input.rating) || 5)),
      date: new Date().toISOString().slice(0, 10),
      comment: input.comment.trim(),
      verified: true,
      isEditable: true,
    };

    setCustomReviews((prev) => ({
      ...prev,
      [productSlug]: [newReview, ...(prev[productSlug] || [])],
    }));

    showToast('Thank you! Your review has been published.');
    await submitProductReview(productSlug, newReview);
    return newReview;
  };

  const updateProductReview = (productSlug, reviewId, patch) => {
    setCustomReviews((prev) => ({
      ...prev,
      [productSlug]: (prev[productSlug] || []).map((rev) =>
        rev.id === reviewId
          ? {
              ...rev,
              author: (patch.author ?? rev.author).trim() || rev.author,
              city: (patch.city ?? rev.city).trim(),
              rating: Math.min(5, Math.max(1, Number(patch.rating ?? rev.rating) || 5)),
              comment: (patch.comment ?? rev.comment).trim() || rev.comment,
            }
          : rev
      ),
    }));
    showToast('Review updated');
  };

  const deleteProductReview = (productSlug, reviewId) => {
    setCustomReviews((prev) => ({
      ...prev,
      [productSlug]: (prev[productSlug] || []).filter((rev) => rev.id !== reviewId),
    }));
    showToast('Review deleted');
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
        quickBuyItem,
        setQuickBuyItem,
        openQuickBuy,
        addToCart,
        updateQuantity,
        removeFromCart,
        clearCart,
        orders,
        placeOrder,
        getProductReviews,
        addProductReview,
        updateProductReview,
        deleteProductReview,
        toastMessage,
        showToast,
      }}
    >
      {children}
    </StoreContext.Provider>
  );
}
