@extends('layouts.app')

@section('title', 'Gợi ý cho cửa hàng của bạn')

@section('content')
    <section class="section">
        <div class="container">
            <h1>Gợi ý cho cửa hàng của bạn</h1>

            <p class="embed-notice">
                Trang này chứa liên kết tiếp thị. Khi bạn mua qua liên kết, Trợ Lý Vvc có thể nhận hoa hồng, giá bạn trả không đổi.
            </p>

            @if ($dealsByType->isNotEmpty())
                <div data-filter-scope>
                    <div data-chips>
                        <button class="chip" type="button" data-filter="all" aria-pressed="true">Tất cả</button>
                        @foreach ($dealsByType as $typeLabel => $groups)
                            @foreach ($groups as $group => $products)
                                <button class="chip" type="button" data-filter="{{ $typeLabel }}|{{ $group }}" aria-pressed="false">{{ $group }}</button>
                            @endforeach
                        @endforeach
                    </div>

                    @foreach ($dealsByType as $typeLabel => $groups)
                        <div data-type-block>
                            <h2 data-type-head>{{ $typeLabel }}</h2>

                            @foreach ($groups as $group => $products)
                                <div data-group="{{ $typeLabel }}|{{ $group }}">
                                    <h3 data-group-head>{{ $group }}</h3>

                                    <div class="grid grid-2">
                                        @foreach ($products as $product)
                                            <div class="product-card">
                                                <span data-thumb>
                                                    @if ($product->image_path)
                                                        <img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}" loading="lazy">
                                                    @else
                                                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                            <path d="M4 8h16l-1.5 11a2 2 0 0 1-2 1.8H7.5a2 2 0 0 1-2-1.8L4 8Z"></path>
                                                            <path d="M9 8V6a3 3 0 0 1 6 0v2"></path>
                                                        </svg>
                                                    @endif
                                                </span>
                                                <span data-body>
                                                    <span data-tags>
                                                        <span class="badge" data-source="{{ $product->source }}" title="{{ $product->source_hint }}">{{ $product->source_label }}</span>
                                                        <span class="badge">{{ $product->platform_label }}</span>
                                                    </span>
                                                    <h4>{{ $product->name }}</h4>
                                                    @if ($product->description)
                                                        <p>{{ $product->description }}</p>
                                                    @endif
                                                    @if ($product->price_with_unit)
                                                        <span data-price>Giá tham khảo: {{ $product->price_with_unit }}</span>
                                                    @endif
                                                    <a class="btn btn-primary"
                                                       href="{{ url('/go/'.$product->slug) }}?src=app"
                                                       target="_blank"
                                                       rel="sponsored nofollow noopener">
                                                        Xem thêm
                                                    </a>
                                                </span>
                                            </div>
                                        @endforeach
                                    </div>

                                    <p data-note>Giá có thể thay đổi trên sàn.</p>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">Danh sách ưu đãi đang được cập nhật.</div>
            @endif
        </div>
    </section>
@endsection
