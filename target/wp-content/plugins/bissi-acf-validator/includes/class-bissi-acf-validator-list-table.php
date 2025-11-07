<?php
/**
 * List Table class for Bissi ACF Validator
 *
 * @package Bissi_ACF_Validator
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

if (!class_exists('WP_List_Table')) {
    require_once ABSPATH . 'wp-admin/includes/class-wp-list-table.php';
}

class Bissi_ACF_Validator_List_Table extends WP_List_Table
{
    /**
     * Bissi custom post types
     */
    private array $post_types = [
        'organizacion',
        'financiacion',
        'asistencia_sanitaria',
        'vejez',
        'prest_enfermedad',
        'prest_desempleo',
        'acc_lab_enf_prof',
        'prest_familiares',
        'prest_matern_patern',
        'invalidez',
        'muerte_superviv',
        'regimen_autonomos',
        'prest_sociales_nc',
        'pensiones_compl',
        'prest_maternidad',
        'prest_soc_no_contri',
    ];

    /**
     * Constructor
     */
    public function __construct()
    {
        parent::__construct([
            'singular' => __('Post', 'bissi-acf-validator'),
            'plural' => __('Posts', 'bissi-acf-validator'),
            'ajax' => false,
        ]);
    }

    /**
     * Get columns
     *
     * @return array
     */
    public function get_columns(): array
    {
        $columns = [
            'title' => __('Title', 'bissi-acf-validator'),
            'date' => __('Date', 'bissi-acf-validator'),
            'status' => __('Status', 'bissi-acf-validator'),
            'missing_fields' => __('Missing Fields', 'bissi-acf-validator'),
        ];

        return $columns;
    }

    /**
     * Get primary column name
     *
     * @return string
     */
    protected function get_primary_column_name(): string
    {
        return 'title';
    }

    /**
     * Get sortable columns
     *
     * @return array
     */
    protected function get_sortable_columns(): array
    {
        return [
            'title' => ['title', false],
            'date' => ['date', true],
            'status' => ['status', false],
        ];
    }

    /**
     * Column: Title
     *
     * @param object $item Post object
     * @return string
     */
    protected function column_title($item): string
    {
        $title = $item->post_title ?: __('(no title)', 'bissi-acf-validator');
        $edit_link = get_edit_post_link($item->ID);
        $view_link = get_permalink($item->ID);

        $title_html = sprintf(
            '<strong><a class="row-title" href="%s" aria-label="%s">%s</a></strong>',
            esc_url($edit_link),
            esc_attr(sprintf(__('Edit "%s"', 'bissi-acf-validator'), $title)),
            esc_html($title)
        );

        // Build row actions
        $actions = [];
        $actions['edit'] = sprintf(
            '<a href="%s">%s</a>',
            esc_url($edit_link),
            esc_html__('Edit', 'bissi-acf-validator')
        );

        if ($item->post_status === 'publish') {
            $actions['view'] = sprintf(
                '<a href="%s" target="_blank">%s</a>',
                esc_url($view_link),
                esc_html__('View', 'bissi-acf-validator')
            );
        }

        $actions_html = $this->row_actions($actions);

        return $title_html . $actions_html;
    }

    /**
     * Column: Date
     *
     * @param object $item Post object
     * @return string
     */
    protected function column_date($item): string
    {
        $date = mysql2date(__('Y/m/d g:i:s a', 'bissi-acf-validator'), $item->post_date);
        return esc_html($date);
    }

    /**
     * Column: Status
     *
     * @param object $item Post object
     * @return string
     */
    protected function column_status($item): string
    {
        // Check if this is a Revisionary revision
        $is_revision = false;
        $revision_status = '';
        
        if (function_exists('rvy_in_revision_workflow')) {
            $revision_status = rvy_in_revision_workflow($item);
            $is_revision = !empty($revision_status);
        }

        if ($is_revision && !empty($item->post_mime_type)) {
            // Use post_mime_type for revision status
            $status_obj = get_post_status_object($item->post_mime_type);
            $status_label = $status_obj ? $status_obj->label : $item->post_mime_type;
            
            $revision_colors = [
                'draft-revision' => '#999',
                'pending-revision' => '#f0b849',
                'future-revision' => '#f0b849',
                'revision-deferred' => '#ff9800',
                'revision-needs-work' => '#dc3232',
                'revision-rejected' => '#dc3232',
            ];
            
            $color = $revision_colors[$item->post_mime_type] ?? '#999';
        } else {
            // Regular post status
            $status = get_post_status_object($item->post_status);
            $status_label = $status ? $status->label : $item->post_status;
            
            $status_colors = [
                'publish' => '#46b450',
                'draft' => '#999',
                'pending' => '#f0b849',
                'private' => '#555',
                'trash' => '#dc3232',
            ];
            
            $color = $status_colors[$item->post_status] ?? '#999';
        }

        return sprintf(
            '<span style="color: %s; font-weight: 600;">%s</span>',
            esc_attr($color),
            esc_html($status_label)
        );
    }

    /**
     * Column: Missing Fields
     *
     * @param object $item Post object
     * @return string
     */
    protected function column_missing_fields($item): string
    {
        $missing_fields = Bissi_ACF_Validator_Admin::get_missing_fields($item->ID, $item->post_type);

        if (empty($missing_fields)) {
            return '<span style="color: #46b450;">' . esc_html__('All fields filled', 'bissi-acf-validator') . '</span>';
        }

        $count = count($missing_fields);
        $fields_list = implode(', ', array_map('esc_html', $missing_fields));

        return sprintf(
            '<span style="color: #dc3232; font-weight: 600;">%d</span> - %s',
            $count,
            esc_html($fields_list)
        );
    }


    /**
     * Default column handler
     *
     * @param object $item Post object
     * @param string $column_name Column name
     * @return string
     */
    protected function column_default($item, $column_name): string
    {
        return '—';
    }

    /**
     * Prepare items
     */
    public function prepare_items(): void
    {
        // CRITICAL: Must set _column_headers manually for WP_List_Table to work correctly
        // This property requires a 4-value array:
        // 1. Columns array (from get_columns())
        // 2. Hidden columns array
        // 3. Sortable columns array (from get_sortable_columns())
        // 4. Primary column name (for row actions)
        $this->_column_headers = [
            $this->get_columns(),           // columns
            [],                             // hidden columns
            $this->get_sortable_columns(),  // sortable columns
            $this->get_primary_column_name(), // primary column
        ];

        $per_page = $this->get_items_per_page('bissi_acf_validator_per_page', 20);
        $current_page = $this->get_pagenum();
        $offset = ($current_page - 1) * $per_page;

        // Get status filter
        $status_filter = $_GET['post_status'] ?? '';

        // Get search query
        $search_query = $_GET['s'] ?? '';

        // Build query args - fetch all posts first (no pagination yet)
        $args = [
            'post_type' => $this->post_types,
            'posts_per_page' => -1, // Get all posts
            'post_status' => $this->get_all_post_statuses(),
            'orderby' => $this->get_orderby(),
            'order' => $this->get_order(),
        ];

        // Check if status filter is a revision status
        $is_revision_status_filter = false;
        if (!empty($status_filter) && function_exists('rvy_is_revision_status')) {
            $is_revision_status_filter = rvy_is_revision_status($status_filter);
        }

        // Get regular posts (exclude revisions if filtering by revision status)
        if (!$is_revision_status_filter) {
            // Apply status filter for regular posts
            if (!empty($status_filter)) {
                $args['post_status'] = $status_filter;
            }

            // Apply search
            if (!empty($search_query)) {
                $args['s'] = $search_query;
            }

            // Get all posts matching filters (includes regular posts)
            $query = new WP_Query($args);
            $all_posts = $query->posts;
        } else {
            // If filtering by revision status, don't include regular posts
            $all_posts = [];
        }

        // Get Revisionary revisions if plugin is active
        $revision_posts = $this->get_revisionary_revisions($args, $status_filter, $search_query);
        if (!empty($revision_posts)) {
            $all_posts = array_merge($all_posts, $revision_posts);
        }

        // Filter posts that have missing ACF fields
        $posts_with_missing_fields = [];
        foreach ($all_posts as $post) {
            $missing_fields = Bissi_ACF_Validator_Admin::get_missing_fields($post->ID, $post->post_type);
            if (!empty($missing_fields)) {
                $posts_with_missing_fields[] = $post;
            }
        }

        // Sort filtered results (WP_Query sorting may not be preserved after filtering)
        usort($posts_with_missing_fields, function ($a, $b) {
            $orderby = $this->get_orderby();
            $order = $this->get_order();

            $compare_value = 0;
            switch ($orderby) {
                case 'title':
                    $compare_value = strcasecmp($a->post_title, $b->post_title);
                    break;
                case 'date':
                    $compare_value = strtotime($a->post_date) - strtotime($b->post_date);
                    break;
                case 'status':
                    // For revisions, use post_mime_type; for regular posts, use post_status
                    $status_a = '';
                    $status_b = '';
                    
                    if (function_exists('rvy_in_revision_workflow')) {
                        $rev_a = rvy_in_revision_workflow($a);
                        $rev_b = rvy_in_revision_workflow($b);
                        
                        $status_a = !empty($rev_a) && !empty($a->post_mime_type) ? $a->post_mime_type : $a->post_status;
                        $status_b = !empty($rev_b) && !empty($b->post_mime_type) ? $b->post_mime_type : $b->post_status;
                    } else {
                        $status_a = $a->post_status;
                        $status_b = $b->post_status;
                    }
                    
                    $compare_value = strcmp($status_a, $status_b);
                    break;
            }

            return $order === 'ASC' ? $compare_value : -$compare_value;
        });

        // Calculate pagination
        $total_items = count($posts_with_missing_fields);
        $this->set_pagination_args([
            'total_items' => $total_items,
            'per_page' => $per_page,
            'total_pages' => ceil($total_items / $per_page),
        ]);

        // Slice for current page
        $this->items = array_slice($posts_with_missing_fields, $offset, $per_page);
    }

    /**
     * Get all post statuses including custom ones and Revisionary revision statuses
     *
     * @return array
     */
    private function get_all_post_statuses(): array
    {
        $statuses = get_post_stati(['show_in_admin_status_list' => true], 'names');
        $statuses = array_values($statuses);

        // Add Revisionary revision statuses if plugin is active
        if (function_exists('rvy_revision_statuses')) {
            $revision_statuses = rvy_revision_statuses();
            foreach ($revision_statuses as $rev_status) {
                // Only add if not already present and register status object if needed
                if (!in_array($rev_status, $statuses, true)) {
                    // Register status object for Revisionary statuses if not already registered
                    if (!get_post_status_object($rev_status)) {
                        $this->register_revisionary_status($rev_status);
                    }
                    $statuses[] = $rev_status;
                }
            }

            // Also add extended revision statuses if available (Pro version)
            $extended_statuses = apply_filters('rvy_revision_statuses', []);
            foreach ($extended_statuses as $ext_status) {
                if (!in_array($ext_status, $statuses, true)) {
                    if (!get_post_status_object($ext_status)) {
                        $this->register_revisionary_status($ext_status);
                    }
                    $statuses[] = $ext_status;
                }
            }
        }

        return $statuses;
    }

    /**
     * Register Revisionary revision status object
     *
     * @param string $status Status slug
     */
    private function register_revisionary_status(string $status): void
    {
        $labels = [
            'draft-revision' => __('Draft Revision', 'bissi-acf-validator'),
            'pending-revision' => __('Pending Revision', 'bissi-acf-validator'),
            'future-revision' => __('Future Revision', 'bissi-acf-validator'),
            'revision-deferred' => __('Revision Deferred', 'bissi-acf-validator'),
            'revision-needs-work' => __('Revision Needs Work', 'bissi-acf-validator'),
            'revision-rejected' => __('Revision Rejected', 'bissi-acf-validator'),
        ];

        $label = $labels[$status] ?? ucwords(str_replace('-', ' ', $status));

        register_post_status($status, [
            'label' => $label,
            'public' => false,
            'exclude_from_search' => true,
            'show_in_admin_all_list' => false,
            'show_in_admin_status_list' => true,
        ]);
    }

    /**
     * Get Revisionary revision posts
     *
     * @param array $args Base query args
     * @param string $status_filter Status filter from request
     * @param string $search_query Search query from request
     * @return array Array of post objects
     */
    private function get_revisionary_revisions(array $args, string $status_filter, string $search_query): array
    {
        global $wpdb;

        if (!function_exists('rvy_revision_statuses')) {
            return [];
        }

        $revision_statuses = rvy_revision_statuses();
        
        // Also check for extended revision statuses (Pro version)
        $extended_statuses = apply_filters('rvy_revision_statuses', []);
        if (is_array($extended_statuses) && !empty($extended_statuses)) {
            $revision_statuses = array_merge($revision_statuses, $extended_statuses);
        }

        if (empty($revision_statuses)) {
            return [];
        }

        // Build WHERE clauses
        $where_clauses = [];
        
        // Post type filter
        $post_types_placeholders = implode(',', array_fill(0, count($this->post_types), '%s'));
        $where_clauses[] = $wpdb->prepare("post_type IN ($post_types_placeholders)", ...$this->post_types);
        
        // Post mime type filter (Revisionary uses post_mime_type to identify revisions)
        $mime_types_placeholders = implode(',', array_fill(0, count($revision_statuses), '%s'));
        $where_clauses[] = $wpdb->prepare("post_mime_type IN ($mime_types_placeholders)", ...$revision_statuses);
        
        // Status filter (revisions use post_status = 'draft' or 'pending', but we filter by mime_type)
        // If status filter is a revision status, only get that type
        // Otherwise, if no filter or filter is not a revision status, get all revision statuses
        if (!empty($status_filter)) {
            if (in_array($status_filter, $revision_statuses, true)) {
                $where_clauses[] = $wpdb->prepare("post_mime_type = %s", $status_filter);
            } else {
                // If filter is a regular status, don't get any revisions (handled in main query)
                return [];
            }
        }
        
        // Exclude trash
        $where_clauses[] = "post_status != 'trash'";

        // Search filter
        if (!empty($search_query)) {
            $search_like = '%' . $wpdb->esc_like($search_query) . '%';
            $where_clauses[] = $wpdb->prepare("(post_title LIKE %s OR post_content LIKE %s)", $search_like, $search_like);
        }

        $where_sql = implode(' AND ', $where_clauses);

        // Order by
        $orderby = $this->get_orderby();
        $order = $this->get_order();
        
        $orderby_sql = '';
        switch ($orderby) {
            case 'title':
                $orderby_sql = "ORDER BY post_title " . ($order === 'ASC' ? 'ASC' : 'DESC');
                break;
            case 'status':
                $orderby_sql = "ORDER BY post_mime_type " . ($order === 'ASC' ? 'ASC' : 'DESC');
                break;
            case 'date':
            default:
                $orderby_sql = "ORDER BY post_date " . ($order === 'ASC' ? 'ASC' : 'DESC');
                break;
        }

        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        $revision_ids = $wpdb->get_col("SELECT ID FROM $wpdb->posts WHERE $where_sql $orderby_sql");

        if (empty($revision_ids)) {
            return [];
        }

        // Get full post objects
        $revision_posts = [];
        foreach ($revision_ids as $revision_id) {
            $post = get_post($revision_id);
            if ($post) {
                $revision_posts[] = $post;
            }
        }

        return $revision_posts;
    }

    /**
     * Get orderby value
     *
     * @return string
     */
    private function get_orderby(): string
    {
        $orderby = $_GET['orderby'] ?? 'date';
        $allowed = ['title', 'date', 'status'];
        return in_array($orderby, $allowed, true) ? $orderby : 'date';
    }

    /**
     * Get order value
     *
     * @return string
     */
    private function get_order(): string
    {
        $order = $_GET['order'] ?? 'DESC';
        return strtoupper($order) === 'ASC' ? 'ASC' : 'DESC';
    }

    /**
     * Display status filter dropdown
     */
    protected function extra_tablenav($which): void
    {
        if ($which !== 'top') {
            return;
        }

        $current_status = $_GET['post_status'] ?? '';
        $statuses = $this->get_all_post_statuses();

        ?>
        <div class="alignleft actions">
            <label for="filter-by-status" class="screen-reader-text">
                <?php echo esc_html__('Filter by status', 'bissi-acf-validator'); ?>
            </label>
            <select name="post_status" id="filter-by-status">
                <option value=""><?php echo esc_html__('All statuses', 'bissi-acf-validator'); ?></option>
                <?php
                foreach ($statuses as $status) {
                    $status_obj = get_post_status_object($status);
                    $label = $status_obj ? $status_obj->label : $status;
                    printf(
                        '<option value="%s"%s>%s</option>',
                        esc_attr($status),
                        selected($current_status, $status, false),
                        esc_html($label)
                    );
                }
                ?>
            </select>
            <?php submit_button(__('Filter', 'bissi-acf-validator'), '', 'filter_action', false, ['id' => 'post-query-submit']); ?>
        </div>
        <?php
    }

    /**
     * Message to be displayed when there are no items
     */
    public function no_items(): void
    {
        echo esc_html__('No posts found with missing ACF fields.', 'bissi-acf-validator');
    }
}

