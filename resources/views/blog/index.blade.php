@extends('layouts.app')

@section('title', 'Blog')
@section('description', 'Kiến thức, mẹo hay và hướng dẫn thực tế về AI, công nghệ và vận hành cửa hàng.')

@section('content')
    <section class="section">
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
                <div class="grid grid-3">
                    @foreach ($posts as $post)
                        <a class="post-card reveal" style="--d:{{ ($loop->index % 3) * 80 }}ms" href="{{ route('blog.show', $post) }}">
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

                @if ($posts->hasPages())
                    <nav class="pager" aria-label="Phân trang bài viết">
                        @if ($posts->previousPageUrl())
                            <a class="btn btn-ghost" href="{{ $posts->previousPageUrl() }}">← Trước</a>
                        @else
                            <span class="btn btn-ghost" aria-disabled="true">← Trước</span>
                        @endif

                        @if ($posts->nextPageUrl())
                            <a class="btn btn-ghost" href="{{ $posts->nextPageUrl() }}">Sau →</a>
                        @else
                            <span class="btn btn-ghost" aria-disabled="true">Sau →</span>
                        @endif
                    </nav>
                @endif
            @else
                <div class="empty-state reveal">Chưa có bài viết nào.</div>
            @endif
        </div>
    </section>
@endsection
