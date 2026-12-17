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

say "Kiểm tra môi trường"
for bin in php composer git; do
  command -v "$bin" >/dev/null 2>&1 || fail "Thiếu lệnh '$bin'. Hãy cài đặt trước khi chạy script."
done

php -r 'exit(version_compare(PHP_VERSION, "8.2.0", ">=") ? 0 : 1);' \
  || fail "Cần PHP 8.2 trở lên (đang có: $(php -v | head -n 1))."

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

say "5/7 Liên kết thư mục lưu trữ và tài nguyên giao diện quản trị"
php artisan storage:link >/dev/null 2>&1 || true
php artisan filament:assets >/dev/null 2>&1 || true

say "6/7 Tối ưu cache"
php artisan config:cache --ansi
php artisan route:cache --ansi
php artisan view:cache --ansi

say "7/7 Quyền thư mục"
if [ "$(id -u)" = "0" ] && id www >/dev/null 2>&1; then
  chown -R www:www storage bootstrap/cache
  chmod -R 775 storage bootstrap/cache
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
