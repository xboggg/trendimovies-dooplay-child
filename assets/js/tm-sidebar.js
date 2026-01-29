/**
 * TrendiMovies Sidebar JavaScript
 * Handles: Collapsible sections, countdown timers, cookie tracking, rating slider
 */

(function() {
    'use strict';

    // =====================================================
    // COLLAPSIBLE SECTIONS
    // =====================================================

    // Load saved states from localStorage
    function loadSectionStates() {
        const saved = localStorage.getItem('tm_sidebar_states');
        if (saved) {
            try {
                return JSON.parse(saved);
            } catch (e) {
                return {};
            }
        }
        return {};
    }

    // Save section states to localStorage
    function saveSectionStates(states) {
        localStorage.setItem('tm_sidebar_states', JSON.stringify(states));
    }

    // Toggle section visibility
    window.tmToggleSection = function(sectionId) {
        const section = document.querySelector('[data-section="' + sectionId + '"]');
        if (!section) return;

        section.classList.toggle('collapsed');

        // Save state
        const states = loadSectionStates();
        states[sectionId] = section.classList.contains('collapsed');
        saveSectionStates(states);
    };

    // Initialize sections - ONLY collapse if explicitly saved as collapsed
    function initSections() {
        const states = loadSectionStates();
        const sections = document.querySelectorAll('.tm-sidebar-section[data-section]');
        
        sections.forEach(function(section) {
            const sectionId = section.getAttribute('data-section');
            // Only collapse if explicitly saved as true
            if (states[sectionId] === true) {
                section.classList.add('collapsed');
            } else {
                // Ensure section is expanded
                section.classList.remove('collapsed');
            }
        });
    }

    // =====================================================
    // COUNTDOWN TIMERS
    // =====================================================

    function updateCountdowns() {
        const countdowns = document.querySelectorAll('.tm-countdown');
        const now = Date.now();

        countdowns.forEach(function(countdown) {
            const timestamp = parseInt(countdown.dataset.timestamp, 10);
            const diff = timestamp - now;

            if (diff <= 0) {
                countdown.innerHTML = '<span class="tm-released">Released!</span>';
                return;
            }

            const days = Math.floor(diff / (1000 * 60 * 60 * 24));
            const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const mins = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));

            const daysEl = countdown.querySelector('.tm-days');
            const hoursEl = countdown.querySelector('.tm-hours');
            const minsEl = countdown.querySelector('.tm-mins');

            if (daysEl) daysEl.textContent = days.toString().padStart(2, '0');
            if (hoursEl) hoursEl.textContent = hours.toString().padStart(2, '0');
            if (minsEl) minsEl.textContent = mins.toString().padStart(2, '0');
        });
    }

    // =====================================================
    // RATING SLIDER
    // =====================================================

    function initRatingSlider() {
        const slider = document.getElementById('tm-rating-range');
        const valueDisplay = document.getElementById('rating-value');

        if (slider && valueDisplay) {
            slider.addEventListener('input', function() {
                valueDisplay.textContent = parseFloat(this.value).toFixed(1);
            });
        }
    }

    window.tmApplyRating = function() {
        const slider = document.getElementById('tm-rating-range');
        if (slider) {
            const rating = slider.value;
            window.location.href = window.location.origin + '/movies/?min_rating=' + rating;
        }
    };

    // =====================================================
    // COOKIE-BASED GENRE TRACKING
    // =====================================================

    function trackGenreView() {
        const body = document.body;
        if (!body.classList.contains('single-movies') && !body.classList.contains('single-tvshows')) {
            return;
        }

        const genreLinks = document.querySelectorAll('.sgeneros a, .genres a, [class*="genre"] a');
        if (genreLinks.length === 0) return;

        let viewedGenres = {};
        try {
            const cookie = getCookie('tm_viewed_genres');
            if (cookie) {
                viewedGenres = JSON.parse(cookie);
            }
        } catch (e) {
            viewedGenres = {};
        }

        genreLinks.forEach(function(link) {
            const href = link.getAttribute('href');
            if (href) {
                const match = href.match(/\/genre\/([^\/]+)/);
                if (match) {
                    const genre = match[1];
                    viewedGenres[genre] = (viewedGenres[genre] || 0) + 1;
                }
            }
        });

        const sorted = Object.entries(viewedGenres)
            .sort(function(a, b) { return b[1] - a[1]; })
            .slice(0, 10);
        viewedGenres = Object.fromEntries(sorted);

        setCookie('tm_viewed_genres', JSON.stringify(viewedGenres), 30);
    }

    function setCookie(name, value, days) {
        const expires = new Date();
        expires.setTime(expires.getTime() + (days * 24 * 60 * 60 * 1000));
        document.cookie = name + '=' + encodeURIComponent(value) + ';expires=' + expires.toUTCString() + ';path=/';
    }

    function getCookie(name) {
        const nameEQ = name + '=';
        const ca = document.cookie.split(';');
        for (let i = 0; i < ca.length; i++) {
            let c = ca[i];
            while (c.charAt(0) === ' ') c = c.substring(1, c.length);
            if (c.indexOf(nameEQ) === 0) return decodeURIComponent(c.substring(nameEQ.length, c.length));
        }
        return null;
    }

    // =====================================================
    // INITIALIZE
    // =====================================================

    function init() {
        initSections();
        initRatingSlider();
        trackGenreView();
        updateCountdowns();
        setInterval(updateCountdowns, 60000);
        console.log('TrendiMovies Sidebar initialized');
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

})();
