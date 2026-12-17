@php
    $embed = $embed ?? false;
    $siteName = \App\Models\Setting::get('name') ?: config('site.name');
    $pageTitle = trim($__env->yieldContent('title'));
    $fullTitle = $pageTitle !== '' ? $pageTitle.' — '.$siteName : $siteName;
    $metaDescription = trim($__env->yieldContent('description'));
    if ($metaDescription === '') {
        $metaDescription = \App\Models\Setting::get('seo_default_description');
    }
    $canonical = url()->current();
    $cssPath = public_path('assets/css/app.css');
    $jsPath = public_path('assets/js/app.js');
    $cssVersion = file_exists($cssPath) ? filemtime($cssPath) : 1;
    $jsVersion = file_exists($jsPath) ? filemtime($jsPath) : 1;
    $logoPath = public_path('assets/img/logo.png');
    $logoVersion = file_exists($logoPath) ? filemtime($logoPath) : 1;
    $ogImage = trim($__env->yieldContent('og_image'));
    if ($ogImage === '') {
        $ogImage = url('/assets/img/og-image.png');
    }
    $contactEmail = \App\Models\Setting::get('email');
    $contactZalo = \App\Models\Setting::get('zalo');
    $contactFacebook = \App\Models\Setting::get('facebook');
    $bannerText = \App\Models\Setting::get('banner_text');
    $supportBankBin = $embed ? null : \App\Models\Setting::get('bank_bin');
    $supportAccount = $embed ? null : \App\Models\Setting::get('bank_account_number');
    $supportAccountName = $embed ? null : \App\Models\Setting::get('bank_account_name');
    $supportEnabled = $supportBankBin && $supportAccount && $supportAccountName;
    if ($supportEnabled) {
        $supportBankName = \App\Support\VietQr::bankName($supportBankBin);
        $supportNote = \App\Models\Setting::get('bank_transfer_note') ?: 'Ủng hộ Trợ Lý Vvc';
        $supportQrSvg = \App\Support\VietQr::svg(\App\Support\VietQr::payload($supportBankBin, $supportAccount, $supportAccountName, $supportNote));
    }
    $navItems = [
        ['label' => 'Trang chủ', 'url' => url('/'), 'active' => request()->is('/')],
        ['label' => 'Tải về', 'url' => url('/tai-ve'), 'active' => request()->is('tai-ve')],
        ['label' => 'Blog', 'url' => url('/blog'), 'active' => request()->is('blog', 'blog/*')],
        ['label' => 'Hướng dẫn', 'url' => url('/docs'), 'active' => request()->is('docs', 'docs/*')],
        ['label' => 'Ưu đãi', 'url' => url('/uu-dai'), 'active' => request()->is('uu-dai')],
    ];
@endphp
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script>(function(){try{var q=new URLSearchParams(location.search).get('theme');var t=(q==='dark'||q==='light')?q:localStorage.getItem('vvc-theme');if(!t){t=matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light'}document.documentElement.setAttribute('data-theme',t)}catch(e){document.documentElement.setAttribute('data-theme','light')}})();</script>
    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    @if ($embed)
        <meta name="robots" content="noindex">
    @endif
    <link rel="canonical" href="{{ $canonical }}">
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:type" content="{{ $ogType ?? 'website' }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $fullTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="{{ $ogImage }}">
    <link rel="icon" type="image/png" href="{{ url('/assets/img/logo.png') }}?v={{ $logoVersion }}">
    <link rel="apple-touch-icon" href="{{ url('/assets/img/logo.png') }}?v={{ $logoVersion }}">
    <link rel="preload" href="{{ url('/assets/fonts/be-vietnam-pro/bvp-400-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ url('/assets/css/app.css') }}?v={{ $cssVersion }}">
    @stack('head')
</head>
<body class="{{ $embed ? 'embed' : '' }}">
    <a href="#noi-dung" data-skip>Bỏ qua tới nội dung</a>

    @unless ($embed)
        <header class="site-header" data-open="false">
            <div class="container">
                <a data-brand href="{{ url('/') }}" aria-label="{{ $siteName }} — Trang chủ">
                    <img src="{{ url('/assets/img/logo.png') }}?v={{ $logoVersion }}" alt="Logo {{ $siteName }}" width="52" height="52">
                    <span>{{ $siteName }}</span>
                </a>

                <nav aria-label="Menu chính">
                    <ul>
                        @foreach ($navItems as $item)
                            <li>
                                <a href="{{ $item['url'] }}" @if ($item['active']) aria-current="page" @endif>{{ $item['label'] }}</a>
                            </li>
                        @endforeach
                    </ul>
                </nav>

                <div class="actions">
                    <button type="button" class="theme-toggle" aria-label="Chuyển giao diện sáng/tối" aria-pressed="false">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="4"></circle>
                            <path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"></path>
                        </svg>
                    </button>
                    <button type="button" data-menu-toggle aria-label="Mở menu" aria-expanded="false" aria-controls="menu-chinh">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" aria-hidden="true">
                            <path d="M4 7h16M4 12h16M4 17h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </header>

        @if ($bannerText)
            <div data-banner-popup data-banner-text="{{ $bannerText }}" hidden>
                <div data-banner-backdrop data-banner-close></div>
                <div data-banner-panel role="dialog" aria-modal="true" aria-labelledby="thong-bao-noi-dung">
                    <button type="button" data-banner-close aria-label="Đóng thông báo">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <path d="M6 6l12 12M18 6 6 18"></path>
                        </svg>
                    </button>
                    <span data-banner-icon aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 11v2a1 1 0 0 0 1 1h2l4 4V6L6 10H4a1 1 0 0 0-1 1Z"></path>
                            <path d="M14.5 8.5a5 5 0 0 1 0 7"></path>
                            <path d="M17.5 5.5a9 9 0 0 1 0 13"></path>
                        </svg>
                    </span>
                    <p id="thong-bao-noi-dung">{{ $bannerText }}</p>
                </div>
            </div>
        @endif
    @endunless

    <main id="noi-dung">
        @yield('content')
    </main>

    @unless ($embed)
        <footer class="site-footer">
            <div class="container">
                <div class="grid">
                    <div>
                        <div data-brand>
                            <img src="{{ url('/assets/img/logo.png') }}?v={{ $logoVersion }}" alt="Logo {{ $siteName }}" width="36" height="36">
                            <span>{{ $siteName }}</span>
                        </div>
                        <p>{{ config('site.description') }}</p>
                    </div>

                    <div>
                        <h3>Sản phẩm</h3>
                        <ul>
                            <li><a href="{{ url('/tai-ve') }}">Tải về</a></li>
                            <li><a href="{{ url('/docs') }}">Hướng dẫn</a></li>
                            <li><a href="{{ url('/blog') }}">Blog</a></li>
                        </ul>
                    </div>

                    <div>
                        <h3>Ưu đãi</h3>
                        <ul>
                            <li><a href="{{ url('/uu-dai') }}">Sản phẩm cho cửa hàng</a></li>
                            @if ($supportEnabled)
                                <li>
                                    <button class="support-btn" type="button" data-support-open>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="M12 21s-7.5-4.6-10-9.2C.3 8.6 2.3 4.5 6.2 4.5c2.2 0 3.9 1.2 5.8 3.4 1.9-2.2 3.6-3.4 5.8-3.4 3.9 0 5.9 4.1 4.2 7.3C19.5 16.4 12 21 12 21Z"></path>
                                        </svg>
                                        Ủng hộ tác giả
                                    </button>
                                </li>
                            @endif
                        </ul>
                    </div>

                    <div>
                        <h3>Liên hệ và Chính sách</h3>
                        <ul>
                            @if ($contactEmail)
                                <li><a href="mailto:{{ $contactEmail }}">Email</a></li>
                            @endif
                            @if ($contactZalo)
                                <li><a href="{{ $contactZalo }}" target="_blank" rel="noopener">Zalo</a></li>
                            @endif
                            @if ($contactFacebook)
                                <li><a href="{{ $contactFacebook }}" target="_blank" rel="noopener">Facebook</a></li>
                            @endif
                            <li><a href="{{ url('/lien-he') }}">Liên hệ</a></li>
                            <li><a href="{{ url('/chinh-sach') }}">Chính sách riêng tư</a></li>
                            <li><a href="{{ url('/dieu-khoan') }}">Điều khoản sử dụng</a></li>
                        </ul>
                    </div>
                </div>

                <div data-bottom>
                    <span>&copy; {{ date('Y') }} {{ $siteName }}</span>
                    <span>Trang web có chứa liên kết tiếp thị.</span>
                </div>
            </div>
        </footer>

        @if ($supportEnabled)
            <div data-support-modal hidden>
                <div data-support-backdrop data-support-close></div>
                <div data-support-panel role="dialog" aria-modal="true" aria-labelledby="ung-ho-tieu-de">
                    <button type="button" data-support-close aria-label="Đóng hộp thoại">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <path d="M6 6l12 12M18 6 6 18"></path>
                        </svg>
                    </button>
                    <span data-support-heart aria-hidden="true">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 21s-7.5-4.6-10-9.2C.3 8.6 2.3 4.5 6.2 4.5c2.2 0 3.9 1.2 5.8 3.4 1.9-2.2 3.6-3.4 5.8-3.4 3.9 0 5.9 4.1 4.2 7.3C19.5 16.4 12 21 12 21Z"></path>
                        </svg>
                    </span>
                    <h2 id="ung-ho-tieu-de">Cảm ơn bạn đã ủng hộ!</h2>
                    <p>Sự ủng hộ của bạn giúp Trợ Lý Vvc tiếp tục phát triển và duy trì miễn phí cho các cửa hàng nhỏ.</p>
                    @if ($supportQrSvg !== '')
                        <div data-support-qr>{!! $supportQrSvg !!}</div>
                        <p data-support-hint>Quét mã bằng ứng dụng ngân hàng bất kỳ (VietQR) để chuyển khoản ủng hộ.</p>
                    @endif
                    <dl data-support-info>
                        <div>
                            <dt>Ngân hàng</dt>
                            <dd>{{ $supportBankName }}</dd>
                        </div>
                        <div>
                            <dt>Số tài khoản</dt>
                            <dd>
                                {{ $supportAccount }}
                                <button type="button" data-copy="{{ $supportAccount }}">Sao chép</button>
                            </dd>
                        </div>
                        <div>
                            <dt>Chủ tài khoản</dt>
                            <dd>{{ mb_strtoupper($supportAccountName) }}</dd>
                        </div>
                        <div>
                            <dt>Nội dung</dt>
                            <dd>{{ $supportNote }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        @endif
    @endunless

    <script src="{{ url('/assets/js/app.js') }}?v={{ $jsVersion }}" defer></script>
    @stack('scripts')
</body>
</html>
