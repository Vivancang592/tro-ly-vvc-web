@extends('layouts.app')

@section('title', $doc->title)
@section('description', \Illuminate\Support\Str::limit(trim(strip_tags($doc->content)), 155))

@section('content')
    <section class="section">
        <div class="container">
            <nav aria-label="Đường dẫn">
                <ol class="breadcrumb">
                    <li><a href="{{ url('/') }}">Trang chủ</a></li>
                    <li><a href="{{ route('docs.index') }}">Hướng dẫn</a></li>
                    <li>{{ $doc->title }}</li>
                </ol>
            </nav>

            <div data-doc-layout>
                <aside class="sidebar">
                    <details data-doc-toc open>
                        <summary>Mục lục</summary>
                        <nav aria-label="Mục lục tài liệu">
                            @foreach ($docsBySection as $section => $docs)
                                <div data-doc-group>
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

                <div>
                    <h1>{{ $doc->title }}</h1>
                    <div class="prose">
                        {!! $doc->content !!}
                    </div>

                    <nav class="pager" aria-label="Điều hướng tài liệu">
                        @if ($previousDoc)
                            <a class="btn btn-ghost" href="{{ route('docs.show', $previousDoc) }}">← Bài trước</a>
                        @else
                            <span class="btn btn-ghost" aria-disabled="true">← Bài trước</span>
                        @endif

                        @if ($nextDoc)
                            <a class="btn btn-ghost" href="{{ route('docs.show', $nextDoc) }}">Bài sau →</a>
                        @else
                            <span class="btn btn-ghost" aria-disabled="true">Bài sau →</span>
                        @endif
                    </nav>
                </div>
            </div>
        </div>
    </section>
@endsection
