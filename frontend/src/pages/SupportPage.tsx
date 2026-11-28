import React, { useState } from 'react';
import { ChevronDown } from 'lucide-react';
import { Navbar } from '../components/Navbar';
import { Footer } from '../components/Footer';

type SupportType = 'shipping' | 'returns' | 'privacy' | 'faqs';

const FAQ_ITEMS = [
  {
    q: 'What is the difference between Khadar, Lelan, and Dhank?',
    a: 'Khadar features a textured, warm handspun-style weave ideal for crisp winter days; Lelan offers a softer, fluid drape suited to transitional and indoor wear; Dhank is a dense, plush winter fabric tailored for heavier embroidery and shawls.',
  },
  {
    q: 'Do you offer both Stitched and Unstitched options?',
    a: 'Yes. Select suits are offered in stitched sizes XS through XL as well as 3-piece unstitched fabric lengths (shirt, trouser, and shawl/dupatta).',
  },
  {
    q: 'How long does delivery take across Pakistan?',
    a: 'Orders are dispatched within 24–48 business hours and typically arrive in 2–4 working days across major cities. Orders above PKR 5,000 qualify for free delivery.',
  },
  {
    q: 'What is your return & exchange window?',
    a: 'Unworn, unwashed garments with original tags and packaging may be exchanged or returned within 14 days of delivery.',
  },
];

export const SupportPage: React.FC<{ type: SupportType }> = ({ type }) => {
  const [openIdx, setOpenIdx] = useState<number | null>(0);

  const titles: Record<SupportType, { title: string; subtitle: string }> = {
    shipping: {
      title: 'Shipping Policy',
      subtitle: 'Fast nationwide dispatch with Cash on Delivery across Pakistan.',
    },
    returns: {
      title: 'Return & Exchange Policy',
      subtitle: '14-day easy size exchange and return assurance.',
    },
    privacy: {
      title: 'Privacy Policy',
      subtitle: 'How JT Collections safeguards your personal and order information.',
    },
    faqs: {
      title: 'Frequently Asked Questions',
      subtitle: 'Fabric details, sizing, delivery, and order care.',
    },
  };

  return (
    <div className="flex flex-col min-h-screen bg-white">
      <Navbar />
      <main className="flex-1">
        <section className="bg-ivory border-b border-stone-border py-14">
          <div className="max-w-7xl mx-auto px-4 sm:px-6">
            <span className="text-[11px] font-extrabold uppercase tracking-[0.22em] text-plum-700 block mb-2">
              Customer Support
            </span>
            <h1 className="font-display text-4xl sm:text-5xl font-bold text-slate-900">
              {titles[type].title}
            </h1>
            <p className="text-slate-600 mt-2 max-w-2xl">{titles[type].subtitle}</p>
          </div>
        </section>

        <section className="py-14">
          <div className="max-w-4xl mx-auto px-4 sm:px-6">
            {type === 'faqs' ? (
              <div className="space-y-3">
                {FAQ_ITEMS.map((item, idx) => (
                  <div
                    key={item.q}
                    className="border border-stone-border rounded-2xl overflow-hidden bg-white"
                  >
                    <button
                      type="button"
                      onClick={() => setOpenIdx(openIdx === idx ? null : idx)}
                      className="w-full flex items-center justify-between p-5 text-left font-bold text-slate-900 cursor-pointer"
                    >
                      <span>{item.q}</span>
                      <ChevronDown
                        size={18}
                        className={`transition-transform ${openIdx === idx ? 'rotate-180' : ''}`}
                      />
                    </button>
                    {openIdx === idx && (
                      <div className="px-5 pb-5 text-sm text-slate-600 leading-relaxed">
                        {item.a}
                      </div>
                    )}
                  </div>
                ))}
              </div>
            ) : (
              <div className="bg-ivory border border-stone-border rounded-3xl p-8 space-y-4 text-slate-700 leading-relaxed text-sm sm:text-base">
                {type === 'shipping' && (
                  <>
                    <p>
                      All confirmed JT Collections orders are inspected, packed, and dispatched
                      within 24–48 business hours.
                    </p>
                    <p>
                      <strong>Shipping Charges:</strong> Free delivery on orders above PKR 5,000.
                      Flat PKR 250 nationwide courier fee on orders under PKR 5,000.
                    </p>
                    <p>
                      <strong>Delivery Timeline:</strong> 2–4 working days to Lahore, Karachi,
                      Islamabad, and major cities; 3–6 working days for remote regions.
                    </p>
                  </>
                )}
                {type === 'returns' && (
                  <>
                    <p>
                      We offer a 14-day hassle-free exchange and return window from the date of
                      delivery.
                    </p>
                    <p>
                      Items must be unworn, unwashed, unstitched (if ordered unstitched), and
                      returned with original JT Collections tags and packaging intact.
                    </p>
                    <p>
                      To initiate an exchange or return, contact{' '}
                      <strong>concierge@jtcolections.com</strong> with your Order ID.
                    </p>
                  </>
                )}
                {type === 'privacy' && (
                  <>
                    <p>
                      JT Collections collects only the contact, delivery address, and order details
                      needed to fulfill your purchases and assist with customer care.
                    </p>
                    <p>
                      We never sell or rent customer contact records to third parties. Order
                      notifications are sent solely for fulfillment and optional newsletter
                      subscriptions.
                    </p>
                  </>
                )}
              </div>
            )}
          </div>
        </section>
      </main>
      <Footer />
    </div>
  );
};
