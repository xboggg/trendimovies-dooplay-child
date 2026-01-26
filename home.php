<?php
/**
 * TrendiMovies Custom Homepage - OPTIMIZED
 * Template Name: TrendiMovies Home
 * All sections cached for 15 minutes
 */
get_header();

// Cache duration: 15 minutes
$cache_duration = 15 * MINUTE_IN_SECONDS;

// Helper function to get cached section
function tm_get_cached_section($key, $callback, $duration = 900) {
    $cached = get_transient($key);
    if ($cached !== false) {
        return $cached;
    }
    ob_start();
    $callback();
    $output = ob_get_clean();
    set_transient($key, $output, $duration);
    return $output;
}
?>

<!-- Hero Slider - Full Width -->
<div class="tm-hero-wrapper">
    <?php include get_stylesheet_directory() . "/inc/parts/modules/hero-slider.php"; ?>
</div>

<div class="module">
    <div class="content full_width_layout">

        <!-- Trending (Cached) -->

        <!-- Trending -->
        <section class="tm-section tm-trending">
            <div class="tm-section-header">
                <h2 class="tm-section-title"><i class="fas fa-fire"></i> Trending</h2>
                <a href="<?php echo home_url('/trending/'); ?>" class="tm-see-all">See All <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="items">
                <?php
                $trending_ids = tm_get_tmdb_trending('week');
                if (!empty($trending_ids)) {
                    $trending = new WP_Query(array(
                        'post_type' => array('movies', 'tvshows'),
                        'post__in' => $trending_ids,
                        'orderby' => 'post__in',
                        'posts_per_page' => 12,
                        'no_found_rows' => true
                    ));
                } else {
                    $trending = new WP_Query(array(
                        'post_type' => array('movies', 'tvshows'),
                        'posts_per_page' => 12,
                        'meta_key' => 'dt_views_count',
                        'orderby' => 'meta_value_num',
                        'order' => 'DESC',
                        'no_found_rows' => true
                    ));
                }
                $rank = 1;
                if ($trending->have_posts()) :
                    while ($trending->have_posts()) : $trending->the_post();
                        $post_id = get_the_ID();
                        $imdbrat = get_post_meta($post_id, 'imdbRating', true) ?: get_post_meta($post_id, 'vote_average', true);
                ?>
                <article class="item movies tm-trending-item">
                    <span class="tm-trending-number"><?php echo $rank++; ?></span>
                    <div class="poster">
                        <img src="<?php echo dbmovies_get_poster($post_id); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
                        <div class="rating"><?php echo $imdbrat ? number_format((float)$imdbrat, 1) : '0'; ?></div>
                        <a href="<?php the_permalink(); ?>"><div class="see play1"></div></a>
                    </div>
                    <div class="data">
                        <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <span><?php echo tm_get_year(get_the_ID()); ?></span>
                    </div>
                </article>
                <?php endwhile; wp_reset_postdata(); endif; ?>
            </div>
        </section>
<!-- Coming Soon -->        <?php include get_stylesheet_directory() . "/inc/parts/modules/upcoming-movies.php"; ?>

        <!-- New Releases (Cached) -->
        <?php echo tm_get_cached_section('tm_home_new_releases_v2', function() { ?>
        <section class="tm-section tm-new-movies">
            <div class="tm-section-header">
                <h2 class="tm-section-title"><i class="fas fa-film"></i> New Releases</h2>
                <a href="<?php echo home_url('/movies/?orderby=date'); ?>" class="tm-see-all">See All <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="items">
                <?php
                // IMPORTANT: DO NOT REVERT THIS QUERY - It filters by release year (2024+) to avoid showing old movies
                // Filter by release_date to show only recent movies (2024+)
                global $wpdb;
                $current_year = date('Y');
                $min_year = $current_year - 2; // Show movies from last 2 years
                
                $recent_movie_ids = $wpdb->get_col($wpdb->prepare("
                    SELECT p.ID FROM {$wpdb->posts} p
                    INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
                    WHERE p.post_type = 'movies'
                    AND p.post_status = 'publish'
                    AND pm.meta_key = 'release_date'
                    AND YEAR(pm.meta_value) >= %d
                    ORDER BY pm.meta_value DESC, p.post_date DESC
                    LIMIT 18
                ", $min_year));
                
                $new_movies = new WP_Query(array(
                    'post_type' => 'movies',
                    'post__in' => !empty($recent_movie_ids) ? $recent_movie_ids : array(0),
                    'orderby' => 'post__in',
                    'posts_per_page' => 18,
                    'no_found_rows' => true,
                    'update_post_term_cache' => false
                ));
                if ($new_movies->have_posts()) :
                    while ($new_movies->have_posts()) : $new_movies->the_post();
                        $post_id = get_the_ID();
                        $imdbrat = get_post_meta($post_id, 'imdbRating', true) ?: get_post_meta($post_id, 'vote_average', true);
                        $quality = get_the_term_list($post_id, 'dtquality');
                ?>
                <article class="item movies">
                    <div class="poster">
                        <img src="<?php echo dbmovies_get_poster($post_id); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
                        <div class="rating"><?php echo $imdbrat ? number_format((float)$imdbrat, 1) : '0'; ?></div>
                        <div class="mepo"><?php echo $quality ? '<span class="quality">'.strip_tags($quality).'</span>' : ''; ?></div>
                        <a href="<?php the_permalink(); ?>"><div class="see play1"></div></a>
                    </div>
                    <div class="data">
                        <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <span><?php echo tm_get_year(get_the_ID()); ?></span>
                    </div>
                </article>
                <?php endwhile; wp_reset_postdata(); endif; ?>
            </div>
        </section>
        <?php }, $cache_duration); ?>

                <!-- New Episodes Today (Cached) - Uses air_date, one per series -->
        <?php echo tm_get_cached_section('tm_home_new_episodes_v3', function() { 
            global $wpdb;
            
            // Get latest episode per series, ordered by air_date (last 7 days)
            $today = date('Y-m-d');
            $week_ago = date('Y-m-d', strtotime('-7 days'));
            
            $episodes = $wpdb->get_results($wpdb->prepare("
                SELECT p.ID, p.post_title, 
                       MAX(CASE WHEN pm.meta_key = 'serie' THEN pm.meta_value END) as serie,
                       MAX(CASE WHEN pm.meta_key = 'temporada' THEN pm.meta_value END) as season,
                       MAX(CASE WHEN pm.meta_key = 'episodio' THEN pm.meta_value END) as episode,
                       MAX(CASE WHEN pm.meta_key = 'air_date' THEN pm.meta_value END) as air_date
                FROM {$wpdb->posts} p
                INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
                INNER JOIN {$wpdb->postmeta} ad ON p.ID = ad.post_id AND ad.meta_key = 'air_date'
                WHERE p.post_type = 'episodes' 
                AND p.post_status = 'publish'
                AND ad.meta_value BETWEEN %s AND %s
                GROUP BY p.ID
                ORDER BY air_date DESC, episode DESC
                LIMIT 50
            ", $week_ago, $today));
            
            // Get one episode per series (the latest aired)
            $seen_series = array();
            $display_episodes = array();
            
            foreach ($episodes as $ep) {
                $series_key = sanitize_title($ep->serie);
                if (!isset($seen_series[$series_key])) {
                    $seen_series[$series_key] = true;
                    $display_episodes[] = $ep;
                    if (count($display_episodes) >= 12) break;
                }
            }
        ?>
        <section class="tm-section tm-new-episodes">
            <div class="tm-section-header">
                <h2 class="tm-section-title"><i class="fas fa-tv"></i> New Episodes Today</h2>
                <a href="<?php echo home_url('/series/'); ?>" class="tm-see-all">See All <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="items">
                <?php foreach ($display_episodes as $ep) : ?>
                <article class="item movies">
                    <div class="poster">
                        <img src="<?php echo function_exists('tm_get_episode_poster') ? tm_get_episode_poster($ep->ID) : dbmovies_get_poster($ep->ID); ?>" alt="<?php echo esc_attr($ep->serie); ?>" loading="lazy">
                        <div class="rating">S<?php echo $ep->season; ?></div>
                        <div class="mepo"><span class="quality">E<?php echo $ep->episode; ?></span></div>
                        <a href="<?php echo get_permalink($ep->ID); ?>"><div class="see play1"></div></a>
                    </div>
                    <div class="data">
                        <h3><a href="<?php echo get_permalink($ep->ID); ?>"><?php echo esc_html($ep->serie ?: $ep->post_title); ?></a></h3>
                        <span>Season <?php echo $ep->season; ?> - Ep <?php echo $ep->episode; ?></span>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        </section>
        <?php }, $cache_duration); ?>


        <!-- New Posts (Cached) -->
        <?php echo tm_get_cached_section('tm_home_new_posts_v2', function() { ?>
        <section class="tm-section tm-latest-movies">
            <div class="tm-section-header">
                <h2 class="tm-section-title"><i class="fas fa-video"></i> New Posts</h2>
                <a href="<?php echo home_url('/movies/?orderby=latest'); ?>" class="tm-see-all">See All <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="items">
                <?php
                $latest = new WP_Query(array(
                    'post_type' => 'movies',
                    'posts_per_page' => 18,
                    'orderby' => 'date',
                    'order' => 'DESC',
                    'no_found_rows' => true,
                    'update_post_term_cache' => false
                ));
                if ($latest->have_posts()) :
                    while ($latest->have_posts()) : $latest->the_post();
                        $post_id = get_the_ID();
                        $imdbrat = get_post_meta($post_id, 'imdbRating', true) ?: get_post_meta($post_id, 'vote_average', true);
                        $quality = get_the_term_list($post_id, 'dtquality');
                ?>
                <article class="item movies">
                    <div class="poster">
                        <img src="<?php echo dbmovies_get_poster($post_id); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
                        <div class="rating"><?php echo $imdbrat ? number_format((float)$imdbrat, 1) : '0'; ?></div>
                        <div class="mepo"><?php echo $quality ? '<span class="quality">'.strip_tags($quality).'</span>' : ''; ?></div>
                        <a href="<?php the_permalink(); ?>"><div class="see play1"></div></a>
                    </div>
                    <div class="data">
                        <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <span><?php echo tm_get_year(get_the_ID()); ?></span>
                    </div>
                </article>
                <?php endwhile; wp_reset_postdata(); endif; ?>
            </div>
        </section>
        <?php }, $cache_duration); ?>

        <!-- Latest TV Shows (Cached) -->
        <?php echo tm_get_cached_section('tm_home_tvshows_v2', function() { ?>
        <section class="tm-section tm-latest-series">
            <div class="tm-section-header">
                <h2 class="tm-section-title"><i class="fas fa-play-circle"></i> Latest TV Shows</h2>
                <a href="<?php echo home_url('/series/'); ?>" class="tm-see-all">See All <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="items">
                <?php
                $shows = new WP_Query(array(
                    'post_type' => 'tvshows',
                    'posts_per_page' => 12,
                    'orderby' => 'date',
                    'order' => 'DESC',
                    'no_found_rows' => true,
                    'update_post_term_cache' => false
                ));
                if ($shows->have_posts()) :
                    while ($shows->have_posts()) : $shows->the_post();
                        $post_id = get_the_ID();
                        $imdbrat = get_post_meta($post_id, 'imdbRating', true) ?: get_post_meta($post_id, 'vote_average', true);
                ?>
                <article class="item tvshows">
                    <div class="poster">
                        <img src="<?php echo dbmovies_get_poster($post_id); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
                        <div class="rating"><?php echo $imdbrat ? number_format((float)$imdbrat, 1) : '0'; ?></div>
                        <a href="<?php the_permalink(); ?>"><div class="see play1"></div></a>
                    </div>
                    <div class="data">
                        <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <span><?php echo tm_get_year(get_the_ID()); ?></span>
                    </div>
                </article>
                <?php endwhile; wp_reset_postdata(); endif; ?>
            </div>
        </section>
        <?php }, $cache_duration); ?>

        <!-- Top IMDB Movies (Cached) -->
        <?php echo tm_get_cached_section('tm_home_top_movies_v2', function() { ?>
        <section class="tm-section tm-top-imdb-movies">
            <div class="tm-section-header">
                <h2 class="tm-section-title"><i class="fas fa-trophy"></i> Top IMDB Movies</h2>
                <a href="<?php echo home_url('/top-imdb-movies/'); ?>" class="tm-see-all">See All 250 <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="items">
                <?php
                $top = new WP_Query(array(
                    'post_type' => 'movies',
                    'posts_per_page' => 6,
                    'meta_key' => 'imdbRating',
                    'orderby' => 'meta_value_num',
                    'order' => 'DESC',
                    'no_found_rows' => true,
                    'update_post_term_cache' => false,
                    'meta_query' => array('relation' => 'AND', array('key' => 'imdbRating', 'value' => 8.5, 'compare' => '>=', 'type' => 'DECIMAL'), array('key' => 'imdbVotes', 'value' => 100000, 'compare' => '>=', 'type' => 'NUMERIC'))
                ));
                if ($top->have_posts()) :
                    while ($top->have_posts()) : $top->the_post();
                        $post_id = get_the_ID();
                        $imdbrat = get_post_meta($post_id, 'imdbRating', true);
                ?>
                <article class="item movies">
                    <div class="poster">
                        <img src="<?php echo dbmovies_get_poster($post_id); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
                        <div class="rating"><?php echo number_format((float)$imdbrat, 1); ?></div>
                        <a href="<?php the_permalink(); ?>"><div class="see play1"></div></a>
                    </div>
                    <div class="data">
                        <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <span><?php echo tm_get_year(get_the_ID()); ?></span>
                    </div>
                </article>
                <?php endwhile; wp_reset_postdata(); endif; ?>
            </div>
        </section>
        <?php }, $cache_duration); ?>

        <!-- Top IMDB Series (Cached) -->
        <?php echo tm_get_cached_section('tm_home_top_series_v2', function() { ?>
        <section class="tm-section tm-top-imdb-series">
            <div class="tm-section-header">
                <h2 class="tm-section-title"><i class="fas fa-star"></i> Top IMDB Series</h2>
                <a href="<?php echo home_url('/top-imdb-series/'); ?>" class="tm-see-all">See All 250 <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="items">
                <?php
                $topseries = new WP_Query(array(
                    'post_type' => 'tvshows',
                    'posts_per_page' => 6,
                    'meta_key' => 'imdbRating',
                    'orderby' => 'meta_value_num',
                    'order' => 'DESC',
                    'no_found_rows' => true,
                    'update_post_term_cache' => false,
                    'meta_query' => array(array('key' => 'imdbRating', 'value' => 8.0, 'compare' => '>=', 'type' => 'DECIMAL'))
                ));
                if ($topseries->have_posts()) :
                    while ($topseries->have_posts()) : $topseries->the_post();
                        $post_id = get_the_ID();
                        $imdbrat = get_post_meta($post_id, 'imdbRating', true);
                ?>
                <article class="item tvshows">
                    <div class="poster">
                        <img src="<?php echo dbmovies_get_poster($post_id); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
                        <div class="rating"><?php echo number_format((float)$imdbrat, 1); ?></div>
                        <a href="<?php the_permalink(); ?>"><div class="see play1"></div></a>
                    </div>
                    <div class="data">
                        <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <span><?php echo tm_get_year(get_the_ID()); ?></span>
                    </div>
                </article>
                <?php endwhile; wp_reset_postdata(); endif; ?>
            </div>
        </section>
        <?php }, $cache_duration); ?>

    </div>


</div>

<?php get_footer(); ?>

</div>

<?php get_footer(); ?>
