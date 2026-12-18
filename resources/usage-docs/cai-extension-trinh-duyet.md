# Cài extension trình duyệt Chrome / Edge

Extension **Trợ Lý Vvc Browser Connector** (phiên bản **0.5.9**) kết nối tab đang mở với ứng dụng desktop để trợ lý đọc trang, tìm phần tử, khoanh vùng hướng dẫn và thực hiện thao tác khi bạn yêu cầu. Extension là tùy chọn; app desktop vẫn dùng bình thường nếu không cài.

## Yêu cầu

- Google Chrome hoặc Microsoft Edge bản **116 trở lên** (hoặc trình duyệt nhân Chromium có hỗ trợ Side Panel).
- Ứng dụng Trợ Lý Vvc desktop đang chạy (Bridge tự khởi động cùng app).
- Kết nối Internet cho lần tải model/giọng đọc đầu tiên và khi bạn gọi model đám mây.

## Cài đặt

1. Tải tệp `TroLyVvc-extension-0.5.9.zip` tại mục **Extension trình duyệt** trên [trang Tải về](https://vvc.ai.vn/tai-ve#extension) rồi giải nén ra một thư mục (bên trong phải có tệp `manifest.json`).
2. Mở `chrome://extensions` (Edge: `edge://extensions`).
3. Bật **Developer mode** ở góc trên bên phải.
4. Bấm **Load unpacked** và chọn thư mục vừa giải nén.
5. Ghim biểu tượng **Trợ Lý Vvc** lên thanh công cụ (biểu tượng mảnh ghép → ghim).
6. Bấm biểu tượng extension hoặc nhấn **Alt+J** để mở thanh bên.

Khi có bản extension mới, hãy tải zip mới, thay thư mục cũ và bấm nút **Reload (⟳)** trên thẻ tiện ích.

## Quyền extension xin

| Quyền | Dùng để |
|---|---|
| `storage` | nhớ model, giọng đọc và tùy chọn giữa các lần mở. |
| `sidePanel` | hiển thị giao diện chat trong thanh bên. |
| `scripting` | đọc trang và thực hiện thao tác khi bạn bật chế độ điều khiển trình duyệt. |
| `<all_urls>` | đọc/điều khiển trang bạn đang mở và chụp ảnh màn hình gửi model đám mây khi thao tác. |

Extension không đọc mật khẩu, không tự đăng nhập và chỉ thao tác khi bạn yêu cầu. Hành động nhạy cảm như đăng bài, gửi, xóa hoặc thanh toán luôn cần bạn xác nhận.

## Giới hạn cần biết

- Không đọc và không bấm được các hộp thoại của trình duyệt như `alert`/`confirm`, hộp chọn tệp, hộp xin quyền hay cửa sổ in.
- Trang `chrome://`, `edge://`, Chrome Web Store và một số trang nội bộ không cho extension thao tác.
- Với trang `file://`, cần bật **Allow access to file URLs** cho extension trong `chrome://extensions`.
- Khung nhúng bị khóa hoặc nội dung vẽ bằng canvas có thể không đọc được chữ; ảnh chụp màn hình giúp model nhìn thấy nhưng không bấm được bên trong canvas.
- Khi thao tác web với model đám mây, nội dung trang và ảnh chụp màn hình được gửi tới nhà cung cấp model bạn chọn. Tắt chế độ này khi làm việc với trang nhạy cảm.
