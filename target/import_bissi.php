<?php
// import_bissi.php

// Set max execution time to avoid timeouts
set_time_limit(0);

// Load WordPress environment
if (file_exists('wp-load.php')) {
    require_once('wp-load.php');
} else {
    die('Error: Could not find wp-load.php. Make sure this script is in the root of your WordPress installation.');
}

// Check if ACF is active
if (!function_exists('update_field')) {
    die('Error: Advanced Custom Fields (ACF) plugin is not active. Please activate it before running this script.');
}

// Path to the SQL file
$sql_file_path = __DIR__ . '/bissi.sql';

// Check if the SQL file exists
if (!file_exists($sql_file_path)) {
    die('Error: bissi.sql file not found in the same directory as the script.');
}

// Read the SQL file content
$sql_content = file_get_contents($sql_file_path);

// Find all INSERT statements and their values
preg_match_all('/INSERT INTO `bissi_content` .*? VALUES\s*(.*?);/s', $sql_content, $matches);

if (empty($matches[1])) {
    die('No INSERT statements found in bissi.sql.');
}

$total_posts_created = 0;
$total_posts_skipped = 0;

foreach ($matches[1] as $values_block) {
    // Split the block into individual value sets
    preg_match_all('/\((.*?)\)/s', $values_block, $records);

    foreach ($records[1] as $record_string) {
        // Manually parse the record string
        $parts = explode(',', $record_string, 2);
        $index = intval(trim($parts[0]));
        preg_match_all("/'((?:[^']|\\.)*)'/", $parts[1], $string_matches);
        
        $values = $string_matches[1];
        
        // Unescape single quotes
        $values = array_map(function($v) { return str_replace("\\'", "'", $v); }, $values);
        
        if (count($values) !== 5) {
            echo "Skipping invalid record (wrong number of columns): " . $record_string . "\n";
            continue;
        }
        
        list($pais, $cuadro, $concepto, $subconcepto, $contenido_from_sql) = $values;

        // Create post title
        $post_title = $pais . ' - ' . $cuadro . ' - ' . $concepto . ' - ' . $subconcepto;

        // Check if post already exists to avoid duplicates
        $existing_post = get_page_by_title($post_title, OBJECT, 'bissi');

        if ($existing_post) {
            echo "Skipping duplicate post: " . $post_title . "\n";
            $total_posts_skipped++;
            continue;
        }

        // Create post object
        $new_post = array(
            'post_title'    => wp_strip_all_tags($post_title),
            'post_content'  => '', // Main content is empty as per new mapping
            'post_status'   => 'publish',
            'post_author'   => 1, // Assuming admin user with ID 1
            'post_type'     => 'bissi',
        );

        // Insert the post into the database
        $post_id = wp_insert_post($new_post);

        if (is_wp_error($post_id)) {
            echo "Error creating post: " . $post_title . " - " . $post_id->get_error_message() . "\n";
        } else {
            // Update custom fields with the new mapping
            update_field('pais', $pais, $post_id);
            update_field('categoria', $cuadro, $post_id); // CUADRO from SQL maps to categoria
            update_field('concepto', $concepto, $post_id);
            update_field('subconcepto', $subconcepto, $post_id);
            update_field('contenido', $contenido_from_sql, $post_id); // CONTENIDO from SQL maps to contenido
            // 'notas' is not in the SQL file, so it will be empty.
            update_field('notas', '', $post_id);
            
            echo "Successfully created post: " . $post_title . "\n";
            $total_posts_created++;
        }
    }
}

echo "----------------------------------------\n";
echo "Import finished.\n";
echo "Total posts created: " . $total_posts_created . "\n";
echo "Total posts skipped (duplicates): " . $total_posts_skipped . "\n";

?>