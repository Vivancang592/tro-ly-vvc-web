# Tạo ảnh và video theo cảnh

Mở **☰ → Tạo ảnh & video** trong ứng dụng để làm việc trên vùng làm việc dạng sơ đồ (canvas). Mỗi ảnh, cảnh và video là một khối (node) có thể nối với nhau.

## Chuẩn bị ảnh tham chiếu

- Bấm **Cảnh** trước để tạo khối cảnh, sau đó thêm ảnh.
- Kéo ảnh nhân vật, vật thể hoặc bối cảnh từ máy vào vùng làm việc, hoặc bấm **Ảnh** ở thanh bên trái. Ảnh được sao chép vào dự án, tối đa 20 MB mỗi ảnh.
- Mỗi ảnh là một khối tham chiếu. Kéo dây từ cổng bên phải của ảnh sang cổng cùng loại trên khối **Cảnh**: Nhân vật 1, Nhân vật 2, Vật thể hoặc Bối cảnh.
- **Nhiều góc nhìn của cùng một nhân vật**: đổi loại các ảnh đó thành **Nhân vật 1** (hoặc Nhân vật 2) và nối tất cả vào cùng một cổng. Cổng hiển thị “2 ảnh/3 ảnh…”. Cùng một khối ảnh có thể nối vào nhiều cảnh để giữ đồng nhất nhân vật.
- Tên ảnh tham chiếu mặc định là tên tệp gốc và có thể sửa ngay trên khối; tên này được gửi kèm khi tạo video để model hiểu đúng nhân vật/vật thể.
- Cả ba loại khối (Ảnh, Cảnh, Video) đều kéo giãn được cả bốn hướng bằng bốn góc/cạnh. Khối Cảnh có vùng nội dung cuộn khi thu nhỏ nhưng phần tiêu đề, cổng nối và nút Tạo luôn hiển thị.

## Tạo video từng cảnh

1. Trong khối **Cảnh**, nhập mô tả (prompt), chọn model, tỉ lệ, thời lượng và chất lượng.
2. Nối cổng bên phải của cảnh sang khối **Video** để nhận MP4 riêng cho từng cảnh.
3. Bấm **Tạo** và xác nhận chi phí ước tính (nếu có) trong hộp thoại.
4. Tải MP4 từng cảnh về máy và ghép thành video hoàn chỉnh bằng phần mềm dựng video bên ngoài. **Ứng dụng không ghép cảnh** trong ứng dụng.

## Model và chi phí

- Ô chọn model chỉ hiển thị model video của nhà cung cấp mà bạn đã nhập khóa API và đang bật (như OpenAI, Google Gemini, OpenRouter, Qianwen, KiraAI…).
- **Qianwen**: chọn chất lượng **Nháp / Chuẩn / Cao** tương ứng **480P / 720P / 1080P**.
- **KiraAI**: có các model **Kira 3.0 Video**, **Kira 3.0 Video Flash**, **Seedance 2.0 Mini/Fast/Pro** và **Seedance 2.5**. Seedance 2.0 hỗ trợ 4–15 giây; Seedance 2.5 hỗ trợ 4–30 giây. Ảnh nối vào cổng Nhân vật/Vật thể/Bối cảnh được gửi kèm làm ảnh tham chiếu (tối đa 20 ảnh mỗi cảnh). Giá hiển thị bằng VND theo bảng giá công bố của KiraAI và có thể thay đổi; hộp xác nhận ghi giá Seedance khởi điểm.
- Chi phí hiển thị trong hộp xác nhận là ước tính; ứng dụng chỉ gọi nhà cung cấp khi bạn bấm **Tạo** và đồng ý. Cảnh đã tạo thành công được lưu lại để không phải tạo lại.
- Có thể nhập mã model tùy chỉnh dạng `nhà cung cấp:model` nếu bạn biết chính xác; ứng dụng không kiểm chứng khả năng tạo video hay giá của model tùy chỉnh đó.

## Thao tác khác

- Dải cảnh ở đáy giúp nhảy nhanh tới từng cảnh.
- Nút **Thư viện** cho phép chọn ảnh đã có thay vì tải từ máy.
- Nút **Vừa** đưa vùng làm việc về khung nhìn phù hợp; vùng làm việc không tự thu phóng hay di chuyển khi thêm khối mới.
- Dự án tự lưu; `Ctrl+Z`/`Ctrl+Y` hoàn tác, `Ctrl+S` lưu ngay, `Delete` xóa khối/dây đang chọn.
- Nút **×** trong danh sách dự án xóa dự án (chuyển vào thùng rác nội bộ).
