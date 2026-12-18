# Xử lý sự cố, an toàn và quyền riêng tư

## Xử lý sự cố thường gặp

| Hiện tượng | Cách xử lý |
|---|---|
| “Chưa kết nối được Bridge” | Mở app desktop (Bridge tự chạy) hoặc chạy `python server.py` nếu dùng bản mã nguồn; kiểm tra `http://127.0.0.1:8787/health`. |
| Bridge báo `Address already in use` | Cổng 8787 đang bị chương trình khác dùng; đổi biến `BRIDGE_PORT` và sửa hằng `BRIDGE` trong `ai-assistant-extension/connector.js` nếu dùng extension. |
| Ô chọn model trống | Chưa có khóa API hợp lệ hoặc chưa bật Ollama/LM Studio. Kiểm tra **Cài đặt → Khóa API**, sau đó bấm **Kiểm tra kết nối** ở tab Chung. |
| Lỗi 401/403 từ nhà cung cấp | Khóa sai, hết hạn hoặc hết hạn mức. Kiểm tra lại khóa và tài khoản nhà cung cấp. |
| Ảnh gửi đi nhưng model không nhận | Đang dùng model chạy trên máy (không nhận ảnh). Chuyển sang model đám mây. |
| Ảnh từ liên kết không tải được | Liên kết phải là `http://` hoặc `https://`, trả về ảnh PNG/JPEG/WebP/GIF, nhỏ hơn 5 MB. |
| Không thao tác được trên trang | Trang `chrome://`, Chrome Web Store hoặc trang bị khóa; với `file://` bật quyền truy cập tệp cho extension. |
| Không đọc được popup/hộp thoại trình duyệt | Giới hạn của extension; dùng chế độ **Chỉ hướng dẫn** để tự bấm. |
| Extension báo lỗi sau khi cập nhật | Bấm **⟳** trên thẻ extension; nếu vẫn lỗi, xóa tiện ích và **Load unpacked** lại. |
| Giọng đọc Windows không có tiếng Việt | Cài thêm giọng Việt trong **Settings → Time & Language → Speech** của Windows rồi chọn lại trong **Cài đặt → Chung → Giọng đọc**. |
| GPU báo chưa sẵn sàng | Chọn **Tự động** hoặc **CPU** nếu máy không có GPU NVIDIA; nếu có GPU, bấm **Tải gói GPU** trong popup rồi thử lại. Kiểm tra ổ đĩa còn đủ trống (gói ~3 GB, giải nén ~4,6 GB). |
| Tạo giọng đọc lần đầu chậm | Lần đầu app tải weights VieNeu (và gói GPU nếu chọn GPU); các lần sau dùng dữ liệu đã lưu trên máy. |
| Tạo audio/ảnh/video bị dừng giữa chừng | Kiểm tra kết nối mạng, hạn mức nhà cung cấp và thử lại; với video, cảnh đã thành công được cache. |

## An toàn dữ liệu trên máy

- Đường dẫn bị chặn traversal, ADS (`file:stream`), device path, tên thiết bị Windows và symlink/junction.
- Kết quả tệp/web/quét bảo mật có mã fence ngẫu nhiên để nội dung độc không thể giả mạo dấu kết thúc.
- Web extract chặn localhost, loopback, link-local, private network và IPv4 dạng số.
- UIA không gõ vào ô mật khẩu; thao tác nguy hiểm vẫn qua xác nhận.
- Khóa API nằm trong biến môi trường Windows (Bridge độc lập) hoặc tệp `secrets.dat` đã mã hóa DPAPI trong thư mục cấu hình app; không nằm trong mã nguồn hay tệp `.env` của dự án.
- Bridge chỉ nghe ở `127.0.0.1` và chỉ chấp nhận yêu cầu từ extension Chrome hoặc nguồn khai báo trong `ALLOWED_ORIGINS`.
- Không dán khóa API vào chat, tệp `.env` trong dự án hay lên git. Nếu lỡ lộ khóa, thu hồi trên trang nhà cung cấp và tạo khóa mới.
- Khi bật thao tác trình duyệt với model đám mây, nội dung trang và ảnh chụp màn hình được gửi tới nhà cung cấp model bạn chọn; tắt chế độ này khi làm việc với trang nhạy cảm.

## Quyền riêng tư

- Nội dung làm việc, tệp, ảnh, video, audio và khóa API được xử lý cục bộ trên máy bạn, trừ khi bạn chủ động gửi đến nhà cung cấp model hoặc dịch vụ bên ngoài.
- VieNeu-TTS và gói GPU chạy cục bộ; văn bản và audio mẫu không được gửi ra ngoài. Khi tải model/gói GPU, app chỉ nhận dữ liệu từ `vvc.ai.vn` và Hugging Face.
- Chi tiết đầy đủ về dữ liệu website, ứng dụng, extension và quyền của bạn theo Nghị định 13/2023/NĐ-CP xem tại [Chính sách riêng tư](https://vvc.ai.vn/chinh-sach) và [Điều khoản sử dụng](https://vvc.ai.vn/dieu-khoan).
- EULA của ứng dụng được hiển thị lần đầu khi mở app và có trong thư mục cài đặt (`docs/EULA.md`, `docs/EULA.txt`).
