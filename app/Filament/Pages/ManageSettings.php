<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use App\Support\VietQr;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Artisan;
use UnitEnum;

class ManageSettings extends Page
{
    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string | UnitEnum | null $navigationGroup = 'Hệ thống';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Cài đặt';

    protected static ?string $title = 'Cài đặt chung';

    protected static ?string $slug = 'cai-dat';

    protected string $view = 'filament.pages.manage-settings';

    /**
     * @var array<string, string|null>
     */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'name' => Setting::get('name'),
            'admin_path' => Setting::adminPath(),
            'min_supported_version' => Setting::get('min_supported_version'),
            'banner_text' => Setting::get('banner_text'),
            'email' => Setting::get('email'),
            'zalo' => Setting::get('zalo'),
            'facebook' => Setting::get('facebook'),
            'seo_default_description' => Setting::get('seo_default_description'),
            'bank_bin' => Setting::get('bank_bin'),
            'bank_account_number' => Setting::get('bank_account_number'),
            'bank_account_name' => Setting::get('bank_account_name'),
            'bank_transfer_note' => Setting::get('bank_transfer_note'),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Thông tin website')
                    ->description('Tên hiển thị ở tiêu đề trang, cạnh logo trên header và ở footer.')
                    ->schema([
                        TextInput::make('name')
                            ->label('Tên website')
                            ->required()
                            ->maxLength(100),
                    ])
                    ->columns(2),
                Section::make('Bảo mật')
                    ->description('Đổi đường dẫn vào trang quản trị để khó bị dò quét hơn.')
                    ->schema([
                        TextInput::make('admin_path')
                            ->label('Đường dẫn trang quản trị')
                            ->required()
                            ->minLength(3)
                            ->maxLength(30)
                            ->prefix(url('/').'/')
                            ->rules([
                                'regex:/^[a-z0-9](?:[a-z0-9-]*[a-z0-9])?$/',
                                fn (): \Closure => function (string $attribute, $value, \Closure $fail): void {
                                    if (Setting::normalizeAdminPath((string) $value) === null) {
                                        $fail('Đường dẫn không hợp lệ hoặc trùng với trang khác của website.');
                                    }
                                },
                            ])
                            ->hintIcon('heroicon-o-question-mark-circle', 'Mặc định: admin. Chỉ dùng chữ thường (không dấu), số và dấu gạch ngang, dài 3–30 ký tự. Sau khi lưu, trang quản trị chuyển ngay sang địa chỉ mới.')
                            ->columnSpanFull(),
                    ])
                    ->columns(1),
                Section::make('Cập nhật ứng dụng')
                    ->description('Thông tin dùng cho API /api/phien-ban để ứng dụng kiểm tra bản mới.')
                    ->schema([
                        TextInput::make('min_supported_version')
                            ->label('Phiên bản tối thiểu được hỗ trợ')
                            ->placeholder('1.0.0')
                            ->maxLength(20)
                            ->rules([
                                fn (): \Closure => function (string $attribute, $value, \Closure $fail): void {
                                    if (filled($value) && ! preg_match('/^\d+\.\d+(\.\d+)?$/', (string) $value)) {
                                        $fail('Nhập dạng 1.0 hoặc 1.0.0.');
                                    }
                                },
                            ])
                            ->hintIcon('heroicon-o-question-mark-circle', 'Để trống nếu không ép cập nhật. Ứng dụng có phiên bản thấp hơn mức này nên được yêu cầu cập nhật trước khi tiếp tục. API trả thêm trường min_version.')
                            ->columnSpanFull(),
                    ])
                    ->columns(1),
                Section::make('Ủng hộ tác giả')
                    ->description('Thông tin ngân hàng để hiện nút "Ủng hộ tác giả" ở cột Ưu đãi ngoài footer; bấm vào mở hộp thoại cảm ơn kèm mã QR VietQR. Điền đủ 3 ô đầu thì nút mới hiện.')
                    ->schema([
                        Select::make('bank_bin')
                            ->label('Ngân hàng')
                            ->options(VietQr::BANKS)
                            ->searchable()
                            ->hintIcon('heroicon-o-question-mark-circle', 'Chọn ngân hàng nhận ủng hộ (mã BIN dùng cho VietQR).'),
                        TextInput::make('bank_account_number')
                            ->label('Số tài khoản')
                            ->maxLength(30)
                            ->rules([
                                fn (): \Closure => function (string $attribute, $value, \Closure $fail): void {
                                    $clean = preg_replace('/[\s.\-]+/', '', (string) $value) ?? '';
                                    if ($clean !== '' && ! preg_match('/^[0-9A-Za-z]{5,24}$/', $clean)) {
                                        $fail('Số tài khoản chỉ gồm chữ và số, dài 5–24 ký tự.');
                                    }
                                },
                            ]),
                        TextInput::make('bank_account_name')
                            ->label('Chủ tài khoản')
                            ->maxLength(100)
                            ->hintIcon('heroicon-o-question-mark-circle', 'Tên chủ tài khoản đúng như ngân hàng đăng ký (không dấu cũng được).'),
                        TextInput::make('bank_transfer_note')
                            ->label('Nội dung chuyển khoản gợi ý')
                            ->placeholder('Ủng hộ Trợ Lý Vvc')
                            ->maxLength(50)
                            ->hintIcon('heroicon-o-question-mark-circle', 'Hiển thị trong hộp thoại và in kèm trong mã QR (mã QR tự bỏ dấu).'),
                    ])
                    ->columns(2),
                Section::make('Thông báo popup')
                    ->description('Hộp thoại thông báo hiện khi mở trang công khai (có nút X để đóng); để trống để ẩn.')
                    ->schema([
                        TextInput::make('banner_text')
                            ->label('Nội dung thông báo, để trống để ẩn')
                            ->maxLength(200),
                    ])
                    ->columns(2),
                Section::make('Liên hệ')
                    ->description('Để trống thì mục tương ứng sẽ ẩn khỏi footer và trang liên hệ.')
                    ->schema([
                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->maxLength(150),
                        TextInput::make('zalo')
                            ->label('Zalo')
                            ->url()
                            ->maxLength(255)
                            ->hintIcon('heroicon-o-question-mark-circle', 'Dán liên kết đầy đủ, ví dụ https://zalo.me/0912345678.'),
                        TextInput::make('facebook')
                            ->label('Facebook')
                            ->url()
                            ->maxLength(255)
                            ->hintIcon('heroicon-o-question-mark-circle', 'Dán liên kết đầy đủ tới trang Facebook.'),
                    ])
                    ->columns(2),
                Section::make('SEO')
                    ->schema([
                        Textarea::make('seo_default_description')
                            ->label('Mô tả mặc định')
                            ->rows(3)
                            ->maxLength(300)
                            ->hintIcon('heroicon-o-question-mark-circle', 'Dùng cho trang không tự khai báo mô tả.'),
                    ])
                    ->columns(2),
            ])
            ->columns(1)
            ->statePath('data');
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            $this->getFormContentComponent(),
        ]);
    }

    public function getFormContentComponent(): Component
    {
        return Form::make([EmbeddedSchema::make('form')])
            ->id('form')
            ->livewireSubmitHandler('save')
            ->footer([
                Actions::make([
                    Action::make('save')
                        ->label('Lưu')
                        ->submit('save')
                        ->keyBindings(['mod+s']),
                ]),
            ]);
    }

    public function save(): void
    {
        $state = $this->form->getState();

        $previousAdminPath = Setting::adminPath();
        $adminPath = Setting::normalizeAdminPath($state['admin_path'] ?? null) ?? $previousAdminPath;

        Setting::setMany([
            'name' => $state['name'] ?? null,
            'admin_path' => $adminPath,
            'min_supported_version' => filled($state['min_supported_version'] ?? null)
                ? trim((string) $state['min_supported_version'])
                : null,
            'banner_text' => $state['banner_text'] ?? null,
            'email' => $state['email'] ?? null,
            'zalo' => $state['zalo'] ?? null,
            'facebook' => $state['facebook'] ?? null,
            'seo_default_description' => $state['seo_default_description'] ?? null,
            'bank_bin' => array_key_exists((string) ($state['bank_bin'] ?? ''), VietQr::BANKS) ? (string) $state['bank_bin'] : null,
            'bank_account_number' => ($cleanAccount = preg_replace('/[\s.\-]+/', '', (string) ($state['bank_account_number'] ?? '')) ?? '') !== '' ? $cleanAccount : null,
            'bank_account_name' => trim((string) ($state['bank_account_name'] ?? '')) !== '' ? trim((string) $state['bank_account_name']) : null,
            'bank_transfer_note' => trim((string) ($state['bank_transfer_note'] ?? '')) !== '' ? trim((string) $state['bank_transfer_note']) : null,
        ]);

        if ($adminPath !== $previousAdminPath) {
            $this->refreshRouteCache();

            Notification::make()
                ->title('Đã đổi đường dẫn quản trị')
                ->body('Địa chỉ mới: '.url('/'.$adminPath))
                ->success()
                ->send();

            $this->redirect(url('/'.$adminPath));

            return;
        }

        Notification::make()
            ->title('Đã lưu cài đặt.')
            ->success()
            ->send();
    }

    /**
     * Nếu đang bật route cache (production) thì dựng lại để đường dẫn mới có hiệu lực.
     */
    private function refreshRouteCache(): void
    {
        if (! app()->routesAreCached()) {
            return;
        }

        try {
            Artisan::call('route:clear');
            Artisan::call('route:cache');
        } catch (\Throwable $e) {
            // Không chặn thao tác lưu nếu cache không ghi được.
        }
    }
}
