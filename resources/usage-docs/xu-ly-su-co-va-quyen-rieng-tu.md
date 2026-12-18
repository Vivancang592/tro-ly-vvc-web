# Xử lý sự cố, an toàn và quyền riêng tư

## Xử lý sự cố thường gặp

| Hiện tượng | Cách xử lý |
|---|---|
| Ứng dụng báo chưa kết nối được dịch vụ nền (Bridge) | Đóng rồi mở lại ứng dụng và chờ vài giây; vào **Cài đặt → Chung** bấm **Kiểm tra kết nối**. Nếu vẫn lỗi, khởi động lại máy và kiểm tra phần mềm diệt virus có chặn ứng dụng không. |
| Ứng dụng báo cổng đang được sử dụng | Có chương trình khác đang chiếm cổng mạng của ứng dụng; hãy đóng ứng dụng đó hoặc khởi động lại máy rồi mở lại Trợ Lý Vvc. |
| Windows cảnh báo khi chạy bộ cài | Xem mục **Bỏ qua cảnh báo Windows khi cài đặt** trong bài [Cài đặt Trợ Lý Vvc](https://vvc.ai.vn/docs/cai-dat-tro-ly-vvc); chỉ bỏ qua sau khi mã SHA-256 khớp. |
| Ứng dụng báo phiên bản hiện tại thấp hơn mức tối thiểu | Vào **Cài đặt → Cập nhật**, bấm **Sao lưu và mở trang tải**, tải bộ cài mới, kiểm tra SHA-256 rồi cài đặt. |
| Ô chọn model trống | Chưa có khóa API hợp lệ hoặc chưa bật Ollama/LM Studio. Kiểm tra **Cài đặt → Khóa API**, sau đó bấm **Kiểm tra kết nối** ở tab Chung. |
| Lỗi 401/403 từ nhà cung cấp | Khóa sai, hết hạn hoặc hết hạn mức. Kiểm tra lại khóa và tài khoản nhà cung cấp. |
| Ảnh gửi đi nhưng model không nhận | Đang dùng model chạy trên máy (không nhận ảnh). Chuyển sang model đám mây. |
| Ảnh từ liên kết không tải được | Liên kết phải là `http://` hoặc `https://`, trả về ảnh PNG/JPEG/WebP/GIF, nhỏ hơn 5 MB. |
| Không thao tác được trên trang | Trang `chrome://`, `edge://`, Chrome Web Store hoặc trang bị khóa; với trang `file://` cần bật quyền truy cập tệp cho extension. |
| Không đọc được popup/hộp thoại trình duyệt | Giới hạn của extension; hãy bật chế độ **Chỉ hướng dẫn** để tự bấm. |
| Extension báo lỗi sau khi cập nhật | Bấm **⟳ (Reload)** trên thẻ extension; nếu vẫn lỗi, xóa tiện ích và chọn **Load unpacked** lại từ thư mục mới. |
| Giọng đọc Windows không có tiếng Việt | Cài thêm giọng Việt trong **Windows Settings → Time & Language → Speech** rồi chọn lại trong **Cài đặt → Chung → Giọng đọc**. |
| GPU báo chưa sẵn sàng | Chọn **Tự động** hoặc **CPU** nếu máy không có GPU NVIDIA; nếu có GPU, bấm **Tải gói GPU** trong thông báo nổi rồi thử lại. Kiểm tra ổ đĩa còn đủ trống (gói khoảng 3 GB, cần tổng cộng khoảng 8 GB trống khi cài và chạy). |
| Tạo giọng đọc lần đầu chậm | Lần đầu ứng dụng tải dữ liệu model giọng đọc (và gói GPU nếu chọn GPU); các lần sau dùng dữ liệu đã lưu trên máy. |
| Tạo audio/ảnh/video bị dừng giữa chừng | Kiểm tra kết nối mạng, hạn mức nhà cung cấp và thử lại; với video, cảnh đã tạo thành công được lưu lại để không phải tạo lại. |
| Không mở được liên kết nhà cung cấp model | Một số trang như OpenAI hoặc Groq có thể chặn theo mạng/proxy/VPN. Hãy thử tắt proxy/VPN, đổi mạng hoặc mở bằng trình duyệt khác; đường dẫn chính thức có trong bài viết ở chuyên mục **Nhà cung cấp model**. |

## An toàn dữ liệu trên máy

- Ứng dụng không tự gõ vào ô mật khẩu; thao tác nguy hiểm như xóa/ghi đè tệp, đăng bài, gửi, thanh toán hoặc chạy lệnh trên máy chủ luôn cần bạn xác nhận. Chế độ **Chỉ hướng dẫn** chỉ khoanh vùng và hướng dẫn bạn tự thao tác.
- Khóa API được mã hóa bằng Windows và lưu trên máy của bạn; khóa không được gửi lên website hoặc extension.
- Không dán khóa API vào chat, tin nhắn hoặc chia sẻ công khai. Nếu lỡ để lộ khóa, hãy thu hồi trên trang nhà cung cấp và tạo khóa mới.
- Khi nhờ trợ lý thao tác trên trang web với model đám mây, nội dung trang và ảnh chụp màn hình có thể được gửi tới nhà cung cấp model bạn chọn. Hãy tắt chế độ thao tác hoặc dùng **Chỉ hướng dẫn** khi làm việc với trang nhạy cảm.

## Quyền riêng tư

- Nội dung làm việc, tệp, ảnh, video, audio và khóa API được xử lý trên máy của bạn, trừ khi bạn chủ động gửi đến nhà cung cấp model hoặc dịch vụ bên ngoài.
- VieNeu-TTS và gói GPU chạy hoàn toàn trên máy; văn bản và audio mẫu không được gửi ra ngoài. Khi tải model/gói GPU lần đầu, ứng dụng chỉ kết nối tới `vvc.ai.vn` và Hugging Face để tải dữ liệu cần thiết.
- Chi tiết đầy đủ về dữ liệu website, ứng dụng, extension và quyền của bạn theo Nghị định 13/2023/NĐ-CP xem tại [Chính sách riêng tư](https://vvc.ai.vn/chinh-sach) và [Điều khoản sử dụng](https://vvc.ai.vn/dieu-khoan).
- Thỏa thuận cấp quyền sử dụng (EULA) phiên bản 1.2 được hiển thị lần đầu khi mở ứng dụng và có thể xem lại trong thư mục cài đặt (`docs/EULA.md`, `docs/EULA.txt`).
