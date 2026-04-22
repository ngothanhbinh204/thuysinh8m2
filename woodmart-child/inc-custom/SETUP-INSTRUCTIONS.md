# HƯỚNG DẪN SETUP - CHECKOUT CUSTOM

## ✅ ĐÃ HOÀN THÀNH

### **1. Gộp Họ và Tên thành 1 field**
- Checkout chỉ hiển thị 1 field "Họ và tên"
- Tự động tách thành first_name/last_name khi lưu đơn hàng

### **2. Thứ tự fields**
```
1. Họ và tên
2. Tên công ty (tuỳ chọn)
3. Email
4. Số điện thoại
5. Tỉnh/Thành phố (dropdown)
6. Quận/Huyện
7. Địa chỉ
```

### **3. Đã bỏ fields không cần**
- ❌ Quốc gia
- ❌ Mã bưu điện
- ❌ Address 2

### **4. Shipping thông minh theo địa chỉ**
Hệ thống tự động hiển thị shipping methods phù hợp:

#### **Nội thành HCM:**
- Hỏa tốc 1 buổi: 50,000đ (Note: Đơn sau 14h giao sáng hôm sau)
- 1 buổi - 1 ngày: 30,000đ

#### **Ngoại thành HCM:**
- 1 buổi - 1 ngày: 30,000đ
- 1-2 ngày: 25,000đ

#### **Miền Nam:**
- 1-2 ngày: 40,000đ

#### **Miền Bắc:**
- 3-5 ngày: 60,000đ (Note: Cây cá phần lớn không giao được)

### **5. Nhận tại cửa hàng**
- Tự động ẨN fields địa chỉ
- HIỆN thông tin cửa hàng (địa chỉ, SĐT, giờ làm việc, ghi chú)

---

## 🚀 CẦN SETUP NGAY

### **BƯỚC 1: Nhập thông tin cửa hàng & Shipping**

**Vào:** `WooCommerce → Settings → General`

**Kéo xuống phần:**

#### **A. Thông tin cửa hàng (cho Giao hàng tại cửa hàng)**

1. **Địa chỉ cửa hàng:** Số 123 Đường ABC, Phường XYZ, Quận 1, TP.HCM
2. **Số điện thoại:** 0123 456 789
3. **Giờ làm việc:** 
   ```
   Thứ 2 - Thứ 7: 8:00 - 18:00<br>Chủ nhật: 9:00 - 17:00
   ```
4. **Ghi chú lấy hàng:** Vui lòng ghi chú khoảng thời gian bạn sẽ ghé lấy hàng...

#### **B. Cài đặt phương thức vận chuyển**

**📌 QUAN TRỌNG:** Đây là nơi bạn chỉnh sửa giá, tên, ghi chú của các phương thức shipping!

**1. Hỏa tốc 1 buổi (CHỈ nội thành HCM)**
- **Tên hiển thị:** Hỏa tốc 1 buổi
- **Giá (VNĐ):** 50000
- **Ghi chú:** Đơn lên sau 14h00 có thể giao vào sáng hôm sau

**2. 1 buổi - 1 ngày (Toàn HCM)**
- **Tên hiển thị:** 1 buổi - 1 ngày
- **Giá (VNĐ):** 30000
- **Ghi chú:** (để trống nếu không cần)

**3. 1-2 ngày (Ngoại thành HCM + Miền Nam)**
- **Tên hiển thị:** 1-2 ngày
- **Giá cho Ngoại thành HCM:** 25000
- **Giá cho Miền Nam:** 40000
- **Ghi chú:** (để trống nếu không cần)

**4. 3-5 ngày (Miền Bắc)**
- **Tên hiển thị:** 3-5 ngày
- **Giá (VNĐ):** 60000
- **Ghi chú:** Cây cá phần lớn không giao được

**💡 Lưu ý:**
- Giá nhập theo đơn vị VNĐ (không cần dấu phẩy)
- Có thể dùng thẻ HTML trong "Ghi chú" (ví dụ: `<br>` để xuống dòng)
- Thay đổi sẽ áp dụng ngay lập tức cho checkout

**🎯 Bấm "Save changes" khi xong!**

---

**Đi đến:** WooCommerce → Settings → General

**Kéo xuống phần:** "Thông tin cửa hàng (cho Local Pickup)"

**Nhập 4 fields:**
1. **Địa chỉ cửa hàng** - Địa chỉ đầy đủ
2. **Số điện thoại** - SĐT liên hệ
3. **Giờ làm việc** - Dùng `<br>` để xuống dòng
4. **Ghi chú lấy hàng** - Lưu ý cho khách

**Nhấn:** "Save changes"

---

### **BƯỚC 2: Setup WooCommerce Shipping**

**Đi đến:** WooCommerce → Settings → Shipping

#### **2.1. Tạo Shipping Zone "Việt Nam"**
1. Click "Add shipping zone"
2. Zone name: "Việt Nam"
3. Zone regions: Chọn "Vietnam"

#### **2.2. Thêm Shipping Methods**
Trong zone "Việt Nam", thêm 2 methods:

**Method 1: Local Pickup**
- Click "Add shipping method"
- Chọn "Local pickup"
- Method title: **"Nhận tại cửa hàng"**
- Cost: **0** (hoặc để trống)
- Save

**Method 2: Flat Rate**
- Click "Add shipping method"
- Chọn "Flat rate"
- Method title: **"Giao hàng tận nơi"**
- Cost: Để **0** (giá sẽ tính theo địa chỉ tự động)
- Save

**Lưu ý:** Giá ship sẽ tự động thay đổi dựa trên địa chỉ khách hàng nhập.

---

## 🧪 TEST CHỨC NĂNG

### **Test 1: Merge Họ Tên**
1. Vào trang Checkout
2. Chỉ thấy 1 field "Họ và tên"
3. Nhập: "Nguyễn Văn A"
4. Đặt hàng thành công
5. Check trong Admin Orders: First name = "Nguyễn Văn", Last name = "A"

### **Test 2: Shipping theo địa chỉ HCM nội thành**
1. Chọn Tỉnh: **"Hồ Chí Minh"**
2. Nhập Quận: **"Quận 1"**
3. Phải thấy:
   - ○ Hỏa tốc 1 buổi (50,000đ)
     <small>(Đơn lên sau 14h00...)</small>
   - ○ 1 buổi - 1 ngày (30,000đ)

### **Test 3: Shipping theo địa chỉ HCM ngoại thành**
1. Chọn Tỉnh: **"Hồ Chí Minh"**
2. Nhập Quận: **"Quận 9"** hoặc **"Thủ Đức"**
3. Phải thấy:
   - ○ 1 buổi - 1 ngày (30,000đ)
   - ○ 1-2 ngày (25,000đ)

### **Test 4: Shipping miền Nam**
1. Chọn Tỉnh: **"Đà Nẵng"** hoặc **"Cần Thơ"**
2. Phải thấy:
   - ○ 1-2 ngày (40,000đ)

### **Test 5: Shipping miền Bắc**
1. Chọn Tỉnh: **"Hà Nội"**
2. Phải thấy:
   - ○ 3-5 ngày (60,000đ)
     <small>(Cây cá phần lớn không giao được)</small>

### **Test 6: Local Pickup**
1. Chọn "Nhận tại cửa hàng"
2. Tất cả fields địa chỉ phải **TỰ ĐỘNG ẨN**
3. Phải HIỆN box thông tin cửa hàng với:
   - 📍 Địa chỉ
   - 📞 Số điện thoại
   - 🕐 Giờ làm việc
   - 📝 Ghi chú

---

## ⚙️ CUSTOMIZE SAU NÀY

### **Edit giá ship:**
File: `woodmart-child/inc-custom/checkout-fields-custom.php`

Tìm function `get_custom_shipping_config()` (khoảng line 270-400)

```php
'cost' => 50000,  // ← Đổi giá ở đây
'label' => 'Hỏa tốc 1 buổi',  // ← Đổi tên
'note' => '...',  // ← Đổi note
```

### **Edit thông tin cửa hàng:**
Vào: WooCommerce → Settings → General → Thông tin cửa hàng

### **Thêm/bớt quận:**
File: `checkout-fields-custom.php`

Tìm `'districts' => array(` và thêm/bớt tên quận

### **Thêm tỉnh vào zone:**
File: `checkout-fields-custom.php`

Tìm `'states' => array(` trong mỗi zone và thêm code tỉnh

---

## 📚 TÀI LIỆU THAM KHẢO

- **CHECKOUT-FIELDS-GUIDE.md** - Hướng dẫn chi tiết customization
- **checkout-fields-custom.php** - File code chính
- **checkout-custom.css** - Styling cho checkout

---

## 🆘 TROUBLESHOOTING

### **Shipping không hiển thị đúng**
- Kiểm tra đã setup Shipping Zone "Việt Nam" chưa
- Kiểm tra đã thêm "Flat rate" method chưa
- Clear cart và thử lại

### **Thông tin cửa hàng không hiện**
- Kiểm tra đã nhập trong WooCommerce Settings chưa
- Kiểm tra đã chọn "Local Pickup" chưa

### **Fields địa chỉ không ẩn**
- Check JavaScript console có lỗi không
- Clear browser cache
- Thử trên trình duyệt khác

---

## 💡 NOTES

- Giá ship tự động theo địa chỉ, không cần setup thủ công
- Có thể edit giá/tên shipping bất cứ lúc nào trong code
- Thông tin cửa hàng edit qua WooCommerce Settings, không cần đụng code
- Mobile responsive đã được xử lý

---

**Version:** 1.0.1  
**Last Updated:** April 22, 2026  
**File:** `woodmart-child/inc-custom/checkout-fields-custom.php`
