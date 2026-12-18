# Cài đặt chung, cập nhật và tài liệu

Mở **☰ → Cài đặt** để thay đổi tùy chọn ứng dụng. Cửa sổ Cài đặt gồm các tab: **Chung**, **Khóa API**, **Skill**, **Định tuyến**, **Kiểm tra mạng**, **Cập nhật**.

## Tab Chung

- **Chạy nền**: bật để đóng cửa sổ sẽ ẩn vào khay hệ thống thay vì thoát.
- **Phím tắt ẩn/hiện**: bấm **Đổi** rồi nhấn tổ hợp mới (Ctrl/Alt/Shift + phím); dùng khi bật chạy nền.
- **Tra cứu web**: cho model tìm và đọc trang khi cần thông tin mới.
- **Tự động cho phép thao tác Office**: không hỏi lại từng lần mở/sửa/lưu Excel hoặc Word; app vẫn tạo backup và ghi audit.
- **Chỉ hướng dẫn**: trợ lý chỉ khoanh vùng và hướng dẫn bạn tự bấm, không tự thao tác; được ưu tiên nếu bật cùng chế độ tự động.
- **Tự động đọc câu trả lời**: đọc to câu trả lời sau khi model trả lời xong.
- **Giọng đọc**: chọn giọng Windows, VieNeu cục bộ hoặc giọng từ nhà cung cấp đang có; bấm **Quét lại** để làm mới danh sách.
- **VieNeu TTS cục bộ**: tải/nạp model VieNeu-TTS-v3-Turbo để đọc tiếng Việt trên máy. Nút hiển thị **Tải model**, **Nạp model** hoặc trạng thái sẵn sàng; có thanh tiến trình và thông báo lỗi rõ ràng.
- **Bridge và model**: bấm **Kiểm tra kết nối** để nạp lại danh sách model; **Dừng Bridge** để giải phóng tài nguyên.
- **Dữ liệu**: hiển thị đường dẫn lưu cơ sở dữ liệu, media và nhật ký.
- **Pháp lý và tài liệu**: nút **Tài liệu sử dụng** mở `https://vvc.ai.vn/docs`; nút **Điều khoản sử dụng** và **Chính sách riêng tư** mở phiên bản mới nhất trên `vvc.ai.vn`. Liên kết mở bằng trình duyệt mặc định.

## Tab Cập nhật

1. Bấm **Kiểm tra cập nhật**. App gọi `https://vvc.ai.vn/api/phien-ban`, so phiên bản hiện tại với bản mới nhất và `min_version`.
2. Nếu có bản mới, app hiển thị tên bản, ghi chú, dung lượng, ngày phát hành và mã SHA-256 (có nút sao chép).
3. Bấm **Sao lưu và mở trang tải**: app dừng Bridge, sao lưu SQLite + cấu hình + khóa đã mã hóa vào `%LOCALAPPDATA%\TroLyVvc\backups`, rồi mở trang tải trên `vvc.ai.vn` bằng trình duyệt mặc định.
4. Tải bản cài mới, đối chiếu mã SHA-256 rồi chạy installer để cập nhật (dữ liệu người dùng được giữ).
5. Mục **Sao lưu và khôi phục** cho phép tạo bản sao lưu ngay hoặc khôi phục bản cũ; sau khi khôi phục hãy khởi động lại app.

## Tab Khóa API

Nhập khóa cho nhà cung cấp model, khóa tra cứu web và thông tin Meta; xem hướng dẫn chi tiết tại [Nhập khóa API và kết nối model](https://vvc.ai.vn/docs/nhap-khoa-api-va-ket-noi).

## Extension và tài liệu

- Cần cập nhật extension? Xem [Cài extension trình duyệt](https://vvc.ai.vn/docs/cai-extension-trinh-duyet).
- Cần hỗ trợ lỗi? Xem [Xử lý sự cố, an toàn và quyền riêng tư](https://vvc.ai.vn/docs/xu-ly-su-co-va-quyen-rieng-tu).
