# Triển khai Trợ Lý Vvc lên VPS (aaPanel)

Tài liệu này viết cho người làm theo từng bước. Toàn bộ lệnh chạy trong thư mục gốc dự án trên VPS, trừ khi có ghi chú khác.

> **Thư mục dự án trên VPS:** `/www/wwwroot/vvc.ai.vn` (thay bằng đường dẫn site thật của bạn nếu khác). Sau khi có tên miền, cập nhật `APP_URL` trong `.env` và chạy lại bước 7.

## Cài nhanh bằng script

Dự án có sẵn hai script chạy trong terminal, thực hiện đúng các bước bên dưới.

### Cài đặt lần đầu

Trên VPS (Terminal aaPanel hoặc SSH), thư mục site phải đang trống — nếu aaPanel đã tạo sẵn file mặc định thì xóa trước:

```bash
cd /www/wwwroot/vvc.ai.vn
chattr -i .user.ini 2>/dev/null; rm -f index.html 404.html .htaccess .user.ini
git clone https://github.com/Vivancang592/tro-ly-vvc-web.git .
bash install.sh
```

- **Dấu `.` ở cuối lệnh `git clone`** để tải mã nguồn vào thẳng `/www/wwwroot/vvc.ai.vn` (không tạo thư mục con), nhờ vậy `bash install.sh` chạy được ngay sau đó.
- Repo đang để private: GitHub hỏi `Username: Vivancang592` và `Password` → nhập Personal Access Token (quyền *Contents: Read-only*).
- `install.sh` tự động: kiểm tra PHP ≥ 8.2 + composer + git → `composer install --no-dev` → tạo `.env` + APP_KEY (dừng lại chờ bạn điền database/tên miền) → `migrate --force` → `storage:link` + `filament:assets` → cache → chown `www` → hỏi tạo tài khoản quản trị.
- Nếu file `install.sh` đã có sẵn ở thư mục khác, có thể chạy: `bash /đường-dẫn/install.sh /www/wwwroot/vvc.ai.vn` (script sẽ tự `git clone`).

### Cập nhật mã nguồn

```bash
cd /www/wwwroot/vvc.ai.vn
bash update.sh          # nhánh main (mặc định)
```

`update.sh` kiểm tra thay đổi cục bộ → `git pull --ff-only` → `composer install --no-dev` → `migrate --force` → làm mới `filament:assets` + cache. Script dừng nếu đang có thay đổi chưa commit.

Sau khi cài xong vẫn cần làm thủ công: trỏ **Document root** vào `/www/wwwroot/vvc.ai.vn/public`, bật HTTPS, thêm cron `php artisan schedule:run` mỗi phút.

---

## A. Triển khai

### 1. Trước khi lên VPS (làm trên máy dev)

1. Chạy `composer install --no-dev --optimize-autoloader` để chắc chắn bản chạy không cần gói dev.
2. Kiểm tra `.env.example` đã đủ các khóa cần thiết (đã cập nhật sẵn trong dự án: `APP_*`, `DB_*`, `SESSION_DRIVER=file`, `CACHE_STORE=file`, `QUEUE_CONNECTION=sync`, `FILESYSTEM_DISK=local`).
3. Không đưa lên git: `.env`, `vendor/`, `storage/app/private/releases/`, `public/storage`, `node_modules/`. Các mục này đã nằm trong `.gitignore` và trong các file `.gitignore` con của `storage/`.
4. Trên VPS, vào thẳng thư mục site rồi clone mã nguồn vào đó rồi chạy script cài đặt (xem mục **Cài nhanh bằng script** ở trên):
   ```bash
   cd /www/wwwroot/vvc.ai.vn
   git clone https://github.com/Vivancang592/tro-ly-vvc-web.git .
   bash install.sh
   ```

### 2. Tạo website trên aaPanel

1. Vào **Website → Add site**: nhập tên miền, chọn **PHP 8.2** trở lên, không tạo FTP.
2. Mở site vừa tạo → **Site directory** → sửa **Document root** trỏ tới thư mục `public` của dự án (ví dụ `/www/wwwroot/vvc.ai.vn/public`). Đây là bước quan trọng: nếu để gốc là thư mục dự án thì `.env` sẽ bị tải được từ trình duyệt.
3. Vào **Databases → Add database**: tạo database MySQL, charset `utf8mb4`, collation `utf8mb4_unicode_ci`. Ghi lại tên database, user, mật khẩu để điền vào `.env`.
4. Vào **App Store → PHP 8.2 → Settings → Install extensions**, bật đủ: `fileinfo`, `mbstring`, `intl`, `zip`, `gd` (hoặc `imagick`), `pdo_mysql`, `bcmath`, `ctype`, `openssl`. Thiếu `intl` hoặc `fileinfo` thì Filament và phần tải file sẽ lỗi.

### 3. Rewrite (đường dẫn đẹp)

- **Apache:** dự án đã có `public/.htaccess` sẵn, không cần làm gì thêm. Chỉ cần module `mod_rewrite` đang bật.
- **Nginx:** mở **Site → Config**, thêm vào trong block `server`:
  ```nginx
  location / {
      try_files $uri $uri/ /index.php?$query_string;
  }
  ```

### 4. Giới hạn tải file lên (cho file cài đặt)

1. Trong **App Store → PHP 8.2 → Settings → Configuration**, sửa:
   - `upload_max_filesize` = lớn hơn dung lượng bộ cài (ví dụ `256M`)
   - `post_max_size` = lớn hơn `upload_max_filesize` (ví dụ `300M`)
2. Nếu dùng Nginx, thêm vào block `server`: `client_max_body_size 300M;` rồi reload Nginx.
3. Nếu bộ cài quá lớn để tải qua trình duyệt: chép file bằng SFTP vào `storage/app/private/releases/`, sau đó nhập đường dẫn dạng `releases/<tên file>` vào ô **File cài đặt** trong `/admin/releases`. Nếu form hiện tại chỉ cho chọn file, cần sửa form cho phép nhập chữ — **hỏi lại người phụ trách trước khi đổi**.

### 5. Cấu hình thật

1. Copy `.env.example` thành `.env` trên VPS.
2. Điền các giá trị:
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_URL=https://<tên miền>`
   - `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` theo database ở bước 2
3. Chạy lần lượt:
   ```bash
   composer install --no-dev --optimize-autoloader
   php artisan key:generate      # chỉ chạy lần đầu, sinh APP_KEY
   php artisan migrate --force
   php artisan storage:link
   php artisan filament:assets   # chép CSS/JS/font của giao diện quản trị vào public/
   php artisan make:filament-user
   ```
   `make:filament-user` để tạo tài khoản đăng nhập `/admin` (tự nhập email và mật khẩu, không ghi mật khẩu vào tài liệu này).

### 6. Quyền thư mục

Cho user của web (thường là `www`) quyền ghi vào `storage` và `bootstrap/cache`:

```bash
chown -R www:www storage bootstrap/cache
chmod -R 775 storage bootstrap/cache
```

### 7. Tối ưu

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Mỗi lần cập nhật code mới, chạy lại đúng ba lệnh trên (và `php artisan migrate --force` nếu có migration mới).

### 8. HTTPS

1. Trong aaPanel: **Website → tên miền → SSL → Let's Encrypt**, chọn tên miền rồi Apply.
2. Bật **Force HTTPS** để chuyển hướng toàn bộ HTTP sang HTTPS.
3. Sau khi có HTTPS, kiểm tra lại `APP_URL` đúng là `https://...` rồi chạy lại bước 7.

### 9. Sao lưu

1. Trong aaPanel: **Cron → Add task**, tạo 2 tác vụ định kỳ hằng ngày:
   - Backup database `tro_ly_vvc`
   - Backup thư mục `storage` (chứa file cài đặt trong `storage/app/private/releases` và ảnh sản phẩm trong `storage/app/public`)
2. Nên chép bản sao lưu về máy riêng, không chỉ để trên VPS.

### 10. Kiểm tra sau khi lên

Mở lần lượt và xác nhận từng mục:

- `/` — trang chủ hiển thị đúng, ảnh và CSS tải được
- `/tai-ve` — có nút tải; bấm tải thử và kiểm tra file tải về đúng dung lượng
- `/blog`, `/docs`, `/uu-dai` — danh sách hiển thị, mở được một bài/trang chi tiết
- `/app/uu-dai?theme=dark` — bản nhúng hiển thị nền tối, không có header/footer
- `/api/phien-ban` — trả về JSON có `version`, `download_url`, `sha256`
- `/admin` — đăng nhập được, các mục Bài viết / Chuyên mục / Tài liệu / Phiên bản / Sản phẩm liên kết / Cài đặt mở được (đường dẫn quản trị có thể đổi trong **Cài đặt → Bảo mật**, mặc định vẫn là `admin`; `robots.txt` và sitemap tự cập nhật theo)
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
