<?php
/**
 * =====================================================
 * TOP IMDB SECTIONS - Movies & Series
 * =====================================================
 */

/**
 * Get Top IMDB Movies (no date restriction for all-time best)
 */
function tm_get_top_imdb_movies($limit = 6) {
    $args = array(
        'post_type' => 'movies',
        'post_status' => 'publish',
        'posts_per_page' => $limit,
        'meta_key' => 'imdbRating',
        'orderby' => 'meta_value_num',
        'order' => 'DESC',
        'meta_query' => array(
            array(
                'key' => 'imdbRating',
                'value' => 0,
                'compare' => '>',
                'type' => 'DECIMAL'
            )
        )
    );
    return new WP_Query($args);
}

/**
 * Get Top IMDB Series (no date restriction for all-time best)
 */
function tm_get_top_imdb_series($limit = 6) {
    $args = array(
        'post_type' => 'tvshows',
        'post_status' => 'publish',
        'posts_per_page' => $limit,
        'meta_key' => 'imdbRating',
        'orderby' => 'meta_value_num',
        'order' => 'DESC',
        'meta_query' => array(
            array(
                'key' => 'imdbRating',
                'value' => 0,
                'compare' => '>',
                'type' => 'DECIMAL'
            )
        )
    );
    return new WP_Query($args);
}

/**
 * Shortcode: Top IMDB Movies Section
 */
function tm_top_imdb_movies_shortcode($atts) {
    $atts = shortcode_atts(array('limit' => 6), $atts);
    $movies = tm_get_top_imdb_movies($atts['limit']);

    ob_start();
    ?>
    <div class="tm-top-imdb-section tm-top-movies">
        <div class="tm-section-header">
            <h2><i class="fas fa-trophy"></i> Top IMDB Movies</h2>
            <a href="<?php echo home_url('/top-imdb-movies/'); ?>" class="tm-see-all">See All 250 <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="tm-top-imdb-grid">
            <?php
            $rank = 1;
            if ($movies->have_posts()) :
                while ($movies->have_posts()) : $movies->the_post();
                    $rating = tm_get_rating(get_the_ID());
                    $year = tm_get_year(get_the_ID());
                    $poster = tm_get_poster(get_the_ID(), 'w300');
            ?>
            <a href="<?php the_permalink(); ?>" class="tm-top-item">
                <div class="tm-top-rank"><?php echo $rank; ?></div>
                <div class="tm-top-poster">
                    <img src="<?php echo esc_url($poster); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
                    <div class="tm-imdb-badge">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/6/69/IMDB_Logo_2016.svg" alt="IMDB">
                        <span><?php echo number_format($rating, 1); ?></span>
                    </div>
                </div>
                <div class="tm-top-info">
                    <h3><?php echo wp_trim_words(get_the_title(), 4); ?></h3>
                    <span class="tm-top-year"><?php echo $year; ?></span>
                </div>
            </a>
            <?php
                $rank++;
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('tm_top_imdb_movies', 'tm_top_imdb_movies_shortcode');

/**
 * Shortcode: Top IMDB Series Section
 */
function tm_top_imdb_series_shortcode($atts) {
    $atts = shortcode_atts(array('limit' => 6), $atts);
    $series = tm_get_top_imdb_series($atts['limit']);

    ob_start();
    ?>
    <div class="tm-top-imdb-section tm-top-series">
        <div class="tm-section-header">
            <h2><i class="fas fa-tv"></i> Top IMDB Series</h2>
            <a href="<?php echo home_url('/top-imdb-series/'); ?>" class="tm-see-all">See All 250 <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="tm-top-imdb-grid">
            <?php
            $rank = 1;
            if ($series->have_posts()) :
                while ($series->have_posts()) : $series->the_post();
                    $rating = tm_get_rating(get_the_ID());
                    $year = tm_get_year(get_the_ID());
                    $poster = tm_get_poster(get_the_ID(), 'w300');
            ?>
            <a href="<?php the_permalink(); ?>" class="tm-top-item">
                <div class="tm-top-rank"><?php echo $rank; ?></div>
                <div class="tm-top-poster">
                    <img src="<?php echo esc_url($poster); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
                    <div class="tm-imdb-badge">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/6/69/IMDB_Logo_2016.svg" alt="IMDB">
                        <span><?php echo number_format($rating, 1); ?></span>
                    </div>
                </div>
                <div class="tm-top-info">
                    <h3><?php echo wp_trim_words(get_the_title(), 4); ?></h3>
                    <span class="tm-top-year"><?php echo $year; ?></span>
                </div>
            </a>
            <?php
                $rank++;
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('tm_top_imdb_series', 'tm_top_imdb_series_shortcode');

/**
 * Register Top IMDB Pages with custom query
 */
function tm_top_imdb_rewrite_rules() {
    add_rewrite_rule('^top-imdb-movies/?$', 'index.php?tm_top_imdb_page=movies', 'top');
    add_rewrite_rule('^top-imdb-movies/page/([0-9]+)/?$', 'index.php?tm_top_imdb_page=movies&paged=$matches[1]', 'top');
    add_rewrite_rule('^top-imdb-series/?$', 'index.php?tm_top_imdb_page=series', 'top');
    add_rewrite_rule('^top-imdb-series/page/([0-9]+)/?$', 'index.php?tm_top_imdb_page=series&paged=$matches[1]', 'top');
}
add_action('init', 'tm_top_imdb_rewrite_rules');

function tm_top_imdb_query_vars($vars) {
    $vars[] = 'tm_top_imdb_page';
    return $vars;
}
add_filter('query_vars', 'tm_top_imdb_query_vars');

function tm_top_imdb_template($template) {
    $page_type = get_query_var('tm_top_imdb_page');
    if ($page_type) {
        $custom_template = get_stylesheet_directory() . '/page-top-imdb.php';
        if (file_exists($custom_template)) {
            return $custom_template;
        }
    }
    return $template;
}
add_filter('template_include', 'tm_top_imdb_template');

