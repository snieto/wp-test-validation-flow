<?php
/**
 * Admin class for Bissi ACF Validator
 *
 * @package Bissi_ACF_Validator
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

class Bissi_ACF_Validator_Admin
{
    /**
     * Initialize admin functionality
     */
    public function init(): void
    {
        add_action('admin_menu', [$this, 'add_admin_menu']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_styles']);
    }

    /**
     * Add admin menu page
     */
    public function add_admin_menu(): void
    {
        add_submenu_page(
            'bissi-custom-post-types',
            __('ACF Fields Validation', 'bissi-acf-validator'),
            __('ACF Fields Validation', 'bissi-acf-validator'),
            'edit_posts',
            'bissi-acf-validator',
            [$this, 'render_admin_page']
        );
    }

    /**
     * Enqueue admin styles
     */
    public function enqueue_styles(): void
    {
        $screen = get_current_screen();
        if ($screen && $screen->id === 'bissi-custom-post-types_page_bissi-acf-validator') {
            wp_enqueue_style(
                'bissi-acf-validator-admin',
                BISSI_ACF_VALIDATOR_PLUGIN_URL . 'assets/css/admin-style.css',
                [],
                BISSI_ACF_VALIDATOR_VERSION
            );
        }
    }

    /**
     * Render admin page
     */
    public function render_admin_page(): void
    {
        if (!class_exists('Bissi_ACF_Validator_List_Table')) {
            wp_die(__('List table class not found.', 'bissi-acf-validator'));
        }

        $list_table = new Bissi_ACF_Validator_List_Table();
        $list_table->prepare_items();

        ?>
        <div class="wrap">
            <h1><?php echo esc_html__('ACF Fields Validation', 'bissi-acf-validator'); ?></h1>
            <p class="description">
                <?php echo esc_html__('This page shows all Bissi custom post types that have incomplete ACF fields.', 'bissi-acf-validator'); ?>
            </p>

            <form method="get">
                <input type="hidden" name="page" value="<?php echo esc_attr($_GET['page'] ?? ''); ?>" />
                <?php
                $list_table->search_box(__('Search', 'bissi-acf-validator'), 'bissi-acf-validator');
                $list_table->display();
                ?>
            </form>
        </div>
        <?php
    }

    /**
     * Get all ACF fields for a specific post type
     *
     * @param string $post_type Post type slug
     * @return array Array of ACF field arrays
     */
    public static function get_acf_fields_for_post_type(string $post_type): array
    {
        if (!function_exists('acf_get_field_groups') || !function_exists('acf_get_fields')) {
            return [];
        }

        // Get all field groups
        $all_field_groups = acf_get_field_groups();
        $matching_field_groups = [];

        // Filter field groups by location rules for this post type
        foreach ($all_field_groups as $field_group) {
            if (empty($field_group['location']) || !is_array($field_group['location'])) {
                continue;
            }

            // Check if field group matches this post type
            $matches = false;
            foreach ($field_group['location'] as $rule_group) {
                $group_matches = true;
                foreach ($rule_group as $rule) {
                    if (isset($rule['param']) && $rule['param'] === 'post_type') {
                        $operator = $rule['operator'] ?? '==';
                        $value = $rule['value'] ?? '';

                        if ($operator === '==' && $value === $post_type) {
                            // This rule matches
                        } elseif ($operator === '!=' && $value !== $post_type) {
                            // This rule matches
                        } else {
                            $group_matches = false;
                            break;
                        }
                    }
                }
                if ($group_matches) {
                    $matches = true;
                    break;
                }
            }

            if ($matches) {
                $matching_field_groups[] = $field_group;
            }
        }

        // Get all fields from matching field groups
        $all_fields = [];
        foreach ($matching_field_groups as $field_group) {
            $fields = acf_get_fields($field_group);
            if (is_array($fields)) {
                $all_fields = array_merge($all_fields, $fields);
            }
        }

        return $all_fields;
    }

    /**
     * Get all ACF fields recursively (handles nested fields)
     *
     * @param array $fields Array of field arrays
     * @return array Flattened array of all fields
     */
    public static function get_all_fields_recursive(array $fields): array
    {
        $all_fields = [];

        foreach ($fields as $field) {
            $all_fields[] = $field;

            // Handle nested fields (like repeater, group, etc.)
            if (isset($field['sub_fields']) && is_array($field['sub_fields'])) {
                $nested_fields = self::get_all_fields_recursive($field['sub_fields']);
                $all_fields = array_merge($all_fields, $nested_fields);
            }
        }

        return $all_fields;
    }

    /**
     * Check if a field is empty
     *
     * @param mixed $value Field value
     * @param array $field Field array
     * @return bool True if field is empty
     */
    public static function is_field_empty($value, array $field): bool
    {
        // Handle different field types
        if (is_null($value) || $value === '' || $value === false) {
            return true;
        }

        // For arrays (repeater, checkbox, etc.), check if empty
        if (is_array($value)) {
            return empty($value);
        }

        // For objects, check if empty
        if (is_object($value)) {
            return empty((array) $value);
        }

        return false;
    }

    /**
     * Get missing fields for a post
     *
     * @param int $post_id Post ID
     * @param string $post_type Post type
     * @return array Array of missing field names
     */
    public static function get_missing_fields(int $post_id, string $post_type): array
    {
        $all_fields = self::get_acf_fields_for_post_type($post_type);
        $all_fields = self::get_all_fields_recursive($all_fields);
        $missing_fields = [];

        foreach ($all_fields as $field) {
            $field_name = $field['name'] ?? '';
            if (empty($field_name)) {
                continue;
            }

            $value = get_field($field_name, $post_id);

            if (self::is_field_empty($value, $field)) {
                $field_label = $field['label'] ?? $field_name;
                $missing_fields[] = $field_label;
            }
        }

        return $missing_fields;
    }
}

