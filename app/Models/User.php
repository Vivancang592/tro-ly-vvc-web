<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser, HasAvatar
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Cho phép tài khoản trong bảng users truy cập trang quản trị ở mọi môi trường
     * (mặc định Filament chỉ mở ở local nếu model không khai báo FilamentUser).
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return true;
    }

    /**
     * Ảnh đại diện trong trang quản trị: SVG chữ cái đầu tạo ngay tại máy chủ
     * (ảnh data URI) để không phụ thuộc dịch vụ avatar bên ngoài và không bị CSP chặn.
     */
    public function getFilamentAvatarUrl(): ?string
    {
        $name = trim((string) $this->name);
        if ($name === '') {
            $name = (string) $this->email;
        }

        $parts = preg_split('/\s+/u', $name, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        if (count($parts) >= 2) {
            $initials = mb_substr($parts[0], 0, 1).mb_substr($parts[count($parts) - 1], 0, 1);
        } else {
            $initials = mb_substr($parts[0] ?? $name, 0, 2);
        }
        $initials = htmlspecialchars(mb_strtoupper($initials), ENT_QUOTES | ENT_XML1, 'UTF-8');

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 96 96" width="96" height="96">'
            .'<defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1">'
            .'<stop offset="0" stop-color="#1D4ED8"/><stop offset="1" stop-color="#38BDF8"/>'
            .'</linearGradient></defs>'
            .'<rect width="96" height="96" rx="48" fill="url(#g)"/>'
            .'<text x="48" y="50" text-anchor="middle" dominant-baseline="middle" '
            .'font-family="Segoe UI, Arial, sans-serif" font-size="38" font-weight="700" fill="#FFFFFF">'
            .$initials.'</text></svg>';

        return 'data:image/svg+xml;base64,'.base64_encode($svg);
    }
}
