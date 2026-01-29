<?php
$upcoming = tm_get_upcoming_movies(6);
if ($upcoming->have_posts()) :
?>
<section class="tm-section tm-upcoming">
    <div class="tm-section-header">
        <h2 class="tm-section-title"><i class="fas fa-calendar-alt"></i> Coming Soon</h2>
        <a href="<?php echo home_url('/upcoming-movies/'); ?>" class="tm-see-all">See All <i class="fas fa-arrow-right"></i></a>
    </div>
    <div class="items">
        <?php while ($upcoming->have_posts()) : $upcoming->the_post();
            $post_id = get_the_ID();
            $release = get_post_meta($post_id, 'release_date', true);
        ?>
        <article class="item movies">
            <div class="poster">
                <img src="<?php echo dbmovies_get_poster($post_id); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
                <div class="coming-soon-badge"><?php echo $release ? date('M j', strtotime($release)) : 'TBA'; ?></div>
                <a href="<?php the_permalink(); ?>"><div class="see play1"></div></a>
            </div>
            <div class="data">
                <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                <span><?php echo $release ? date('F j, Y', strtotime($release)) : 'Coming Soon'; ?></span>
            </div>
        </article>
        <?php endwhile; wp_reset_postdata(); ?>
    </div>
</section>
<?php endif; ?>
