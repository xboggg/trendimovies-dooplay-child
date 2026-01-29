<?php
/**
 * Similar Content Section for Single Pages
 */
if (!is_singular(array('movies', 'tvshows'))) return;

global $post;
$similar = tm_get_similar_content($post->ID, 6);

if ($similar->have_posts()) :
?>
<div class="tm-similar-section">
    <h3><i class="fas fa-film"></i> You May Also Like</h3>
    <div class="tm-similar-grid">
        <?php while ($similar->have_posts()) : $similar->the_post(); 
            $post_id = get_the_ID();
            $rating = get_post_meta($post_id, 'imdbRating', true);
        ?>
        <article class="item <?php echo get_post_type(); ?>">
            <div class="poster">
                <img src="<?php echo dbmovies_get_poster($post_id); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
                <div class="rating"><?php echo $rating ? number_format((float)$rating, 1) : '0'; ?></div>
                <a href="<?php the_permalink(); ?>"><div class="see play1"></div></a>
            </div>
            <div class="data">
                <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                <span><?php echo tm_get_year(get_the_ID()); ?></span>
            </div>
        </article>
        <?php endwhile; wp_reset_postdata(); ?>
    </div>
</div>
<?php endif; ?>
