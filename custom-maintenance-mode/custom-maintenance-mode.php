<?php
/*
Plugin Name: Custom Maintenance Mode Pro
Plugin URI: https://davidcaro.me
Description: Plugin profesional de modo de mantenimiento con diseño personalizable, logo, gif de constructores, frase animada y countdown timer
Version: 1.0.0
Author: David Caro
Author URI: https://davidcaro.me
License: GPL v2 or later
Text Domain: custom-maintenance-mode
*/

// Bloquear acceso directo
if (!defined('ABSPATH')) exit;

// Constantes
if (!defined('CMM_PLUGIN_DIR')) define('CMM_PLUGIN_DIR', plugin_dir_path(__FILE__));
if (!defined('CMM_PLUGIN_URL')) define('CMM_PLUGIN_URL', plugin_dir_url(__FILE__));

// Cargar archivos principales
require_once CMM_PLUGIN_DIR . 'admin/admin-settings.php';

// Hooks principales
add_action('admin_menu', 'cmm_add_admin_menu');
add_action('admin_enqueue_scripts', 'cmm_admin_enqueue_scripts');
add_action('wp_enqueue_scripts', 'cmm_public_enqueue_scripts');
add_action('template_redirect', 'cmm_maintenance_mode_template');

// Opciones por defecto
function cmm_get_default_options()
{
    return array(
        'enabled' => false,
        'logo_url' => '',
        'gif_url' => '',
        'custom_message' => '',
        'show_typewriter' => true,
        'countdown_enabled' => false,
        'countdown_date' => '',
        'countdown_time' => '',
        'countdown_end_message' => __('¡Ya casi estamos listos!', 'custom-maintenance-mode'),
        'primary_color' => '#0F52BA',
        'secondary_color' => '#1E90FF'
    );
}

// Cargar opciones
function cmm_get_options()
{
    $defaults = cmm_get_default_options();
    $options = get_option('cmm_maintenance_options', array());
    return wp_parse_args($options, $defaults);
}

// Cargar scripts y estilos del admin
function cmm_admin_enqueue_scripts($hook)
{
    if ($hook !== 'toplevel_page_cmm-maintenance-settings') return;
    $ver = defined('WP_DEBUG') && WP_DEBUG ? time() : '1.0.0';
    $css = defined('WP_DEBUG') && WP_DEBUG ? 'admin-styles.css' : 'admin-styles.min.css';
    $js = defined('WP_DEBUG') && WP_DEBUG ? 'admin-scripts.js' : 'admin-scripts.min.js';
    wp_enqueue_style('cmm-admin-styles', CMM_PLUGIN_URL . 'admin/' . $css, array(), $ver);
    wp_enqueue_script('cmm-admin-scripts', CMM_PLUGIN_URL . 'admin/' . $js, array('jquery'), $ver, true);
    wp_enqueue_media();
}

// Cargar scripts y estilos del frontend
function cmm_public_enqueue_scripts()
{
    $options = cmm_get_options();
    if (empty($options['enabled'])) return;
    $ver = defined('WP_DEBUG') && WP_DEBUG ? time() : '1.0.0';
    $css = defined('WP_DEBUG') && WP_DEBUG ? 'maintenance-styles.css' : 'maintenance-styles.min.css';
    $js = defined('WP_DEBUG') && WP_DEBUG ? 'maintenance-scripts.js' : 'maintenance-scripts.min.js';

    // Permitir filtro de colores
    $colors = array(
        'primary_color' => $options['primary_color'],
        'secondary_color' => $options['secondary_color']
    );
    $colors = apply_filters('maintenance_mode_colors', $colors);
    $options['primary_color'] = $colors['primary_color'];
    $options['secondary_color'] = $colors['secondary_color'];

    // Permitir filtro de mensaje
    $options['custom_message'] = apply_filters('maintenance_mode_message', $options['custom_message']);

    wp_enqueue_style('cmm-maintenance-styles', CMM_PLUGIN_URL . 'public/' . $css, array(), $ver);
    wp_enqueue_script('cmm-maintenance-scripts', CMM_PLUGIN_URL . 'public/' . $js, array('jquery'), $ver, true);
    // Pasar datos a JS
    wp_localize_script('cmm-maintenance-scripts', 'cmmData', array(
        'countdownEnabled' => !empty($options['countdown_enabled']),
        'countdownDate' => $options['countdown_date'],
        'countdownTime' => $options['countdown_time'],
        'endMessage' => $options['countdown_end_message'],
        'showTypewriter' => !empty($options['show_typewriter']),
        'customMessage' => $options['custom_message'],
        'primaryColor' => $options['primary_color'],
        'secondaryColor' => $options['secondary_color']
    ));
}

// Mostrar página de mantenimiento
function cmm_maintenance_mode_template()
{
    if (is_user_logged_in() && current_user_can('manage_options')) return;
    $options = cmm_get_options();
    if (empty($options['enabled'])) return;
    // Permitir filtro para template personalizado
    $template = apply_filters('maintenance_mode_template', CMM_PLUGIN_DIR . 'public/maintenance-template.php');
    if (file_exists($template)) {
        status_header(503);
        include $template;
        exit;
    }
}