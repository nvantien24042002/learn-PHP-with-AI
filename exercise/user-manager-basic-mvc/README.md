# User Manager Basic MVC

## Mô tả
Dự án này là bài tập nhỏ chuyển từ một hệ thống cũ dùng mảng session đơn giản sang kiến trúc MVC. Dự án này đã phát hiện và vá bảo mật từ hệ thống gốc.

## Tính năng
- Đăng nhập: Khi người dùng nhập username sai định dạng thì hệ thống sẽ báo sai định dạng cho dù mật khẩu đã đúng, khi người dùng nhập đúng định dạng nhưng tài khoản không tồn tại trong hệ thống thì hệ thống báo "Tài khoản không tồn tại trên hệ thống"
- Trang chào mừng: Trang chào mừng người đăng nhập
- Đăng xuất: trang đăng xuất
- Ghi nhớ đăng nhập: Ghi nhớ đăng nhập khi chọn ghi nhớ đăng nhập người dùng có thể đóng trình duyệt có thể vào lại được trang chào mừng và không cần đăng nhập lại

## Bảo mật đã vá

1. **Path Traversal**: Hệ thống gốc lấy trang qua `$_GET['page']` và ghép thẳng vào đường dẫn include, cho phép dùng `../` để truy cập file ngoài ý muốn. Ở bản MVC, lỗ hổng này được giảm thiểu vì path bị kẹp cứng giữa các đoạn cố định (`/controllers/` và `Controller.php`), khiến việc thoát ra ngoài thư mục dự định khó khả thi hơn.

2. **Remember-me cookie giả mạo được**: Hệ thống gốc lưu trực tiếp username vào cookie `remember_me`, nên attacker chỉ cần tự set cookie đó là đăng nhập được mà không cần mật khẩu. Bản vá: thay vì lưu username vào cookie, lưu một mã token ngẫu nhiên (không đoán được) vào cookie, đồng thời lưu token đó vào cột `remember_token` trong DB. Khi người dùng quay lại, hệ thống tra token trong DB để xác thực, thay vì tin tưởng mù quáng vào cookie.

## Công nghệ sử dụng
- PHP (thuần, không dùng framework)
- MySQL
- Kiến trúc MVC tự xây dựng (core/, modules/, helper/)

## Cách cài đặt/chạy
1. Clone repo mvc gốc về.
2. Tạo database `mvc` rồi tạo bảng `users` bên trong.
3. Sửa file `config.php` và `database.php`.
4. Dùng file `test_hash.php` tạm để lấy `password_hash`.
5. Insert 1 user vào DB bằng cách chèn thủ công trên phpMyAdmin.