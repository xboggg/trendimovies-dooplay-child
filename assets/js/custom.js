/**
 * TrendiMovies Custom JavaScript
 * Beautiful animations and interactions
 */
(function($) {
    'use strict';

    // Hero Slider
    const heroSlider = {
        currentSlide: 0,
        totalSlides: 0,
        autoplayInterval: null,
        autoplayDelay: 6000,

        init: function() {
            const slider = $('#tm-hero-slider');
            if (!slider.length) return;

            this.totalSlides = slider.find('.tm-hero-slide').length;
            if (this.totalSlides === 0) return;

            this.bindEvents();
            this.startAutoplay();
            this.addParallaxEffect();
        },

        bindEvents: function() {
            const self = this;

            // Arrow navigation
            $('.tm-hero-next').on('click', function() {
                self.nextSlide();
            });

            $('.tm-hero-prev').on('click', function() {
                self.prevSlide();
            });

            // Dot navigation
            $('.tm-hero-dot').on('click', function() {
                const index = $(this).data('index');
                self.goToSlide(index);
            });

            // Pause on hover
            $('#tm-hero-slider').on('mouseenter', function() {
                self.stopAutoplay();
            }).on('mouseleave', function() {
                self.startAutoplay();
            });

            // Keyboard navigation
            $(document).on('keydown', function(e) {
                if (e.key === 'ArrowRight') self.nextSlide();
                if (e.key === 'ArrowLeft') self.prevSlide();
            });

            // Touch swipe support
            let touchStartX = 0;
            let touchEndX = 0;

            $('#tm-hero-slider').on('touchstart', function(e) {
                touchStartX = e.originalEvent.touches[0].clientX;
            });

            $('#tm-hero-slider').on('touchend', function(e) {
                touchEndX = e.originalEvent.changedTouches[0].clientX;
                if (touchStartX - touchEndX > 50) self.nextSlide();
                if (touchEndX - touchStartX > 50) self.prevSlide();
            });
        },

        goToSlide: function(index) {
            if (index === this.currentSlide) return;

            const slides = $('.tm-hero-slide');
            const dots = $('.tm-hero-dot');
            const currentSlide = slides.eq(this.currentSlide);
            const nextSlide = slides.eq(index);

            // Animate out current slide
            currentSlide.removeClass('active').addClass('leaving');

            // Animate in next slide
            setTimeout(function() {
                currentSlide.removeClass('leaving');
                nextSlide.addClass('active');
            }, 100);

            // Update dots
            dots.removeClass('active');
            dots.eq(index).addClass('active');

            this.currentSlide = index;
        },

        nextSlide: function() {
            const next = (this.currentSlide + 1) % this.totalSlides;
            this.goToSlide(next);
        },

        prevSlide: function() {
            const prev = (this.currentSlide - 1 + this.totalSlides) % this.totalSlides;
            this.goToSlide(prev);
        },

        startAutoplay: function() {
            const self = this;
            this.autoplayInterval = setInterval(function() {
                self.nextSlide();
            }, this.autoplayDelay);
        },

        stopAutoplay: function() {
            clearInterval(this.autoplayInterval);
        },

        addParallaxEffect: function() {
            $(window).on('mousemove', function(e) {
                const activeSlide = $('.tm-hero-slide.active');
                if (!activeSlide.length) return;

                const moveX = (e.pageX * -1 / 50);
                const moveY = (e.pageY * -1 / 50);

                activeSlide.css('background-position', 'calc(50% + ' + moveX + 'px) calc(50% + ' + moveY + 'px)');
            });
        }
    };

    // Smooth scroll animations
    const scrollAnimations = {
        init: function() {
            this.observeElements();
        },

        observeElements: function() {
            const options = {
                root: null,
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('tm-visible');

                        // Stagger children animation
                        const items = entry.target.querySelectorAll('.item');
                        items.forEach(function(item, index) {
                            item.style.transitionDelay = (index * 0.05) + 's';
                            item.classList.add('tm-item-visible');
                        });
                    }
                });
            }, options);

            document.querySelectorAll('.tm-section').forEach(function(section) {
                observer.observe(section);
            });
        }
    };

    // Poster hover effects
    const posterEffects = {
        init: function() {
            this.bindHoverEffects();
            this.lazyLoadImages();
        },

        bindHoverEffects: function() {
            $('.item .poster').on('mouseenter', function() {
                $(this).find('img').addClass('tm-zoom');
            }).on('mouseleave', function() {
                $(this).find('img').removeClass('tm-zoom');
            });
        },

        lazyLoadImages: function() {
            const images = document.querySelectorAll('.poster img[data-src]');

            if ('IntersectionObserver' in window) {
                const imageObserver = new IntersectionObserver(function(entries) {
                    entries.forEach(function(entry) {
                        if (entry.isIntersecting) {
                            const img = entry.target;
                            img.src = img.dataset.src;
                            img.removeAttribute('data-src');
                            imageObserver.unobserve(img);
                        }
                    });
                });

                images.forEach(function(img) {
                    imageObserver.observe(img);
                });
            }
        }
    };

    // Sidebar sticky behavior
    const stickyWidgets = {
        init: function() {
            const sidebar = $('.sidebar.right .fixed-sidebar-blank');
            if (!sidebar.length) return;

            const sidebarTop = sidebar.offset().top;

            $(window).on('scroll', function() {
                if ($(window).width() > 768) {
                    if ($(window).scrollTop() > sidebarTop - 80) {
                        sidebar.addClass('tm-sticky');
                    } else {
                        sidebar.removeClass('tm-sticky');
                    }
                }
            });
        }
    };

    // Trending numbers animation
    const trendingNumbers = {
        init: function() {
            $('.tm-trending-number').each(function(index) {
                const el = $(this);
                setTimeout(function() {
                    el.addClass('tm-number-visible');
                }, index * 100);
            });
        }
    };

    // Genre tag hover ripple
    const genreRipple = {
        init: function() {
            $('.tm-genre-tag, .tm-year-pill').on('click', function(e) {
                const btn = $(this);
                const ripple = $('<span class="tm-ripple"></span>');
                const x = e.pageX - btn.offset().left;
                const y = e.pageY - btn.offset().top;

                ripple.css({ left: x, top: y });
                btn.append(ripple);

                setTimeout(function() {
                    ripple.remove();
                }, 600);
            });
        }
    };

    // Initialize everything
    $(document).ready(function() {
        heroSlider.init();
        scrollAnimations.init();
        posterEffects.init();
        stickyWidgets.init();
        trendingNumbers.init();
        genreRipple.init();

        // Add smooth scroll
        $('a[href^="#"]').on('click', function(e) {
            const target = $(this.hash);
            if (target.length) {
                e.preventDefault();
                $('html, body').animate({
                    scrollTop: target.offset().top - 80
                }, 600, 'swing');
            }
        });
    });

})(jQuery);


    // Load hero slider backgrounds from data-bg
    function loadHeroBackgrounds() {
        document.querySelectorAll('.tm-hero-slide[data-bg]').forEach(function(slide) {
            var bg = slide.getAttribute('data-bg');
            if (bg) {
                slide.style.backgroundImage = 'url(' + bg + ')';
            }
        });
    }
    
    // Run on DOM ready and after lazy load
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', loadHeroBackgrounds);
    } else {
        loadHeroBackgrounds();
    }
    
    // Also observe for lazy loading completion
    setTimeout(loadHeroBackgrounds, 100);
    setTimeout(loadHeroBackgrounds, 500);
    setTimeout(loadHeroBackgrounds, 1000);

// Floating Menu Scroll Effect
(function() {
    var header = document.getElementById('header');
    if (header && header.classList.contains('main')) {
        var scrollThreshold = 50;
        
        function handleScroll() {
            if (window.scrollY > scrollThreshold) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        }
        
        window.addEventListener('scroll', handleScroll, { passive: true });
        handleScroll(); // Check initial state
    }
})();

// Fix lazy loading class mismatch
document.addEventListener('DOMContentLoaded', function() {
    // Add lazyload class to images with lazy class
    document.querySelectorAll('img.lazy').forEach(function(img) {
        img.classList.add('lazyload');
    });
    
    // Trigger lazysizes to recheck
    if (window.lazySizes) {
        lazySizes.init();
    }
});
