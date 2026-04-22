<?php
/**
 * Custom Checkout Fields
 * 
 * 1. Merge first_name + last_name into one field
 * 2. Reorder: Full Name → Email → Phone → Address
 * 3. Hide country, postcode fields
 * 4. Custom shipping based on location
 * 5. Show store info for local pickup
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


add_filter( 'woocommerce_general_settings', 'add_store_info_settings' );
function add_store_info_settings( $settings ) {
	
	$store_settings = array(
		array(
			'title' => 'Thông tin cửa hàng (cho Giao hàng tại cửa hàng)', 
			'type'  => 'title',
			'desc'  => 'Thông tin này sẽ hiển thị khi khách hàng chọn "Nhận tại cửa hàng"',
			'id'    => 'store_pickup_info_section'
		),
		
		array(
			'title'    => 'Địa chỉ cửa hàng',
			'desc'     => 'Nhập địa chỉ đầy đủ của cửa hàng',
			'id'       => 'store_pickup_address',
			'type'     => 'textarea',
			'css'      => 'min-width:300px; min-height: 80px;',
			'default'  => 'Số 123 Đường ABC, Phường XYZ, Quận 1, TP.HCM',
			'desc_tip' => true,
		),
		
		array(
			'title'    => 'Số điện thoại',
			'desc'     => 'Số điện thoại liên hệ',
			'id'       => 'store_pickup_phone',
			'type'     => 'text',
			'css'      => 'min-width:300px;',
			'default'  => '0123 456 789',
			'desc_tip' => true,
		),
		
		array(
			'title'    => 'Giờ làm việc',
			'desc'     => 'Nhập giờ làm việc của cửa hàng (có thể dùng <br> để xuống dòng)',
			'id'       => 'store_pickup_hours',
			'type'     => 'textarea',
			'css'      => 'min-width:300px; min-height: 60px;',
			'default'  => 'Thứ 2 - Thứ 7: 8:00 - 18:00<br>Chủ nhật: 9:00 - 17:00',
			'desc_tip' => true,
		),
		
		array(
			'title'    => 'Ghi chú lấy hàng',
			'desc'     => 'Lưu ý cho khách hàng khi đến lấy hàng',
			'id'       => 'store_pickup_note',
			'type'     => 'textarea',
			'css'      => 'min-width:300px; min-height: 60px;',
			'default'  => 'Vui lòng ghi chú khoảng thời gian bạn sẽ ghé lấy hàng trong phần "Ghi chú đơn hàng" bên dưới.',
			'desc_tip' => true,
		),
		
		array(
			'type' => 'sectionend',
			'id'   => 'store_pickup_info_section'
		),
		
		// ===== CUSTOM SHIPPING SETTINGS =====
		array(
			'title' => 'Cài đặt phương thức vận chuyển', 
			'type'  => 'title',
			'desc'  => 'Tùy chỉnh tên, giá và ghi chú cho các phương thức vận chuyển',
			'id'    => 'custom_shipping_section'
		),
		
		// === HỎA TỐC 1 BUỔI ===
		array(
			'title'    => '1. Hỏa tốc 1 buổi (CHỈ nội thành HCM)',
			'type'     => 'title',
			'desc'     => 'Phương thức giao hàng nhanh nhất, chỉ áp dụng cho 15 quận nội thành HCM',
			'id'       => 'shipping_express_title'
		),
		
		array(
			'title'    => 'Tên hiển thị',
			'id'       => 'shipping_express_label',
			'type'     => 'text',
			'css'      => 'min-width:300px;',
			'default'  => 'Hỏa tốc 1 buổi',
			'desc_tip' => 'Tên phương thức hiển thị cho khách hàng',
		),
		
		array(
			'title'    => 'Giá (VNĐ)',
			'id'       => 'shipping_express_cost',
			'type'     => 'number',
			'css'      => 'min-width:300px;',
			'default'  => '50000',
			'custom_attributes' => array(
				'step' => '1000',
				'min'  => '0'
			),
			'desc_tip' => 'Phí giao hàng (đơn vị: VNĐ)',
		),
		
		array(
			'title'    => 'Ghi chú',
			'id'       => 'shipping_express_note',
			'type'     => 'textarea',
			'css'      => 'min-width:300px; min-height: 50px;',
			'default'  => 'Đơn lên sau 14h00 có thể giao vào sáng hôm sau',
			'desc_tip' => 'Lưu ý hiển thị dưới tên phương thức',
		),
		
		array(
			'type' => 'sectionend',
			'id'   => 'shipping_express_title'
		),
		
		// === 1 BUỔI - 1 NGÀY ===
		array(
			'title'    => '2. 1 buổi - 1 ngày (Toàn HCM)',
			'type'     => 'title',
			'desc'     => 'Áp dụng cho cả nội thành và ngoại thành HCM',
			'id'       => 'shipping_standard_same_day_title'
		),
		
		array(
			'title'    => 'Tên hiển thị',
			'id'       => 'shipping_standard_same_day_label',
			'type'     => 'text',
			'css'      => 'min-width:300px;',
			'default'  => '1 buổi - 1 ngày',
		),
		
		array(
			'title'    => 'Giá (VNĐ)',
			'id'       => 'shipping_standard_same_day_cost',
			'type'     => 'number',
			'css'      => 'min-width:300px;',
			'default'  => '30000',
			'custom_attributes' => array(
				'step' => '1000',
				'min'  => '0'
			),
		),
		
		array(
			'title'    => 'Ghi chú',
			'id'       => 'shipping_standard_same_day_note',
			'type'     => 'textarea',
			'css'      => 'min-width:300px; min-height: 50px;',
			'default'  => '',
			'placeholder' => 'Để trống nếu không cần ghi chú',
		),
		
		array(
			'type' => 'sectionend',
			'id'   => 'shipping_standard_same_day_title'
		),
		
		// === 1-2 NGÀY ===
		array(
			'title'    => '3. 1-2 ngày (Ngoại thành HCM + Miền Nam)',
			'type'     => 'title',
			'desc'     => 'Có 2 mức giá: Ngoại thành HCM (rẻ hơn) và Miền Nam (đắt hơn)',
			'id'       => 'shipping_1_2_days_title'
		),
		
		array(
			'title'    => 'Tên hiển thị',
			'id'       => 'shipping_1_2_days_label',
			'type'     => 'text',
			'css'      => 'min-width:300px;',
			'default'  => '1-2 ngày',
		),
		
		array(
			'title'    => 'Giá cho Ngoại thành HCM (VNĐ)',
			'id'       => 'shipping_1_2_days_cost_hcm',
			'type'     => 'number',
			'css'      => 'min-width:300px;',
			'default'  => '25000',
			'desc'     => 'Quận 9, 12, Thủ Đức, Bình Chánh, Hóc Môn, Củ Chi, Nhà Bè, Cần Giờ',
			'custom_attributes' => array(
				'step' => '1000',
				'min'  => '0'
			),
		),
		
		array(
			'title'    => 'Giá cho Miền Nam (VNĐ)',
			'id'       => 'shipping_1_2_days_cost_south',
			'type'     => 'number',
			'css'      => 'min-width:300px;',
			'default'  => '40000',
			'desc'     => 'Đà Nẵng, Cần Thơ, Bình Dương, và các tỉnh miền Nam khác',
			'custom_attributes' => array(
				'step' => '1000',
				'min'  => '0'
			),
		),
		
		array(
			'title'    => 'Ghi chú',
			'id'       => 'shipping_1_2_days_note',
			'type'     => 'textarea',
			'css'      => 'min-width:300px; min-height: 50px;',
			'default'  => '',
			'placeholder' => 'Để trống nếu không cần ghi chú',
		),
		
		array(
			'type' => 'sectionend',
			'id'   => 'shipping_1_2_days_title'
		),
		
		// === 3-5 NGÀY ===
		array(
			'title'    => '4. 3-5 ngày (Miền Bắc)',
			'type'     => 'title',
			'desc'     => 'Áp dụng cho Hà Nội, Hải Phòng và các tỉnh miền Bắc',
			'id'       => 'shipping_3_5_days_title'
		),
		
		array(
			'title'    => 'Tên hiển thị',
			'id'       => 'shipping_3_5_days_label',
			'type'     => 'text',
			'css'      => 'min-width:300px;',
			'default'  => '3-5 ngày',
		),
		
		array(
			'title'    => 'Giá (VNĐ)',
			'id'       => 'shipping_3_5_days_cost',
			'type'     => 'number',
			'css'      => 'min-width:300px;',
			'default'  => '60000',
			'custom_attributes' => array(
				'step' => '1000',
				'min'  => '0'
			),
		),
		
		array(
			'title'    => 'Ghi chú',
			'id'       => 'shipping_3_5_days_note',
			'type'     => 'textarea',
			'css'      => 'min-width:300px; min-height: 50px;',
			'default'  => 'Cây cá phần lớn không giao được',
			'desc_tip' => 'Cảnh báo về hạn chế giao hàng',
		),
		
		array(
			'type' => 'sectionend',
			'id'   => 'shipping_3_5_days_title'
		),
	);
	
	// Insert before the last element (which is usually the section end)
	return array_merge( $settings, $store_settings );
}

// ============================================================================
// ENQUEUE CUSTOM CHECKOUT CSS
// ============================================================================

add_action( 'wp_enqueue_scripts', 'enqueue_checkout_custom_styles' );
function enqueue_checkout_custom_styles() {
	if ( is_checkout() || is_cart() ) {
		wp_enqueue_style( 
			'checkout-custom-styles', 
			get_stylesheet_directory_uri() . '/styles/checkout-custom.css',
			array(),
			'1.0.1'
		);
	}
}

// ============================================================================
// 1. MERGE FIRST NAME + LAST NAME INTO ONE FIELD
// ============================================================================

/**
 * Customize checkout fields - Compatible with devvn-woo-address-selectbox plugin
 * 
 * Priority: 999999999 (Run after plugin to modify its fields)
 */
add_filter( 'woocommerce_checkout_fields', 'custom_checkout_fields', 999999999 );
function custom_checkout_fields( $fields ) {
	
	// ===== BILLING FIELDS =====
	
	// Remove first_name and last_name, add full_name
	// Only if plugin hasn't already done it
	if ( isset( $fields['billing']['billing_first_name'] ) ) {
		unset( $fields['billing']['billing_first_name'] );
	}
	if ( isset( $fields['billing']['billing_last_name'] ) ) {
		unset( $fields['billing']['billing_last_name'] );
	}
	
	// Add full name field
	$fields['billing']['billing_full_name'] = array(
		'type'        => 'text',
		'label'       => 'Họ và tên',
		'required'    => true,
		'class'       => array( 'form-row-wide' ),
		'priority'    => 10,
		'placeholder' => 'Nhập họ và tên đầy đủ',
	);
	
	// Reorder fields - Set priority
	if ( isset( $fields['billing']['billing_email'] ) ) {
		$fields['billing']['billing_email']['priority'] = 20;
		$fields['billing']['billing_email']['class'] = array( 'form-row-wide' );
	}
	
	if ( isset( $fields['billing']['billing_phone'] ) ) {
		$fields['billing']['billing_phone']['priority'] = 30;
		$fields['billing']['billing_phone']['class'] = array( 'form-row-wide' );
	}
	
	// State/Province - Plugin đã tạo field này với options đầy đủ
	// Chỉ cần điều chỉnh priority và style
	if ( isset( $fields['billing']['billing_state'] ) ) {
		$fields['billing']['billing_state']['priority'] = 40;
		$fields['billing']['billing_state']['class'] = array( 'form-row-wide', 'address-field', 'update_totals_on_change' );
	}
	
	// City field - Plugin đã tạo field này
	// Chỉ điều chỉnh priority
	if ( isset( $fields['billing']['billing_city'] ) ) {
		$fields['billing']['billing_city']['priority'] = 45;
		$fields['billing']['billing_city']['class'] = array( 'form-row-wide' );
	}
	
	// Address fields
	if ( isset( $fields['billing']['billing_address_1'] ) ) {
		$fields['billing']['billing_address_1']['priority'] = 50;
		$fields['billing']['billing_address_1']['label'] = 'Địa chỉ';
		$fields['billing']['billing_address_1']['placeholder'] = 'Số nhà, tên đường...';
	}
	
	// Hide address_2 (apartment)
	if ( isset( $fields['billing']['billing_address_2'] ) ) {
		unset( $fields['billing']['billing_address_2'] );
	}
	
	// Remove country field (plugin may have already done this)
	if ( isset( $fields['billing']['billing_country'] ) ) {
		unset( $fields['billing']['billing_country'] );
	}
	
	// Remove postcode field (plugin may have already done this)
	if ( isset( $fields['billing']['billing_postcode'] ) ) {
		unset( $fields['billing']['billing_postcode'] );
	}
	
	// Company field (optional)
	if ( isset( $fields['billing']['billing_company'] ) ) {
		$fields['billing']['billing_company']['priority'] = 15;
		$fields['billing']['billing_company']['label'] = 'Tên công ty (tuỳ chọn)';
		$fields['billing']['billing_company']['required'] = false;
	}
	
	// ===== SHIPPING FIELDS (if enabled) =====
	
	if ( isset( $fields['shipping'] ) ) {
		// Remove first_name and last_name from shipping too
		if ( isset( $fields['shipping']['shipping_first_name'] ) ) {
			unset( $fields['shipping']['shipping_first_name'] );
		}
		if ( isset( $fields['shipping']['shipping_last_name'] ) ) {
			unset( $fields['shipping']['shipping_last_name'] );
		}
		
		// Remove country and postcode
		if ( isset( $fields['shipping']['shipping_country'] ) ) {
			unset( $fields['shipping']['shipping_country'] );
		}
		if ( isset( $fields['shipping']['shipping_postcode'] ) ) {
			unset( $fields['shipping']['shipping_postcode'] );
		}
		if ( isset( $fields['shipping']['shipping_address_2'] ) ) {
			unset( $fields['shipping']['shipping_address_2'] );
		}
	}
	
	return $fields;
}

// ============================================================================
// 2. SAVE FULL NAME TO FIRST NAME AND LAST NAME FIELDS
// ============================================================================

/**
 * Process full name and split to first_name/last_name for WooCommerce
 */
add_action( 'woocommerce_checkout_process', 'process_full_name_field' );
function process_full_name_field() {
	if ( isset( $_POST['billing_full_name'] ) && ! empty( $_POST['billing_full_name'] ) ) {
		$full_name = sanitize_text_field( $_POST['billing_full_name'] );
		
		// Split name (last word = last name, rest = first name)
		$name_parts = explode( ' ', $full_name );
		
		if ( count( $name_parts ) > 1 ) {
			$_POST['billing_last_name'] = array_pop( $name_parts );
			$_POST['billing_first_name'] = implode( ' ', $name_parts );
		} else {
			$_POST['billing_first_name'] = $full_name;
			$_POST['billing_last_name'] = '';
		}
	}
}

/**
 * Save full name to order meta
 */
add_action( 'woocommerce_checkout_update_order_meta', 'save_full_name_to_order_meta' );
function save_full_name_to_order_meta( $order_id ) {
	if ( isset( $_POST['billing_full_name'] ) ) {
		update_post_meta( $order_id, '_billing_full_name', sanitize_text_field( $_POST['billing_full_name'] ) );
	}
}

/**
 * Display full name in admin order page
 */
add_filter( 'woocommerce_admin_billing_fields', 'admin_billing_full_name_field' );
function admin_billing_full_name_field( $fields ) {
	$fields['full_name'] = array(
		'label' => __( 'Họ và tên', 'woocommerce' ),
		'show'  => true,
	);
	return $fields;
}

// ============================================================================
// 3. HIDE/SHOW ADDRESS FIELDS BASED ON SHIPPING METHOD
// ============================================================================

/**
 * Add JavaScript to hide/show address fields based on shipping method
 */
add_action( 'wp_footer', 'custom_checkout_shipping_toggle_script' );
function custom_checkout_shipping_toggle_script() {
	if ( ! is_checkout() ) {
		return;
	}
	?>
<script type="text/javascript">
jQuery(function($) {

	// Function to toggle address fields
	function toggleAddressFields() {
		var selectedShipping = $('input[name^="shipping_method"]:checked').val();

		// Check if local pickup is selected
		if (selectedShipping && selectedShipping.indexOf('local_pickup') !== -1) {
			// Hide address fields
			$('#billing_address_1_field').hide();
			$('#billing_state_field').hide();
			$('#billing_city_field').hide();

			// Show store pickup info
			$('.store-pickup-info').show();
		} else {
			// Show address fields
			$('#billing_address_1_field').show();
			$('#billing_state_field').show();
			$('#billing_city_field').show();

			// Hide store pickup info
			$('.store-pickup-info').hide();
		}
	}

	// Run on page load
	toggleAddressFields();

	// Run when shipping method changes
	$(document.body).on('change', 'input[name^="shipping_method"]', function() {
		toggleAddressFields();
	});

	// Run on checkout update
	$(document.body).on('updated_checkout', function() {
		toggleAddressFields();
	});
});
</script>
<?php
}

// ============================================================================
// 4. CUSTOM SHIPPING RATES BASED ON LOCATION
// ============================================================================

/**
 * Define shipping zones and rates
 * 
 * ĐỪNG SỬA TRỰC TIẾP CODE NÀY!
 * Vào WooCommerce → Settings → General để chỉnh sửa giá, tên, ghi chú
 * 
 * CẤU TRÚC SHIPPING:
 * - Hỏa tốc 1 buổi: CHỈ nội thành HCM (15 quận)
 * - 1 buổi - 1 ngày: Nội thành HOẶC Ngoại thành HCM
 * - 1-2 ngày: Ngoại thành HCM (giá rẻ) + Miền Nam (giá cao)
 * - 3-5 ngày: Miền Bắc
 * 
 * PLUGIN devvn-woo-address-selectbox sử dụng state codes:
 * - HOCHIMINH cho TP.HCM
 * - HANOI cho Hà Nội
 * - DANANG cho Đà Nẵng
 */
function get_custom_shipping_config() {
	
	// Đọc settings từ WooCommerce Settings
	$express_label = get_option( 'shipping_express_label', 'Hỏa tốc 1 buổi' );
	$express_cost = get_option( 'shipping_express_cost', 50000 );
	$express_note = get_option( 'shipping_express_note', 'Đơn lên sau 14h00 có thể giao vào sáng hôm sau' );
	
	$standard_same_day_label = get_option( 'shipping_standard_same_day_label', '1 buổi - 1 ngày' );
	$standard_same_day_cost = get_option( 'shipping_standard_same_day_cost', 30000 );
	$standard_same_day_note = get_option( 'shipping_standard_same_day_note', '' );
	
	$days_1_2_label = get_option( 'shipping_1_2_days_label', '1-2 ngày' );
	$days_1_2_cost_hcm = get_option( 'shipping_1_2_days_cost_hcm', 25000 );
	$days_1_2_cost_south = get_option( 'shipping_1_2_days_cost_south', 40000 );
	$days_1_2_note = get_option( 'shipping_1_2_days_note', '' );
	
	$days_3_5_label = get_option( 'shipping_3_5_days_label', '3-5 ngày' );
	$days_3_5_cost = get_option( 'shipping_3_5_days_cost', 60000 );
	$days_3_5_note = get_option( 'shipping_3_5_days_note', 'Cây cá phần lớn không giao được' );
	
	return array(
		// Hỏa tốc 1 buổi - CHỈ nội thành HCM
		'hcm_inner' => array(
			'name' => 'Nội thành HCM',
			'states' => array( 'HOCHIMINH', 'SG' ), // Plugin code + Fallback
			'districts' => array( // Các quận nội thành (15 quận)
				'Quận 1', 'Quận 2', 'Quận 3', 'Quận 4', 'Quận 5', 
				'Quận 6', 'Quận 7', 'Quận 8', 'Quận 10', 'Quận 11',
				'Quận Tân Bình', 'Quận Bình Thạnh', 'Quận Phú Nhuận',
				'Quận Gò Vấp', 'Quận Tân Phú',
			),
			'methods' => array(
				// Hỏa tốc 1 buổi - CHỈ nội thành HCM
				array(
					'id' => 'express_same_day',
					'label' => $express_label,
					'cost' => floatval( $express_cost ),
					'note' => $express_note,
					'zones' => array( 'hcm_inner' ), // CHỈ nội thành HCM
				),
				// 1 buổi - 1 ngày - nội thành HCM hoặc ngoại thành
				array(
					'id' => 'standard_same_day',
					'label' => $standard_same_day_label,
					'cost' => floatval( $standard_same_day_cost ),
					'note' => $standard_same_day_note,
					'zones' => array( 'hcm_inner', 'hcm_outer' ),
				),
			),
		),
		
		// Ngoại thành HCM
		'hcm_outer' => array(
			'name' => 'Ngoại thành HCM',
			'states' => array( 'HOCHIMINH', 'SG' ),
			'districts' => array( // Các quận ngoại thành (8 quận/huyện)
				'Quận 9', 'Quận 12', 'Huyện Bình Chánh', 'Huyện Hóc Môn',
				'Huyện Củ Chi', 'Huyện Nhà Bè', 'Huyện Cần Giờ',
				'Thành phố Thủ Đức',
			),
			'methods' => array(
				// 1 buổi - 1 ngày - nội thành HCM hoặc ngoại thành
				array(
					'id' => 'standard_same_day',
					'label' => $standard_same_day_label,
					'cost' => floatval( $standard_same_day_cost ),
					'note' => $standard_same_day_note,
					'zones' => array( 'hcm_inner', 'hcm_outer' ),
				),
				// 1-2 ngày - ngoại thành HCM + miền Nam (giá rẻ cho HCM)
				array(
					'id' => 'standard_1_2_days',
					'label' => $days_1_2_label,
					'cost' => floatval( $days_1_2_cost_hcm ),
					'note' => $days_1_2_note,
					'zones' => array( 'hcm_outer', 'south_vietnam' ),
				),
			),
		),
		
		// Miền Nam - từ Đà Nẵng về
		'south_vietnam' => array(
			'name' => 'Miền Nam (từ Đà Nẵng về)',
			'states' => array( 
				'DANANG', 'DNA', // Đà Nẵng (Plugin code + Fallback)
				'QUANGNAM', 'QNA', // Quảng Nam
				'QUANGNGAI', 'QNG', // Quảng Ngãi
				'BINHDINH', 'BDH', // Bình Định
				'PHUYEN', 'PYE', // Phú Yên
				'KHANHHOA', 'KHA', // Khánh Hòa
				'NINHTHUAN', 'NTH', // Ninh Thuận
				'BINHTHUAN', 'BTH', // Bình Thuận
				'LAMDONG', 'LAM', // Lâm Đồng
				'DAKLAK', 'DDK', // Đắk Lắk
				'DAKNONG', 'DNO', // Đắk Nông
				'GIALAI', 'GLA', // Gia Lai
				'KONTUM', 'KTU', // Kon Tum
				'BINHDUONG', 'BDG', // Bình Dương
				'BINHPHUOC', 'BPH', // Bình Phước
				'TAYNINH', 'TNI', // Tây Ninh
				'DONGNAI', 'DNI', // Đồng Nai
				'BARIAVUNGTAU', 'BAR', // Bà Rịa - Vũng Tàu
				'LONGAN', 'LAN', // Long An
				'TIENGIANG', 'TGI', // Tiền Giang
				'BENTRE', 'BTE', // Bến Tre
				'TRAVINH', 'TRA', // Trà Vinh
				'VINHLONG', 'VLO', // Vĩnh Long
				'DONGTHAP', 'DTP', // Đồng Tháp
				'ANGIANG', 'AGL', // An Giang
				'KIENGIANG', 'KGI', // Kiên Giang
				'CAMAU', 'CMU', // Cà Mau
				'BACLIEU', 'BLI', // Bạc Liêu
				'SOCTRANG', 'SOC', // Sóc Trăng
				'HAUGIANG', 'HGG', // Hậu Giang
				'CANTHO', 'CTH', // Cần Thơ
			),
			'methods' => array(
				// 1-2 ngày - ngoại thành HCM + miền Nam (giá cao cho miền Nam)
				array(
					'id' => 'standard_1_2_days',
					'label' => $days_1_2_label,
					'cost' => floatval( $days_1_2_cost_south ),
					'note' => $days_1_2_note,
					'zones' => array( 'hcm_outer', 'south_vietnam' ),
				),
			),
		),
		// Miền Bắc - từ Đà Nẵng ra
		'north_vietnam' => array(
			'name' => 'Miền Bắc (từ Đà Nẵng ra)',
			'states' => array(
				'HANOI', 'HNI', // Hà Nội (Plugin code + Fallback)
				'HAIPHONG', 'HPH', // Hải Phòng
				'QUANGNINH', 'QNI', // Quảng Ninh
				'BACNINH', 'BNI', // Bắc Ninh
				'HAIDUONG', 'HYE', // Hải Dương
				'HUNGYEN', 'HUY', // Hưng Yên
				'VINHPHUC', 'VPH', // Vĩnh Phúc
				'BACGIANG', 'BCG', // Bắc Giang
				'PHUTHO', 'PTO', // Phú Thọ
				'THAINGUYEN', 'TNH', // Thái Nguyên
				'LAOCAI', 'LCI', // Lào Cai
				'YENBAI', 'YBA', // Yên Bái
				'TUYENQUANG', 'TQU', // Tuyên Quang
				'HAGIANG', 'HGI', // Hà Giang
				'CAOBANG', 'CBG', // Cao Bằng
				'BACKAN', 'BCK', // Bắc Kạn
				'LANGSON', 'LAS', // Lạng Sơn
				'DIENBIEN', 'DIB', // Điện Biên
				'LAICHAU', 'LCH', // Lai Châu
				'SONLA', 'SLA', // Sơn La
				'HOABINH', 'HOA', // Hòa Bình
				'NINHBINH', 'NBH', // Ninh Bình
				'NAMDINH', 'NAN', // Nam Định
				'THAIBINH', 'TBH', // Thái Bình
				'HANAM', 'HNA', // Hà Nam
				'HATINH', 'HTI', // Hà Tĩnh
				'QUANGBINH', 'QBH', // Quảng Bình
				'QUANGTRI', 'QTR', // Quảng Trị
				'THUATHIENHUE', 'THU', // Thừa Thiên Huế
				'THANHHOA', 'THA', // Thanh Hóa
				'NGHEAN', // Nghệ An (thêm)
			),
			'methods' => array(
				// 3-5 ngày - miền Bắc
				array(
					'id' => 'standard_3_5_days',
					'label' => $days_3_5_label,
					'cost' => floatval( $days_3_5_cost ),
					'note' => $days_3_5_note,
					'zones' => array( 'north_vietnam' ),
				),
			),
		),
	);
}

/**
 * Add custom shipping methods based on location
 */
add_filter( 'woocommerce_package_rates', 'add_location_based_shipping_rates', 20, 2 );
function add_location_based_shipping_rates( $rates, $package ) {
	
	// Get customer's state and city
	$state = WC()->customer->get_shipping_state();
	$city = WC()->customer->get_shipping_city();
	
	if ( empty( $state ) ) {
		$state = WC()->customer->get_billing_state();
		$city = WC()->customer->get_billing_city();
	}
	
	// If no state selected, return original rates
	if ( empty( $state ) ) {
		return $rates;
	}
	
	$config = get_custom_shipping_config();
	$current_zone = null;
	
	// Determine which zone the customer is in
	foreach ( $config as $zone_key => $zone ) {
		if ( in_array( $state, $zone['states'] ) ) {
			// Check if it's HCM and need to check district
			if ( $zone_key === 'hcm_inner' || $zone_key === 'hcm_outer' ) {
				if ( ! empty( $city ) && isset( $zone['districts'] ) ) {
					if ( in_array( $city, $zone['districts'] ) ) {
						$current_zone = $zone_key;
						break;
					}
				}
			} else {
				$current_zone = $zone_key;
				break;
			}
		}
	}
	
	// If zone not found, return original rates
	if ( ! $current_zone ) {
		return $rates;
	}
	
	// Collect all unique shipping methods applicable to this zone
	$available_methods = array();
	
	foreach ( $config as $zone_key => $zone ) {
		if ( isset( $zone['methods'] ) ) {
			foreach ( $zone['methods'] as $method ) {
				// Check if this method applies to current zone
				if ( isset( $method['zones'] ) && in_array( $current_zone, $method['zones'] ) ) {
					// Use method ID as key to avoid duplicates
					if ( ! isset( $available_methods[ $method['id'] ] ) ) {
						$available_methods[ $method['id'] ] = $method;
					}
				}
			}
		}
	}
	
	// Add shipping methods to rates
	if ( ! empty( $available_methods ) ) {
		foreach ( $available_methods as $method ) {
			$rate_id = 'custom_' . $method['id'];
			
			$rates[ $rate_id ] = new WC_Shipping_Rate(
				$rate_id,
				$method['label'],
				$method['cost'],
				array(),
				$method['id']
			);
			
			// Add meta data for note
			if ( ! empty( $method['note'] ) ) {
				$rates[ $rate_id ]->add_meta_data( 'shipping_note', $method['note'] );
			}
		}
	}
	
	return $rates;
}

/**
 * Display shipping note after shipping method label
 */
add_filter( 'woocommerce_cart_shipping_method_full_label', 'add_shipping_note_to_label', 10, 2 );
function add_shipping_note_to_label( $label, $method ) {
	$note = $method->get_meta_data();
	
	if ( ! empty( $note ) && isset( $note['shipping_note'] ) && ! empty( $note['shipping_note'] ) ) {
		$label .= '<br><small class="shipping-note" style="color: #999; font-style: italic;">(' . esc_html( $note['shipping_note'] ) . ')</small>';
	}
	
	return $label;
}

// ============================================================================
// 5. SHOW STORE INFO FOR LOCAL PICKUP
// ============================================================================

/**
 * Add store pickup information after shipping methods
 */
add_action( 'woocommerce_review_order_after_shipping', 'display_store_pickup_info' );
add_action( 'woocommerce_cart_totals_after_shipping', 'display_store_pickup_info' );

function display_store_pickup_info() {
	?>
<tr class="store-pickup-info" style="display: none;">
	<td colspan="2" style="padding: 20px 12px; background: #f9f9f9; border: 1px solid #e5e5e5;">
		<h4 style="margin: 0 0 15px 0; color: #333; font-size: 16px;">
			Thông tin cửa hàng
		</h4>

		<div style="line-height: 1.8;">
			<p style="margin: 0 0 8px 0;">
				<strong>Địa chỉ:</strong><br>
				<?php echo get_store_address(); ?>
			</p>

			<p style="margin: 0 0 8px 0;">
				<strong>Số điện thoại:</strong><br>
				<?php echo get_store_phone(); ?>
			</p>

			<p style="margin: 0 0 8px 0;">
				<strong>Giờ làm việc:</strong><br>
				<?php echo get_store_hours(); ?>
			</p>

			<p style="margin: 0; padding: 10px; background: #fff3cd; border-left: 3px solid #ffc107; font-size: 13px;">
				<strong>Lưu ý:</strong> <?php echo get_store_pickup_note(); ?>
			</p>
		</div>
	</td>
</tr>
<?php
}

/**
 * Get store information from WooCommerce Settings
 */
function get_store_address() {
	return wp_kses_post( get_option( 'store_pickup_address', 'Số 123 Đường ABC, Phường XYZ, Quận 1, TP.HCM' ) );
}

function get_store_phone() {
	return esc_html( get_option( 'store_pickup_phone', '0123 456 789' ) );
}

function get_store_hours() {
	return wp_kses_post( get_option( 'store_pickup_hours', 'Thứ 2 - Thứ 7: 8:00 - 18:00<br>Chủ nhật: 9:00 - 17:00' ) );
}

function get_store_pickup_note() {
	return wp_kses_post( get_option( 'store_pickup_note', 'Vui lòng ghi chú khoảng thời gian bạn sẽ ghé lấy hàng trong phần "Ghi chú đơn hàng" bên dưới.' ) );
}

// ============================================================================
// 6. CUSTOMIZE VIETNAM STATES FOR DROPDOWN
// ============================================================================

/**
 * Customize Vietnam States for Dropdown
 * 
 * Note: Plugin devvn-woo-address-selectbox đã add states với codes khác
 * Function này chạy ở priority thấp hơn plugin (plugin = 99999, này là 1)
 * Để tránh conflict, chỉ add nếu VN chưa có
 */
add_filter( 'woocommerce_states', 'custom_vietnam_states', 1 );
function custom_vietnam_states( $states ) {
	
	// Nếu plugin đã add rồi, skip để tránh override
	if ( isset( $states['VN'] ) && ! empty( $states['VN'] ) ) {
		return $states;
	}
	
	// Fallback nếu plugin không active
	$states['VN'] = array(
		'SG'  => 'Hồ Chí Minh',
		'HNI' => 'Hà Nội',
		'DNA' => 'Đà Nẵng',
		'HPH' => 'Hải Phòng',
		'CTH' => 'Cần Thơ',
		'AGL' => 'An Giang',
		'BDG' => 'Bình Dương',
		'BDH' => 'Bình Định',
		'BPH' => 'Bình Phước',
		'BTH' => 'Bình Thuận',
		'BCG' => 'Bắc Giang',
		'BCK' => 'Bắc Kạn',
		'BLI' => 'Bạc Liêu',
		'BNI' => 'Bắc Ninh',
		'BTE' => 'Bến Tre',
		'CBG' => 'Cao Bằng',
		'CMU' => 'Cà Mau',
		'DDK' => 'Đắk Lắk',
		'DNO' => 'Đắk Nông',
		'DIB' => 'Điện Biên',
		'DNI' => 'Đồng Nai',
		'DTP' => 'Đồng Tháp',
		'GLA' => 'Gia Lai',
		'HGI' => 'Hà Giang',
		'HNA' => 'Hà Nam',
		'HTI' => 'Hà Tĩnh',
		'HYE' => 'Hải Dương',
		'HGG' => 'Hậu Giang',
		'HOA' => 'Hòa Bình',
		'HUY' => 'Hưng Yên',
		'KHA' => 'Khánh Hòa',
		'KGI' => 'Kiên Giang',
		'KTU' => 'Kon Tum',
		'LAM' => 'Lâm Đồng',
		'LAN' => 'Long An',
		'LCI' => 'Lào Cai',
		'LCH' => 'Lai Châu',
		'LAS' => 'Lạng Sơn',
		'NAN' => 'Nam Định',
		'NBH' => 'Ninh Bình',
		'NTH' => 'Ninh Thuận',
		'PTO' => 'Phú Thọ',
		'PYE' => 'Phú Yên',
		'QNA' => 'Quảng Nam',
		'QNG' => 'Quảng Ngãi',
		'QNI' => 'Quảng Ninh',
		'QBH' => 'Quảng Bình',
		'QTR' => 'Quảng Trị',
		'SLA' => 'Sơn La',
		'SOC' => 'Sóc Trăng',
		'TBH' => 'Thái Bình',
		'TNH' => 'Thái Nguyên',
		'THA' => 'Thanh Hóa',
		'THU' => 'Thừa Thiên Huế',
		'TGI' => 'Tiền Giang',
		'TRA' => 'Trà Vinh',
		'TQU' => 'Tuyên Quang',
		'YBA' => 'Yên Bái',
		'BAR' => 'Bà Rịa - Vũng Tàu',
	);
	
	return $states;
}

// ============================================================================
// 7. SET DEFAULT COUNTRY AND STATE
// ============================================================================

/**
 * Set default country to Vietnam
 * 
 * Note: Plugin cũng set default country, nhưng để lại để đảm bảo
 */
add_filter( 'default_checkout_billing_country', 'change_default_checkout_country' );
add_filter( 'default_checkout_shipping_country', 'change_default_checkout_country' );
function change_default_checkout_country() {
	return 'VN';
}

/**
 * Set default state to Ho Chi Minh
 * Note: Plugin sử dụng code 'HOCHIMINH', fallback về 'SG' nếu plugin không active
 */
add_filter( 'default_checkout_billing_state', 'change_default_checkout_state' );
add_filter( 'default_checkout_shipping_state', 'change_default_checkout_state' );
function change_default_checkout_state() {
	// Check if plugin is active and using HOCHIMINH code
	$vietnam_states = apply_filters( 'woocommerce_states', array() );
	if ( isset( $vietnam_states['VN']['HOCHIMINH'] ) ) {
		return 'HOCHIMINH';
	}
	// Fallback
	return 'SG';
}