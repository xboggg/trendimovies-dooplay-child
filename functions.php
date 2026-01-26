<?php
/**
 * TrendiMovies Child Theme Functions
 *
 * @package DooPlay Child
 * @version 1.0.2
 */

// Prevent direct access
if (!defined("ABSPATH")) exit;

/**
 * Enqueue parent and child theme styles
 */
function trendimovies_enqueue_styles() {
    wp_enqueue_style("dooplay-style", get_template_directory_uri() . "/style.css");
    wp_enqueue_style("trendimovies-style", get_stylesheet_directory_uri() . "/style.css", array("dooplay-style"), "2.1.0");
    wp_enqueue_script("trendimovies-scripts", get_stylesheet_directory_uri() . "/assets/js/custom.js", array("jquery"), "2.1.0", true);
    wp_enqueue_style("tm-sidebar-style", get_stylesheet_directory_uri() . "/assets/css/tm-sidebar.css", array(), "1.0.0");
    wp_enqueue_script("tm-sidebar-script", get_stylesheet_directory_uri() . "/assets/js/tm-sidebar.js", array("jquery"), "1.0.0", true);
    wp_enqueue_script("trendimovies-hero-bg", get_stylesheet_directory_uri() . "/assets/js/hero-bg-loader.js", array(), "1.0.4", true);
    wp_localize_script("trendimovies-scripts", "tm_ajax", array(
        "ajax_url" => admin_url("admin-ajax.php"),
        "nonce" => wp_create_nonce("tm_nonce")
    ));
}
add_action("wp_enqueue_scripts", "trendimovies_enqueue_styles");

/**
 * Register custom sidebar for homepage
 */
function trendimovies_register_sidebars() {
    register_sidebar(array(
        "name" => "TrendiMovies Homepage Sidebar",
        "id" => "tm-homepage-sidebar",
        "description" => "Sidebar widgets for the homepage",
        "before_widget" => '<div id="%1$s" class="tm-widget %2$s">',
        "after_widget" => "</div>",
        "before_title" => '<h3 class="tm-widget-title">',
        "after_title" => "</h3>"
    ));
}
add_action("widgets_init", "trendimovies_register_sidebars");

/**
 * Get trending content (most viewed in last 7 days)
 */
function tm_get_trending($post_type = "movies", $limit = 10) {
    // Get TMDB API key
    $api_key = get_option("tm_tmdb_api_key", "");
    if (empty($api_key)) {
        $api_key = get_option("tmu_tmdb_api_key", "");
    }
    
    // Use transient cache (1 hour)
    $cache_key = "tm_trending_" . $post_type . "_" . $limit;
    $cached = get_transient($cache_key);
    if ($cached !== false) {
        return $cached;
    }
    
    // Determine TMDB endpoint based on post type
    $media_type = ($post_type === "tvshows") ? "tv" : "movie";
    $url = "https://api.themoviedb.org/3/trending/{$media_type}/week?api_key={$api_key}";
    
    // Fetch trending from TMDB
    $response = wp_remote_get($url, array("timeout" => 10));
    
    if (is_wp_error($response) || wp_remote_retrieve_response_code($response) !== 200) {
        // Fallback to view-based if TMDB fails
        return tm_get_trending_fallback($post_type, $limit);
    }
    
    $data = json_decode(wp_remote_retrieve_body($response), true);
    if (empty($data["results"])) {
        return tm_get_trending_fallback($post_type, $limit);
    }
    
    // Extract TMDB IDs
    $tmdb_ids = array();
    foreach ($data["results"] as $item) {
        $tmdb_ids[] = $item["id"];
    }
    
    // Find movies in our database by TMDB ID (stored in "ids" meta)
    $meta_key = "idtmdb"; // DooPlay stores TMDB ID in this meta key
    
    $args = array(
        "post_type" => $post_type,
        "post_status" => "publish",
        "posts_per_page" => $limit,
        "meta_query" => array(
            array(
                "key" => $meta_key,
                "value" => $tmdb_ids,
                "compare" => "IN"
            )
        ),
        "orderby" => "post__in",
        "post__in" => array() // Will be set after finding posts
    );
    
    // First get all matching posts
    $matching_query = new WP_Query($args);
    
    if ($matching_query->have_posts()) {
        // Reorder by TMDB trending order
        $ordered_ids = array();
        $posts_by_tmdb = array();
        
        while ($matching_query->have_posts()) {
            $matching_query->the_post();
            $post_tmdb_id = get_post_meta(get_the_ID(), $meta_key, true);
            $posts_by_tmdb[$post_tmdb_id] = get_the_ID();
        }
        wp_reset_postdata();
        
        // Order by TMDB trending order
        foreach ($tmdb_ids as $tmdb_id) {
            if (isset($posts_by_tmdb[$tmdb_id])) {
                $ordered_ids[] = $posts_by_tmdb[$tmdb_id];
            }
        }
        
        if (!empty($ordered_ids)) {
            $final_args = array(
                "post_type" => $post_type,
                "post_status" => "publish",
                "posts_per_page" => $limit,
                "post__in" => $ordered_ids,
                "orderby" => "post__in"
            );
            $result = new WP_Query($final_args);
            set_transient($cache_key, $result, HOUR_IN_SECONDS);
            return $result;
        }
    }
    
    // Fallback if no matches
    return tm_get_trending_fallback($post_type, $limit);
}

/**
 * Fallback trending function (view-based)
 */
function tm_get_trending_fallback($post_type = "movies", $limit = 10) {
    $args = array(
        "post_type" => $post_type,
        "post_status" => "publish",
        "posts_per_page" => $limit,
        "meta_key" => "dt_views_count",
        "orderby" => "meta_value_num",
        "order" => "DESC",
        "meta_query" => array(
            array(
                "key" => "dt_views_count",
                "value" => 0,
                "compare" => ">",
                "type" => "NUMERIC"
            )
        )
    );
    return new WP_Query($args);
}

/**
 * Get new content added today
 */
function tm_get_new_today($post_type = "movies", $limit = 12) {
    $today = date("Y-m-d");
    
    if ($post_type == "episodes") {
        $args = array(
            "post_type" => $post_type,
            "post_status" => "publish",
            "posts_per_page" => $limit,
            "meta_key" => "air_date",
            "orderby" => "meta_value",
            "order" => "DESC",
            "meta_query" => array(
                array(
                    "key" => "air_date",
                    "value" => $today,
                    "compare" => "<=",
                    "type" => "DATE"
                )
            )
        );
    } elseif ($post_type == "movies") {
        $args = array(
            "post_type" => $post_type,
            "post_status" => "publish",
            "posts_per_page" => $limit,
            "meta_key" => "release_date",
            "orderby" => "meta_value",
            "order" => "DESC",
            "meta_query" => array(
                array(
                    "key" => "release_date",
                    "value" => $today,
                    "compare" => "<=",
                    "type" => "DATE"
                )
            )
        );
    } elseif ($post_type == "tvshows") {
        $args = array(
            "post_type" => $post_type,
            "post_status" => "publish",
            "posts_per_page" => $limit,
            "meta_key" => "first_air_date",
            "orderby" => "meta_value",
            "order" => "DESC",
            "meta_query" => array(
                array(
                    "key" => "first_air_date",
                    "value" => $today,
                    "compare" => "<=",
                    "type" => "DATE"
                )
            )
        );
    } else {
        $args = array(
            "post_type" => $post_type,
            "post_status" => "publish",
            "posts_per_page" => $limit,
            "orderby" => "date",
            "order" => "DESC"
        );
    }

    return new WP_Query($args);
}

/**
 * Get top rated content by IMDB
 */
function tm_get_top_rated($post_type = "movies", $limit = 10, $min_rating = 7) {
    $args = array(
        "post_type" => $post_type,
        "post_status" => "publish",
        "posts_per_page" => $limit,
        "meta_key" => "imdbRating",
        "orderby" => "meta_value_num",
        "order" => "DESC",
        "meta_query" => array(
            array(
                "key" => "imdbRating",
                "value" => $min_rating,
                "compare" => ">=",
                "type" => "DECIMAL"
            )
        )
    );

    return new WP_Query($args);
}

/**
 * Get genres with count
 */
function tm_get_genres_with_count($limit = 10) {
    return get_terms(array(
        "taxonomy" => "genres",
        "hide_empty" => true,
        "number" => $limit,
        "orderby" => "count",
        "order" => "DESC"
    ));
}

/**
 * Get movie/show backdrop URL - handles full URLs
 */
function tm_get_backdrop($post_id) {
    $backdrop = get_post_meta($post_id, "dt_backdrop", true);
    if ($backdrop) {
        if (strpos($backdrop, "http") === 0) {
            return $backdrop;
        }
        return "https://image.tmdb.org/t/p/original" . $backdrop;
    }
    $poster = get_post_meta($post_id, "dt_poster", true);
    if ($poster) {
        if (strpos($poster, "http") === 0) {
            return $poster;
        }
        return "https://image.tmdb.org/t/p/original" . $poster;
    }
    return "";
}

/**
 * Get movie/show poster URL - handles full URLs
 */
function tm_get_poster($post_id, $size = "w300") {
    $poster = get_post_meta($post_id, "dt_poster", true);
    if ($poster) {
        if (strpos($poster, "http") === 0) {
            return $poster;
        }
        return "https://image.tmdb.org/t/p/" . $size . $poster;
    }
    return "";
}

/**
 * Get IMDB rating
 */
function tm_get_rating($post_id) {
    $rating = get_post_meta($post_id, "imdbRating", true);
    return $rating ? floatval($rating) : 0;
}

/**
 * Get release year
 */
function tm_get_year($post_id) {
    $date = get_post_meta($post_id, "release_date", true);
    if (empty($date)) $date = get_post_meta($post_id, "_dooplay_release_date", true);
    if (empty($date)) $date = get_post_meta($post_id, "first_air_date", true);
    if ($date) {
        return date("Y", strtotime($date));
    }
    return "";
}

/**
 * Register Forum Custom Post Type
 */
function tm_register_forum_post_type() {
    register_post_type("tm_forum_topic", array(
        "labels" => array(
            "name" => "Forum Topics",
            "singular_name" => "Topic",
            "add_new" => "New Topic",
            "add_new_item" => "Add New Topic",
            "edit_item" => "Edit Topic",
            "view_item" => "View Topic"
        ),
        "public" => true,
        "has_archive" => true,
        "rewrite" => array("slug" => "forum"),
        "supports" => array("title", "editor", "author", "comments"),
        "menu_icon" => "dashicons-format-chat",
        "show_in_rest" => true
    ));

    register_taxonomy("forum_category", "tm_forum_topic", array(
        "labels" => array(
            "name" => "Forum Categories",
            "singular_name" => "Category"
        ),
        "public" => true,
        "hierarchical" => true,
        "rewrite" => array("slug" => "forum-category")
    ));
}
add_action("init", "tm_register_forum_post_type");

/**
 * Create default forum categories on theme activation
 */
function tm_create_forum_categories() {
    $categories = array(
        "Movie Requests" => "Request movies to be added",
        "Series Requests" => "Request TV series to be added",
        "Report Broken Links" => "Report non-working streams",
        "General Discussion" => "Chat about anything",
        "Reviews" => "Share your reviews"
    );

    foreach ($categories as $name => $desc) {
        if (!term_exists($name, "forum_category")) {
            wp_insert_term($name, "forum_category", array("description" => $desc));
        }
    }
}
add_action("after_switch_theme", "tm_create_forum_categories");

/**
 * Handle Forum Topic Creation
 */
function tm_handle_forum_topic_creation() {
    if (!isset($_POST["tm_topic_nonce"]) || !wp_verify_nonce($_POST["tm_topic_nonce"], "tm_create_topic")) {
        return;
    }
    if (!is_user_logged_in()) {
        return;
    }
    $title = sanitize_text_field($_POST["topic_title"]);
    $content = wp_kses_post($_POST["topic_content"]);
    $category = intval($_POST["topic_category"]);
    if (empty($title) || empty($content) || empty($category)) {
        return;
    }
    $post_id = wp_insert_post(array(
        "post_type" => "tm_forum_topic",
        "post_title" => $title,
        "post_content" => $content,
        "post_status" => "publish",
        "post_author" => get_current_user_id()
    ));
    if ($post_id && !is_wp_error($post_id)) {
        wp_set_object_terms($post_id, $category, "forum_category");
        wp_redirect(get_permalink($post_id));
        exit;
    }
}
add_action("template_redirect", "tm_handle_forum_topic_creation");

/**
 * Include widgets file
 */
require_once get_stylesheet_directory() . "/inc/widgets/class-tm-widgets.php";


/**
 * Auto-play when ?play=1 is in URL
 */
function tm_autoplay_script() {
    if (is_singular(array('movies', 'tvshows', 'episodes'))) {
        ?>
        <script>
        (function(){
            var urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('play') === '1') {
                document.addEventListener('DOMContentLoaded', function() {
                    setTimeout(function() {
                        // Scroll to player area
                        var player = document.querySelector('.dooplay_player');
                        if (player) {
                            player.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        }
                        // Click the first player option
                        var firstOption = document.querySelector('.dooplay_player_option');
                        if (firstOption) {
                            setTimeout(function() {
                                firstOption.click();
                            }, 500);
                        }
                    }, 300);
                });
            }
        })();
        </script>
        <?php
    }
}
add_action('wp_footer', 'tm_autoplay_script');

/**
 * Get episode poster with fallback to TV show poster
 */
function tm_get_episode_poster($episode_id) {
    // First try episode's own poster
    $poster = dbmovies_get_poster($episode_id, 'dt_poster_a', 'dt_poster');
    $placeholder = DOO_URI . '/assets/img/no/dt_poster.png';
    
    // If it's a placeholder, try to get from parent TV show
    if ($poster === $placeholder || strpos($poster, '/no/dt_poster.png') !== false) {
        $serie_name = get_post_meta($episode_id, 'serie', true);
        if ($serie_name) {
            // Find the TV show by title
            $tvshow = get_page_by_title($serie_name, OBJECT, 'tvshows');
            if ($tvshow) {
                $poster = dbmovies_get_poster($tvshow->ID, 'dt_poster_a', 'dt_poster');
            }
        }
    }
    return $poster;
}

// Get full date for movies/shows (e.g., "December 2, 2025")
function tm_get_full_date($post_id) {
    $date = get_post_meta($post_id, 'release_date', true);
    if (empty($date)) $date = get_post_meta($post_id, '_dooplay_release_date', true);
    if (empty($date)) $date = get_post_meta($post_id, 'first_air_date', true);
    if ($date) {
        return date('F j, Y', strtotime($date));
    }
    return '';
}

// Include Top IMDB Functions
require_once get_stylesheet_directory() . "/inc/top-imdb-functions.php";

/**
 * Get TMDB trending content IDs
 */
function tm_get_tmdb_trending($time_window = 'day') {
    $cache_key = 'tm_tmdb_trending_' . $time_window;
    $cached = get_transient($cache_key);
    if ($cached !== false) {
        return $cached;
    }
    
    $api_key = get_option('tm_tmdb_api_key', '');
    if (empty($api_key)) {
        $api_key = get_option('tmu_tmdb_api_key', '');
    }
    if (empty($api_key)) {
        return array();
    }
    
    $url = "https://api.themoviedb.org/3/trending/all/{$time_window}?api_key={$api_key}";
    $response = wp_remote_get($url, array('timeout' => 10));
    
    if (is_wp_error($response) || wp_remote_retrieve_response_code($response) !== 200) {
        return array();
    }
    
    $data = json_decode(wp_remote_retrieve_body($response), true);
    if (empty($data['results'])) {
        return array();
    }
    
    $tmdb_ids = array();
    foreach ($data['results'] as $item) {
        $tmdb_ids[] = $item['id'];
    }
    
    // Find matching posts in database
    global $wpdb;
    $placeholders = implode(',', array_fill(0, count($tmdb_ids), '%d'));
    $sql = $wpdb->prepare(
        "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = 'idtmdb' AND meta_value IN ($placeholders)",
        $tmdb_ids
    );
    $post_ids = $wpdb->get_col($sql);
    
    if (!empty($post_ids)) {
        set_transient($cache_key, $post_ids, HOUR_IN_SECONDS);
    }
    
    return $post_ids ?: array();
}

/**
 * Handle custom orderby parameters for archive pages
 * Supports: views, rating, date, latest
 */
function tm_custom_archive_orderby($query) {
    if (is_admin() || !$query->is_main_query()) {
        return;
    }
    
    // Only apply to movies and tvshows archives
    $is_movies = $query->is_post_type_archive("movies");
    $is_tvshows = $query->is_post_type_archive("tvshows");
    if (!$is_movies && !$is_tvshows) {
        return;
    }
    
    $orderby = isset($_GET['orderby']) ? sanitize_text_field($_GET['orderby']) : '';
    
    switch ($orderby) {
        case 'views':
            // Order by view count (most popular)
            $query->set('meta_key', 'dt_views_count');
            $query->set('orderby', 'meta_value_num');
            $query->set('order', 'DESC');
            break;
            
        case 'rating':
            // Order by IMDB rating
            $query->set('meta_key', 'imdbRating');
            $query->set('orderby', 'meta_value_num');
            $query->set('order', 'DESC');
            break;
            
        case 'date':
            // Order by release date (actual movie release)
            $query->set('meta_key', 'release_date');
            $query->set('orderby', 'meta_value');
            $query->set('order', 'DESC');
            break;
            
        case 'latest':
            // Order by post date (when added to site)
            $query->set('orderby', 'date');
            $query->set('order', 'DESC');
            break;
    }
    
    // Handle status filter for series
    $status = isset($_GET['status']) ? sanitize_text_field($_GET['status']) : '';
    if ($status === 'ongoing' && $query->is_post_type_archive('tvshows')) {
        $query->set('meta_query', array(
            array(
                'key' => 'status',
                'value' => array('Returning Series', 'In Production'),
                'compare' => 'IN'
            )
        ));
    }
}
add_action('pre_get_posts', 'tm_custom_archive_orderby');
