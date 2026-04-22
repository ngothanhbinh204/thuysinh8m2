<?php
/**
 * Custom Checkout Modifications
 * 
 * 1. Shipping methods: Add 2 options (Giao hàng tận nơi / Nhận tại cửa hàng)
 * 2. Add discount: Áp dụng giảm giá tự động (Ưu đãi ONLINE + %)
 * 3. Change checkout button text: "Tiến hành thanh toán" → "Chốt đơn"
 * 
 * =====================================================
 * CÁCH CHỈNH SỬA % GIẢM GIÁ:
 * =====================================================
 * Vào: WooCommerce → Settings → General
 * Tìm field: "Ưu đãi Online (%)"
 * Nhập số % (ví dụ: 3 = giảm 3%, 9 = giảm 9%)
 * Bấm "Save changes"
 * =====================================================
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ============================================================================
// 1. SHIPPING METHODS - Add custom shipping options
// ============================================================================
// Cách làm: Vào WooCommerce > Settings > Shipping > Add shipping zone
// Hoặc dùng plugin như "Flexible Shipping" để custom
// Code mẫu để filter shipping methods:

add_filter( 'woocommerce_package_rates', 'custom_shipping_methods', 10, 2 );
function custom_shipping_methods( $rates, $package ) {
	// Nếu cần rename hoặc modify shipping methods
	// foreach ( $rates as $rate_key => $rate ) {
	// 	if ( 'flat_rate:1' === $rate_key ) {
	// 		$rates[$rate_key]->label = 'Giao hàng tận nơi';
	// 	}
	// 	if ( 'local_pickup:2' === $rate_key ) {
	// 		$rates[$rate_key]->label = 'Nhận tại cửa hàng';
	// 	}
	// }
	
	return $rates;
}

// ============================================================================
// 2. ADD DISCOUNT - Áp dụng giảm giá tự động cho đơn hàng
// ============================================================================

/**
 * Apply discount to cart based on settings
 */
add_action( 'woocommerce_cart_calculate_fees', 'apply_online_discount_to_cart' );
function apply_online_discount_to_cart() {
	if ( is_admin() && ! defined( 'DOING_AJAX' ) ) {
		return;
	}

	$cart_total = WC()->cart->get_subtotal();
	$discount_percent = get_online_discount_percent(); // Đọc từ settings
	$discount_amount = $cart_total * ( $discount_percent / 100 );
	
	if ( $discount_amount > 0 ) {
		// Không dùng HTML ở đây vì WooCommerce sẽ escape
		WC()->cart->add_fee( 
			'Ưu đãi ONLINE' . number_format( $discount_percent, 0 ), 
			-$discount_amount 
		);
	}
}

/**
 * Add badge HTML to discount fee label using JavaScript
 * WooCommerce escape HTML trong add_fee(), nên dùng JS để thêm HTML sau khi render
 */
add_action( 'wp_footer', 'add_badge_to_discount_fee_js' );
function add_badge_to_discount_fee_js() {
	if ( ! is_cart() && ! is_checkout() ) {
		return;
	}
	
	$discount_percent = get_online_discount_percent();
	?>
<script type="text/javascript">
jQuery(document).ready(function($) {
	function addBadgeToDiscount() {
		// Tìm tất cả th trong fee row có text "Ưu đãi ONLINE"
		$('.cart_totals tr.fee th, .shop_table tr.fee th, .woocommerce-checkout-review-order-table tr.fee th')
			.each(function() {
				var $th = $(this);
				var text = $th.text();

				// Nếu chứa "Ưu đãi ONLINE" + số
				if (text.indexOf('Ưu đãi ONLINE') !== -1) {
					// Replace text với HTML có badge
					var newHtml =
						'Ưu đãi <span class="online-badge-inline">ONLINE<?php echo number_format( $discount_percent, 0 ); ?></span>';
					$th.html(newHtml);
				}
			});
	}

	// Run on page load
	addBadgeToDiscount();

	// Run lại khi WooCommerce update cart/checkout (AJAX)
	$(document.body).on('updated_cart_totals updated_checkout', function() {
		addBadgeToDiscount();
	});
});
</script>
<?php
}


// ============================================================================
// 3. CHANGE CHECKOUT BUTTON TEXT - Đổi text "Tiến hành thanh toán" → "Chốt đơn"
// ============================================================================

add_filter( 'woocommerce_order_button_text', 'custom_order_button_text' );
function custom_order_button_text( $button_text ) {
	return 'Chốt đơn';
}

/**
 * Change "Proceed to checkout" button text on Cart page
 */
add_filter( 'woocommerce_product_single_add_to_cart_text', 'custom_proceed_to_checkout_text' );
function custom_proceed_to_checkout_text() {
	return 'Tiến hành đặt hàng';
}

// ============================================================================
// ADMIN SETTINGS - Để có thể edit giá trị discount trong admin
// ============================================================================

/**
 * Add custom field to WooCommerce General settings
 * Để admin có thể edit % discount
 */
add_filter( 'woocommerce_general_settings', 'add_online_discount_setting' );
function add_online_discount_setting( $settings ) {
	$updated_settings = array();
	
	foreach ( $settings as $section ) {
		if ( isset( $section['id'] ) && 'general_options' === $section['id'] &&
		     isset( $section['type'] ) && 'sectionend' === $section['type'] ) {
			
			// Add custom field before section end
			$updated_settings[] = array(
				'title'    => __( 'Ưu đãi Online (%)', 'woodmart' ),
				'desc'     => __( 'Nhập % giảm giá cho đơn hàng online (VD: 3 = giảm 3%)', 'woodmart' ),
				'id'       => 'online_discount_percent',
				'default'  => '3',
				'type'     => 'number',
				'custom_attributes' => array(
					'min'  => 0,
					'max'  => 100,
					'step' => 0.1,
				),
			);
		}
		
		$updated_settings[] = $section;
	}
	
	return $updated_settings;
}

/**
 * Get discount percent from settings
 */
function get_online_discount_percent() {
	$discount = get_option( 'online_discount_percent', 3 );
	return floatval( $discount );
}

/**
 * Add custom CSS for discount badge
 */
add_action( 'wp_head', 'add_discount_badge_styles' );
function add_discount_badge_styles() {
	if ( ! is_cart() && ! is_checkout() ) {
		return;
	}
	?>
<style>
/* Badge ONLINE gradient */
.online-badge-inline {
	display: inline-block;
	background: rgb(67, 150, 101);
	color: #fff;
	padding: 2px 8px;
	border-radius: 3px;
	font-size: 11px;
	font-weight: 700;
	letter-spacing: 0.5px;
	margin-left: 5px;
	vertical-align: middle;
	box-shadow: 0 2px 4px rgba(102, 126, 234, 0.3);
}

/* Style cho dòng discount - màu xanh lá */
.cart_totals tr.fee td .woocommerce-Price-amount,
.shop_table tr.fee td .woocommerce-Price-amount,
.woocommerce-checkout-review-order-table tr.fee td .woocommerce-Price-amount {
	color: #27ae60 !important;
	font-weight: 600 !important;
}

/* Label của fee - font weight bình thường */
.cart_totals tr.fee th,
.shop_table tr.fee th,
.woocommerce-checkout-review-order-table tr.fee th {
	font-weight: normal !important;
}
</style>
<?php
}