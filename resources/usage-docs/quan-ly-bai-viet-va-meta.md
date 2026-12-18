# Quản lý bài viết, tạo ảnh và gửi Meta

Mở **☰ → Quản lý bài viết** trong app desktop để quản lý nội dung Fanpage. Dữ liệu bài viết lưu trong SQLite cục bộ, không cần XAMPP/MySQL.

## Viết nội dung mới

- Khi model viết xong, bài được lưu trực tiếp vào trang Quản lý bài viết và app tự mở đúng bài đó.
- Mỗi bài có sẵn **Prompt ảnh** tiếng Anh để dùng khi tạo ảnh minh họa.
- Trang bài viết có các thao tác **Xem**, **Sửa**, **Xóa**. Popup **Xem** có thêm **Tạo ảnh**, **Sửa**, **Gửi lên Meta**.
- Ảnh (nếu có) hiển thị rộng ngay trong bài.
- App lưu lịch sử chủ đề 31 ngày để lượt viết sau không lặp lại chủ đề cũ; lịch sử tự cập nhật khi lưu bài và tự xóa mục quá 31 ngày.
- Tên thương hiệu và website lấy từ phần **Giọng thương hiệu** trong cài đặt bài viết, không hard-code. Khi tạo ảnh, prompt được tự thêm yêu cầu đặt tên ở góc trên bên phải và website ở chân ảnh.

## Tạo ảnh cho bài viết

- Chọn model tạo ảnh trong **Cài đặt → Model tạo ảnh** (các nhà cung cấp đã có khóa và đang hiện: OpenAI, Gemini, Qianwen, OpenRouter, KiraAI…).
- Bấm **Tạo ảnh** trong bài để gửi đúng Prompt ảnh của bài tới model đã chọn. App không tự tạo ảnh khi viết bài.
- Mỗi ảnh tạo bằng model đám mây đều có thể phát sinh chi phí theo bảng giá nhà cung cấp.
- Ảnh đã tạo được lưu trong thư viện ảnh của app và có thể dùng lại trong bài viết hoặc trang Tạo ảnh & video.

## Gửi bài lên Meta/Facebook

1. Cấu hình trong **Cài đặt → Khóa API** nhóm **Bài viết**: Tên fanpage, **ID fanpage**, **Page Access Token** và **Meta App Secret** (nếu cần).
2. Mở bài viết → **Xem** → **Gửi lên Meta**.
3. Nội dung gửi Meta tự bỏ số nguồn/citation; nguồn tham khảo vẫn được lưu riêng trong bài.
4. Kiểm tra trạng thái và lỗi trả về từ Meta hiển thị trong app để xử lý quyền hoặc token.

## Mẹo

- Soạn trước nhiều bài trong ngày rồi lên lịch đăng thủ công trên Facebook để kiểm soát nội dung.
- Luôn đọc lại bài và ảnh trước khi gửi lên fanpage; bạn chịu trách nhiệm về nội dung đăng tải.
- Nếu nút **Tạo ảnh** hoặc **Gửi lên Meta** báo lỗi, kiểm tra khóa API/Meta, hạn mức và kết nối mạng.
