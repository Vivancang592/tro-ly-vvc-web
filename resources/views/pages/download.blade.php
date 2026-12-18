@extends('layouts.app')

@section('title', 'Tải Trợ Lý Vvc miễn phí cho Windows và extension trình duyệt')
@section('description', 'Tải bộ cài Trợ Lý Vvc miễn phí cho Windows và extension Chrome/Edge, kèm mã SHA-256 để kiểm tra file và hướng dẫn cài đặt.')

@section('content')
    <section class="section">
        <div class="container">
            <div class="section-head reveal">
                <h1>Tải Trợ Lý Vvc</h1>
                <p>Ứng dụng miễn phí cho Windows. Tải một lần, dùng trên máy của bạn. Extension trình duyệt là tùy chọn để trợ lý thao tác tab đang mở.</p>
            </div>

            @if ($latestRelease)
                <div class="card reveal" data-release>
                    <span class="badge">Bản mới nhất</span>
                    <h2>Ứng dụng Windows · Phiên bản {{ $latestRelease->version }}</h2>
                    @if ($latestRelease->title)
                        <p>{{ $latestRelease->title }}</p>
                    @endif

                    <dl data-release-meta>
                        <div>
                            <dt>Ngày phát hành</dt>
                            <dd>{{ $latestRelease->published_at->format('d/m/Y') }}</dd>
                        </div>
                        <div>
                            <dt>Dung lượng</dt>
                            <dd>{{ $latestRelease->size_mb }} MB</dd>
                        </div>
                        <div>
                            <dt>Yêu cầu</dt>
                            <dd>{{ $latestRelease->min_os }}</dd>
                        </div>
                    </dl>

                    @if ($latestRelease->notes)
                        <div class="prose">
                            {!! nl2br(e($latestRelease->notes)) !!}
                        </div>
                    @endif

                    <div data-release-actions>
                        <a class="btn btn-primary btn-lg" href="{{ route('download.file', ['version' => $latestRelease->version]) }}">
                            Tải về miễn phí
                        </a>
                        <a class="btn" href="#extension">Tải extension trình duyệt</a>
                        <span data-note>Windows có thể hiện cảnh báo với ứng dụng mới; hãy chắc chắn bạn tải từ trang này.</span>
                    </div>

                    @if ($latestRelease->sha256)
                        <div data-sha-row>
                            <code data-sha>{{ $latestRelease->sha256 }}</code>
                            <button class="btn btn-ghost" type="button" data-copy="{{ $latestRelease->sha256 }}">
                                Sao chép mã
                            </button>
                        </div>
                        <p data-note>Dùng mã này để kiểm tra file tải về chưa bị thay đổi.</p>
                    @endif
                </div>
            @else
                <div class="empty-state reveal">
                    Phiên bản đầu tiên sắp ra mắt.
                </div>
            @endif
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-head reveal">
                <h2>Ba bước để chạy ứng dụng</h2>
            </div>

            <ol class="grid grid-3" data-steps>
                <li class="reveal">
                    <h3>Tải file</h3>
                    <p>Bấm nút tải ở trên để lấy bộ cài mới nhất cho Windows.</p>
                </li>
                <li class="reveal" style="--d:80ms">
                    <h3>Chạy file cài đặt</h3>
                    <p>Mở file vừa tải và làm theo hướng dẫn cài đặt như ứng dụng thông thường.</p>
                </li>
                <li class="reveal" style="--d:160ms">
                    <h3>Mở và nhập API key</h3>
                    <p>Mở Trợ Lý Vvc, nhập API key của nhà cung cấp AI mà bạn chọn rồi bắt đầu dùng.</p>
                </li>
            </ol>
        </div>
    </section>

    <section class="section" id="extension">
        <div class="container">
            <div class="section-head reveal">
                <h2>Extension trình duyệt Chrome / Edge</h2>
                <p>Tiện ích kết nối tab đang mở với ứng dụng Trợ Lý Vvc để đọc trang, tìm phần tử và hỗ trợ thao tác. Không bắt buộc để dùng ứng dụng.</p>
            </div>

            @if ($latestExtension)
                <div class="card reveal" data-release>
                    <span class="badge">Bản mới nhất</span>
                    <h2>Extension · Phiên bản {{ $latestExtension->version }}</h2>
                    @if ($latestExtension->title)
                        <p>{{ $latestExtension->title }}</p>
                    @endif

                    <dl data-release-meta>
                        <div>
                            <dt>Ngày phát hành</dt>
                            <dd>{{ $latestExtension->published_at->format('d/m/Y') }}</dd>
                        </div>
                        <div>
                            <dt>Dung lượng</dt>
                            <dd>{{ $latestExtension->size_mb }} MB</dd>
                        </div>
                        <div>
                            <dt>Yêu cầu</dt>
                            <dd>{{ $latestExtension->min_os ?: 'Chrome hoặc Edge 116 trở lên' }}</dd>
                        </div>
                    </dl>

                    @if ($latestExtension->notes)
                        <div class="prose">
                            {!! nl2br(e($latestExtension->notes)) !!}
                        </div>
                    @endif

                    <div data-release-actions>
                        <a class="btn btn-primary btn-lg" href="{{ route('download.extension', ['version' => $latestExtension->version]) }}">
                            Tải extension (.zip)
                        </a>
                        <span data-note>Extension được cài thủ công bằng Load unpacked; cần bật Developer mode trong trình duyệt.</span>
                    </div>

                    @if ($latestExtension->sha256)
                        <div data-sha-row>
                            <code data-sha>{{ $latestExtension->sha256 }}</code>
                            <button class="btn btn-ghost" type="button" data-copy="{{ $latestExtension->sha256 }}">
                                Sao chép mã
                            </button>
                        </div>
                        <p data-note>Dùng mã này để kiểm tra file zip extension tải về chưa bị thay đổi.</p>
                    @endif
                </div>

                <div class="section-head reveal" style="margin-top: 28px">
                    <h2>Ba bước cài extension</h2>
                </div>
                <ol class="grid grid-3" data-steps>
                    <li class="reveal">
                        <h3>Tải và giải nén</h3>
                        <p>Tải tệp <code>TroLyVvc-extension-{{ $latestExtension->version }}.zip</code> và giải nén ra một thư mục (thư mục bên trong phải có tệp <code>manifest.json</code>).</p>
                    </li>
                    <li class="reveal" style="--d:80ms">
                        <h3>Load unpacked</h3>
                        <p>Mở <code>chrome://extensions</code> hoặc <code>edge://extensions</code>, bật <strong>Developer mode</strong>, bấm <strong>Load unpacked</strong> và chọn thư mục vừa giải nén.</p>
                    </li>
                    <li class="reveal" style="--d:160ms">
                        <h3>Ghim và dùng</h3>
                        <p>Ghim biểu tượng Trợ Lý Vvc lên thanh công cụ. Khi tải bản extension mới, giải nén thay thư mục cũ rồi bấm nút <strong>Reload</strong> trên thẻ tiện ích.</p>
                    </li>
                </ol>
                <p data-note>Phiên bản extension độc lập với phiên bản ứng dụng (extension hiện {{ $latestExtension->version }}); nên dùng bản mới nhất để tương thích với ứng dụng đã cài.</p>
            @else
                <div class="empty-state reveal">
                    Extension trình duyệt sẽ sớm được phát hành.
                </div>
            @endif
        </div>
    </section>

    @if ($previousReleases->isNotEmpty())
        <section class="section">
            <div class="container">
                <div class="section-head reveal">
                    <h2>Phiên bản ứng dụng trước</h2>
                    <p>Chỉ nên dùng bản cũ khi bản mới gặp sự cố trên máy của bạn.</p>
                </div>

                <div data-release-list>
                    @foreach ($previousReleases as $release)
                        <a href="{{ route('download.file', ['version' => $release->version]) }}">
                            <strong>Phiên bản {{ $release->version }}</strong>
                            <span>{{ $release->published_at->format('d/m/Y') }} • {{ $release->size_mb }} MB</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
