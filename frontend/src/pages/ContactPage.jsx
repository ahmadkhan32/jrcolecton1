import { useState } from 'react';
import { Mail, MapPin, MessageCircle, Phone } from 'lucide-react';
import { Navbar } from '../components/Navbar';
import { Footer } from '../components/Footer';
import { useStore } from '../hooks/useStore';

export function ContactPage() {
  const { showToast } = useStore();
  const [submitted, setSubmitted] = useState(false);

  const handleSubmit = (e) => {
    e.preventDefault();
    setSubmitted(true);
    showToast('Your message has been sent to JT Collections.');
    e.currentTarget.reset();
  };

  return (
    <div className="flex flex-col min-h-screen bg-white">
      <Navbar />
      <main className="flex-1">
        <section className="bg-ivory border-b border-stone-border py-12">
          <div className="max-w-7xl mx-auto px-4 sm:px-6">
            <span className="text-[11px] font-extrabold uppercase tracking-[0.22em] text-plum-700 block mb-2">
              WhatsApp &amp; Direct Support
            </span>
            <h1 className="font-display text-4xl sm:text-5xl font-bold text-slate-900">
              Contact JT Collections
            </h1>
            <p className="text-slate-600 mt-2 max-w-xl">
              Order unstitched Dhanak, Khaddar, Linen &amp; Karandi suits directly via WhatsApp or
              message our team below.
            </p>
          </div>
        </section>

        <section className="py-14">
          <div className="max-w-7xl mx-auto px-4 sm:px-6 grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div className="lg:col-span-5 space-y-4">
              <a
                href="https://wa.me/923348829157"
                target="_blank"
                rel="noreferrer"
                className="p-6 rounded-2xl bg-emerald-50 border border-emerald-200 flex items-start gap-4 hover:bg-emerald-100/70 transition-colors"
              >
                <MessageCircle className="text-emerald-700 shrink-0 mt-1" size={22} />
                <div>
                  <h3 className="font-bold text-emerald-950">WhatsApp Direct Orders</h3>
                  <p className="text-sm text-emerald-800">+92 334 8829157 — Instant catalog &amp; order help</p>
                </div>
              </a>

              <a
                href="tel:+923348829157"
                className="p-6 rounded-2xl bg-ivory border border-stone-border flex items-start gap-4 hover:border-plum-600 transition-colors"
              >
                <Phone className="text-plum-700 shrink-0 mt-1" size={20} />
                <div>
                  <h3 className="font-bold text-slate-900">Phone Line</h3>
                  <p className="text-sm text-slate-600">+92 334 8829157 (Mon–Sat, 10am–8pm PKT)</p>
                </div>
              </a>

              <a
                href="mailto:tayyabjavaid71@gmail.com"
                className="p-6 rounded-2xl bg-ivory border border-stone-border flex items-start gap-4 hover:border-plum-600 transition-colors"
              >
                <Mail className="text-plum-700 shrink-0 mt-1" size={20} />
                <div>
                  <h3 className="font-bold text-slate-900">Email</h3>
                  <p className="text-sm text-slate-600">tayyabjavaid71@gmail.com</p>
                </div>
              </a>

              <div className="p-6 rounded-2xl bg-ivory border border-stone-border flex items-start gap-4">
                <MapPin className="text-plum-700 shrink-0 mt-1" size={20} />
                <div>
                  <h3 className="font-bold text-slate-900">Nationwide Dispatch</h3>
                  <p className="text-sm text-slate-600">Lahore · Cash on Delivery across Pakistan</p>
                </div>
              </div>
            </div>

            <div className="lg:col-span-7 bg-white border border-stone-border rounded-3xl p-6 sm:p-8">
              <h2 className="font-display text-3xl font-bold mb-5">Send a Message</h2>
              <form onSubmit={handleSubmit} className="space-y-4">
                <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <input
                    type="text"
                    required
                    placeholder="Full Name"
                    className="w-full border border-stone-border rounded-xl px-4 py-3 text-sm"
                  />
                  <input
                    type="tel"
                    required
                    placeholder="WhatsApp / Phone Number"
                    className="w-full border border-stone-border rounded-xl px-4 py-3 text-sm"
                  />
                </div>
                <input
                  type="text"
                  required
                  placeholder="Design Code (e.g. AP-1512, D-6739) or Inquiry"
                  className="w-full border border-stone-border rounded-xl px-4 py-3 text-sm"
                />
                <textarea
                  rows={5}
                  required
                  placeholder="Write your message..."
                  className="w-full border border-stone-border rounded-xl px-4 py-3 text-sm"
                />
                <button
                  type="submit"
                  className="bg-plum-950 hover:bg-plum-700 text-white px-8 py-3.5 rounded-full text-sm font-bold cursor-pointer"
                >
                  Send Message
                </button>
                {submitted && (
                  <p className="text-sm font-semibold text-emerald-700">
                    Thank you! Our team will reach out shortly.
                  </p>
                )}
              </form>
            </div>
          </div>
        </section>
      </main>
      <Footer />
    </div>
  );
}
