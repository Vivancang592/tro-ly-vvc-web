# Nhập khóa API và kết nối model

Trợ Lý Vvc sử dụng khóa API của riêng bạn (mô hình BYOK — bạn tự cung cấp khóa). Ứng dụng không bán khóa API và không thu phí sử dụng model; chi phí phát sinh do nhà cung cấp model thu theo tài khoản của bạn.

## Lấy khóa API ở đâu

1. Mở **☰ → Cài đặt → Khóa API**.
2. Bấm nút **Xem hướng dẫn lấy khóa**. Nút này mở bài viết **Nơi lấy khóa API cho các nhà cung cấp model** trong chuyên mục **Nhà cung cấp model** trên website: [vvc.ai.vn/blog?chuyen-muc=nha-cung-cap-model](https://vvc.ai.vn/blog?chuyen-muc=nha-cung-cap-model).
3. Trong bài viết, chọn nhà cung cấp bạn muốn dùng và bấm đường dẫn tương ứng để mở trang đăng ký/đăng nhập của nhà cung cấp đó.
4. Tạo khóa API mới trên trang nhà cung cấp, sao chép khóa rồi quay lại ứng dụng. Lưu ý: bài viết có thể chứa một số liên kết giới thiệu; giá bạn trả cho nhà cung cấp không thay đổi khi dùng các liên kết này.

## Nhập khóa API trong ứng dụng

1. Mở **☰ → Cài đặt → Khóa API**.
2. Tìm nhà cung cấp bạn muốn dùng và dán khóa API vào ô tương ứng.
3. Bấm **Lưu**. Khóa được mã hóa bằng Windows và chỉ lưu trên máy của bạn; khóa không được gửi lên website hoặc extension. Sau khi lưu khóa, ứng dụng tạm dừng dịch vụ nền để áp dụng cấu hình mới.
4. Quay lại tab **Chung** và bấm **Kiểm tra kết nối** để tải lại danh sách model.

Bạn có thể ẩn một nhà cung cấp khỏi ô chọn model bằng biểu tượng con mắt mà không cần xóa khóa, ví dụ khi tài khoản tạm hết hạn mức.

## Các nhà cung cấp được hỗ trợ

| Nhà cung cấp | Dùng cho |
|---|---|
| OpenAI | Chat, tạo ảnh, tạo video |
| Anthropic (Claude) | Chat |
| Google Gemini | Chat, tạo ảnh, tạo video |
| OpenRouter | Chat, tạo ảnh |
| Groq | Chat |
| KiraAI | Chat, tạo ảnh, tạo video |
| Qianwen | Chat, tạo ảnh, tạo video |
| Mistral AI | Chat |
| DeepSeek | Chat |

Ngoài ra còn có các khóa tùy chọn:

- **Tra cứu web**: Tavily, Brave Search hoặc Serper giúp trợ lý tìm kiếm ổn định hơn. Nếu chưa nhập khóa tra cứu, ứng dụng vẫn tìm kiếm bằng Google và tự chuyển sang DuckDuckGo khi cần.
- **Meta/Facebook** (cho trang Quản lý bài viết): **ID fanpage**, **Page Access Token** (cần quyền `pages_manage_posts`) và **Meta App Secret** (chỉ cần khi ứng dụng Meta của bạn bật yêu cầu App Secret).
- **Model chạy trên máy**: nếu bạn cài sẵn **Ollama** hoặc **LM Studio**, ứng dụng có thể dùng model cục bộ mà không cần khóa API.

## Kiểm tra kết nối

1. Trong **Cài đặt → Chung**, bấm **Kiểm tra kết nối**.
2. Mở ô chọn model để xem danh sách model khả dụng: model đám mây hiển thị trước, model chạy trên máy được ghi chú là phương án dự phòng ở cuối danh sách.
3. Nếu danh sách trống, hãy kiểm tra lại khóa, hạn mức tài khoản và kết nối mạng; sau khi sửa khóa, bấm **Kiểm tra kết nối** lại.

## Lưu ý bảo mật

- Không dán khóa API vào chat, tin nhắn hoặc gửi qua mạng xã hội.
- Nếu lỡ để lộ khóa, hãy thu hồi khóa trên trang quản lý của nhà cung cấp và tạo khóa mới.
- Với khóa Meta/Facebook, chỉ cấp các quyền tối thiểu cần thiết cho fanpage của bạn.
