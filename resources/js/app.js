import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

// ============================================================
// TravelMate — Alpine.js Components & Utilities
// ============================================================

/**
 * Mobile navigation component
 */
Alpine.data('mobileMenu', () => ({
    open: false,
    toggle() {
        this.open = !this.open;
        document.body.classList.toggle('overflow-hidden', this.open);
    },
    close() {
        this.open = false;
        document.body.classList.remove('overflow-hidden');
    },
}));

/**
 * Dropdown component with outside-click handling
 */
Alpine.data('dropdown', () => ({
    open: false,
    toggle() {
        this.open = !this.open;
    },
    close() {
        this.open = false;
    },
}));

/**
 * Flash message auto-dismiss
 */
Alpine.data('flashMessage', () => ({
    show: true,
    init() {
        setTimeout(() => {
            this.show = false;
        }, 5000);
    },
}));

/**
 * Weather widget — fetches data from our API endpoint
 */
Alpine.data('weatherWidget', (destinationId) => ({
    loading: true,
    error: false,
    weather: null,

    async init() {
        try {
            const response = await axios.get(`/api/weather/${destinationId}`);
            this.weather = response.data;
        } catch (e) {
            this.error = true;
            console.error('Weather fetch failed:', e);
        } finally {
            this.loading = false;
        }
    },
}));

/**
 * Bookmark toggle (save/unsave destinations)
 */
Alpine.data('bookmark', (isSaved = false, savedTripId = null) => ({
    saved: isSaved,
    savedId: savedTripId,
    loading: false,

    async toggle(destinationId) {
        this.loading = true;
        try {
            if (this.saved) {
                await axios.delete(`/saved-trips/${this.savedId}`, {
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
                });
                this.saved = false;
                this.savedId = null;
            } else {
                const res = await axios.post('/saved-trips', {
                    destination_id: destinationId,
                    type: 'bookmark',
                    _token: document.querySelector('meta[name="csrf-token"]').content,
                });
                this.saved = true;
                this.savedId = res.data.id;
            }
        } catch (e) {
            console.error('Bookmark failed:', e);
        } finally {
            this.loading = false;
        }
    },
}));

/**
 * Star rating input component
 */
Alpine.data('starRating', (initialRating = 0) => ({
    rating: initialRating,
    hoverRating: 0,

    setRating(value) {
        this.rating = value;
    },
    setHover(value) {
        this.hoverRating = value;
    },
    clearHover() {
        this.hoverRating = 0;
    },
    isActive(star) {
        return star <= (this.hoverRating || this.rating);
    },
}));

/**
 * Search with debounce
 */
Alpine.data('searchBar', () => ({
    query: new URLSearchParams(window.location.search).get('search') || '',
    debounceTimer: null,

    submitSearch() {
        clearTimeout(this.debounceTimer);
        this.$refs.searchForm.submit();
    },

    debounceSearch() {
        clearTimeout(this.debounceTimer);
        this.debounceTimer = setTimeout(() => {
            this.$refs.searchForm.submit();
        }, 500);
    },
}));

/**
 * Image gallery for destination detail page
 */
Alpine.data('imageGallery', (images = []) => ({
    images: images,
    activeIndex: 0,

    setActive(index) {
        this.activeIndex = index;
    },
    get activeImage() {
        return this.images[this.activeIndex] || this.images[0] || '';
    },
    next() {
        this.activeIndex = (this.activeIndex + 1) % this.images.length;
    },
    prev() {
        this.activeIndex = (this.activeIndex - 1 + this.images.length) % this.images.length;
    },
}));

/**
 * Confirm modal (used for delete actions)
 */
Alpine.data('confirmModal', () => ({
    open: false,
    show() { this.open = true; },
    close() { this.open = false; },
}));

// ============================================================
// Scroll Reveal Observer
// ============================================================
document.addEventListener('DOMContentLoaded', () => {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px',
    });

    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
});

// ============================================================
// Start Alpine
// ============================================================
Alpine.start();
