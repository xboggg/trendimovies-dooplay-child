<?php
/**
 * Template Name: Top IMDB Movies
 * Displays the top 250 IMDB rated movies
 */
get_header();
?>

<div class="module">
    <div class="content">
        <header>
            <h1><i class="fas fa-trophy"></i> Top 250 IMDB Movies</h1>
            <span class="tagline">The highest rated movies according to IMDB ratings</span>
        </header>

        <div class="items">
            <?php
            $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
            $top_movies = new WP_Query(array(
                'post_type' => 'movies',
                'post_status' => 'publish',
                'posts_per_page' => 50,
                'paged' => $paged,
                'meta_key' => 'imdbRating',
                'orderby' => 'meta_value_num',
                'order' => 'DESC',
                'meta_query' => array(
                    array(
                        'key' => 'imdbRating',
                        'value' => '7',
                        'compare' => '>=',
                        'type' => 'DECIMAL'
                    )
                )
            ));

            $rank = (($paged - 1) * 50) + 1;

            if ($top_movies->have_posts()) :
                while ($top_movies->have_posts()) : $top_movies->the_post();
                    $post_id = get_the_ID();
                    $imdbrat = tm_get_imdb_rating($post_id);
                    $quality = get_the_term_list($post_id, 'dtquality');
            ?>
            <article id="post-<?php the_ID(); ?>" class="item movies">
                <span class="tm-rank-badge">#<?php echo $rank; ?></span>
                <div class="poster">
                    <img src="<?php echo dbmovies_get_poster($post_id); ?>" alt="<?php the_title_attribute(); ?>">
                    <div class="rating"><?php echo $imdbrat; ?></div>
                    <?php if ($quality) : ?>
                    <div class="mepo"><span class="quality"><?php echo strip_tags($quality); ?></span></div>
                    <?php endif; ?>
                    <a href="<?php the_permalink(); ?>"><div class="see play1"></div></a>
                </div>
                <div class="data">
                    <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                    <span class="imdb-badge"><i class="fas fa-star"></i> <?php echo $imdbrat; ?> IMDB</span>
                </div>
            </article>
            <?php
                $rank++;
                endwhile;
            ?>
        </div>

        <div class="pagination">
            <?php
            echo paginate_links(array(
                'total' => $top_movies->max_num_pages,
                'current' => $paged,
                'prev_text' => '<i class="fas fa-chevron-left"></i>',
                'next_text' => '<i class="fas fa-chevron-right"></i>'
            ));
            ?>
        </div>

        <?php
            wp_reset_postdata();
            endif;
        ?>
    </div>
</div>

<?php get_footer(); ?>

