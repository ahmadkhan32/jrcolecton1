import { BrowserRouter, Route, Routes } from 'react-router-dom';
import { StoreProvider } from './context/StoreContext.jsx';
import { CartDrawer } from './components/CartDrawer.jsx';
import { QuickBuyModal } from './components/QuickBuyModal.jsx';
import { Toast } from './components/Toast.jsx';
import { HomePage } from './pages/HomePage.jsx';
import { ShopPage } from './pages/ShopPage.jsx';
import { ProductDetailPage } from './pages/ProductDetailPage.jsx';
import { CartPage } from './pages/CartPage.jsx';
import { CheckoutPage } from './pages/CheckoutPage.jsx';
import { MyAccountPage } from './pages/MyAccountPage.jsx';
import { WishlistPage } from './pages/WishlistPage.jsx';
import { TrackOrderPage } from './pages/TrackOrderPage.jsx';
import { AboutPage } from './pages/AboutPage.jsx';
import { ContactPage } from './pages/ContactPage.jsx';
import { BlogPage, SingleBlogPage } from './pages/BlogPage.jsx';
import { ForgotPasswordPage, LoginPage } from './pages/AuthPages.jsx';
import { PolicyPage } from './pages/PolicyPage.jsx';
import { NotFoundPage } from './pages/NotFoundPage.jsx';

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
          <Route path="/my-account" element={<MyAccountPage />} />
          <Route path="/my-account/" element={<MyAccountPage />} />
          <Route path="/wishlist" element={<WishlistPage />} />
          <Route path="/wishlist/" element={<WishlistPage />} />
          <Route path="/track-order" element={<TrackOrderPage />} />
          <Route path="/track-order/" element={<TrackOrderPage />} />
          <Route path="/about-us" element={<AboutPage />} />
          <Route path="/about-us/" element={<AboutPage />} />
          <Route path="/about" element={<AboutPage />} />
          <Route path="/about/" element={<AboutPage />} />
          <Route path="/contact" element={<ContactPage />} />
          <Route path="/contact/" element={<ContactPage />} />
          <Route path="/contact-us" element={<ContactPage />} />
          <Route path="/contact-us/" element={<ContactPage />} />
          <Route path="/blog" element={<BlogPage />} />
          <Route path="/blog/" element={<BlogPage />} />
          <Route path="/blog/:slug" element={<SingleBlogPage />} />
          <Route path="/blog/:slug/" element={<SingleBlogPage />} />
          <Route path="/login" element={<LoginPage />} />
          <Route path="/login/" element={<LoginPage />} />
          <Route path="/register" element={<LoginPage />} />
          <Route path="/register/" element={<LoginPage />} />
          <Route path="/forgot-password" element={<ForgotPasswordPage />} />
          <Route path="/forgot-password/" element={<ForgotPasswordPage />} />
          <Route path="/faq" element={<PolicyPage pageType="faq" />} />
          <Route path="/faq/" element={<PolicyPage pageType="faq" />} />
          <Route path="/shipping-policy" element={<PolicyPage pageType="shipping-policy" />} />
          <Route path="/shipping-policy/" element={<PolicyPage pageType="shipping-policy" />} />
          <Route path="/returns-policy" element={<PolicyPage pageType="returns-policy" />} />
          <Route path="/returns-policy/" element={<PolicyPage pageType="returns-policy" />} />
          <Route path="/refund-policy" element={<PolicyPage pageType="returns-policy" />} />
          <Route path="/refund-policy/" element={<PolicyPage pageType="returns-policy" />} />
          <Route path="/privacy-policy" element={<PolicyPage pageType="privacy-policy" />} />
          <Route path="/privacy-policy/" element={<PolicyPage pageType="privacy-policy" />} />
          <Route path="*" element={<NotFoundPage />} />
        </Routes>
        <CartDrawer />
        <QuickBuyModal />
        <Toast />
      </StoreProvider>
    </BrowserRouter>
  );
}

export default App;
