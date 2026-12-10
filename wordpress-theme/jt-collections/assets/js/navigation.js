/**
 * JT Collections Theme Interactions — Navy / Ivory / Gold Storefront
 *
 * Mobile Drawer, Desktop Dropdowns, Gallery Thumbnails, Video Switcher, Lightbox Zoom,
 * Wishlist CRUD, Slide-Over Cart Drawer (+/-/Remove/View Cart/Checkout + WC AJAX Sync),
 * Quick Buy Now COD Modal, Product Info Tabs, Review Form & Track Order.
 */
(function () {
	'use strict';

	function escapeHtml(str) {
		return String(str || '')
			.replace(/&/g, '&amp;')
			.replace(/</g, '&lt;')
			.replace(/>/g, '&gt;')
			.replace(/"/g, '&quot;');
	}

	function formatPKR(val) {
		if (val === null || val === undefined || val === '') return 'Price on Inquiry';
		return 'Rs. ' + Number(val).toLocaleString('en-PK') + '/-';
	}

	const toastEl = document.getElementById('jt-toast');
	let toastTimer = null;
	function showToast(msg) {
		if (!toastEl) return;
		toastEl.textContent = msg;
		toastEl.hidden = false;
		if (toastTimer) clearTimeout(toastTimer);
		toastTimer = setTimeout(() => {
			toastEl.hidden = true;
		}, 3200);
	}

	// =========================================================================
	// Mobile Drawer & Dropdown Submenus
	// =========================================================================
	const mobileToggle = document.getElementById('jt-mobile-menu-toggle');
	const mobileClose = document.getElementById('jt-mobile-menu-close');
	const mobileDrawer = document.getElementById('jt-mobile-drawer');
	const mobileOverlay = document.getElementById('jt-mobile-overlay');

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

	const mobileFilterBtn = document.getElementById('jt-mobile-filter-toggle');
	const shopSidebar = document.getElementById('jt-shop-sidebar');
	if (mobileFilterBtn && shopSidebar) {
		mobileFilterBtn.addEventListener('click', () => {
			const nextOpen = !shopSidebar.classList.contains('is-open');
			shopSidebar.classList.toggle('is-open', nextOpen);
			mobileFilterBtn.setAttribute('aria-expanded', nextOpen ? 'true' : 'false');
			const lbl = mobileFilterBtn.querySelector('span');
			if (lbl) lbl.textContent = nextOpen ? 'Hide Filters' : 'Filter Suits (Category, Cut, Price, Color)';
		});
	}

	document.querySelectorAll('.jt-mobile-submenu-toggle').forEach((btn) => {
		btn.addEventListener('click', function () {
			const item = this.closest('.jt-mobile-item');
			if (!item) return;
			const submenu = item.querySelector(':scope > .jt-mobile-submenu');
			if (!submenu) return;
			const expanded = this.getAttribute('aria-expanded') === 'true';
			this.setAttribute('aria-expanded', expanded ? 'false' : 'true');
			submenu.hidden = expanded;
		});
	});

	// =========================================================================
	// Wishlist CRUD (LocalStorage + Live Header Badge + Dedicated /wishlist/ Page)
	// =========================================================================
	const WISHLIST_KEY = 'jt_wp_wishlist_v1';
	function getWishlist() {
		try {
			const saved = JSON.parse(localStorage.getItem(WISHLIST_KEY) || 'null');
			return Array.isArray(saved) ? saved : ['ap-1512-ivory-slate-dhanak-3pc', 'd-6717-sage-coral-khaddar-3pc'];
		} catch {
			return [];
		}
	}
	function saveWishlist(list) {
		try {
			localStorage.setItem(WISHLIST_KEY, JSON.stringify(list));
		} catch {
			// Ignore storage errors.
		}
	}

	let wishlistSlugs = getWishlist();

	function refreshWishlistUI() {
		const hdrBadge = document.getElementById('jt-header-wishlist-count');
		if (hdrBadge) {
			hdrBadge.textContent = String(wishlistSlugs.length);
			hdrBadge.hidden = wishlistSlugs.length === 0;
		}
		const accCount = document.getElementById('jt-acc-wish-count');
		if (accCount) {
			accCount.textContent = wishlistSlugs.length + (wishlistSlugs.length === 1 ? ' Suit' : ' Suits');
		}
		document.querySelectorAll('.jt-wishlist-btn[data-wishlist-slug]').forEach((btn) => {
			const sl = btn.getAttribute('data-wishlist-slug') || '';
			btn.classList.toggle('is-active', wishlistSlugs.includes(sl));
		});
		renderWishlistPageGrid();
	}

	function toggleWishlistSlug(slug) {
		if (!slug) return;
		const exists = wishlistSlugs.includes(slug);
		if (exists) {
			wishlistSlugs = wishlistSlugs.filter((s) => s !== slug);
			showToast('Removed from wishlist');
		} else {
			wishlistSlugs = [slug, ...wishlistSlugs];
			showToast('Saved to wishlist');
		}
		saveWishlist(wishlistSlugs);
		refreshWishlistUI();
	}

	document.addEventListener('click', function (e) {
		const wishBtn = e.target.closest('.jt-wishlist-btn[data-wishlist-slug]');
		if (!wishBtn) return;
		e.preventDefault();
		toggleWishlistSlug(wishBtn.getAttribute('data-wishlist-slug'));
	});

	function renderWishlistPageGrid() {
		const root = document.getElementById('jt-wishlist-grid-root');
		if (!root) return;
		const catalogMap = (window.jtThemeData && window.jtThemeData.catalogMap) || {};
		const savedProducts = wishlistSlugs.map((sl) => catalogMap[sl]).filter(Boolean);

		if (savedProducts.length === 0) {
			root.className = '';
			root.innerHTML =
				'<div class="jt-empty-state"><h3>Your Wishlist is Empty</h3><p>Tap the heart icon on any unstitched suit to save it here.</p><a href="' +
				escapeHtml(window.jtThemeData?.shopUrl || '/shop/') +
				'" class="jt-btn jt-btn-primary">Browse Collections</a></div>';
			return;
		}

		root.className = 'jt-grid-4';
		root.innerHTML = savedProducts
			.map((p) => {
				return (
					'<article class="jt-product-card">' +
					'<div class="jt-product-media jt-portrait-contain">' +
					'<a href="' + escapeHtml(p.url) + '" class="jt-product-img-wrap">' +
					'<img src="' + escapeHtml(p.image) + '" alt="' + escapeHtml(p.name) + '" loading="lazy" />' +
					'</a>' +
					'<button type="button" class="jt-wishlist-btn is-active jt-card-wish" data-wishlist-slug="' + escapeHtml(p.slug) + '" aria-label="Remove from wishlist">' +
					'<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"></path></svg>' +
					'</button>' +
					'</div>' +
					'<div class="jt-product-body">' +
					'<div class="jt-product-meta-row"><span class="jt-product-cat">' + escapeHtml(p.category) + '</span><span class="jt-sku">' + escapeHtml(p.code) + '</span></div>' +
					'<h3 class="jt-product-title"><a href="' + escapeHtml(p.url) + '">' + escapeHtml(p.name) + '</a></h3>' +
					'<div class="jt-product-price-row"><span class="jt-price-current">' + escapeHtml(formatPKR(p.price)) + '</span></div>' +
					'<div class="jt-product-actions">' +
					'<button type="button" class="jt-btn jt-btn-gold jt-btn-sm jt-add-cart-trigger" style="grid-column:span 2;" data-product-id="' + escapeHtml(p.id) + '" data-product-code="' + escapeHtml(p.code) + '" data-product-slug="' + escapeHtml(p.slug) + '" data-product-name="' + escapeHtml(p.name) + '" data-product-pieces="' + escapeHtml(p.pieces) + '" data-product-price="' + escapeHtml(p.price) + '" data-product-image="' + escapeHtml(p.image) + '" data-product-color="' + escapeHtml(p.color) + '" data-product-url="' + escapeHtml(p.url) + '">Add to Cart</button>' +
					'</div>' +
					'</div>' +
					'</article>'
				);
			})
			.join('');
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
		document.querySelectorAll('.jt-thumb-btn[data-index]').forEach((b) => {
			b.classList.toggle('is-active', Number(b.getAttribute('data-index')) === idx);
		});
		const videoThumb = document.querySelector('.jt-video-thumb-btn');
		if (videoThumb) videoThumb.classList.remove('is-active');
	}

	function setProductMediaMode(mode, imgSrc, idx, videoMeta) {
		if (mode === 'video') {
			if (mainImg) mainImg.hidden = true;
			if (zoomBtn) zoomBtn.hidden = true;
			if (galleryPrev) galleryPrev.hidden = true;
			if (galleryNext) galleryNext.hidden = true;
			if (mainVideoWrap) mainVideoWrap.hidden = false;
			document.querySelectorAll('.jt-thumb-btn').forEach((b) => b.classList.remove('is-active'));
			if (videoMeta && videoMeta.btn) {
				videoMeta.btn.classList.add('is-active');
			} else {
				const videoThumb = document.querySelector('.jt-video-thumb-btn');
				if (videoThumb) videoThumb.classList.add('is-active');
			}
			if (mainVideo) {
				const nextMp4 = videoMeta && (videoMeta.mp4 || videoMeta.webm);
				if (nextMp4 && mainVideo.getAttribute('src') !== nextMp4) {
					mainVideo.setAttribute('src', nextMp4);
					if (videoMeta.poster) mainVideo.setAttribute('poster', videoMeta.poster);
					mainVideo.load();
				}
				mainVideo.muted = true;
				mainVideo.currentTime = 0;
				mainVideo.play().catch(() => { });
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
		mainImg.addEventListener('click', () => openZoom(activeGalleryIdx));
	}

	document.querySelectorAll('.jt-media-tab').forEach((tab) => {
		tab.addEventListener('click', function () {
			const mode = this.getAttribute('data-media-mode') || 'image';
			if (mode === 'video') {
				setProductMediaMode('video', '', null, {
					mp4: this.getAttribute('data-video-mp4') || '',
					webm: this.getAttribute('data-video-webm') || '',
					poster: this.getAttribute('data-video-poster') || '',
				});
				return;
			}
			setProductMediaMode('image');
		});
	});

	document.querySelectorAll('.jt-thumb-btn').forEach((btn) => {
		btn.addEventListener('click', function () {
			const mode = this.getAttribute('data-media-mode');
			if (mode === 'video') {
				setProductMediaMode('video', '', null, {
					btn: this,
					mp4: this.getAttribute('data-video-mp4') || '',
					webm: this.getAttribute('data-video-webm') || '',
					poster: this.getAttribute('data-video-poster') || '',
				});
				return;
			}
			setProductMediaMode('image', this.getAttribute('data-img'), Number(this.getAttribute('data-index') || 0));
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
		zoomModal.addEventListener('click', (e) => {
			if (e.target === zoomModal) closeZoom();
		});
	}
	if (zoomPrev) {
		zoomPrev.addEventListener('click', (e) => {
			e.stopPropagation();
			if (!zoomGallery.length) return;
			openZoom((activeGalleryIdx - 1 + zoomGallery.length) % zoomGallery.length);
		});
	}
	if (zoomNext) {
		zoomNext.addEventListener('click', (e) => {
			e.stopPropagation();
			if (!zoomGallery.length) return;
			openZoom((activeGalleryIdx + 1) % zoomGallery.length);
		});
	}

	// =========================================================================
	// Single Product Info Tabs (Description | Reviews | Shipping) + Reviews Form
	// =========================================================================
	function activateProductTab(targetId) {
		document.querySelectorAll('.jt-tab-btn').forEach((b) => {
			const active = b.getAttribute('data-tab-target') === targetId;
			b.classList.toggle('is-active', active);
			b.setAttribute('aria-selected', active ? 'true' : 'false');
		});
		document.querySelectorAll('.jt-tab-panel').forEach((panel) => {
			const active = panel.id === targetId;
			panel.classList.toggle('is-active', active);
			panel.hidden = !active;
		});
	}

	document.querySelectorAll('.jt-tab-btn').forEach((btn) => {
		btn.addEventListener('click', function () {
			activateProductTab(this.getAttribute('data-tab-target'));
		});
	});

	document.querySelectorAll('.jt-jump-reviews-btn').forEach((btn) => {
		btn.addEventListener('click', () => {
			activateProductTab('jt-tab-reviews');
			document.getElementById('jt-product-tabs')?.scrollIntoView({ behavior: 'smooth' });
		});
	});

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
		singleQtyMinus.addEventListener('click', () => {
			singleQty = Math.max(1, singleQty - 1);
			refreshSingleQtyUI();
		});
	}
	if (singleQtyPlus) {
		singleQtyPlus.addEventListener('click', () => {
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
				if (colorLabel) colorLabel.textContent = this.getAttribute('data-value') || this.textContent.trim();
			});
		});
	});

	const reviewForm = document.getElementById('jt-product-review-form');
	const reviewsList = document.getElementById('jt-reviews-list');
	const reviewCountEl = document.getElementById('jt-review-count');
	const reviewCountTabEl = document.getElementById('jt-review-count-tab');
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

			if (reviewCountEl) reviewCountEl.textContent = String(Number(reviewCountEl.textContent || 0) + 1);
			if (reviewCountTabEl) reviewCountTabEl.textContent = String(Number(reviewCountTabEl.textContent || 0) + 1);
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
					// Keep optimistic review visible.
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
					'<a href="' + escapeHtml(window.jtThemeData?.shopUrl || '/shop/') + '" class="jt-btn jt-btn-primary jt-btn-sm">Explore Shop</a>' +
					'</div>';
			} else {
				drawerItemsEl.innerHTML = cartItems
					.map((item, index) => {
						const itemUrl = item.url || (window.jtThemeData?.homeUrl || '/') + 'product/' + encodeURIComponent(item.slug || '') + '/';
						const lineTot = Number(item.price || 0) * Math.max(1, Number(item.qty || 1));
						return (
							'<div class="jt-drawer-item" data-index="' + index + '" data-cart-key="' + escapeHtml(item.cartKey || '') + '">' +
							'<a href="' + escapeHtml(itemUrl) + '" style="flex-shrink:0;"><img class="jt-drawer-item-img" src="' + escapeHtml(item.image) + '" alt="' + escapeHtml(item.name) + '" /></a>' +
							'<div class="jt-drawer-item-body">' +
							'<a class="jt-drawer-item-title" href="' + escapeHtml(itemUrl) + '">' + escapeHtml(item.name) + '</a>' +
							'<p class="jt-drawer-item-meta">' + escapeHtml((item.code ? item.code + ' · ' : '') + (item.pieces || 'Unstitched') + ' · ' + (item.color || 'As Shown')) + '</p>' +
							'<div class="jt-drawer-item-prices"><span class="jt-drawer-unit">' + escapeHtml(formatPKR(item.price)) + ' &times; ' + escapeHtml(item.qty) + '</span><span class="jt-drawer-line-total">' + escapeHtml(formatPKR(lineTot)) + '</span></div>' +
							'<div class="jt-drawer-item-ctrl">' +
							'<div class="jt-drawer-qty"><button type="button" data-drawer-op="dec" aria-label="Decrease quantity">&minus;</button><span>' + escapeHtml(item.qty) + '</span><button type="button" data-drawer-op="inc" aria-label="Increase quantity">+</button></div>' +
							'<button type="button" class="jt-drawer-remove-btn" data-drawer-op="remove" aria-label="Remove item">&times; Remove</button>' +
							'</div></div></div>'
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
		const existingIdx = cartItems.findIndex((c) => c.slug === item.slug && (c.color || 'As Shown') === (item.color || 'As Shown'));
		if (existingIdx >= 0) {
			cartItems[existingIdx].qty = Number(cartItems[existingIdx].qty || 1) + Number(item.qty || 1);
		} else {
			cartItems.push({ ...item });
		}
		if (activeCartMode === 'local') saveLocalCart(cartItems);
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
	document.querySelectorAll('.jt-open-drawer-btn').forEach((btn) => btn.addEventListener('click', openCartDrawer));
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
				if (nextQty <= 0) cartItems.splice(idx, 1);
				else item.qty = nextQty;
			} else if (op === 'remove') {
				nextQty = 0;
				cartItems.splice(idx, 1);
			}

			if (activeCartMode === 'local') saveLocalCart(cartItems);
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

	// Wire Add to Cart triggers dynamically using event delegation (supports Wishlist page rendered items too!)
	document.addEventListener('click', function (e) {
		const trigger = e.target.closest('.jt-add-cart-trigger');
		if (!trigger) return;
		e.preventDefault();
		const isSingle = trigger.getAttribute('data-single-source') === '1';
		const colorEl = document.querySelector('[data-var-group="color"] .jt-var-btn.is-selected');
		const color = isSingle && colorEl ? (colorEl.getAttribute('data-value') || 'As Shown') : (trigger.getAttribute('data-product-color') || 'As Shown');
		const qty = isSingle ? Math.max(1, singleQty) : 1;

		addItemToCartDrawer({
			wcId: Number(trigger.getAttribute('data-wc-id') || 0),
			productId: Number(trigger.getAttribute('data-wc-id') || trigger.getAttribute('data-product-id') || 0),
			code: trigger.getAttribute('data-product-code') || '',
			slug: trigger.getAttribute('data-product-slug') || '',
			name: trigger.getAttribute('data-product-name') || 'Unstitched Suit',
			pieces: trigger.getAttribute('data-product-pieces') || '3-Piece Unstitched',
			price: Number(trigger.getAttribute('data-product-price') || 0),
			image: trigger.getAttribute('data-product-image') || '',
			url: trigger.getAttribute('data-product-url') || '',
			color,
			qty,
		});
	});

	renderCartDrawerUI();
	refreshWishlistUI();

	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape') {
			closeZoom();
			closeCartDrawer();
		}
	});

	// =========================================================================
	// Pakistan States/Cities, Quick Buy Modal & Track Order
	// =========================================================================
	const PK_STATES = (window.jtThemeData && window.jtThemeData.pkStates) || {
		PB: { name: 'Punjab', cities: ['Lahore', 'Rawalpindi', 'Faisalabad', 'Multan', 'Gujranwala', 'Sialkot'] },
		SD: { name: 'Sindh', cities: ['Karachi', 'Hyderabad', 'Sukkur'] },
		KP: { name: 'Khyber Pakhtunkhwa', cities: ['Peshawar', 'Mardan', 'Abbottabad'] },
		IS: { name: 'Islamabad Capital Territory (ICT)', cities: ['Islamabad'] },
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
			if (preferredCode && (code === preferredCode || PK_STATES[code].name === preferredCode)) opt.selected = true;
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
		qbMinus.addEventListener('click', () => {
			if (!activeQuickProduct) return;
			activeQuickProduct.quantity = Math.max(1, activeQuickProduct.quantity - 1);
			refreshQuickBuyTotals();
		});
	}
	if (qbPlus) {
		qbPlus.addEventListener('click', () => {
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
				items: [{
					productId: activeQuickProduct.productId,
					code: activeQuickProduct.code,
					slug: activeQuickProduct.slug,
					name: activeQuickProduct.name,
					color: activeQuickProduct.color,
					quantity: activeQuickProduct.quantity,
					price: activeQuickProduct.price,
				}],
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
					if (json && json.order_number) orderNum = String(json.order_number);
				}
			} catch {
				// Ignore offline fallback.
			}

			if (qbSubmitBtn) qbSubmitBtn.disabled = false;
			if (qbFormView) qbFormView.hidden = true;
			if (qbSuccessView) qbSuccessView.hidden = false;
			const titleEl = document.getElementById('jt-qb-success-title');
			const descEl = document.getElementById('jt-qb-success-desc');
			if (titleEl) titleEl.textContent = 'Thank You, ' + payload.customerName;
			if (descEl) {
				descEl.innerHTML = 'Order <strong>#' + escapeHtml(orderNum) + '</strong> recorded for <strong>' + escapeHtml(payload.city) + ', ' + escapeHtml(payload.state) + '</strong>.';
			}
			this.reset();
			populateStateSelect(qbStateSel, 'PB');
			populateCitySelect(qbCitySel, 'Punjab', 'Lahore');
			showToast('Order #' + orderNum + ' placed cleanly!');
		});
	}

	document.addEventListener('click', function (e) {
		const trigger = e.target.closest('.jt-buy-now-trigger');
		if (!trigger || !qbModal) return;
		e.preventDefault();
		const colorEl = document.querySelector('[data-var-group="color"] .jt-var-btn.is-selected');
		openQuickBuy({
			productId: Number(trigger.getAttribute('data-product-id') || trigger.getAttribute('data-wc-id') || 0),
			code: trigger.getAttribute('data-product-code') || '',
			slug: trigger.getAttribute('data-product-slug') || '',
			name: trigger.getAttribute('data-product-name') || 'Unstitched Suit',
			price: Number(trigger.getAttribute('data-product-price') || 0),
			image: trigger.getAttribute('data-product-image') || '',
			color: colorEl ? colorEl.getAttribute('data-value') : (trigger.getAttribute('data-product-color') || 'As Shown'),
			quantity: singleQtyVal ? Math.max(1, singleQty) : 1,
		});
	});

	// Track Order Form Handler
	const trackForm = document.getElementById('jt-track-order-form');
	if (trackForm) {
		trackForm.addEventListener('submit', async function (e) {
			e.preventDefault();
			const input = document.getElementById('jt-track-order-input');
			const ref = (input ? input.value : 'JT-10025').replace(/^#/, '').trim();
			const refEl = document.getElementById('jt-track-ref');
			const recEl = document.getElementById('jt-track-recipient');
			const totEl = document.getElementById('jt-track-total');
			const stepper = document.getElementById('jt-track-stepper');
			const endpoint = trackForm.getAttribute('data-track-endpoint');

			let stageIdx = 2;
			if (endpoint) {
				try {
					const res = await fetch(endpoint + '?order=' + encodeURIComponent(ref));
					if (res.ok) {
						const d = await res.json();
						if (d && d.ok) {
							if (refEl) refEl.textContent = '#' + d.id;
							if (recEl) recEl.textContent = (d.customerName || 'Customer') + ' · ' + (d.city || 'Pakistan');
							if (totEl) totEl.textContent = formatPKR(d.total);
							stageIdx = typeof d.stageIndex === 'number' ? d.stageIndex : 1;
							if (stepper) {
								Array.from(stepper.querySelectorAll('.jt-step')).forEach((el, idx) => {
									el.classList.toggle('is-done', idx <= stageIdx);
								});
							}
							showToast('Order #' + d.id + ' tracking loaded');
							return;
						}
					}
				} catch {
					// Fallback sample below.
				}
			}
			if (refEl) refEl.textContent = '#' + ref;
			if (stepper) {
				Array.from(stepper.querySelectorAll('.jt-step')).forEach((el, idx) => {
					el.classList.toggle('is-done', idx <= stageIdx);
				});
			}
			showToast('Tracking details updated for #' + ref);
		});
	}

	// Cascading City selector on WooCommerce Checkout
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
			stateField.addEventListener('change', () => populateCitySelect(select, stateField.value));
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
			if (feedback) feedback.textContent = 'Welcome to JT Collections! Your seasonal preview invite is confirmed.';
			this.reset();
			showToast('Subscribed to JT Collections!');
		});
	}

	const contactForm = document.getElementById('jt-contact-form');
	if (contactForm) {
		contactForm.addEventListener('submit', async function (e) {
			e.preventDefault();
			const fd = new FormData(this);
			const endpoint = contactForm.getAttribute('data-contact-endpoint');
			if (endpoint) {
				try {
					await fetch(endpoint, {
						method: 'POST',
						headers: { 'Content-Type': 'application/json' },
						body: JSON.stringify({
							name: fd.get('name'),
							phone: fd.get('phone'),
							email: fd.get('email'),
							subject: fd.get('subject'),
							message: fd.get('message'),
						}),
					});
				} catch {
					// Ignore network error.
				}
			}
			const status = document.getElementById('jt-contact-status');
			if (status) status.hidden = false;
			this.reset();
			showToast('Message sent to JT Collections!');
		});
	}

	// Fallback Cart & Checkout pages (when WooCommerce plugin is inactive)
	function renderLocalCartPage() {
		const localCartRoot = document.getElementById('jt-local-cart-root');
		if (!localCartRoot) return;
		if (cartItems.length === 0) {
			localCartRoot.innerHTML =
				'<div class="jt-empty-state"><h3>Your Cart is Empty</h3><p>Add Dhanak, Khaddar, Linen, or Karandi unstitched suits from the shop.</p><a class="jt-btn jt-btn-primary" href="' + escapeHtml(window.jtThemeData?.shopUrl || '/shop/') + '">Browse Shop</a></div>';
			return;
		}
		const sum = computeCartSummary(cartItems);
		localCartRoot.innerHTML =
			'<h2 style="margin-bottom:16px;">Your Shopping Bag (' + sum.count + ')</h2><div style="display:grid;gap:12px;margin:16px 0;">' +
			cartItems.map((item, i) =>
				'<div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;padding:14px;border:1px solid var(--jt-border);border-radius:12px;background:#fff;">' +
				'<div style="display:flex;align-items:center;gap:12px;"><img src="' + escapeHtml(item.image) + '" style="width:56px;height:70px;object-fit:contain;border:1px solid var(--jt-border);border-radius:8px;" /><div><strong>' + escapeHtml(item.name) + '</strong><div style="font-size:12px;color:var(--jt-muted);">' + escapeHtml((item.code ? item.code + ' · ' : '') + (item.pieces || 'Unstitched') + ' · Color: ' + (item.color || 'As Shown')) + '</div></div></div>' +
				'<div style="display:flex;align-items:center;gap:16px;"><div class="jt-drawer-qty"><button type="button" data-local-op="dec" data-idx="' + i + '">&minus;</button><span>' + escapeHtml(item.qty) + '</span><button type="button" data-local-op="inc" data-idx="' + i + '">+</button></div><strong>' + escapeHtml(formatPKR(item.price * item.qty)) + '</strong><button type="button" class="jt-drawer-remove-btn" data-local-op="remove" data-idx="' + i + '">&times;</button></div></div>'
			).join('') +
			'</div><div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;"><strong>Estimated Total: ' + escapeHtml(formatPKR(sum.total)) + '</strong><a href="' + escapeHtml(window.jtThemeData?.checkoutUrl || '/checkout/') + '" class="jt-btn jt-btn-gold">Proceed to Checkout &rarr;</a></div>';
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
			'<h2>Express Checkout (Pakistan COD)</h2><p>Items in bag: ' + sum.count + ' &middot; Total: <strong>' + formatPKR(sum.total) + '</strong></p>' +
			'<form id="jt-local-co-form" class="jt-contact-form">' +
			'<div class="jt-form-row"><label>Full Name *<input type="text" name="customerName" required placeholder="Ayesha Khan" /></label>' +
			'<label>Pakistani Phone Number *<input type="tel" name="phone" required placeholder="0334-8829157" /></label></div>' +
			'<div class="jt-form-row"><label>Select State / Province *<select name="state" id="jt-local-state" required></select></label>' +
			'<label>Select City *<select name="city" id="jt-local-city" required></select></label></div>' +
			'<label>Complete Delivery Address *<textarea name="address" rows="2" required placeholder="House No, Street, Block / Sector"></textarea></label>' +
			'<button type="submit" class="jt-btn jt-btn-gold">Confirm Order — ' + formatPKR(sum.total) + '</button>' +
			'<p id="jt-local-co-done" hidden style="color:#065f46;font-weight:700;margin-top:8px;"></p></form>';

		const lState = document.getElementById('jt-local-state');
		const lCity = document.getElementById('jt-local-city');
		populateStateSelect(lState, 'PB');
		populateCitySelect(lCity, 'Punjab', 'Lahore');
		if (lState && lCity) lState.addEventListener('change', () => populateCitySelect(lCity, lState.value));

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
					items: cartItems.map((c) => ({ code: c.code || '', slug: c.slug, name: c.name, color: c.color, quantity: c.qty, price: c.price })),
				};
				let orderNum = 'JT-' + Math.floor(100000 + Math.random() * 900000);
				try {
					const endpoint = (window.jtThemeData?.restUrl || '/wp-json/jt/v1/') + 'orders';
					const res = await fetch(endpoint, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload) });
					if (res.ok) {
						const json = await res.json();
						if (json && json.order_number) orderNum = String(json.order_number);
					}
				} catch {
					// Fallback ID already set.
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

	// =========================================================================
	// Homepage Hero Slider (Image, Video & Mixed Carousel with Reduced Motion)
	// =========================================================================
	const heroSlider = document.getElementById('jt-hero-slider');
	if (heroSlider) {
		const slides = Array.from(heroSlider.querySelectorAll('.jt-hero-slide'));
		const dots = Array.from(heroSlider.querySelectorAll('.jt-slider-dot'));
		const prevArrow = heroSlider.querySelector('.jt-slider-prev');
		const nextArrow = heroSlider.querySelector('.jt-slider-next');
		const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		const autoplay = heroSlider.getAttribute('data-autoplay') === '1' && !reducedMotion;
		const intervalMs = Math.max(2500, Number(heroSlider.getAttribute('data-interval') || 6000));
		const pauseHover = heroSlider.getAttribute('data-pause-hover') === '1';

		let curIdx = 0;
		let slideTimer = null;

		function handleSlideMediaPlayback(slideEl, isActive) {
			const vid = slideEl.querySelector('.jt-hero-video');
			const fallbackImg = slideEl.querySelector('.jt-hero-video-fallback');
			if (!vid) return;
			if (isActive) {
				vid.muted = true;
				vid.playsInline = true;
				if (vid.preload === 'none') vid.preload = 'auto';
				const playPromise = vid.play();
				if (playPromise && typeof playPromise.catch === 'function') {
					playPromise.catch(() => {
						if (fallbackImg) {
							vid.hidden = true;
							fallbackImg.hidden = false;
						}
					});
				}
			} else {
				vid.pause();
			}
		}

		slides.forEach((sl) => {
			const vid = sl.querySelector('.jt-hero-video');
			const fallbackImg = sl.querySelector('.jt-hero-video-fallback');
			if (vid && fallbackImg) {
				vid.addEventListener('error', () => {
					vid.hidden = true;
					fallbackImg.hidden = false;
				});
			}
		});

		function showSlide(nextIdx) {
			if (!slides.length) return;
			curIdx = ((nextIdx % slides.length) + slides.length) % slides.length;
			slides.forEach((sl, idx) => {
				const active = idx === curIdx;
				sl.hidden = !active;
				sl.classList.toggle('is-active', active);
				handleSlideMediaPlayback(sl, active);
			});
			dots.forEach((dot, idx) => {
				dot.classList.toggle('is-active', idx === curIdx);
			});
		}

		function startAutoSlide() {
			if (!autoplay || slides.length < 2) return;
			stopAutoSlide();
			slideTimer = setInterval(() => showSlide(curIdx + 1), intervalMs);
		}

		function stopAutoSlide() {
			if (slideTimer) {
				clearInterval(slideTimer);
				slideTimer = null;
			}
		}

		if (prevArrow) prevArrow.addEventListener('click', () => { showSlide(curIdx - 1); startAutoSlide(); });
		if (nextArrow) nextArrow.addEventListener('click', () => { showSlide(curIdx + 1); startAutoSlide(); });
		dots.forEach((dot) => {
			dot.addEventListener('click', () => {
				showSlide(Number(dot.getAttribute('data-slide-to') || 0));
				startAutoSlide();
			});
		});

		if (pauseHover) {
			heroSlider.addEventListener('mouseenter', stopAutoSlide);
			heroSlider.addEventListener('mouseleave', startAutoSlide);
		}

		showSlide(0);
		startAutoSlide();
	}

	// =========================================================================
	// Responsive Viewport Sync Cookie for Server-Side 6/Page Mobile Pagination
	// =========================================================================
	function syncMobileViewportPaginationCookie() {
		const isMob = window.innerWidth <= 767;
		const nextVal = isMob ? '1' : '0';
		document.cookie = 'jt_is_mobile=' + nextVal + '; path=/; max-age=86400; SameSite=Lax';

		const gridRoot = document.getElementById('jt-products-grid');
		if (!gridRoot) return;
		const pageSize = parseInt(gridRoot.getAttribute('data-jt-mobile-page-size') || '0', 10);
		const totalItems = parseInt(gridRoot.getAttribute('data-jt-total-items') || '0', 10);
		const mismatch = (isMob && pageSize > 6 && totalItems > 6) || (!isMob && pageSize === 6 && totalItems > 6);
		if (mismatch) {
			try {
				const key = 'jt_vp_synced_' + nextVal;
				if (!sessionStorage.getItem(key)) {
					sessionStorage.setItem(key, '1');
					window.location.reload();
				}
			} catch {
				// Ignore storage quota / privacy mode restrictions.
			}
		}
	}

	syncMobileViewportPaginationCookie();
	let vpResizeTimer = null;
	window.addEventListener('resize', () => {
		if (vpResizeTimer) clearTimeout(vpResizeTimer);
		vpResizeTimer = setTimeout(syncMobileViewportPaginationCookie, 260);
	});
})();
