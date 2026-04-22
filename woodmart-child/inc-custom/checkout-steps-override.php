<?php
/**
 * Override checkout steps position - Move from page title to main content
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Remove parent theme's page title function and add modified version
add_action( 'after_setup_theme', function() {
	if ( ! function_exists( 'woodmart_woocommerce_installed' ) ) {
		return;
	}

	// Remove parent theme's woodmart_page_title hook
	remove_action( 'woodmart_after_header', 'woodmart_page_title', 10 );
	
	// Add our custom page title function (without checkout steps in banner)
	add_action( 'woodmart_after_header', 'woodmart_child_page_title', 10 );
	
	// Add checkout steps to main content instead
	add_action( 'woodmart_before_main_content', 'woodmart_child_checkout_steps_in_main', 10 );
	
}, 30 ); // Priority 30 to run after parent theme setup

/**
 * Custom page title function - same as parent but WITHOUT checkout steps in cart/checkout banner
 */
function woodmart_child_page_title() {
	global $wp_query, $post;

	if ( function_exists( 'dokan_is_store_page' ) && dokan_is_store_page() ) {
		return '';
	}

	$disable               = false;
	$page_title            = true;
	$breadcrumbs           = woodmart_get_opt( 'breadcrumbs' );
	$style                 = '';
	$page_for_posts        = get_option( 'page_for_posts' );
	$page_for_projects     = woodmart_get_portfolio_page_id();
	$title_class           = ' page-title-';
	$title_type            = 'default';
	$title_design          = woodmart_get_opt( 'page-title-design' );
	$title_size            = woodmart_get_opt( 'page-title-size' );
	$title_color           = woodmart_get_opt( 'page-title-color' );
	$shop_title            = woodmart_get_opt( 'shop_title' );
	$shop_categories       = woodmart_get_opt( 'shop_categories' );
	$single_post_design    = woodmart_get_opt( 'single_post_design' );
	$title_tag             = 'h1';
	$custom_page_title_tag = woodmart_get_opt( 'page_title_tag' );
	$page_id               = woodmart_page_ID();

	if ( 'default' !== $custom_page_title_tag && $custom_page_title_tag ) {
		$title_tag = $custom_page_title_tag;
	}

	/*
	 * Builder.
	 */
	$is_product_builder          = class_exists( 'XTS\Modules\Layouts\Main' ) && XTS\Modules\Layouts\Main::get_instance()->has_custom_layout( 'single_product' );
	$is_shop_product_builder     = class_exists( 'XTS\Modules\Layouts\Main' ) && XTS\Modules\Layouts\Main::get_instance()->has_custom_layout( 'shop_archive' );
	$is_cart_builder             = class_exists( 'XTS\Modules\Layouts\Main' ) && ( XTS\Modules\Layouts\Main::get_instance()->has_custom_layout( 'cart' ) || XTS\Modules\Layouts\Main::get_instance()->has_custom_layout( 'empty_cart' ) );
	$is_checkout_form_builder    = class_exists( 'XTS\Modules\Layouts\Main' ) && XTS\Modules\Layouts\Main::get_instance()->has_custom_layout( 'checkout_form' );
	$is_checkout_content_builder = class_exists( 'XTS\Modules\Layouts\Main' ) && XTS\Modules\Layouts\Main::get_instance()->has_custom_layout( 'checkout_content' );
	$is_builder_element          = class_exists( 'XTS\Modules\Layouts\Global_Data' ) && XTS\Modules\Layouts\Global_Data::get_instance()->get_data( 'builder' );
	$builder_title_classes       = class_exists( 'XTS\Modules\Layouts\Global_Data' ) && XTS\Modules\Layouts\Global_Data::get_instance()->get_data( 'title_classes' );

	if ( ( $is_product_builder || $is_shop_product_builder || $is_cart_builder || $is_checkout_form_builder || $is_checkout_content_builder ) && ! $is_builder_element ) {
		return '';
	}

	/*
	 * End Builder.
	 */

	if ( 0 !== (int) $page_id ) {
		$disable = get_post_meta( $page_id, '_woodmart_title_off', true );

		$image = get_post_meta( $page_id, '_woodmart_title_image', true );

		$custom_title_color    = get_post_meta( $page_id, '_woodmart_title_color', true );
		$custom_title_bg_color = get_post_meta( $page_id, '_woodmart_title_bg_color', true );

		if ( is_array( $image ) && isset( $image['id'] ) ) {
			$image = wp_get_attachment_image_url( $image['id'], 'full' );
		}

		if ( $image ) {
			$style .= 'background-image: url(' . $image . ');';
		}

		if ( '' !== $custom_title_bg_color ) {
			$style .= 'background-color: ' . $custom_title_bg_color . ';';
		}

		if ( '' !== $custom_title_color && 'default' !== $custom_title_color ) {
			$title_color = $custom_title_color;
		}
	}

	if ( 'disable' === $title_design ) {
		$page_title = false;

		if ( $is_builder_element ) {
			$title_design = 'default';
			$page_title   = true;
		}
	}

	if ( ! $page_title || ( ! $page_title && ! $breadcrumbs ) ) {
		$disable = true;
	}

	if ( is_singular( 'post' ) && 'large_image' === $single_post_design ) {
		$disable = false;
	}

	if ( $disable ) {
		return '';
	}

	woodmart_enqueue_inline_style( 'page-title' );

	if ( woodmart_woocommerce_installed() && ( is_product_taxonomy() || woodmart_is_shop_archive() ) ) {
		woodmart_enqueue_inline_style( 'woo-shop-page-title' );

		if ( ! woodmart_get_opt( 'shop_title' ) ) {
			woodmart_enqueue_inline_style( 'woo-shop-opt-without-title' );
		}

		if ( woodmart_get_opt( 'shop_categories' ) ) {
			woodmart_enqueue_inline_style( 'shop-title-categories' );
			woodmart_enqueue_inline_style( 'woo-categories-loop-nav-mobile-accordion' );
		}
	}

	$title_class .= $title_type;
	$title_class .= ' title-size-' . $title_size;
	$title_class .= ' title-design-' . $title_design;

	if ( $builder_title_classes ) {
		$title_class .= $builder_title_classes;
	}

	if ( 'large_image' === $single_post_design && is_singular( 'post' ) ) {
		$title_class .= ' color-scheme-light';
	} else {
		$title_class .= ' color-scheme-' . $title_color;
	}

	do_action( 'woodmart_page_title', $title_class, $style, $title_tag, $breadcrumbs, $page_title );

	// MODIFIED: For cart/checkout pages - display title and breadcrumbs WITHOUT checkout steps
	if ( $post && 'page' === $post->post_type && ( ! $page_for_posts || ! is_page( $page_for_posts ) ) || $is_product_builder || $is_cart_builder || $is_checkout_content_builder || $is_checkout_form_builder ) {
		$title = get_the_title();
		?>
<div class="wd-page-title page-title <?php echo esc_attr( $title_class ); ?>" style="<?php echo esc_attr( $style ); ?>">
	<div class="container">
		<?php if ( $is_product_builder || $page_title ) : ?>
		<<?php echo esc_attr( $title_tag ); ?> class="entry-title title">
			<?php echo esc_html( $title ); ?>
		</<?php echo esc_attr( $title_tag ); ?>>

		<?php do_action( 'woodmart_page_title_after_title' ); ?>
		<?php endif; ?>

		<?php if ( $breadcrumbs ) : ?>
		<?php woodmart_current_breadcrumbs( 'pages' ); ?>
		<?php endif; ?>
	</div>
</div>
<?php
		return '';
	}

	// For other page types, call the default parent function logic
	// We only override the cart/checkout section above
	// Other sections remain unchanged - let parent theme handle them
}

/**
 * Display checkout steps in main content area
 */
function woodmart_child_checkout_steps_in_main() {
	if ( ! woodmart_woocommerce_installed() ) {
		return;
	}

	$is_cart_builder             = class_exists( 'XTS\Modules\Layouts\Main' ) && ( XTS\Modules\Layouts\Main::get_instance()->has_custom_layout( 'cart' ) || XTS\Modules\Layouts\Main::get_instance()->has_custom_layout( 'empty_cart' ) );
	$is_checkout_form_builder    = class_exists( 'XTS\Modules\Layouts\Main' ) && XTS\Modules\Layouts\Main::get_instance()->has_custom_layout( 'checkout_form' );
	$is_checkout_content_builder = class_exists( 'XTS\Modules\Layouts\Main' ) && XTS\Modules\Layouts\Main::get_instance()->has_custom_layout( 'checkout_content' );

	if ( is_cart() || is_checkout() || $is_cart_builder || $is_checkout_content_builder || $is_checkout_form_builder ) {
		if ( function_exists( 'woodmart_checkout_steps' ) ) {
			echo '<div class="container">';
			woodmart_checkout_steps();
			echo '</div>';
		}
	}
}