# Triển khai Trợ Lý Vvc lên VPS (aaPanel)

Hướng dẫn dành cho VPS mới. Thư mục dự án trong tài liệu: `/www/wwwroot/vvc.ai.vn` (đổi theo site thật của bạn nếu khác).

## 1. Chuẩn bị trên aaPanel (làm một lần)

1. **Website → Add site**: nhập tên miền, chọn **PHP 8.2** trở lên, không tạo FTP.
2. **Databases → Add database**: tạo database MySQL, charset `utf8mb4`, collation `utf8mb4_unicode_ci`. Ghi lại tên database, user, mật khẩu để điền vào `.env`.
3. **App Store → PHP 8.2 → Settings → Install extensions**: bật đủ `fileinfo`, `mbstring`, `intl`, `zip`, `gd` (hoặc `imagick`), `pdo_mysql`, `bcmath`, `ctype`, `openssl`, `curl`, `xml`.
   - PHP bản **CLI** (lệnh `php` trong terminal, có thể là phiên bản khác bản web, ví dụ PHP 8.4) cũng phải ≥ 8.2 và có đủ các extension trên. Kiểm tra nhanh: `php -v && php -m | grep -iE 'fileinfo|mbstring|intl|zip|gd|pdo_mysql|bcmath|openssl|curl|xml'`.
   - **Composer** phải từ bản 2.2 trở lên (Laravel 12 yêu cầu `composer-runtime-api ^2.2`). Kiểm tra: `composer --version`; nếu cũ thì chạy `composer self-update`.
4. **Rewrite (đường dẫn đẹp)**:
   - **Apache:** dự án đã có sẵn `public/.htaccess`, chỉ cần module `mod_rewrite` đang bật.
   - **Nginx:** **Site → Config**, thêm vào block `server`:
     ```nginx
     location / {
         try_files $uri $uri/ /index.php?$query_string;
     }
     ```
5. **Giới hạn tải file lên (cho bộ cài và gói GPU)**: **App Store → PHP 8.x → Settings → Configuration**:
   - `upload_max_filesize = 4G`
   - `post_max_size = 4G`
   - `memory_limit = 512M`, `max_execution_time = 1800`, `max_input_time = 1800` (nếu có)
   - Nếu dùng Nginx, thêm `client_max_body_size 4G;` vào block `server` rồi reload Nginx.
   - Sau khi sửa php.ini phải restart PHP-FPM (trong aaPanel) để nhận giới hạn mới.
   - Repo đã có sẵn `config/livewire.php` nâng giới hạn upload tạm của Livewire lên 4 GiB (mặc định 12 MB) và `max_upload_time` 60 phút; `update.sh` chạy `php artisan config:cache` để áp dụng.

## 2. Cài đặt — chỉ 3 lệnh

Mở Terminal aaPanel (hoặc SSH), chạy đúng 3 lệnh:

```bash
cd /www/wwwroot/vvc.ai.vn
git clone https://github.com/Vivancang592/tro-ly-vvc-web.git .
bash install.sh
```

Lưu ý:
- **Dấu `.` ở cuối lệnh `git clone`** để tải mã nguồn vào thẳng `/www/wwwroot/vvc.ai.vn` (không tạo thư mục con), nhờ vậy `bash install.sh` chạy được ngay sau đó. Thư mục site phải đang trống — nếu aaPanel đã tạo sẵn file mặc định thì xóa trước: `chattr -i .user.ini 2>/dev/null; rm -f index.html 404.html .htaccess .user.ini`.
- Repo đang để private: GitHub hỏi `Username: Vivancang592` và `Password` → nhập **Personal Access Token** (quyền *Contents: Read-only*), không phải mật khẩu tài khoản.
- Nếu file `install.sh` đã có sẵn ở thư mục khác: `bash /đường-dẫn/install.sh /www/wwwroot/vvc.ai.vn` (script sẽ tự clone mã nguồn).

### `bash install.sh` làm gì?

Script tự làm hết các bước cài đặt, bạn **không cần gõ lại** các lệnh artisan:

1. Kiểm tra PHP ≥ 8.2, composer, git.
2. `composer install --no-dev --optimize-autoloader`.
3. Tạo `.env` từ `.env.example` và sinh `APP_KEY` — **dừng lại chờ** bạn mở `.env` (`nano .env`) điền `APP_URL=https://vvc.ai.vn`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` rồi lưu và nhấn Enter.
4. `php artisan migrate --force` tạo các bảng dữ liệu, sau đó `php artisan docs:sync` nạp sẵn bộ tài liệu hướng dẫn sử dụng vào `/docs`.
5. `php artisan storage:link` và `php artisan filament:assets` (tài nguyên CSS/JS/font của giao diện quản trị).
6. `php artisan config:cache`, `route:cache`, `view:cache`.
7. Cấp quyền ghi cho user `www` trên `storage/`, `bootstrap/cache/` (khi chạy bằng root).
8. Hỏi có tạo tài khoản quản trị (`php artisan make:filament-user`) ngay không.
9. In checklist các việc còn lại.

## 3. Việc còn lại sau khi script chạy xong

1. **Document root**: aaPanel → **Site directory** → trỏ về `/www/wwwroot/vvc.ai.vn/public`. (Nếu để gốc là thư mục dự án thì `.env` sẽ bị tải được từ trình duyệt.)
2. **HTTPS**: **Website → tên miền → SSL → Let's Encrypt** → Apply, bật **Force HTTPS**. Kiểm tra `APP_URL` trong `.env` là `https://...`; nếu vừa sửa thì chạy `php artisan config:cache`.
3. **Cron** (tự dọn lượt tải/lượt bấm quá 180 ngày): **Cron → Add task** mỗi phút:
   ```bash
   * * * * * cd /www/wwwroot/vvc.ai.vn && php artisan schedule:run >> /dev/null 2>&1
   ```
4. **Sao lưu**: tạo 2 tác vụ cron hằng ngày trong aaPanel — backup database và backup thư mục `storage` (chứa file cài đặt trong `storage/app/private/releases` và ảnh trong `storage/app/public`). Nên chép bản sao lưu về máy riêng.

## 4. Cập nhật mã nguồn

```bash
cd /www/wwwroot/vvc.ai.vn
bash update.sh
```

`update.sh` kiểm tra thay đổi cục bộ (có thì dừng) → `git pull --ff-only` → `composer install --no-dev` → `migrate --force` → `docs:sync` → làm mới `filament:assets` + cache. Không cần chạy thêm lệnh nào khác. Lệnh `php artisan docs:sync` đồng bộ các tệp `resources/usage-docs/*.md` vào bảng `docs` (xuất bản tài liệu mới/cập nhật nội dung theo slug).

## 5. Kiểm tra sau khi lên

Mở lần lượt và xác nhận từng mục:

- `/` — trang chủ hiển thị đúng, ảnh và CSS tải được
- `/tai-ve` — có nút tải ứng dụng; bấm tải thử và kiểm tra file tải về đúng dung lượng
- `/tai-ve#extension` — mục Extension trình duyệt hiện phiên bản, nút tải `.zip`, mã SHA-256 và 3 bước cài; bấm tải thử và kiểm tra zip có `manifest.json` ở gốc
- `/blog`, `/docs`, `/uu-dai` — danh sách hiển thị, mở được một bài/trang chi tiết; `/docs` có các tài liệu hướng dẫn sử dụng (3 nhóm Bắt đầu / Sử dụng / Hỗ trợ) sau khi chạy `php artisan docs:sync`
- `/app/uu-dai?theme=dark` — bản nhúng hiển thị nền tối, không có header/footer
- `/api/phien-ban` — trả về JSON có `version`, `download_url`, `sha256`
- `/api/tien-ich` — trả về JSON extension có `version`, `download_url`, `sha256`, `min_browser` (404 nếu chưa đăng extension)
- `/api/goi-gpu` — trả về JSON gói GPU có `version`, `download_url`, `sha256`, `size_bytes` (404 nếu chưa đăng gói GPU)
- `/admin` — đăng nhập được, các mục Bài viết / Chuyên mục / Tài liệu / Phiên bản / Sản phẩm liên kết / Cài đặt mở được (đường dẫn quản trị có thể đổi trong **Cài đặt → Bảo mật**, mặc định vẫn là `admin`; `robots.txt` và sitemap tự cập nhật theo)

### Phát hành extension trình duyệt

1. Tạo zip extension: `python desktop/packaging/build_release.py` (hoặc gọi riêng `zip_extension` nếu không muốn build lại app) → tệp `desktop/packaging/release/TroLyVvc-extension-<version>.zip`, lấy version từ `ai-assistant-extension/manifest.json` (hiện `0.5.9`), không gồm `tests/`, `__pycache__`, tệp ẩn.
2. Vào **Admin → Phiên bản → Tạo**, chọn **Loại phát hành = Extension trình duyệt**, nhập phiên bản trùng với `manifest.json` (ví dụ `0.5.9`), tải lên tệp `.zip`, có thể đặt `Hệ điều hành / trình duyệt tối thiểu` = `Chrome/Edge 116+`, bật **Xuất bản** rồi lưu.
3. Kiểm tra `/tai-ve#extension`, nút tải `/tai-extension/0.5.9` (tên tệp tải về `TroLyVvc-extension-0.5.9.zip`) và `/api/tien-ich`.
4. Số phiên bản của ứng dụng và extension độc lập nhau; chỉ cần duy nhất trong cùng loại. Updating code lần đầu cần chạy `php artisan migrate --force` để có cột `releases.type`.

### Phát hành gói GPU (PyTorch CUDA) cho trang Tạo giọng đọc

1. Tạo gói (chạy bằng Python/venv đã cài `torch==2.8.0+cu128`, `torchaudio==2.8.0+cu128`, `transformers==4.57.6`, `safetensors==0.7.0`):
   ```bash
   python desktop/packaging/build_gpu_pack.py --version 1.0.0
   ```
   Kết quả: `desktop/packaging/release/TroLyVvc-gpu-cuda128-1.0.0.zip` (~3 GB) và tệp `.sha256` đi kèm.
2. Trước khi upload, nâng giới hạn PHP/Nginx trên VPS: `upload_max_filesize` và `post_max_size` ≥ 4G, `client_max_body_size 4G;`, `max_execution_time`/timeout đủ lớn để upload và tải gói.
3. Vào **Admin → Phiên bản → Tạo**, chọn **Loại phát hành = Gói GPU**, nhập phiên bản trùng với `--version` (ví dụ `1.0.0`), tải lên tệp `.zip`, có thể ghi `Hệ điều hành / trình duyệt tối thiểu` = `Windows 10/11 64-bit · NVIDIA CUDA`, bật **Xuất bản** rồi lưu.
4. Kiểm tra `GET /api/goi-gpu` trả `version`, `download_url` (`/tai-goi-gpu/1.0.0`), `size_bytes`, `sha256`; tải thử một đoạn để chắc chắn file không bị giới hạn kích thước.
5. App tải gói qua API này khi người dùng chọn GPU trong trang **Tạo giọng đọc**; không cần phát hành lại bộ cài app khi chỉ đổi gói GPU (trừ khi đổi định dạng).
- Mở trên điện thoại thật, thử cả nút chuyển sáng/tối
- Chạy Lighthouse (Chrome DevTools) và xác nhận không có lỗi nghiêm trọng về trợ năng

---

## B. Nối web view trong app

Phần này là **đặc tả**, chưa viết code app. Khi biết app viết bằng ngôn ngữ/framework nào thì làm theo các yêu cầu dưới đây.

### Địa chỉ nhúng

- Nhúng `https://<tên miền>/app/uu-dai?theme=dark` khi app đang ở theme tối.
- Nhúng `https://<tên miền>/app/uu-dai?theme=light` khi app đang ở theme sáng.
- Không truyền thêm tham số nào khác vào URL.

### Mở liên kết ra ngoài

- Mọi liên kết có `target="_blank"` (các nút ra sàn) phải **mở bằng trình duyệt mặc định của Windows**, không mở trong web view.
- Cách làm: chặn sự kiện mở cửa sổ mới của web view, lấy URL rồi gọi lệnh mở trình duyệt mặc định của hệ điều hành.

### Giới hạn điều hướng

- Web view chỉ cho điều hướng trong chính tên miền của web.
- Chặn mọi tên miền khác: nếu URL không thuộc tên miền của web thì không tải trong web view, chuyển sang trình duyệt mặc định hoặc bỏ qua.

### Không cho web gọi vào app

- Không cho trang web gọi vào hàm hệ thống của app (không mở cầu nối JS ↔ app).
- Không truyền API key, dữ liệu bán hàng, hay bất kỳ thông tin nội bộ nào vào URL hoặc vào web view.

### Mất mạng hoặc web lỗi

- Hiện thông báo: **"Không tải được ưu đãi, vui lòng thử lại sau."**
- App vẫn dùng bình thường, không bị treo và không chặn các chức năng khác.

### Kiểm tra bản mới

- Gọi `GET https://<tên miền>/api/phien-ban`, so `version` với phiên bản đang cài.
- Nếu bản trên web mới hơn: hiện nút tải, mở `download_url` bằng trình duyệt mặc định.
- Sau khi tải xong, có thể đối chiếu `sha256` với file vừa tải để kiểm tra toàn vẹn.
- Nếu API trả `min_version` (đặt trong **Cài đặt → Cập nhật ứng dụng**) và phiên bản đang cài thấp hơn giá trị này, nên yêu cầu người dùng cập nhật trước khi tiếp tục.

### Công bố tiếp thị

- Hiển thị cho người dùng câu công bố tiếp thị — câu này đã có sẵn trong trang nhúng, không cần chép lại vào app.
