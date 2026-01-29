<?php
/*
* TrendiMovies Movies Archive with orderby support
*/
get_header();
doo_glossary('movies');
$sidebar = dooplay_get_option('sidebar_position_archives','right');
$maxwidth = dooplay_get_option('max_width','1200');
$maxwidth = ($maxwidth >= 1400) ? 'full' : 'normal';

// Store main query posts BEFORE slider/featured templates corrupt it
global $wp_query, $post;
$saved_posts = $wp_query->posts;

echo '<div class="module"><div class="content '.$sidebar.' '.$maxwidth.'">';
echo '<h1 class="heading-archive">'.__d('Movies').'</h1>';
get_template_part('inc/parts/modules/slider-movies');
get_template_part('inc/parts/modules/featured-post-movies');
echo '<header class="archive_post"><h2>'. __d('Recently added').'</h2><span>'.doo_total_count('movies').'</span></header>';
echo '<div id="archive-content" class="animation-2 items '.$maxwidth.'">';

// Use saved posts directly (templates above corrupt the main query)
foreach ($saved_posts as $saved_post) {
    $post = $saved_post;
    setup_postdata($post);
    get_template_part('inc/parts/item');
}
wp_reset_postdata();

echo '</div>';
doo_pagination();
echo '</div>';
echo '<div class="sidebar '.$sidebar.' scrolling"><div class="fixed-sidebar-blank">';
dynamic_sidebar('sidebar-home');
echo '</div></div>';
echo '</div>';
get_footer();
