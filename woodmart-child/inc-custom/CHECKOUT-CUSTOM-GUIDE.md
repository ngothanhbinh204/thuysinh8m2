# HƯỚNG DẪN CUSTOM CHECKOUT - WOOCOMMERCE

## File đã tạo: `checkout-custom.php`

File này đã được include vào `function-config.php` và chứa 3 phần custom chính:

---

## 1. SHIPPING METHODS - Phương thức giao hàng

### Cách setup 2 options: "Giao hàng tận nơi" & "Nhận tại cửa hàng"

**Bước 1:** Vào WordPress Admin
- WooCommerce → Settings → Shipping

**Bước 2:** Tạo Shipping Zone
- Click "Add shipping zone"
- Zone name: Việt Nam (hoặc tên bạn muốn)
- Zone regions: Chọn Vietnam

**Bước 3:** Thêm 2 shipping methods
- Click "Add shipping method"
  - Chọn "Flat Rate" → Đặt tên: "Giao hàng tận nơi"
  - Click "Add shipping method" 
  - Chọn "Local Pickup" → Đặt tên: "Nhận tại cửa hàng"

**Bước 4:** Cấu hình giá (nếu cần)
- Click vào từng method để set giá
- VD: Giao hàng tận nơi = 30,000 VNĐ
- Nhận tại cửa hàng = Free

### Code trong file (nếu cần custom thêm):
```php
add_filter( 'woocommerce_package_rates', 'custom_shipping_methods', 10, 2 );
```
- Dùng để rename hoặc modify shipping methods
- Hiện tại đã comment, chỉ uncomment nếu cần custom

---

## 2. DISCOUNT ROW - Dòng ưu đãi sau tổng tiền

### ✅ Đã implement:

**Hook sử dụng:**
- `woocommerce_cart_totals_after_order_total` - Hiển thị trong Cart
- `woocommerce_review_order_after_order_total` - Hiển thị trong Checkout

**Function chính:** `add_online_discount_row()`

**Hiển thị:**
```
Ưu đãi [ONLINE3]     -90,000 VNĐ
```

**Styling "ONLINE3" badge:**
- Background: Gradient tím (giống voucher)
- Font: 11px, bold, uppercase
- Padding: 2px 8px
- Border-radius: 3px
- Shadow: Soft shadow

### Cách edit % discount:

**Cách 1: Edit trực tiếp trong code**
```php
// Line 55 trong checkout-custom.php
$discount_percent = 3; // Đổi số này (VD: 5 = giảm 5%)
```

**Cách 2: Dùng Admin Settings (Recommended)**
- Uncomment function `get_online_discount_percent()` và version 2 của `add_online_discount_row()`
- Sau đó vào: WooCommerce → Settings → General
- Tìm field "Ưu đãi Online (%)"
- Nhập số % muốn giảm

### Apply discount thực sự vào giỏ hàng:
Hiện tại chỉ **HIỂN THỊ** discount row, chưa apply vào total.

Nếu muốn apply thực sự:
- Uncomment function `apply_online_discount_to_cart()` (line 84-98)
- Discount sẽ được trừ vào tổng tiền thực tế

---

## 3. CHECKOUT BUTTON TEXT

### ✅ Đã thay đổi:

**Hook:** `woocommerce_order_button_text`

**Thay đổi:**
- "Place Order" → "Chốt đơn" ✅
- "Proceed to checkout" → "Tiến hành đặt hàng" ✅

**Code:**
```php
add_filter( 'woocommerce_order_button_text', 'custom_order_button_text' );
function custom_order_button_text( $button_text ) {
    return 'Chốt đơn';
}
```

---

## FILES LIÊN QUAN

### Templates cần biết:
1. **Cart page:**
   - `woocommerce/cart/cart.php` - Layout giỏ hàng
   - `woocommerce/cart/cart-totals.php` - Bảng tổng tiền (nếu có override)

2. **Checkout page:**
   - `woocommerce/checkout/form-checkout.php` - Form checkout
   - `woocommerce/checkout/review-order.php` - Review đơn hàng
   - `woocommerce/checkout/payment.php` - Payment methods

### Hooks quan trọng:
```php
// Cart Hooks
- woocommerce_before_cart
- woocommerce_cart_totals_before_order_total
- woocommerce_cart_totals_after_order_total

// Checkout Hooks  
- woocommerce_before_checkout_form
- woocommerce_checkout_before_order_review
- woocommerce_review_order_before_order_total
- woocommerce_review_order_after_order_total
- woocommerce_checkout_order_review

// Button Hooks
- woocommerce_order_button_text
- woocommerce_product_single_add_to_cart_text
```

---

## TESTING

### Test shipping methods:
1. Add sản phẩm vào cart
2. Vào Cart page → Click "Proceed to checkout"
3. Nhập thông tin → Kiểm tra phần "Shipping methods"
4. Phải thấy 2 options:
   - ○ Giao hàng tận nơi
   - ○ Nhận tại cửa hàng

### Test discount row:
1. Vào Cart hoặc Checkout page
2. Tìm trong bảng totals, sau dòng "Total"
3. Phải thấy:
   ```
   Ưu đãi ONLINE3    -[số tiền]
   ```
4. Badge "ONLINE3" phải có màu gradient tím

### Test button text:
1. Vào Checkout page
2. Scroll xuống dưới cùng
3. Button phải có text "Chốt đơn"

---

## CUSTOMIZE THÊM

### Thay đổi màu badge ONLINE:
```css
.online-badge {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    /* Đổi màu khác: */
    /* background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); */
    /* background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); */
}
```

### Thay đổi text "Ưu đãi":
```php
// Line 64
<?php esc_html_e( 'Ưu đãi', 'woodmart' ); ?>
// Đổi thành:
<?php echo 'Giảm giá Online'; ?>
```

### Điều kiện apply discount:
Nếu chỉ muốn discount cho đơn hàng > 500k:
```php
function add_online_discount_row() {
    $cart_total = WC()->cart->get_subtotal();
    
    // Chỉ hiển thị nếu đơn >= 500k
    if ( $cart_total < 500000 ) {
        return;
    }
    
    // ... rest of code
}
```

---

## LƯU Ý

1. **Clear cache** sau khi edit code
2. **Test trên cả Cart và Checkout page**
3. **Kiểm tra responsive** trên mobile
4. **Backup trước khi edit** code production

---

## SUPPORT

Nếu cần thay đổi thêm, edit file:
`woodmart-child/inc-custom/checkout-custom.php`
