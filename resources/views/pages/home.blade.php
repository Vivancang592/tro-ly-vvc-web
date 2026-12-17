@extends('layouts.app')

@section('title', 'Trợ lý AI miễn phí cho cửa hàng nhỏ và vừa')
@section('description', 'Viết bài Fanpage, tạo ảnh, video, giọng đọc và quản lý bán hàng ngay trên máy của bạn. Không cần đầu tư lớn.')

@php
    $latestPosts = $latestPosts ?? collect();
    $deals = $deals ?? collect();
    $latestRelease = $latestRelease ?? null;
@endphp

@section('content')
    {{-- 1. Hero --}}
    <section class="hero">
        <span class="blob" aria-hidden="true"></span>
        <span class="blob" aria-hidden="true"></span>
        <div class="container">
            <div>
                <h1>Trợ lý AI <em>miễn phí</em> cho cửa hàng của bạn</h1>
                <p>Viết bài Fanpage, tạo ảnh, video, giọng đọc và quản lý bán hàng ngay trên máy của bạn. Không cần đầu tư lớn.</p>
                <div data-hero-actions>
                    <a class="btn btn-primary btn-lg" href="{{ url('/tai-ve') }}">
                        Tải miễn phí
                        @if ($latestRelease)
                            <span data-version>Phiên bản {{ $latestRelease->version }}</span>
                        @endif
                    </a>
                    <a class="btn btn-ghost btn-lg" href="{{ url('/docs') }}">Xem hướng dẫn</a>
                </div>
                <p data-hero-meta>Dành cho Windows</p>
            </div>

            <div class="card" data-window aria-hidden="true">
                <div data-window-bar>
                    <span data-dot></span>
                    <span data-dot></span>
                    <span data-dot></span>
                </div>
                <div data-window-body>
                    <span data-line></span>
                    <span data-line data-short></span>
                    <span data-block></span>
                    <span data-block-soft></span>
                    <span data-line data-short></span>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Tính năng --}}
    <section class="section">
        <div class="container">
            <div class="section-head reveal">
                <h2>Một ứng dụng cho cả việc bán hàng</h2>
                <p>Những việc quen thuộc của một cửa hàng nhỏ, gom vào một chỗ.</p>
            </div>

            <div class="grid grid-3">
                <article class="card reveal" style="--d:0ms">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 5h16v11H8l-4 4z"></path>
                        <path d="M8 9h8M8 12h5"></path>
                    </svg>
                    <h3>Viết nội dung Fanpage</h3>
                    <p>Soạn bài đăng, gợi ý câu chữ và lên lịch nội dung cho trang bán hàng của bạn.</p>
                </article>

                <article class="card reveal" style="--d:80ms">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="16" rx="3"></rect>
                        <circle cx="9" cy="10" r="1.6"></circle>
                        <path d="M4 17l5-4 4 3 3-2 4 3"></path>
                    </svg>
                    <h3>Tạo ảnh</h3>
                    <p>Tạo ảnh sản phẩm và ảnh minh hoạ bài đăng ngay trong ứng dụng.</p>
                </article>

                <article class="card reveal" style="--d:160ms">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="5" width="13" height="14" rx="3"></rect>
                        <path d="M16 10l5-3v10l-5-3z"></path>
                    </svg>
                    <h3>Tạo video</h3>
                    <p>Ghép ảnh và lời thoại thành video ngắn để đăng bán hàng.</p>
                </article>

                <article class="card reveal" style="--d:0ms">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="9" y="3" width="6" height="11" rx="3"></rect>
                        <path d="M5 11a7 7 0 0014 0M12 18v3M9 21h6"></path>
                    </svg>
                    <h3>Giọng đọc AI</h3>
                    <p>Chuyển bài viết thành giọng đọc để làm video hoặc tin nhắn thoại.</p>
                </article>

                <article class="card reveal" style="--d:80ms">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 8h16l-1.5 11H5.5z"></path>
                        <path d="M9 8V6a3 3 0 016 0v2"></path>
                    </svg>
                    <h3>Bán hàng tại chỗ</h3>
                    <p>Quản lý đơn, khách và tồn kho ngay trên máy, không cần máy chủ riêng.</p>
                </article>

                <article class="card reveal" style="--d:160ms">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="4" y="10" width="16" height="10" rx="3"></rect>
                        <path d="M8 10V7a4 4 0 018 0v3"></path>
                    </svg>
                    <h3>Dữ liệu lưu trên máy bạn</h3>
                    <p>Thông tin bán hàng nằm trên máy của bạn, không nằm trên máy chủ của chúng tôi.</p>
                </article>
            </div>
        </div>
    </section>

    {{-- 3. Cách hoạt động --}}
    <section class="section">
        <div class="container">
            <div class="section-head reveal">
                <h2>Ba bước để bắt đầu</h2>
            </div>

            <ol class="grid grid-3" data-steps>
                <li class="reveal" style="--d:0ms">
                    <h3>Tải về và cài đặt</h3>
                    <p>Tải bộ cài cho Windows và chạy file cài đặt như ứng dụng thông thường.</p>
                </li>
                <li class="reveal" style="--d:80ms">
                    <h3>Nhập API key của model bạn chọn</h3>
                    <p>Bạn dùng API key của nhà cung cấp AI mà bạn chọn; ứng dụng không bán key.</p>
                </li>
                <li class="reveal" style="--d:160ms">
                    <h3>Bắt đầu tạo nội dung</h3>
                    <p>Viết bài, tạo ảnh, video và giọng đọc cho cửa hàng của bạn.</p>
                </li>
            </ol>
        </div>
    </section>

    {{-- 4. Chi phí minh bạch --}}
    <section class="section">
        <div class="container">
            <div class="notice reveal">
                <strong>Chi phí minh bạch.</strong>
                Ứng dụng miễn phí. Khi dùng tính năng AI trên nền tảng đám mây, bạn tự trả phí API cho nhà cung cấp mà bạn chọn. Dữ liệu bán hàng được lưu trên máy của bạn; chỉ nội dung bạn gửi tới model đám mây mới ra ngoài.
            </div>
        </div>
    </section>

    {{-- 5. Bài viết mới --}}
    @if ($latestPosts->isNotEmpty())
        <section class="section">
            <div class="container">
                <div class="section-head reveal">
                    <h2>Bài viết mới</h2>
                    <p>Kiến thức, mẹo hay và hướng dẫn thực tế về AI, công nghệ và vận hành cửa hàng.</p>
                </div>

                <div class="grid grid-3">
                    @foreach ($latestPosts as $post)
                        <a class="post-card reveal" style="--d:{{ $loop->index * 80 }}ms" href="{{ url('/blog/'.$post->slug) }}">
                            <span data-thumb>
                                @if ($post->cover_path)
                                    <img src="{{ asset('storage/'.$post->cover_path) }}" alt="{{ $post->title }}" loading="lazy">
                                @else
                                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="4" width="18" height="16" rx="3"></rect>
                                        <path d="M7 9h10M7 13h7"></path>
                                    </svg>
                                @endif
                            </span>
                            <span data-body>
                                <h3>{{ $post->title }}</h3>
                                @if ($post->excerpt)
                                    <p>{{ $post->excerpt }}</p>
                                @endif
                                <span data-meta>
                                    <span>{{ $post->published_at?->format('d/m/Y') }} · {{ $post->reading_minutes }} phút đọc</span>
                                    @if ($post->category)
                                        <span class="badge">{{ $post->category->name }}</span>
                                    @endif
                                </span>
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 6. Ưu đãi nổi bật --}}
    @if ($deals->isNotEmpty())
        <section class="section">
            <div class="container">
                <div class="section-head reveal">
                    <h2>Ưu đãi nổi bật</h2>
                    <p>Thiết bị và phụ kiện phù hợp với cửa hàng nhỏ.</p>
                </div>

                <div class="grid grid-4">
                    @foreach ($deals as $product)
                        <article class="product-card reveal" style="--d:{{ $loop->index * 80 }}ms">
                            <span data-thumb>
                                @if ($product->image_path)
                                    <img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}" loading="lazy">
                                @else
                                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M4 8h16l-1.5 11H5.5z"></path>
                                        <path d="M9 8V6a3 3 0 016 0v2"></path>
                                    </svg>
                                @endif
                            </span>
                            <div data-body>
                                <span data-tags>
                                    <span class="badge" data-source="{{ $product->source }}" title="{{ $product->source_hint }}">{{ $product->source_label }}</span>
                                    <span class="badge">{{ $product->platform_label }}</span>
                                    @if ($product->province)
                                        <span class="badge" data-province-badge>{{ $product->province }}</span>
                                    @endif
                                </span>
                                <h3>{{ $product->name }}</h3>
                                @if ($product->description)
                                    <p>{{ $product->description }}</p>
                                @endif
                                @if ($product->price_with_unit)
                                    <span data-price>Giá tham khảo: {{ $product->price_with_unit }}</span>
                                @endif
                                <a class="btn btn-ghost" href="{{ url('/go/'.$product->slug) }}" target="_blank" rel="sponsored nofollow noopener">
                                    Xem thêm
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 7. Câu hỏi thường gặp --}}
    <section class="section">
        <div class="container">
            <div class="section-head reveal">
                <h2>Câu hỏi thường gặp</h2>
            </div>

            <div data-faq class="reveal">
                <details class="accordion">
                    <summary>App có miễn phí không?</summary>
                    <p>Ứng dụng miễn phí. Bạn chỉ trả phí API cho nhà cung cấp model AI mà bạn chọn khi dùng các tính năng đám mây.</p>
                </details>

                <details class="accordion">
                    <summary>Dữ liệu của tôi lưu ở đâu?</summary>
                    <p>Dữ liệu bán hàng và API key được lưu trên máy của bạn. Chỉ nội dung bạn gửi tới model đám mây mới ra ngoài.</p>
                </details>

                <details class="accordion">
                    <summary>Tôi cần API key để làm gì?</summary>
                    <p>API key dùng để gọi model AI mà bạn chọn. Ứng dụng không bán key và không giữ key của bạn.</p>
                </details>

                <details class="accordion">
                    <summary>App chạy trên hệ điều hành nào?</summary>
                    <p>Windows 10 trở lên. Xem thêm ở <a href="{{ url('/tai-ve') }}">trang Tải về</a>.</p>
                </details>

                <details class="accordion">
                    <summary>Tôi nhận hỗ trợ ở đâu?</summary>
                    <p>Xem <a href="{{ url('/docs') }}">trang Hướng dẫn</a> để biết cách cài đặt và sử dụng ứng dụng.</p>
                </details>
            </div>
        </div>
    </section>

    {{-- 8. Kêu gọi cuối trang --}}
    <section class="section">
        <div class="container">
            <div data-cta class="reveal">
                <h2>Bắt đầu với Trợ Lý Vvc</h2>
                <p>Tải ứng dụng miễn phí và dùng ngay trên máy của bạn.</p>
                <a class="btn btn-lg" href="{{ url('/tai-ve') }}">Tải miễn phí</a>
            </div>
        </div>
    </section>
@endsection
