<?php
defined('ABSPATH') || exit;

/**
 * Theme Constants
 */
define('THEMEROOT', get_template_directory_uri());
define('IMG', THEMEROOT . '/dist/img');
define('ICON', THEMEROOT . '/dist/icons');

/**
 * Theme Supports
 */
function theme_setup_supports()
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('editor-styles');
    add_theme_support('align-wide');
}
add_action('after_setup_theme', 'theme_setup_supports');

/**
 * Load Carbon Fields
 */
add_action('after_setup_theme', 'crb_load_carbonfields');
function crb_load_carbonfields()
{
    if (file_exists(get_template_directory() . '/vendor/autoload.php')) {
        require_once get_template_directory() . '/vendor/autoload.php';
    }

    if (class_exists('\Carbon_Fields\Carbon_Fields')) {
        \Carbon_Fields\Carbon_Fields::boot();
    }

    $files = [
        '/inc/gutenberg.php',
        '/inc/theme-option.php',
        '/inc/team-post-type.php',
        '/inc/expertise-area.php',
    ];

    foreach ($files as $file) {
        $path = get_template_directory() . $file;
        if (file_exists($path)) {
            require_once $path;
        }
    }
}

/**
 * Enqueue Theme Assets (Vite build)
 */
function theme_enqueue_assets()
{
    // Default WordPress style.css (optional)
    wp_enqueue_style('theme-style', get_stylesheet_uri(), [], filemtime(get_template_directory() . '/style.css'));

    // ✅ Vite build output
    $css_path = get_template_directory() . '/dist/app.css';
    $js_path = get_template_directory() . '/dist/app.js';

    if (file_exists($css_path)) {
        wp_enqueue_style(
            'app-style',
            get_template_directory_uri() . '/dist/app.css',
            [],
            filemtime($css_path)
        );
    }

    if (file_exists($js_path)) {
        wp_enqueue_script(
            'app-js',
            get_template_directory_uri() . '/dist/app.js',
            [],
            filemtime($js_path),
            true
        );
    }

    // External libraries
    wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css');
    wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js', [], null, true);

    wp_enqueue_style('aos-css', 'https://unpkg.com/aos@next/dist/aos.css');
    wp_enqueue_script('aos-js', 'https://unpkg.com/aos@next/dist/aos.js', [], null, true);
}
add_action('wp_enqueue_scripts', 'theme_enqueue_assets');

/**
 * Menus
 */
function mytheme_setup()
{
    add_theme_support('menus');
    register_nav_menus([
        'main_menu' => __('Main Menu', 'mytheme'),
        'mobile_menu' => __('Mobile Menu', 'mytheme'),
    ]);
}
add_action('after_setup_theme', 'mytheme_setup');

function yourthemename_register_menus()
{
    register_nav_menus([
        'footer_expertise_col1' => __('Areas of Expertise Column 1', 'yourthemename'),
        'footer_expertise_col2' => __('Areas of Expertise Column 2', 'yourthemename'),
        'footer_quicklinks' => __('Quick Links', 'yourthemename'),
    ]);
}
add_action('init', 'yourthemename_register_menus');

/**
 * Allow SVG
 */
add_filter('upload_mimes', function ($mimes) {
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
});

/**
 * Disable auto updates (optional)
 */
add_filter('auto_update_plugin', '__return_false');
add_filter('auto_update_theme', '__return_false');

/**
 * Contact Form 7 cleanup
 */
add_filter('wpcf7_autop_or_not', '__return_false');

/**
 * AOS Init
 */
function aos_init_script()
{
    echo "<script>
        AOS.init({
            duration: 1000,
            offset: 100,
            once: false
        });
    </script>";
}
add_action('wp_footer', 'aos_init_script', 100);

