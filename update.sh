#!/usr/bin/env bash
# Cập nhật mã nguồn website Trợ Lý Vvc từ GitHub (git pull) và áp dụng thay đổi.
# Cách dùng:  bash update.sh [nhánh]     (mặc định: main)
set -euo pipefail

# Không để Composer hỏi "Continue as root/super user [yes]?" khi chạy bằng root.
export COMPOSER_ALLOW_SUPERUSER=1

cd "$(dirname "$0")"
BRANCH="${1:-main}"

say() { printf "\n\033[1;34m==> %s\033[0m\n" "$*"; }
fail() { printf "\n\033[1;31mLỖI: %s\033[0m\n" "$*" >&2; exit 1; }

for bin in php composer git; do
  command -v "$bin" >/dev/null 2>&1 || fail "Thiếu lệnh '$bin'. Hãy cài đặt trước khi chạy script."
done

[ -d .git ] || fail "Thư mục $(pwd) không phải kho git. Chạy script trong thư mục dự án đã clone."
[ -f .env ] || fail "Chưa có file .env trong $(pwd)."

say "1/5 Kiểm tra thay đổi cục bộ"
if ! git diff --quiet || ! git diff --cached --quiet; then
  fail "Đang có thay đổi chưa commit trong mã nguồn. Hãy commit hoặc 'git stash' trước khi cập nhật."
fi

say "2/5 Kéo mã nguồn mới từ GitHub (nhánh $BRANCH)"
git fetch origin "$BRANCH"
git checkout "$BRANCH"
git pull --ff-only origin "$BRANCH" || fail "Không thể kéo nhanh (fast-forward). Kiểm tra lịch sử git trên máy chủ."
git log --oneline -1

say "3/5 Cài thư viện PHP (composer install --no-dev)"
COMPOSER_ALLOW_SUPERUSER=1 composer install --no-dev --optimize-autoloader --no-interaction

say "4/5 Cập nhật cơ sở dữ liệu, tài nguyên quản trị và cache"
php artisan migrate --force --ansi
php artisan docs:sync --ansi
[ -e public/storage ] || php artisan storage:link >/dev/null 2>&1 || true
mkdir -p storage/app/private/releases
if [ ! -e public/downloads ] || [ -L public/downloads ]; then
  ln -sfn "$(pwd)/storage/app/private/releases" "$(pwd)/public/downloads"
fi
php artisan filament:assets >/dev/null 2>&1 || true
php artisan config:cache --ansi
php artisan route:cache --ansi
php artisan view:cache --ansi

if [ "$(id -u)" = "0" ] && id www >/dev/null 2>&1; then
  chown -R www:www storage bootstrap/cache
  # Chỉ đặt quyền thực thi cho thư mục, file giữ 664 để không đổi mode các file .gitignore đang theo dõi.
  find storage bootstrap/cache -type d -exec chmod 775 {} +
  find storage bootstrap/cache -type f -exec chmod 664 {} +
fi

say "5/5 Hoàn tất cập nhật"
