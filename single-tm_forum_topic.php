<?php
/**
 * Single Forum Topic Template
 */
get_header();
$post_id = get_the_ID();
$author = get_the_author();
$avatar = get_avatar_url(get_the_author_meta("ID"), array("size" => 80));
$cats = get_the_terms($post_id, "forum_category");
$cat_name = $cats ? $cats[0]->name : "General";
?>

<div class="module">
    <div class="content">
        <div class="tm-topic-wrapper">

            <!-- Breadcrumb -->
            <div class="tm-topic-breadcrumb">
                <a href="<?php echo home_url('/forum/'); ?>"><i class="fas fa-comments"></i> Forum</a>
                <span>/</span>
                <span><?php echo esc_html($cat_name); ?></span>
            </div>

            <?php while (have_posts()) : the_post(); ?>

            <!-- Topic Header -->
            <div class="tm-topic-header">
                <h1 class="tm-topic-main-title"><?php the_title(); ?></h1>
                <div class="tm-topic-header-meta">
                    <span><i class="fas fa-tag"></i> <?php echo esc_html($cat_name); ?></span>
                    <span><i class="fas fa-clock"></i> <?php echo human_time_diff(get_the_time("U"), current_time("timestamp")) . " ago"; ?></span>
                    <span><i class="fas fa-comments"></i> <?php echo get_comments_number(); ?> replies</span>
                </div>
            </div>

            <!-- Original Post -->
            <div class="tm-topic-post tm-original-post">
                <div class="tm-post-author">
                    <img src="<?php echo esc_url($avatar); ?>" alt="" class="tm-author-avatar">
                    <div class="tm-author-info">
                        <span class="tm-author-name"><?php echo esc_html($author); ?></span>
                        <span class="tm-author-role">
                            <?php
                            $user = get_user_by("login", $author);
                            if ($user && in_array("administrator", $user->roles)) {
                                echo '<i class="fas fa-shield-alt"></i> Admin';
                            } else {
                                echo '<i class="fas fa-user"></i> Member';
                            }
                            ?>
                        </span>
                    </div>
                </div>
                <div class="tm-post-content">
                    <div class="tm-post-date"><?php echo get_the_date("F j, Y \a\t g:i a"); ?></div>
                    <div class="tm-post-body">
                        <?php the_content(); ?>
                    </div>
                </div>
            </div>

            <!-- Replies -->
            <div class="tm-topic-replies">
                <h2 class="tm-replies-title"><i class="fas fa-reply-all"></i> Replies</h2>

                <?php
                $comments = get_comments(array("post_id" => $post_id, "status" => "approve"));
                if ($comments) :
                    foreach ($comments as $comment) :
                        $c_avatar = get_avatar_url($comment->user_id, array("size" => 60));
                        $c_user = get_user_by("id", $comment->user_id);
                ?>
                <div class="tm-topic-post tm-reply-post">
                    <div class="tm-post-author">
                        <img src="<?php echo esc_url($c_avatar); ?>" alt="" class="tm-author-avatar">
                        <div class="tm-author-info">
                            <span class="tm-author-name"><?php echo esc_html($comment->comment_author); ?></span>
                            <span class="tm-author-role">
                                <?php
                                if ($c_user && in_array("administrator", $c_user->roles)) {
                                    echo '<i class="fas fa-shield-alt"></i> Admin';
                                } else {
                                    echo '<i class="fas fa-user"></i> Member';
                                }
                                ?>
                            </span>
                        </div>
                    </div>
                    <div class="tm-post-content">
                        <div class="tm-post-date"><?php echo date("F j, Y \a\t g:i a", strtotime($comment->comment_date)); ?></div>
                        <div class="tm-post-body">
                            <?php echo wpautop($comment->comment_content); ?>
                        </div>
                    </div>
                </div>
                <?php endforeach;
                else : ?>
                <div class="tm-no-replies">
                    <i class="fas fa-comment-slash"></i>
                    <p>No replies yet. Be the first to respond!</p>
                </div>
                <?php endif; ?>
            </div>

            <!-- Reply Form -->
            <?php if (is_user_logged_in()) : ?>
            <div class="tm-reply-form">
                <h2 class="tm-replies-title"><i class="fas fa-edit"></i> Post a Reply</h2>
                <?php
                comment_form(array(
                    "title_reply" => "",
                    "comment_notes_before" => "",
                    "comment_field" => '<div class="tm-form-group"><textarea name="comment" id="comment" rows="5" placeholder="Write your reply..." required></textarea></div>',
                    "label_submit" => "Post Reply",
                    "class_submit" => "tm-submit-reply",
                    "submit_button" => '<button type="submit" class="tm-submit-reply"><i class="fas fa-paper-plane"></i> %4$s</button>',
                    "logged_in_as" => ""
                ));
                ?>
            </div>
            <?php else : ?>
            <div class="tm-login-prompt">
                <p><a href="<?php echo wp_login_url(get_permalink()); ?>">Login</a> to post a reply.</p>
            </div>
            <?php endif; ?>

            <?php endwhile; ?>

        </div>
    </div>
</div>

<style>
.tm-topic-wrapper {
    max-width: 900px;
    margin: 0 auto;
    padding: 40px 20px;
}

.tm-topic-breadcrumb {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 25px;
    font-size: 0.95rem;
    color: rgba(255, 255, 255, 0.5);
}

.tm-topic-breadcrumb a {
    color: #e50914;
    text-decoration: none;
    transition: color 0.3s ease;
}

.tm-topic-breadcrumb a:hover {
    color: #ff3d47;
}

.tm-topic-header {
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.tm-topic-main-title {
    font-size: 2rem;
    color: #fff;
    margin: 0 0 15px;
}

.tm-topic-header-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    font-size: 0.9rem;
    color: rgba(255, 255, 255, 0.6);
}

.tm-topic-header-meta i {
    color: #e50914;
    margin-right: 6px;
}

.tm-topic-post {
    display: flex;
    gap: 25px;
    padding: 25px;
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 16px;
    margin-bottom: 20px;
}

.tm-original-post {
    background: linear-gradient(135deg, rgba(229, 9, 20, 0.1), rgba(229, 9, 20, 0.02));
    border-color: rgba(229, 9, 20, 0.2);
}

.tm-post-author {
    flex-shrink: 0;
    text-align: center;
    min-width: 100px;
}

.tm-author-avatar {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    margin-bottom: 10px;
    border: 3px solid rgba(255, 255, 255, 0.1);
}

.tm-author-name {
    display: block;
    color: #fff;
    font-weight: 600;
    font-size: 0.95rem;
}

.tm-author-role {
    display: block;
    font-size: 0.8rem;
    color: rgba(255, 255, 255, 0.5);
    margin-top: 5px;
}

.tm-author-role i {
    color: #e50914;
}

.tm-post-content {
    flex: 1;
}

.tm-post-date {
    font-size: 0.85rem;
    color: rgba(255, 255, 255, 0.5);
    margin-bottom: 15px;
}

.tm-post-body {
    color: rgba(255, 255, 255, 0.9);
    line-height: 1.7;
}

.tm-post-body p {
    margin: 0 0 15px;
}

.tm-topic-replies {
    margin-top: 40px;
}

.tm-replies-title {
    font-size: 1.3rem;
    color: #fff;
    margin: 0 0 25px;
    padding-bottom: 15px;
    border-bottom: 2px solid #e50914;
    display: flex;
    align-items: center;
    gap: 10px;
}

.tm-replies-title i {
    color: #e50914;
}

.tm-no-replies {
    text-align: center;
    padding: 50px 20px;
    color: rgba(255, 255, 255, 0.5);
    background: rgba(255, 255, 255, 0.02);
    border-radius: 12px;
}

.tm-no-replies i {
    font-size: 2.5rem;
    margin-bottom: 15px;
    color: rgba(255, 255, 255, 0.2);
}

.tm-reply-form {
    margin-top: 40px;
    padding: 30px;
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 16px;
}

.tm-reply-form .tm-form-group textarea {
    width: 100%;
    padding: 15px 20px;
    background: rgba(255, 255, 255, 0.05);
    border: 2px solid rgba(255, 255, 255, 0.1);
    border-radius: 12px;
    color: #fff;
    font-size: 1rem;
    resize: vertical;
    transition: all 0.3s ease;
}

.tm-reply-form .tm-form-group textarea:focus {
    outline: none;
    border-color: #e50914;
    background: rgba(229, 9, 20, 0.1);
}

.tm-submit-reply {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 15px 35px;
    background: #e50914;
    color: #fff;
    border: none;
    border-radius: 50px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-top: 15px;
}

.tm-submit-reply:hover {
    background: #ff3d47;
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(229, 9, 20, 0.4);
}

.tm-login-prompt {
    text-align: center;
    padding: 30px;
    background: rgba(255, 255, 255, 0.03);
    border-radius: 12px;
    margin-top: 30px;
    color: rgba(255, 255, 255, 0.7);
}

.tm-login-prompt a {
    color: #e50914;
    text-decoration: none;
    font-weight: 600;
}

@media (max-width: 768px) {
    .tm-topic-post {
        flex-direction: column;
    }

    .tm-post-author {
        display: flex;
        align-items: center;
        gap: 15px;
        text-align: left;
        min-width: auto;
    }

    .tm-author-avatar {
        width: 50px;
        height: 50px;
        margin-bottom: 0;
    }

    .tm-topic-main-title {
        font-size: 1.5rem;
    }
}
</style>

<?php get_footer(); ?>

