# Security Notes

## 1. Số lượng âm trong giỏ hàng
- **Lỗi:** `update_cart()` lưu thẳng số lượng người dùng gửi lên.
- **Vì sao nguy hiểm:** Kẻ tấn công có thể gửi `qty=-3` để giảm tổng tiền,
  khiến cửa hàng thu thiếu tiền.
- **Cách sửa:** Chỉ nhận số nguyên từ 1 đến 99, giá trị khác bị bỏ qua.
## 2. Vượt giới hạn số lượng khi thêm vào giỏ
- **Lỗi:** `add_cart()` cộng thêm 1 mỗi lần bấm nhưng không kiểm tra giới hạn.
- **Vì sao nguy hiểm:** Kẻ xấu có thể thêm số lượng rất lớn rồi đặt hàng,
  khiến cửa hàng nhận đơn không thể giao.
- **Cách sửa:** Trong `add_cart()`, kiểm tra `$qty` sau khi đã cộng thêm 1,
  nếu vượt `MAX_QTY_PER_ITEM` thì dừng và không lưu vào giỏ.