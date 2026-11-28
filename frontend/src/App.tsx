import { BrowserRouter, Navigate, Route, Routes } from 'react-router-dom';
import { StoreProvider } from './context/StoreContext';
import { CartDrawer } from './components/CartDrawer';
import { Toast } from './components/Toast';
import { HomePage } from './pages/HomePage';
import { ShopPage } from './pages/ShopPage';
import { CategoryPage } from './pages/CategoryPage';
import { CollectionListingPage } from './pages/CollectionListingPage';
import { ProductDetailPage } from './pages/ProductDetailPage';
import { AboutPage } from './pages/AboutPage';
import { ContactPage } from './pages/ContactPage';
import { CartPage } from './pages/CartPage';
import { CheckoutPage } from './pages/CheckoutPage';
import { MyAccountPage } from './pages/MyAccountPage';
import { SupportPage } from './pages/SupportPage';

export function App() {
  return (
    <BrowserRouter>
      <StoreProvider>
        <Routes>
          <Route path="/" element={<HomePage />} />
          <Route path="/shop" element={<ShopPage />} />
          <Route path="/shop/" element={<ShopPage />} />
          <Route path="/product-category/:slug" element={<CategoryPage />} />
          <Route path="/product-category/:slug/" element={<CategoryPage />} />
          <Route path="/new-arrivals" element={<CollectionListingPage mode="new-arrivals" />} />
          <Route path="/new-arrivals/" element={<CollectionListingPage mode="new-arrivals" />} />
          <Route path="/best-sellers" element={<CollectionListingPage mode="best-sellers" />} />
          <Route path="/best-sellers/" element={<CollectionListingPage mode="best-sellers" />} />
          <Route path="/product/:slug" element={<ProductDetailPage />} />
          <Route path="/product/:slug/" element={<ProductDetailPage />} />
          <Route path="/about-us" element={<AboutPage variant="about" />} />
          <Route path="/about-us/" element={<AboutPage variant="about" />} />
          <Route path="/our-story" element={<AboutPage variant="story" />} />
          <Route path="/our-story/" element={<AboutPage variant="story" />} />
          <Route path="/contact-us" element={<ContactPage />} />
          <Route path="/contact-us/" element={<ContactPage />} />
          <Route path="/cart" element={<CartPage />} />
          <Route path="/cart/" element={<CartPage />} />
          <Route path="/checkout" element={<CheckoutPage />} />
          <Route path="/checkout/" element={<CheckoutPage />} />
          <Route path="/my-account" element={<MyAccountPage />} />
          <Route path="/my-account/" element={<MyAccountPage />} />
          <Route path="/shipping-policy" element={<SupportPage type="shipping" />} />
          <Route path="/shipping-policy/" element={<SupportPage type="shipping" />} />
          <Route path="/return-policy" element={<SupportPage type="returns" />} />
          <Route path="/return-policy/" element={<SupportPage type="returns" />} />
          <Route path="/privacy-policy" element={<SupportPage type="privacy" />} />
          <Route path="/privacy-policy/" element={<SupportPage type="privacy" />} />
          <Route path="/faqs" element={<SupportPage type="faqs" />} />
          <Route path="/faqs/" element={<SupportPage type="faqs" />} />
          <Route path="*" element={<Navigate to="/" replace />} />
        </Routes>
        <CartDrawer />
        <Toast />
      </StoreProvider>
    </BrowserRouter>
  );
}

export default App;
