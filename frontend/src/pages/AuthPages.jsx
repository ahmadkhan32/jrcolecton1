import { useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { Navbar } from '../components/Navbar';
import { Footer } from '../components/Footer';
import { BotanicalCorner } from '../components/BrandOrnament';
import { useStore } from '../hooks/useStore';
import { STORE_CONTACT } from '../data/editorial';

export function LoginPage() {
  const { loginUser, registerUser, getPageMedia } = useStore();
  const loginMedia = getPageMedia('login');
  const navigate = useNavigate();
  const [mode, setMode] = useState('login'); // 'login' | 'register'
  const [name, setName] = useState('');
  const [phone, setPhone] = useState('');
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');

  const handleSubmit = (e) => {
    e.preventDefault();
    if (mode === 'login') {
      loginUser({ email, name });
    } else {
      registerUser({ name, email, phone });
    }
    navigate('/my-account/');
  };

  return (
    <div className="flex flex-col min-h-screen bg-ivory-soft">
      <Navbar />
      <main className="flex-1 py-10 sm:py-14 relative overflow-hidden">
        <BotanicalCorner position="top-left" />
        <BotanicalCorner position="top-right" />
        <div className="relative max-w-4xl mx-auto px-4 sm:px-6">
          <div className="bg-white border border-stone-border rounded-2xl overflow-hidden shadow-lg grid grid-cols-1 md:grid-cols-12">
            {/* Left Portrait Showcase */}
            <div className="md:col-span-5 bg-navy-950 relative min-h-[260px]">
              <img
                src={loginMedia?.sectionImage || loginMedia?.desktopBanner || '/images/products/aneelas-5b-dhanak-maroon.jpg'}
                alt="JT Collections"
                className="w-full h-full object-cover object-top"
              />
            </div>

            {/* Right Auth Panel */}
            <div className="md:col-span-7 p-6 sm:p-10">
              <img
                src="/logo.png"
                alt="JT Collections — Your Identity, Our Design"
                className="h-11 w-auto object-contain mb-4"
              />
              <div className="flex gap-2 mb-6 border-b border-stone-border pb-3">
                <button
                  type="button"
                  onClick={() => setMode('login')}
                  className={`px-4 py-2 rounded-lg text-xs font-bold uppercase tracking-wider cursor-pointer ${
                    mode === 'login' ? 'bg-navy-950 text-white' : 'text-slate-600'
                  }`}
                >
                  Sign In
                </button>
                <button
                  type="button"
                  onClick={() => setMode('register')}
                  className={`px-4 py-2 rounded-lg text-xs font-bold uppercase tracking-wider cursor-pointer ${
                    mode === 'register' ? 'bg-navy-950 text-white' : 'text-slate-600'
                  }`}
                >
                  Create Account
                </button>
              </div>

              <h1 className="font-display text-3xl font-bold text-navy-950 mb-1">
                {mode === 'login' ? 'Welcome Back!' : 'Create Account'}
              </h1>
              <p className="text-xs text-slate-500 mb-6">
                {mode === 'login'
                  ? 'Sign in to manage orders, delivery addresses, and wishlist'
                  : 'Register for faster Cash on Delivery checkout & order history'}
              </p>

              <form onSubmit={handleSubmit} className="space-y-4">
                {mode === 'register' && (
                  <>
                    <label className="block text-xs font-bold text-navy-950">
                      Full Name *
                      <input
                        type="text"
                        required
                        value={name}
                        onChange={(e) => setName(e.target.value)}
                        placeholder="Ayesha Khan"
                        className="mt-1 w-full border border-stone-border rounded-lg px-3.5 py-2.5 text-sm font-normal"
                      />
                    </label>
                    <label className="block text-xs font-bold text-navy-950">
                      WhatsApp / Phone Number *
                      <input
                        type="tel"
                        required
                        value={phone}
                        onChange={(e) => setPhone(e.target.value)}
                        placeholder={STORE_CONTACT.phone}
                        className="mt-1 w-full border border-stone-border rounded-lg px-3.5 py-2.5 text-sm font-normal"
                      />
                    </label>
                  </>
                )}

                <label className="block text-xs font-bold text-navy-950">
                  Email Address *
                  <input
                    type="email"
                    required
                    value={email}
                    onChange={(e) => setEmail(e.target.value)}
                    placeholder={STORE_CONTACT.email}
                    className="mt-1 w-full border border-stone-border rounded-lg px-3.5 py-2.5 text-sm font-normal"
                  />
                </label>

                <label className="block text-xs font-bold text-navy-950">
                  Password *
                  <input
                    type="password"
                    required
                    value={password}
                    onChange={(e) => setPassword(e.target.value)}
                    placeholder="Enter password"
                    className="mt-1 w-full border border-stone-border rounded-lg px-3.5 py-2.5 text-sm font-normal"
                  />
                </label>

                <div className="flex items-center justify-between text-xs">
                  <label className="inline-flex items-center gap-2 text-slate-600 cursor-pointer">
                    <input type="checkbox" className="accent-[#071F35]" /> Remember me
                  </label>
                  <Link to="/forgot-password/" className="font-semibold text-gold-600 hover:underline">
                    Forgot password?
                  </Link>
                </div>

                <button
                  type="submit"
                  className="w-full bg-gold-500 hover:bg-gold-600 text-white py-3 rounded-lg text-sm font-bold cursor-pointer transition-colors"
                >
                  {mode === 'login' ? 'Sign In' : 'Create Account'}
                </button>
              </form>
            </div>
          </div>
        </div>
      </main>
      <Footer />
    </div>
  );
}

export function ForgotPasswordPage() {
  const { showToast, getPageMedia } = useStore();
  const forgotMedia = getPageMedia('forgot-password');
  const [email, setEmail] = useState('');
  const [sent, setSent] = useState(false);

  const handleSubmit = (e) => {
    e.preventDefault();
    if (!email.trim()) return;
    setSent(true);
    showToast('Password reset link instructions sent!');
  };

  return (
    <div className="flex flex-col min-h-screen bg-ivory-soft">
      <Navbar />
      <main className="flex-1 py-10 sm:py-14 relative overflow-hidden">
        <BotanicalCorner position="top-left" />
        <BotanicalCorner position="top-right" />
        <div className="relative max-w-4xl mx-auto px-4 sm:px-6">
          <div className="bg-white border border-stone-border rounded-2xl overflow-hidden shadow-lg grid grid-cols-1 md:grid-cols-12">
            <div className="md:col-span-5 bg-navy-950 relative min-h-[260px]">
              <img
                src={forgotMedia?.sectionImage || forgotMedia?.desktopBanner || '/images/products/d-6739-khaddar-olive-gold.jpg'}
                alt="JT Collections Khaddar"
                className="w-full h-full object-cover object-top"
              />
            </div>

            <div className="md:col-span-7 p-6 sm:p-10 flex flex-col justify-center">
              <img
                src="/logo.png"
                alt="JT Collections — Your Identity, Our Design"
                className="h-11 w-auto object-contain self-start mb-4"
              />
              <h1 className="font-display text-3xl font-bold text-navy-950 mb-1">
                Forgot Password?
              </h1>
              <p className="text-xs text-slate-500 mb-6">
                Enter your account email to receive password recovery instructions.
              </p>

              <form onSubmit={handleSubmit} className="space-y-4">
                <label className="block text-xs font-bold text-navy-950">
                  Email Address *
                  <input
                    type="email"
                    required
                    value={email}
                    onChange={(e) => setEmail(e.target.value)}
                    placeholder={STORE_CONTACT.email}
                    className="mt-1.5 w-full border border-stone-border rounded-lg px-3.5 py-2.5 text-sm font-normal"
                  />
                </label>

                <button
                  type="submit"
                  className="w-full bg-gold-500 hover:bg-gold-600 text-white py-3 rounded-lg text-sm font-bold cursor-pointer transition-colors"
                >
                  Reset Password
                </button>

                {sent && (
                  <p className="text-xs font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 rounded-lg p-3">
                    If an account exists for {email}, password reset steps have been dispatched. Need
                    urgent help? WhatsApp {STORE_CONTACT.phone}.
                  </p>
                )}

                <div className="text-center pt-2">
                  <Link to="/login/" className="text-xs font-bold text-navy-950 hover:text-gold-600">
                    &larr; Back to Login
                  </Link>
                </div>
              </form>
            </div>
          </div>
        </div>
      </main>
      <Footer />
    </div>
  );
}
