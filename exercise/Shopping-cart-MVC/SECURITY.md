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
  ## 3. Xóa nhầm cả giỏ hàng khi thiếu id
- **Lỗi:** Khi `$id` rỗng, `delete_cart_item()` xóa toàn bộ giỏ hàng
  và không tính lại tổng tiền.
- **Vì sao nguy hiểm:** Khách chỉ cần mở một đường link thiếu id là mất hết
  sản phẩm đã chọn, trong khi tổng tiền vẫn hiện số cũ.
- **Cách sửa:** Kiểm tra sản phẩm có trong giỏ không, nếu không thì dừng hàm
  và giữ nguyên giỏ hàng.