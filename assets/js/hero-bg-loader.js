/**
 * Hero Slider Background Loader
 * Loads backgrounds from data-bg attributes
 */
(function() {
    function loadHeroBackgrounds() {
        var slides = document.querySelectorAll('.tm-hero-slide[data-bg]');
        slides.forEach(function(slide) {
            var bg = slide.getAttribute('data-bg');
            if (bg && bg.length > 0) {
                slide.style.backgroundImage = 'url(' + bg + ')';
            }
        });
    }
    
    // Run immediately
    loadHeroBackgrounds();
    
    // Run on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', loadHeroBackgrounds);
    }
    
    // Run after a short delay to catch any lazy loading
    setTimeout(loadHeroBackgrounds, 100);
    setTimeout(loadHeroBackgrounds, 500);
    setTimeout(loadHeroBackgrounds, 1000);
    
    // Also run when window loads
    window.addEventListener('load', loadHeroBackgrounds);
})();
