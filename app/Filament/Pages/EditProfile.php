<?php

namespace App\Filament\Pages;

use Filament\Auth\Pages\EditProfile as BaseEditProfile;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Components\Attributes\Unexposed;

class EditProfile extends BaseEditProfile
{
    protected static ?string $title = 'Hồ sơ cá nhân';

    protected static ?string $navigationLabel = 'Hồ sơ cá nhân';

    /**
     * Bọc biểu mẫu hồ sơ trong một thẻ.
     */
    #[Unexposed]
    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Thông tin tài khoản')
                ->description('Cập nhật họ tên, địa chỉ email và mật khẩu đăng nhập quản trị.')
                ->icon('heroicon-o-user-circle')
                ->schema([
                    $this->getFormContentComponent(),
                ])
                ->extraAttributes(['class' => 'vvc-profile-card']),
        ]);
    }

    #[Unexposed]
    public function getFormContentComponent(): Component
    {
        return parent::getFormContentComponent()
            ->extraAttributes(['class' => 'vvc-profile-form']);
    }
}
