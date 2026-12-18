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
    <section class="section docs-article-section">
        <div class="container">
            <article class="docs-article blog-article" data-article>
                <nav aria-label="Đường dẫn">
                    <ol class="breadcrumb">
                        <li><a href="{{ url('/') }}">Trang chủ</a></li>
                        <li><a href="{{ route('blog.index') }}">Blog</a></li>
                        <li>{{ $post->title }}</li>
                    </ol>
                </nav>

                <header class="docs-article-head">
                    <h1>{{ $post->title }}</h1>
                    <p class="docs-article-meta">
                        @if ($post->category)
                            <strong>{{ $post->category->name }}</strong>
                            <span>·</span>
                        @endif
                        <span>{{ $post->published_at?->format('d/m/Y') }}</span>
                        <span>·</span>
                        <span>{{ $post->reading_minutes }} phút đọc</span>
                    </p>
                </header>

                @if ($coverUrl)
                    <img data-article-cover src="{{ $coverUrl }}" alt="{{ $post->title }}">
                @endif

                <div class="docs-article-body">
                    <div class="prose">
                        {!! $post->content !!}
                    </div>
                </div>

                @if ($hasAffiliate)
                    <div class="notice">
                        <strong>Lưu ý:</strong> Bài viết có thể chứa liên kết tiếp thị. Nếu bạn mua qua các liên kết đó, chúng tôi có thể nhận một khoản hoa hồng nhỏ mà bạn không phải trả thêm.
                    </div>
                @endif
            </article>
        </div>
    </section>

    @if ($relatedPosts->isNotEmpty())
        <section class="section blog-related">
            <div class="container">
                <div class="section-head reveal">
                    <h2>Bài liên quan</h2>
                </div>

                <div class="blog-list blog-list-compact">
                    @foreach ($relatedPosts as $related)
                        <a class="blog-row reveal" style="--d:{{ $loop->index * 70 }}ms" href="{{ route('blog.show', $related) }}">
                            <span class="blog-row-thumb">
                                @if ($related->cover_path)
                                    <img src="{{ asset('storage/'.$related->cover_path) }}" alt="{{ $related->title }}" loading="lazy">
                                @else
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="4" width="18" height="16" rx="3"></rect>
                                        <path d="M7 9h10M7 13h7"></path>
                                    </svg>
                                @endif
                            </span>
                            <span class="blog-row-main">
                                <strong class="blog-row-title">{{ $related->title }}</strong>
                                <span class="blog-row-meta">
                                    @if ($related->category)
                                        <span class="blog-row-cat">{{ $related->category->name }}</span>
                                    @endif
                                    <span>{{ $related->published_at?->format('d/m/Y') }} · {{ $related->reading_minutes }} phút đọc</span>
                                </span>
                            </span>
                            <svg class="blog-row-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14M13 6l6 6-6 6"/>
                            </svg>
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
