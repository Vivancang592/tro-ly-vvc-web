Trợ Lý Vvc hoạt động theo mô hình **BYOK** (bạn tự dùng khóa API của mình). Ứng dụng không bán khóa API, không trừ tiền và không lưu khóa trên máy chủ. Bài viết này tổng hợp đường dẫn đăng ký và lấy khóa của các nhà cung cấp đang được Trợ Lý Vvc hỗ trợ.

> Trong ứng dụng, mở **Cài đặt → Khóa API** và bấm **Xem hướng dẫn lấy khóa** để quay lại chuyên mục này. Nhập khóa vào ô tương ứng rồi bấm **Lưu**; khóa được mã hóa bằng Windows DPAPI trên máy bạn.

## Nhà cung cấp model

| Nhà cung cấp | Tên biến / khóa trong app | Trang lấy khóa API |
|---|---|---|
| OpenAI (chat, ảnh, video) | `OPENAI_API_KEY` | [Lấy khóa OpenAI](https://platform.openai.com/api-keys) |
| Anthropic (Claude) | `ANTHROPIC_API_KEY` | [Lấy khóa Anthropic](https://console.anthropic.com/settings/keys) |
| Google Gemini (chat, ảnh, video) | `GEMINI_API_KEY` | [Lấy khóa Google Gemini](https://aistudio.google.com/app/apikey) |
| OpenRouter | `OPENROUTER_API_KEY` | [Lấy khóa OpenRouter](https://openrouter.ai/keys) |
| Groq | `GROQ_API_KEY` | [Lấy khóa Groq](https://console.groq.com/keys) |
| KiraAI (chat, ảnh, video) | `KIRA_API_KEY` | [Đăng ký và lấy khóa KiraAI](https://kiraai.vn/?ref=0867148592vc) |
| Qianwen (chat, Qwen-Image, video) | `QIANWEN_API_KEY` | [Lấy khóa Qianwen](https://platform.qianwenai.com/pricing/api) |
| Mistral AI | `MISTRAL_API_KEY` | [Lấy khóa Mistral AI](https://console.mistral.ai/api-keys) |
| DeepSeek | `DEEPSEEK_API_KEY` | [Lấy khóa DeepSeek](https://platform.deepseek.com/api_keys) |

Chỉ cần **một** khóa hợp lệ để bắt đầu sử dụng chat. Nếu dùng nhiều nhà cung cấp, bạn có thể nhập nhiều khóa và chọn model tương ứng trong ứng dụng.

## Dịch vụ tra cứu web (tùy chọn)

Các khóa dưới đây giúp model tra cứu thông tin mới ổn định hơn:

| Dịch vụ | Tên biến / khóa trong app | Trang lấy khóa |
|---|---|---|
| Tavily | `TAVILY_API_KEY` | [Lấy khóa Tavily](https://app.tavily.com/home) |
| Brave Search | `BRAVE_API_KEY` | [Lấy khóa Brave Search](https://api.search.brave.com/app/keys) |
| Serper | `SERPER_API_KEY` | [Lấy khóa Serper](https://serper.dev/dashboard) |

Nếu chưa cấu hình khóa tra cứu, ứng dụng vẫn tìm kiếm bằng Google (và tự chuyển sang DuckDuckGo nếu Google chặn truy vấn tự động).

## Kết nối Meta / Facebook (tùy chọn, cho Quản lý bài viết)

| Mục | Tên biến / khóa trong app | Nơi lấy |
|---|---|---|
| ID fanpage | `META_PAGE_ID` | [Facebook Business → Trang](https://business.facebook.com/settings/pages) |
| Page Access Token | `META_PAGE_ACCESS_TOKEN` | [Graph API Explorer](https://developers.facebook.com/tools/explorer/) |
| Meta App Secret | `META_APP_SECRET` | [Meta for Developers → Ứng dụng](https://developers.facebook.com/apps/) |

Page Access Token cần quyền `pages_manage_posts`. Meta App Secret chỉ cần khi ứng dụng Meta của bạn bật tùy chọn “Require App Secret”.

## Cách nhập khóa trong ứng dụng

1. Mở **☰ → Cài đặt → Khóa API**.
2. Mở trang của nhà cung cấp ở bảng trên, đăng nhập và tạo khóa API mới.
3. Sao chép khóa, dán vào ô của nhà cung cấp tương ứng trong ứng dụng rồi bấm **Lưu**.
4. Nếu muốn dùng cảnh báo/khóa từ biến môi trường Windows, đặt biến trùng tên trong bảng; ứng dụng vẫn hiển thị trạng thái đã có khóa.
5. Quay lại **Cài đặt → Chung** và bấm **Kiểm tra kết nối** để tải lại danh sách model.

## Lưu ý về chi phí và bảo mật

- Mỗi nhà cung cấp có hạn mức miễn phí hoặc bảng giá riêng; chi phí phát sinh được tính theo tài khoản của bạn. Hãy kiểm tra hạn mức trước khi dùng model đắt tiền.
- Không dán khóa API vào chat, không gửi qua mạng xã hội và không đưa lên git. Nếu lỡ lộ khóa, hãy thu hồi trên trang nhà cung cấp và tạo khóa mới.
- Một số đường dẫn trong bài có thể là liên kết giới thiệu (ví dụ KiraAI); giá bạn trả không thay đổi khi đăng ký qua các liên kết này.
