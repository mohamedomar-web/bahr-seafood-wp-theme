<?php
/**
 * Bahr Theme Functions & Enqueues
 */

function bahr_theme_setup()
{
    // Add dynamic title tag support
    add_theme_support('title-tag');

    // Add featured image support
    add_theme_support('post-thumbnails');

    // Add custom logo support
    add_theme_support('custom-logo', array(
        'height'      => 80,
        'width'       => 240,
        'flex-height' => true,
        'flex-width'  => true,
    ));

    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'bahrtheme'),
    ));
}
add_action('after_setup_theme', 'bahr_theme_setup');

function bahr_enqueue_assets()
{
    // Minimal Frontend Font Awesome Subset (~2 KB inline vs 102 KB render-blocking all.min.css)
    $webfonts_uri = trailingslashit(get_theme_file_uri('/webfonts'));
    $fa_subset_css = '.fa,.fa-brands,.fa-solid{-moz-osx-font-smoothing:grayscale;-webkit-font-smoothing:antialiased;display:inline-block;font-style:normal;font-variant:normal;line-height:1;min-width:1em;text-align:center;text-rendering:auto}'
        . '.fa-solid{font-family:"Font Awesome 6 Free";font-weight:900}'
        . '.fa-brands{font-family:"Font Awesome 6 Brands";font-weight:400}'
        . '@font-face{font-family:"Font Awesome 6 Brands";font-style:normal;font-weight:400;font-display:swap;src:url(' . esc_url($webfonts_uri . 'fa-brands-400.woff2') . ') format("woff2")}'
        . '@font-face{font-family:"Font Awesome 6 Free";font-style:normal;font-weight:900;font-display:swap;src:url(' . esc_url($webfonts_uri . 'fa-solid-900.woff2') . ') format("woff2")}'
        . '.fa-facebook-f:before{content:"\f39e"}.fa-google:before{content:"\f1a0"}.fa-whatsapp:before{content:"\f232"}'
        . '.fa-arrow-left:before{content:"\f060"}.fa-arrow-up-right-from-square:before,.fa-external-link:before{content:"\f08e"}'
        . '.fa-bars:before,.fa-navicon:before{content:"\f0c9"}.fa-certificate:before{content:"\f0a3"}'
        . '.fa-chevron-down:before{content:"\f078"}.fa-circle-info:before,.fa-info-circle:before{content:"\f05a"}'
        . '.fa-circle-question:before,.fa-question-circle:before{content:"\f059"}.fa-clock-four:before,.fa-clock:before{content:"\f017"}'
        . '.fa-compass:before{content:"\f14e"}.fa-fire-burner:before{content:"\e4f1"}'
        . '.fa-fire-alt:before,.fa-fire-flame-curved:before{content:"\f7e4"}.fa-fish:before{content:"\f578"}'
        . '.fa-cog:before,.fa-gear:before{content:"\f013"}.fa-heart:before{content:"\f004"}'
        . '.fa-home-alt:before,.fa-home-lg-alt:before,.fa-home:before,.fa-house:before{content:"\f015"}'
        . '.fa-location-dot:before,.fa-map-marker-alt:before{content:"\f3c5"}.fa-map-location-dot:before,.fa-map-marked-alt:before{content:"\f5a0"}'
        . '.fa-map-pin:before{content:"\f276"}.fa-motorcycle:before{content:"\f21c"}'
        . '.fa-edit:before,.fa-pen-to-square:before{content:"\f044"}.fa-pepper-hot:before{content:"\f816"}'
        . '.fa-phone:before{content:"\f095"}.fa-tag:before{content:"\f02b"}'
        . '.fa-shipping-fast:before,.fa-truck-fast:before{content:"\f48b"}.fa-cutlery:before,.fa-utensils:before{content:"\f2e7"}'
        . '.fa-wallet:before{content:"\f555"}'
        . '.fa-magnifying-glass:before,.fa-search:before{content:"\f002"}'
        . '.fa-xmark:before,.fa-times:before{content:"\f00d"}';

    wp_register_style('font-awesome', false, array(), '6.5.1');
    wp_enqueue_style('font-awesome');
    wp_add_inline_style('font-awesome', $fa_subset_css);

    // Production Pre-compiled Tailwind & Custom Styles (Instant render, No FOUC)
    wp_enqueue_style(
        'bahr-main-style',
        get_theme_file_uri('/css/main.css'),
        array(),
        filemtime(get_theme_file_path('/css/main.css'))
    );

    // Main JS (Native WordPress 6.3+ Script Loading Strategy: defer)
    wp_enqueue_script(
        'bahr-main-script',
        get_theme_file_uri('/js/main.js'),
        array(),
        filemtime(get_theme_file_path('/js/main.js')),
        array(
            'strategy'  => 'defer',
            'in_footer' => true,
        )
    );

    // Apply native defer strategy to jQuery if enqueued by any plugin
    wp_script_add_data('jquery', 'strategy', 'defer');
    wp_script_add_data('jquery-core', 'strategy', 'defer');
}
add_action('wp_enqueue_scripts', 'bahr_enqueue_assets');

/**
 * Remove obsolete jQuery Migrate, unused block styles & WordPress Emoji scripts/styles on frontend
 */
function bahr_dequeue_unneeded_scripts()
{
    if (!is_admin()) {
        wp_dequeue_script('jquery-migrate');
        wp_deregister_script('jquery-migrate');

        wp_dequeue_style('wp-block-library');
        wp_dequeue_style('wp-block-library-theme');
        wp_dequeue_style('classic-theme-styles');
        wp_dequeue_style('global-styles');
    }
}
add_action('wp_enqueue_scripts', 'bahr_dequeue_unneeded_scripts', 100);

function bahr_disable_wp_emojis()
{
    if (!is_admin()) {
        remove_action('wp_head', 'print_emoji_detection_script', 7);
        remove_action('wp_print_styles', 'print_emoji_styles');
    }
}
add_action('init', 'bahr_disable_wp_emojis');

// Require Menu Manager & Printable Image Generator
require_once get_template_directory() . '/inc/menu-manager.php';

// Require Local Business SEO Schema
require_once get_template_directory() . '/inc/seo.php';

/**
 * Eliminate Render-Blocking Scripts via Defer
 */
function bahr_defer_scripts($tag, $handle, $src)
{
    if (is_admin()) {
        return $tag;
    }
    if (strpos($tag, ' defer') !== false) {
        return $tag;
    }
    // Defer main script, jQuery, and any anti-spam scripts
    if (in_array($handle, array('bahr-main-script', 'jquery', 'jquery-core', 'wpa', 'wpa-script'))) {
        return str_replace(' src=', ' defer src=', $tag);
    }
    return $tag;
}
add_filter('script_loader_tag', 'bahr_defer_scripts', 10, 3);

/**
 * Eliminate Render-Blocking Styles (Font Awesome & Google Fonts) via Async Loading
 */
function bahr_async_styles($html, $handle, $href, $media)
{
    if (is_admin()) {
        return $html;
    }
    if (in_array($handle, array('wpa_css', 'wpa-css'))) {
        $async_html = str_replace("media='all'", "media='print' onload=\"this.media='all'\"", $html);
        $async_html = str_replace('media="all"', 'media="print" onload="this.media=\'all\'"', $async_html);
        return $async_html . "<noscript><link rel='stylesheet' href='" . esc_url($href) . "'></noscript>\n";
    }
    return $html;
}
add_filter('style_loader_tag', 'bahr_async_styles', 10, 4);
