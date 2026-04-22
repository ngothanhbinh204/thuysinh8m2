# HƯỚNG DẪN CUSTOM CHECKOUT FIELDS

## File: `checkout-fields-custom.php`

---

## 🎛️ CHỈNH SỬA GIÁ & TÊN SHIPPING

### **⚠️ QUAN TRỌNG: ĐỪNG SỬA CODE!**

Để chỉnh sửa giá, tên, ghi chú của các phương thức vận chuyển:

**Vào:** `WooCommerce → Settings → General`

**Kéo xuống phần:** "Cài đặt phương thức vận chuyển"

### **Có thể chỉnh sửa:**

1. **Hỏa tốc 1 buổi**
   - Tên hiển thị
   - Giá (VNĐ)
   - Ghi chú

2. **1 buổi - 1 ngày**
   - Tên hiển thị
   - Giá (VNĐ)
   - Ghi chú

3. **1-2 ngày**
   - Tên hiển thị
   - **Giá cho Ngoại thành HCM** (25,000đ mặc định)
   - **Giá cho Miền Nam** (40,000đ mặc định)
   - Ghi chú

4. **3-5 ngày**
   - Tên hiển thị
   - Giá (VNĐ)
   - Ghi chú

### **Cách nhập:**
- **Giá:** Nhập số nguyên (ví dụ: 50000, không cần dấu phẩy)
- **Ghi chú:** Có thể dùng HTML như `<br>` để xuống dòng
- **Để trống:** Nếu không muốn hiển thị ghi chú

**💾 Nhớ bấm "Save changes"!**

---

## 📋 SETUP THÔNG TIN CỬA HÀNG

### **Bước 1: Vào WooCommerce Settings**
1. Đăng nhập WordPress Admin
2. Vào **WooCommerce** → **Settings** → **General**
3. Kéo xuống phần **"Thông tin cửa hàng (cho Local Pickup)"**

### **Bước 2: Nhập thông tin**
- **Địa chỉ cửa hàng:** Nhập địa chỉ đầy đủ
- **Số điện thoại:** Số liên hệ của cửa hàng
- **Giờ làm việc:** Có thể dùng `<br>` để xuống dòng
- **Ghi chú lấy hàng:** Lưu ý cho khách khi đến lấy hàng

### **Bước 3: Lưu thay đổi**
Nhấn **"Save changes"** ở cuối trang

---

## ✅ ĐÃ IMPLEMENT

### 1. **Họ và Tên - Gộp thành 1 field**
- Bỏ field "Họ" và "Tên" riêng biệt
- Thêm field "Họ và tên" (billing_full_name)
- Tự động tách thành first_name và last_name khi lưu đơn hàng

### 2. **Thứ tự fields**
```
1. Họ và tên
2. Email
3. Số điện thoại
4. Tỉnh/Thành phố (dropdown)
5. Quận/Huyện
6. Địa chỉ
```

### 3. **Bỏ fields không cần thiết**
- ❌ Quốc gia (Country)
- ❌ Mã bưu điện (Postcode)
- ❌ Address 2

### 4. **Tỉnh/Thành phố**
- Dạng dropdown select
- Mặc định: Hồ Chí Minh
- Đã add tất cả 63 tỉnh thành Việt Nam

### 5. **Shipping Methods dựa trên địa chỉ**

**💡 Giá và tên có thể chỉnh sửa tại:** `WooCommerce → Settings → General → Cài đặt phương thức vận chuyển`

#### **LOGIC MỚI - SHIPPING THEO ZONE:**

**Shipping methods sẽ hiển thị dựa trên địa chỉ khách hàng:**

#### **✅ Hỏa tốc 1 buổi: 50,000đ** (có thể edit)
- **Chỉ áp dụng:** Nội thành HCM
- **Note:** "Đơn lên sau 14h00 có thể giao vào sáng hôm sau" (có thể edit)
- **Quận áp dụng:** Quận 1-8, 10, 11, Tân Bình, Bình Thạnh, Phú Nhuận, Gò Vấp, Tân Phú

#### **✅ 1 buổi - 1 ngày: 30,000đ** (có thể edit)
- **Áp dụng:** Nội thành HCM HOẶC Ngoại thành HCM
- **Quận nội thành:** Quận 1-8, 10, 11, Tân Bình, Bình Thạnh, Phú Nhuận, Gò Vấp, Tân Phú
- **Quận ngoại thành:** Quận 9, 12, Bình Chánh, Hóc Môn, Củ Chi, Nhà Bè, Cần Giờ, Thủ Đức

#### **✅ 1-2 ngày: 25,000đ (ngoại thành) / 40,000đ (miền Nam)** (có thể edit cả 2 giá)
- **Áp dụng:** Ngoại thành HCM HOẶC các tỉnh miền Nam
- **Ngoại thành HCM:** 25,000đ (có thể edit)
- **Miền Nam (từ Đà Nẵng về):** 40,000đ (có thể edit)
- **Tỉnh áp dụng:** Đà Nẵng, Quảng Nam, Bình Định, Khánh Hòa, Bình Dương, Đồng Nai, Long An, Tiền Giang, Cần Thơ, v.v.

#### **✅ 3-5 ngày: 60,000đ** (có thể edit)
- **Áp dụng:** Các tỉnh miền Bắc (từ Đà Nẵng ra)
- **Note:** "Cây cá phần lớn không giao được" (có thể edit)
- **Tỉnh áp dụng:** Hà Nội, Hải Phòng, Quảng Ninh, Bắc Ninh, Hải Dương, v.v.

---

## 🔧 CÁCH HOẠT ĐỘNG

### **Quy trình chọn shipping:**
1. Khách chọn **Tỉnh/Thành phố** (dropdown)
2. Khách chọn **Quận/Huyện** (text field)
3. Hệ thống tự động:
   - Xác định zone (nội thành HCM, ngoại thành HCM, miền Nam, miền Bắc)
   - Hiển thị các shipping methods phù hợp với giá tương ứng
4. Khách chọn phương thức vận chuyển
5. Giá ship được cộng vào tổng đơn hàng

### 6. **Nhận tại cửa hàng**
- Khi chọn "Local Pickup":
  - ẨN tất cả fields địa chỉ
  - HIỆN thông tin cửa hàng:
    * Địa chỉ
    * Số điện thoại
    * Giờ làm việc
    * Ghi chú lấy hàng

---

## 🔧 CÁCH EDIT GIÁ SHIP VÀ TÊN

### **File:** Line 270-400 trong `checkout-fields-custom.php`

**Function:** `get_custom_shipping_config()`

### ⚠️ CẤU TRÚC MỚI - CÓ FIELD `zones`

**Mỗi shipping method giờ có thêm field `zones` để định nghĩa zone áp dụng:**

### Edit giá và tên shipping:

```php
'methods' => array(
    array(
        'id' => 'express_same_day',
        'label' => 'Hỏa tốc 1 buổi',              // ← Edit tên
        'cost' => 50000,                          // ← Edit giá
        'note' => 'Đơn lên sau 14h00...',        // ← Edit note
        'zones' => array( 'hcm_inner' ),         // ← Zones áp dụng
    ),
    array(
        'id' => 'standard_same_day',
        'label' => '1 buổi - 1 ngày',
        'cost' => 30000,
        'note' => '',
        'zones' => array( 'hcm_inner', 'hcm_outer' ), // ← 2 zones
    ),
),
```

### Các zone có sẵn:
- `hcm_inner` - Nội thành HCM
- `hcm_outer` - Ngoại thành HCM
- `south_vietnam` - Miền Nam
- `north_vietnam` - Miền Bắc

### Ví dụ: Thêm shipping method mới áp dụng cho cả miền Nam và Bắc:

```php
array(
    'id' => 'economy_shipping',
    'label' => 'Tiết kiệm 7-10 ngày',
    'cost' => 35000,
    'note' => 'Giao hàng chậm nhưng rẻ',
    'zones' => array( 'south_vietnam', 'north_vietnam' ),
),
```

### Edit danh sách quận nội thành HCM:

```php
'districts' => array(
    'Quận 1', 'Quận 2', // ← Thêm/bớt quận
),
```

### Thêm tỉnh thành mới vào zone:

```php
'south_vietnam' => array(
    'states' => array( 
        'DNA', // Đà Nẵng
        'QNA', // Quảng Nam
        // ← Thêm code tỉnh mới
    ),
),
```

**Danh sách code tỉnh:** Xem từ line 439-491

---

## 🏪 EDIT THÔNG TIN CỬA HÀNG

### **✅ RECOMMENDED: Dùng WooCommerce Settings**

**Không cần edit code!** Vào:

**WooCommerce → Settings → General → Thông tin cửa hàng (cho Local Pickup)**

Sẽ thấy 4 fields:

1. **Địa chỉ cửa hàng**
   - Nhập địa chỉ đầy đủ
   - Ví dụ: "123 Nguyễn Văn Linh, Phường Tân Phú, Quận 7, TP.HCM"

2. **Số điện thoại**
   - Ví dụ: "028 1234 5678" hoặc "0901 234 567"

3. **Giờ làm việc**
   - Có thể dùng `<br>` để xuống dòng
   - Ví dụ: 
     ```
     Thứ 2 - Thứ 6: 8:00 - 17:30<br>
     Thứ 7: 8:00 - 12:00<br>
     Chủ nhật: Nghỉ
     ```

4. **Ghi chú lấy hàng**
   - Ví dụ: "Vui lòng gọi trước 30 phút khi đến lấy hàng"

Sau khi nhập xong, nhấn **"Save changes"**.

### Thông tin này sẽ hiển thị khi:
- Khách chọn **"Nhận tại cửa hàng"**
- Tự động ẩn fields địa chỉ
- Hiện box thông tin cửa hàng

---

## 📍 DANH SÁCH QUẬN/HUYỆN HCM

### **Nội thành (Inner):**
- Quận 1, 2, 3, 4, 5, 6, 7, 8, 10, 11
- Quận Tân Bình, Bình Thạnh, Phú Nhuận
- Quận Gò Vấp, Tân Phú

### **Ngoại thành (Outer):**
- Quận 9, 12
- Huyện Bình Chánh, Hóc Môn, Củ Chi
- Huyện Nhà Bè, Cần Giờ
- Thành phố Thủ Đức

### Cách thêm/sửa:

**File:** Line 218-238

```php
'hcm_inner' => array(
    'districts' => array(
        'Quận 1',
        'Quận 2',
        // ← Thêm quận mới vào đây
    ),
),
```

---

## 🧪 TESTING

### Test Merge Họ Tên:
1. Vào Checkout page
2. Chỉ thấy 1 field "Họ và tên"
3. Nhập: "Nguyễn Văn A"
4. Sau khi đặt hàng, check trong admin:
   - First name: "Nguyễn Văn"
   - Last name: "A"

### Test Shipping theo địa chỉ:
1. Chọn Tỉnh: "Hồ Chí Minh"
2. Chọn Quận: "Quận 1" (nội thành)
3. Phải thấy 2 options:
   - ○ Hỏa tốc 1 buổi (50,000đ)
     <small>(Đơn lên sau 14h00...)</small>
   - ○ 1 buổi - 1 ngày (30,000đ)

4. Chọn Quận: "Quận 9" (ngoại thành)
5. Phải thấy options khác

### Test Local Pickup:
1. Chọn "Nhận tại cửa hàng"
2. Tất cả fields địa chỉ phải ẨN
3. Phải HIỆN box thông tin cửa hàng

---

## 🐛 TROUBLESHOOTING

### Shipping không hiển thị đúng:
1. Check state code trong dropdown (phải đúng 'SG' cho HCM)
2. Check district name có khớp với config không
3. Clear cart và checkout cache

### Fields không ẩn khi chọn Local Pickup:
1. Check JavaScript console có lỗi không
2. Verify shipping method ID có chứa 'local_pickup'
3. Clear browser cache

### Giá ship không đúng:
1. Check function `get_custom_shipping_config()`
2. Verify zone logic
3. Check cart total minimum

---

## 💡 CUSTOMIZE THÊM

### Thêm điều kiện minimum order cho shipping:

```php
function add_location_based_shipping_rates( $rates, $package ) {
    $cart_total = WC()->cart->get_subtotal();
    
    // Chỉ áp dụng nếu đơn >= 200k
    if ( $cart_total < 200000 ) {
        return $rates;
    }
    
    // ... rest of code
}
```

### Free shipping cho đơn lớn:

```php
'methods' => array(
    array(
        'id' => 'free_shipping_hcm',
        'label' => 'Miễn phí vận chuyển',
        'cost' => 0,
        'note' => 'Áp dụng cho đơn trên 500k',
        'min_amount' => 500000, // Add condition
    ),
),
```

### Change field labels:

```php
$fields['billing']['billing_full_name']['label'] = 'Tên của bạn';
$fields['billing']['billing_email']['placeholder'] = 'name@example.com';
```

---

## 📝 NOTES

- **Backup** trước khi edit code
- **Test** trên staging trước
- **Clear cache** sau mỗi thay đổi
- **Mobile responsive** đã được xử lý

---

## 🔗 HOOKS QUAN TRỌNG

```php
// Customize fields
woocommerce_checkout_fields

// Process checkout
woocommerce_checkout_process
woocommerce_checkout_update_order_meta

// Shipping
woocommerce_package_rates
woocommerce_cart_shipping_method_full_label

// Display
woocommerce_review_order_after_shipping
woocommerce_cart_totals_after_shipping
```

---

## 📞 SUPPORT

Để edit custom, sửa file:
`woodmart-child/inc-custom/checkout-fields-custom.php`

Các section chính:
- Line 211-385: Shipping config
- Line 387-479: Location-based shipping
- Line 524-548: Store info
- Line 550-613: Vietnam states
