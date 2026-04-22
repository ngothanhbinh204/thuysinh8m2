# 🚚 CÁCH CHỈNH SỬA GIÁ VÀ TÊN SHIPPING

## ⚠️ ĐỪNG SỬA CODE!

Tất cả thông tin về shipping (giá, tên, ghi chú) giờ đây có thể chỉnh sửa dễ dàng qua **WooCommerce Settings**.

---

## 📍 CÁCH TRUY CẬP

1. **Đăng nhập WordPress Admin**
2. **Vào:** `WooCommerce → Settings → General`
3. **Kéo xuống:** Phần "Cài đặt phương thức vận chuyển"

---

## ✏️ CÓ THỂ CHỈNH SỬA GÌ?

### **1. Hỏa tốc 1 buổi** (CHỈ nội thành HCM - 15 quận)

| Field | Giá trị mặc định | Có thể thay đổi |
|-------|------------------|-----------------|
| **Tên hiển thị** | Hỏa tốc 1 buổi | ✅ |
| **Giá (VNĐ)** | 50,000 | ✅ |
| **Ghi chú** | Đơn lên sau 14h00... | ✅ |

**Áp dụng cho:** Quận 1-8, 10, 11, Tân Bình, Bình Thạnh, Phú Nhuận, Gò Vấp, Tân Phú

---

### **2. 1 buổi - 1 ngày** (Toàn HCM)

| Field | Giá trị mặc định | Có thể thay đổi |
|-------|------------------|-----------------|
| **Tên hiển thị** | 1 buổi - 1 ngày | ✅ |
| **Giá (VNĐ)** | 30,000 | ✅ |
| **Ghi chú** | (trống) | ✅ |

**Áp dụng cho:** Cả nội thành và ngoại thành HCM

---

### **3. 1-2 ngày** (Ngoại thành HCM + Miền Nam)

| Field | Giá trị mặc định | Có thể thay đổi |
|-------|------------------|-----------------|
| **Tên hiển thị** | 1-2 ngày | ✅ |
| **Giá cho Ngoại thành HCM** | 25,000 | ✅ |
| **Giá cho Miền Nam** | 40,000 | ✅ |
| **Ghi chú** | (trống) | ✅ |

**Lưu ý:** Phương thức này có **2 mức giá** khác nhau:
- **Ngoại thành HCM:** Quận 9, 12, Thủ Đức, Bình Chánh, Hóc Môn... → 25,000đ
- **Miền Nam:** Đà Nẵng, Cần Thơ, Bình Dương, Đồng Nai... → 40,000đ

---

### **4. 3-5 ngày** (Miền Bắc)

| Field | Giá trị mặc định | Có thể thay đổi |
|-------|------------------|-----------------|
| **Tên hiển thị** | 3-5 ngày | ✅ |
| **Giá (VNĐ)** | 60,000 | ✅ |
| **Ghi chú** | Cây cá phần lớn không giao được | ✅ |

**Áp dụng cho:** Hà Nội, Hải Phòng, Quảng Ninh, Bắc Ninh, Hải Dương...

---

## 💡 MẸO NHẬP DỮ LIỆU

### **Giá (VNĐ):**
- Nhập số nguyên, không dấu phẩy
- ✅ Đúng: `50000`
- ❌ Sai: `50,000` hoặc `50.000`

### **Ghi chú:**
- Có thể để trống nếu không cần
- Có thể dùng HTML:
  - `<br>` để xuống dòng
  - `<strong>...</strong>` để in đậm
  - `<em>...</em>` để in nghiêng

**Ví dụ:**
```
Giao hàng nhanh trong ngày<br><strong>Miễn phí</strong> cho đơn từ 500k
```

---

## 📸 SCREENSHOTS

### **Ví dụ form nhập:**

```
┌─────────────────────────────────────────────┐
│ 1. Hỏa tốc 1 buổi (CHỈ nội thành HCM)      │
├─────────────────────────────────────────────┤
│ Tên hiển thị:                               │
│ ┌─────────────────────────────────────────┐ │
│ │ Hỏa tốc 1 buổi                          │ │
│ └─────────────────────────────────────────┘ │
│                                             │
│ Giá (VNĐ):                                  │
│ ┌─────────────────────────────────────────┐ │
│ │ 50000                                   │ │
│ └─────────────────────────────────────────┘ │
│                                             │
│ Ghi chú:                                    │
│ ┌─────────────────────────────────────────┐ │
│ │ Đơn lên sau 14h00 có thể giao vào       │ │
│ │ sáng hôm sau                            │ │
│ └─────────────────────────────────────────┘ │
└─────────────────────────────────────────────┘
```

---

## 🎯 SAU KHI CHỈNH SỬA

1. **Bấm "Save changes"** ở cuối trang
2. **Clear cache** (nếu dùng cache plugin)
3. **Kiểm tra lại** trang Checkout:
   - Thêm 1 sản phẩm vào giỏ
   - Vào trang Checkout
   - Chọn tỉnh/quận khác nhau
   - Xem giá và tên shipping đã cập nhật chưa

---

## ❓ CÂU HỎI THƯỜNG GẶP

### **Q: Tôi có thể thay đổi quận nào được áp dụng shipping không?**
**A:** Hiện tại chưa hỗ trợ qua Settings. Cần sửa code trong file `checkout-fields-custom.php` → function `get_custom_shipping_config()` → mảng `districts`.

### **Q: Tôi có thể thêm phương thức shipping mới không?**
**A:** Hiện tại chưa hỗ trợ qua Settings. Cần sửa code.

### **Q: Giá không hiển thị đúng sau khi chỉnh sửa?**
**A:** 
1. Kiểm tra đã bấm "Save changes" chưa
2. Clear cache WordPress, WooCommerce, Browser
3. Refresh trang Checkout (Ctrl + F5)
4. Kiểm tra lại giá đã nhập đúng format chưa (số nguyên, không dấu phẩy)

### **Q: Tôi muốn tạm tắt một phương thức shipping?**
**A:** Để giá = 0 hoặc để tên = "(Tạm dừng)" để khách thấy nhưng không chọn được.

### **Q: Tôi có thể dùng tiếng Anh thay vì tiếng Việt không?**
**A:** Có! Chỉ cần đổi "Tên hiển thị" sang tiếng Anh. Ví dụ:
- "Hỏa tốc 1 buổi" → "Express Same Day"
- "1 buổi - 1 ngày" → "Same Day Delivery"

---

## 📚 TÀI LIỆU LIÊN QUAN

- **SETUP-INSTRUCTIONS.md** - Hướng dẫn setup toàn bộ hệ thống
- **CHECKOUT-FIELDS-GUIDE.md** - Chi tiết technical về checkout fields
- **SHIPPING-LOGIC-EXPLAINED.md** - Giải thích logic shipping chi tiết

---

**Version:** 1.0.0  
**Last Updated:** April 22, 2026
