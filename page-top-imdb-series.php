<?php
/**
 * Template Name: Top IMDB Series
 * Displays the top 250 IMDB rated TV series
 */
get_header();
?>

<div class="module">
    <div class="content">
        <header>
            <h1><i class="fas fa-star"></i> Top 250 IMDB Series</h1>
            <span class="tagline">The highest rated TV series according to IMDB ratings</span>
        </header>

        <div class="items">
            <?php
            $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
            $top_series = new WP_Query(array(
                'post_type' => 'tvshows',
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

            if ($top_series->have_posts()) :
                while ($top_series->have_posts()) : $top_series->the_post();
                    $post_id = get_the_ID();
                    $imdbrat = tm_get_imdb_rating($post_id);
            ?>
            <article id="post-<?php the_ID(); ?>" class="item tvshows">
                <span class="tm-rank-badge">#<?php echo $rank; ?></span>
                <div class="poster">
                    <img src="<?php echo dbmovies_get_poster($post_id); ?>" alt="<?php the_title_attribute(); ?>">
                    <div class="rating"><?php echo $imdbrat; ?></div>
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
                'total' => $top_series->max_num_pages,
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

