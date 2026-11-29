/**
 * JT Collections WordPress Theme — Navigation, Dropdowns, Gallery & Local Cart Fallback
 */
(function () {
	'use strict';

	const mobileToggle = document.getElementById('jt-mobile-menu-toggle');
	const mobileClose = document.getElementById('jt-mobile-menu-close');
	const mobileDrawer = document.getElementById('jt-mobile-drawer');
	const mobileOverlay = document.getElementById('jt-mobile-overlay');
	const searchToggle = document.getElementById('jt-search-toggle');
	const searchBar = document.getElementById('jt-search-bar');
	const toastEl = document.getElementById('jt-toast');

	function showToast(msg) {
		if (!toastEl) return;
		toastEl.textContent = msg;
		toastEl.hidden = false;
		clearTimeout(window.__jtToastTimer);
		window.__jtToastTimer = setTimeout(() => {
			toastEl.hidden = true;
		}, 3200);
	}

	function setDrawerOpen(open) {
		if (!mobileDrawer || !mobileOverlay || !mobileToggle) return;
		mobileDrawer.hidden = !open;
		mobileOverlay.hidden = !open;
		mobileToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		document.body.style.overflow = open ? 'hidden' : '';
	}

	if (mobileToggle) mobileToggle.addEventListener('click', () => setDrawerOpen(true));
	if (mobileClose) mobileClose.addEventListener('click', () => setDrawerOpen(false));
	if (mobileOverlay) mobileOverlay.addEventListener('click', () => setDrawerOpen(false));

	// Expandable Mobile Dropdown Submenus
	document.querySelectorAll('.jt-mobile-submenu-toggle').forEach((btn) => {
		btn.addEventListener('click', function () {
			const li = this.closest('.jt-mobile-item');
			const submenu = li ? li.querySelector('.jt-mobile-submenu') : null;
			if (!submenu) return;
			const expanded = this.getAttribute('aria-expanded') === 'true';
			this.setAttribute('aria-expanded', expanded ? 'false' : 'true');
			submenu.hidden = expanded;
		});
	});

	// Keyboard Accessible Desktop Dropdowns
	document.querySelectorAll('.jt-nav-item.has-dropdown > .jt-nav-link').forEach((link) => {
		link.addEventListener('keydown', function (e) {
			if (e.key === 'Enter' || e.key === ' ') {
				const li = this.closest('.jt-nav-item');
				if (li && !li.classList.contains('is-open')) {
					e.preventDefault();
					li.classList.add('is-open');
					this.setAttribute('aria-expanded', 'true');
				}
			}
		});
	});

	document.addEventListener('click', (e) => {
		document.querySelectorAll('.jt-nav-item.has-dropdown.is-open').forEach((item) => {
			if (!item.contains(e.target)) {
				item.classList.remove('is-open');
				const a = item.querySelector('.jt-nav-link');
				if (a) a.setAttribute('aria-expanded', 'false');
			}
		});
	});

	// Search toggle
	if (searchToggle && searchBar) {
		searchToggle.addEventListener('click', () => {
			const next = !searchBar.hidden;
			searchBar.hidden = next;
			searchToggle.setAttribute('aria-expanded', next ? 'false' : 'true');
			if (!next) {
				const input = searchBar.querySelector('input');
				if (input) input.focus();
			}
		});
	}

	// Product Gallery Thumbnails & Video Switcher
	const mainImg = document.getElementById('jt-main-product-img');
	const mainVideoWrap = document.getElementById('jt-main-video-wrap');
	const mainVideo = document.getElementById('jt-main-product-video');

	function setProductMediaMode(mode, imgSrc) {
		if (mode === 'video') {
			if (mainImg) mainImg.hidden = true;
			if (mainVideoWrap) mainVideoWrap.hidden = false;
			if (mainVideo) {
				mainVideo.play().catch(() => {});
			}
		} else {
			if (mainVideo) mainVideo.pause();
			if (mainVideoWrap) mainVideoWrap.hidden = true;
			if (mainImg) {
				if (imgSrc) mainImg.src = imgSrc;
				mainImg.hidden = false;
			}
		}
		document.querySelectorAll('.jt-media-tab').forEach((tab) => {
			tab.classList.toggle('is-active', tab.getAttribute('data-media-mode') === mode);
		});
	}

	document.querySelectorAll('.jt-media-tab').forEach((tab) => {
		tab.addEventListener('click', function () {
			const mode = this.getAttribute('data-media-mode') || 'image';
			setProductMediaMode(mode);
		});
	});

	document.querySelectorAll('.jt-thumb-btn').forEach((btn) => {
		btn.addEventListener('click', function () {
			document.querySelectorAll('.jt-thumb-btn').forEach((b) => b.classList.remove('is-active'));
			this.classList.add('is-active');
			const mode = this.getAttribute('data-media-mode');
			if (mode === 'video') {
				setProductMediaMode('video');
				return;
			}
			const src = this.getAttribute('data-img');
			setProductMediaMode('image', src);
		});
	});

	// Interactive Product Review Form (REST API + Instant DOM Append)
	const reviewForm = document.getElementById('jt-product-review-form');
	const reviewsList = document.getElementById('jt-reviews-list');
	const reviewCountEl = document.getElementById('jt-review-count');
	if (reviewForm && reviewsList) {
		reviewForm.addEventListener('submit', async function (e) {
			e.preventDefault();
			const fd = new FormData(this);
			const payload = {
				author: String(fd.get('author') || 'Verified Buyer').trim(),
				city: String(fd.get('city') || '').trim(),
				rating: Number(fd.get('rating') || 5),
				comment: String(fd.get('comment') || '').trim(),
			};
			if (!payload.comment) return;

			const card = document.createElement('article');
			card.className = 'jt-review-card';
			const stars = '★'.repeat(payload.rating) + '☆'.repeat(Math.max(0, 5 - payload.rating));
			const today = new Date().toISOString().slice(0, 10);
			card.innerHTML =
				'<div class="jt-review-head"><div><strong></strong> <span class="jt-verified-pill">Verified Buyer</span><div class="jt-review-meta"></div></div><div class="jt-stars"></div></div><p></p>';
			card.querySelector('strong').textContent = payload.author;
			card.querySelector('.jt-review-meta').textContent = (payload.city ? payload.city + ' · ' : '') + today;
			card.querySelector('.jt-stars').textContent = stars;
			card.querySelector('p').textContent = payload.comment;
			reviewsList.prepend(card);

			if (reviewCountEl) {
				reviewCountEl.textContent = String(Number(reviewCountEl.textContent || 0) + 1);
			}
			this.reset();
			showToast('Thank you! Your review has been published.');

			const endpoint = this.getAttribute('data-review-endpoint');
			if (endpoint) {
				try {
					await fetch(endpoint, {
						method: 'POST',
						headers: { 'Content-Type': 'application/json' },
						body: JSON.stringify(payload),
					});
				} catch {
					// Keep optimistic UI review visible cleanly.
				}
			}
		});
	}

	// Variation Buttons
	document.querySelectorAll('.jt-var-options').forEach((group) => {
		group.querySelectorAll('.jt-var-btn').forEach((btn) => {
			btn.addEventListener('click', function () {
				group.querySelectorAll('.jt-var-btn').forEach((b) => b.classList.remove('is-selected'));
				this.classList.add('is-selected');
			});
		});
	});

	// Local Demo Cart (for non-WooCommerce fallback preview)
	function getLocalCart() {
		try {
			return JSON.parse(localStorage.getItem('jt_wp_demo_cart') || '[]');
		} catch (e) {
			return [];
		}
	}

	function saveLocalCart(items) {
		localStorage.setItem('jt_wp_demo_cart', JSON.stringify(items));
		const countEl = document.getElementById('jt-header-cart-count');
		if (countEl && !(window.jtThemeData && document.body.classList.contains('woocommerce-active'))) {
			const totalQty = items.reduce((sum, i) => sum + (i.qty || 1), 0);
			countEl.textContent = String(totalQty);
		}
	}

	document.querySelectorAll('.jt-add-cart-trigger, .jt-buy-now-trigger').forEach((el) => {
		el.addEventListener('click', function (e) {
			const wcId = Number(this.getAttribute('data-wc-id') || 0);
			if (wcId > 0) return; // Let WooCommerce handle native add-to-cart / buy-now URLs.

			e.preventDefault();
			const slug = this.getAttribute('data-product-slug');
			const name = this.getAttribute('data-product-name');
			const price = Number(this.getAttribute('data-product-price') || 0);
			const image = this.getAttribute('data-product-image') || '';
			const sizeEl = document.querySelector('[data-var-group="size"] .jt-var-btn.is-selected');
			const colorEl = document.querySelector('[data-var-group="color"] .jt-var-btn.is-selected');
			const size = sizeEl ? sizeEl.getAttribute('data-value') : 'M';
			const color = colorEl ? colorEl.getAttribute('data-value') : 'Default';

			const cart = getLocalCart();
			const idx = cart.findIndex((c) => c.slug === slug && c.size === size && c.color === color);
			if (idx >= 0) {
				cart[idx].qty += 1;
			} else {
				cart.push({ slug, name, price, image, size, color, qty: 1 });
			}
			saveLocalCart(cart);
			showToast(name + ' added to cart (' + size + ')');

			if (this.classList.contains('jt-buy-now-trigger') && window.jtThemeData) {
				window.location.href = window.jtThemeData.checkoutUrl;
			}
		});
	});

	// Newsletter & Contact Forms
	const newsletterForm = document.getElementById('jt-newsletter-form');
	if (newsletterForm) {
		newsletterForm.addEventListener('submit', function (e) {
			e.preventDefault();
			const feedback = document.getElementById('jt-newsletter-feedback');
			if (feedback) {
				feedback.textContent = 'Welcome to JT Collections! Your seasonal preview invite is confirmed.';
			}
			this.reset();
		});
	}

	const contactForm = document.getElementById('jt-contact-form');
	if (contactForm) {
		contactForm.addEventListener('submit', function (e) {
			e.preventDefault();
			const status = document.getElementById('jt-contact-status');
			if (status) status.hidden = false;
			this.reset();
		});
	}

	// Render local fallback Cart/Checkout if visited without WooCommerce
	const localCartRoot = document.getElementById('jt-local-cart-root');
	if (localCartRoot) {
		const cart = getLocalCart();
		if (cart.length === 0) {
			localCartRoot.innerHTML = '<div class="jt-empty-state"><h3>Your Cart is Empty</h3><p>Add Khadar, Lelan, or Dhank suits from the shop.</p><a class="jt-btn jt-btn-primary" href="' + (window.jtThemeData?.shopUrl || '/shop/') + '">Browse Shop</a></div>';
		} else {
			const total = cart.reduce((s, i) => s + i.price * i.qty, 0);
			localCartRoot.innerHTML = '<h2>Your Shopping Bag</h2><div style="display:grid;gap:12px;margin:20px 0;">' +
				cart.map((item) => '<div style="display:flex;justify-content:space-between;align-items:center;padding:12px;border:1px solid #e7e2da;border-radius:12px;"><div><strong>' + item.name + '</strong><div style="font-size:12px;color:#52525b;">Size: ' + item.size + ' · Qty: ' + item.qty + '</div></div><strong>PKR ' + (item.price * item.qty).toLocaleString() + '</strong></div>').join('') +
				'</div><div style="display:flex;justify-content:space-between;align-items:center;"><strong>Total: PKR ' + total.toLocaleString() + '</strong><a href="' + (window.jtThemeData?.checkoutUrl || '/checkout/') + '" class="jt-btn jt-btn-gold">Proceed to Checkout &rarr;</a></div>';
		}
	}

	const localCheckoutRoot = document.getElementById('jt-local-checkout-root');
	if (localCheckoutRoot) {
		const cart = getLocalCart();
		const total = cart.reduce((s, i) => s + i.price * i.qty, 0);
		localCheckoutRoot.innerHTML = '<h2>Express Checkout</h2><p>Items in bag: ' + cart.length + ' · Subtotal: <strong>PKR ' + total.toLocaleString() + '</strong></p><form id="jt-local-co-form" class="jt-contact-form"><div class="jt-form-row"><label>Full Name<input type="text" required /></label><label>Phone<input type="tel" required placeholder="+92 300 0000000" /></label></div><label>Delivery Address<input type="text" required /></label><button type="submit" class="jt-btn jt-btn-gold">Place Cash on Delivery Order</button><p id="jt-local-co-done" hidden style="color:#065f46;font-weight:700;">Order confirmed! Our team will contact you shortly.</p></form>';
		const coForm = document.getElementById('jt-local-co-form');
		if (coForm) {
			coForm.addEventListener('submit', function (e) {
				e.preventDefault();
				localStorage.removeItem('jt_wp_demo_cart');
				saveLocalCart([]);
				const done = document.getElementById('jt-local-co-done');
				if (done) done.hidden = false;
			});
		}
	}
})();
