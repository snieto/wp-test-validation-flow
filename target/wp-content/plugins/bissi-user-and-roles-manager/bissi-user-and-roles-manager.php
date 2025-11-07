<?php
/**
 * Plugin Name: Bissi user and roles manager
 * Description: Manages custom roles, permissions, and user metadata for country editors.
 * Version: 1.0.0
 */

const BISSI_EDITOR_ROLE = 'editor_pais';
const BISSI_PAISES_META_KEY = 'bissi_pais';

/**
 * Registers the custom Editor país role.
 */
function bissi_urm_register_role() {
    if (!get_role(BISSI_EDITOR_ROLE)) {
        add_role(
            BISSI_EDITOR_ROLE,
            'Editor país',
            [
                'read' => true,
                'edit_posts' => true,
                'delete_posts' => false,
                'publish_posts' => false,
                'upload_files' => true,
                'level_0' => true,
                'level_1' => true,
                'level_2' => true,
            ]
        );
    }
}

/**
 * Removes the custom Editor país role.
 */
function bissi_urm_remove_role() {
    remove_role(BISSI_EDITOR_ROLE);
}

register_activation_hook(__FILE__, 'bissi_urm_register_role');
register_deactivation_hook(__FILE__, 'bissi_urm_remove_role');

// Ensure the role exists when plugins are loaded.
add_action('init', 'bissi_urm_register_role');

/**
 * Disable code editing in the block editor to prevent access to HTML mode.
 *
 * @param array $settings Block editor settings.
 * @return array
 */
function bissi_urm_disable_code_editor($settings) {
    $settings['codeEditingEnabled'] = false;
    return $settings;
}

add_filter('block_editor_settings_all', 'bissi_urm_disable_code_editor');

/**
 * Return the list of available países options.
 *
 * @return array<string, string>
 */
function bissi_urm_get_paises() {
    return [
        'Argentina' => 'Argentina',
        'Bolivia' => 'Bolivia',
        'Brasil' => 'Brasil',
        'Chile' => 'Chile',
        'Colombia' => 'Colombia',
        'Costa Rica' => 'Costa Rica',
        'Cuba' => 'Cuba',
        'Ecuador' => 'Ecuador',
        'El Salvador' => 'El Salvador',
        'España' => 'España',
        'Guatemala' => 'Guatemala',
        'Honduras' => 'Honduras',
        'México' => 'México',
        'Nicaragua' => 'Nicaragua',
        'Panamá' => 'Panamá',
        'Paraguay' => 'Paraguay',
        'Perú' => 'Perú',
        'Portugal' => 'Portugal',
        'República Dominicana' => 'República Dominicana',
        'Uruguay' => 'Uruguay',
        'Venezuela' => 'Venezuela',
    ];
}

/**
 * Display the País selector in the user profile when editing Editor país users.
 *
 * @param WP_User $user User being edited.
 */
function bissi_urm_render_pais_field($user) {
    if (!in_array(BISSI_EDITOR_ROLE, (array) $user->roles, true)) {
        return;
    }

    $current_value = get_user_meta($user->ID, BISSI_PAISES_META_KEY, true);
    $options = bissi_urm_get_paises();
    ?>
    <h2><?php esc_html_e('Información de país', 'bissi-user-roles'); ?></h2>
    <table class="form-table" role="presentation">
        <tr>
            <th><label for="bissi-pais"><?php esc_html_e('País asignado', 'bissi-user-roles'); ?></label></th>
            <td>
                <select name="bissi_pais" id="bissi-pais">
                    <option value=""><?php esc_html_e('Selecciona un país', 'bissi-user-roles'); ?></option>
                    <?php foreach ($options as $key => $label) : ?>
                        <option value="<?php echo esc_attr($key); ?>" <?php selected($current_value, $key); ?>>
                            <?php echo esc_html($label); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <p class="description"><?php esc_html_e('Selecciona el país asignado al Editor país.', 'bissi-user-roles'); ?></p>
            </td>
        </tr>
    </table>
    <?php
}

add_action('show_user_profile', 'bissi_urm_render_pais_field');
add_action('edit_user_profile', 'bissi_urm_render_pais_field');

/**
 * Persist the país selection for Editor país users.
 *
 * @param int $user_id User ID being saved.
 */
function bissi_urm_save_pais_field($user_id) {
    $user = get_userdata($user_id);
    if (!$user || !in_array(BISSI_EDITOR_ROLE, (array) $user->roles, true)) {
        return;
    }

    if (!current_user_can('edit_user', $user_id)) {
        return;
    }

    if (!isset($_POST['bissi_pais'])) {
        return;
    }

    $options = bissi_urm_get_paises();
    $value = sanitize_text_field(wp_unslash($_POST['bissi_pais']));

    if ($value === '' || !isset($options[$value])) {
        delete_user_meta($user_id, BISSI_PAISES_META_KEY);
        return;
    }

    update_user_meta($user_id, BISSI_PAISES_META_KEY, $value);
}

add_action('personal_options_update', 'bissi_urm_save_pais_field');
add_action('edit_user_profile_update', 'bissi_urm_save_pais_field');

//require_once __DIR__ . '/includes/user-edition-restrictions.php';
