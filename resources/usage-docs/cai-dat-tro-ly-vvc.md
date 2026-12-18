# Cài đặt Trợ Lý Vvc trên Windows

Trợ Lý Vvc là ứng dụng Windows miễn phí giúp cửa hàng nhỏ và vừa viết nội dung, tạo ảnh/video, tạo giọng đọc, quản lý bán hàng và thao tác web ngay trên máy của bạn. Bản đóng gói hiện tại là **0.8.9**.

## Yêu cầu

- Windows 10 hoặc Windows 11 (64-bit), WebView2 Runtime (Windows 11 đã có sẵn; bộ cài tự cài bổ sung trên Windows 10 nếu thiếu).
- Không cần Python, XAMPP, MySQL hay PHP khi dùng bản đóng gói.
- Cần ít nhất một khóa API của nhà cung cấp model (OpenAI, Anthropic, Google Gemini, OpenRouter, Groq, KiraAI, Qianwen, Mistral AI hoặc DeepSeek), hoặc Ollama/LM Studio chạy trên máy.
- Kết nối Internet cho lần tải model/giọng đọc đầu tiên và khi bạn gọi model đám mây.

## Các bước cài đặt

1. Mở trang [Tải về](https://vvc.ai.vn/tai-ve) và tải `TroLyVvc-Setup-0.8.9.exe`.
2. Chạy tệp cài đặt. Bộ cài dùng quyền người dùng hiện tại, không cần quyền quản trị; mặc định cài vào `%LOCALAPPDATA%\Programs\TroLyVvc`.
3. Mở **Trợ Lý Vvc** từ Start Menu hoặc desktop. Bản cài chưa có chứng chỉ ký mã nhị phân Windows nên SmartScreen có thể hỏi ở lần đầu; hãy chắc chắn bạn tải từ `vvc.ai.vn`.
4. Ở lần mở đầu tiên, đọc và đồng ý với Thỏa thuận cấp quyền sử dụng (EULA), Điều khoản sử dụng và Chính sách riêng tư.
5. Mở menu **☰ → Cài đặt → Khóa API**, nhập khóa của nhà cung cấp bạn dùng rồi bấm kiểm tra kết nối.
6. Nếu muốn trợ lý đọc và thao tác tab đang mở, cài thêm [extension trình duyệt](https://vvc.ai.vn/docs/cai-extension-trinh-duyet).
7. Kiểm tra cập nhật trong **Cài đặt → Cập nhật**.

## Dữ liệu và sao lưu

- Dữ liệu làm việc (bài viết, media, cấu hình, model VieNeu, gói GPU nếu có) nằm trong `%LOCALAPPDATA%\TroLyVvc`.
- Khóa API được mã hóa bằng Windows DPAPI trong thư mục cấu hình của app; khóa không được gửi về extension hay lên website.
- Trước khi cập nhật, app có thể sao lưu SQLite, cấu hình và khóa đã mã hóa vào `%LOCALAPPDATA%\TroLyVvc\backups`.
- Khi gỡ ứng dụng, bộ gỡ mặc định giữ dữ liệu người dùng; chỉ xóa dữ liệu nếu bạn chọn.

## Kiểm tra nhanh sau khi cài

- Chấm tròn kết nối trong thanh bên hoặc trang chat chuyển xanh.
- Danh sách model hiển thị tên các model khả dụng.
- Gửi thử một tin nhắn; nếu dùng model đám mây, kiểm tra tài khoản nhà cung cấp có hạn mức.
