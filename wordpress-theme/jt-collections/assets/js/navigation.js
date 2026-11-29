/**
 * JT Collections WordPress Theme — Navigation, Gallery, Zoom, Slide-Over Cart Drawer CRUD & Quick Buy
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

	function escapeHtml(str) {
		return String(str || '')
			.replace(/&/g, '&amp;')
			.replace(/</g, '&lt;')
			.replace(/>/g, '&gt;')
			.replace(/"/g, '&quot;');
	}

	function formatPKR(val) {
		return 'Rs. ' + Number(val || 0).toLocaleString('en-PK') + '/-';
	}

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

	// =========================================================================
	// Product Gallery Thumbnails, Video Switcher & Zoom Lightbox Modal
	// =========================================================================
	const mainImg = document.getElementById('jt-main-product-img');
	const mainVideoWrap = document.getElementById('jt-main-video-wrap');
	const mainVideo = document.getElementById('jt-main-product-video');
	const zoomBtn = document.getElementById('jt-gallery-zoom-btn');
	const zoomModal = document.getElementById('jt-zoom-modal');
	const zoomImg = document.getElementById('jt-zoom-img');
	const zoomClose = document.getElementById('jt-zoom-close');
	const zoomPrev = document.getElementById('jt-zoom-prev');
	const zoomNext = document.getElementById('jt-zoom-next');
	const galleryPrev = document.getElementById('jt-gallery-prev');
	const galleryNext = document.getElementById('jt-gallery-next');

	let zoomGallery = [];
	let activeGalleryIdx = 0;

	if (zoomBtn) {
		try {
			zoomGallery = JSON.parse(zoomBtn.getAttribute('data-gallery') || '[]');
		} catch {
			zoomGallery = [];
		}
	}

	function setActiveThumbByIndex(idx) {
		const thumbBtns = document.querySelectorAll('.jt-thumb-btn[data-index]');
		thumbBtns.forEach((b) => {
			b.classList.toggle('is-active', Number(b.getAttribute('data-index')) === idx);
		});
		const videoThumb = document.querySelector('.jt-video-thumb-btn');
		if (videoThumb) videoThumb.classList.remove('is-active');
	}

	function setProductMediaMode(mode, imgSrc, idx) {
		if (mode === 'video') {
			if (mainImg) mainImg.hidden = true;
			if (zoomBtn) zoomBtn.hidden = true;
			if (galleryPrev) galleryPrev.hidden = true;
			if (galleryNext) galleryNext.hidden = true;
			if (mainVideoWrap) mainVideoWrap.hidden = false;
			document.querySelectorAll('.jt-thumb-btn').forEach((b) => b.classList.remove('is-active'));
			const videoThumb = document.querySelector('.jt-video-thumb-btn');
			if (videoThumb) videoThumb.classList.add('is-active');
			if (mainVideo) {
				mainVideo.currentTime = 0;
				mainVideo.play().catch(() => {});
			}
		} else {
			if (mainVideo) mainVideo.pause();
			if (mainVideoWrap) mainVideoWrap.hidden = true;
			if (zoomBtn) zoomBtn.hidden = false;
			if (galleryPrev) galleryPrev.hidden = false;
			if (galleryNext) galleryNext.hidden = false;
			if (typeof idx === 'number') {
				activeGalleryIdx = idx;
				setActiveThumbByIndex(idx);
			}
			const nextSrc = imgSrc || zoomGallery[activeGalleryIdx];
			if (mainImg) {
				if (nextSrc) mainImg.src = nextSrc;
				mainImg.hidden = false;
			}
		}
		document.querySelectorAll('.jt-media-tab').forEach((tab) => {
			tab.classList.toggle('is-active', tab.getAttribute('data-media-mode') === mode);
		});
	}

	if (galleryPrev) {
		galleryPrev.addEventListener('click', function (e) {
			e.stopPropagation();
			if (!zoomGallery.length) return;
			const nextIdx = (activeGalleryIdx - 1 + zoomGallery.length) % zoomGallery.length;
			setProductMediaMode('image', zoomGallery[nextIdx], nextIdx);
		});
	}

	if (galleryNext) {
		galleryNext.addEventListener('click', function (e) {
			e.stopPropagation();
			if (!zoomGallery.length) return;
			const nextIdx = (activeGalleryIdx + 1) % zoomGallery.length;
			setProductMediaMode('image', zoomGallery[nextIdx], nextIdx);
		});
	}

	if (mainImg) {
		mainImg.addEventListener('click', function () {
			openZoom(activeGalleryIdx);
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
			const idx = Number(this.getAttribute('data-index') || 0);
			setProductMediaMode('image', src, idx);
		});
	});

	function openZoom(index) {
		if (!zoomModal || !zoomImg) return;
		const src = zoomGallery[index] || (mainImg ? mainImg.src : '');
		if (!src) return;
		activeGalleryIdx = index;
		zoomImg.src = src;
		if (zoomPrev && zoomNext) {
			const multi = zoomGallery.length > 1;
			zoomPrev.hidden = !multi;
			zoomNext.hidden = !multi;
		}
		zoomModal.hidden = false;
		document.body.style.overflow = 'hidden';
	}

	function closeZoom() {
		if (!zoomModal) return;
		zoomModal.hidden = true;
		document.body.style.overflow = '';
	}

	if (zoomBtn) zoomBtn.addEventListener('click', () => openZoom(activeGalleryIdx));
	if (zoomClose) zoomClose.addEventListener('click', closeZoom);
	if (zoomModal) {
		zoomModal.addEventListener('click', function (e) {
			if (e.target === zoomModal) closeZoom();
		});
	}
	if (zoomPrev) {
		zoomPrev.addEventListener('click', function (e) {
			e.stopPropagation();
			if (!zoomGallery.length) return;
			const nextIdx = (activeGalleryIdx - 1 + zoomGallery.length) % zoomGallery.length;
			openZoom(nextIdx);
		});
	}
	if (zoomNext) {
		zoomNext.addEventListener('click', function (e) {
			e.stopPropagation();
			if (!zoomGallery.length) return;
			const nextIdx = (activeGalleryIdx + 1) % zoomGallery.length;
			openZoom(nextIdx);
		});
	}

	// =========================================================================
	// Single Product Quantity Stepper & Color Selection
	// =========================================================================
	let singleQty = 1;
	const singleQtyMinus = document.getElementById('jt-single-qty-minus');
	const singleQtyPlus = document.getElementById('jt-single-qty-plus');
	const singleQtyVal = document.getElementById('jt-single-qty-val');
	const singleQtyWrap = document.querySelector('.jt-single-qty-pill');
	const singleBtnTotal = document.getElementById('jt-single-btn-total');

	function refreshSingleQtyUI() {
		if (singleQtyVal) singleQtyVal.textContent = String(singleQty);
		if (singleQtyWrap && singleBtnTotal) {
			const unit = Number(singleQtyWrap.getAttribute('data-unit-price') || 0);
			singleBtnTotal.textContent = formatPKR(unit * singleQty);
		}
	}

	if (singleQtyMinus) {
		singleQtyMinus.addEventListener('click', function () {
			singleQty = Math.max(1, singleQty - 1);
			refreshSingleQtyUI();
		});
	}
	if (singleQtyPlus) {
		singleQtyPlus.addEventListener('click', function () {
			singleQty += 1;
			refreshSingleQtyUI();
		});
	}

	const colorLabel = document.getElementById('jt-selected-color-name');
	document.querySelectorAll('.jt-var-options').forEach((group) => {
		group.querySelectorAll('.jt-var-btn').forEach((btn) => {
			btn.addEventListener('click', function () {
				group.querySelectorAll('.jt-var-btn').forEach((b) => b.classList.remove('is-selected'));
				this.classList.add('is-selected');
				if (colorLabel) {
					colorLabel.textContent = this.getAttribute('data-value') || this.textContent.trim();
				}
			});
		});
	});

	// =========================================================================
	// Interactive Product Review Form (REST API + Instant DOM Append)
	// =========================================================================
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

	// =========================================================================
	// Slide-Over Cart Drawer + Immediate Qty (+/-) & WooCommerce CRUD Sync
	// =========================================================================
	const FREE_SHIPPING_THRESHOLD = 5000;
	const cartLink = document.getElementById('jt-cart-link');
	const drawerOverlay = document.getElementById('jt-cart-overlay');
	const cartDrawer = document.getElementById('jt-cart-drawer');
	const drawerClose = document.getElementById('jt-drawer-close');
	const drawerClear = document.getElementById('jt-drawer-clear');
	const drawerCount = document.getElementById('jt-drawer-count');
	const drawerShipText = document.getElementById('jt-drawer-ship-text');
	const drawerShipBar = document.getElementById('jt-drawer-ship-bar');
	const drawerItemsEl = document.getElementById('jt-drawer-items');
	const drawerFooterEl = document.getElementById('jt-drawer-footer');
	const drawerSuitLabel = document.getElementById('jt-drawer-suit-label');
	const drawerSubtotalEl = document.getElementById('jt-drawer-subtotal');
	const drawerShippingEl = document.getElementById('jt-drawer-shipping');
	const drawerTotalEl = document.getElementById('jt-drawer-total');
	const headerCountEl = document.getElementById('jt-header-cart-count');
	const inBagBanner = document.getElementById('jt-in-bag-banner');
	const inBagText = document.getElementById('jt-in-bag-text');

	function getLocalCart() {
		try {
			return JSON.parse(localStorage.getItem('jt_wp_demo_cart') || '[]');
		} catch {
			return [];
		}
	}

	function saveLocalCart(items) {
		try {
			localStorage.setItem('jt_wp_demo_cart', JSON.stringify(items));
		} catch {
			// Ignore quota errors.
		}
	}

	const initialServerItems =
		window.jtThemeData && window.jtThemeData.wcActive && window.jtThemeData.initialCart && Array.isArray(window.jtThemeData.initialCart.items)
			? window.jtThemeData.initialCart.items
			: null;

	let activeCartMode = initialServerItems !== null ? 'wc' : 'local';
	let cartItems = initialServerItems !== null ? initialServerItems : getLocalCart();

	function computeCartSummary(items) {
		const count = items.reduce((s, i) => s + Math.max(1, Number(i.qty || 1)), 0);
		const subtotal = items.reduce((s, i) => s + Number(i.price || 0) * Math.max(1, Number(i.qty || 1)), 0);
		const shipping = subtotal >= FREE_SHIPPING_THRESHOLD || subtotal <= 0 ? 0 : 250;
		return { count, subtotal, shipping, total: subtotal + shipping };
	}

	function renderCartDrawerUI() {
		const summary = computeCartSummary(cartItems);
		if (headerCountEl) headerCountEl.textContent = String(summary.count);
		if (drawerCount) drawerCount.textContent = String(summary.count);
		if (drawerClear) drawerClear.hidden = cartItems.length === 0;

		const remaining = Math.max(0, FREE_SHIPPING_THRESHOLD - summary.subtotal);
		const pct = Math.min(100, Math.round((summary.subtotal / FREE_SHIPPING_THRESHOLD) * 100));
		if (drawerShipText) {
			drawerShipText.textContent =
				remaining === 0 && summary.subtotal > 0
					? 'Complimentary nationwide delivery unlocked!'
					: 'Add ' + formatPKR(remaining) + ' more for free delivery';
		}
		if (drawerShipBar) drawerShipBar.style.width = pct + '%';

		if (drawerItemsEl) {
			if (cartItems.length === 0) {
				drawerItemsEl.innerHTML =
					'<div class="jt-drawer-empty">' +
					'<svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="1.6"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"></path><path d="M3 6h18"></path><path d="M16 10a4 4 0 0 1-8 0"></path></svg>' +
					'<h4>Your shopping bag is empty</h4>' +
					'<p>Explore unstitched Dhanak, Khaddar, Linen &amp; Karandi suits.</p>' +
					'<a href="' +
					escapeHtml(window.jtThemeData?.shopUrl || '/shop/') +
					'" class="jt-btn jt-btn-primary jt-btn-sm">Explore Shop</a>' +
					'</div>';
			} else {
				drawerItemsEl.innerHTML = cartItems
					.map((item, index) => {
						const itemUrl = item.url || (window.jtThemeData?.homeUrl || '/') + 'product/' + encodeURIComponent(item.slug || '') + '/';
						const lineTot = Number(item.price || 0) * Math.max(1, Number(item.qty || 1));
						return (
							'<div class="jt-drawer-item" data-index="' +
							index +
							'" data-cart-key="' +
							escapeHtml(item.cartKey || '') +
							'">' +
							'<a href="' +
							escapeHtml(itemUrl) +
							'" style="flex-shrink:0;">' +
							'<img class="jt-drawer-item-img" src="' +
							escapeHtml(item.image) +
							'" alt="' +
							escapeHtml(item.name) +
							'" />' +
							'</a>' +
							'<div class="jt-drawer-item-body">' +
							'<a class="jt-drawer-item-title" href="' +
							escapeHtml(itemUrl) +
							'">' +
							escapeHtml(item.name) +
							'</a>' +
							'<p class="jt-drawer-item-meta">' +
							escapeHtml((item.code ? item.code + ' · ' : '') + (item.pieces || 'Unstitched') + ' · ' + (item.color || 'As Shown')) +
							'</p>' +
							'<div class="jt-drawer-item-prices">' +
							'<span class="jt-drawer-unit">' +
							escapeHtml(formatPKR(item.price)) +
							' &times; ' +
							escapeHtml(item.qty) +
							'</span>' +
							'<span class="jt-drawer-line-total">' +
							escapeHtml(formatPKR(lineTot)) +
							'</span>' +
							'</div>' +
							'<div class="jt-drawer-item-ctrl">' +
							'<div class="jt-drawer-qty">' +
							'<button type="button" data-drawer-op="dec" aria-label="Decrease quantity">&minus;</button>' +
							'<span>' +
							escapeHtml(item.qty) +
							'</span>' +
							'<button type="button" data-drawer-op="inc" aria-label="Increase quantity">+</button>' +
							'</div>' +
							'<button type="button" class="jt-drawer-remove-btn" data-drawer-op="remove" aria-label="Remove item">&times; Remove</button>' +
							'</div>' +
							'</div>' +
							'</div>'
						);
					})
					.join('');
			}
		}

		if (drawerFooterEl) drawerFooterEl.hidden = cartItems.length === 0;
		if (drawerSuitLabel) drawerSuitLabel.textContent = summary.count + (summary.count === 1 ? ' suit' : ' suits');
		if (drawerSubtotalEl) drawerSubtotalEl.textContent = formatPKR(summary.subtotal);
		if (drawerShippingEl) drawerShippingEl.textContent = summary.shipping === 0 ? 'FREE' : formatPKR(summary.shipping);
		if (drawerTotalEl) drawerTotalEl.textContent = formatPKR(summary.total);

		if (inBagBanner && inBagText) {
			const trackSlug = inBagBanner.getAttribute('data-track-slug');
			const matches = cartItems.filter((c) => c.slug === trackSlug);
			const matchQty = matches.reduce((s, m) => s + Number(m.qty || 1), 0);
			const matchTotal = matches.reduce((s, m) => s + Number(m.price || 0) * Number(m.qty || 1), 0);
			if (matchQty > 0) {
				inBagText.textContent = matchQty + (matchQty === 1 ? ' suit' : ' suits') + ' currently in your bag (' + formatPKR(matchTotal) + ')';
				inBagBanner.hidden = false;
			} else {
				inBagBanner.hidden = true;
			}
		}
	}

	function openCartDrawer() {
		if (!cartDrawer || !drawerOverlay) return;
		renderCartDrawerUI();
		drawerOverlay.hidden = false;
		cartDrawer.hidden = false;
		document.body.style.overflow = 'hidden';
	}

	function closeCartDrawer() {
		if (!cartDrawer || !drawerOverlay) return;
		cartDrawer.hidden = true;
		drawerOverlay.hidden = true;
		document.body.style.overflow = '';
	}

	async function sendWcCartAjax(formMap) {
		if (!window.jtThemeData || !window.jtThemeData.ajaxUrl) return null;
		try {
			const body = new URLSearchParams({ action: 'jt_cart_crud', ...formMap });
			const res = await fetch(window.jtThemeData.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
				body: body.toString(),
			});
			if (!res.ok) return null;
			const json = await res.json();
			return json && json.success ? json.data : null;
		} catch {
			return null;
		}
	}

	async function addItemToCartDrawer(item) {
		// Optimistic add for instant drawer slide-open without delay
		const existingIdx = cartItems.findIndex((c) => c.slug === item.slug && (c.color || 'As Shown') === (item.color || 'As Shown'));
		if (existingIdx >= 0) {
			cartItems[existingIdx].qty = Number(cartItems[existingIdx].qty || 1) + Number(item.qty || 1);
		} else {
			cartItems.push({ ...item });
		}
		if (activeCartMode === 'local') {
			saveLocalCart(cartItems);
		}
		renderCartDrawerUI();
		openCartDrawer();
		showToast((item.code || item.name) + ' added to bag');

		if (window.jtThemeData && window.jtThemeData.wcActive) {
			const serverData = await sendWcCartAjax({
				op: 'add',
				wc_id: String(item.wcId || 0),
				product_id: String(item.productId || 0),
				slug: item.slug || '',
				code: item.code || '',
				color: item.color || 'As Shown',
				quantity: String(item.qty || 1),
			});
			if (serverData && !serverData.fallback && Array.isArray(serverData.items)) {
				activeCartMode = 'wc';
				cartItems = serverData.items;
				renderCartDrawerUI();
			} else {
				activeCartMode = 'local';
				saveLocalCart(cartItems);
			}
		}
	}

	if (cartLink) {
		cartLink.addEventListener('click', function (e) {
			if (!cartDrawer) return;
			e.preventDefault();
			openCartDrawer();
		});
	}
	document.querySelectorAll('.jt-open-drawer-btn').forEach((btn) => {
		btn.addEventListener('click', openCartDrawer);
	});
	if (drawerClose) drawerClose.addEventListener('click', closeCartDrawer);
	if (drawerOverlay) drawerOverlay.addEventListener('click', closeCartDrawer);

	if (drawerClear) {
		drawerClear.addEventListener('click', async function () {
			cartItems = [];
			saveLocalCart([]);
			renderCartDrawerUI();
			if (window.jtThemeData && window.jtThemeData.wcActive && activeCartMode === 'wc') {
				const res = await sendWcCartAjax({ op: 'clear' });
				if (res && Array.isArray(res.items)) {
					cartItems = res.items;
					renderCartDrawerUI();
				}
			}
			renderLocalCartPage();
		});
	}

	if (drawerItemsEl) {
		drawerItemsEl.addEventListener('click', async function (e) {
			const btn = e.target.closest('[data-drawer-op]');
			if (!btn) return;
			const rowEl = btn.closest('.jt-drawer-item');
			if (!rowEl) return;
			const idx = Number(rowEl.getAttribute('data-index'));
			const item = cartItems[idx];
			if (!item) return;

			const op = btn.getAttribute('data-drawer-op');
			const cartKey = item.cartKey || rowEl.getAttribute('data-cart-key') || '';
			let nextQty = Number(item.qty || 1);

			if (op === 'inc') {
				nextQty += 1;
				item.qty = nextQty;
			} else if (op === 'dec') {
				nextQty -= 1;
				if (nextQty <= 0) {
					cartItems.splice(idx, 1);
				} else {
					item.qty = nextQty;
				}
			} else if (op === 'remove') {
				nextQty = 0;
				cartItems.splice(idx, 1);
			}

			if (activeCartMode === 'local') {
				saveLocalCart(cartItems);
			}
			renderCartDrawerUI();
			renderLocalCartPage();

			if (window.jtThemeData && window.jtThemeData.wcActive && cartKey) {
				const res = await sendWcCartAjax({
					op: nextQty <= 0 ? 'remove' : 'update',
					cart_key: cartKey,
					quantity: String(Math.max(0, nextQty)),
				});
				if (res && !res.fallback && Array.isArray(res.items)) {
					cartItems = res.items;
					renderCartDrawerUI();
				}
			}
		});
	}

	// Wire ALL "Add to Cart" triggers (both single-product & product-card across Shop/Home/Category)
	document.querySelectorAll('.jt-add-cart-trigger').forEach((el) => {
		el.addEventListener('click', function (e) {
			e.preventDefault();
			const isSingle = this.getAttribute('data-single-source') === '1';
			const colorEl = document.querySelector('[data-var-group="color"] .jt-var-btn.is-selected');
			const color = (isSingle && colorEl)
				? (colorEl.getAttribute('data-value') || 'As Shown')
				: (this.getAttribute('data-product-color') || 'As Shown');
			const qty = isSingle ? Math.max(1, singleQty) : 1;

			addItemToCartDrawer({
				wcId: Number(this.getAttribute('data-wc-id') || 0),
				productId: Number(this.getAttribute('data-wc-id') || this.getAttribute('data-product-id') || 0),
				code: this.getAttribute('data-product-code') || '',
				slug: this.getAttribute('data-product-slug') || '',
				name: this.getAttribute('data-product-name') || 'Unstitched Suit',
				pieces: this.getAttribute('data-product-pieces') || '3-Piece Unstitched',
				price: Number(this.getAttribute('data-product-price') || 0),
				image: this.getAttribute('data-product-image') || '',
				url: this.getAttribute('data-product-url') || '',
				color,
				qty,
			});
		});
	});

	// Render initial cart state on load (updates header bag count & single-product In-Bag banner)
	renderCartDrawerUI();

	// Escape key closes drawer, zoom lightbox, or quick buy modal
	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape') {
			closeZoom();
			closeCartDrawer();
		}
	});

	// =========================================================================
	// Pakistan States & Cities + Quick Buy Now Modal + WooCommerce Checkout
	// =========================================================================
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
		closeCartDrawer();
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
					qbPhoneErr.textContent = 'Enter a valid Pakistani phone (e.g. 0334-8829157 or +92 334 8829157).';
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
					escapeHtml(orderNum) +
					'</strong> (Cash on Delivery) recorded for <strong>' +
					escapeHtml(payload.address) +
					'</strong>, <strong>' +
					escapeHtml(payload.city) +
					'</strong>, <strong>' +
					escapeHtml(payload.state) +
					'</strong>.';
			}
			this.reset();
			populateStateSelect(qbStateSel, 'PB');
			populateCitySelect(qbCitySel, 'Punjab', 'Lahore');
			showToast('Order #' + orderNum + ' placed successfully!');
		});
	}

	document.querySelectorAll('.jt-buy-now-trigger').forEach((el) => {
		el.addEventListener('click', function (e) {
			if (!qbModal) return;
			e.preventDefault();
			const colorEl = document.querySelector('[data-var-group="color"] .jt-var-btn.is-selected');
			openQuickBuy({
				productId: Number(this.getAttribute('data-product-id') || this.getAttribute('data-wc-id') || 0),
				code: this.getAttribute('data-product-code') || '',
				slug: this.getAttribute('data-product-slug') || '',
				name: this.getAttribute('data-product-name') || 'Unstitched Suit',
				price: Number(this.getAttribute('data-product-price') || 0),
				image: this.getAttribute('data-product-image') || '',
				color: colorEl ? colorEl.getAttribute('data-value') : (this.getAttribute('data-product-color') || 'As Shown'),
				quantity: singleQtyVal ? Math.max(1, singleQty) : 1,
			});
		});
	});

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

	// Fallback Cart & Checkout pages (when WooCommerce plugin is inactive)
	function renderLocalCartPage() {
		const localCartRoot = document.getElementById('jt-local-cart-root');
		if (!localCartRoot) return;
		if (cartItems.length === 0) {
			localCartRoot.innerHTML =
				'<div class="jt-empty-state"><h3>Your Cart is Empty</h3><p>Add Dhanak, Khaddar, Linen, or Karandi unstitched suits from the shop.</p><a class="jt-btn jt-btn-primary" href="' +
				escapeHtml(window.jtThemeData?.shopUrl || '/shop/') +
				'">Browse Shop</a></div>';
			return;
		}
		const sum = computeCartSummary(cartItems);
		localCartRoot.innerHTML =
			'<h2>Your Shopping Bag (' +
			sum.count +
			')</h2><div style="display:grid;gap:12px;margin:20px 0;">' +
			cartItems
				.map(
					(item, i) =>
						'<div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;padding:14px;border:1px solid #e7e2da;border-radius:14px;">' +
						'<div style="display:flex;align-items:center;gap:12px;"><img src="' +
						escapeHtml(item.image) +
						'" style="width:56px;height:70px;object-fit:contain;border:1px solid #e7e2da;border-radius:8px;" /><div><strong>' +
						escapeHtml(item.name) +
						'</strong><div style="font-size:12px;color:#52525b;">' +
						escapeHtml((item.code ? item.code + ' · ' : '') + (item.pieces || 'Unstitched') + ' · Color: ' + (item.color || 'As Shown')) +
						'</div></div></div>' +
						'<div style="display:flex;align-items:center;gap:16px;"><div class="jt-drawer-qty"><button type="button" data-local-op="dec" data-idx="' +
						i +
						'">&minus;</button><span>' +
						escapeHtml(item.qty) +
						'</span><button type="button" data-local-op="inc" data-idx="' +
						i +
						'">+</button></div><strong>' +
						escapeHtml(formatPKR(item.price * item.qty)) +
						'</strong><button type="button" class="jt-drawer-remove-btn" data-local-op="remove" data-idx="' +
						i +
						'">&times;</button></div></div>'
				)
				.join('') +
			'</div><div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;"><strong>Total: ' +
			escapeHtml(formatPKR(sum.total)) +
			'</strong><a href="' +
			escapeHtml(window.jtThemeData?.checkoutUrl || '/checkout/') +
			'" class="jt-btn jt-btn-gold">Proceed to Checkout &rarr;</a></div>';
	}

	const localCartRoot = document.getElementById('jt-local-cart-root');
	if (localCartRoot) {
		renderLocalCartPage();
		localCartRoot.addEventListener('click', function (e) {
			const btn = e.target.closest('[data-local-op]');
			if (!btn) return;
			const idx = Number(btn.getAttribute('data-idx'));
			const op = btn.getAttribute('data-local-op');
			if (!cartItems[idx]) return;
			if (op === 'inc') cartItems[idx].qty += 1;
			else if (op === 'dec') {
				if (cartItems[idx].qty <= 1) cartItems.splice(idx, 1);
				else cartItems[idx].qty -= 1;
			} else if (op === 'remove') cartItems.splice(idx, 1);
			saveLocalCart(cartItems);
			renderCartDrawerUI();
			renderLocalCartPage();
		});
	}

	const localCheckoutRoot = document.getElementById('jt-local-checkout-root');
	if (localCheckoutRoot) {
		const sum = computeCartSummary(cartItems);
		localCheckoutRoot.innerHTML =
			'<h2>Express Checkout (Pakistan COD)</h2>' +
			'<p>Items in bag: ' +
			sum.count +
			' &middot; Total: <strong>' +
			formatPKR(sum.total) +
			'</strong></p>' +
			'<form id="jt-local-co-form" class="jt-contact-form">' +
			'<div class="jt-form-row"><label>Full Name *<input type="text" name="customerName" required placeholder="Ayesha Khan" /></label>' +
			'<label>Pakistani Phone Number *<input type="tel" name="phone" required placeholder="0334-8829157" /></label></div>' +
			'<div class="jt-form-row"><label>Select State / Province (Pakistan) *<select name="state" id="jt-local-state" required></select></label>' +
			'<label>Select City *<select name="city" id="jt-local-city" required></select></label></div>' +
			'<label>Complete Delivery Address *<textarea name="address" rows="2" required placeholder="House No, Street, Block / Sector"></textarea></label>' +
			'<button type="submit" class="jt-btn jt-btn-gold">Confirm Order — ' +
			formatPKR(sum.total) +
			'</button>' +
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
					showToast('Enter a valid Pakistani phone (0334-8829157).');
					return;
				}
				const payload = {
					customerName: String(fd.get('customerName') || '').trim(),
					phone,
					state: String(fd.get('state') || 'Punjab'),
					city: String(fd.get('city') || 'Lahore'),
					address: String(fd.get('address') || '').trim(),
					items: cartItems.map((c) => ({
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
				cartItems = [];
				saveLocalCart([]);
				renderCartDrawerUI();
				const done = document.getElementById('jt-local-co-done');
				if (done) {
					done.textContent = 'Order #' + orderNum + ' placed cleanly for ' + payload.city + ', ' + payload.state + '!';
					done.hidden = false;
				}
			});
		}
	}
})();
