<?php
/**
 * Restrict editing of custom post types based on assigned país.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Return the list of custom post types and labels.
 *
 * @return array<string, string>
 */
function bissi_urm_restricted_post_types() {
    return [
        'organizacion' => 'Organización',
        'financiacion' => 'Financiación',
        'asistencia_sanitaria' => 'Asistencia Sanitaria',
        'vejez' => 'Vejez',
        'prest_enfermedad' => 'Prestaciones económicas por enfermedad',
        'prest_desempleo' => 'Prestaciones por desempleo',
        'acc_lab_enf_prof' => 'Accidentes laborales y enfermedades profesionales',
        'prest_familiares' => 'Prestaciones familiares',
        'prest_matern_patern' => 'Prestaciones por maternidad y paternidad',
        'invalidez' => 'Invalidez',
        'muerte_superviv' => 'Muerte y supervivencia',
        'regimen_autonomos' => 'Régimen de Seguridad Social de los trabajadores independientes o por cuenta propia',
        'prest_sociales_nc' => 'Prestaciones sociales o no contributivas',
        'pensiones_compl' => 'Pensiones complementarias',
        'prest_maternidad' => 'Prestaciones por maternidad',
        'prest_soc_no_contri' => 'Prestaciones sociales no contributivas',
    ];
}

/**
 * Restrict editing capabilities unless user país matches post país.
 *
 * @param array $caps
 * @param string $cap
 * @param int $user_id
 * @param array $args
 * @return array
 */
function bissi_urm_restrict_post_editing($caps, $cap, $user_id, $args) {
    if (!in_array($cap, ['edit_post', 'delete_post', 'publish_post'], true)) {
        return $caps;
    }

    if (empty($args[0])) {
        return $caps;
    }

    $post = get_post((int) $args[0]);
    if (!$post) {
        return $caps;
    }

    if (!array_key_exists($post->post_type, bissi_urm_restricted_post_types())) {
        return $caps;
    }

    $user = get_userdata($user_id);
    if (!$user || !in_array(BISSI_EDITOR_ROLE, (array) $user->roles, true)) {
        return $caps;
    }

    $user_pais = get_user_meta($user_id, BISSI_PAISES_META_KEY, true);
    $post_pais = get_post_meta($post->ID, 'pais', true);

    if (!$user_pais || !$post_pais || $user_pais !== $post_pais) {
        return ['do_not_allow'];
    }

    return $caps;
}

add_filter('map_meta_cap', 'bissi_urm_restrict_post_editing', 10, 4);
