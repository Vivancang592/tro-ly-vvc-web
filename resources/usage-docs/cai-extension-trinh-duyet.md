# Cài extension trình duyệt Chrome / Edge

Extension **Trợ Lý Vvc Browser Connector** (phiên bản **1.0.0**) kết nối tab đang mở với ứng dụng Trợ Lý Vvc trên máy để trợ lý đọc trang, tìm phần tử, khoanh vùng hướng dẫn và thực hiện thao tác khi bạn yêu cầu. Extension là tùy chọn; ứng dụng desktop vẫn dùng bình thường nếu bạn không cài.

## Yêu cầu

- Google Chrome hoặc Microsoft Edge bản **116 trở lên** (hoặc trình duyệt dùng nhân Chromium có hỗ trợ Side Panel).
- Ứng dụng Trợ Lý Vvc desktop đang chạy trên cùng máy tính.
- Kết nối Internet cho lần tải model/giọng đọc đầu tiên và khi bạn dùng model đám mây.

## Tải và kiểm tra tệp extension

1. Mở trang [Tải về](https://vvc.ai.vn/tai-ve#extension) và tìm thẻ **Extension trình duyệt**.
2. Ghi lại mã **SHA-256** hiển thị trên thẻ (có nút **Sao chép**), sau đó tải tệp `TroLyVvc-extension-1.0.0.zip`.
3. Kiểm tra mã SHA-256 của tệp zip vừa tải (cách làm giống kiểm tra bộ cài):
   - Mở thư mục chứa tệp zip, bấm chuột phải vào khoảng trống → **Open in Terminal** / **Open PowerShell window here**.
   - Chạy lệnh:
     ```powershell
     Get-FileHash .\TroLyVvc-extension-1.0.0.zip -Algorithm SHA256
     ```
   - So sánh dòng **Hash** với mã SHA-256 trên trang Tải về. Nếu khác nhau, xóa tệp và tải lại từ `vvc.ai.vn`.

## Cài đặt

1. Bấm chuột phải vào tệp `TroLyVvc-extension-1.0.0.zip` → chọn **Extract All…** (Giải nén tất cả) → chọn thư mục giải nén. Mở thư mục vừa giải nén và kiểm tra bên trong có tệp `manifest.json`.
2. Mở `chrome://extensions` (với Microsoft Edge: `edge://extensions`).
3. Bật **Developer mode** (Chế độ dành cho nhà phát triển) ở góc trên bên phải.
4. Bấm **Load unpacked** (Tải tiện ích chưa đóng gói) và chọn thư mục vừa giải nén (thư mục có tệp `manifest.json`).
5. Ghim biểu tượng **Trợ Lý Vvc** lên thanh công cụ: bấm biểu tượng mảnh ghép trên thanh công cụ và chọn ghim biểu tượng Trợ Lý Vvc.
6. Bấm biểu tượng extension hoặc nhấn **Alt+J** để mở thanh bên.

Khi có bản extension mới: tải zip mới, kiểm tra SHA-256, giải nén thay thế thư mục cũ rồi bấm nút **Reload (⟳)** trên thẻ tiện ích. Nếu vẫn báo lỗi, hãy xóa tiện ích cũ và chọn **Load unpacked** lại từ thư mục mới.

## Quyền extension xin

| Quyền | Dùng để |
|---|---|
| `storage` | nhớ model, giọng đọc và tùy chọn giữa các lần mở. |
| `sidePanel` | hiển thị giao diện chat trong thanh bên. |
| `scripting` | đọc trang và thực hiện thao tác khi bạn yêu cầu. |
| `<all_urls>` | đọc/điều khiển trang bạn đang mở và chụp ảnh màn hình gửi model đám mây khi thao tác. |

Extension không đọc mật khẩu, không tự đăng nhập và chỉ thao tác khi bạn yêu cầu. Hành động nhạy cảm như đăng bài, gửi, xóa hoặc thanh toán luôn cần bạn xác nhận. Khóa API được quản lý trong ứng dụng desktop, không nhập vào extension.

## Giới hạn cần biết

- Không đọc và không bấm được các hộp thoại của trình duyệt như `alert`/`confirm`, hộp chọn tệp, hộp xin quyền hay cửa sổ in.
- Trang `chrome://`, `edge://`, Chrome Web Store và một số trang nội bộ không cho extension thao tác.
- Với trang `file://`, cần bật **Allow access to file URLs** cho extension trong `chrome://extensions`.
- Khung nhúng bị khóa hoặc nội dung vẽ bằng canvas có thể không đọc được chữ; ảnh chụp màn hình giúp model nhìn thấy nhưng không bấm được bên trong canvas.
- Khi thao tác web với model đám mây, nội dung trang và ảnh chụp màn hình được gửi tới nhà cung cấp model bạn chọn. Tắt chế độ thao tác hoặc dùng chế độ **Chỉ hướng dẫn** khi làm việc với trang nhạy cảm.
