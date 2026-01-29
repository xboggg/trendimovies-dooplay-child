<?php
/**
 * Hero Slider Module - 8 Latest Movies with Full Info
 */
if (!defined("ABSPATH")) exit;

$slider_count = isset($atts["count"]) ? intval($atts["count"]) : 8;
$slider_type = isset($atts["type"]) ? $atts["type"] : "movies";

$args = array(
    "post_type" => $slider_type,
    "post_status" => "publish",
    "posts_per_page" => $slider_count,
    "orderby" => "date",
    "order" => "DESC",
    "meta_query" => array(
        array(
            "key" => "dt_backdrop",
            "compare" => "EXISTS"
        )
    )
);

$slider_query = new WP_Query($args);
$slide_index = 0;
?>

<div class="tm-hero-slider" id="tm-hero-slider">
    <?php if ($slider_query->have_posts()) : ?>
        <?php while ($slider_query->have_posts()) : $slider_query->the_post();
            $post_id = get_the_ID();
            $backdrop = tm_get_backdrop($post_id);
            
            // Try multiple meta keys for rating
            $rating = get_post_meta($post_id, "imdbRating", true);
            if (empty($rating)) $rating = get_post_meta($post_id, "_dooplay_imdbrating", true);
            if (empty($rating)) $rating = get_post_meta($post_id, "vote_average", true);
            
            // Try multiple meta keys for year/release date
            $release_date = get_post_meta($post_id, "release_date", true);
            if (empty($release_date)) $release_date = get_post_meta($post_id, "_dooplay_release_date", true);
            $year = $release_date ? date("Y", strtotime($release_date)) : "";
            
            // Runtime
            $runtime = get_post_meta($post_id, "runtime", true);
            if (empty($runtime)) $runtime = get_post_meta($post_id, "_dooplay_runtime", true);
            
            // Genres
            $genres = get_the_terms($post_id, "genres");
            $genre_names = $genres && !is_wp_error($genres) ? wp_list_pluck(array_slice($genres, 0, 3), "name") : array();
            
            // Description
            $description = get_post_meta($post_id, "overview", true);
            if (empty($description)) $description = get_post_meta($post_id, "_dooplay_description", true);
            if (empty($description)) $description = get_the_excerpt();
        ?>
        <div class="tm-hero-slide <?php echo $slide_index === 0 ? 'active' : ''; ?>"
             data-bg="<?php echo esc_url($backdrop); ?>"
             data-index="<?php echo $slide_index; ?>">

            <div class="tm-hero-overlay">
                <h2 class="tm-hero-title"><?php the_title(); ?></h2>

                <div class="tm-hero-meta">
                    <?php if ($rating && floatval($rating) > 0) : ?>
                    <span class="tm-hero-rating">
                        <i class="fas fa-star"></i> <?php echo number_format(floatval($rating), 1); ?>
                    </span>
                    <?php endif; ?>

                    <?php if ($year) : ?>
                    <span class="tm-hero-year">
                        <i class="fas fa-calendar-alt"></i> <?php echo $year; ?>
                    </span>
                    <?php endif; ?>

                    <?php if ($runtime) : ?>
                    <span class="tm-hero-runtime">
                        <i class="fas fa-clock"></i> <?php echo $runtime; ?> min
                    </span>
                    <?php endif; ?>

                    <?php if (!empty($genre_names)) : ?>
                    <span class="tm-hero-genres">
                        <i class="fas fa-tags"></i> <?php echo implode(", ", $genre_names); ?>
                    </span>
                    <?php endif; ?>
                </div>

                <?php if ($description) : ?>
                <p class="tm-hero-description">
                    <?php echo wp_trim_words($description, 30, '...'); ?>
                </p>
                <?php endif; ?>

                <div class="tm-hero-buttons">
                    <a href="<?php the_permalink(); ?>?play=1" class="tm-hero-btn tm-hero-btn-primary">
                        <i class="fas fa-play"></i> Watch Now
                    </a>
                    <a href="<?php the_permalink(); ?>" class="tm-hero-btn tm-hero-btn-secondary">
                        <i class="fas fa-info-circle"></i> More Info
                    </a>
                </div>
            </div>
        </div>
        <?php $slide_index++; endwhile; wp_reset_postdata(); ?>

        <!-- Slider Navigation Dots -->
        <div class="tm-hero-dots">
            <?php for ($i = 0; $i < $slide_index; $i++) : ?>
            <span class="tm-hero-dot <?php echo $i === 0 ? 'active' : ''; ?>" data-index="<?php echo $i; ?>"></span>
            <?php endfor; ?>
        </div>

        <!-- Slider Arrows -->
        <button class="tm-hero-arrow tm-hero-prev" aria-label="Previous">
            <i class="fas fa-chevron-left"></i>
        </button>
        <button class="tm-hero-arrow tm-hero-next" aria-label="Next">
            <i class="fas fa-chevron-right"></i>
        </button>

    <?php else : ?>
        <div class="tm-hero-empty">
            <p>No featured content available</p>
        </div>
    <?php endif; ?>
</div>

<script>
(function(){
    // Set background images
    var slides = document.querySelectorAll('.tm-hero-slide[data-bg]');
    for(var i=0; i<slides.length; i++){
        var bg = slides[i].getAttribute('data-bg');
        if(bg && bg.length > 0){
            slides[i].style.backgroundImage = 'url(' + bg + ')';
        }
    }
    
    // Auto-slide functionality
    var currentSlide = 0;
    var totalSlides = slides.length;
    var autoplayInterval = null;
    var autoplayDelay = 6000; // 6 seconds
    
    function goToSlide(index) {
        if (index < 0) index = totalSlides - 1;
        if (index >= totalSlides) index = 0;
        
        // Remove active class from all
        document.querySelectorAll('.tm-hero-slide').forEach(function(s) { s.classList.remove('active'); });
        document.querySelectorAll('.tm-hero-dot').forEach(function(d) { d.classList.remove('active'); });
        
        // Add active to current
        if (slides[index]) slides[index].classList.add('active');
        var dots = document.querySelectorAll('.tm-hero-dot');
        if (dots[index]) dots[index].classList.add('active');
        
        currentSlide = index;
    }
    
    function nextSlide() {
        goToSlide(currentSlide + 1);
    }
    
    function prevSlide() {
        goToSlide(currentSlide - 1);
    }
    
    function startAutoplay() {
        if (autoplayInterval) clearInterval(autoplayInterval);
        autoplayInterval = setInterval(nextSlide, autoplayDelay);
    }
    
    function stopAutoplay() {
        if (autoplayInterval) clearInterval(autoplayInterval);
    }
    
    // Event listeners
    var prevBtn = document.querySelector('.tm-hero-prev');
    var nextBtn = document.querySelector('.tm-hero-next');
    
    if (prevBtn) {
        prevBtn.addEventListener('click', function() {
            prevSlide();
            stopAutoplay();
            startAutoplay();
        });
    }
    
    if (nextBtn) {
        nextBtn.addEventListener('click', function() {
            nextSlide();
            stopAutoplay();
            startAutoplay();
        });
    }
    
    // Dot navigation
    document.querySelectorAll('.tm-hero-dot').forEach(function(dot) {
        dot.addEventListener('click', function() {
            var index = parseInt(this.getAttribute('data-index'));
            goToSlide(index);
            stopAutoplay();
            startAutoplay();
        });
    });
    
    // Start autoplay if more than 1 slide
    if (totalSlides > 1) {
        startAutoplay();
    }
    
    // Pause on hover
    var slider = document.getElementById('tm-hero-slider');
    if (slider) {
        slider.addEventListener('mouseenter', stopAutoplay);
        slider.addEventListener('mouseleave', startAutoplay);
    }
})();
</script>

