# Tạo giọng đọc VieNeu (CPU/GPU, clone, hội thoại, SRT)

Mở **☰ → Tạo giọng đọc** trong app desktop để tạo audio tiếng Việt ngay trên máy bằng VieNeu-TTS. Nội dung văn bản và audio mẫu không được gửi ra ngoài.

## Chế độ chạy CPU / GPU

Ở góc phải đầu trang có bộ chọn **Tự động / CPU / GPU** và huy hiệu chip **CPU** hoặc **GPU**:

- **Tự động** (mặc định): dùng GPU NVIDIA khi máy có GPU và đã cài **gói GPU**; nếu không thì dùng CPU/ONNX.
- **CPU**: luôn chạy bằng ONNX Runtime trên CPU, không cần tải gói GPU.
- **GPU**: bắt buộc chạy PyTorch CUDA; nếu thiếu gói GPU hoặc máy không có GPU NVIDIA app sẽ báo rõ.

Lần đầu chọn GPU khi chưa có gói, app hiện thông báo nổi kèm nút **Tải gói GPU** (gói khoảng 3 GB, tải từ `https://vvc.ai.vn/api/goi-gpu`, có kiểm tra SHA-256). Gói được lưu tại `%LOCALAPPDATA%\TroLyVvc\models\vieneu\gpu-runtime`; lần đầu chạy GPU app tải thêm weights PyTorch vào `%LOCALAPPDATA%\TroLyVvc\models\vieneu\hf`. Đổi chế độ sẽ gỡ model đang nạp để lần tạo tiếp theo nạp đúng backend.

## Bốn chế độ tạo audio

### 1. Đọc văn bản

- Nhập hoặc dán văn bản (tối đa 12.000 ký tự), chọn giọng trong popup (25 giọng dựng sẵn của VieNeu hoặc giọng đã clone), bấm loa cạnh từng giọng để nghe thử trước khi chọn.
- Chọn định dạng xuất **WAV 48 kHz** hoặc **MP3**.
- Có thể chèn thẻ cảm xúc/phi ngôn từ: `[cười]`, `[thở dài]`, `[hắng giọng]` (thử nghiệm).
- Bấm **Tạo giọng đọc**; tiến trình nạp model/tạo từng đoạn hiển thị trong thẻ kết quả.

### 2. Clone giọng

- Chọn clip mẫu nói rõ, ít tạp âm, dài **3–8 giây** (tối đa 20 giây; hỗ trợ WAV, MP3, M4A, OGG, WEBM, FLAC, tệp tối đa 20 MB).
- App tự chuyển WAV mono 24 kHz bằng FFmpeg đã đóng gói; có tùy chọn khử nhiễu.
- Đặt tên, mô tả, giới tính rồi lưu giọng vào `voice-studio/voices`; có thể nghe thử, dùng để đọc hoặc xóa giọng.

### 3. Hội thoại / Podcast

- Nhập kịch bản dạng `Nhân vật: nội dung`, mỗi dòng một lượt nói (tối đa 200 dòng, 20 nhân vật).
- Gán giọng (preset hoặc giọng đã clone) cho từng nhân vật, chọn khoảng lặng 0–3 giây và định dạng xuất.
- Model đọc lần lượt từng câu và ghép thành một tệp audio hoàn chỉnh.

### 4. SRT (phụ đề)

- Tải tệp `.srt` hoặc dán nội dung phụ đề (tối đa 300 câu, 30.000 ký tự).
- Chọn giọng đọc và tùy chọn **Giữ đúng mốc thời gian**; nếu câu đọc dài hơn khung, câu sau tự lùi lại để không đè tiếng.
- Xuất WAV/MP3 và lưu chung lịch sử.

## Lịch sử và quản lý tệp

- Audio tạo xong được lưu trong `media/voice-studio` và hiển thị ở cột **Lịch sử**.
- Trình phát audio của app có phát/tạm dừng, thời gian, thanh kéo tiến độ và tắt tiếng.
- Menu **⋮** trên mỗi tệp/lịch sử cho phép **Tải về** hoặc **Xóa tệp**.
- Khi đổi chế độ CPU/GPU hoặc máy thiếu tài nguyên, kiểm tra thông báo trên popup GPU và chọn **Dùng Tự động** hoặc **Dùng CPU**.

## Lưu ý

- Chỉ dùng giọng clone từ audio mà bạn có quyền sử dụng; không mạo danh, giả mạo giọng người khác.
- Lần đầu chạy cần Internet để tải weights model (và gói GPU nếu chọn GPU); sau đó có thể tạo audio không cần mạng.
- Audio 48 kHz 16-bit mono; xuất MP3 dùng FFmpeg LGPL đi kèm.
