@extends('layouts.app')

@php
    $pageTitle = $post->seo_title ?: $post->title;
    $pageDescription = $post->seo_description ?: ($post->excerpt ?: '');
    $hasAffiliate = str_contains((string) $post->content, '/go/');
    $coverUrl = $post->cover_path ? asset('storage/'.$post->cover_path) : null;
@endphp

@section('title', $pageTitle)
@section('description', $pageDescription)
@section('og_image', $coverUrl ?: '')

@push('head')
    <meta property="og:type" content="article">
    <script type="application/ld+json">
        {!! json_encode(array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $post->title,
            'datePublished' => $post->published_at?->toIso8601String(),
            'dateModified' => $post->updated_at?->toIso8601String(),
            'image' => $coverUrl,
            'author' => ['@type' => 'Organization', 'name' => \App\Models\Setting::get('name')],
            'publisher' => ['@type' => 'Organization', 'name' => \App\Models\Setting::get('name')],
            'mainEntityOfPage' => url()->current(),
        ]), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
    </script>
@endpush

@section('content')
    <section class="section">
        <div class="container">
            <div data-article>
                <nav aria-label="Đường dẫn">
                    <ol class="breadcrumb">
                        <li><a href="{{ url('/') }}">Trang chủ</a></li>
                        <li><a href="{{ route('blog.index') }}">Blog</a></li>
                        <li>{{ $post->title }}</li>
                    </ol>
                </nav>

                <h1>{{ $post->title }}</h1>

                <p data-article-meta>
                    @if ($post->category)
                        <span class="badge">{{ $post->category->name }}</span>
                    @endif
                    <span>{{ $post->published_at?->format('d/m/Y') }}</span>
                    <span>·</span>
                    <span>{{ $post->reading_minutes }} phút đọc</span>
                </p>

                @if ($coverUrl)
                    <img data-article-cover src="{{ $coverUrl }}" alt="{{ $post->title }}">
                @endif

                <div class="prose">
                    {!! $post->content !!}
                </div>

                @if ($hasAffiliate)
                    <div class="notice">
                        <strong>Lưu ý:</strong> Bài viết có thể chứa liên kết tiếp thị. Nếu bạn mua qua các liên kết đó, chúng tôi có thể nhận một khoản hoa hồng nhỏ mà bạn không phải trả thêm.
                    </div>
                @endif
            </div>
        </div>
    </section>

    @if ($relatedPosts->isNotEmpty())
        <section class="section">
            <div class="container">
                <div class="section-head reveal">
                    <h2>Bài liên quan</h2>
                </div>

                <div class="grid grid-3">
                    @foreach ($relatedPosts as $related)
                        <a class="post-card reveal" style="--d:{{ $loop->index * 80 }}ms" href="{{ route('blog.show', $related) }}">
                            <span data-thumb>
                                @if ($related->cover_path)
                                    <img src="{{ asset('storage/'.$related->cover_path) }}" alt="{{ $related->title }}" loading="lazy">
                                @else
                                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="4" width="18" height="16" rx="3"></rect>
                                        <path d="M7 9h10M7 13h7"></path>
                                    </svg>
                                @endif
                            </span>
                            <span data-body>
                                <h3>{{ $related->title }}</h3>
                                <span data-meta>
                                    <span>{{ $related->published_at?->format('d/m/Y') }} · {{ $related->reading_minutes }} phút đọc</span>
                                    @if ($related->category)
                                        <span class="badge">{{ $related->category->name }}</span>
                                    @endif
                                </span>
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="section">
        <div class="container">
            <div data-cta>
                <h2>Dùng thử Trợ Lý Vvc miễn phí</h2>
                <p>Tải ứng dụng và bắt đầu tạo nội dung cho cửa hàng của bạn.</p>
                <a class="btn btn-lg" href="{{ route('download') }}">Tải Trợ Lý Vvc miễn phí</a>
            </div>
        </div>
    </section>
@endsection
