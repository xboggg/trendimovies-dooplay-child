<?php
/**
 * Template: Top IMDB Movies & Series Full List
 * URLs: /top-imdb-movies/ and /top-imdb-series/
 */

get_header();

$page_type = get_query_var('tm_top_imdb_page');
$paged = get_query_var('paged') ? get_query_var('paged') : 1;
$per_page = 25;

// Determine post type and title based on page
if ($page_type === 'series') {
    $post_type = 'tvshows';
    $page_title = 'Top 250 IMDB Series';
    $page_icon = 'fa-tv';
} else {
    $post_type = 'movies';
    $page_title = 'Top 250 IMDB Movies';
    $page_icon = 'fa-trophy';
}

// Query
$args = array(
    'post_type' => $post_type,
    'post_status' => 'publish',
    'posts_per_page' => $per_page,
    'paged' => $paged,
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

$query = new WP_Query($args);
$total_pages = $query->max_num_pages;
?>

<div class="module">
    <div class="content right">

        <!-- Page Header -->
        <header>
            <h1><i class="fas <?php echo $page_icon; ?>"></i> <?php echo $page_title; ?></h1>
        </header>

        <!-- Items Grid - Using Theme's Native Grid -->
        <div class="items">
            <?php
            if ($query->have_posts()) :
                while ($query->have_posts()) : $query->the_post();
                    $post_id = get_the_ID();
                    $rating = get_post_meta($post_id, 'imdbRating', true);
                    $quality = get_the_term_list($post_id, 'dtquality');
            ?>
            <article id="post-<?php the_ID(); ?>" class="item <?php echo $post_type; ?>">
                <div class="poster">
                    <img src="<?php echo dbmovies_get_poster($post_id); ?>" alt="<?php the_title_attribute(); ?>">
                    <div class="rating"><?php echo $rating ? $rating : '0'; ?></div>
                    <?php if ($quality) : ?>
                    <div class="mepo"><span class="quality"><?php echo strip_tags($quality); ?></span></div>
                    <?php endif; ?>
                    <a href="<?php the_permalink(); ?>"><div class="see play1"></div></a>
                </div>
                <div class="data">
                    <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                    <span><?php echo tm_get_full_date($post_id); ?></span>
                </div>
            </article>
            <?php
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1) : ?>
        <div class="pagination">
            <?php
            $base_url = ($page_type === 'series') ? home_url('/top-imdb-series/') : home_url('/top-imdb-movies/');

            // Previous
            if ($paged > 1) {
                $prev_url = ($paged == 2) ? $base_url : $base_url . 'page/' . ($paged - 1) . '/';
                echo '<a href="' . $prev_url . '"><i class="fas fa-chevron-left"></i></a>';
            }

            // Page numbers
            for ($i = 1; $i <= $total_pages; $i++) {
                if ($i == 1 || $i == $total_pages || ($i >= $paged - 2 && $i <= $paged + 2)) {
                    $page_url = ($i == 1) ? $base_url : $base_url . 'page/' . $i . '/';
                    if ($i == $paged) {
                        echo '<span class="current">' . $i . '</span>';
                    } else {
                        echo '<a href="' . $page_url . '">' . $i . '</a>';
                    }
                } elseif ($i == $paged - 3 || $i == $paged + 3) {
                    echo '<span class="dots">...</span>';
                }
            }

            // Next
            if ($paged < $total_pages) {
                echo '<a href="' . $base_url . 'page/' . ($paged + 1) . '/"><i class="fas fa-chevron-right"></i></a>';
            }
            ?>
        </div>
        <?php endif; ?>

    </div>

    <?php get_sidebar(); ?>
</div>

<?php get_footer(); ?>

