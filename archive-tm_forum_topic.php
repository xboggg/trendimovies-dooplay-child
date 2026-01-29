<?php
/**
 * Forum Archive Template
 */
get_header();
$categories = get_terms(array(
    "taxonomy" => "forum_category",
    "hide_empty" => false
));
?>

<div class="module">
    <div class="content">
        <div class="tm-forum-wrapper">

            <!-- Forum Header -->
            <div class="tm-forum-header">
                <div class="tm-forum-header-content">
                    <h1 class="tm-forum-title"><i class="fas fa-comments"></i> Community Forum</h1>
                    <p class="tm-forum-subtitle">Join the discussion, request movies & series, report issues</p>
                </div>
                <?php if (is_user_logged_in()) : ?>
                <a href="#new-topic" class="tm-btn-new-topic" id="tm-new-topic-btn">
                    <i class="fas fa-plus"></i> New Topic
                </a>
                <?php else : ?>
                <a href="<?php echo wp_login_url(get_permalink()); ?>" class="tm-btn-new-topic">
                    <i class="fas fa-sign-in-alt"></i> Login to Post
                </a>
                <?php endif; ?>
            </div>

            <!-- Forum Categories -->
            <div class="tm-forum-categories">
                <?php if (!empty($categories) && !is_wp_error($categories)) : ?>
                    <?php foreach ($categories as $cat) :
                        $icon = "fa-folder";
                        if (strpos(strtolower($cat->name), "request") !== false) $icon = "fa-hand-paper";
                        if (strpos(strtolower($cat->name), "report") !== false) $icon = "fa-exclamation-triangle";
                        if (strpos(strtolower($cat->name), "review") !== false) $icon = "fa-star";
                        if (strpos(strtolower($cat->name), "discussion") !== false) $icon = "fa-comments";

                        $topic_count = new WP_Query(array(
                            "post_type" => "tm_forum_topic",
                            "tax_query" => array(array(
                                "taxonomy" => "forum_category",
                                "field" => "term_id",
                                "terms" => $cat->term_id
                            )),
                            "posts_per_page" => -1
                        ));
                    ?>
                    <a href="<?php echo get_term_link($cat); ?>" class="tm-forum-category">
                        <div class="tm-category-icon">
                            <i class="fas <?php echo $icon; ?>"></i>
                        </div>
                        <div class="tm-category-info">
                            <h3><?php echo esc_html($cat->name); ?></h3>
                            <p><?php echo esc_html($cat->description); ?></p>
                        </div>
                        <div class="tm-category-stats">
                            <span class="tm-stat-count"><?php echo $topic_count->found_posts; ?></span>
                            <span class="tm-stat-label">Topics</span>
                        </div>
                    </a>
                    <?php wp_reset_postdata(); endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Recent Topics -->
            <div class="tm-forum-recent">
                <h2 class="tm-forum-section-title"><i class="fas fa-clock"></i> Recent Discussions</h2>

                <div class="tm-topics-list">
                    <?php
                    $recent = new WP_Query(array(
                        "post_type" => "tm_forum_topic",
                        "posts_per_page" => 15,
                        "orderby" => "date",
                        "order" => "DESC"
                    ));

                    if ($recent->have_posts()) :
                        while ($recent->have_posts()) : $recent->the_post();
                            $author = get_the_author();
                            $avatar = get_avatar_url(get_the_author_meta("ID"), array("size" => 50));
                            $cats = get_the_terms(get_the_ID(), "forum_category");
                            $cat_name = $cats ? $cats[0]->name : "General";
                            $replies = get_comments_number();
                    ?>
                    <div class="tm-topic-item">
                        <img src="<?php echo esc_url($avatar); ?>" alt="" class="tm-topic-avatar">
                        <div class="tm-topic-content">
                            <h3 class="tm-topic-title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h3>
                            <div class="tm-topic-meta">
                                <span class="tm-topic-author"><i class="fas fa-user"></i> <?php echo esc_html($author); ?></span>
                                <span class="tm-topic-category"><i class="fas fa-tag"></i> <?php echo esc_html($cat_name); ?></span>
                                <span class="tm-topic-date"><i class="fas fa-clock"></i> <?php echo human_time_diff(get_the_time("U"), current_time("timestamp")) . " ago"; ?></span>
                            </div>
                        </div>
                        <div class="tm-topic-stats">
                            <span class="tm-replies-count"><?php echo $replies; ?></span>
                            <span class="tm-replies-label">replies</span>
                        </div>
                    </div>
                    <?php endwhile; wp_reset_postdata();
                    else : ?>
                    <div class="tm-no-topics">
                        <i class="fas fa-comments"></i>
                        <p>No topics yet. Be the first to start a discussion!</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- New Topic Form (for logged in users) -->
            <?php if (is_user_logged_in()) : ?>
            <div class="tm-new-topic-form" id="new-topic" style="display: none;">
                <h2 class="tm-forum-section-title"><i class="fas fa-edit"></i> Create New Topic</h2>
                <form id="tm-topic-form" method="post" action="">
                    <?php wp_nonce_field("tm_create_topic", "tm_topic_nonce"); ?>

                    <div class="tm-form-group">
                        <label for="topic_title">Topic Title</label>
                        <input type="text" name="topic_title" id="topic_title" required placeholder="Enter your topic title...">
                    </div>

                    <div class="tm-form-group">
                        <label for="topic_category">Category</label>
                        <select name="topic_category" id="topic_category" required>
                            <option value="">Select a category...</option>
                            <?php foreach ($categories as $cat) : ?>
                            <option value="<?php echo $cat->term_id; ?>"><?php echo esc_html($cat->name); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="tm-form-group">
                        <label for="topic_content">Your Message</label>
                        <textarea name="topic_content" id="topic_content" rows="6" required placeholder="Write your message here..."></textarea>
                    </div>

                    <button type="submit" class="tm-submit-topic">
                        <i class="fas fa-paper-plane"></i> Post Topic
                    </button>
                </form>
            </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<style>
/* Forum Styles */
.tm-forum-wrapper {
    max-width: 1000px;
    margin: 0 auto;
    padding: 40px 20px;
}

.tm-forum-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 40px;
    padding: 30px;
    background: linear-gradient(135deg, rgba(229, 9, 20, 0.2), rgba(229, 9, 20, 0.05));
    border-radius: 20px;
    border: 1px solid rgba(229, 9, 20, 0.3);
}

.tm-forum-title {
    font-size: 2rem;
    margin: 0 0 10px;
    color: #fff;
    display: flex;
    align-items: center;
    gap: 15px;
}

.tm-forum-title i {
    color: #e50914;
}

.tm-forum-subtitle {
    color: rgba(255, 255, 255, 0.7);
    margin: 0;
}

.tm-btn-new-topic {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 15px 30px;
    background: #e50914;
    color: #fff;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.tm-btn-new-topic:hover {
    background: #ff3d47;
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(229, 9, 20, 0.4);
    color: #fff;
}

.tm-forum-categories {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
    margin-bottom: 50px;
}

.tm-forum-category {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 25px;
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 16px;
    text-decoration: none;
    transition: all 0.4s ease;
}

.tm-forum-category:hover {
    background: rgba(229, 9, 20, 0.1);
    border-color: rgba(229, 9, 20, 0.3);
    transform: translateY(-5px);
}

.tm-category-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #e50914, #b00710);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: #fff;
}

.tm-category-info h3 {
    margin: 0 0 5px;
    color: #fff;
    font-size: 1.1rem;
}

.tm-category-info p {
    margin: 0;
    color: rgba(255, 255, 255, 0.6);
    font-size: 0.9rem;
}

.tm-category-stats {
    margin-left: auto;
    text-align: center;
}

.tm-stat-count {
    display: block;
    font-size: 1.5rem;
    font-weight: 700;
    color: #e50914;
}

.tm-stat-label {
    font-size: 0.8rem;
    color: rgba(255, 255, 255, 0.5);
}

.tm-forum-section-title {
    font-size: 1.4rem;
    color: #fff;
    margin: 0 0 25px;
    padding-bottom: 15px;
    border-bottom: 2px solid #e50914;
    display: flex;
    align-items: center;
    gap: 12px;
}

.tm-forum-section-title i {
    color: #e50914;
}

.tm-topics-list {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.tm-topic-item {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 20px;
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 12px;
    transition: all 0.3s ease;
}

.tm-topic-item:hover {
    background: rgba(255, 255, 255, 0.06);
    border-color: rgba(229, 9, 20, 0.3);
}

.tm-topic-avatar {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    object-fit: cover;
}

.tm-topic-content {
    flex: 1;
}

.tm-topic-title {
    margin: 0 0 8px;
    font-size: 1.1rem;
}

.tm-topic-title a {
    color: #fff;
    text-decoration: none;
    transition: color 0.3s ease;
}

.tm-topic-title a:hover {
    color: #e50914;
}

.tm-topic-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    font-size: 0.85rem;
    color: rgba(255, 255, 255, 0.5);
}

.tm-topic-meta i {
    margin-right: 5px;
    color: #e50914;
}

.tm-topic-stats {
    text-align: center;
    padding: 10px 20px;
    background: rgba(229, 9, 20, 0.1);
    border-radius: 10px;
}

.tm-replies-count {
    display: block;
    font-size: 1.3rem;
    font-weight: 700;
    color: #fff;
}

.tm-replies-label {
    font-size: 0.75rem;
    color: rgba(255, 255, 255, 0.5);
}

.tm-no-topics {
    text-align: center;
    padding: 60px 20px;
    color: rgba(255, 255, 255, 0.5);
}

.tm-no-topics i {
    font-size: 3rem;
    margin-bottom: 15px;
    color: rgba(255, 255, 255, 0.2);
}

/* New Topic Form */
.tm-new-topic-form {
    margin-top: 50px;
    padding: 30px;
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
}

.tm-form-group {
    margin-bottom: 20px;
}

.tm-form-group label {
    display: block;
    margin-bottom: 8px;
    color: rgba(255, 255, 255, 0.8);
    font-weight: 500;
}

.tm-form-group input,
.tm-form-group select,
.tm-form-group textarea {
    width: 100%;
    padding: 15px 20px;
    background: rgba(255, 255, 255, 0.05);
    border: 2px solid rgba(255, 255, 255, 0.1);
    border-radius: 12px;
    color: #fff;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.tm-form-group input:focus,
.tm-form-group select:focus,
.tm-form-group textarea:focus {
    outline: none;
    border-color: #e50914;
    background: rgba(229, 9, 20, 0.1);
}

.tm-submit-topic {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 15px 40px;
    background: #e50914;
    color: #fff;
    border: none;
    border-radius: 50px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.tm-submit-topic:hover {
    background: #ff3d47;
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(229, 9, 20, 0.4);
}

@media (max-width: 768px) {
    .tm-forum-header {
        flex-direction: column;
        text-align: center;
        gap: 20px;
    }

    .tm-forum-category {
        flex-direction: column;
        text-align: center;
    }

    .tm-category-stats {
        margin-left: 0;
    }

    .tm-topic-item {
        flex-direction: column;
        text-align: center;
    }

    .tm-topic-meta {
        justify-content: center;
    }
}
</style>

<script>
jQuery(document).ready(function($) {
    $('#tm-new-topic-btn').on('click', function(e) {
        e.preventDefault();
        $('.tm-new-topic-form').slideToggle(400);
        $('html, body').animate({
            scrollTop: $('.tm-new-topic-form').offset().top - 100
        }, 500);
    });
});
</script>

<?php get_footer(); ?>

