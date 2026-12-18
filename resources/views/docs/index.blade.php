@extends('layouts.app')

@section('title', 'Hướng dẫn sử dụng')
@section('description', 'Hướng dẫn cài đặt và sử dụng Trợ Lý Vvc từng bước cho người mới bắt đầu.')

@php
    $totalDocs = $docsBySection->sum(fn ($items) => $items->count());
    $sectionCount = $docsBySection->count();
    $sectionMeta = [
        'Bắt đầu' => [
            'desc' => 'Cài đặt ứng dụng, extension trình duyệt và kết nối model lần đầu.',
            'icon' => '<path d="M2 5.5A2.5 2.5 0 0 1 4.5 3H11v17H4.5A2.5 2.5 0 0 0 2 22V5.5Z"/><path d="M22 5.5A2.5 2.5 0 0 0 19.5 3H13v17h6.5A2.5 2.5 0 0 1 22 22V5.5Z"/>',
        ],
        'Sử dụng' => [
            'desc' => 'Khám phá từng tính năng: trò chuyện, bài viết, ảnh/video, giọng đọc, bán hàng và SSH.',
            'icon' => '<path d="M13 2 4 14h7l-1 8 9-12h-7l1-8Z"/>',
        ],
        'Hỗ trợ' => [
            'desc' => 'Xử lý sự cố thường gặp, an toàn dữ liệu và quyền riêng tư.',
            'icon' => '<circle cx="12" cy="12" r="9"/><path d="M9.5 9a2.5 2.5 0 1 1 4.2 1.8c-.9.7-1.7 1.2-1.7 2.7"/><circle cx="12" cy="17" r=".8" fill="currentColor" stroke="none"/>',
        ],
    ];
@endphp

@section('content')
    <section class="section docs-hero">
        <div class="container">
            <div class="docs-hero-panel reveal">
                <div class="docs-hero-copy">
                    <span class="docs-kicker">
                        <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/>
                        </svg>
                        Trung tâm hướng dẫn
                    </span>
                    <h1>Hướng dẫn sử dụng Trợ Lý Vvc</h1>
                    <p>Tài liệu từng bước giúp bạn cài đặt, cấu hình và khai thác tối đa các tính năng của Trợ Lý Vvc — từ viết nội dung, tạo giọng đọc đến quản lý bán hàng.</p>
                    <div class="docs-hero-actions">
                        <a class="btn btn-primary" href="{{ route('download') }}">Tải ứng dụng</a>
                        <a class="btn btn-ghost" href="{{ route('download') }}#extension">Cài extension</a>
                    </div>
                    @if ($totalDocs > 0)
                        <div class="docs-hero-stats">
                            <span><strong>{{ $totalDocs }}</strong> bài hướng dẫn</span>
                            <span><strong>{{ $sectionCount }}</strong> nhóm nội dung</span>
                            <span><strong>0đ</strong> miễn phí sử dụng</span>
                        </div>
                    @endif
                </div>
                <div class="docs-hero-art" aria-hidden="true">
                    <div class="docs-art-card">
                        <span class="docs-art-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2 5.5A2.5 2.5 0 0 1 4.5 3H11v17H4.5A2.5 2.5 0 0 0 2 22V5.5Z"/>
                                <path d="M22 5.5A2.5 2.5 0 0 0 19.5 3H13v17h6.5A2.5 2.5 0 0 1 22 22V5.5Z"/>
                            </svg>
                        </span>
                        <span class="docs-art-lines"><i></i><i></i><i></i></span>
                    </div>
                    <span class="docs-art-badge docs-art-badge-a">Từng bước dễ làm</span>
                    <span class="docs-art-badge docs-art-badge-b">Cập nhật liên tục</span>
                </div>
            </div>
        </div>
    </section>

    <section class="section docs-directory">
        <div class="container">
            @if ($docsBySection->isNotEmpty())
                <div class="docs-tools reveal">
                    <label class="docs-search">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7"/>
                            <path d="m20 20-3.2-3.2"/>
                        </svg>
                        <input type="search" placeholder="Tìm bài hướng dẫn… (ví dụ: GPU, SRT, Meta, SSH)" aria-label="Tìm bài hướng dẫn" autocomplete="off" data-doc-search-input>
                    </label>
                    <span class="docs-search-count" aria-live="polite" data-doc-search-count></span>
                </div>

                @foreach ($docsBySection as $section => $docs)
                    @php
                        $meta = $sectionMeta[$section] ?? [
                            'desc' => 'Các bài hướng dẫn thuộc nhóm '.$section.'.',
                            'icon' => '<circle cx="12" cy="12" r="9"/><path d="M12 8v4l3 2"/>',
                        ];
                    @endphp
                    <section class="docs-group reveal" data-doc-section aria-labelledby="docs-section-{{ $loop->index }}">
                        <header class="docs-group-head">
                            <span class="docs-group-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    {!! $meta['icon'] !!}
                                </svg>
                            </span>
                            <div class="docs-group-title">
                                <h2 id="docs-section-{{ $loop->index }}">{{ $section }}</h2>
                                <p>{{ $meta['desc'] }}</p>
                            </div>
                            <span class="docs-group-count">{{ $docs->count() }} bài</span>
                        </header>

                        <div class="docs-card-grid">
                            @foreach ($docs as $doc)
                                @php
                                    $plain = preg_replace('/\s+/', ' ', trim(strip_tags($doc->content))) ?? '';
                                    $excerpt = \Illuminate\Support\Str::limit($plain, 140);
                                    $searchText = $doc->title.' '.$plain;
                                @endphp
                                <a class="docs-card reveal" style="--d:{{ ($loop->index % 3) * 70 }}ms" href="{{ route('docs.show', $doc) }}" data-doc-card data-search-text="{{ $searchText }}">
                                    <span class="docs-card-top">
                                        <span class="docs-card-num">{{ str_pad((string) $doc->sort_order, 2, '0', STR_PAD_LEFT) }}</span>
                                        <span class="docs-card-badge">{{ $section }}</span>
                                    </span>
                                    <h3>{{ $doc->title }}</h3>
                                    <p>{{ $excerpt ?: 'Xem hướng dẫn chi tiết trong bài viết.' }}</p>
                                    <span class="docs-card-more">
                                        Xem hướng dẫn
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M5 12h14M13 6l6 6-6 6"/>
                                        </svg>
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endforeach

                <p class="docs-filter-empty" data-doc-empty hidden>Không tìm thấy bài hướng dẫn phù hợp. Hãy thử từ khóa khác.</p>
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
                    var visible = group.querySelectorAll('[data-doc-card]:not([hidden])').length;
                    group.hidden = visible === 0;
                });
                if (empty) empty.hidden = shown !== 0;
                if (counter) {
                    counter.textContent = query ? 'Tìm thấy ' + shown + ' bài' : '';
                }
            }

            input.addEventListener('input', applyFilter);
        })();
    </script>
@endpush
