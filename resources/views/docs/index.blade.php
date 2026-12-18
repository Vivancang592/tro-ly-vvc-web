@extends('layouts.app')

@section('title', 'Hướng dẫn sử dụng')
@section('description', 'Hướng dẫn cài đặt và sử dụng Trợ Lý Vvc từng bước cho người mới bắt đầu.')

@php
    $sectionMeta = [
        'Bắt đầu' => 'Cài đặt ứng dụng, extension trình duyệt và kết nối model lần đầu.',
        'Sử dụng' => 'Khám phá từng tính năng: trò chuyện, bài viết, ảnh/video, giọng đọc, bán hàng và SSH.',
        'Hỗ trợ' => 'Xử lý sự cố thường gặp, an toàn dữ liệu và quyền riêng tư.',
    ];
@endphp

@section('content')
    <section class="section docs-page">
        <div class="container">
            <div class="section-head reveal">
                <h1>Hướng dẫn sử dụng</h1>
                <p>Cài đặt, cấu hình và dùng Trợ Lý Vvc từng bước.</p>
            </div>

            @if ($docsBySection->isNotEmpty())
                <div class="docs-toolbar reveal">
                    <label class="docs-search">
                        <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7"/>
                            <path d="m20 20-3.2-3.2"/>
                        </svg>
                        <input type="search" placeholder="Tìm bài hướng dẫn…" aria-label="Tìm bài hướng dẫn" autocomplete="off" data-doc-search-input>
                    </label>
                    <span class="docs-search-count" aria-live="polite" data-doc-search-count></span>
                </div>

                <div class="docs-groups">
                    @foreach ($docsBySection as $section => $docs)
                        <section class="docs-group reveal" data-doc-section>
                            <div class="docs-group-head">
                                <h2>{{ $section }}</h2>
                                <p>{{ $sectionMeta[$section] ?? '' }}</p>
                                <span class="docs-group-count">{{ $docs->count() }} bài</span>
                            </div>

                            <div class="docs-list">
                                @foreach ($docs as $doc)
                                    @php
                                        $plain = preg_replace('/\s+/', ' ', trim(strip_tags($doc->content))) ?? '';
                                        $excerpt = \Illuminate\Support\Str::limit($plain, 155);
                                    @endphp
                                    <a class="docs-row" href="{{ route('docs.show', $doc) }}" data-doc-card data-search-text="{{ $doc->title.' '.$plain }}">
                                        <span class="docs-row-text">
                                            <strong>{{ $doc->title }}</strong>
                                            @if ($excerpt)
                                                <span>{{ $excerpt }}</span>
                                            @endif
                                        </span>
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M5 12h14M13 6l6 6-6 6"/>
                                        </svg>
                                    </a>
                                @endforeach
                            </div>
                        </section>
                    @endforeach
                </div>

                <p class="docs-filter-empty" data-doc-empty hidden>Không tìm thấy bài hướng dẫn phù hợp.</p>
            @else
                <div class="empty-state reveal">Tài liệu đang được biên soạn.</div>
            @endif
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        (function () {
            var input = document.querySelector('[data-doc-search-input]');
            if (!input) return;
            var cards = Array.prototype.slice.call(document.querySelectorAll('[data-doc-card]'));
            var groups = Array.prototype.slice.call(document.querySelectorAll('[data-doc-section]'));
            var empty = document.querySelector('[data-doc-empty]');
            var counter = document.querySelector('[data-doc-search-count]');

            function normalize(value) {
                return String(value || '')
                    .toLowerCase()
                    .normalize('NFD')
                    .replace(/[\u0300-\u036f]/g, '')
                    .replace(/đ/g, 'd')
                    .replace(/\s+/g, ' ')
                    .trim();
            }

            cards.forEach(function (card) {
                card.setAttribute('data-search-key', normalize(card.getAttribute('data-search-text')));
            });

            function applyFilter() {
                var query = normalize(input.value);
                var shown = 0;
                cards.forEach(function (card) {
                    var match = !query || (card.getAttribute('data-search-key') || '').indexOf(query) !== -1;
                    card.hidden = !match;
                    if (match) shown++;
                });
                groups.forEach(function (group) {
                    group.hidden = group.querySelectorAll('[data-doc-card]:not([hidden])').length === 0;
                });
                if (empty) empty.hidden = shown !== 0;
                if (counter) counter.textContent = query ? 'Tìm thấy ' + shown + ' bài' : '';
            }

            input.addEventListener('input', applyFilter);
        })();
    </script>
@endpush
