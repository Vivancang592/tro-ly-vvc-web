#!/usr/bin/env bash
# Cài đặt nhanh website Trợ Lý Vvc lên máy chủ mới (Linux / VPS).
# Cách dùng trên VPS (thư mục site phải đang trống):
#   cd /www/wwwroot/vvc.ai.vn
#   git clone https://github.com/Vivancang592/tro-ly-vvc-web.git .
#   bash install.sh
#
# Hoặc nếu file install.sh đã có sẵn ở chỗ khác, truyền thư mục cài đặt:
#   bash install.sh /www/wwwroot/vvc.ai.vn
set -euo pipefail

# Không để Composer hỏi "Continue as root/super user [yes]?" khi chạy bằng root.
export COMPOSER_ALLOW_SUPERUSER=1

REPO_URL="https://github.com/Vivancang592/tro-ly-vvc-web.git"
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
APP_DIR="${1:-/www/wwwroot/vvc.ai.vn}"
IN_PLACE=0

# Nếu đang chạy script ngay trong thư mục mã nguồn đã clone thì cài tại chỗ.
if [ -f "$SCRIPT_DIR/artisan" ] && [ -d "$SCRIPT_DIR/.git" ]; then
  IN_PLACE=1
  APP_DIR="$SCRIPT_DIR"
fi

say() { printf "\n\033[1;34m==> %s\033[0m\n" "$*"; }
fail() { printf "\n\033[1;31mLỖI: %s\033[0m\n" "$*" >&2; exit 1; }
trap 'printf "\n\033[1;31mScript dừng vì một lệnh phía trên bị lỗi. Xem thông báo lỗi, khắc phục rồi chạy lại: bash install.sh\033[0m\n" >&2' ERR

say "Kiểm tra môi trường"
for bin in php composer git; do
  command -v "$bin" >/dev/null 2>&1 || fail "Thiếu lệnh '$bin'. Hãy cài đặt trước khi chạy script."
done

# Gọi PHP/PHP-unit ở chế độ im lặng để không in cảnh báo khởi động (vd. extension bị nạp trùng).
php_quiet() { php -d display_errors=0 -d display_startup_errors=0 -d error_reporting=0 "$@" 2>/dev/null; }

PHP_VERSION_CLI="$(php_quiet -r 'echo PHP_VERSION;' || true)"
php_quiet -r 'exit(version_compare(PHP_VERSION, "8.2.0", ">=") ? 0 : 1);' \
  || fail "Cần PHP 8.2 trở lên (đang có: ${PHP_VERSION_CLI:-không đọc được} tại $(command -v php))."

# Kiểm tra extension PHP cho bản CLI đang dùng (khác với bản PHP của website trên aaPanel).
REQUIRED_EXTS="ctype curl dom fileinfo filter hash mbstring openssl pcre pdo pdo_mysql session tokenizer xml intl zip gd bcmath"
MISSING_EXTS=""
for ext in $REQUIRED_EXTS; do
  php_quiet -r "exit(extension_loaded('$ext') ? 0 : 1);" || MISSING_EXTS="$MISSING_EXTS $ext"
done

if [ -n "$MISSING_EXTS" ]; then
  CLI_INI="$(php --ini 2>/dev/null | grep -i 'Loaded Configuration' | sed 's/.*: *//' || true)"
  fail "PHP CLI ($(command -v php), phiên bản ${PHP_VERSION_CLI:-?}) đang thiếu extension:$MISSING_EXTS
Cách sửa: vào aaPanel → App Store → PHP → Settings → Install extensions và bật các extension trên
(hoặc sửa file ini CLI: ${CLI_INI:-php --ini}).
Sau đó chạy lại: bash install.sh"
fi

# Laravel 12 cần Composer >= 2.2 (composer-runtime-api ^2.2).
COMPOSER_VERSION="$(php_quiet "$(command -v composer)" --version --no-ansi < /dev/null 2>/dev/null | grep -i 'Composer version' | head -n 1 | grep -oE '[0-9]+\.[0-9]+\.[0-9]+' | head -n 1 || true)"
if [ -z "$COMPOSER_VERSION" ]; then
  COMPOSER_VERSION="$(composer --version --no-ansi < /dev/null 2>/dev/null | grep -i 'Composer version' | head -n 1 | grep -oE '[0-9]+\.[0-9]+\.[0-9]+' | head -n 1 || true)"
fi
if [ -z "$COMPOSER_VERSION" ] || [ "$(printf '%s\n%s\n' '2.2.0' "$COMPOSER_VERSION" | sort -V | head -n 1)" != "2.2.0" ]; then
  fail "Composer trên máy quá cũ (đang có: ${COMPOSER_VERSION:-không đọc được phiên bản} tại $(command -v composer)); cần từ 2.2 trở lên.
Cách sửa:
  composer self-update
hoặc tải bản mới tại https://getcomposer.org/download/
Sau đó chạy lại: bash install.sh"
fi

echo "PHP CLI: $(command -v php) (${PHP_VERSION_CLI}) | Composer: ${COMPOSER_VERSION} | môi trường đạt."

if [ "$IN_PLACE" = "1" ]; then
  say "1/7 Dùng mã nguồn đã có sẵn tại $APP_DIR"
  cd "$APP_DIR"
else
  if [ -e "$APP_DIR" ] && [ -n "$(ls -A "$APP_DIR" 2>/dev/null || true)" ]; then
    fail "Thư mục $APP_DIR đã có dữ liệu. Chọn thư mục khác, hoặc vào thẳng thư mục đó rồi chạy: bash install.sh"
  fi

  say "1/7 Tải mã nguồn từ GitHub về $APP_DIR"
  mkdir -p "$APP_DIR"
  git clone --depth 1 "$REPO_URL" "$APP_DIR"
  cd "$APP_DIR"
fi

say "2/7 Cài thư viện PHP (composer install --no-dev)"
COMPOSER_ALLOW_SUPERUSER=1 composer install --no-dev --optimize-autoloader --no-interaction

say "3/7 Tạo file .env và APP_KEY"
[ -f .env ] || cp .env.example .env
php artisan key:generate --force --ansi >/dev/null

grep -q '^APP_KEY=base64:' .env || fail "Chưa tạo được APP_KEY trong .env."

cat <<'NOTE'

------------------------------------------------------------------
Hãy mở file .env và điền thông tin thật:
  APP_URL=https://<tên miền>
  DB_DATABASE, DB_USERNAME, DB_PASSWORD
(APP_ENV=production, APP_DEBUG=false, SESSION_SECURE_COOKIE=true đã có sẵn trong .env.example)
Lưu ý: SESSION_SECURE_COOKIE=true cần website chạy HTTPS mới đăng nhập được admin.
Sửa xong .env, quay lại đây và nhấn Enter để tiếp tục.
------------------------------------------------------------------
NOTE
read -r -p "Nhấn Enter khi đã sửa xong .env..." _

say "4/7 Tạo bảng dữ liệu (php artisan migrate --force)"
php artisan migrate --force --ansi
php artisan docs:sync --ansi

say "5/7 Liên kết thư mục lưu trữ và tài nguyên giao diện quản trị"
php artisan storage:link >/dev/null 2>&1 || true
mkdir -p storage/app/private/releases
if [ ! -e public/downloads ] || [ -L public/downloads ]; then
  ln -sfn "$(pwd)/storage/app/private/releases" "$(pwd)/public/downloads"
fi
php artisan filament:assets >/dev/null 2>&1 || true

say "6/7 Tối ưu cache"
php artisan config:cache --ansi
php artisan route:cache --ansi
php artisan view:cache --ansi

say "7/7 Quyền thư mục"
if [ "$(id -u)" = "0" ] && id www >/dev/null 2>&1; then
  chown -R www:www storage bootstrap/cache
  # Chỉ đặt quyền thực thi cho thư mục, file giữ 664 để không đổi mode các file .gitignore đang theo dõi.
  find storage bootstrap/cache -type d -exec chmod 775 {} +
  find storage bootstrap/cache -type f -exec chmod 664 {} +
  echo "Đã cấp quyền cho user www."
else
  echo "Bỏ qua chown (không phải root hoặc không có user www). Nhớ cấp quyền ghi cho storage/ và bootstrap/cache/."
fi

if [ -t 0 ]; then
  read -r -p "Tạo tài khoản quản trị ngay bây giờ? (y/N) " create_admin
  case "$create_admin" in
    y|Y) php artisan make:filament-user ;;
  esac
fi

cat <<EOF

Đã cài xong mã nguồn tại: $APP_DIR

Việc cần làm tiếp trên aaPanel / webserver:
  1) Trỏ Document root của website vào: $APP_DIR/public
  2) Bật HTTPS (Let's Encrypt), đặt APP_URL=https://<tên miền> trong .env
     rồi chạy:  php artisan config:cache
  3) Thêm cron mỗi phút để dọn dữ liệu cũ tự động:
       * * * * * cd $APP_DIR && php artisan schedule:run >> /dev/null 2>&1
  4) Trang quản trị mặc định: https://<tên miền>/admin
     (có thể đổi trong Admin → Cài đặt → Bảo mật)
EOF
