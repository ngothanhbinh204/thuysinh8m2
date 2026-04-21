<?php
/**
 * Enqueue script and styles for child theme
 */
function woodmart_child_enqueue_styles() {
	wp_enqueue_style( 'child-style', get_stylesheet_directory_uri() . '/file.css', array( 'woodmart-style' ), woodmart_get_theme_info( 'Version' ) );
	wp_enqueue_style( 'child-custom-style', get_stylesheet_directory_uri() . '/styles/file.css', array( 'child-style' ), woodmart_get_theme_info( 'Version' ) );
}
add_action( 'wp_enqueue_scripts', 'woodmart_child_enqueue_styles', 10010 );

require_once get_theme_file_path('/function-config.php');


add_filter( 'woocommerce_coupons_enabled', 'disable_coupon_on_cart', 10 );

function disable_coupon_on_cart( $enabled ) {
    if ( is_cart() ) {
        return false;
    }
    return $enabled;
}
remove_action( 'woocommerce_before_checkout_form', 'woocommerce_checkout_coupon_form', 10 );

add_shortcode( '8m2_social_icons', function() {

    if ( ! function_exists('get_field') ) return '';

    $socials = get_field('social_repeater', 'option');

    if ( ! $socials || ! is_array($socials) ) return '';

    ob_start();
?>
<div class="wd-social-icons wd-style-bordered wd-size-small social-follow wd-shape-circle color-scheme-dark text-center">
    <?php foreach ( $socials as $item ) : 

        $link        = isset($item['social_link']) ? $item['social_link'] : '#';
        $custom_icon = isset($item['social_custom_icon']) ? $item['social_custom_icon'] : '';
        $fa_class    = isset($item['social_fa_class']) ? $item['social_fa_class'] : '';
        $name        = isset($item['social_name']) ? $item['social_name'] : 'social';
        
        if ( is_array($custom_icon) ) {
            $custom_icon = $custom_icon['url'];
        }
    ?>
        <a rel="noopener noreferrer nofollow" href="<?php echo esc_url($link); ?>" target="_blank" class="wd-social-icon" aria-label="<?php echo esc_attr($name); ?>">
            <span class="wd-icon">
                <?php if ( $custom_icon ) : ?>
                    <img src="<?php echo esc_url($custom_icon); ?>" alt="<?php echo esc_attr($name); ?>" width="18" height="18">
                <?php elseif ( $fa_class ) : ?>
                    <i class="<?php echo esc_attr($fa_class); ?>"></i>
                <?php endif; ?>
            </span>
        </a>
    <?php endforeach; ?>
</div>

<style>
.wd-social-icon:before { display: none !important; }
.wd-social-icons .wd-social-icon { margin: 0 5px; display: inline-flex; }
</style>
<?php
    return ob_get_clean();
});

add_shortcode( '8m2_shipping_icons', function() {

    if ( ! function_exists('get_field') ) return '';

    $shippings = get_field('shipping_repeater', 'option');

    if ( ! $shippings || ! is_array($shippings) ) return '';

    ob_start();
?>
<div class="wd-social-icons wd-style-bordered wd-size-small shipping-icons wd-shape-circle color-scheme-dark text-center">
    <?php foreach ( $shippings as $item ) : 

        $link  = isset($item['shipping_link']) ? $item['shipping_link'] : '#';
        $icon  = isset($item['shipping_custom_icon']) ? $item['shipping_custom_icon'] : '';
        $fa    = isset($item['shipping_fa_class']) ? $item['shipping_fa_class'] : '';
        $name  = isset($item['shipping_name']) ? $item['shipping_name'] : 'kênh vận chuyển';
        
        if ( is_array($icon) ) {
            $icon = $icon['url'];
        }
    ?>
        <a rel="noopener noreferrer nofollow" href="<?php echo esc_url($link); ?>" target="_blank" class="wd-social-icon" aria-label="<?php echo esc_attr($name); ?>">
            <span class="wd-icon">
                <?php if ( $icon ) : ?>
                    <img src="<?php echo esc_url($icon); ?>" alt="<?php echo esc_attr($name); ?>" width="18" height="18">
                <?php elseif ( $fa ) : ?>
                    <i class="<?php echo esc_attr($fa); ?>"></i>
                <?php endif; ?>
            </span>
        </a>
    <?php endforeach; ?>
</div>

<style>
.wd-social-icon:before { display: none !important; }
.wd-social-icons .wd-social-icon { margin: 0 5px; display: inline-flex; }
</style>
<?php
    return ob_get_clean();
});


add_action('woodmart_after_product_meta', function() {
    
});

add_action('woocommerce_single_product_summary', function() {
   echo do_shortcode('[product_extra_share]');
}, 100);

function shortcode_product_extra_share() { 

    if (!is_product()) return '';

    $label = get_field('product_extra_share', 'option') ?: 'Chia sẻ link:';

    $product_url = get_permalink();

    return '<span class="posted_in_share">
                <span class="meta-label">' . esc_html($label) . '</span>
                <a href="javascript:void(0);" 
                   class="copy-product-link" 
                   data-link="' . esc_url($product_url) . '">
                   Copy link
                </a>
            </span>';
}
add_shortcode('product_extra_share', 'shortcode_product_extra_share');


add_action('woocommerce_single_product_summary', function() {
   echo do_shortcode('[product_extra_content]');
}, 45);

function shortcode_product_extra_content() {

    $label = get_field('product_extra_label', 'option');
    $link  = get_field('product_extra_link', 'option');

    if (!$label || !$link) return '';

    return '<span class="posted_in_cutom">
                <span class="meta-label">' . esc_html($label) . '</span>:
                <a href="' . esc_url($link['url']) . '" target="' . esc_attr($link['target'] ?: '_self') . '">
                    ' . esc_html($link['title']) . '
                </a>
            </span>';
}
add_shortcode('product_extra_content', 'shortcode_product_extra_content');

function cc_socials_shortcode() {
    ob_start();

    if (function_exists('have_rows') && have_rows('socials', 'option')): ?>

        <div class="cc-socials">
            <?php while (have_rows('socials', 'option')): the_row();

                $link  = get_sub_field('link');
                $icon  = get_sub_field('icon_class');
                $image = get_sub_field('image');

                if (!$link) continue;
            ?>

                <a href="<?= esc_url($link); ?>"
                   target="_blank"
                   class="cc-social-item">

                    <?php if (!empty($image['url'])): ?>
                        <img src="<?= esc_url($image['url']); ?>"
                             alt="<?= esc_attr($image['alt'] ?? 'social'); ?>">
                             
                    <?php elseif (!empty($icon)): ?>
                        <i class="<?= esc_attr($icon); ?>"></i>
                    <?php endif; ?>

                </a>

            <?php endwhile; ?>
        </div>

    <?php endif;

    return ob_get_clean();
}
add_shortcode('cc_socials', 'cc_socials_shortcode');

add_shortcode('woodmart_counters', function() {
    $stats = get_field('stats_repeater'); 

    if (empty($stats) || !is_array($stats)) return '';

    ob_start(); ?>
    <div class="cus-grid elementor-element e-con-full e-flex e-con">
        <?php foreach ($stats as $item) : 
            $number_raw  = $item['so_dem'] ?: '0';
            $suffix      = $item['hau_to'] ?: '';
            $label       = $item['noi_dung'] ?: '';
            
            $clean_number = preg_replace('/[^0-9.]/', '', $number_raw);
        ?>
            <div class="elementor-element elementor-widget elementor-widget-wd_counter" style="flex:1; min-width:200px;">
                <div class="elementor-widget-container">
                    <div class="woodmart-counter counter-large text-center color-scheme-light">
                        
                        <div class="counter-value">
                            <span class="js-count-up" data-target="<?php echo esc_attr($clean_number); ?>">0</span><span class="suffix"><?php echo esc_html($suffix); ?></span>
                        </div>

                        <div class="counter-label">
                            <?php echo esc_html($label); ?>
                        </div>
                        
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <script>
    (function() {
        const runCounter = (el) => {
            const target = parseFloat(el.getAttribute('data-target'));
            const duration = 2000;
            const start = 0;
            const startTime = performance.now();

            const update = (now) => {
                const elapsed = now - startTime;
                const progress = Math.min(elapsed / duration, 1);
                
                const ease = progress === 1 ? 1 : 1 - Math.pow(2, -10 * progress);
                const current = start + (target - start) * ease;

                el.innerText = target % 1 !== 0 ? current.toFixed(1) : Math.floor(current).toLocaleString();

                if (progress < 1) {
                    requestAnimationFrame(update);
                } else {
                    el.innerText = target.toLocaleString();
                }
            };
            requestAnimationFrame(update);
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    runCounter(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        document.querySelectorAll('.js-count-up').forEach(c => observer.observe(c));
    })();
    </script>
    <?php
    return ob_get_clean();
});

add_filter( 'woocommerce_catalog_orderby', 'custom_remove_sorting_options' );
add_filter( 'woocommerce_default_catalog_orderby_options', 'custom_remove_sorting_options' );

function custom_remove_sorting_options( $options ) {
    unset( $options['popularity'] ); //  bỏ phổ biến
    unset( $options['rating'] );     // ❌ b đánh giá

    return $options;
}

if (is_admin()) {
        $userID    = get_current_user_id();
        $user_meta = get_userdata($userID);
        $user_role = $user_meta->roles;
        if ($userID) {
                define('WP_AUTO_UPDATE_CORE', false);
                define('AUTOMATIC_UPDATER_DISABLED', true);
                add_filter('auto_update_plugin', '__return_false');
                add_filter('auto_update_theme', '__return_false');
                add_action('admin_menu', 'cc_remove_menus');
                add_action('admin_menu', 'cc_remove_unnecessary_wordpress_menus', 999);
        }
        function cc_remove_menus()
        {
                remove_menu_page('plugins.php');
                remove_menu_page('edit.php?post_type=acf-field-group');
        }
        function cc_remove_unnecessary_wordpress_menus()
        {
                remove_menu_page('edit.php?post_type=acf');
        }
}
function remove_wp_version_strings($src)
{
        global $wp_version;
        parse_str(parse_url($src, PHP_URL_QUERY), $query);
        if (!empty($query['ver']) && $query['ver'] === $wp_version) {
                $src = remove_query_arg('ver', $src);
        }
        return $src;
}
add_filter('script_loader_src', 'remove_wp_version_strings');
add_filter('style_loader_src', 'remove_wp_version_strings');
function wp_remove_version()
{
        return '';
}
add_filter('the_generator', 'wp_remove_version');
// Disable Update Notifications
function hide_update_notice_to_all_but_admin_users()
{
        if (!current_user_can('update_core')) {
                remove_action('admin_notices', 'update_nag', 3);
        }
}
add_action('admin_head', 'hide_update_notice_to_all_but_admin_users', 1);
function remove_core_updates()
{
        global $wp_version;
        return (object) array('last_checked' => time(), 'version_checked' => $wp_version,);
}
add_filter('pre_site_transient_update_core', 'remove_core_updates');
add_filter('pre_site_transient_update_plugins', 'remove_core_updates');
add_filter('pre_site_transient_update_themes', 'remove_core_updates');
// Disable Admin Notices
function pr_disable_admin_notices()
{
        global $wp_filter;
        if (is_user_admin()) {
                if (isset($wp_filter['user_admin_notices'])) {
                        unset($wp_filter['user_admin_notices']);
                }
        } elseif (isset($wp_filter['admin_notices'])) {
                unset($wp_filter['admin_notices']);
        }
        if (isset($wp_filter['all_admin_notices'])) {
                unset($wp_filter['all_admin_notices']);
        }
}
add_action('admin_print_scripts', 'pr_disable_admin_notices');


add_filter('woocommerce_get_breadcrumb', function($crumbs) {

    if (is_product()) {
        array_pop($crumbs); // xoá phần t cuối (tên sản phẩm)
    }

    return $crumbs;
});

function custom_search_all($query) {
    if (!is_admin() && $query->is_search()) {
        $query->set('post_type', array('post', 'product'));
    }
}
add_action('pre_get_posts', 'custom_search_all');
