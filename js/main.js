/**
 * Asmak Abu Ammar - Main Interactive JavaScript
 * Ordering via Phone & WhatsApp
 */

document.addEventListener('DOMContentLoaded', function () {
    const WHATSAPP_NUMBER = '201061777570';

    function normalizeArabic(str) {
        if (!str) return '';
        return String(str).toLowerCase()
            .replace(/[إأآا]/g, 'ا')
            .replace(/[ىي]/g, 'ي')
            .replace(/[ةه]/g, 'ه')
            .replace(/[\u064B-\u065F]/g, '')
            .trim();
    }

    // 1. Mobile Menu Toggle (with aria-expanded, icon swap, Escape & outside click)
    const mobileBtn = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    const mobileIcon = document.getElementById('mobile-menu-icon');

    function setMobileMenuOpen(isOpen) {
        if (!mobileMenu || !mobileBtn) return;
        mobileMenu.classList.toggle('hidden', !isOpen);
        mobileBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        if (mobileIcon) {
            mobileIcon.classList.toggle('fa-bars', !isOpen);
            mobileIcon.classList.toggle('fa-xmark', isOpen);
        }
    }

    if (mobileBtn && mobileMenu) {
        mobileBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            const isCurrentlyHidden = mobileMenu.classList.contains('hidden');
            setMobileMenuOpen(isCurrentlyHidden);
        });

        mobileMenu.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                setMobileMenuOpen(false);
            });
        });

        document.addEventListener('click', function (e) {
            if (!mobileMenu.classList.contains('hidden') && !mobileMenu.contains(e.target) && !mobileBtn.contains(e.target)) {
                setMobileMenuOpen(false);
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !mobileMenu.classList.contains('hidden')) {
                setMobileMenuOpen(false);
                mobileBtn.focus();
            }
        });
    }

    // 2. Category Filter Tabs + Live Search
    const filterTabs = document.querySelectorAll('.filter-tab');
    const productCards = document.querySelectorAll('.product-card');
    const searchInput = document.getElementById('frontend-menu-search');
    const searchClearBtn = document.getElementById('frontend-search-clear');
    const emptyStateEl = document.getElementById('menu-empty-state');
    const resetFilterBtn = document.getElementById('menu-reset-filter-btn');
    let activeCategory = 'all';

    function applyMenuFilters() {
        const query = searchInput ? normalizeArabic(searchInput.value) : '';
        let visibleCount = 0;

        if (searchClearBtn) {
            searchClearBtn.classList.toggle('hidden', !query);
            searchClearBtn.classList.toggle('flex', Boolean(query));
        }

        productCards.forEach(function (card) {
            const categories = card.getAttribute('data-category') || '';
            const matchesCat = (activeCategory === 'all' || categories.includes(activeCategory));

            let matchesSearch = true;
            if (query) {
                const titleEl = card.querySelector('.product-title');
                const descEl = card.querySelector('p');
                const text = normalizeArabic((titleEl ? titleEl.textContent : '') + ' ' + (descEl ? descEl.textContent : ''));
                matchesSearch = text.includes(query);
            }

            if (matchesCat && matchesSearch) {
                card.style.display = 'flex';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        if (emptyStateEl) {
            emptyStateEl.classList.toggle('hidden', visibleCount > 0);
        }
    }

    filterTabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            filterTabs.forEach(function (t) {
                t.classList.remove('active');
            });
            tab.classList.add('active');
            activeCategory = tab.getAttribute('data-filter') || 'all';
            applyMenuFilters();

            if (typeof tab.scrollIntoView === 'function') {
                tab.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
            }
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', applyMenuFilters);
    }

    if (searchClearBtn && searchInput) {
        searchClearBtn.addEventListener('click', function () {
            searchInput.value = '';
            applyMenuFilters();
            searchInput.focus();
        });
    }

    if (resetFilterBtn) {
        resetFilterBtn.addEventListener('click', function () {
            if (searchInput) searchInput.value = '';
            activeCategory = 'all';
            filterTabs.forEach(function (t) {
                t.classList.toggle('active', t.getAttribute('data-filter') === 'all');
            });
            applyMenuFilters();
        });
    }

    // 3. WhatsApp Direct Ordering from Product Cards
    document.querySelectorAll('.whatsapp-order-btn').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();

            const card = btn.closest('.product-card');
            const itemTitle = card ? (card.querySelector('.product-title')?.textContent.trim() || btn.getAttribute('data-title')) : btn.getAttribute('data-title');
            const currentPrice = btn.getAttribute('data-price') || card?.querySelector('.text-orange-600')?.textContent.trim() || '';

            let message = 'مرحباً أسماك أبو عمار 🐟،\nأود الاستفسار والطلب:\n';
            message += '• الصنف: ' + itemTitle + '\n';
            if (currentPrice) {
                message += '• السعر: ' + currentPrice + '\n';
            }
            message += '\nمن فضلك تأكيد توفر الطلب ووقت التوصيل.';

            const url = 'https://wa.me/' + WHATSAPP_NUMBER + '?text=' + encodeURIComponent(message);
            window.open(url, '_blank');
        });
    });
});
