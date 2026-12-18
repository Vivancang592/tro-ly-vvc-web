# Nhập khóa API và kết nối model

Trợ Lý Vvc hoạt động theo mô hình **BYOK** (bạn tự cung cấp khóa API). Chủ sở hữu không bán kèm model và không trừ tiền trong app; chi phí phát sinh do nhà cung cấp model thu theo tài khoản của bạn.

## Nhập khóa API trong app desktop

1. Mở **☰ → Cài đặt → Khóa API**.
2. Tìm nhà cung cấp bạn muốn dùng và nhập khóa API vào ô tương ứng.
3. Bấm nút mở trang nhà cung cấp bên cạnh nếu cần tạo khóa mới (với KiraAI, nút mở trang đăng ký/nhận khóa có mã giới thiệu của Trợ Lý Vvc).
4. Lưu lại. Khóa được mã hóa bằng Windows DPAPI trong thư mục cấu hình app, chỉ dùng trên máy bạn và không gửi về extension.

Bạn có thể ẩn một nhà cung cấp khỏi ô chọn model bằng biểu tượng con mắt mà không cần xóa khóa (ví dụ khi tạm hết hạn mức).

## Các nhà cung cấp được hỗ trợ

| Nhà cung cấp | Tên biến môi trường khi chạy Bridge độc lập |
|---|---|
| OpenAI | `OPENAI_API_KEY` |
| Anthropic | `ANTHROPIC_API_KEY` |
| Google Gemini | `GEMINI_API_KEY` |
| OpenRouter | `OPENROUTER_API_KEY` |
| Groq | `GROQ_API_KEY` |
| KiraAI | `KIRA_API_KEY` |
| Qianwen | `QIANWEN_API_KEY` |
| Mistral AI | `MISTRAL_API_KEY` |
| DeepSeek | `DEEPSEEK_API_KEY` |

Ngoài ra có thể dùng model chạy cục bộ qua **Ollama** (mặc định `http://127.0.0.1:11434`, không cần khóa) hoặc **LM Studio** (đặt `LMSTUDIO_URL`, ví dụ `http://127.0.0.1:1234/v1`).

## Kiểm tra kết nối

1. Trong **Cài đặt → Chung**, bấm **Kiểm tra kết nối**.
2. Mở ô chọn model để xem danh sách model: model đám mây xếp trước, model chạy trên máy ghi “dự phòng” ở cuối.
3. Nếu danh sách trống, kiểm tra lại khóa, hạn mức tài khoản và kết nối mạng; sau khi sửa khóa, bấm kiểm tra lại.

## Lưu ý bảo mật

- Không dán khóa API vào chat hoặc gửi qua mạng xã hội.
- Nếu lỡ lộ khóa, thu hồi trên trang quản lý của nhà cung cấp và tạo khóa mới.
- Với khóa Meta/Facebook (Page Access Token, App Secret), dùng quyền tối thiểu cần thiết cho fanpage của bạn.
