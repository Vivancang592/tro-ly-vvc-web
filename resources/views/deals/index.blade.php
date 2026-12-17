@extends('layouts.app')

@section('title', 'Ưu đãi dành cho cửa hàng')
@section('description', 'Thiết bị và phụ kiện gợi ý cho cửa hàng nhỏ: máy in hóa đơn, máy quét mã, kệ trưng bày và hơn thế nữa.')

@section('content')
    <section class="section">
        <div class="container">
            <div class="section-head reveal">
                <h1>Ưu đãi dành cho cửa hàng</h1>
                <p>Những món đồ chúng tôi thấy hữu ích cho cửa hàng nhỏ và vừa.</p>
                <p data-note>Giá có thể thay đổi trên sàn.</p>
            </div>

            @if ($products->isNotEmpty())
                <div data-shop-scope>
                    <div data-shop-tabs role="tablist" aria-label="Chọn loại sản phẩm">
                        @foreach ($types as $type)
                            <button class="chip" type="button" role="tab"
                                    data-shop-type="{{ $type }}"
                                    aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
                                {{ $type === \App\Models\Product::TYPE_WHOLESALE ? 'Sản phẩm giá sỉ' : 'Sản phẩm bán lẻ' }}
                            </button>
                        @endforeach
                    </div>

                    <div data-shop-filters>
                        <div data-shop-field>
                            <span>Danh mục sản phẩm</span>
                            <div data-shop-select data-shop-group>
                                <button type="button" data-shop-trigger
                                        aria-haspopup="listbox" aria-expanded="false">
                                    <span data-shop-value>Tất cả danh mục</span>
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="m6 9 6 6 6-6"></path>
                                    </svg>
                                </button>
                                <div data-shop-menu role="listbox" aria-label="Danh mục sản phẩm" hidden>
                                    <button type="button" role="option" data-shop-option data-value="all" aria-selected="true">Tất cả danh mục</button>
                                    @foreach ($groups as $group)
                                        <button type="button" role="option" data-shop-option data-value="{{ $group }}" aria-selected="false">{{ $group }}</button>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div data-shop-field>
                            <span>Khoảng giá</span>
                            <div data-shop-select data-shop-price>
                                <button type="button" data-shop-trigger
                                        aria-haspopup="listbox" aria-expanded="false">
                                    <span data-shop-value>Tất cả mức giá</span>
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="m6 9 6 6 6-6"></path>
                                    </svg>
                                </button>
                                <div data-shop-menu role="listbox" aria-label="Khoảng giá" hidden>
                                    <button type="button" role="option" data-shop-option data-value="all" aria-selected="true">Tất cả mức giá</button>
                                    <button type="button" role="option" data-shop-option data-value="0-200000" aria-selected="false">Dưới 200.000đ</button>
                                    <button type="button" role="option" data-shop-option data-value="200000-500000" aria-selected="false">200.000đ – 500.000đ</button>
                                    <button type="button" role="option" data-shop-option data-value="500000-1000000" aria-selected="false">500.000đ – 1.000.000đ</button>
                                    <button type="button" role="option" data-shop-option data-value="1000000-" aria-selected="false">Trên 1.000.000đ</button>
                                </div>
                            </div>
                        </div>

                        <div data-shop-field>
                            <span>Sắp xếp theo giá</span>
                            <div data-shop-select data-shop-sort>
                                <button type="button" data-shop-trigger
                                        aria-haspopup="listbox" aria-expanded="false">
                                    <span data-shop-value>Mặc định</span>
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="m6 9 6 6 6-6"></path>
                                    </svg>
                                </button>
                                <div data-shop-menu role="listbox" aria-label="Sắp xếp theo giá" hidden>
                                    <button type="button" role="option" data-shop-option data-value="default" aria-selected="true">Mặc định</button>
                                    <button type="button" role="option" data-shop-option data-value="asc" aria-selected="false">Giá tăng dần</button>
                                    <button type="button" role="option" data-shop-option data-value="desc" aria-selected="false">Giá giảm dần</button>
                                </div>
                            </div>
                        </div>

                        @if ($provinces->isNotEmpty())
                            <div data-shop-field>
                                <span>Tỉnh/thành</span>
                                <div data-shop-select data-shop-province data-shop-searchable>
                                    <button type="button" data-shop-trigger
                                            aria-haspopup="listbox" aria-expanded="false">
                                        <span data-shop-value>Tất cả tỉnh thành</span>
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="m6 9 6 6 6-6"></path>
                                        </svg>
                                    </button>
                                    <div data-shop-menu hidden>
                                        <div data-shop-search>
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <circle cx="11" cy="11" r="7"></circle>
                                                <path d="m20 20-3.5-3.5"></path>
                                            </svg>
                                            <input type="search" data-shop-search-input
                                                   placeholder="Tìm tỉnh thành"
                                                   aria-label="Tìm tỉnh thành"
                                                   autocomplete="off">
                                        </div>
                                        <div data-shop-list role="listbox" aria-label="Tỉnh thành">
                                            <button type="button" role="option" data-shop-option data-value="all" aria-selected="true">Tất cả tỉnh thành</button>
                                            @foreach ($provinces as $province)
                                                <button type="button" role="option" data-shop-option data-value="{{ $province }}" aria-selected="false">{{ $province }}</button>
                                            @endforeach
                                        </div>
                                        <p data-shop-no-result hidden>Không tìm thấy tỉnh thành.</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <p data-shop-count aria-live="polite"></p>

                    <div class="grid grid-4" data-shop-grid>
                        @foreach ($products as $product)
                            <div class="product-card reveal"
                                 style="--d:{{ ($loop->index % 4) * 80 }}ms"
                                 data-shop-item
                                 data-type="{{ $product->type }}"
                                 data-group="{{ $product->group }}"
                                 data-province="{{ $product->province }}"
                                 data-price="{{ $product->price_value ?? '' }}">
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
                                        @if ($product->province)
                                            <span class="badge" data-province-badge>{{ $product->province }}</span>
                                        @endif
                                    </span>
                                    <h4>{{ $product->name }}</h4>
                                    @if ($product->description)
                                        <p>{{ $product->description }}</p>
                                    @endif
                                    @if ($product->price_with_unit)
                                        <span data-price>Giá tham khảo: {{ $product->price_with_unit }}</span>
                                    @endif
                                    <a class="btn btn-primary"
                                       href="{{ url('/go/'.$product->slug) }}"
                                       target="_blank"
                                       rel="sponsored nofollow noopener">
                                        Xem thêm
                                    </a>
                                </span>
                            </div>
                        @endforeach
                    </div>

                    <div class="empty-state" data-shop-empty hidden>Không có sản phẩm nào phù hợp với bộ lọc bạn chọn.</div>
                </div>
            @else
                <div class="empty-state reveal">Danh sách ưu đãi đang được cập nhật.</div>
            @endif
        </div>
    </section>

    <div data-modal hidden>
        <div data-modal-backdrop data-modal-close></div>
        <div data-modal-panel role="dialog" aria-modal="true" aria-labelledby="tieu-de-thong-bao">
            <h2 id="tieu-de-thong-bao">Trước khi bạn xem ưu đãi</h2>
            <p>Trang này chứa liên kết tiếp thị. Khi bạn mua qua liên kết, Trợ Lý Vvc có thể nhận hoa hồng, giá bạn trả không đổi.</p>

            <div data-source-legend>
                <strong>Cách phân biệt nguồn hàng:</strong>
                <ul>
                    <li><span class="badge" data-source="marketing">Tiếp thị</span> Sản phẩm được chọn ngẫu nhiên trên sàn.</li>
                    <li><span class="badge" data-source="partner">Đối tác</span> Sản phẩm đã được Trợ Lý Vvc kiểm tra và dùng thử.</li>
                    <li><span class="badge" data-source="shop">Shop Vvc</span> Sản phẩm do chính shop Trợ Lý Vvc đăng bán.</li>
                </ul>
            </div>

            <button class="btn btn-primary" type="button" data-modal-close>Tôi đã hiểu</button>
        </div>
    </div>
@endsection
