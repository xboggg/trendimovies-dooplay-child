<?php
/**
 * TrendiMovies Enhanced Sidebar V2
 * Features: Sticky, Animated counters, Random Movie, Search History, Coming Soon (5 movies)
 */
if (!defined('ABSPATH')) exit;

// Cache duration: 10 minutes
$cache_time = 10 * MINUTE_IN_SECONDS;

// Get cached sidebar data or generate it
$sidebar_data = get_transient('tm_sidebar_data_v2');
if ($sidebar_data === false || isset($_GET['refresh_sidebar'])) {
    $sidebar_data = array();

    // 1. Trending (with view counts for animation)
    $trending_query = new WP_Query(array(
        'post_type' => array('movies', 'tvshows'),
        'posts_per_page' => 5,
        'meta_key' => 'dt_views_count',
        'orderby' => 'meta_value_num',
        'order' => 'DESC',
        'no_found_rows' => true,
        'update_post_term_cache' => false
    ));
    $sidebar_data['trending'] = array();
    if ($trending_query->have_posts()) {
        while ($trending_query->have_posts()) {
            $trending_query->the_post();
            $sidebar_data['trending'][] = array(
                'id' => get_the_ID(),
                'title' => get_the_title(),
                'url' => get_permalink(),
                'poster' => dbmovies_get_poster(get_the_ID()),
                'views' => (int)get_post_meta(get_the_ID(), 'dt_views_count', true)
            );
        }
        wp_reset_postdata();
    }

    // 2. Coming Soon - 10 upcoming movies from FirstShowing.net schedule
    $sidebar_data['coming'] = array(
        array('date' => 'Dec 19', 'title' => 'Avatar: Fire and Ash'),
        array('date' => 'Dec 19', 'title' => 'The Housemaid'),
        array('date' => 'Dec 25', 'title' => 'Anaconda'),
        array('date' => 'Jan 9', 'title' => 'Greenland 2: Migration'),
        array('date' => 'Jan 16', 'title' => '28 Years Later: The Bone Temple'),
        array('date' => 'Feb 6', 'title' => 'Dracula'),
        array('date' => 'Feb 27', 'title' => 'Scream 7'),
        array('date' => 'Mar 6', 'title' => 'Pixar\'s Hoppers'),
        array('date' => 'Apr 3', 'title' => 'The Super Mario Galaxy Movie'),
        array('date' => 'May 1', 'title' => 'The Devil Wears Prada 2'),
    );

    // 3. Genres
    $genres = get_terms(array(
        'taxonomy' => 'genres',
        'hide_empty' => true,
        'number' => 12,
        'orderby' => 'count',
        'order' => 'DESC'
    ));
    $sidebar_data['genres'] = array();
    if (!empty($genres) && !is_wp_error($genres)) {
        foreach ($genres as $genre) {
            $sidebar_data['genres'][] = array(
                'name' => $genre->name,
                'url' => get_term_link($genre),
                'count' => $genre->count
            );
        }
    }

    // 4. Random Movie (for button)
    $random_query = new WP_Query(array(
        'post_type' => 'movies',
        'posts_per_page' => 1,
        'orderby' => 'rand',
        'no_found_rows' => true,
        'meta_query' => array(
            array('key' => 'vote_average', 'value' => '6', 'compare' => '>=', 'type' => 'NUMERIC')
        )
    ));
    $sidebar_data['random'] = null;
    if ($random_query->have_posts()) {
        $random_query->the_post();
        $sidebar_data['random'] = array(
            'url' => get_permalink(),
            'title' => get_the_title()
        );
        wp_reset_postdata();
    }

    // 5. Most Discussed
    $disc_query = new WP_Query(array(
        'post_type' => array('movies', 'tvshows'),
        'posts_per_page' => 4,
        'orderby' => 'comment_count',
        'order' => 'DESC',
        'no_found_rows' => true,
        'update_post_term_cache' => false
    ));
    $sidebar_data['discussed'] = array();
    if ($disc_query->have_posts()) {
        while ($disc_query->have_posts()) {
            $disc_query->the_post();
            $sidebar_data['discussed'][] = array(
                'title' => wp_trim_words(get_the_title(), 4),
                'url' => get_permalink(),
                'poster' => dbmovies_get_poster(get_the_ID()),
                'comments' => get_comments_number()
            );
        }
        wp_reset_postdata();
    }

    // Save to cache
    set_transient('tm_sidebar_data_v2', $sidebar_data, $cache_time);
}
?>

<style>
/* ========================================
   TrendiMovies Enhanced Sidebar V2
   ======================================== */
.tm-sidebar * { box-sizing: border-box; }
.tm-sidebar { width: 100%; padding: 0; }

/* Sticky Sidebar */
.sidebar.right .fixed-sidebar-blank.tm-sticky {
    position: fixed;
    top: 80px;
    width: 330px;
    max-height: calc(100vh - 100px);
    overflow-y: auto;
    scrollbar-width: thin;
    scrollbar-color: rgba(245,197,24,0.5) transparent;
}
.sidebar.right .fixed-sidebar-blank.tm-sticky::-webkit-scrollbar {
    width: 6px;
}
.sidebar.right .fixed-sidebar-blank.tm-sticky::-webkit-scrollbar-thumb {
    background: rgba(245,197,24,0.5);
    border-radius: 3px;
}

/* Section Styling */
.tm-sb-section {
    background: rgba(20,20,20,0.95);
    border: 1px solid rgba(245,197,24,0.2);
    border-radius: 12px;
    margin-bottom: 15px;
    overflow: hidden;
}
.tm-sb-header {
    padding: 12px 15px;
    background: linear-gradient(135deg, rgba(245,197,24,0.15), rgba(245,197,24,0.05));
    border-bottom: 1px solid rgba(245,197,24,0.2);
    display: flex;
    align-items: center;
    gap: 10px;
}
.tm-sb-header h3 {
    margin: 0;
    font-size: 13px;
    font-weight: 700;
    color: #fff;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    display: flex;
    align-items: center;
    gap: 8px;
    flex: 1;
}
.tm-sb-header h3 i { color: #f5c518; }
.tm-sb-content { padding: 12px; }

/* Live Trending with Animated Counters */
.tm-sb-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px;
    margin-bottom: 6px;
    background: rgba(255,255,255,0.03);
    border-radius: 8px;
    text-decoration: none;
    transition: all 0.3s ease;
}
.tm-sb-item:hover {
    background: rgba(245,197,24,0.15);
    transform: translateX(5px);
}
.tm-sb-item img {
    width: 45px;
    height: 65px;
    object-fit: cover;
    border-radius: 6px;
    flex-shrink: 0;
}
.tm-sb-rank {
    width: 24px; height: 24px;
    background: linear-gradient(135deg, #f5c518, #d4a800);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 11px; font-weight: 700; color: #000; flex-shrink: 0;
}
.tm-sb-info { flex: 1; min-width: 0; }
.tm-sb-title {
    display: block;
    color: #fff;
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    margin-bottom: 3px;
}
.tm-sb-meta { font-size: 11px; color: rgba(255,255,255,0.5); }
.tm-sb-meta i { color: #f5c518; margin-right: 3px; }

/* Animated View Counter */
.tm-view-count {
    font-family: 'Roboto Mono', monospace;
    color: #f5c518;
    font-weight: 600;
}
.tm-view-count.counting {
    animation: countPulse 0.5s ease-out;
}
@keyframes countPulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.1); color: #fff; }
    100% { transform: scale(1); }
}

/* Live Indicator */
.tm-live-dot {
    width: 8px; height: 8px;
    background: #ff3d3d;
    border-radius: 50%;
    animation: tm-pulse 1.5s infinite;
}
@keyframes tm-pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.4; } }

/* Coming Soon - Simple List */
.tm-upcoming-list {
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.tm-upcoming-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 12px;
    background: rgba(255,255,255,0.03);
    border-radius: 8px;
    transition: all 0.3s ease;
    border-left: 3px solid transparent;
}
.tm-upcoming-item:hover {
    background: rgba(245,197,24,0.1);
    border-left-color: #f5c518;
    transform: translateX(5px);
}
.tm-upcoming-date {
    flex-shrink: 0;
    width: 55px;
    padding: 5px 8px;
    background: linear-gradient(135deg, rgba(245,197,24,0.2), rgba(245,197,24,0.1));
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
    color: #f5c518;
    text-align: center;
}
.tm-upcoming-title {
    flex: 1;
    color: #fff;
    font-size: 13px;
    font-weight: 500;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Check More Button */
.tm-check-more {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px;
    background: linear-gradient(135deg, rgba(245,197,24,0.2), rgba(245,197,24,0.1));
    border: 1px solid rgba(245,197,24,0.3);
    border-radius: 8px;
    color: #f5c518;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    margin-top: 5px;
}
.tm-check-more:hover {
    background: linear-gradient(135deg, #f5c518, #e8b100);
    color: #000;
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(245,197,24,0.3);
}

/* Random Movie Button */
.tm-random-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 15px;
    background: linear-gradient(135deg, #9333ea, #7c3aed);
    border-radius: 10px;
    color: #fff;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    cursor: pointer;
}
.tm-random-btn:hover {
    transform: scale(1.02);
    box-shadow: 0 5px 25px rgba(147,51,234,0.4);
}
.tm-random-btn i {
    font-size: 20px;
    animation: spin 3s linear infinite;
}
.tm-random-btn:hover i {
    animation: spin 0.5s linear infinite;
}
@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

/* Telegram Button */
.tm-telegram-btn {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 15px;
    background: linear-gradient(135deg, #0088cc, #006699);
    border-radius: 10px;
    text-decoration: none;
    transition: all 0.3s ease;
}
.tm-telegram-btn:hover {
    transform: scale(1.02);
    box-shadow: 0 5px 25px rgba(0,136,204,0.3);
}
.tm-telegram-btn i.fa-telegram-plane { font-size: 28px; color: #fff; }
.tm-telegram-btn .tm-tg-text { flex: 1; }
.tm-telegram-btn .tm-tg-title { display: block; color: #fff; font-size: 14px; font-weight: 700; }
.tm-telegram-btn .tm-tg-sub { display: block; color: rgba(255,255,255,0.7); font-size: 11px; }

/* Genre Tags */
.tm-genre-grid { display: flex; flex-wrap: wrap; gap: 6px; }
.tm-genre-tag {
    padding: 6px 10px;
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(245,197,24,0.2);
    border-radius: 15px;
    color: #fff;
    font-size: 11px;
    text-decoration: none;
    transition: all 0.2s;
}
.tm-genre-tag:hover {
    background: rgba(245,197,24,0.2);
    border-color: #f5c518;
    transform: translateY(-2px);
}
.tm-genre-count {
    background: rgba(245,197,24,0.3);
    padding: 2px 6px;
    border-radius: 10px;
    font-size: 10px;
    margin-left: 4px;
}

/* Search History */
.tm-search-history {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}
.tm-search-tag {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 10px;
    background: rgba(255,255,255,0.05);
    border-radius: 15px;
    color: rgba(255,255,255,0.7);
    font-size: 11px;
    text-decoration: none;
    transition: all 0.2s;
}
.tm-search-tag:hover {
    background: rgba(245,197,24,0.15);
    color: #fff;
}
.tm-search-tag i { font-size: 10px; color: #f5c518; }

/* Auto-refresh indicator */
.tm-refresh-indicator {
    font-size: 10px;
    color: rgba(255,255,255,0.4);
    display: flex;
    align-items: center;
    gap: 5px;
}
.tm-refresh-indicator.refreshing {
    color: #f5c518;
}
.tm-refresh-indicator i {
    font-size: 10px;
}

/* ========================================
   MOBILE RESPONSIVE STYLES
   ======================================== */
@media screen and (max-width: 768px) {
    /* Disable sticky on mobile - sidebar flows naturally below content */
    .sidebar.right .fixed-sidebar-blank.tm-sticky {
        position: static !important;
        width: 100% !important;
        max-height: none !important;
        overflow: visible !important;
    }

    .tm-sidebar {
        padding: 10px;
    }

    .tm-sb-section {
        margin-bottom: 12px;
        border-radius: 10px;
    }

    /* Larger touch targets for mobile */
    .tm-sb-item {
        padding: 12px;
        min-height: 70px;
    }

    .tm-sb-item img {
        width: 50px;
        height: 70px;
    }

    .tm-sb-title {
        font-size: 13px;
    }

    .tm-sb-meta {
        font-size: 12px;
    }

    /* Coming Soon - mobile */
    .tm-upcoming-item {
        padding: 8px 10px;
        gap: 10px;
    }
    .tm-upcoming-date {
        width: 50px;
        font-size: 10px;
    }
    .tm-upcoming-title {
        font-size: 12px;
    }

    /* Larger buttons on mobile */
    .tm-random-btn {
        padding: 18px;
        font-size: 15px;
        border-radius: 12px;
    }

    .tm-random-btn i {
        font-size: 22px;
    }

    .tm-telegram-btn {
        padding: 16px;
    }

    .tm-telegram-btn i.fa-telegram-plane {
        font-size: 30px;
    }

    .tm-tg-title {
        font-size: 15px !important;
    }

    .tm-tg-sub {
        font-size: 12px !important;
    }

    .tm-check-more {
        padding: 14px;
        font-size: 13px;
    }

    /* Genres - better mobile grid */
    .tm-genre-grid {
        gap: 8px;
    }

    .tm-genre-tag {
        padding: 8px 12px;
        font-size: 12px;
    }

    /* Search history */
    .tm-search-tag {
        padding: 8px 12px;
        font-size: 12px;
    }

    /* Most Discussed */
    .tm-sb-item .tm-sb-rank {
        width: 26px;
        height: 26px;
        font-size: 12px;
    }
}

/* Extra small screens (phones in portrait) */
@media screen and (max-width: 480px) {
    .tm-sidebar {
        padding: 8px;
    }

    .tm-sb-header {
        padding: 10px 12px;
    }

    .tm-sb-header h3 {
        font-size: 12px;
    }

    .tm-sb-content {
        padding: 10px;
    }

    /* Coming Soon compact */
    .tm-upcoming-item {
        padding: 6px 8px;
    }
    .tm-upcoming-date {
        width: 45px;
        font-size: 9px;
        padding: 4px 6px;
    }
    .tm-upcoming-title {
        font-size: 11px;
    }

    /* Trending items */
    .tm-sb-item img {
        width: 40px;
        height: 60px;
    }

    /* Hide Twitter feed on very small screens */
    .tm-sb-section:has(.twitter-timeline) {
        display: none;
    }
}

/* Tablet landscape */
@media screen and (min-width: 769px) and (max-width: 1024px) {
    .sidebar.right .fixed-sidebar-blank.tm-sticky {
        width: 280px;
    }
}
</style>

<div class="tm-sidebar" id="tm-sidebar">

    <!-- 1. Live Trending with Animated Counters -->
    <div class="tm-sb-section">
        <div class="tm-sb-header">
            <h3><i class="fas fa-fire"></i> Live Trending</h3>
            <span class="tm-live-dot"></span>
            <span class="tm-refresh-indicator" id="refresh-indicator">
                <i class="fas fa-sync-alt"></i>
            </span>
        </div>
        <div class="tm-sb-content" id="trending-content">
            <?php $rank = 1; foreach ($sidebar_data['trending'] as $item) : ?>
            <a href="<?php echo esc_url($item['url']); ?>" class="tm-sb-item">
                <span class="tm-sb-rank"><?php echo $rank++; ?></span>
                <img src="<?php echo esc_url($item['poster']); ?>" alt="" loading="lazy">
                <div class="tm-sb-info">
                    <span class="tm-sb-title"><?php echo esc_html($item['title']); ?></span>
                    <span class="tm-sb-meta">
                        <i class="fas fa-eye"></i>
                        <span class="tm-view-count" data-count="<?php echo $item['views']; ?>">0</span> views
                    </span>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- 2. Random Movie Button -->
    <div class="tm-sb-section">
        <div class="tm-sb-content" style="padding: 0;">
            <a href="<?php echo home_url('/random-movie/'); ?>" class="tm-random-btn" id="random-movie-btn">
                <i class="fas fa-dice"></i>
                <span>Surprise Me!</span>
            </a>
        </div>
    </div>

    <!-- 3. Telegram -->
    <div class="tm-sb-section">
        <div class="tm-sb-content" style="padding: 0;">
            <a href="https://t.me/wedomovies2" target="_blank" class="tm-telegram-btn">
                <i class="fab fa-telegram-plane"></i>
                <div class="tm-tg-text">
                    <span class="tm-tg-title">Join Telegram</span>
                    <span class="tm-tg-sub">Get instant updates</span>
                </div>
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>

    <!-- 4. Coming Soon - 10 Upcoming Movies -->
    <div class="tm-sb-section">
        <div class="tm-sb-header">
            <h3><i class="fas fa-calendar-star"></i> Coming Soon</h3>
        </div>
        <div class="tm-sb-content">
            <div class="tm-upcoming-list">
                <?php foreach ($sidebar_data['coming'] as $item) : ?>
                <div class="tm-upcoming-item">
                    <span class="tm-upcoming-date"><?php echo esc_html($item['date']); ?></span>
                    <span class="tm-upcoming-title"><?php echo esc_html($item['title']); ?></span>
                </div>
                <?php endforeach; ?>
            </div>
            <a href="<?php echo home_url('/upcoming-movies/'); ?>" class="tm-check-more">
                <i class="fas fa-calendar-alt"></i>
                View Full Schedule
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>

    <!-- 5. Search History -->
    <div class="tm-sb-section" id="search-history-section" style="display: none;">
        <div class="tm-sb-header">
            <h3><i class="fas fa-history"></i> Recent Searches</h3>
        </div>
        <div class="tm-sb-content">
            <div class="tm-search-history" id="search-history-list">
                <!-- Populated by JavaScript -->
            </div>
        </div>
    </div>

    <!-- 6. Genres -->
    <div class="tm-sb-section">
        <div class="tm-sb-header">
            <h3><i class="fas fa-theater-masks"></i> Genres</h3>
        </div>
        <div class="tm-sb-content">
            <div class="tm-genre-grid">
                <?php foreach ($sidebar_data['genres'] as $genre) : ?>
                <a href="<?php echo esc_url($genre['url']); ?>" class="tm-genre-tag">
                    <?php echo esc_html($genre['name']); ?>
                    <span class="tm-genre-count"><?php echo $genre['count']; ?></span>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- 7. Twitter Feed -->
    <div class="tm-sb-section">
        <div class="tm-sb-header">
            <h3><i class="fab fa-twitter"></i> Twitter Feed</h3>
        </div>
        <div class="tm-sb-content">
            <a class="twitter-timeline" data-height="200" data-theme="dark" data-chrome="noheader nofooter noborders transparent" href="https://twitter.com/trendimovies">@trendimovies</a>
            <script async src="https://platform.twitter.com/widgets.js"></script>
        </div>
    </div>

    <!-- 8. Most Discussed -->
    <div class="tm-sb-section">
        <div class="tm-sb-header">
            <h3><i class="fas fa-comment-dots"></i> Most Discussed</h3>
        </div>
        <div class="tm-sb-content">
            <?php foreach ($sidebar_data['discussed'] as $item) : ?>
            <a href="<?php echo esc_url($item['url']); ?>" class="tm-sb-item">
                <img src="<?php echo esc_url($item['poster']); ?>" alt="" loading="lazy">
                <div class="tm-sb-info">
                    <span class="tm-sb-title"><?php echo esc_html($item['title']); ?></span>
                    <span class="tm-sb-meta"><i class="fas fa-comments"></i> <?php echo $item['comments']; ?> comments</span>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>

</div>

<script>
(function() {
    // Animated Counter
    function animateCounters() {
        document.querySelectorAll('.tm-view-count').forEach(function(el) {
            var target = parseInt(el.dataset.count) || 0;
            var current = 0;
            var increment = Math.ceil(target / 30);
            var timer = setInterval(function() {
                current += increment;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                el.textContent = current.toLocaleString();
            }, 30);
        });
    }

    // Search History (stored in localStorage)
    function loadSearchHistory() {
        var history = JSON.parse(localStorage.getItem('tm_search_history') || '[]');
        var section = document.getElementById('search-history-section');
        var list = document.getElementById('search-history-list');

        if (history.length > 0 && list) {
            section.style.display = 'block';
            list.innerHTML = history.slice(0, 6).map(function(term) {
                return '<a href="<?php echo home_url('/?s='); ?>' + encodeURIComponent(term) + '" class="tm-search-tag"><i class="fas fa-search"></i> ' + term + '</a>';
            }).join('');
        }
    }

    // Save search to history
    function saveSearch(term) {
        if (!term || term.length < 2) return;
        var history = JSON.parse(localStorage.getItem('tm_search_history') || '[]');
        history = history.filter(function(t) { return t !== term; });
        history.unshift(term);
        history = history.slice(0, 10);
        localStorage.setItem('tm_search_history', JSON.stringify(history));
    }

    // Monitor search form
    document.addEventListener('submit', function(e) {
        var form = e.target;
        if (form.querySelector('input[name="s"]')) {
            var term = form.querySelector('input[name="s"]').value;
            saveSearch(term);
        }
    });

    // Auto-refresh trending every 5 minutes
    var refreshInterval = 5 * 60 * 1000; // 5 minutes
    setInterval(function() {
        var indicator = document.getElementById('refresh-indicator');
        if (indicator) {
            indicator.classList.add('refreshing');
            indicator.querySelector('i').style.animation = 'spin 1s linear infinite';
        }

        // Fetch updated trending (lightweight AJAX)
        fetch('<?php echo admin_url('admin-ajax.php'); ?>?action=tm_refresh_trending')
            .then(function(r) { return r.json(); })
            .then(function(data) {
                if (data.success && data.data.html) {
                    var content = document.getElementById('trending-content');
                    if (content) {
                        content.innerHTML = data.data.html;
                        animateCounters();
                    }
                }
                if (indicator) {
                    indicator.classList.remove('refreshing');
                    indicator.querySelector('i').style.animation = '';
                }
            })
            .catch(function() {
                if (indicator) {
                    indicator.classList.remove('refreshing');
                    indicator.querySelector('i').style.animation = '';
                }
            });
    }, refreshInterval);

    // Random movie redirect
    document.getElementById('random-movie-btn')?.addEventListener('click', function(e) {
        e.preventDefault();
        var btn = this;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Finding...';

        fetch('<?php echo admin_url('admin-ajax.php'); ?>?action=tm_random_movie')
            .then(function(r) { return r.json(); })
            .then(function(data) {
                if (data.success && data.data.url) {
                    window.location.href = data.data.url;
                } else {
                    btn.innerHTML = '<i class="fas fa-dice"></i> <span>Surprise Me!</span>';
                }
            });
    });

    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        animateCounters();
        loadSearchHistory();
    });
})();
</script>

