<?php
/**
 * TrendiMovies Custom Widgets
 */
if (!defined("ABSPATH")) exit;

/**
 * Register all widgets
 */
function tm_register_widgets() {
    register_widget("TM_Top10_Widget");
    register_widget("TM_Genres_Widget");
    register_widget("TM_Years_Widget");
    register_widget("TM_Community_Widget");
}
add_action("widgets_init", "tm_register_widgets");

/**
 * Top 10 IMDB Widget
 */
class TM_Top10_Widget extends WP_Widget {
    public function __construct() {
        parent::__construct("tm_top10", "TM Top 10 IMDB", array(
            "description" => "Display top 10 IMDB rated movies"
        ));
    }
    
    public function widget($args, $instance) {
        echo $args["before_widget"];
        echo '<h3 class="tm-widget-title"><i class="fas fa-crown"></i> Top 10 IMDB</h3>';
        
        $top10 = tm_get_top_rated("movies", 10, 7);
        if ($top10->have_posts()) :
            echo '<ul class="tm-top10-list">';
            $rank = 1;
            while ($top10->have_posts()) : $top10->the_post();
                $rating = tm_get_rating(get_the_ID());
                echo '<li class="tm-top10-item">';
                echo '<span class="tm-top10-rank">' . $rank . '</span>';
                echo '<a href="' . get_permalink() . '" class="tm-top10-title">' . get_the_title() . '</a>';
                echo '<span class="tm-top10-rating"><i class="fas fa-star"></i> ' . number_format($rating, 1) . '</span>';
                echo '</li>';
                $rank++;
            endwhile;
            wp_reset_postdata();
            echo '</ul>';
        endif;
        
        echo $args["after_widget"];
    }
    
    public function form($instance) {}
    public function update($new_instance, $old_instance) { return $new_instance; }
}

/**
 * Genres Widget
 */
class TM_Genres_Widget extends WP_Widget {
    public function __construct() {
        parent::__construct("tm_genres", "TM Genres", array(
            "description" => "Display genre cloud"
        ));
    }
    
    public function widget($args, $instance) {
        echo $args["before_widget"];
        echo '<h3 class="tm-widget-title"><i class="fas fa-theater-masks"></i> Genres</h3>';
        echo '<div class="tm-genre-cloud">';
        
        $genres = tm_get_genres_with_count(15);
        if (!empty($genres) && !is_wp_error($genres)) :
            foreach ($genres as $genre) :
                echo '<a href="' . get_term_link($genre) . '" class="tm-genre-tag">' . $genre->name . '</a>';
            endforeach;
        endif;
        
        echo '</div>';
        echo $args["after_widget"];
    }
    
    public function form($instance) {}
    public function update($new_instance, $old_instance) { return $new_instance; }
}

/**
 * Years Widget
 */
class TM_Years_Widget extends WP_Widget {
    public function __construct() {
        parent::__construct("tm_years", "TM Release Years", array(
            "description" => "Display release year filter"
        ));
    }
    
    public function widget($args, $instance) {
        echo $args["before_widget"];
        echo '<h3 class="tm-widget-title"><i class="fas fa-calendar-alt"></i> Release Year</h3>';
        echo '<div class="tm-year-pills">';
        
        $current_year = date("Y");
        for ($y = $current_year; $y >= $current_year - 5; $y--) {
            echo '<a href="' . home_url("/release/" . $y . "/") . '" class="tm-year-pill">' . $y . '</a>';
        }
        
        echo '</div>';
        echo $args["after_widget"];
    }
    
    public function form($instance) {}
    public function update($new_instance, $old_instance) { return $new_instance; }
}

/**
 * Community Widget
 */
class TM_Community_Widget extends WP_Widget {
    public function __construct() {
        parent::__construct("tm_community", "TM Community", array(
            "description" => "Display community links"
        ));
    }
    
    public function widget($args, $instance) {
        echo $args["before_widget"];
        echo '<h3 class="tm-widget-title"><i class="fas fa-users"></i> Join Our Community</h3>';
        echo '<div class="tm-social-grid">';
        echo '<a href="' . home_url("/forum/") . '" class="tm-social-btn forum"><i class="fas fa-comments"></i><span>Forum</span></a>';
        echo '<a href="#" class="tm-social-btn discord" target="_blank"><i class="fab fa-discord"></i><span>Discord</span></a>';
        echo '<a href="#" class="tm-social-btn telegram" target="_blank"><i class="fab fa-telegram"></i><span>Telegram</span></a>';
        echo '<a href="#" class="tm-social-btn twitter" target="_blank"><i class="fab fa-twitter"></i><span>Twitter</span></a>';
        echo '</div>';
        echo $args["after_widget"];
    }
    
    public function form($instance) {}
    public function update($new_instance, $old_instance) { return $new_instance; }
}
