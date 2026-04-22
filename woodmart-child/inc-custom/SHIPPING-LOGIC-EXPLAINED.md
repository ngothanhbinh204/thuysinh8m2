# GIẢI THÍCH YÊU CẦU SHIPPING

## 📖 LOGIC HOẠT ĐỘNG

Khi khách hàng **chọn tỉnh/thành phố** và **nhập quận/huyện**, hệ thống tự động hiển thị các **phương thức vận chuyển** phù hợp với địa chỉ.

---

## 🚚 CÁC PHƯƠNG THỨC VẬN CHUYỂN

### **1. Hỏa tốc 1 buổi: 50,000đ** 🔥

**Điều kiện:** CHỈ áp dụng cho **15 quận nội thành HCM**

**Quận áp dụng:**
- Quận 1, 2, 3, 4, 5, 6, 7, 8, 10, 11
- Quận Tân Bình, Bình Thạnh, Phú Nhuận, Gò Vấp, Tân Phú

**Ví dụ thực tế:**

| Địa chỉ khách chọn | Có thấy option này? |
|-------------------|---------------------|
| Hồ Chí Minh → Quận 1 | ✅ Có (50,000đ) |
| Hồ Chí Minh → Quận Tân Bình | ✅ Có (50,000đ) |
| Hồ Chí Minh → Quận 9 | ❌ Không (vì ngoại thành) |
| Hồ Chí Minh → Thủ Đức | ❌ Không (vì ngoại thành) |
| Hà Nội | ❌ Không (không phải HCM) |

**Hiển thị:**
```
○ Hỏa tốc 1 buổi - 50,000đ
  (Đơn lên sau 14h00 có thể giao vào sáng hôm sau)
```

**Mục đích:** Dịch vụ giao hàng nhanh trong ngày cho khách hàng gấp ở khu vực trung tâm.

---

### **2. 1 buổi - 1 ngày: 30,000đ** 📦

**Điều kiện:** **Nội thành HCM** HOẶC **Ngoại thành HCM**

**Áp dụng cho:**
- **15 quận nội thành** (như trên)
- **8 quận/huyện ngoại thành:** Quận 9, 12, Bình Chánh, Hóc Môn, Củ Chi, Nhà Bè, Cần Giờ, Thủ Đức

**Ví dụ thực tế:**

| Địa chỉ khách chọn | Có thấy option này? |
|-------------------|---------------------|
| Hồ Chí Minh → Quận 1 | ✅ Có (30,000đ) |
| Hồ Chí Minh → Quận 9 | ✅ Có (30,000đ) |
| Hồ Chí Minh → Thủ Đức | ✅ Có (30,000đ) |
| Hà Nội | ❌ Không |
| Đà Nẵng | ❌ Không |

**Hiển thị:**
```
○ 1 buổi - 1 ngày - 30,000đ
```

**Mục đích:** Dịch vụ giao hàng tiêu chuẩn cho toàn bộ khu vực Hồ Chí Minh với giá hợp lý.

**Lưu ý đặc biệt:**
- Khách ở **Quận 1** sẽ thấy **2 options:**
  - Hỏa tốc 1 buổi: 50,000đ
  - 1 buổi - 1 ngày: 30,000đ
- Khách ở **Quận 9** chỉ thấy **1 option:**
  - 1 buổi - 1 ngày: 30,000đ

---

### **3. 1-2 ngày: CÓ 2 MỨC GIÁ** 🌏

**Điều kiện:** Ngoại thành HCM + Các tỉnh miền Nam

#### **A. Ngoại thành HCM: 25,000đ**

**Áp dụng cho:**
- Quận 9, 12, Bình Chánh, Hóc Môn, Củ Chi, Nhà Bè, Cần Giờ, Thủ Đức

**Ví dụ:**
```
Khách chọn: Hồ Chí Minh → Quận 9
Thấy 2 options:
○ 1 buổi - 1 ngày - 30,000đ
○ 1-2 ngày - 25,000đ
```

#### **B. Miền Nam (từ Đà Nẵng về): 40,000đ**

**Tỉnh áp dụng:**
- Đà Nẵng, Quảng Nam, Quảng Ngãi, Bình Định, Phú Yên
- Khánh Hòa, Ninh Thuận, Bình Thuận, Lâm Đồng
- Đắk Lắk, Đắk Nông, Gia Lai, Kon Tum
- Bình Dương, Bình Phước, Tây Ninh, Đồng Nai, Bà Rịa - Vũng Tàu
- Long An, Tiền Giang, Bến Tre, Trà Vinh, Vĩnh Long
- Đồng Tháp, An Giang, Kiên Giang, Cà Mau, Bạc Liêu
- Sóc Trăng, Hậu Giang, Cần Thơ

**Ví dụ:**
```
Khách chọn: Đà Nẵng
Thấy 1 option:
○ 1-2 ngày - 40,000đ

Khách chọn: Cần Thơ
Thấy 1 option:
○ 1-2 ngày - 40,000đ

Khách chọn: Bình Dương
Thấy 1 option:
○ 1-2 ngày - 40,000đ
```

**Hiển thị:**
```
○ 1-2 ngày - 25,000đ   (nếu ngoại thành HCM)
hoặc
○ 1-2 ngày - 40,000đ   (nếu miền Nam)
```

**Mục đích:** 
- Ngoại thành HCM gần nên rẻ hơn (25k)
- Các tỉnh miền Nam xa hơn nên đắt hơn (40k)

---

### **4. 3-5 ngày: 60,000đ** ✈️

**Điều kiện:** Từ Đà Nẵng đổ ra **Miền Bắc**

**Tỉnh áp dụng:**
- Hà Nội, Hải Phòng, Quảng Ninh, Bắc Ninh, Hải Dương
- Hưng Yên, Vĩnh Phúc, Bắc Giang, Phú Thọ, Thái Nguyên
- Lào Cai, Yên Bái, Tuyên Quang, Hà Giang, Cao Bằng
- Bắc Kạn, Lạng Sơn, Điện Biên, Lai Châu, Sơn La
- Hòa Bình, Ninh Bình, Nam Định, Thái Bình, Hà Nam
- Hà Tĩnh, Quảng Bình, Quảng Trị, Thừa Thiên Huế, Thanh Hóa, Nghệ An

**Ví dụ:**
```
Khách chọn: Hà Nội
Thấy 1 option:
○ 3-5 ngày - 60,000đ
  (Cây cá phần lớn không giao được)

Khách chọn: Hải Phòng
Thấy 1 option:
○ 3-5 ngày - 60,000đ
  (Cây cá phần lớn không giao được)
```

**Hiển thị:**
```
○ 3-5 ngày - 60,000đ
  (Cây cá phần lớn không giao được)
```

**Mục đích:** 
- Miền Bắc xa nhất nên thời gian lâu nhất (3-5 ngày)
- Giá cao nhất (60k)
- Cảnh báo không giao được cây cá (hàng dễ vỡ/chết)

---

## 🎯 TỔNG KẾT LOGIC

### **Bảng tổng hợp:**

| Khu vực | Phương thức | Giá | Điều kiện |
|---------|-------------|-----|-----------|
| **Nội thành HCM** (15 quận) | Hỏa tốc 1 buổi | 50,000đ | CHỈ nội thành |
| **Nội thành HCM** (15 quận) | 1 buổi - 1 ngày | 30,000đ | Nội thành HOẶC ngoại thành |
| **Ngoại thành HCM** (8 quận) | 1 buổi - 1 ngày | 30,000đ | Nội thành HOẶC ngoại thành |
| **Ngoại thành HCM** (8 quận) | 1-2 ngày | 25,000đ | Ngoại thành + Miền Nam |
| **Miền Nam** (30 tỉnh) | 1-2 ngày | 40,000đ | Ngoại thành + Miền Nam |
| **Miền Bắc** (30 tỉnh) | 3-5 ngày | 60,000đ | CHỈ miền Bắc |

### **Ví dụ thực tế:**

**Khách ở Quận 1 (Nội thành HCM):**
```
Thấy 2 options:
○ Hỏa tốc 1 buổi - 50,000đ
  (Đơn lên sau 14h00 có thể giao vào sáng hôm sau)
○ 1 buổi - 1 ngày - 30,000đ
```

**Khách ở Quận 9 (Ngoại thành HCM):**
```
Thấy 2 options:
○ 1 buổi - 1 ngày - 30,000đ
○ 1-2 ngày - 25,000đ
```

**Khách ở Đà Nẵng (Miền Nam):**
```
Thấy 1 option:
○ 1-2 ngày - 40,000đ
```

**Khách ở Hà Nội (Miền Bắc):**
```
Thấy 1 option:
○ 3-5 ngày - 60,000đ
  (Cây cá phần lớn không giao được)
```

---

## ✏️ CÁCH EDIT GIÁ VÀ TÊN

### **Vị trí:** File `checkout-fields-custom.php`, function `get_custom_shipping_config()`

### **Ví dụ 1: Đổi giá Hỏa tốc từ 50k → 60k**

```php
// TÌM:
array(
    'id' => 'express_same_day',
    'label' => 'Hỏa tốc 1 buổi',
    'cost' => 50000,  // ← ĐỔI DÒNG NÀY
    'note' => 'Đơn lên sau 14h00 có thể giao vào sáng hôm sau',
    'zones' => array( 'hcm_inner' ),
),

// ĐỔI THÀNH:
array(
    'id' => 'express_same_day',
    'label' => 'Hỏa tốc 1 buổi',
    'cost' => 60000,  // ← ĐÃ ĐỔI
    'note' => 'Đơn lên sau 14h00 có thể giao vào sáng hôm sau',
    'zones' => array( 'hcm_inner' ),
),
```

### **Ví dụ 2: Đổi tên "Hỏa tốc" → "Express"**

```php
// TÌM:
array(
    'id' => 'express_same_day',
    'label' => 'Hỏa tốc 1 buổi',  // ← ĐỔI DÒNG NÀY
    'cost' => 50000,
    ...
),

// ĐỔI THÀNH:
array(
    'id' => 'express_same_day',
    'label' => 'Express Same Day',  // ← ĐÃ ĐỔI
    'cost' => 50000,
    ...
),
```

### **Ví dụ 3: Đổi note**

```php
// TÌM:
array(
    'id' => 'express_same_day',
    'label' => 'Hỏa tốc 1 buổi',
    'cost' => 50000,
    'note' => 'Đơn lên sau 14h00 có thể giao vào sáng hôm sau',  // ← ĐỔI
    'zones' => array( 'hcm_inner' ),
),

// ĐỔI THÀNH:
array(
    'id' => 'express_same_day',
    'label' => 'Hỏa tốc 1 buổi',
    'cost' => 50000,
    'note' => 'Giao hàng trong ngày',  // ← ĐÃ ĐỔI
    'zones' => array( 'hcm_inner' ),
),
```

### **Ví dụ 4: Thêm quận mới vào nội thành HCM**

```php
// TÌM:
'hcm_inner' => array(
    'name' => 'Nội thành HCM',
    'states' => array( 'HOCHIMINH', 'SG' ),
    'districts' => array(
        'Quận 1', 'Quận 2', 'Quận 3', 'Quận 4', 'Quận 5', 
        'Quận 6', 'Quận 7', 'Quận 8', 'Quận 10', 'Quận 11',
        'Quận Tân Bình', 'Quận Bình Thạnh', 'Quận Phú Nhuận',
        'Quận Gò Vấp', 'Quận Tân Phú',
        // ← THÊM QUẬN MỚI Ở ĐÂY
    ),
),

// ĐỔI THÀNH:
'hcm_inner' => array(
    'name' => 'Nội thành HCM',
    'states' => array( 'HOCHIMINH', 'SG' ),
    'districts' => array(
        'Quận 1', 'Quận 2', 'Quận 3', 'Quận 4', 'Quận 5', 
        'Quận 6', 'Quận 7', 'Quận 8', 'Quận 10', 'Quận 11',
        'Quận Tân Bình', 'Quận Bình Thạnh', 'Quận Phú Nhuận',
        'Quận Gò Vấp', 'Quận Tân Phú',
        'Quận 9', // ← THÊM QUẬN 9 VÀO NỘI THÀNH (nếu muốn)
    ),
),
```

---

## 🔍 DEBUGGING

### **Kiểm tra xem shipping có hiển thị đúng không:**

1. **Vào trang Checkout**
2. **Chọn tỉnh/thành phố** từ dropdown
3. **Nhập quận/huyện**
4. **Xem phần "Phương thức vận chuyển"** bên dưới

### **Nếu không hiển thị đúng:**

1. Check console browser có lỗi JavaScript không
2. Check file `checkout-fields-custom.php` có syntax error không
3. Clear cache (WooCommerce, WordPress, Browser)
4. Thử với tỉnh/quận khác

### **Debug log:**

Thêm code này vào function `add_location_based_shipping_rates()` để xem zone nào được chọn:

```php
// Thêm sau line: $current_zone = $zone_key;
error_log( 'Selected zone: ' . $zone_key . ' for state: ' . $state . ' city: ' . $city );
```

Sau đó xem log tại: `wp-content/debug.log`

---

## 💡 NOTES QUAN TRỌNG

1. **Plugin devvn-woo-address-selectbox BẮT BUỘC:**
   - Cung cấp dropdown tỉnh/thành phố
   - Tự động load quận/huyện
   - Không có plugin thì không có select option

2. **State codes:**
   - Plugin dùng: `HOCHIMINH`, `HANOI`, `DANANG`
   - Code của tôi hỗ trợ cả 2: Plugin codes + Fallback codes (`SG`, `HNI`, `DNA`)

3. **Priority:**
   - Plugin filter: 99999
   - Code của tôi: 999999999 (chạy sau plugin)

4. **Tương thích:**
   - Code không override fields mà plugin tạo
   - Chỉ customize priority, labels, classes

---

**Version:** 2.0.0  
**Compatible with:** devvn-woo-address-selectbox plugin  
**Last Updated:** April 22, 2026
