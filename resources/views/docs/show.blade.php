@extends('layouts.app')

@section('title', $doc->title)
@section('description', \Illuminate\Support\Str::limit(trim(strip_tags($doc->content)), 155))

@php
    $allDocs = $docsBySection->reduce(fn ($carry, $items) => $carry->merge($items), collect());
    $totalDocs = $allDocs->count();
    $position = $allDocs->search(fn ($item) => $item->is($doc));
    $position = $position === false ? null : $position + 1;
@endphp

@section('content')
    <section class="section docs-article-section">
        <div class="container">
            <nav aria-label="Đường dẫn">
                <ol class="breadcrumb">
                    <li><a href="{{ url('/') }}">Trang chủ</a></li>
                    <li><a href="{{ route('docs.index') }}">Hướng dẫn</a></li>
                    <li>{{ $doc->title }}</li>
                </ol>
            </nav>

            <div data-doc-layout class="docs-layout">
                <aside class="sidebar docs-sidebar">
                    <details data-doc-toc open>
                        <summary>Mục lục tài liệu</summary>
                        <nav aria-label="Mục lục tài liệu">
                            <a class="docs-toc-home" href="{{ route('docs.index') }}">
                                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M19 12H5M11 6l-6 6 6 6"/>
                                </svg>
                                Tất cả hướng dẫn
                            </a>
                            @foreach ($docsBySection as $section => $docs)
                                <div data-doc-group class="docs-toc-group">
                                    <p data-doc-group-title>{{ $section }}</p>
                                    <ul>
                                        @foreach ($docs as $item)
                                            <li>
                                                <a href="{{ route('docs.show', $item) }}"
                                                   @if ($item->is($doc)) aria-current="page" @endif>
                                                    {{ $item->title }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endforeach
                        </nav>
                    </details>
                </aside>

                <article class="docs-article">
                    <header class="docs-article-head">
                        <div class="docs-article-meta">
                            <span class="docs-pill">{{ $doc->section }}</span>
                            @if ($position)
                                <span>Bài {{ $position }} / {{ $totalDocs }}</span>
                            @endif
                            @if ($doc->updated_at)
                                <span>Cập nhật {{ $doc->updated_at->format('d/m/Y') }}</span>
                            @endif
                        </div>
                        <h1>{{ $doc->title }}</h1>
                    </header>

                    <div class="docs-article-body">
                        <div class="prose">
                            {!! $doc->content !!}
                        </div>
                    </div>

                    <nav class="docs-pager" aria-label="Điều hướng tài liệu">
                        @if ($previousDoc)
                            <a class="docs-pager-link prev" href="{{ route('docs.show', $previousDoc) }}">
                                <span class="docs-pager-label">← Bài trước</span>
                                <strong>{{ $previousDoc->title }}</strong>
                            </a>
                        @else
                            <span class="docs-pager-link prev is-disabled" aria-disabled="true">
                                <span class="docs-pager-label">← Bài trước</span>
                                <strong>Bạn đang ở bài đầu tiên</strong>
                            </span>
                        @endif

                        @if ($nextDoc)
                            <a class="docs-pager-link next" href="{{ route('docs.show', $nextDoc) }}">
                                <span class="docs-pager-label">Bài sau →</span>
                                <strong>{{ $nextDoc->title }}</strong>
                            </a>
                        @else
                            <span class="docs-pager-link next is-disabled" aria-disabled="true">
                                <span class="docs-pager-label">Bài sau →</span>
                                <strong>Bạn đang ở bài cuối cùng</strong>
                            </span>
                        @endif
                    </nav>

                    <div class="docs-back-row">
                        <a href="{{ route('docs.index') }}">← Xem tất cả tài liệu</a>
                    </div>
                </article>
            </div>
        </div>
    </section>
@endsection
