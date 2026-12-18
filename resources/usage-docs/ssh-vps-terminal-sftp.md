# SSH / VPS: kết nối, Terminal và quản lý tệp

Mở **☰ → SSH / VPS** trong ứng dụng để quản lý máy chủ Linux từ xa qua SSH.

## Kết nối

1. Tạo hoặc chọn hồ sơ máy chủ (địa chỉ máy chủ, cổng, tài khoản, xác thực bằng mật khẩu hoặc khóa riêng).
2. Ở lần kết nối đầu, kiểm tra và xác nhận **dấu vân tay khóa máy chủ (host key fingerprint)** để tránh kết nối nhầm hoặc bị tấn công xen giữa.
3. Tab **Terminal** để chạy lệnh trực tiếp; tab **Tệp & soạn thảo** để duyệt và sửa tệp trên máy chủ.

## Giao diện

- **Menu trái** và **bảng thông tin bên phải** có thể kéo giãn hoặc thu gọn; tab **Terminal** và **Tệp & soạn thảo** kéo đổi thứ tự được; cây tệp kéo đổi độ rộng được.
- Mỗi hồ sơ trong danh sách có nút **×** để xóa nhanh (ứng dụng sẽ hỏi xác nhận trước khi xóa).
- Bảng thông tin hiển thị máy chủ/tài khoản/xác thực/host key, kích thước terminal, thư mục hoặc tệp đang mở, kích thước/tình trạng tệp và biểu mẫu cấu hình.
- Cuối menu trái có mục **Tài nguyên máy chủ**: CPU (model, số nhân, mức sử dụng, tải), RAM, ổ đĩa `/`, hệ điều hành, phiên bản nhân và thời gian hoạt động; bấm **Làm mới** để đọc lại. Thông tin chỉ được đọc khi bạn yêu cầu, không chạy nền.

## Quản lý tệp và soạn thảo

- Tab **Tệp & soạn thảo** cho phép lên thư mục/home, tải lại, tạo thư mục, tải tệp lên và tải tệp về qua SFTP.
- Ô chọn **tệp ẩn** bên phải bật/tắt hiển thị các tệp ẩn.
- Ô đường dẫn phía dưới cho phép nhập đường dẫn rồi nhấn **Enter** để mở thư mục hoặc mở thẳng tệp.
- Trình soạn thảo tô màu cú pháp theo loại tệp; sửa nội dung và nhấn **Ctrl+S** để lưu. Mỗi lần lưu, ứng dụng kiểm tra thay đổi và tạo bản sao lưu trong `~/.vvc-backups` trên máy chủ. Tệp nhị phân hoặc tệp không phải UTF-8 chỉ mở để xem.

## Nhờ trợ lý hỗ trợ SSH

Khi bạn yêu cầu bằng ngôn ngữ tự nhiên (ví dụ “SSH tới máy chủ JP NAST”), trợ lý có thể tự tìm hồ sơ theo tên/địa chỉ, kết nối và mở trang SSH đúng hồ sơ.

- Trợ lý có thể xem thông tin máy chủ, duyệt thư mục và đọc tệp khi bạn yêu cầu.
- Xác nhận khóa máy chủ mới, ghi tệp hoặc chạy lệnh trên máy chủ luôn cần bạn phê duyệt.
- Đường dẫn nhạy cảm như `.ssh`, `/etc/sudoers` hoặc `.env` sẽ được cảnh báo trước khi ghi.

## An toàn

- Nội dung SSH và nội dung tệp được che các thông tin mật khẩu, token, khóa riêng hoặc đường dẫn có mật khẩu trước khi gửi cho model và ghi nhật ký; khung chat cũng tự che các giá trị này.
- Không dán mật khẩu hoặc khóa riêng vào chat; hãy nhập vào phần cấu hình xác thực của hồ sơ.
- Chỉ kết nối tới máy chủ mà bạn được phép quản trị.
