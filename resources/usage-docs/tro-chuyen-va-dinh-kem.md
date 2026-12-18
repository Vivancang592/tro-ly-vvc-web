# Trò chuyện, đính kèm ảnh/tệp và skill

## Trò chuyện cơ bản

- Gõ tin nhắn rồi nhấn **Enter** để gửi, **Shift+Enter** để xuống dòng.
- Nút gửi đổi thành nút **Dừng** khi model đang trả lời.
- Gõ `/` để chọn skill (ví dụ `/fb-content-plan`). Skill có hiệu lực tới hết cuộc trò chuyện; bấm **×** cạnh tên skill để thoát.
- Lịch sử các phiên chat nằm ở menu **☰** (phía dưới các nút điều hướng); bấm **Hộp thoại mới** để bắt đầu phiên khác.

## Đính kèm ảnh và tệp

- Bấm nút **+** để chọn tệp văn bản (`.txt`, `.md`, `.csv`, `.json`, `.xlsx`, `.xls`, `.docx`, `.pdf`) hoặc ảnh (`.png`, `.jpg`, `.jpeg`, `.webp`, `.gif`).
- Kéo thả tệp/ảnh vào khung nhập hoặc dán ảnh chụp màn hình bằng `Ctrl+V`.
- Dán hoặc kéo một liên kết ảnh (kết thúc bằng `.png`, `.jpg`, `.jpeg`, `.webp`, `.gif`) để đính kèm ảnh từ mạng; kéo liên kết thường sẽ chèn liên kết vào câu chat.
- Giới hạn: mỗi ảnh tối đa **5 MB**, tối đa **4 ảnh** trong một lượt.
- Ảnh chỉ được gửi cho model đám mây; model chạy trên máy sẽ nhận ghi chú thay vì ảnh.

## Dưới mỗi câu trả lời

| Nút | Việc |
|---|---|
| `⧉` | Sao chép nội dung câu trả lời. |
| `🔊` | Đọc to câu trả lời bằng giọng đã chọn; bấm lần nữa để dừng. |
| Tên model | Cho biết model nào đã trả lời, ví dụ `OpenAI · gpt-4o`. |
| `↻ Gửi lại` (dưới tin nhắn của bạn) | Bỏ câu trả lời và các tin phía sau tin nhắn đó rồi gửi lại. |

## Tra cứu web và thao tác trên trang

Trong **☰ → Cài đặt → Chung**:

- **Tra cứu web**: cho trợ lý tìm và đọc trang khi cần thông tin mới.
- **Chỉ hướng dẫn**: trợ lý khoanh vùng và chỉ bạn tự bấm, không tự thao tác trên máy hoặc trình duyệt.

Khi bạn yêu cầu và không bật **Chỉ hướng dẫn**, trợ lý mặc định có thể dùng công cụ máy tính và trình duyệt (trình duyệt cần cài extension). Khi dùng model đám mây, mỗi bước thao tác có thể gửi kèm ảnh chụp màn hình của tab đang thao tác. Hành động nhạy cảm như đăng bài, gửi, xóa hoặc thanh toán luôn hỏi bạn xác nhận trước.

## Công cụ và thao tác trên máy

Trợ lý có thể dùng công cụ để đọc/tạo/sửa tệp trong thư mục làm việc, thao tác Office (Excel/Word), chụp màn hình, điều khiển máy tính và mở trang trong ứng dụng. Chế độ **Chỉ hướng dẫn** trong **Cài đặt → Chung** giữ trợ lý ở vai trò hướng dẫn thay vì tự thao tác.

## Khi gặp lỗi

- Nếu một bước thất bại, hãy đọc thông báo lỗi trong chat hoặc khối kết quả để biết cần sửa gì (khóa API, quyền, đường dẫn, kết nối mạng…).
- Nếu model trả lời chưa đúng, bạn có thể gửi lại câu hỏi hoặc mở phiên trò chuyện mới.
