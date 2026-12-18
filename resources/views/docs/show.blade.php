@extends('layouts.app')

@section('title', $doc->title)
@section('description', \Illuminate\Support\Str::limit(trim(strip_tags($doc->content)), 155))

@php
    $allDocs = $docsBySection->reduce(fn ($carry, $items) => $carry->merge($items), collect());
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

            <div class="docs-layout">
                <aside class="docs-sidebar">
                    <details data-doc-toc open>
                        <summary>Mục lục</summary>
                        <nav aria-label="Mục lục tài liệu">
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
                        <h1>{{ $doc->title }}</h1>
                        <p class="docs-article-meta">
                            {{ $doc->section }}
                            @if ($position) · Bài {{ $position }}/{{ $allDocs->count() }} @endif
                            @if ($doc->updated_at) · Cập nhật {{ $doc->updated_at->format('d/m/Y') }} @endif
                        </p>
                    </header>

                    <div class="docs-article-body">
                        <div class="prose">
                            {!! $doc->content !!}
                        </div>
                    </div>

                    @if ($previousDoc || $nextDoc)
                        <nav class="docs-pager" aria-label="Điều hướng tài liệu">
                            @if ($previousDoc)
                                <a class="prev" href="{{ route('docs.show', $previousDoc) }}">
                                    <small>← Bài trước</small>
                                    <strong>{{ $previousDoc->title }}</strong>
                                </a>
                            @endif
                            @if ($nextDoc)
                                <a class="next" href="{{ route('docs.show', $nextDoc) }}">
                                    <small>Bài sau →</small>
                                    <strong>{{ $nextDoc->title }}</strong>
                                </a>
                            @endif
                        </nav>
                    @endif
                </article>
            </div>
        </div>
    </section>
@endsection
