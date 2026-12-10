import { useState } from 'react';
import { Link } from 'react-router-dom';
import {
  Heart,
  LayoutDashboard,
  LogIn,
  LogOut,
  MapPin,
  Package,
  ShoppingBag,
  User,
} from 'lucide-react';
import { Navbar } from '../components/Navbar';
import { Footer } from '../components/Footer';
import { BotanicalCorner, SectionHeading } from '../components/BrandOrnament';
import { useStore } from '../hooks/useStore';
import { formatPKR } from '../data/catalog';
import { SAMPLE_TRACKABLE_ORDERS } from '../data/editorial';
import { PAKISTAN_STATES, getCitiesForState } from '../data/pakistanLocations';

export function MyAccountPage() {
  const {
    accountState,
    orders,
    wishlistProducts,
    logoutUser,
    updateAccountDetails,
    updateShippingAddress,
  } = useStore();

  const [activeTab, setActiveTab] = useState('dashboard');
  const [nameInput, setNameInput] = useState(accountState.user.name);
  const [emailInput, setEmailInput] = useState(accountState.user.email);
  const [phoneInput, setPhoneInput] = useState(accountState.user.phone);

  const [addrState, setAddrState] = useState(accountState.shippingAddress.state);
  const [addrCity, setAddrCity] = useState(accountState.shippingAddress.city);
  const [addrLine, setAddrLine] = useState(accountState.shippingAddress.address);

  const displayOrders = orders.length > 0 ? orders : [SAMPLE_TRACKABLE_ORDERS['JT-10025']];
  const totalSpent = displayOrders.reduce((s, o) => s + Number(o.total || 0), 0);
  const cities = getCitiesForState(addrState);

  const handleSaveProfile = (e) => {
    e.preventDefault();
    updateAccountDetails({ name: nameInput, email: emailInput, phone: phoneInput });
  };

  const handleSaveAddress = (e) => {
    e.preventDefault();
    updateShippingAddress({ state: addrState, city: addrCity, address: addrLine });
  };

  const menuItems = [
    { key: 'dashboard', label: 'Dashboard', icon: LayoutDashboard },
    { key: 'orders', label: 'Orders', icon: Package },
    { key: 'addresses', label: 'Addresses', icon: MapPin },
    { key: 'details', label: 'Account Details', icon: User },
  ];

  return (
    <div className="flex flex-col min-h-screen bg-white">
      <Navbar />
      <main className="flex-1">
        <section className="relative overflow-hidden bg-ivory border-b border-stone-border py-10">
          <BotanicalCorner position="top-left" />
          <BotanicalCorner position="top-right" />
          <div className="relative max-w-7xl mx-auto px-4 sm:px-6 text-center">
            <SectionHeading
              title="My Account"
              subtitle="Manage your orders, delivery addresses, wishlist, and profile"
            />
          </div>
        </section>

        <section className="py-12">
          <div className="max-w-7xl mx-auto px-4 sm:px-6 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            {/* Left Account Navigation Sidebar */}
            <aside className="lg:col-span-3 bg-ivory border border-stone-border rounded-2xl p-4 space-y-1.5">
              {menuItems.map((m) => (
                <button
                  key={m.key}
                  type="button"
                  onClick={() => setActiveTab(m.key)}
                  className={`w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-colors cursor-pointer ${
                    activeTab === m.key
                      ? 'bg-navy-950 text-white'
                      : 'text-navy-950 hover:bg-white'
                  }`}
                >
                  <m.icon size={16} className={activeTab === m.key ? 'text-gold-400' : 'text-gold-600'} />
                  {m.label}
                </button>
              ))}

              <Link
                to="/wishlist/"
                className="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold text-navy-950 hover:bg-white"
              >
                <Heart size={16} className="text-gold-600" />
                Wishlist ({wishlistProducts.length})
              </Link>

              {accountState.isSignedIn ? (
                <button
                  type="button"
                  onClick={logoutUser}
                  className="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold text-red-700 hover:bg-red-50 cursor-pointer"
                >
                  <LogOut size={16} />
                  Logout
                </button>
              ) : (
                <Link
                  to="/login/"
                  className="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold text-gold-700 hover:bg-white"
                >
                  <LogIn size={16} />
                  Sign In / Register
                </Link>
              )}
            </aside>

            {/* Right Account Content Panel */}
            <div className="lg:col-span-9 space-y-6">
              {activeTab === 'dashboard' && (
                <>
                  <div className="bg-ivory border border-stone-border rounded-2xl p-6 flex flex-wrap items-center justify-between gap-4">
                    <div>
                      <h2 className="font-display text-2xl sm:text-3xl font-bold text-navy-950">
                        Welcome, {accountState.user.name}
                      </h2>
                      <p className="text-sm text-slate-600 mt-1">
                        Email: {accountState.user.email} &middot; WhatsApp/Phone:{' '}
                        {accountState.user.phone}
                      </p>
                    </div>
                    {!accountState.isSignedIn && (
                      <Link
                        to="/login/"
                        className="bg-gold-500 hover:bg-gold-600 text-white px-5 py-2.5 rounded-lg text-xs font-bold"
                      >
                        Sign In / Create Account
                      </Link>
                    )}
                  </div>

                  {/* 3 Stat Cards matching Screenshot #6 */}
                  <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div className="bg-white border border-stone-border rounded-2xl p-5 flex items-center gap-4">
                      <div className="w-11 h-11 rounded-full bg-ivory border border-gold-400/50 flex items-center justify-center text-gold-600">
                        <Package size={20} />
                      </div>
                      <div>
                        <span className="text-xs text-slate-500 block">Total Orders</span>
                        <strong className="text-xl font-extrabold text-navy-950">
                          {displayOrders.length}
                        </strong>
                      </div>
                    </div>

                    <div className="bg-white border border-stone-border rounded-2xl p-5 flex items-center gap-4">
                      <div className="w-11 h-11 rounded-full bg-ivory border border-gold-400/50 flex items-center justify-center text-gold-600">
                        <ShoppingBag size={20} />
                      </div>
                      <div>
                        <span className="text-xs text-slate-500 block">Total Ordered</span>
                        <strong className="text-xl font-extrabold text-navy-950">
                          {formatPKR(totalSpent)}
                        </strong>
                      </div>
                    </div>

                    <div className="bg-white border border-stone-border rounded-2xl p-5 flex items-center gap-4">
                      <div className="w-11 h-11 rounded-full bg-ivory border border-gold-400/50 flex items-center justify-center text-gold-600">
                        <Heart size={20} />
                      </div>
                      <div>
                        <span className="text-xs text-slate-500 block">Saved Wishlist</span>
                        <strong className="text-xl font-extrabold text-navy-950">
                          {wishlistProducts.length} Suits
                        </strong>
                      </div>
                    </div>
                  </div>
                </>
              )}

              {(activeTab === 'dashboard' || activeTab === 'orders') && (
                <div className="bg-white border border-stone-border rounded-2xl p-6">
                  <div className="flex items-center justify-between mb-4">
                    <h3 className="font-display text-2xl font-bold text-navy-950">Recent Orders</h3>
                    <Link
                      to="/track-order/"
                      className="text-xs font-bold text-gold-600 hover:underline"
                    >
                      Track Order &rarr;
                    </Link>
                  </div>
                  <div className="space-y-3">
                    {displayOrders.map((ord) => (
                      <div
                        key={ord.id}
                        className="flex flex-wrap items-center justify-between gap-4 p-4 rounded-xl bg-ivory-soft border border-stone-border text-sm"
                      >
                        <div>
                          <strong className="text-navy-950">#{ord.wcOrderNumber || ord.id}</strong>
                          <p className="text-xs text-slate-500">
                            {new Date(ord.createdAt).toLocaleDateString()} &middot; {ord.city}
                          </p>
                        </div>
                        <span className="font-extrabold text-navy-950">
                          {formatPKR(ord.total)}
                        </span>
                        <span className="bg-emerald-50 text-emerald-800 border border-emerald-200 px-3 py-1 rounded-full text-xs font-bold">
                          {ord.status || 'Confirmed'}
                        </span>
                        <Link
                          to={`/track-order/?order=${encodeURIComponent(ord.wcOrderNumber || ord.id)}`}
                          className="border border-navy-950/25 px-4 py-1.5 rounded-lg text-xs font-bold text-navy-950 hover:bg-navy-950 hover:text-white transition-colors"
                        >
                          View Details
                        </Link>
                      </div>
                    ))}
                  </div>
                </div>
              )}

              {activeTab === 'addresses' && (
                <form
                  onSubmit={handleSaveAddress}
                  className="bg-white border border-stone-border rounded-2xl p-6 space-y-4"
                >
                  <h3 className="font-display text-2xl font-bold text-navy-950">
                    Default Delivery Address (Pakistan)
                  </h3>
                  <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <label className="block text-xs font-bold uppercase tracking-wider text-navy-950">
                      State / Province
                      <select
                        value={addrState}
                        onChange={(e) => {
                          setAddrState(e.target.value);
                          const c = getCitiesForState(e.target.value);
                          setAddrCity(c[0] || '');
                        }}
                        className="mt-1.5 w-full border border-stone-border rounded-lg px-3.5 py-2.5 text-sm font-normal bg-white"
                      >
                        {PAKISTAN_STATES.map((s) => (
                          <option key={s.code} value={s.name}>{s.name}</option>
                        ))}
                      </select>
                    </label>
                    <label className="block text-xs font-bold uppercase tracking-wider text-navy-950">
                      City
                      <select
                        value={addrCity}
                        onChange={(e) => setAddrCity(e.target.value)}
                        className="mt-1.5 w-full border border-stone-border rounded-lg px-3.5 py-2.5 text-sm font-normal bg-white"
                      >
                        {cities.map((c) => (
                          <option key={c} value={c}>{c}</option>
                        ))}
                      </select>
                    </label>
                  </div>
                  <label className="block text-xs font-bold uppercase tracking-wider text-navy-950">
                    Street Address
                    <textarea
                      rows={3}
                      value={addrLine}
                      onChange={(e) => setAddrLine(e.target.value)}
                      className="mt-1.5 w-full border border-stone-border rounded-lg px-3.5 py-2.5 text-sm font-normal bg-white"
                    />
                  </label>
                  <button
                    type="submit"
                    className="bg-navy-950 hover:bg-navy-800 text-white px-6 py-3 rounded-lg text-xs font-bold uppercase tracking-wider cursor-pointer"
                  >
                    Save Delivery Address
                  </button>
                </form>
              )}

              {activeTab === 'details' && (
                <form
                  onSubmit={handleSaveProfile}
                  className="bg-white border border-stone-border rounded-2xl p-6 space-y-4"
                >
                  <h3 className="font-display text-2xl font-bold text-navy-950">Account Details</h3>
                  <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <label className="block text-xs font-bold uppercase tracking-wider text-navy-950">
                      Full Name
                      <input
                        type="text"
                        required
                        value={nameInput}
                        onChange={(e) => setNameInput(e.target.value)}
                        className="mt-1.5 w-full border border-stone-border rounded-lg px-3.5 py-2.5 text-sm font-normal"
                      />
                    </label>
                    <label className="block text-xs font-bold uppercase tracking-wider text-navy-950">
                      Phone Number
                      <input
                        type="tel"
                        required
                        value={phoneInput}
                        onChange={(e) => setPhoneInput(e.target.value)}
                        className="mt-1.5 w-full border border-stone-border rounded-lg px-3.5 py-2.5 text-sm font-normal"
                      />
                    </label>
                  </div>
                  <label className="block text-xs font-bold uppercase tracking-wider text-navy-950">
                    Email Address
                    <input
                      type="email"
                      required
                      value={emailInput}
                      onChange={(e) => setEmailInput(e.target.value)}
                      className="mt-1.5 w-full border border-stone-border rounded-lg px-3.5 py-2.5 text-sm font-normal"
                    />
                  </label>
                  <button
                    type="submit"
                    className="bg-gold-500 hover:bg-gold-600 text-white px-6 py-3 rounded-lg text-xs font-bold uppercase tracking-wider cursor-pointer"
                  >
                    Update Profile
                  </button>
                </form>
              )}
            </div>
          </div>
        </section>
      </main>
      <Footer />
    </div>
  );
}
