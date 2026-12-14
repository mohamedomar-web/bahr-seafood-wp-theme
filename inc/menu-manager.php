<?php
/**
 * Asmak Abu Ammar - Menu Management & Printable Menu Generator (Entry Loader)
 * Allows the shop owner to manage items, update prices, and export a ready-to-print luxury menu image.
 */

if (!defined('ABSPATH')) {
    exit;
}

require_once __DIR__ . '/menu-manager/data.php';
require_once __DIR__ . '/menu-manager/ajax.php';
require_once __DIR__ . '/menu-manager/admin-page.php';

/**
 * Register Admin Menu in WordPress Dashboard
 */
function abu_ammar_register_admin_menu()
{
    add_menu_page(
        'إدارة منيو أسماك أبو عمار',
        'منيو أبو عمار 🐟',
        'manage_options',
        'abu-ammar-menu',
        'abu_ammar_render_admin_page',
        'dashicons-clipboard',
        26
    );
}
add_action('admin_menu', 'abu_ammar_register_admin_menu');

/**
 * Enqueue Scripts & Styles for the Menu Manager Page
 */
function abu_ammar_admin_assets($hook)
{
    if ($hook !== 'toplevel_page_abu-ammar-menu') {
        return;
    }

    wp_enqueue_media();

    // Local Font Awesome 6.5.1 (fallback to CDN if missing)
    $fa_local = get_template_directory() . '/css/all.min.css';
    if (file_exists($fa_local)) {
        wp_enqueue_style('font-awesome', get_template_directory_uri() . '/css/all.min.css', array(), '6.5.1');
    } else {
        wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css', array(), '6.5.1');
    }

    // Menu Manager Admin CSS (includes local Cairo @font-face)
    $css_path = get_template_directory() . '/css/menu-manager.css';
    wp_enqueue_style(
        'abu-ammar-menu-manager',
        get_template_directory_uri() . '/css/menu-manager.css',
        array(),
        file_exists($css_path) ? filemtime($css_path) : '1.0.0'
    );

    // html2canvas library for instant image export
    wp_enqueue_script('html2canvas', 'https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js', array(), '1.4.1', true);

    // Menu Manager Admin JS
    $js_path = get_template_directory() . '/js/menu-manager.js';
    wp_enqueue_script(
        'abu-ammar-menu-manager',
        get_template_directory_uri() . '/js/menu-manager.js',
        array(),
        file_exists($js_path) ? filemtime($js_path) : '1.0.0',
        true
    );

    wp_localize_script('abu-ammar-menu-manager', 'abuAmmarConfig', array(
        'smartCatalog'   => abu_ammar_get_smart_image_catalog(),
        'themeImagesUri' => esc_url(get_template_directory_uri() . '/images/'),
        'importNonce'    => wp_create_nonce('abu_ammar_smart_import'),
        'ajaxUrl'        => admin_url('admin-ajax.php'),
        'posterSettings' => abu_ammar_get_poster_settings(),
    ));
}
add_action('admin_enqueue_scripts', 'abu_ammar_admin_assets');

// AJAX Endpoints
add_action('wp_ajax_abu_ammar_parse_image_menu', 'abu_ammar_ajax_parse_image_menu');
add_action('wp_ajax_abu_ammar_delete_gemini_key', 'abu_ammar_ajax_delete_gemini_key');
