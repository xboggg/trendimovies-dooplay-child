<?php
/**
 * TrendiMovies IMDB Sync System
 * Automatically syncs IMDB ratings using OMDb API
 */

// Admin Menu for IMDB Settings
add_action('admin_menu', 'tm_imdb_admin_menu');
function tm_imdb_admin_menu() {
    add_submenu_page(
        'tools.php',
        'IMDB Sync Settings',
        'IMDB Sync',
        'manage_options',
        'tm-imdb-sync',
        'tm_imdb_settings_page'
    );
}

// Register Settings
add_action('admin_init', 'tm_imdb_register_settings');
function tm_imdb_register_settings() {
    register_setting('tm_imdb_settings', 'tm_omdb_api_key');
    register_setting('tm_imdb_settings', 'tm_imdb_last_sync');
    register_setting('tm_imdb_settings', 'tm_imdb_sync_log');
}

// Settings Page
function tm_imdb_settings_page() {
    $api_key = get_option('tm_omdb_api_key', '');
    $last_sync = get_option('tm_imdb_last_sync', 'Never');
    $sync_log = get_option('tm_imdb_sync_log', array());

    // Handle manual sync
    if (isset($_POST['tm_manual_sync']) && check_admin_referer('tm_imdb_sync_nonce')) {
        $result = tm_sync_imdb_ratings();
        echo '<div class="notice notice-success"><p>' . esc_html($result) . '</p></div>';
    }

    // Handle test API
    if (isset($_POST['tm_test_api']) && check_admin_referer('tm_imdb_sync_nonce')) {
        $test_result = tm_test_omdb_api();
        if ($test_result['success']) {
            echo '<div class="notice notice-success"><p>API Connected! Test movie: ' . esc_html($test_result['title']) . ' - Rating: ' . esc_html($test_result['rating']) . '</p></div>';
        } else {
            echo '<div class="notice notice-error"><p>API Error: ' . esc_html($test_result['error']) . '</p></div>';
        }
    }
    ?>
    <div class="wrap">
        <h1><span class="dashicons dashicons-star-filled" style="color: #f5c518;"></span> IMDB Sync Settings</h1>

        <form method="post" action="options.php">
            <?php settings_fields('tm_imdb_settings'); ?>

            <table class="form-table">
                <tr>
                    <th scope="row">OMDb API Key</th>
                    <td>
                        <input type="text" name="tm_omdb_api_key" value="<?php echo esc_attr($api_key); ?>" class="regular-text" />
                        <p class="description">Get your free API key from <a href="https://www.omdbapi.com/apikey.aspx" target="_blank">OMDb API</a> (1,000 requests/day free)</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Last Sync</th>
                    <td>
                        <strong><?php echo esc_html($last_sync); ?></strong>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Auto Sync Schedule</th>
                    <td>
                        <p>Ratings are automatically synced <strong>daily</strong> at midnight.</p>
                        <?php
                        $next_scheduled = wp_next_scheduled('tm_daily_imdb_sync');
                        if ($next_scheduled) {
                            echo '<p>Next scheduled sync: <strong>' . date('Y-m-d H:i:s', $next_scheduled) . ' UTC</strong></p>';
                        }
                        ?>
                    </td>
                </tr>
            </table>

            <?php submit_button('Save API Key'); ?>
        </form>

        <hr>

        <h2>Manual Actions</h2>
        <form method="post">
            <?php wp_nonce_field('tm_imdb_sync_nonce'); ?>
            <p>
                <button type="submit" name="tm_test_api" class="button button-secondary">Test API Connection</button>
                <button type="submit" name="tm_manual_sync" class="button button-primary">Sync Now (Update 50 Items)</button>
            </p>
        </form>

        <hr>

        <h2>Recent Sync Log</h2>
        <div style="background: #1d2327; color: #fff; padding: 15px; border-radius: 5px; max-height: 300px; overflow-y: auto; font-family: monospace; font-size: 12px;">
            <?php
            if (!empty($sync_log)) {
                foreach (array_reverse($sync_log) as $log) {
                    echo esc_html($log) . "<br>";
                }
            } else {
                echo "No sync history yet.";
            }
            ?>
        </div>

        <hr>

        <h2>Statistics</h2>
        <?php
        global $wpdb;
        $movies_with_rating = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->postmeta} pm
            INNER JOIN {$wpdb->posts} p ON pm.post_id = p.ID
            WHERE pm.meta_key = 'imdbRating' AND pm.meta_value != '' AND pm.meta_value > 0 AND p.post_type = 'movies'");
        $movies_with_imdb_id = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->postmeta} pm
            INNER JOIN {$wpdb->posts} p ON pm.post_id = p.ID
            WHERE pm.meta_key = 'imdb_id' AND pm.meta_value != '' AND p.post_type = 'movies'");
        $series_with_rating = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->postmeta} pm
            INNER JOIN {$wpdb->posts} p ON pm.post_id = p.ID
            WHERE pm.meta_key = 'imdbRating' AND pm.meta_value != '' AND pm.meta_value > 0 AND p.post_type = 'tvshows'");
        $series_with_imdb_id = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->postmeta} pm
            INNER JOIN {$wpdb->posts} p ON pm.post_id = p.ID
            WHERE pm.meta_key = 'imdb_id' AND pm.meta_value != '' AND p.post_type = 'tvshows'");
        ?>
        <table class="widefat" style="max-width: 500px;">
            <tr><td>Movies with IMDB Rating:</td><td><strong><?php echo number_format($movies_with_rating); ?></strong></td></tr>
            <tr><td>Movies with IMDB ID:</td><td><strong><?php echo number_format($movies_with_imdb_id); ?></strong></td></tr>
            <tr><td>Series with IMDB Rating:</td><td><strong><?php echo number_format($series_with_rating); ?></strong></td></tr>
            <tr><td>Series with IMDB ID:</td><td><strong><?php echo number_format($series_with_imdb_id); ?></strong></td></tr>
        </table>
    </div>
    <?php
}

// Test OMDb API Connection
function tm_test_omdb_api() {
    $api_key = get_option('tm_omdb_api_key', '');

    if (empty($api_key)) {
        return array('success' => false, 'error' => 'API key not set');
    }

    // Test with a known movie (The Shawshank Redemption)
    $url = "https://www.omdbapi.com/?i=tt0111161&apikey=" . $api_key;
    $response = wp_remote_get($url, array('timeout' => 15));

    if (is_wp_error($response)) {
        return array('success' => false, 'error' => $response->get_error_message());
    }

    $body = json_decode(wp_remote_retrieve_body($response), true);

    if (isset($body['Error'])) {
        return array('success' => false, 'error' => $body['Error']);
    }

    if (isset($body['Title']) && isset($body['imdbRating'])) {
        return array(
            'success' => true,
            'title' => $body['Title'],
            'rating' => $body['imdbRating']
        );
    }

    return array('success' => false, 'error' => 'Unexpected API response');
}

// Fetch IMDB rating from OMDb API
function tm_fetch_imdb_rating($imdb_id) {
    $api_key = get_option('tm_omdb_api_key', '');

    if (empty($api_key) || empty($imdb_id)) {
        return false;
    }

    // Clean IMDB ID
    $imdb_id = trim($imdb_id);
    if (strpos($imdb_id, 'tt') !== 0) {
        $imdb_id = 'tt' . $imdb_id;
    }

    $url = "https://www.omdbapi.com/?i=" . urlencode($imdb_id) . "&apikey=" . $api_key;
    $response = wp_remote_get($url, array('timeout' => 10));

    if (is_wp_error($response)) {
        return false;
    }

    $body = json_decode(wp_remote_retrieve_body($response), true);

    if (isset($body['imdbRating']) && $body['imdbRating'] !== 'N/A') {
        return floatval($body['imdbRating']);
    }

    return false;
}

// Main sync function
function tm_sync_imdb_ratings($limit = 50) {
    $api_key = get_option('tm_omdb_api_key', '');

    if (empty($api_key)) {
        return "Error: OMDb API key not configured.";
    }

    global $wpdb;
    $log = array();
    $updated = 0;
    $errors = 0;

    // Get posts with IMDB ID that haven't been updated recently
    // Prioritize posts without ratings or with old ratings
    $posts = $wpdb->get_results("
        SELECT p.ID, p.post_title, p.post_type,
               pm_imdb.meta_value as imdb_id,
               pm_rating.meta_value as current_rating,
               pm_lastsync.meta_value as last_sync
        FROM {$wpdb->posts} p
        INNER JOIN {$wpdb->postmeta} pm_imdb ON p.ID = pm_imdb.post_id AND pm_imdb.meta_key = 'imdb_id'
        LEFT JOIN {$wpdb->postmeta} pm_rating ON p.ID = pm_rating.post_id AND pm_rating.meta_key = 'imdbRating'
        LEFT JOIN {$wpdb->postmeta} pm_lastsync ON p.ID = pm_lastsync.post_id AND pm_lastsync.meta_key = '_tm_rating_sync'
        WHERE p.post_type IN ('movies', 'tvshows')
        AND p.post_status = 'publish'
        AND pm_imdb.meta_value != ''
        AND (pm_lastsync.meta_value IS NULL OR pm_lastsync.meta_value < DATE_SUB(NOW(), INTERVAL 7 DAY))
        ORDER BY pm_rating.meta_value ASC, p.ID DESC
        LIMIT {$limit}
    ");

    if (empty($posts)) {
        $log[] = date('Y-m-d H:i:s') . " - No posts to sync (all up to date)";
        tm_update_sync_log($log);
        return "All ratings are up to date!";
    }

    $log[] = date('Y-m-d H:i:s') . " - Starting sync for " . count($posts) . " items...";

    foreach ($posts as $post) {
        // Rate limiting - 1 request per 0.5 seconds to stay under API limits
        usleep(500000);

        $new_rating = tm_fetch_imdb_rating($post->imdb_id);

        if ($new_rating !== false) {
            update_post_meta($post->ID, 'imdbRating', $new_rating);
            update_post_meta($post->ID, '_tm_rating_sync', current_time('mysql'));

            $change = '';
            if ($post->current_rating && $post->current_rating != $new_rating) {
                $change = " (was: {$post->current_rating})";
            }

            $log[] = date('H:i:s') . " - Updated: {$post->post_title} = {$new_rating}{$change}";
            $updated++;
        } else {
            $log[] = date('H:i:s') . " - Failed: {$post->post_title} (ID: {$post->imdb_id})";
            $errors++;
        }
    }

    $log[] = date('Y-m-d H:i:s') . " - Sync complete: {$updated} updated, {$errors} errors";

    // Update last sync time
    update_option('tm_imdb_last_sync', date('Y-m-d H:i:s'));

    // Save log
    tm_update_sync_log($log);

    return "Sync complete! Updated: {$updated}, Errors: {$errors}";
}

// Update sync log (keep last 100 entries)
function tm_update_sync_log($new_entries) {
    $log = get_option('tm_imdb_sync_log', array());
    $log = array_merge($log, $new_entries);
    $log = array_slice($log, -100); // Keep last 100 entries
    update_option('tm_imdb_sync_log', $log);
}

// Schedule daily sync
add_action('wp', 'tm_schedule_imdb_sync');
function tm_schedule_imdb_sync() {
    if (!wp_next_scheduled('tm_daily_imdb_sync')) {
        wp_schedule_event(strtotime('tomorrow midnight'), 'daily', 'tm_daily_imdb_sync');
    }
}

// Run scheduled sync
add_action('tm_daily_imdb_sync', 'tm_run_scheduled_sync');
function tm_run_scheduled_sync() {
    // Sync 100 items per day (to stay under API limits)
    tm_sync_imdb_ratings(100);
}

// Fetch IMDB Top 250 list (for reference/matching)
function tm_fetch_imdb_top_250($type = 'movies') {
    $api_key = get_option('tm_omdb_api_key', '');

    if (empty($api_key)) {
        return false;
    }

    // OMDb doesn't have a Top 250 endpoint, so we'll use a curated list approach
    // We mark top-rated items in our database based on their ratings

    global $wpdb;
    $post_type = ($type == 'movies') ? 'movies' : 'tvshows';

    // Get top 250 by IMDB rating from our database
    $top_items = $wpdb->get_results($wpdb->prepare("
        SELECT p.ID, p.post_title, pm.meta_value as rating
        FROM {$wpdb->posts} p
        INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
        WHERE p.post_type = %s
        AND p.post_status = 'publish'
        AND pm.meta_key = 'imdbRating'
        AND pm.meta_value != ''
        AND CAST(pm.meta_value AS DECIMAL(3,1)) >= 7.0
        ORDER BY CAST(pm.meta_value AS DECIMAL(3,1)) DESC
        LIMIT 250
    ", $post_type));

    // Mark these as Top 250
    $rank = 1;
    foreach ($top_items as $item) {
        update_post_meta($item->ID, '_tm_top_250_rank', $rank);
        update_post_meta($item->ID, '_tm_top_250_type', $type);
        $rank++;
    }

    return $top_items;
}

// Update Top 250 rankings (run weekly)
add_action('tm_weekly_top_250_update', 'tm_update_top_250_rankings');
function tm_update_top_250_rankings() {
    tm_fetch_imdb_top_250('movies');
    tm_fetch_imdb_top_250('series');
}

// Schedule weekly Top 250 update
add_action('wp', 'tm_schedule_top_250_update');
function tm_schedule_top_250_update() {
    if (!wp_next_scheduled('tm_weekly_top_250_update')) {
        wp_schedule_event(time(), 'weekly', 'tm_weekly_top_250_update');
    }
}

// Add weekly schedule if not exists
add_filter('cron_schedules', 'tm_add_weekly_schedule');
function tm_add_weekly_schedule($schedules) {
    if (!isset($schedules['weekly'])) {
        $schedules['weekly'] = array(
            'interval' => 604800, // 7 days
            'display' => __('Once Weekly')
        );
    }
    return $schedules;
}

// AJAX handler for background sync (optional - for admin dashboard)
add_action('wp_ajax_tm_background_sync', 'tm_ajax_background_sync');
function tm_ajax_background_sync() {
    check_ajax_referer('tm_imdb_sync_nonce', 'nonce');

    if (!current_user_can('manage_options')) {
        wp_send_json_error('Permission denied');
    }

    $result = tm_sync_imdb_ratings(10);
    wp_send_json_success($result);
}

