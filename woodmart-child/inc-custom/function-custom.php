<?php
add_action('wp_enqueue_scripts', function () {
    // Global style & script
    wp_enqueue_style('custom_css', get_theme_file_uri('/styles/canhcamstyle.css'), [], GENERATE_VERSION);
    wp_enqueue_script('custom_js', get_theme_file_uri('/scripts/canhcamscript.js'), ['jquery'], GENERATE_VERSION, true);

    // Ch load trên product hoặc taxonomy
    if (is_singular('product') || is_tax('product_cat')) {
        // Swiper
        wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css', [], '12.0.0');
        wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js', [], '12.0.0', true);

        // Tabslet (cần jQuery)
        wp_enqueue_script('tabslet-js', get_theme_file_uri('/scripts/jquery.tabslet.js'), ['jquery'], GENERATE_VERSION, true);

        // Customize JS
        wp_enqueue_style('customize_css', get_theme_file_uri('/styles/customize.css'), [], GENERATE_VERSION);
        wp_enqueue_script('customize_js', get_theme_file_uri('/scripts/customize.js'), ['jquery'], GENERATE_VERSION, true);
    }
});

add_action('widgets_init', 'canhcam_widgets_init');
function canhcam_widgets_init()
{
    register_sidebar(array(
        'name'          => esc_html__('Sidebar Custom', 'canhcamtheme'),
        'id'            => 'custom-sidebar',
        'description'   => esc_html__('Add widgets here.', ''),
        'before_widget' => '<div class="wrap-product-categories">',
        'after_widget'  => '</div>',
        'before_title'  => '<h2 class="sticky-title py-3.75 px-7.5 bg-secondary text-white font-bold text-base leading-[calc(20/16)] uppercase">',
        'after_title'   => '</h2>',
    ));
}
