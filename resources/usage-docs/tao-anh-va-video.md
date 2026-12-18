# Tạo ảnh và video theo cảnh

Mở **☰ → Tạo ảnh & video** (mục **Sản xuất video**) trong app để làm việc trên canvas node.

## Chuẩn bị ảnh tham chiếu

- Bấm **Cảnh** trước để tạo node cảnh, sau đó thêm ảnh.
- Kéo ảnh nhân vật/vật thể/bối cảnh từ máy vào canvas hoặc bấm **Ảnh** ở thanh bên trái. Ảnh được sao chép vào project, tối đa 20 MB mỗi ảnh.
- Mỗi ảnh là một node tham chiếu. Kéo dây từ cổng phải của ảnh sang cổng cùng loại trên node **Cảnh**: Nhân vật 1, Nhân vật 2, Vật thể hoặc Bối cảnh.
- **Nhiều góc nhìn của cùng một nhân vật**: đổi loại các ảnh đó thành **Nhân vật 1** (hoặc Nhân vật 2) và nối tất cả vào cùng một cổng. Cổng hiển thị “2 ảnh/3 ảnh…”. Cùng một node ảnh có thể nối vào nhiều cảnh để giữ đồng nhất nhân vật.
- Tên ảnh tham chiếu mặc định là tên tệp gốc và sửa được ngay trên node; tên này được chèn vào prompt gửi model.
- Cả 3 loại node (Ảnh, Cảnh, Video) đều kéo giãn được cả 4 hướng bằng 4 góc/4 cạnh. Node Cảnh có vùng nội dung cuộn khi thu nhỏ nhưng header/cổng/nút Tạo luôn hiện.

## Tạo video từng cảnh

1. Trong node **Cảnh**, nhập prompt, chọn model, tỉ lệ, thời lượng và chất lượng.
2. Nối cổng phải của cảnh sang node **Video** để nhận MP4 riêng từng cảnh.
3. Bấm **Tạo** và xác nhận chi phí ước tính (nếu có) trong hộp thoại.
4. Tải MP4 từng cảnh về máy và ghép thành video hoàn chỉnh bằng phần mềm dựng video bên ngoài. **App không ghép cảnh** trong ứng dụng.

## Model và chi phí

- Ô chọn model chỉ hiện model video của nhà cung cấp đang bật khóa: `OPENAI_API_KEY`, `GEMINI_API_KEY`, `OPENROUTER_API_KEY`, `QIANWEN_API_KEY`, `KIRA_API_KEY`.
- Qianwen: chất lượng gửi đúng **480P / 720P / 1080P** (Nháp/Chuẩn/Cao); endpoint lấy theo `QIANWEN_ROOT`/`QIANWEN_BASE_URL` (mặc định `https://maas.qianwenaiapi.com/api/v1`). Với Alibaba Cloud Model Studio nội địa Trung Quốc, đặt `DASHSCOPE_BASE_URL=https://dashscope.aliyuncs.com/api/v1`; bản quốc tế dùng `https://dashscope-intl.aliyuncs.com/api/v1`.
- KiraAI: có **Kira 3.0 Video**, **Kira 3.0 Video Flash**, **Seedance 2.0 Mini/Fast/Pro** và **Seedance 2.5**. Seedance 2.0 hỗ trợ 4–15 giây; Seedance 2.5 hỗ trợ 4–30 giây. Ảnh nối vào cổng Nhân vật/Vật thể/Bối cảnh được gửi thành `reference_images` (tối đa 20 ảnh/cảnh). Giá hiển thị bằng VND theo bảng giá công bố của KiraAI và có thể thay đổi; hộp xác nhận ghi giá Seedance khởi điểm.
- Chi phí hiển thị trong hộp xác nhận là ước tính; chỉ gọi nhà cung cấp khi bạn bấm **Tạo** và đồng ý. Cảnh đã thành công được cache, không gọi lại.
- Có thể nhập **model ID tùy chỉnh** dạng `provider:model` (không được kiểm chứng khả năng/giá).

## Thao tác khác

- Dải cảnh ở đáy giúp nhảy nhanh tới từng cảnh.
- Nút **Thư viện** cho phép chọn ảnh đã có thay vì tải từ máy.
- Nút **Vừa** đưa canvas về khung nhìn phù hợp; canvas không tự zoom/pan khi thêm node.
- Dự án tự lưu; `Ctrl+Z`/`Ctrl+Y` hoàn tác, `Ctrl+S` lưu ngay, `Delete` xóa node/dây đang chọn.
- Nút **×** trong danh sách dự án xóa dự án (chuyển vào thùng rác nội bộ).
