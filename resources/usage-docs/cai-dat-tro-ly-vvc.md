# Cài đặt Trợ Lý Vvc trên Windows

Trợ Lý Vvc là ứng dụng miễn phí cho Windows giúp cửa hàng nhỏ và vừa viết nội dung, tạo ảnh/video, tạo giọng đọc, quản lý bán hàng và hỗ trợ thao tác trên máy, trình duyệt. Phiên bản hiện tại là **1.0.0**.

## Yêu cầu

- Windows 10 hoặc Windows 11 (64-bit). Windows 11 đã có sẵn WebView2; trên Windows 10 bộ cài sẽ tự cài bổ sung nếu máy còn thiếu.
- Không cần cài Python, XAMPP, MySQL hay PHP khi dùng bản cài chính thức.
- Cần ít nhất một khóa API của nhà cung cấp model (như OpenAI, Anthropic, Google Gemini, OpenRouter, Groq, KiraAI, Qianwen, Mistral AI hoặc DeepSeek), hoặc một model chạy trên máy như Ollama/LM Studio.
- Cần Internet cho lần tải model/giọng đọc đầu tiên và khi bạn dùng model đám mây.

## Tải và kiểm tra tệp cài đặt

1. Mở trang [Tải về](https://vvc.ai.vn/tai-ve) và tìm thẻ **Ứng dụng Windows**.
2. Ghi lại mã **SHA-256** hiển thị trên thẻ (có nút **Sao chép**), sau đó tải tệp `TroLyVvc-Setup-1.0.0.exe`.
3. Kiểm tra mã SHA-256 của tệp vừa tải về máy **trước khi chạy**:
   - Mở thư mục **Downloads** (hoặc thư mục bạn lưu tệp).
   - Bấm chuột phải vào khoảng trống trong thư mục → chọn **Open in Terminal** / **Open PowerShell window here** (hoặc giữ **Shift** rồi bấm chuột phải → **Open PowerShell window here**).
   - Gõ lệnh sau rồi nhấn Enter:
     ```powershell
     Get-FileHash .\TroLyVvc-Setup-1.0.0.exe -Algorithm SHA256
     ```
     Nếu dùng Command Prompt, có thể dùng lệnh:
     ```
     certutil -hashfile TroLyVvc-Setup-1.0.0.exe SHA256
     ```
   - So sánh dòng **Hash** hiện ra với mã SHA-256 trên trang Tải về. Hai mã phải giống nhau hoàn toàn; có thể bỏ qua chữ hoa/chữ thường và khoảng trắng.
   - Nếu hai mã giống nhau: tệp toàn vẹn, tiếp tục cài đặt.
   - Nếu hai mã khác nhau: **không chạy tệp**; hãy xóa tệp vừa tải, kiểm tra kết nối mạng/proxy rồi tải lại từ `vvc.ai.vn`.
4. Bấm đúp vào tệp `TroLyVvc-Setup-1.0.0.exe` để bắt đầu cài đặt. Bộ cài dùng quyền người dùng hiện tại, không bắt buộc quyền quản trị.

## Bỏ qua cảnh báo Windows khi cài đặt

Bộ cài hiện chưa có chứng chỉ ký số của Windows nên Windows hoặc trình duyệt có thể hiện cảnh báo. **Chỉ bỏ qua cảnh báo sau khi bạn đã kiểm tra SHA-256 và hai mã khớp nhau.**

- **Nếu Microsoft Edge cảnh báo khi tải** (ví dụ “TroLyVvc-Setup-1.0.0.exe isn't commonly downloaded”):
  1. Bấm nút **…** (ba chấm) cạnh tệp trên thanh tải xuống.
  2. Chọn **Keep** (Giữ).
  3. Nếu hiện thêm cảnh báo, bấm **Show more** (Xem thêm) → **Keep anyway** (Vẫn giữ).
- **Nếu Windows hiện cửa sổ xanh “Windows protected your PC”** hoặc “Microsoft Defender SmartScreen prevented an unrecognized app from starting” khi chạy bộ cài:
  1. Bấm **More info** (Thông tin thêm).
  2. Kiểm tra tên ứng dụng **Tro Ly Vvc** / Trợ Lý Vvc và nhà phát hành **Vi Văn Cáng** nếu cửa sổ hiển thị.
  3. Bấm **Run anyway** (Vẫn chạy).
- **Nếu Windows hỏi “Do you want to allow this app to make changes to your device?”**: bấm **Yes** (Có) nếu bạn đồng ý cài đặt.
- Không bỏ qua cảnh báo nếu tệp được tải từ trang khác `vvc.ai.vn` hoặc mã SHA-256 không khớp.

## Sau khi cài đặt

1. Mở **Trợ Lý Vvc** từ Start Menu hoặc biểu tượng ngoài desktop.
2. Ở lần mở đầu tiên, đọc và đồng ý với **Thỏa thuận cấp quyền sử dụng (EULA)**, **Điều khoản sử dụng** và **Chính sách riêng tư**.
3. Mở **☰ → Cài đặt → Khóa API**. Nếu chưa biết lấy khóa ở đâu, bấm **Xem hướng dẫn lấy khóa** để mở bài hướng dẫn nhà cung cấp model trên `vvc.ai.vn`. Nhập khóa của nhà cung cấp bạn dùng rồi bấm **Lưu**.
4. Quay lại **Cài đặt → Chung**, bấm **Kiểm tra kết nối** để tải danh sách model.
5. Nếu muốn trợ lý đọc và thao tác tab đang mở trên trình duyệt, cài thêm [extension trình duyệt](https://vvc.ai.vn/docs/cai-extension-trinh-duyet).
6. Kiểm tra cập nhật trong **Cài đặt → Cập nhật**.

## Cập nhật lên phiên bản mới

- Mở **☰ → Cài đặt → Cập nhật**, bấm **Kiểm tra cập nhật**. Khi có bản mới, bấm **Sao lưu và mở trang tải** để sao lưu dữ liệu và mở trang tải bằng trình duyệt.
- Tải bộ cài mới, kiểm tra SHA-256 theo hướng dẫn ở trên rồi chạy bộ cài mới. Dữ liệu người dùng được giữ nguyên khi cập nhật.

## Dữ liệu, sao lưu và gỡ cài đặt

- Dữ liệu làm việc (bài viết, media, cấu hình, model giọng đọc và gói GPU nếu có) được lưu trên máy trong thư mục `%LOCALAPPDATA%\TroLyVvc`.
- Khóa API được mã hóa bằng Windows trên máy của bạn; khóa không được gửi lên website hoặc extension.
- Trước khi cập nhật, ứng dụng có thể sao lưu dữ liệu, cấu hình và khóa đã mã hóa vào `%LOCALAPPDATA%\TroLyVvc\backups`.
- Gỡ ứng dụng: mở **Windows Settings → Apps → Trợ Lý Vvc → Uninstall** (hoặc chạy `uninstall.exe` trong thư mục cài đặt). Bộ gỡ mặc định giữ dữ liệu người dùng; chỉ xóa dữ liệu nếu bạn chọn.

## Kiểm tra nhanh sau khi cài

- Chấm tròn kết nối trong thanh bên hoặc trang chat chuyển xanh.
- Danh sách model hiển thị tên các model khả dụng.
- Gửi thử một tin nhắn; nếu dùng model đám mây, kiểm tra tài khoản nhà cung cấp còn hạn mức.
