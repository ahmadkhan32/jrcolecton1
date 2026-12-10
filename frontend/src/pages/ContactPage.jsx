import { useState } from 'react';
import { Mail, MapPin, MessageCircle, Phone } from 'lucide-react';
import { Navbar } from '../components/Navbar';
import { Footer } from '../components/Footer';
import { BotanicalCorner, SectionHeading } from '../components/BrandOrnament';
import { useStore } from '../hooks/useStore';
import { STORE_CONTACT } from '../data/editorial';
import { submitContactInquiry } from '../services/catalogService';

export function ContactPage() {
  const { showToast } = useStore();
  const [submitted, setSubmitted] = useState(false);
  const [sending, setSending] = useState(false);
  const [name, setName] = useState('');
  const [phone, setPhone] = useState('');
  const [email, setEmail] = useState('');
  const [subject, setSubject] = useState('');
  const [message, setMessage] = useState('');

  const handleSubmit = async (e) => {
    e.preventDefault();
    setSending(true);
    await submitContactInquiry({ name, phone, email, subject, message });
    setSending(false);
    setSubmitted(true);
    showToast('Your message has been sent to JT Collections.');
    setName('');
    setPhone('');
    setEmail('');
    setSubject('');
    setMessage('');
  };

  return (
    <div className="flex flex-col min-h-screen bg-white">
      <Navbar />
      <main className="flex-1">
        <section className="relative overflow-hidden bg-ivory border-b border-stone-border py-10">
          <BotanicalCorner position="top-left" />
          <BotanicalCorner position="top-right" />
          <div className="relative max-w-7xl mx-auto px-4 sm:px-6 text-center">
            <SectionHeading
              kicker="We Are Here To Help"
              title="Contact Us"
              subtitle="Order unstitched Dhanak, Khaddar, Linen & Karandi suits directly via WhatsApp or message our team below."
            />
          </div>
        </section>

        <section className="py-12">
          <div className="max-w-7xl mx-auto px-4 sm:px-6 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            {/* Left Direct Contact Card matching Screenshot #10 */}
            <div className="lg:col-span-5 bg-ivory border border-stone-border rounded-2xl p-6 sm:p-7 space-y-5">
              <div className="flex items-start gap-4">
                <div className="w-11 h-11 rounded-full bg-gold-500 text-white flex items-center justify-center shrink-0">
                  <MapPin size={20} />
                </div>
                <div>
                  <h3 className="font-display text-lg font-bold text-navy-950">Our Address</h3>
                  <p className="text-sm text-slate-600">{STORE_CONTACT.address}</p>
                </div>
              </div>

              <a
                href={`mailto:${STORE_CONTACT.email}`}
                className="flex items-start gap-4 group"
              >
                <div className="w-11 h-11 rounded-full bg-gold-500 text-white flex items-center justify-center shrink-0">
                  <Mail size={20} />
                </div>
                <div>
                  <h3 className="font-display text-lg font-bold text-navy-950 group-hover:text-gold-600">
                    Email Us
                  </h3>
                  <p className="text-sm text-slate-600">{STORE_CONTACT.email}</p>
                </div>
              </a>

              <a href={`tel:${STORE_CONTACT.phone.replace(/\s+/g, '')}`} className="flex items-start gap-4 group">
                <div className="w-11 h-11 rounded-full bg-gold-500 text-white flex items-center justify-center shrink-0">
                  <Phone size={20} />
                </div>
                <div>
                  <h3 className="font-display text-lg font-bold text-navy-950 group-hover:text-gold-600">
                    Call Us
                  </h3>
                  <p className="text-sm text-slate-600">
                    {STORE_CONTACT.phone} ({STORE_CONTACT.hours})
                  </p>
                </div>
              </a>

              <a
                href={STORE_CONTACT.whatsappUrl}
                target="_blank"
                rel="noreferrer"
                className="flex items-start gap-4 p-4 rounded-xl bg-emerald-50 border border-emerald-200 hover:bg-emerald-100/70 transition-colors"
              >
                <div className="w-11 h-11 rounded-full bg-emerald-600 text-white flex items-center justify-center shrink-0">
                  <MessageCircle size={20} />
                </div>
                <div>
                  <h3 className="font-display text-lg font-bold text-emerald-950">WhatsApp</h3>
                  <p className="text-sm text-emerald-800 font-semibold">
                    {STORE_CONTACT.phone} &mdash; Instant suit photos &amp; COD orders
                  </p>
                </div>
              </a>
            </div>

            {/* Right Form Card */}
            <div className="lg:col-span-7 bg-white border border-stone-border rounded-2xl p-6 sm:p-8 shadow-xs">
              <h2 className="font-display text-3xl font-bold text-navy-950 mb-5">
                Send us a Message
              </h2>
              <form onSubmit={handleSubmit} className="space-y-4">
                <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <input
                    type="text"
                    required
                    value={name}
                    onChange={(e) => setName(e.target.value)}
                    placeholder="Your Name *"
                    className="w-full border border-stone-border rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-gold-500"
                  />
                  <input
                    type="tel"
                    required
                    value={phone}
                    onChange={(e) => setPhone(e.target.value)}
                    placeholder={`WhatsApp / Phone (${STORE_CONTACT.phone}) *`}
                    className="w-full border border-stone-border rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-gold-500"
                  />
                </div>
                <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <input
                    type="email"
                    value={email}
                    onChange={(e) => setEmail(e.target.value)}
                    placeholder="Email Address"
                    className="w-full border border-stone-border rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-gold-500"
                  />
                  <input
                    type="text"
                    required
                    value={subject}
                    onChange={(e) => setSubject(e.target.value)}
                    placeholder="Design Code (e.g. AP-1512, D-6717) *"
                    className="w-full border border-stone-border rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-gold-500"
                  />
                </div>
                <textarea
                  rows={5}
                  required
                  value={message}
                  onChange={(e) => setMessage(e.target.value)}
                  placeholder="Write your message or suit inquiry..."
                  className="w-full border border-stone-border rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-gold-500"
                />
                <button
                  type="submit"
                  disabled={sending}
                  className="w-full sm:w-auto bg-gold-500 hover:bg-gold-600 text-white px-8 py-3.5 rounded-lg text-sm font-bold cursor-pointer transition-colors"
                >
                  {sending ? 'Sending...' : 'Send Message'}
                </button>
                {submitted && (
                  <p className="text-sm font-semibold text-emerald-700">
                    Thank you! Your inquiry has been forwarded to {STORE_CONTACT.email}.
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
