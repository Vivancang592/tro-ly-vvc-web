# Quản lý bài viết, tạo ảnh và gửi Meta

Mở **☰ → Quản lý bài viết** trong ứng dụng để quản lý nội dung Fanpage. Dữ liệu bài viết được lưu trên máy của bạn, không cần cài thêm cơ sở dữ liệu hay máy chủ.

## Viết nội dung mới

- Khi trợ lý viết xong, bài viết được lưu trực tiếp vào trang **Quản lý bài viết** và ứng dụng tự mở đúng bài đó.
- Mỗi bài có sẵn phần gợi ý **Prompt ảnh** bằng tiếng Anh để dùng khi tạo ảnh minh họa.
- Trang bài viết có các thao tác **Xem**, **Sửa**, **Xóa**. Cửa sổ **Xem** có thêm **Tạo ảnh**, **Sửa** và **Gửi lên Meta**.
- Ảnh (nếu có) được hiển thị rộng ngay trong bài.
- Ứng dụng lưu lịch sử chủ đề trong 31 ngày để các lượt viết sau không lặp lại chủ đề cũ; lịch sử tự cập nhật khi lưu bài và tự xóa mục quá 31 ngày.
- Tên thương hiệu và website được lấy theo phần **Giọng thương hiệu** trong cài đặt bài viết. Khi tạo ảnh, gợi ý ảnh được tự thêm yêu cầu đặt tên ở góc trên bên phải và website ở chân ảnh.

## Tạo ảnh cho bài viết

- Chọn model tạo ảnh trong **Cài đặt → Model tạo ảnh** (các nhà cung cấp đã có khóa và đang bật, như OpenAI, Google Gemini, Qianwen, OpenRouter, KiraAI…).
- Bấm **Tạo ảnh** trong bài để gửi đúng Prompt ảnh của bài tới model đã chọn. Ứng dụng không tự tạo ảnh khi viết bài.
- Mỗi ảnh tạo bằng model đám mây có thể phát sinh chi phí theo bảng giá của nhà cung cấp.
- Ảnh đã tạo được lưu trong **Thư viện** của ứng dụng và có thể dùng lại trong bài viết hoặc trang **Tạo ảnh & video**.

## Gửi bài lên Meta/Facebook

1. Vào **Cài đặt → Khóa API**, phần thông tin Meta/Facebook: nhập **Tên fanpage**, **ID fanpage**, **Page Access Token** và **Meta App Secret** (nếu ứng dụng Meta của bạn yêu cầu). Đường dẫn lấy các thông tin này có trong bài viết hướng dẫn ở chuyên mục **Nhà cung cấp model**.
2. Mở bài viết → **Xem** → **Gửi lên Meta**.
3. Nội dung gửi Meta tự bỏ phần trích dẫn nguồn; nguồn tham khảo vẫn được lưu riêng trong bài.
4. Kiểm tra trạng thái và thông báo lỗi Meta hiển thị trong ứng dụng để xử lý quyền hoặc token.

## Mẹo

- Soạn trước nhiều bài trong ngày rồi đăng thủ công trên Facebook để kiểm soát nội dung.
- Luôn đọc lại bài và ảnh trước khi gửi lên fanpage; bạn chịu trách nhiệm về nội dung đăng tải.
- Nếu nút **Tạo ảnh** hoặc **Gửi lên Meta** báo lỗi, hãy kiểm tra khóa API/Meta, hạn mức tài khoản và kết nối mạng.
