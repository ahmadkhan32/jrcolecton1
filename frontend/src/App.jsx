import { BrowserRouter, Navigate, Route, Routes } from 'react-router-dom';
import { StoreProvider } from './context/StoreContext.jsx';
import { CartDrawer } from './components/CartDrawer.jsx';
import { QuickBuyModal } from './components/QuickBuyModal.jsx';
import { Toast } from './components/Toast.jsx';
import { HomePage } from './pages/HomePage.jsx';
import { ShopPage } from './pages/ShopPage.jsx';
import { ProductDetailPage } from './pages/ProductDetailPage.jsx';
import { CartPage } from './pages/CartPage.jsx';
import { CheckoutPage } from './pages/CheckoutPage.jsx';
import { ContactPage } from './pages/ContactPage.jsx';

export function App() {
  return (
    <BrowserRouter>
      <StoreProvider>
        <Routes>
          <Route path="/" element={<HomePage />} />
          <Route path="/shop" element={<ShopPage />} />
          <Route path="/shop/" element={<ShopPage />} />
          <Route path="/product-category/:slug" element={<ShopPage />} />
          <Route path="/product-category/:slug/" element={<ShopPage />} />
          <Route path="/product/:slug" element={<ProductDetailPage />} />
          <Route path="/product/:slug/" element={<ProductDetailPage />} />
          <Route path="/cart" element={<CartPage />} />
          <Route path="/cart/" element={<CartPage />} />
          <Route path="/checkout" element={<CheckoutPage />} />
          <Route path="/checkout/" element={<CheckoutPage />} />
          <Route path="/contact" element={<ContactPage />} />
          <Route path="/contact/" element={<ContactPage />} />
          <Route path="/contact-us" element={<ContactPage />} />
          <Route path="/contact-us/" element={<ContactPage />} />
          <Route path="*" element={<Navigate to="/" replace />} />
        </Routes>
        <CartDrawer />
        <QuickBuyModal />
        <Toast />
      </StoreProvider>
    </BrowserRouter>
  );
}

export default App;
