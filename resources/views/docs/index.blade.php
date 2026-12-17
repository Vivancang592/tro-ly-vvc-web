@extends('layouts.app')

@section('title', 'Hướng dẫn sử dụng')
@section('description', 'Hướng dẫn cài đặt và sử dụng Trợ Lý Vvc từng bước cho người mới bắt đầu.')

@section('content')
    <section class="section">
        <div class="container">
            <div class="section-head reveal">
                <h1>Hướng dẫn sử dụng</h1>
                <p>Cài đặt, cấu hình và dùng Trợ Lý Vvc từng bước.</p>
            </div>

            @if ($docsBySection->isNotEmpty())
                @foreach ($docsBySection as $section => $docs)
                    <div data-doc-section>
                        <h2>{{ $section }}</h2>
                        <div class="grid grid-2">
                            @foreach ($docs as $doc)
                                <a class="card reveal" style="--d:{{ ($loop->index % 2) * 80 }}ms" href="{{ route('docs.show', $doc) }}">
                                    <h3>{{ $doc->title }}</h3>
                                    <p>{{ \Illuminate\Support\Str::limit(trim(strip_tags($doc->content)), 120) }}</p>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            @else
                <div class="empty-state reveal">Tài liệu đang được biên soạn.</div>
            @endif
        </div>
    </section>
@endsection
