<?php
/**
 * Bissi Content Importer - Enhanced Version
 * 
 * This script imports data from bissi_content table into WordPress custom posts
 * Run this file from WordPress root or include it in functions.php temporarily
 * 
 * Features:
 * - Uses 'id' column as primary key (stored in postmeta)
 * - Creates hierarchical categories (Cuadro > Concepto > Subconcepto)
 * - Creates country tags
 * - Interactive form for import options
 * 
 * Usage: Access via browser
 */

// Ensure WordPress is loaded
if (!defined('ABSPATH')) {
    require_once(__DIR__ . '/wp-load.php');
}

class BissiImporter {
    
    private $db;
    private $results = [
        'total_rows' => 0,
        'posts_created' => 0,
        'posts_updated' => 0,
        'posts_skipped' => 0,
        'posts_processed' => 0,
        'errors' => [],
        'missing_data' => [],
        'categories_created' => 0,
        'tags_created' => 0
    ];
    
    private $update_existing = false;
    private $batch_size = null;
    private $category_cache = [];
    private $tag_cache = [];
    
    public function __construct() {
        global $wpdb;
        $this->db = $wpdb;
    }
    
    /**
     * Show initial form
     */
    public function showForm() {
        // Get counts
        $table_name = $this->getTableName();
        $db_count = $this->db->get_var("SELECT COUNT(*) FROM $table_name");
        
        $post_count = wp_count_posts('bissi');
        $total_posts = 0;
        if ($post_count) {
            foreach ($post_count as $status => $count) {
                $total_posts += $count;
            }
        }
        
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>Bissi Content Importer</title>
            <style>
                body {
                    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif;
                    max-width: 800px;
                    margin: 50px auto;
                    padding: 20px;
                    background: #f0f0f1;
                }
                .container {
                    background: white;
                    padding: 30px;
                    border-radius: 8px;
                    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
                }
                h1 {
                    color: #1d2327;
                    margin-top: 0;
                }
                .stats {
                    background: #f6f7f7;
                    padding: 20px;
                    border-radius: 4px;
                    margin: 20px 0;
                }
                .stats h3 {
                    margin-top: 0;
                    color: #2271b1;
                }
                .stat-item {
                    display: flex;
                    justify-content: space-between;
                    padding: 10px 0;
                    border-bottom: 1px solid #dcdcde;
                }
                .stat-item:last-child {
                    border-bottom: none;
                }
                .stat-label {
                    font-weight: 600;
                }
                .stat-value {
                    color: #2271b1;
                    font-weight: 700;
                    font-size: 18px;
                }
                .form-group {
                    margin: 20px 0;
                }
                label {
                    display: block;
                    margin-bottom: 10px;
                    font-weight: 600;
                    color: #1d2327;
                }
                input[type="radio"] {
                    margin-right: 8px;
                }
                .radio-option {
                    padding: 12px;
                    margin: 8px 0;
                    background: #f6f7f7;
                    border-radius: 4px;
                    cursor: pointer;
                    transition: background 0.2s;
                }
                .radio-option:hover {
                    background: #e8e8e9;
                }
                .radio-option input[type="radio"] {
                    vertical-align: middle;
                }
                .radio-description {
                    display: block;
                    margin-left: 28px;
                    font-size: 13px;
                    color: #646970;
                    margin-top: 4px;
                }
                .submit-btn {
                    background: #2271b1;
                    color: white;
                    border: none;
                    padding: 12px 30px;
                    font-size: 16px;
                    font-weight: 600;
                    border-radius: 4px;
                    cursor: pointer;
                    transition: background 0.2s;
                }
                .submit-btn:hover {
                    background: #135e96;
                }
                .warning {
                    background: #fcf9e8;
                    border-left: 4px solid #dba617;
                    padding: 12px;
                    margin: 20px 0;
                }
                .info {
                    background: #e5f5fa;
                    border-left: 4px solid #2271b1;
                    padding: 12px;
                    margin: 20px 0;
                    font-size: 14px;
                }
            </style>
        </head>
        <body>
            <div class="container">
                <h1>🔄 Bissi Content Importer</h1>
                
                <div class="stats">
                    <h3>📊 Current Status</h3>
                    <div class="stat-item">
                        <span class="stat-label">Rows in bissi_content table:</span>
                        <span class="stat-value"><?php echo number_format($db_count); ?></span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">Existing 'bissi' posts:</span>
                        <span class="stat-value"><?php echo number_format($total_posts); ?></span>
                    </div>
                </div>
                
                <div class="info">
                    <strong>ℹ️ What this importer does:</strong>
                    <ul style="margin: 8px 0; padding-left: 20px;">
                        <li>Imports data from bissi_content table to WordPress posts</li>
                        <li>Uses the 'id' column as primary key (stored in postmeta)</li>
                        <li>Creates hierarchical categories: Cuadro → Concepto → Subconcepto</li>
                        <li>Creates country tags (taxonomy: paises)</li>
                        <li>Maps all database fields to ACF custom fields</li>
                    </ul>
                </div>
                
                <form method="POST" action="">
                    <input type="hidden" name="run_import" value="1">
                    
                    <div class="form-group">
                        <label>⚙️ Import Behavior:</label>
                        
                        <label class="radio-option">
                            <input type="radio" name="behavior" value="skip" checked>
                            <strong>Skip existing posts</strong>
                            <span class="radio-description">
                                Only create new posts. If a post with the same ID already exists, it will be skipped.
                                Recommended for initial import or adding new content.
                            </span>
                        </label>
                        
                        <label class="radio-option">
                            <input type="radio" name="behavior" value="update">
                            <strong>Update existing posts</strong>
                            <span class="radio-description">
                                Update existing posts and create new ones. Posts are matched by their ID field.
                                Use this to sync changes from the database.
                            </span>
                        </label>
                    </div>
                    
                    <div class="form-group">
                        <label for="batch_size">📦 Batch Size:</label>
                        <select name="batch_size" id="batch_size" style="width: 100%; padding: 10px; border: 1px solid #8c8f94; border-radius: 4px; font-size: 14px;">
                            <option value="10" selected>10 posts per run</option>
                            <option value="100">100 posts per run</option>
                            <option value="1000">1,000 posts per run</option>
                            <option value="2000">2,000 posts per run</option>
                            <option value="all">All posts (<?php echo number_format($db_count); ?> rows)</option>
                        </select>
                        <p style="margin: 8px 0 0 0; font-size: 13px; color: #646970;">
                            For large datasets, use smaller batches to avoid timeouts. Run multiple times to process all rows.
                        </p>
                    </div>
                    
                    <div class="warning">
                        <strong>⚠️ Important:</strong> Make sure you have a backup of your database before running this import!
                    </div>
                    
                    <button type="submit" class="submit-btn">▶️ Start Import</button>
                </form>
            </div>
        </body>
        </html>
        <?php
    }
    
    /**
     * Get table name (with or without prefix)
     */
    private function getTableName() {
        $table_name = $this->db->prefix . 'bissi_content';
        
        if (!$this->db->get_var("SHOW TABLES LIKE '$table_name'")) {
            $table_name = 'bissi_content';
        }
        
        return $table_name;
    }
    
    /**
     * Main import function
     */
    public function import($update_existing = false, $batch_size = null) {
        $this->update_existing = $update_existing;
        $this->batch_size = $batch_size;
        
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>Import Progress</title>
            <style>
                body {
                    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif;
                    max-width: 1000px;
                    margin: 30px auto;
                    padding: 20px;
                    background: #f0f0f1;
                }
                .container {
                    background: white;
                    padding: 30px;
                    border-radius: 8px;
                    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
                }
                h1 { color: #1d2327; margin-top: 0; }
                .progress {
                    background: #f6f7f7;
                    padding: 15px;
                    margin: 15px 0;
                    border-radius: 4px;
                    font-family: 'Courier New', monospace;
                    font-size: 13px;
                    max-height: 400px;
                    overflow-y: auto;
                }
                .success { color: #00a32a; }
                .error { color: #d63638; }
                .warning { color: #dba617; }
                .info { color: #2271b1; }
                .results {
                    background: #f6f7f7;
                    padding: 20px;
                    margin: 20px 0;
                    border-radius: 4px;
                }
                .result-grid {
                    display: grid;
                    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                    gap: 15px;
                    margin-top: 15px;
                }
                .result-item {
                    background: white;
                    padding: 15px;
                    border-radius: 4px;
                    text-align: center;
                }
                .result-number {
                    font-size: 32px;
                    font-weight: 700;
                    color: #2271b1;
                }
                .result-label {
                    font-size: 13px;
                    color: #646970;
                    margin-top: 5px;
                }
                .issues-section {
                    margin-top: 20px;
                }
                table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-top: 10px;
                }
                th, td {
                    padding: 10px;
                    text-align: left;
                    border-bottom: 1px solid #dcdcde;
                }
                th {
                    background: #f6f7f7;
                    font-weight: 600;
                }
            </style>
        </head>
        <body>
            <div class="container">
                <h1>🔄 Import Progress</h1>
                <div class="progress">
        <?php
        
        flush();
        
        // Check taxonomies first
        $this->checkTaxonomies();
        
        // Step 1: Count rows
        $this->countRows();
        
        // Step 2: Fetch all rows
        $rows = $this->fetchRows();
        
        // Step 3: Process each row (with batch limit)
        $processed = 0;
        foreach ($rows as $row) {
            // Check batch limit
            if ($this->batch_size && $processed >= $this->batch_size) {
                echo "<span class='warning'>⏸️  Batch limit reached ({$this->batch_size} posts). Run again to continue.</span>\n";
                break;
            }
            
            $this->processRow($row);
            $processed++;
            $this->results['posts_processed'] = $processed;
            flush();
        }
        
        echo "</div>\n";
        
        // Step 4: Display results
        $this->displayResults();
        
        echo "</div></body></html>";
    }
    
    /**
     * Check if required taxonomies exist
     */
    private function checkTaxonomies() {
        echo "<span class='info'>🔍 Checking taxonomies...</span>\n";
        
        $paises_exists = taxonomy_exists('paises');
        $categorias_exists = taxonomy_exists('categorias');
        
        if ($paises_exists) {
            echo "<span class='success'>✓ Taxonomy 'paises' found</span>\n";
        } else {
            echo "<span class='error'>✗ Taxonomy 'paises' NOT FOUND - tags will not be created!</span>\n";
            echo "<span class='warning'>  Please register the 'paises' taxonomy first.</span>\n";
        }
        
        if ($categorias_exists) {
            echo "<span class='success'>✓ Taxonomy 'categorias' found</span>\n";
        } else {
            echo "<span class='error'>✗ Taxonomy 'categorias' NOT FOUND - categories will not be created!</span>\n";
            echo "<span class='warning'>  Please register the 'categorias' taxonomy first.</span>\n";
        }
        
        echo "\n";
        
        if (!$paises_exists || !$categorias_exists) {
            echo "<span class='warning'>⚠️  Add this code to your theme's functions.php:</span>\n";
            echo "<span class='info'>\n";
            echo "function register_bissi_taxonomies() {\n";
            echo "    register_taxonomy('paises', 'bissi', [\n";
            echo "        'hierarchical' => false,\n";
            echo "        'label' => 'Países',\n";
            echo "        'show_ui' => true,\n";
            echo "        'show_admin_column' => true,\n";
            echo "    ]);\n";
            echo "    register_taxonomy('categorias', 'bissi', [\n";
            echo "        'hierarchical' => true,\n";
            echo "        'label' => 'Categorías',\n";
            echo "        'show_ui' => true,\n";
            echo "        'show_admin_column' => true,\n";
            echo "    ]);\n";
            echo "}\n";
            echo "add_action('init', 'register_bissi_taxonomies');\n";
            echo "</span>\n\n";
        }
    }
    
    /**
     * Count total rows
     */
    private function countRows() {
        $table_name = $this->getTableName();
        $count = $this->db->get_var("SELECT COUNT(*) FROM $table_name");
        $this->results['total_rows'] = (int)$count;
        
        echo "<span class='info'>📊 Found {$count} rows in bissi_content table</span>\n";
        echo "<span class='info'>⚙️  Mode: " . ($this->update_existing ? "Update existing" : "Skip existing") . "</span>\n";
        
        if ($this->batch_size) {
            echo "<span class='info'>📦 Batch size: {$this->batch_size} posts per run</span>\n";
        } else {
            echo "<span class='info'>📦 Batch size: All posts ({$count} rows)</span>\n";
        }
        
        echo "<span class='info'>🚀 Starting import...</span>\n\n";
    }
    
    /**
     * Fetch all rows
     */
    private function fetchRows() {
        $table_name = $this->getTableName();
        $rows = $this->db->get_results("SELECT * FROM $table_name ORDER BY `id`", ARRAY_A);
        return $rows ?: [];
    }
    
    /**
     * Process a single row
     */
    private function processRow($row) {
        $id = $row['id'] ?? null;
        
        if (!$id) {
            $this->results['errors'][] = [
                'row' => 'Unknown',
                'error' => 'Missing ID column'
            ];
            echo "<span class='error'>✗ Row without ID - skipped</span>\n";
            return;
        }
        
        // Validate row
        $validation = $this->validateRow($row, $id);
        if (!$validation['valid']) {
            $this->results['missing_data'][] = [
                'id' => $id,
                'issues' => $validation['issues']
            ];
            echo "<span class='warning'>⚠ ID {$id}: Missing data - " . implode(', ', $validation['issues']) . "</span>\n";
            return;
        }
        
        // Check if post exists
        $existing_post_id = $this->findPostByBissiId($id);
        
        if ($existing_post_id) {
            if ($this->update_existing) {
                // Update existing post
                if ($this->updatePost($existing_post_id, $row)) {
                    $this->results['posts_updated']++;
                    echo "<span class='success'>✓ Updated post #{$existing_post_id} (Bissi ID: {$id})</span>\n";
                }
            } else {
                // Skip existing post
                $this->results['posts_skipped']++;
                echo "<span class='info'>→ Skipped existing post (Bissi ID: {$id})</span>\n";
            }
        } else {
            // Create new post
            $post_id = $this->createPost($row);
            if ($post_id) {
                $this->results['posts_created']++;
                echo "<span class='success'>✓ Created post #{$post_id} (Bissi ID: {$id})</span>\n";
            }
        }
    }
    
    /**
     * Find post by bissi_id meta
     */
    private function findPostByBissiId($bissi_id) {
        $posts = get_posts([
            'post_type' => 'bissi',
            'posts_per_page' => 1,
            'post_status' => 'any',
            'meta_query' => [
                [
                    'key' => 'bissi_id',
                    'value' => $bissi_id,
                    'compare' => '='
                ]
            ]
        ]);
        
        return !empty($posts) ? $posts[0]->ID : null;
    }
    
    /**
     * Validate row
     */
    private function validateRow($row, $id) {
        $issues = [];
        
        if (empty($row['PAIS'])) $issues[] = 'Missing PAIS';
        if (empty($row['CUADRO'])) $issues[] = 'Missing CUADRO';
        if (empty($row['CONCEPTO'])) $issues[] = 'Missing CONCEPTO';
        if (empty($row['SUBCONCEPTO'])) $issues[] = 'Missing SUBCONCEPTO';
        if (empty($row['CONTENIDO'])) $issues[] = 'Missing CONTENIDO';
        
        return [
            'valid' => empty($issues),
            'issues' => $issues
        ];
    }
    
    /**
     * Generate post title
     */
    private function generateTitle($row) {
        $parts = array_filter([
            $row['PAIS'] ?? '',
            $row['CUADRO'] ?? '',
            $row['CONCEPTO'] ?? '',
            $row['SUBCONCEPTO'] ?? ''
        ]);
        
        return implode(' - ', $parts);
    }
    
    /**
     * Create new post
     */
    private function createPost($row) {
        $title = $this->generateTitle($row);
        
        $post_data = [
            'post_title'    => $title,
            'post_type'     => 'bissi',
            'post_status'   => 'publish',
            'post_content'  => $row['CONTENIDO'],
        ];
        
        $post_id = wp_insert_post($post_data, true);
        
        if (is_wp_error($post_id)) {
            $this->results['errors'][] = [
                'row' => $row['id'],
                'error' => $post_id->get_error_message()
            ];
            echo "<span class='error'>✗ Error: " . $post_id->get_error_message() . "</span>\n";
            return false;
        }
        
        // Save bissi_id as postmeta
        update_post_meta($post_id, 'bissi_id', $row['id']);
        
        // Update ACF fields
        $this->updateACFFields($post_id, $row);
        
        // Add taxonomies
        //$this->addTaxonomies($post_id, $row);
        
        return $post_id;
    }
    
    /**
     * Update existing post
     */
    private function updatePost($post_id, $row) {
        $title = $this->generateTitle($row);
        
        $post_data = [
            'ID'            => $post_id,
            'post_title'    => $title,
        ];
        
        $result = wp_update_post($post_data, true);
        
        if (is_wp_error($result)) {
            $this->results['errors'][] = [
                'row' => $row['id'],
                'error' => $result->get_error_message()
            ];
            echo "<span class='error'>✗ Error: " . $result->get_error_message() . "</span>\n";
            return false;
        }
        
        // Update bissi_id (should already exist, but ensure it's correct)
        update_post_meta($post_id, 'bissi_id', $row['id']);
        
        // Update ACF fields
        $this->updateACFFields($post_id, $row);
        
        // Update taxonomies
        $this->addTaxonomies($post_id, $row);
        
        return $post_id;
    }
    
    /**
     * Update ACF fields
     */
    private function updateACFFields($post_id, $row) {
        $field_mapping = [
            'PAIS' => 'pais',
            'CUADRO' => 'categoria',
            'CONCEPTO' => 'concepto',
            'SUBCONCEPTO' => 'subconcepto',
            'CONTENIDO' => 'contenido'
        ];
        
        foreach ($field_mapping as $db_col => $acf_field) {
            $value = $row[$db_col] ?? '';
            //$value_fixed = $this->fixEncoding($value);
            //echo $value . ' - ' . $value_fixed . '<br>';
            //update_field($acf_field, $value_fixed, $post_id);
            update_field($acf_field, $value, $post_id);
        }
        
        update_field('notas', '', $post_id);
    }
    
    /**
     * Add taxonomies (tags and hierarchical categories)
     */
    private function addTaxonomies($post_id, $row) {
        // Add country tag (paises taxonomy)
        if (!empty($row['PAIS']) && taxonomy_exists('paises')) {
            $this->addCountryTag($post_id, $row['PAIS']);
        }
        
        // Add hierarchical category (categorias taxonomy)
        if (!empty($row['CUADRO']) && !empty($row['CONCEPTO']) && !empty($row['SUBCONCEPTO']) && taxonomy_exists('categorias')) {
            $this->addHierarchicalCategory($post_id, $row['CUADRO'], $row['CONCEPTO'], $row['SUBCONCEPTO']);
        }
    }
    
    /**
     * Add country tag
     */
    private function addCountryTag($post_id, $country) {
        $country = $this->fixEncoding($country);
        
        // Check cache
        if (!isset($this->tag_cache[$country])) {
            $term = term_exists($country, 'paises');
            
            if (!$term) {
                $term = wp_insert_term($country, 'paises');
                if (!is_wp_error($term)) {
                    $this->results['tags_created']++;
                }
            }
            
            $this->tag_cache[$country] = is_array($term) ? $term['term_id'] : $term;
        }
        
        if ($this->tag_cache[$country] && !is_wp_error($this->tag_cache[$country])) {
            wp_set_object_terms($post_id, [(int)$this->tag_cache[$country]], 'paises', false);
        }
    }
    
    /**
     * Add hierarchical category (Cuadro > Concepto > Subconcepto)
     */
    private function addHierarchicalCategory($post_id, $cuadro, $concepto, $subconcepto) {
        $cuadro = $this->fixEncoding($cuadro);
        $concepto = $this->fixEncoding($concepto);
        $subconcepto = $this->fixEncoding($subconcepto);
        
        // Level 1: Cuadro (root)
        $cuadro_id = $this->getOrCreateCategory($cuadro, 0);
        
        // Level 2: Concepto (child of Cuadro)
        $concepto_id = $this->getOrCreateCategory($concepto, $cuadro_id);
        
        // Level 3: Subconcepto (child of Concepto)
        $subconcepto_id = $this->getOrCreateCategory($subconcepto, $concepto_id);
        
        // Assign all three categories to the post
        $term_ids = array_filter([$cuadro_id, $concepto_id, $subconcepto_id]);
        if (!empty($term_ids)) {
            wp_set_object_terms($post_id, $term_ids, 'categorias', false);
        }
    }
    
    /**
     * Get or create category
     */
    private function getOrCreateCategory($name, $parent_id) {
        $cache_key = $name . '_' . $parent_id;
        
        // Check cache
        if (isset($this->category_cache[$cache_key])) {
            return $this->category_cache[$cache_key];
        }
        
        // Check if term exists with this parent
        $term = get_term_by('name', $name, 'categorias');
        
        if ($term && $term->parent == $parent_id) {
            $this->category_cache[$cache_key] = $term->term_id;
            return $term->term_id;
        }
        
        // Create new term
        $args = ['parent' => $parent_id];
        $result = wp_insert_term($name, 'categorias', $args);
        
        if (is_wp_error($result)) {
            // Term might exist, try to find it
            $term = get_term_by('name', $name, 'categorias');
            if ($term) {
                // Update parent if needed
                if ($term->parent != $parent_id) {
                    wp_update_term($term->term_id, 'categorias', ['parent' => $parent_id]);
                }
                $this->category_cache[$cache_key] = $term->term_id;
                return $term->term_id;
            }
            return null;
        }
        
        $this->results['categories_created']++;
        $this->category_cache[$cache_key] = $result['term_id'];
        return $result['term_id'];
    }
    
    /**
     * Fix encoding issues
     */
    private function fixEncoding($text) {
        if (empty($text)) return $text;
        
        if (mb_check_encoding($text, 'UTF-8')) {
            $decoded = mb_convert_encoding($text, 'ISO-8859-15', 'UTF-8');
            
            if (mb_check_encoding($decoded, 'ISO-8859-1')) {
                return $decoded;
            }
        }
        
        return $text;
    }
    
    /**
     * Display results
     */
    private function displayResults() {
        ?>
        <div class="results">
            <h2>📊 Import Results</h2>
            
            <div class="result-grid">
                <div class="result-item">
                    <div class="result-number"><?php echo number_format($this->results['total_rows']); ?></div>
                    <div class="result-label">Total Rows</div>
                </div>
                <div class="result-item">
                    <div class="result-number" style="color: #2271b1;"><?php echo number_format($this->results['posts_processed']); ?></div>
                    <div class="result-label">Posts Processed</div>
                </div>
                <div class="result-item">
                    <div class="result-number" style="color: #00a32a;"><?php echo number_format($this->results['posts_created']); ?></div>
                    <div class="result-label">Posts Created</div>
                </div>
                <div class="result-item">
                    <div class="result-number" style="color: #2271b1;"><?php echo number_format($this->results['posts_updated']); ?></div>
                    <div class="result-label">Posts Updated</div>
                </div>
                <div class="result-item">
                    <div class="result-number" style="color: #dba617;"><?php echo number_format($this->results['posts_skipped']); ?></div>
                    <div class="result-label">Posts Skipped</div>
                </div>
                <div class="result-item">
                    <div class="result-number" style="color: #00a32a;"><?php echo number_format($this->results['categories_created']); ?></div>
                    <div class="result-label">Categories Created</div>
                </div>
                <div class="result-item">
                    <div class="result-number" style="color: #00a32a;"><?php echo number_format($this->results['tags_created']); ?></div>
                    <div class="result-label">Tags Created</div>
                </div>
            </div>
            
            <?php 
            $remaining = $this->results['total_rows'] - $this->results['posts_processed'];
            if ($this->batch_size && $remaining > 0): 
            ?>
            <div class="info" style="margin-top: 20px;">
                <strong>ℹ️ Batch Processing:</strong> 
                <?php echo number_format($remaining); ?> rows remaining. 
                <a href="<?php echo $_SERVER['PHP_SELF']; ?>" style="color: #2271b1; font-weight: 600;">Run import again</a> to continue processing.
            </div>
            <?php endif; ?>
            
            <?php if (!empty($this->results['missing_data'])): ?>
            <div class="issues-section">
                <h3 style="color: #dba617;">⚠️ Rows with Missing Data (<?php echo count($this->results['missing_data']); ?>)</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Bissi ID</th>
                            <th>Issues</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($this->results['missing_data'] as $item): ?>
                        <tr>
                            <td><?php echo esc_html($item['id']); ?></td>
                            <td><?php echo esc_html(implode(', ', $item['issues'])); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
            
            <?php if (!empty($this->results['errors'])): ?>
            <div class="issues-section">
                <h3 style="color: #d63638;">❌ Errors (<?php echo count($this->results['errors']); ?>)</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Row ID</th>
                            <th>Error Message</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($this->results['errors'] as $error): ?>
                        <tr>
                            <td><?php echo esc_html($error['row']); ?></td>
                            <td><?php echo esc_html($error['error']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
            
            <div style="margin-top: 30px; padding-top: 20px; border-top: 2px solid #dcdcde;">
                <p style="color: #00a32a; font-weight: 600; font-size: 16px;">✅ Import completed successfully!</p>
                <a href="<?php echo admin_url('edit.php?post_type=bissi'); ?>" style="display: inline-block; margin-top: 10px; padding: 10px 20px; background: #2271b1; color: white; text-decoration: none; border-radius: 4px;">View Bissi Posts</a>
            </div>
        </div>
        <?php
    }
}

// Handle form submission
if (isset($_POST['run_import'])) {
    $update_existing = ($_POST['behavior'] === 'update');
    $batch_size = $_POST['batch_size'] === 'all' ? null : (int)$_POST['batch_size'];
    
    $importer = new BissiImporter();
    $importer->import($update_existing, $batch_size);
} else {
    $importer = new BissiImporter();
    $importer->showForm();
}