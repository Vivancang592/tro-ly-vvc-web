@extends('layouts.app')

@section('title', 'Blog')
@section('description', 'Kiến thức, mẹo hay và hướng dẫn thực tế về AI, công nghệ và vận hành cửa hàng.')

@section('content')
    <section class="section docs-page blog-page">
        <div class="container">
            <div class="section-head reveal">
                <h1>Blog</h1>
                <p>Kiến thức, mẹo hay và hướng dẫn thực tế về AI, công nghệ và vận hành cửa hàng.</p>
            </div>

            @if ($categories->isNotEmpty())
                <div data-chips>
                    <a class="chip" href="{{ route('blog.index') }}" @if ($activeCategory === '') aria-current="page" @endif>Tất cả</a>
                    @foreach ($categories as $category)
                        <a class="chip"
                           href="{{ route('blog.index', ['chuyen-muc' => $category->slug]) }}"
                           @if ($activeCategory === $category->slug) aria-current="page" @endif>
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>
            @endif

            @if ($posts->isNotEmpty())
                <div class="blog-list">
                    @foreach ($posts as $post)
                        <a class="blog-row reveal" style="--d:{{ ($loop->index % 3) * 70 }}ms" href="{{ route('blog.show', $post) }}">
                            <span class="blog-row-thumb">
                                @if ($post->cover_path)
                                    <img src="{{ asset('storage/'.$post->cover_path) }}" alt="{{ $post->title }}" loading="lazy">
                                @else
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="4" width="18" height="16" rx="3"></rect>
                                        <path d="M7 9h10M7 13h7"></path>
                                    </svg>
                                @endif
                            </span>
                            <span class="blog-row-main">
                                <strong class="blog-row-title">{{ $post->title }}</strong>
                                @if ($post->excerpt)
                                    <span class="blog-row-desc">{{ $post->excerpt }}</span>
                                @endif
                                <span class="blog-row-meta">
                                    @if ($post->category)
                                        <span class="blog-row-cat">{{ $post->category->name }}</span>
                                    @endif
                                    <span>{{ $post->published_at?->format('d/m/Y') }} · {{ $post->reading_minutes }} phút đọc</span>
                                </span>
                            </span>
                            <svg class="blog-row-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14M13 6l6 6-6 6"/>
                            </svg>
                        </a>
                    @endforeach
                </div>

                @if ($posts->hasPages())
                    <nav class="docs-pager" aria-label="Phân trang bài viết">
                        @if ($posts->previousPageUrl())
                            <a class="prev" href="{{ $posts->previousPageUrl() }}">← Trang trước</a>
                        @endif
                        @if ($posts->nextPageUrl())
                            <a class="next" href="{{ $posts->nextPageUrl() }}">Trang sau →</a>
                        @endif
                    </nav>
                @endif
            @else
                <div class="empty-state reveal">Chưa có bài viết nào.</div>
            @endif
        </div>
    </section>
@endsection
