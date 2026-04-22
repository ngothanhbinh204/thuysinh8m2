<?php
/**
 * Custom Checkout Modifications
 * 
 * 1. Shipping methods: Add 2 options (Giao hàng tận nơi / Nhận tại cửa hàng)
 * 2. Add discount row after totals (Ưu đãi + "online3" styled like voucher)
 * 3. Change checkout button text: "Tiến hành thanh toán" → "Chốt đơn"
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
// 2. ADD DISCOUNT ROW - Thêm dòng ưu đãi sau tổng tiền
// ============================================================================

/**
 * Add custom discount row in cart totals and checkout
 */
add_action( 'woocommerce_cart_totals_after_order_total', 'add_online_discount_row' );
add_action( 'woocommerce_review_order_after_order_total', 'add_online_discount_row' );

// Cách làm: Tính discount dựa trên cart total, sau đó hiển thị dòng mới trong bảng totals
// Tùy chọn: Nếu muốn apply discount thực sự vào cart
// Uncomment đoạn code dưới đây:

add_action( 'woocommerce_cart_calculate_fees', 'apply_online_discount_to_cart' );
function apply_online_discount_to_cart() {
	if ( is_admin() && ! defined( 'DOING_AJAX' ) ) {
		return;
	}

	$cart_total = WC()->cart->get_subtotal();
	$discount_percent = 3; // Edit giá trị này
	$discount_amount = $cart_total * ( $discount_percent / 100 );
	
	if ( $discount_amount > 0 ) {
		WC()->cart->add_fee( 
			'Ưu đãi ONLINE' . $discount_percent, 
			-$discount_amount 
		);
	}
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
 * Version 2: Sử dụng giá trị từ settings
 */
function get_online_discount_percent() {
	$discount = get_option( 'online_discount_percent', 3 );
	return floatval( $discount );
}

// Update function add_online_discount_row để dùng settings
// Uncomment để dùng version này:

function add_online_discount_row() {
	$cart_total = WC()->cart->get_subtotal();
	$discount_percent = get_online_discount_percent();
	$discount_amount = $cart_total * ( $discount_percent / 100 );
	
	if ( $discount_amount <= 0 ) {
		return;
	}
	?>
<tr class="online-discount-row">
	<th>
		<?php esc_html_e( 'Ưu đãi', 'woodmart' ); ?>
		<span class="online-badge">ONLINE<?php echo number_format( $discount_percent, 0 ); ?></span>
	</th>
	<td data-title="<?php esc_attr_e( 'Ưu đãi', 'woodmart' ); ?>">
		<strong>-<?php echo wc_price( $discount_amount ); ?></strong>
	</td>
</tr>

<style>
.online-discount-row th {
	padding: 10px 12px !important;
}

.online-discount-row td {
	color: #27ae60;
	font-weight: 600;
}

.online-badge {
	display: inline-block;
	background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
	color: #fff;
	padding: 2px 8px;
	border-radius: 3px;
	font-size: 11px;
	font-weight: 700;
	letter-spacing: 0.5px;
	margin-left: 8px;
	vertical-align: middle;
	box-shadow: 0 2px 4px rgba(102, 126, 234, 0.3);
}
</style>
<?php
}