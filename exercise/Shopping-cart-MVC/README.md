## Mô tả
Dự án này là hệ thống bán hàng có giỏ hàng, được chuyển đổi từ hệ thống cũ sử dụng dữ liệu mảng cứng và session (không lưu vào database) sang kiến trúc MVC, đồng thời thiết kế database quan hệ gồm nhiều bảng liên kết (`categories`, `products`, `orders`, `order_items`) — khi khách hàng checkout, hệ thống lưu lại thông tin đơn hàng, sản phẩm đã mua và hình thức thanh toán vào database.
## Tính năng 
- Xem danh sách sản phẩm theo danh mục (lọc theo cat_id)
- Xem chi tiết 1 sản phẩm
- Thêm sản phẩm vào giỏ hàng (lưu trong session)
- Xem giỏ hàng, cập nhật số lượng, xóa 1 sản phẩm / xóa toàn bộ giỏ hàng
- Checkout: điền thông tin khách hàng + hình thức thanh toán → lưu đơn hàng
- Gửi email xác nhận đơn hàng cho khách (PHPMailer)

## Thiết kế Database
- `categories`: dùng để lưu danh mục sản phẩm
- `products`: dùng để lưu thông tin chi tiết của từng sản phẩm, liên kết tới `categories` qua cột `cat_id`
- `orders`: dùng để lưu họ tên,số điện thoại,email, hình thức thanh toán,ngày giờ đặt hàng
- `order_items`: dùng để lưu các sản phẩm trong đơn hàng mà các khách hàng đã mua , liên kết tới `orders` qua `order_id` và tới `products` qua `product_id`
## Cấu trúc Module
- `home`:  hiển thị trang chủ
- `product`: Xem danh sách sản phẩm theo danh mục và xem chi tiết 1 sản phẩm
- `cart`: addAction (thêm 1 sản phẩm vào giỏ hàng), showAction (hiển thị giỏ hang hiện tại), updateAction (Cập nhật số lượng sản phẩm trong giỏ), delete_itemAction (xóa 1 sản phẩm ra khỏi giỏ hàng), delete_allAction (xóa toàn bộ giỏ hàng)
- `order`: checkoutAction (hiển thị form nhập thông tin khách hàng), saveAction (lưu đơn hàng vào DB và gửi email xác nhận)
- `page`: hiển thị nội dung trang tĩnh (giới thiệu, liên hệ)
**Ghi chú kiến trúc**: Các hàm xử lý sản phẩm, danh mục và giỏ hàng được đặt ở Helper (không phải Model) vì các hàm này có thể được gọi ở các modules khác nhau trong toàn bộ dự án.

