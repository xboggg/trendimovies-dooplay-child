<?php
/**
 * Genre Quick Filter Tabs
 */
$popular_genres = array(
    'action' => array('icon' => 'fa-bolt', 'name' => 'Action'),
    'comedy' => array('icon' => 'fa-laugh', 'name' => 'Comedy'),
    'drama' => array('icon' => 'fa-theater-masks', 'name' => 'Drama'),
    'horror' => array('icon' => 'fa-ghost', 'name' => 'Horror'),
    'thriller' => array('icon' => 'fa-user-secret', 'name' => 'Thriller'),
    'romance' => array('icon' => 'fa-heart', 'name' => 'Romance'),
    'science-fiction' => array('icon' => 'fa-rocket', 'name' => 'Sci-Fi'),
    'animation' => array('icon' => 'fa-pencil-alt', 'name' => 'Animation'),
);
?>
<div class="tm-genre-tabs">
    <a href="<?php echo home_url('/movies/'); ?>" class="tm-genre-tab active">
        <i class="fas fa-film"></i> All
    </a>
    <?php foreach ($popular_genres as $slug => $genre) : ?>
    <a href="<?php echo home_url('/genre/' . $slug . '/'); ?>" class="tm-genre-tab">
        <i class="fas <?php echo $genre['icon']; ?>"></i> <?php echo $genre['name']; ?>
    </a>
    <?php endforeach; ?>
</div>
