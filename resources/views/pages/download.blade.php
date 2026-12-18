@extends('layouts.app')

@section('title', 'Tải Trợ Lý Vvc miễn phí cho Windows và extension trình duyệt')
@section('description', 'Tải bộ cài Trợ Lý Vvc miễn phí cho Windows và extension Chrome/Edge, kèm mã SHA-256 để kiểm tra file và hướng dẫn cài đặt.')

@section('content')
    <div class="dl-page">
        <div class="container">
            <header class="dl-hero">
                <div>
                    <span class="dl-eyebrow">Tải về</span>
                    <h1>Tải Trợ Lý Vvc</h1>
                    <p>Ứng dụng miễn phí cho Windows. Extension trình duyệt là tùy chọn để trợ lý đọc và thao tác tab đang mở.</p>
                </div>
                <a class="dl-hero-link" href="{{ url('/docs') }}">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                    </svg>
                    Hướng dẫn sử dụng
                </a>
            </header>

            <div class="dl-grid">
                @if ($latestRelease)
                    <section class="dl-card dl-card-app" id="app" aria-labelledby="dl-app-title">
                        <div class="dl-card-head">
                            <span class="dl-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="4" width="8" height="7" rx="1.2"></rect>
                                    <rect x="13" y="4" width="8" height="7" rx="1.2"></rect>
                                    <rect x="3" y="13" width="8" height="7" rx="1.2"></rect>
                                    <rect x="13" y="13" width="8" height="7" rx="1.2"></rect>
                                </svg>
                            </span>
                            <div class="dl-card-title">
                                <span class="dl-kicker">Ứng dụng Windows</span>
                                <div class="dl-title-row">
                                    <h2 id="dl-app-title">Phiên bản {{ $latestRelease->version }}</h2>
                                    <span class="dl-tag">Mới nhất</span>
                                </div>
                            </div>
                        </div>

                        @if ($latestRelease->title)
                            <p class="dl-desc">{{ $latestRelease->title }}</p>
                        @else
                            <p class="dl-desc">Trợ lý AI cho cửa hàng nhỏ: viết bài, tạo ảnh, video, giọng đọc và quản lý bán hàng ngay trên máy.</p>
                        @endif

                        <dl class="dl-meta">
                            <div>
                                <dt>Ngày phát hành</dt>
                                <dd>{{ $latestRelease->published_at->format('d/m/Y') }}</dd>
                            </div>
                            <div>
                                <dt>Dung lượng</dt>
                                <dd>{{ $latestRelease->size_mb }} MB</dd>
                            </div>
                            <div>
                                <dt>Yêu cầu</dt>
                                <dd>{{ $latestRelease->min_os ?: 'Windows 10 trở lên' }}</dd>
                            </div>
                        </dl>

                        <div class="dl-actions">
                            <a class="btn btn-primary btn-lg" href="{{ route('download.file', ['version' => $latestRelease->version]) }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 4v10M8 10l4 4 4-4M5 19h14"></path>
                                </svg>
                                Tải về miễn phí
                            </a>
                            <a class="dl-text-link" href="{{ url('/docs/cai-dat-tro-ly-vvc') }}">
                                Hướng dẫn cài đặt
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14M13 6l6 6-6 6"></path>
                                </svg>
                            </a>
                        </div>

                        @if ($latestRelease->sha256)
                            <div class="dl-sha">
                                <div class="dl-sha-head">
                                    <span>SHA-256</span>
                                    <button class="dl-copy" type="button" data-copy="{{ $latestRelease->sha256 }}">Sao chép</button>
                                </div>
                                <code>{{ $latestRelease->sha256 }}</code>
                            </div>
                        @endif

                        @if ($latestRelease->notes)
                            <details class="dl-notes">
                                <summary>Ghi chú phát hành</summary>
                                <div class="dl-notes-body">{!! nl2br(e($latestRelease->notes)) !!}</div>
                            </details>
                        @endif
                    </section>
                @else
                    <section class="dl-card dl-card-empty" id="app">
                        <span class="dl-kicker">Ứng dụng Windows</span>
                        <h2>Phiên bản đầu tiên sắp ra mắt</h2>
                        <p>Bộ cài cho Windows sẽ có tại đây khi được phát hành.</p>
                    </section>
                @endif

                <section class="dl-card dl-card-ext" id="extension" aria-labelledby="dl-ext-title">
                    @if ($latestExtension)
                        <div class="dl-card-head">
                            <span class="dl-icon dl-icon-soft" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 4h6v6h-3a2 2 0 0 0 0 4h3v6h-6v-3a2 2 0 0 0-4 0v3H4v-6h3a2 2 0 0 0 0-4H4V4h6v3a2 2 0 0 0 4 0V4z"></path>
                                </svg>
                            </span>
                            <div class="dl-card-title">
                                <span class="dl-kicker">Extension trình duyệt</span>
                                <div class="dl-title-row">
                                    <h2 id="dl-ext-title">Phiên bản {{ $latestExtension->version }}</h2>
                                    <span class="dl-tag dl-tag-soft">Chrome · Edge</span>
                                </div>
                            </div>
                        </div>

                        <p class="dl-desc">{{ $latestExtension->title ?: 'Kết nối tab đang mở với ứng dụng để đọc trang, tìm phần tử và hỗ trợ thao tác. Không bắt buộc để dùng ứng dụng.' }}</p>

                        <dl class="dl-meta">
                            <div>
                                <dt>Ngày phát hành</dt>
                                <dd>{{ $latestExtension->published_at->format('d/m/Y') }}</dd>
                            </div>
                            <div>
                                <dt>Dung lượng</dt>
                                <dd>{{ $latestExtension->size_mb }} MB</dd>
                            </div>
                            <div>
                                <dt>Yêu cầu</dt>
                                <dd>{{ $latestExtension->min_os ?: 'Chrome/Edge 116+' }}</dd>
                            </div>
                        </dl>

                        <div class="dl-actions">
                            <a class="btn dl-btn-outline btn-lg" href="{{ route('download.extension', ['version' => $latestExtension->version]) }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 4v10M8 10l4 4 4-4M5 19h14"></path>
                                </svg>
                                Tải extension (.zip)
                            </a>
                        </div>
                        <p class="dl-hint">Cài thủ công bằng <strong>Load unpacked</strong>; cần bật Developer mode trong trình duyệt.</p>

                        @if ($latestExtension->sha256)
                            <div class="dl-sha">
                                <div class="dl-sha-head">
                                    <span>SHA-256</span>
                                    <button class="dl-copy" type="button" data-copy="{{ $latestExtension->sha256 }}">Sao chép</button>
                                </div>
                                <code>{{ $latestExtension->sha256 }}</code>
                            </div>
                        @endif

                        @if ($latestExtension->notes)
                            <details class="dl-notes">
                                <summary>Ghi chú phát hành</summary>
                                <div class="dl-notes-body">{!! nl2br(e($latestExtension->notes)) !!}</div>
                            </details>
                        @endif
                    @else
                        <div class="dl-card-head">
                            <span class="dl-icon dl-icon-soft" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 4h6v6h-3a2 2 0 0 0 0 4h3v6h-6v-3a2 2 0 0 0-4 0v3H4v-6h3a2 2 0 0 0 0-4H4V4h6v3a2 2 0 0 0 4 0V4z"></path>
                                </svg>
                            </span>
                            <div class="dl-card-title">
                                <span class="dl-kicker">Extension trình duyệt</span>
                                <h2 id="dl-ext-title">Chrome / Edge</h2>
                            </div>
                        </div>
                        <p class="dl-desc">Extension trình duyệt sẽ sớm được phát hành.</p>
                    @endif
                </section>
            </div>

            <section class="dl-guide" aria-labelledby="dl-guide-title">
                <div class="dl-guide-head">
                    <h2 id="dl-guide-title">Cài đặt nhanh</h2>
                    <p>Hai phần cài đặt độc lập; chỉ cần extension khi bạn muốn trợ lý thao tác trên trình duyệt.</p>
                </div>

                <div class="dl-guide-grid">
                    <div class="dl-guide-col">
                        <h3>Ứng dụng Windows</h3>
                        <ol class="dl-steps">
                            <li>
                                <span class="dl-step-num">1</span>
                                <div>
                                    <strong>Tải và chạy bộ cài</strong>
                                    <p>Tải bộ cài mới nhất và mở tệp <code>TroLyVvc-Setup-{{ $latestRelease?->version ?: '...' }}.exe</code>, làm theo hướng dẫn trên màn hình.</p>
                                </div>
                            </li>
                            <li>
                                <span class="dl-step-num">2</span>
                                <div>
                                    <strong>Mở ứng dụng và nhập khóa API</strong>
                                    <p>Vào <strong>Cài đặt → Khóa API</strong>, nhập khóa của nhà cung cấp model bạn chọn rồi bấm Lưu.</p>
                                </div>
                            </li>
                            <li>
                                <span class="dl-step-num">3</span>
                                <div>
                                    <strong>Cập nhật</strong>
                                    <p>Trong <strong>Cài đặt → Cập nhật</strong>, bấm Kiểm tra cập nhật để nhận phiên bản mới từ <code>vvc.ai.vn</code>.</p>
                                </div>
                            </li>
                        </ol>
                    </div>

                    <div class="dl-guide-col">
                        <h3>Extension trình duyệt</h3>
                        @if ($latestExtension)
                            <ol class="dl-steps">
                                <li>
                                    <span class="dl-step-num">1</span>
                                    <div>
                                        <strong>Tải và giải nén</strong>
                                        <p>Tải <code>TroLyVvc-extension-{{ $latestExtension->version }}.zip</code> và giải nén ra một thư mục có tệp <code>manifest.json</code>.</p>
                                    </div>
                                </li>
                                <li>
                                    <span class="dl-step-num">2</span>
                                    <div>
                                        <strong>Load unpacked</strong>
                                        <p>Mở <code>chrome://extensions</code> hoặc <code>edge://extensions</code>, bật <strong>Developer mode</strong>, bấm <strong>Load unpacked</strong> và chọn thư mục vừa giải nén.</p>
                                    </div>
                                </li>
                                <li>
                                    <span class="dl-step-num">3</span>
                                    <div>
                                        <strong>Ghim và dùng</strong>
                                        <p>Ghim biểu tượng lên thanh công cụ. Khi cập nhật, giải nén đè thư mục cũ rồi bấm <strong>Reload</strong> trên thẻ tiện ích.</p>
                                    </div>
                                </li>
                            </ol>
                            <p class="dl-muted">Phiên bản extension độc lập với ứng dụng (hiện {{ $latestExtension->version }}); nên dùng bản mới nhất để tương thích.</p>
                        @else
                            <p class="dl-muted">Extension trình duyệt sẽ sớm được phát hành.</p>
                        @endif
                    </div>
                </div>
            </section>

            @if ($previousReleases->isNotEmpty())
                <section class="dl-prev" aria-labelledby="dl-prev-title">
                    <div class="dl-prev-head">
                        <h2 id="dl-prev-title">Phiên bản ứng dụng trước</h2>
                        <p>Chỉ nên dùng bản cũ khi bản mới gặp sự cố trên máy của bạn.</p>
                    </div>

                    <div class="dl-prev-list">
                        @foreach ($previousReleases as $release)
                            <a class="dl-prev-row" href="{{ route('download.file', ['version' => $release->version]) }}">
                                <strong>Phiên bản {{ $release->version }}</strong>
                                <span>{{ $release->published_at->format('d/m/Y') }} · {{ $release->size_mb }} MB</span>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14M13 6l6 6-6 6"></path>
                                </svg>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </div>
@endsection
