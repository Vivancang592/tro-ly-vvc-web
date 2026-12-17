@extends('layouts.app')

@section('title', 'Tải Trợ Lý Vvc miễn phí cho Windows')
@section('description', 'Tải bộ cài Trợ Lý Vvc miễn phí cho Windows, kèm mã SHA-256 để kiểm tra file và hướng dẫn cài đặt ba bước.')

@section('content')
    <section class="section">
        <div class="container">
            <div class="section-head reveal">
                <h1>Tải Trợ Lý Vvc</h1>
                <p>Ứng dụng miễn phí cho Windows. Tải một lần, dùng trên máy của bạn.</p>
            </div>

            @if ($latestRelease)
                <div class="card reveal" data-release>
                    <span class="badge">Bản mới nhất</span>
                    <h2>Phiên bản {{ $latestRelease->version }}</h2>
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
                        <a class="btn btn-primary btn-lg" href="{{ route('download.file', $latestRelease) }}">
                            Tải về miễn phí
                        </a>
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

    @if ($previousReleases->isNotEmpty())
        <section class="section">
            <div class="container">
                <div class="section-head reveal">
                    <h2>Phiên bản trước</h2>
                    <p>Chỉ nên dùng bản cũ khi bản mới gặp sự cố trên máy của bạn.</p>
                </div>

                <div data-release-list>
                    @foreach ($previousReleases as $release)
                        <a href="{{ route('download.file', $release) }}">
                            <strong>Phiên bản {{ $release->version }}</strong>
                            <span>{{ $release->published_at->format('d/m/Y') }} • {{ $release->size_mb }} MB</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
