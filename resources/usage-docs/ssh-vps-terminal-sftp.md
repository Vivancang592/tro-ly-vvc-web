# SSH / VPS: Terminal và SFTP

Mở **☰ → SSH / VPS** trong app desktop để quản lý máy chủ Linux từ xa qua SSH.

## Kết nối

1. Tạo hoặc chọn profile máy chủ (host, cổng, user, xác thực bằng mật khẩu hoặc khóa riêng).
2. Ở lần kết nối đầu, kiểm tra và xác nhận **host key fingerprint** để tránh tấn công xen giữa.
3. Tab **Terminal** chạy lệnh trực tiếp; tab **Tệp & soạn thảo** duyệt và sửa tệp qua SFTP.

## Giao diện

- **Menu trái** và **inspector phải** kéo giãn/thu gọn được; tab **Terminal** và **Tệp & soạn thảo** kéo đổi thứ tự; cây tệp kéo đổi độ rộng.
- Mỗi profile trong danh sách có nút **×** để xóa nhanh (app hỏi xác nhận trước khi xóa).
- Inspector hiển thị host/user/xác thực/host key, kích thước terminal, thư mục/tệp đang mở, kích thước/hash/trạng thái và form cấu hình.
- Cuối sidebar trái có mục **Tài nguyên máy chủ**: CPU (model, số nhân, mức sử dụng, load), RAM, ổ đĩa `/`, hệ điều hành, kernel và uptime; bấm **Làm mới** để đọc lại. Dữ liệu chỉ đọc từ `/proc` và `df`, không chạy nền.

## Quản lý tệp và soạn thảo

- Tab **Tệp & soạn thảo** cho phép lên thư mục/home, tải lại, tạo thư mục, tải tệp lên và tải tệp về qua SFTP.
- Checkbox vuông bên phải bật/tắt hiển thị tệp ẩn.
- Ô đường dẫn bên dưới cho phép nhập đường dẫn rồi nhấn **Enter** để mở thư mục hoặc mở thẳng tệp.
- Editor tô màu cú pháp theo loại tệp; sửa nội dung và nhấn **Ctrl+S** để lưu. Mỗi lần lưu có kiểm tra hash và tạo bản sao lưu trong `~/.vvc-backups` trên máy chủ. Tệp nhị phân hoặc không phải UTF-8 chỉ mở để xem.

## Trợ lý điều khiển qua Gateway

Khi bạn yêu cầu bằng ngôn ngữ tự nhiên (ví dụ “SSH tới JP NAST”), model có thể tự tìm profile theo tên/host/IP, kết nối và mở trang SSH đúng profile.

- `ssh_open_session`, `ssh_system_info`, `ssh_list_dir`, `ssh_read_file`, `ssh_write_file` dùng qua Gateway.
- `ssh_accept_host_key` để xác nhận host key mới (luôn cần phê duyệt).
- Ghi tệp luôn cần phê duyệt và cảnh báo đường dẫn nhạy cảm như `.ssh`, `/etc/sudoers`, `.env`.
- `ssh_exec` vẫn cần phê duyệt từng lệnh.

## An toàn

- Output SSH và nội dung tệp được che các mẫu mật khẩu/token/private key/URI có mật khẩu trước khi gửi model và ghi audit; chat cũng tự che các giá trị này.
- Không dán mật khẩu/khóa riêng vào chat; hãy dùng cấu hình xác thực của profile.
- Chỉ kết nối tới máy chủ bạn được phép quản trị.
