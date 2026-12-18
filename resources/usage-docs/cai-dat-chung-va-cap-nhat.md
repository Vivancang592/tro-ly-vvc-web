# Cài đặt chung, cập nhật và tài liệu

Mở **☰ → Cài đặt** để thay đổi tùy chọn ứng dụng. Cửa sổ Cài đặt gồm các tab: **Chung**, **Khóa API**, **Skill**, **Định tuyến**, **Kiểm tra mạng**, **Cập nhật**.

## Tab Chung

- **Chạy nền**: bật để khi đóng cửa sổ ứng dụng sẽ ẩn vào khay hệ thống thay vì thoát hẳn.
- **Phím tắt ẩn/hiện**: bấm **Đổi** rồi nhấn tổ hợp mới (Ctrl/Alt/Shift + phím); dùng khi bật chạy nền.
- **Tra cứu web**: cho trợ lý tìm và đọc trang khi cần thông tin mới.
- **Tự động cho phép thao tác Office**: không hỏi lại từng lần mở/sửa/lưu Excel hoặc Word; ứng dụng vẫn tạo bản sao lưu và ghi nhật ký.
- **Chỉ hướng dẫn**: trợ lý chỉ khoanh vùng và hướng dẫn bạn tự bấm, không tự thao tác; được ưu tiên nếu bật cùng chế độ tự động.
- **Tự động đọc câu trả lời**: đọc to câu trả lời sau khi model trả lời xong.
- **Giọng đọc**: chọn giọng Windows, giọng VieNeu cục bộ hoặc giọng từ nhà cung cấp đang có; bấm **Quét lại** để làm mới danh sách.
- **VieNeu TTS cục bộ**: tải/nạp model VieNeu-TTS-v3-Turbo để đọc tiếng Việt trên máy. Nút hiển thị **Tải model**, **Nạp model** hoặc trạng thái sẵn sàng; có thanh tiến trình và thông báo lỗi rõ ràng.
- **Kết nối và model**: bấm **Kiểm tra kết nối** để nạp lại danh sách model; **Dừng Bridge** để tạm dừng dịch vụ nền và giải phóng tài nguyên.
- **Dữ liệu**: hiển thị đường dẫn lưu dữ liệu, media và nhật ký trên máy.
- **Pháp lý và tài liệu**: nút **Tài liệu sử dụng** mở `https://vvc.ai.vn/docs`; nút **Điều khoản sử dụng** và **Chính sách riêng tư** mở phiên bản mới nhất trên `vvc.ai.vn`. Liên kết được mở bằng trình duyệt mặc định.

## Tab Cập nhật

1. Mở **Cài đặt → Cập nhật**. Mục **Phiên bản hiện tại** cho biết phiên bản ứng dụng, extension và dung lượng đang dùng.
2. Bấm **Kiểm tra cập nhật**. Ứng dụng kiểm tra bản mới trên `vvc.ai.vn`; ứng dụng không tự tải ngầm.
3. Nếu có bản mới, ứng dụng hiển thị phiên bản, tiêu đề, dung lượng, ngày phát hành, ghi chú phát hành và mã **SHA-256** (có nút **Sao chép mã**).
4. Bấm **Sao lưu và mở trang tải**: ứng dụng tạm dừng dịch vụ nền, sao lưu dữ liệu, cấu hình và khóa đã mã hóa vào `%LOCALAPPDATA%\TroLyVvc\backups`, rồi mở trang Tải về trên `vvc.ai.vn` bằng trình duyệt mặc định.
5. Trên trang Tải về, tải bộ cài mới; kiểm tra mã SHA-256 theo hướng dẫn trong bài [Cài đặt Trợ Lý Vvc trên Windows](https://vvc.ai.vn/docs/cai-dat-tro-ly-vvc) rồi chạy bộ cài để cập nhật. Dữ liệu người dùng được giữ nguyên.
6. Mục **Sao lưu và khôi phục** cho phép bấm **Làm mới** để đọc danh sách bản sao lưu, **Sao lưu ngay** để tạo bản sao lưu mới hoặc **Khôi phục** một bản cũ. Sau khi khôi phục, hãy khởi động lại ứng dụng.

## Tab Khóa API

Nhập khóa cho nhà cung cấp model, khóa tra cứu web và thông tin Meta/Facebook. Nếu chưa biết lấy khóa ở đâu, bấm **Xem hướng dẫn lấy khóa** để mở bài viết tổng hợp đường dẫn lấy khóa trên `vvc.ai.vn`. Xem hướng dẫn chi tiết tại [Nhập khóa API và kết nối model](https://vvc.ai.vn/docs/nhap-khoa-api-va-ket-noi).

## Extension và tài liệu

- Cần cài hoặc cập nhật extension? Xem [Cài extension trình duyệt](https://vvc.ai.vn/docs/cai-extension-trinh-duyet).
- Cần hỗ trợ lỗi? Xem [Xử lý sự cố, an toàn và quyền riêng tư](https://vvc.ai.vn/docs/xu-ly-su-co-va-quyen-rieng-tu).
