import { useState } from 'react';
import { Link } from 'react-router-dom';
import { ChevronDown, MessageCircle } from 'lucide-react';
import { Navbar } from '../components/Navbar';
import { Footer } from '../components/Footer';
import { PageBanner } from '../components/BrandOrnament';
import { useStore } from '../hooks/useStore';
import { STORE_CONTACT } from '../data/editorial';

const POLICY_DOCS = {
  faq: {
    kicker: 'Common Questions',
    title: 'Frequently Asked Questions',
    subtitle:
      'Answers about unstitched Dhanak, Khaddar, Linen & Karandi suits, Cash on Delivery, and fabric care.',
    isFaq: true,
    items: [
      {
        heading: 'Are JT Collections suits stitched or unstitched?',
        body: 'Every suit across Dhanak, Khaddar, Linen, and Digital Karandi is sold as 100% unstitched 2-piece or 3-piece fabric with ample length for custom tailoring.',
      },
      {
        heading: 'How much are delivery charges & when is shipping free?',
        body: 'Orders of Rs. 5,000/- or above qualify for FREE Cash on Delivery nationwide across Pakistan. Orders below Rs. 5,000/- carry a flat Rs. 250/- courier fee.',
      },
      {
        heading: 'How many days does Cash on Delivery take?',
        body: 'Major cities across Punjab, Sindh, KPK, and Islamabad receive parcels within 2–4 working days after order confirmation.',
      },
      {
        heading: 'How should unstitched winter fabrics be washed before stitching?',
        body: 'Soak unstitched Khaddar or Dhanak in lukewarm water for 2 hours prior to cutting and stitching, dry away from direct harsh sunlight, and wash dark colors separately.',
      },
      {
        heading: 'Can I confirm stock or order via WhatsApp?',
        body: `Yes — message our studio anytime on WhatsApp at ${STORE_CONTACT.phone} or email ${STORE_CONTACT.email} with your suit code (e.g. AP-1512 or D-6717).`,
      },
    ],
  },
  'shipping-policy': {
    kicker: 'Nationwide Courier Dispatch',
    title: 'Shipping Policy',
    subtitle: 'Reliable Cash on Delivery (COD) delivery to every city & town across Pakistan.',
    items: [
      {
        heading: 'Shipping Rates & Free COD Threshold',
        body: 'Orders totaling Rs. 5,000/- or above ship completely FREE nationwide. Orders under Rs. 5,000/- carry a flat Rs. 250/- courier shipping charge.',
      },
      {
        heading: 'Processing & Transit Timeline',
        body: 'Orders placed before 3:00 PM PKT dispatch the same business day from Lahore via trusted courier partners and deliver within 2–5 working days nationwide.',
      },
      {
        heading: 'Order Verification & Tracking',
        body: 'You can check dispatch progress anytime on the Track Order page using your JT order number or contact our team on WhatsApp.',
      },
    ],
  },
  'returns-policy': {
    kicker: '14-Day Unstitched Guarantee',
    title: 'Returns & Exchange Policy',
    subtitle: 'Hassle-free exchange & return support on unworn unstitched fabrics.',
    items: [
      {
        heading: '14-Day Exchange Eligibility',
        body: 'Unstitched suits may be exchanged within 14 days of delivery provided the fabric remains unwashed, uncut, unstitched, and in its original packaging.',
      },
      {
        heading: 'Incorrect or Damaged Parcel Resolution',
        body: `If an incorrect article or transit-damaged fabric is delivered, share photos and your order number on WhatsApp ${STORE_CONTACT.phone} within 48 hours for a complimentary replacement.`,
      },
      {
        heading: 'Requesting an Exchange',
        body: `Reach us on WhatsApp at ${STORE_CONTACT.phone} or email ${STORE_CONTACT.email} with your order number and preferred exchange article.`,
      },
    ],
  },
  'privacy-policy': {
    kicker: 'Data & Security',
    title: 'Privacy Policy',
    subtitle: 'How JT Collections collects and protects your order & contact details.',
    items: [
      {
        heading: 'Information We Collect',
        body: 'When placing an order or contacting support, we collect only your full name, phone number, city/province, delivery address, and optional email address required for parcel dispatch.',
      },
      {
        heading: 'Use of Personal Information',
        body: 'Customer contact information is used solely for Cash on Delivery fulfillment, courier coordination, and order updates. We never sell or share personal details with third-party advertisers.',
      },
      {
        heading: 'Contact for Data Inquiries',
        body: `You may request updates or deletion of stored order/contact records anytime by writing to ${STORE_CONTACT.email} or messaging ${STORE_CONTACT.phone}.`,
      },
    ],
  },
};

export function PolicyPage({ pageType = 'faq' }) {
  const { getPageMedia } = useStore();
  const doc = POLICY_DOCS[pageType] || POLICY_DOCS.faq;
  const pageMedia = getPageMedia(pageType);
  const [openIdx, setOpenIdx] = useState(0);

  return (
    <div className="flex flex-col min-h-screen bg-white">
      <Navbar />
      <main className="flex-1">
        <PageBanner
          pageMedia={pageMedia}
          kicker={doc.kicker}
          title={doc.title}
          subtitle={doc.subtitle}
        />

        <section className="py-12">
          <div className="max-w-4xl mx-auto px-4 sm:px-6 space-y-4">
            {doc.items.map((item, idx) =>
              doc.isFaq ? (
                <div
                  key={item.heading}
                  className="bg-white border border-stone-border rounded-2xl overflow-hidden shadow-xs"
                >
                  <button
                    type="button"
                    onClick={() => setOpenIdx(openIdx === idx ? -1 : idx)}
                    aria-expanded={openIdx === idx}
                    className="w-full flex items-center justify-between gap-4 px-6 py-4 text-left font-display text-lg font-bold text-navy-950 hover:bg-ivory-soft cursor-pointer"
                  >
                    <span>{item.heading}</span>
                    <ChevronDown
                      size={18}
                      className={`text-gold-600 shrink-0 transition-transform ${
                        openIdx === idx ? 'rotate-180' : ''
                      }`}
                    />
                  </button>
                  {openIdx === idx && (
                    <div className="px-6 pb-5 pt-1 text-sm text-slate-600 leading-relaxed border-t border-stone-border/60">
                      {item.body}
                    </div>
                  )}
                </div>
              ) : (
                <article
                  key={item.heading}
                  className="bg-white border border-stone-border rounded-2xl p-6 sm:p-7 shadow-xs"
                >
                  <h2 className="font-display text-2xl font-bold text-navy-950 mb-2">
                    {item.heading}
                  </h2>
                  <p className="text-sm sm:text-base text-slate-600 leading-relaxed">
                    {item.body}
                  </p>
                </article>
              )
            )}

            <div className="bg-navy-950 text-white rounded-2xl p-6 sm:p-8 mt-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border border-gold-500/30">
              <div>
                <h3 className="font-display text-2xl font-bold text-white mb-1">
                  Have Another Question?
                </h3>
                <p className="text-xs sm:text-sm text-slate-300">
                  Chat directly with JT Collections studio or continue browsing unstitched suits.
                </p>
              </div>
              <div className="flex flex-wrap gap-3 shrink-0">
                <a
                  href={STORE_CONTACT.whatsappUrl}
                  target="_blank"
                  rel="noreferrer"
                  className="inline-flex items-center gap-2 bg-gold-500 hover:bg-gold-600 text-white px-5 py-2.5 rounded-lg text-xs font-bold"
                >
                  <MessageCircle size={15} />
                  WhatsApp {STORE_CONTACT.phone}
                </a>
                <Link
                  to="/shop/"
                  className="inline-flex items-center bg-white/10 hover:bg-white/20 border border-white/25 text-white px-5 py-2.5 rounded-lg text-xs font-bold"
                >
                  Browse Suits
                </Link>
              </div>
            </div>
          </div>
        </section>
      </main>
      <Footer />
    </div>
  );
}
