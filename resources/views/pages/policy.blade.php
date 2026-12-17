@extends('layouts.app')

@php
    $contactEmail = \App\Models\Setting::get('email');
@endphp

@section('title', 'Chính sách riêng tư')
@section('description', 'Cách Trợ Lý Vvc ghi nhận lượt tải, lượt bấm liên kết, dùng cookie thiết yếu và xử lý dữ liệu của bạn.')

@section('content')
    <section class="section">
        <div class="container">
            <div class="section-head reveal">
                <h1>Chính sách riêng tư</h1>
                <p>Chúng tôi chỉ ghi nhận những gì cần thiết để biết trang có hữu ích hay không.</p>
                <p data-note>Có hiệu lực từ ngày 17/12/2026.</p>
            </div>

            <div class="prose reveal">
                <h2>1. Phạm vi và đơn vị quản lý</h2>
                <p>
                    Chính sách này áp dụng cho website Trợ Lý Vvc và các trang công khai liên quan. Website
                    không có chức năng đăng ký tài khoản hay bình luận của người dùng.
                </p>
                <p>
                    Mọi câu hỏi về chính sách này, bạn có thể gửi tới @if ($contactEmail)<a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>@else một trong các kênh liên hệ ở chân trang @endif.
                </p>

                <h2>2. Dữ liệu website ghi nhận</h2>
                <p>
                    Khi bạn tải bộ cài hoặc bấm liên kết sản phẩm, website ghi nhận ở dạng ẩn danh: thời gian,
                    phiên bản, nguồn (web hoặc ứng dụng), trình duyệt (user-agent) và mã băm một chiều
                    (HMAC-SHA256) của địa chỉ IP. Chúng tôi không lưu địa chỉ IP gốc.
                </p>
                <p>
                    Mã băm được dùng để chống đếm trùng lượt tải trong 10 phút và thống kê số lượt tải, lượt
                    bấm. Chúng tôi dùng số liệu tổng hợp để cải thiện nội dung và trang.
                </p>

                <h2>3. Cookie và lưu trữ trên trình duyệt</h2>
                <p>
                    Website chỉ dùng cookie thiết yếu do hệ thống tạo ra (cookie phiên và mã chống giả mạo
                    biểu mẫu XSRF-TOKEN) để bảo vệ biểu mẫu và khu vực quản trị. Chúng tôi không dùng cookie
                    quảng cáo hay cookie theo dõi của bên thứ ba.
                </p>
                <p>
                    Lựa chọn giao diện sáng/tối được lưu trong bộ nhớ cục bộ (localStorage) của trình duyệt,
                    không gửi lên máy chủ.
                </p>

                <h2>4. Dữ liệu trong ứng dụng Trợ Lý Vvc</h2>
                <p>
                    Ứng dụng lưu dữ liệu bán hàng và API key trên máy của người dùng. Chúng tôi không có máy
                    chủ nhận dữ liệu bán hàng hay API key của bạn.
                </p>

                <h2>5. Nội dung gửi tới model đám mây</h2>
                <p>
                    Khi bạn dùng tính năng đám mây, nội dung bạn gửi tới model AI do chính bạn chọn sẽ được
                    xử lý bởi nhà cung cấp đó theo chính sách riêng của họ. Bạn nên đọc chính sách của nhà
                    cung cấp trước khi gửi thông tin quan trọng.
                </p>

                <h2>6. Liên kết tiếp thị và sản phẩm</h2>
                <p>
                    Trang có liên kết tiếp thị tới các sàn thương mại điện tử. Khi bạn mua qua liên kết,
                    Trợ Lý Vvc có thể nhận hoa hồng, giá bạn trả không đổi. Thông tin sản phẩm, giá và tình
                    trạng hàng do sàn hoặc shop đăng bán quyết định.
                </p>

                <h2>7. Chia sẻ với bên thứ ba</h2>
                <p>
                    Chúng tôi không bán dữ liệu cá nhân. Dữ liệu ẩn danh nói trên có thể được xử lý bởi nhà
                    cung cấp hạ tầng lưu trữ/máy chủ của website. Các trang công khai dùng font chữ được lưu
                    trên chính website; riêng giao diện quản trị có thể tải font từ dịch vụ font CDN.
                </p>

                <h2>8. Thời hạn lưu trữ</h2>
                <p>
                    Lượt tải và lượt bấm được lưu tối đa 180 ngày rồi tự động xóa. Nhật ký kỹ thuật của hệ
                    thống được lưu trong thời gian ngắn phục vụ vận hành và bảo mật.
                </p>

                <h2>9. Quyền của bạn</h2>
                <p>
                    Bạn có thể yêu cầu được biết, giải thích hoặc xóa dữ liệu liên quan tới mình bằng cách
                    liên hệ qua @if ($contactEmail)<a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>@else một trong các kênh liên hệ ở chân trang @endif. Vì dữ liệu được ẩn danh hóa
                    bằng mã băm, chúng tôi có thể cần thêm thông tin để xác định đúng lượt ghi nhận (ví dụ
                    thời điểm tải).
                </p>

                <h2>10. Trẻ em</h2>
                <p>
                    Website và ứng dụng không hướng đến trẻ em dưới 16 tuổi. Chúng tôi không cố ý thu thập dữ
                    liệu của trẻ em.
                </p>

                <h2>11. Thay đổi chính sách</h2>
                <p>
                    Khi cần cập nhật, chúng tôi sẽ đăng chính sách mới trên trang này kèm ngày hiệu lực mới.
                    Việc tiếp tục sử dụng website sau ngày hiệu lực được hiểu là bạn chấp nhận nội dung cập nhật.
                </p>

                <h2>12. Liên hệ</h2>
                <p>
                    Mọi thắc mắc về dữ liệu cá nhân, vui lòng gửi tới @if ($contactEmail)<a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>@else một trong các kênh liên hệ ở chân trang @endif.
                    Xem thêm <a href="{{ url('/dieu-khoan') }}">Điều khoản sử dụng</a>.
                </p>
            </div>
        </div>
    </section>
@endsection
