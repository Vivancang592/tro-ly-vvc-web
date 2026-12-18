# Trợ Lý Vvc — Website chính thức

Website giới thiệu, phát hành và cập nhật ứng dụng **Trợ Lý Vvc** — trợ lý AI miễn phí cho cửa hàng nhỏ và vừa (viết nội dung Fanpage, tạo ảnh, video, giọng đọc và quản lý bán hàng ngay trên máy Windows).

## Tính năng

### Trang công khai
- **Trang chủ**: giới thiệu tính năng, bài viết mới, ưu đãi nổi bật, câu hỏi thường gặp.
- **Tải về** (`/tai-ve`): phiên bản ứng dụng Windows mới nhất, mục riêng `#extension` cho extension Chrome/Edge (zip + hướng dẫn cài), mã SHA-256 để đối chiếu và danh sách phiên bản ứng dụng trước.
- **Blog** (`/blog`) và **Tài liệu / Hướng dẫn** (`/docs`): chuyên mục, phân trang, bài liên quan. Bộ tài liệu sử dụng có sẵn nằm trong `resources/usage-docs/*.md`, được đồng bộ vào bảng `docs` bằng lệnh `php artisan docs:sync` (tự chạy khi `update.sh` / `install.sh`).
- **Ưu đãi** (`/uu-dai`): sản phẩm gợi ý cho cửa hàng, lọc theo loại (sỉ/bán lẻ), nhóm, khoảng giá, tỉnh/thành; có công bố liên kết tiếp thị.
- **Bản nhúng cho ứng dụng** (`/app/uu-dai`) và liên kết chuyển hướng `/go/{slug}` (noindex).
- **Chính sách riêng tư** (`/chinh-sach`), **Điều khoản sử dụng** (`/dieu-khoan`). Thông tin liên hệ (email/Zalo/Facebook) hiển thị ở chân trang.
- Giao diện sáng/tối, responsive; nút **Ủng hộ tác giả** (mã QR VietQR), popup thông báo, font Be Vietnam Pro tự host.
- SEO: canonical, Open Graph/Twitter Card, ảnh chia sẻ 1200×630, JSON-LD, `/sitemap.xml`, `/robots.txt` động.

### Trang quản trị (`/admin`, có thể đổi trong Cài đặt)
- Quản lý **Phiên bản** (loại *Ứng dụng Windows*, *Extension trình duyệt* hoặc *Gói GPU*, tải tệp `.exe`/`.zip`, tự tính dung lượng và SHA-256; lọc theo loại; số phiên bản chỉ cần duy nhất trong từng loại), **Bài viết**, **Chuyên mục**, **Tài liệu**, **Sản phẩm liên kết**.
- **Thống kê** lượt tải, lượt bấm; **Cài đặt**: tên website, đường dẫn quản trị, thông báo popup, liên hệ, SEO, phiên bản tối thiểu, thông tin ngân hàng nhận ủng hộ.
- Hồ sơ cá nhân: đổi họ tên, email, mật khẩu; ảnh đại diện tự sinh.

### API & bảo mật
- `GET /api/phien-ban`: JSON bản phát hành ứng dụng mới nhất để ứng dụng kiểm tra cập nhật (`version`, `download_url`, `sha256`, `size_bytes`, `min_os`, `min_version`, `notes`, `published_at`).
- `GET /api/tien-ich`: JSON phiên bản extension trình duyệt mới nhất (`version`, `download_url`, `sha256`, `size_bytes`, `min_browser`, `title`, `notes`, `published_at`; 404 nếu chưa có).
- `GET /api/goi-gpu`: JSON gói GPU PyTorch CUDA mới nhất cho trang Tạo giọng đọc (`version`, `download_url`, `sha256`, `size_bytes`, `title`, `notes`, `published_at`; 404 nếu chưa có). Tệp tải tại `/tai-goi-gpu/{version}`.
- Security headers: CSP, X-Frame-Options, X-Content-Type-Options, Referrer-Policy, Permissions-Policy, HSTS (khi HTTPS); loại bỏ `X-Powered-By`; giới hạn tần suất tải file / bấm liên kết / API.
- IP được băm một chiều (HMAC-SHA256); dữ liệu lượt tải, lượt bấm tự dọn sau 180 ngày (`php artisan analytics:prune`, chạy hằng ngày theo lịch).

## Công nghệ

- PHP 8.2+, Laravel 12, Filament 5, MySQL.
- Giao diện CSS/JS thuần trong `public/assets` (không cần build NPM).

## Cài đặt nhanh

```bash
composer install
cp .env.example .env
php artisan key:generate
# Sửa DB_* trong .env (MySQL, charset utf8mb4)
php artisan migrate
php artisan storage:link
php artisan filament:assets
php artisan make:filament-user
php artisan serve
```

- Mở `http://127.0.0.1:8000`, trang quản trị mặc định tại `/admin`.
- Tải file phát hành trong **Admin → Phiên bản** (chọn loại *Ứng dụng Windows* cho `.exe`, *Extension trình duyệt* cho `.zip` tạo bởi `desktop/packaging/build_release.py`, hoặc *Gói GPU* cho `.zip` tạo bởi `desktop/packaging/build_gpu_pack.py`): giới hạn dung lượng phụ thuộc `upload_max_filesize`, `post_max_size` của PHP và `client_max_body_size` của Nginx. Gói GPU ~3 GB nên cần nâng các giới hạn này (ví dụ 4 GB) trước khi upload; nên tăng `max_execution_time`/timeout Nginx để tải gói lớn không bị ngắt.
- Sau khi cập nhật mã nguồn cần chạy `php artisan migrate --force` để thêm cột `releases.type`, rồi làm mới cache (`php artisan optimize:clear` hoặc `optimize`).
- Hẹn giờ hệ thống chạy `php artisan schedule:run` mỗi phút (cron) để lệnh dọn dữ liệu cũ hoạt động.

## Triển khai

### Cài đặt lần đầu trên VPS (aaPanel)

Thư mục site cần đang trống (nếu aaPanel đã tạo sẵn `index.html`, `404.html`, `.htaccess` thì xóa trước: `rm -f index.html 404.html .htaccess .user.ini` — thêm `chattr -i .user.ini` nếu file bị khóa). Chạy đúng 3 lệnh:

```bash
cd /www/wwwroot/vvc.ai.vn
git clone https://github.com/Vivancang592/tro-ly-vvc-web.git .
bash install.sh
```

- Dấu `.` ở cuối lệnh clone để tải mã nguồn vào thẳng thư mục `/www/wwwroot/vvc.ai.vn`.
- Repo đang để private: GitHub sẽ hỏi `Username: Vivancang592` và `Password` → nhập **Personal Access Token** (quyền *Contents: Read-only*), không phải mật khẩu tài khoản.
- Script tự làm: kiểm tra môi trường (PHP CLI ≥ 8.2 đủ extension, Composer ≥ 2.2) → `composer install --no-dev` → tạo `.env` + `APP_KEY` → **dừng lại chờ** bạn điền `APP_URL`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` trong `.env` → `migrate --force` → `storage:link` + `filament:assets` → cache cấu hình/route/view → cấp quyền `storage/`, `bootstrap/cache/` → hỏi tạo tài khoản quản trị.
- Sau khi xong: trỏ **Document root** của site vào `/www/wwwroot/vvc.ai.vn/public`, bật HTTPS, thêm cron mỗi phút:
  ```bash
  * * * * * cd /www/wwwroot/vvc.ai.vn && php artisan schedule:run >> /dev/null 2>&1
  ```

### Cập nhật mã nguồn từ git

```bash
cd /www/wwwroot/vvc.ai.vn
bash update.sh          # nhánh main (mặc định)
```

Script kiểm tra thay đổi cục bộ → `git pull --ff-only` → cài lại composer → `migrate --force` → `docs:sync` → làm mới tài nguyên quản trị và cache. Dừng an toàn nếu đang có thay đổi chưa commit.

Xem hướng dẫn từng bước tại [TRIEN-KHAI.md](TRIEN-KHAI.md) (aaPanel/VPS, HTTPS, `.env` production, đặc tả web view cho ứng dụng).

## Cấu trúc thư mục chính

- `app/Http/Controllers` — controller công khai và API; `app/Filament` — quản trị; `app/Models`, `app/Support` (`VietQr`, `IpHash`…).
- `resources/views` — giao diện Blade; `public/assets` — CSS/JS/font/ảnh tự phục vụ.
- `routes/web.php`, `routes/api.php`, `routes/console.php` — route và lịch dọn dữ liệu.

© Trợ Lý Vvc
