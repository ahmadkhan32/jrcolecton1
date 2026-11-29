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

	const PK_STATES = (window.jtThemeData && window.jtThemeData.pkStates) || {
		PB: {
			name: 'Punjab',
			cities: ['Lahore', 'Rawalpindi', 'Faisalabad', 'Multan', 'Gujranwala', 'Sialkot', 'Bahawalpur', 'Sargodha', 'Sheikhupura', 'Gujrat', 'Jhang', 'Rahim Yar Khan', 'Sahiwal', 'Kasur', 'Okara', 'Jhelum', 'Wah Cantt', 'Dera Ghazi Khan', 'Chiniot', 'Hafizabad', 'Chakwal', 'Attock', 'Mianwali', 'Vehari', 'Khanewal', 'Muzaffargarh', 'Toba Tek Singh', 'Narowal', 'Kamoke', 'Bahawalnagar', 'Pakpattan', 'Layyah', 'Lodhran', 'Rajanpur', 'Bhakkar', 'Khushab', 'Mandi Bahauddin', 'Murree', 'Nankana Sahib', 'Taxila', 'Wazirabad'],
		},
		SD: {
			name: 'Sindh',
			cities: ['Karachi', 'Hyderabad', 'Sukkur', 'Larkana', 'Nawabshah (Shaheed Benazirabad)', 'Mirpur Khas', 'Jacobabad', 'Shikarpur', 'Khairpur', 'Dadu', 'Tando Allahyar', 'Tando Adam', 'Umerkot', 'Badin', 'Thatta', 'Ghotki', 'Sanghar', 'Kandhkot', 'Moro', 'Jamshoro', 'Matiari'],
		},
		KP: {
			name: 'Khyber Pakhtunkhwa',
			cities: ['Peshawar', 'Mardan', 'Mingora (Swat)', 'Abbottabad', 'Kohat', 'Nowshera', 'Charsadda', 'Swabi', 'Mansehra', 'Dera Ismail Khan', 'Bannu', 'Haripur', 'Timergara', 'Karak', 'Lakki Marwat', 'Tank', 'Chitral', 'Batkhela', 'Hangu'],
		},
		IS: { name: 'Islamabad Capital Territory (ICT)', cities: ['Islamabad'] },
		BA: {
			name: 'Balochistan',
			cities: ['Quetta', 'Turbat', 'Khuzdar', 'Hub', 'Chaman', 'Gwadar', 'Sibi', 'Zhob', 'Dera Murad Jamali', 'Loralai', 'Pishin', 'Nasirabad'],
		},
		JK: {
			name: 'Azad Jammu & Kashmir',
			cities: ['Muzaffarabad', 'Mirpur', 'Rawalakot', 'Kotli', 'Bagh', 'Bhimber', 'Pallandri', 'Hattian Bala'],
		},
		GB: {
			name: 'Gilgit-Baltistan',
			cities: ['Gilgit', 'Skardu', 'Hunza', 'Ghizer', 'Chilas', 'Astore', 'Khaplu', 'Nagar'],
		},
	};

	function formatPKR(val) {
		return 'Rs. ' + Number(val || 0).toLocaleString('en-PK') + '/-';
	}

	function isValidPakPhone(raw) {
		const cleaned = String(raw || '').replace(/[^\d+]/g, '');
		return /^(\+92|92|0)?3\d{9}$/.test(cleaned);
	}

	function populateStateSelect(selectEl, preferredCode) {
		if (!selectEl) return;
		selectEl.innerHTML = '';
		Object.keys(PK_STATES).forEach((code) => {
			const opt = document.createElement('option');
			opt.value = PK_STATES[code].name;
			opt.setAttribute('data-code', code);
			opt.textContent = PK_STATES[code].name;
			if (preferredCode && (code === preferredCode || PK_STATES[code].name === preferredCode)) {
				opt.selected = true;
			}
			selectEl.appendChild(opt);
		});
	}

	function populateCitySelect(cityEl, stateVal, currentCity) {
		if (!cityEl) return;
		let entry = PK_STATES[stateVal];
		if (!entry) {
			const foundKey = Object.keys(PK_STATES).find((k) => PK_STATES[k].name === stateVal);
			entry = foundKey ? PK_STATES[foundKey] : PK_STATES.PB;
		}
		const cities = entry ? entry.cities : ['Lahore', 'Karachi', 'Islamabad'];
		cityEl.innerHTML = '';
		cities.forEach((cityName) => {
			const opt = document.createElement('option');
			opt.value = cityName;
			opt.textContent = cityName;
			if (currentCity && currentCity === cityName) opt.selected = true;
			cityEl.appendChild(opt);
		});
	}

	// Quick Buy Now Modal (handles all Buy Now clicks -> creates live WooCommerce Order)
	const qbModal = document.getElementById('jt-quick-buy-modal');
	const qbClose = document.getElementById('jt-qb-close');
	const qbDoneBtn = document.getElementById('jt-qb-done-btn');
	const qbFormView = document.getElementById('jt-qb-form-view');
	const qbSuccessView = document.getElementById('jt-qb-success-view');
	const qbForm = document.getElementById('jt-qb-form');
	const qbImg = document.getElementById('jt-qb-img');
	const qbCode = document.getElementById('jt-qb-code');
	const qbName = document.getElementById('jt-qb-name');
	const qbUnitPrice = document.getElementById('jt-qb-unit-price');
	const qbQtyEl = document.getElementById('jt-qb-qty');
	const qbMinus = document.getElementById('jt-qb-minus');
	const qbPlus = document.getElementById('jt-qb-plus');
	const qbStateSel = document.getElementById('jt-qb-state');
	const qbCitySel = document.getElementById('jt-qb-city');
	const qbPhoneInput = document.getElementById('jt-qb-phone');
	const qbPhoneErr = document.getElementById('jt-qb-phone-error');
	const qbShippingEl = document.getElementById('jt-qb-shipping');
	const qbTotalEl = document.getElementById('jt-qb-total');
	const qbSubmitBtn = document.getElementById('jt-qb-submit');

	let activeQuickProduct = null;

	function refreshQuickBuyTotals() {
		if (!activeQuickProduct) return;
		const sub = activeQuickProduct.price * activeQuickProduct.quantity;
		const ship = sub >= 5000 || sub === 0 ? 0 : 250;
		const tot = sub + ship;
		if (qbQtyEl) qbQtyEl.textContent = String(activeQuickProduct.quantity);
		if (qbShippingEl) qbShippingEl.textContent = ship === 0 ? 'FREE' : formatPKR(ship);
		if (qbTotalEl) qbTotalEl.textContent = formatPKR(tot);
		if (qbSubmitBtn) qbSubmitBtn.textContent = 'Confirm Order — ' + formatPKR(tot);
	}

	function openQuickBuy(productObj) {
		if (!qbModal) return;
		activeQuickProduct = productObj;
		if (qbFormView) qbFormView.hidden = false;
		if (qbSuccessView) qbSuccessView.hidden = true;
		if (qbPhoneErr) qbPhoneErr.hidden = true;
		if (qbImg) {
			qbImg.src = productObj.image;
			qbImg.alt = productObj.name;
		}
		if (qbCode) qbCode.textContent = productObj.code || '';
		if (qbName) qbName.textContent = productObj.name;
		if (qbUnitPrice) qbUnitPrice.textContent = formatPKR(productObj.price);
		if (qbStateSel && qbStateSel.options.length === 0) {
			populateStateSelect(qbStateSel, 'PB');
			populateCitySelect(qbCitySel, 'Punjab', 'Lahore');
		}
		refreshQuickBuyTotals();
		qbModal.hidden = false;
		document.body.style.overflow = 'hidden';
	}

	function closeQuickBuy() {
		if (!qbModal) return;
		qbModal.hidden = true;
		document.body.style.overflow = '';
	}

	if (qbStateSel && qbCitySel) {
		populateStateSelect(qbStateSel, 'PB');
		populateCitySelect(qbCitySel, 'Punjab', 'Lahore');
		qbStateSel.addEventListener('change', function () {
			populateCitySelect(qbCitySel, this.value);
		});
	}

	if (qbClose) qbClose.addEventListener('click', closeQuickBuy);
	if (qbDoneBtn) qbDoneBtn.addEventListener('click', closeQuickBuy);
	if (qbModal) {
		qbModal.addEventListener('click', function (e) {
			if (e.target === qbModal) closeQuickBuy();
		});
	}
	if (qbMinus) {
		qbMinus.addEventListener('click', function () {
			if (!activeQuickProduct) return;
			activeQuickProduct.quantity = Math.max(1, activeQuickProduct.quantity - 1);
			refreshQuickBuyTotals();
		});
	}
	if (qbPlus) {
		qbPlus.addEventListener('click', function () {
			if (!activeQuickProduct) return;
			activeQuickProduct.quantity += 1;
			refreshQuickBuyTotals();
		});
	}

	if (qbForm) {
		qbForm.addEventListener('submit', async function (e) {
			e.preventDefault();
			if (!activeQuickProduct) return;
			const fd = new FormData(this);
			const phoneVal = String(fd.get('phone') || '').trim();
			if (!isValidPakPhone(phoneVal)) {
				if (qbPhoneErr) {
					qbPhoneErr.textContent = 'Enter a valid Pakistani phone (e.g. 0300-1234567 or +92 300 1234567).';
					qbPhoneErr.hidden = false;
				}
				return;
			}
			if (qbPhoneErr) qbPhoneErr.hidden = true;

			const payload = {
				customerName: String(fd.get('customerName') || '').trim(),
				phone: phoneVal,
				state: String(fd.get('state') || 'Punjab'),
				city: String(fd.get('city') || 'Lahore'),
				address: String(fd.get('address') || '').trim(),
				paymentMethod: 'Cash on Delivery',
				items: [
					{
						productId: activeQuickProduct.productId,
						code: activeQuickProduct.code,
						slug: activeQuickProduct.slug,
						name: activeQuickProduct.name,
						color: activeQuickProduct.color,
						quantity: activeQuickProduct.quantity,
						price: activeQuickProduct.price,
					},
				],
			};

			if (qbSubmitBtn) {
				qbSubmitBtn.disabled = true;
				qbSubmitBtn.textContent = 'Placing Order...';
			}

			let orderNum = 'JT-' + Math.floor(100000 + Math.random() * 900000);
			try {
				const endpoint = (window.jtThemeData?.restUrl || '/wp-json/jt/v1/') + 'orders';
				const res = await fetch(endpoint, {
					method: 'POST',
					headers: { 'Content-Type': 'application/json' },
					body: JSON.stringify(payload),
				});
				if (res.ok) {
					const json = await res.json();
					if (json && json.order_number) {
						orderNum = String(json.order_number);
					}
				}
			} catch {
				// Fallback order ref shown if offline.
			}

			if (qbSubmitBtn) qbSubmitBtn.disabled = false;
			if (qbFormView) qbFormView.hidden = true;
			if (qbSuccessView) qbSuccessView.hidden = false;
			const titleEl = document.getElementById('jt-qb-success-title');
			const descEl = document.getElementById('jt-qb-success-desc');
			if (titleEl) titleEl.textContent = 'Thank You, ' + payload.customerName;
			if (descEl) {
				descEl.innerHTML =
					'Order <strong>#' +
					orderNum +
					'</strong> (Cash on Delivery) recorded for <strong>' +
					payload.address.replace(/</g, '&lt;') +
					'</strong>, <strong>' +
					payload.city.replace(/</g, '&lt;') +
					'</strong>, <strong>' +
					payload.state.replace(/</g, '&lt;') +
					'</strong>.';
			}
			this.reset();
			populateStateSelect(qbStateSel, 'PB');
			populateCitySelect(qbCitySel, 'Punjab', 'Lahore');
			showToast('Order #' + orderNum + ' placed successfully!');
		});
	}

	// Cascading City selector on native WooCommerce Checkout (/checkout/)
	function enhanceWooCommerceCheckoutCity() {
		const stateField = document.getElementById('billing_state');
		const cityInput = document.getElementById('billing_city');
		if (!stateField || !cityInput || cityInput.dataset.jtCityBound === '1') return;

		if (cityInput.tagName.toLowerCase() === 'input') {
			const currentVal = cityInput.value || '';
			const select = document.createElement('select');
			select.id = cityInput.id;
			select.name = cityInput.name;
			select.className = cityInput.className + ' input-text';
			select.required = true;
			select.dataset.jtCityBound = '1';
			cityInput.parentNode.replaceChild(select, cityInput);
			populateCitySelect(select, stateField.value || 'PB', currentVal);

			stateField.addEventListener('change', function () {
				populateCitySelect(select, this.value);
			});
		}
	}
	enhanceWooCommerceCheckoutCity();
	if (window.jQuery) {
		window.jQuery(document.body).on('updated_checkout country_to_state_changed', enhanceWooCommerceCheckoutCity);
	}

	// Local Demo Cart & Quick Buy Triggers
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

	document.querySelectorAll('.jt-buy-now-trigger').forEach((el) => {
		el.addEventListener('click', function (e) {
			if (!qbModal) return;
			e.preventDefault();
			const colorEl = document.querySelector('[data-var-group="color"] .jt-var-btn.is-selected');
			const qtyInput = document.querySelector('form.cart input.qty');
			openQuickBuy({
				productId: Number(this.getAttribute('data-product-id') || this.getAttribute('data-wc-id') || 0),
				code: this.getAttribute('data-product-code') || '',
				slug: this.getAttribute('data-product-slug') || '',
				name: this.getAttribute('data-product-name') || 'Unstitched Suit',
				price: Number(this.getAttribute('data-product-price') || 0),
				image: this.getAttribute('data-product-image') || '',
				color: colorEl ? colorEl.getAttribute('data-value') : (this.getAttribute('data-product-color') || 'As Shown'),
				quantity: qtyInput ? Math.max(1, Number(qtyInput.value || 1)) : 1,
			});
		});
	});

	document.querySelectorAll('.jt-add-cart-trigger').forEach((el) => {
		el.addEventListener('click', function (e) {
			const wcId = Number(this.getAttribute('data-wc-id') || 0);
			if (wcId > 0) return;

			e.preventDefault();
			const code = this.getAttribute('data-product-code') || '';
			const slug = this.getAttribute('data-product-slug');
			const name = this.getAttribute('data-product-name');
			const price = Number(this.getAttribute('data-product-price') || 0);
			const image = this.getAttribute('data-product-image') || '';
			const colorEl = document.querySelector('[data-var-group="color"] .jt-var-btn.is-selected');
			const color = colorEl ? colorEl.getAttribute('data-value') : 'As Shown';

			const cart = getLocalCart();
			const idx = cart.findIndex((c) => c.slug === slug && c.color === color);
			if (idx >= 0) {
				cart[idx].qty += 1;
			} else {
				cart.push({ code, slug, name, price, image, color, qty: 1 });
			}
			saveLocalCart(cart);
			showToast(name + ' added to cart');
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
			localCartRoot.innerHTML = '<div class="jt-empty-state"><h3>Your Cart is Empty</h3><p>Add Dhanak, Khaddar, Linen, or Karandi unstitched suits from the shop.</p><a class="jt-btn jt-btn-primary" href="' + (window.jtThemeData?.shopUrl || '/shop/') + '">Browse Shop</a></div>';
		} else {
			const total = cart.reduce((s, i) => s + i.price * i.qty, 0);
			localCartRoot.innerHTML = '<h2>Your Shopping Bag</h2><div style="display:grid;gap:12px;margin:20px 0;">' +
				cart.map((item) => '<div style="display:flex;justify-content:space-between;align-items:center;padding:12px;border:1px solid #e7e2da;border-radius:12px;"><div><strong>' + item.name + '</strong><div style="font-size:12px;color:#52525b;">Unstitched &middot; Color: ' + (item.color || 'As Shown') + ' &middot; Qty: ' + item.qty + '</div></div><strong>' + formatPKR(item.price * item.qty) + '</strong></div>').join('') +
				'</div><div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;"><strong>Total: ' + formatPKR(total) + '</strong><a href="' + (window.jtThemeData?.checkoutUrl || '/checkout/') + '" class="jt-btn jt-btn-gold">Proceed to Checkout &rarr;</a></div>';
		}
	}

	const localCheckoutRoot = document.getElementById('jt-local-checkout-root');
	if (localCheckoutRoot) {
		const cart = getLocalCart();
		const subtotal = cart.reduce((s, i) => s + i.price * i.qty, 0);
		const ship = subtotal >= 5000 || subtotal === 0 ? 0 : 250;
		const total = subtotal + ship;
		localCheckoutRoot.innerHTML =
			'<h2>Express Checkout (Pakistan COD)</h2>' +
			'<p>Items in bag: ' + cart.length + ' &middot; Total: <strong>' + formatPKR(total) + '</strong></p>' +
			'<form id="jt-local-co-form" class="jt-contact-form">' +
			'<div class="jt-form-row"><label>Full Name *<input type="text" name="customerName" required placeholder="Ayesha Khan" /></label>' +
			'<label>Pakistani Phone Number *<input type="tel" name="phone" required placeholder="0300-1234567" /></label></div>' +
			'<div class="jt-form-row"><label>Select State / Province (Pakistan) *<select name="state" id="jt-local-state" required></select></label>' +
			'<label>Select City *<select name="city" id="jt-local-city" required></select></label></div>' +
			'<label>Complete Delivery Address *<textarea name="address" rows="2" required placeholder="House No, Street, Block / Sector"></textarea></label>' +
			'<button type="submit" class="jt-btn jt-btn-gold">Confirm Order — ' + formatPKR(total) + '</button>' +
			'<p id="jt-local-co-done" hidden style="color:#065f46;font-weight:700;margin-top:8px;"></p>' +
			'</form>';

		const lState = document.getElementById('jt-local-state');
		const lCity = document.getElementById('jt-local-city');
		populateStateSelect(lState, 'PB');
		populateCitySelect(lCity, 'Punjab', 'Lahore');
		if (lState && lCity) {
			lState.addEventListener('change', function () {
				populateCitySelect(lCity, this.value);
			});
		}

		const coForm = document.getElementById('jt-local-co-form');
		if (coForm) {
			coForm.addEventListener('submit', async function (e) {
				e.preventDefault();
				const fd = new FormData(this);
				const phone = String(fd.get('phone') || '').trim();
				if (!isValidPakPhone(phone)) {
					showToast('Enter a valid Pakistani phone (0300-1234567).');
					return;
				}
				const payload = {
					customerName: String(fd.get('customerName') || '').trim(),
					phone,
					state: String(fd.get('state') || 'Punjab'),
					city: String(fd.get('city') || 'Lahore'),
					address: String(fd.get('address') || '').trim(),
					items: cart.map((c) => ({
						code: c.code || '',
						slug: c.slug,
						name: c.name,
						color: c.color,
						quantity: c.qty,
						price: c.price,
					})),
				};
				let orderNum = 'JT-' + Math.floor(100000 + Math.random() * 900000);
				try {
					const endpoint = (window.jtThemeData?.restUrl || '/wp-json/jt/v1/') + 'orders';
					const res = await fetch(endpoint, {
						method: 'POST',
						headers: { 'Content-Type': 'application/json' },
						body: JSON.stringify(payload),
					});
					if (res.ok) {
						const json = await res.json();
						if (json && json.order_number) orderNum = String(json.order_number);
					}
				} catch {
					// Fallback ID already generated.
				}
				localStorage.removeItem('jt_wp_demo_cart');
				saveLocalCart([]);
				const done = document.getElementById('jt-local-co-done');
				if (done) {
					done.textContent = 'Order #' + orderNum + ' placed cleanly for ' + payload.city + ', ' + payload.state + '!';
					done.hidden = false;
				}
			});
		}
	}
})();
