@extends('layouts.app')

@php
    $contactEmail = \App\Models\Setting::get('email');
@endphp

@section('title', 'Chính sách riêng tư')
@section('description', 'Cách Trợ Lý Vvc xử lý dữ liệu của website, ứng dụng desktop, extension trình duyệt và các liên kết tiếp thị.')

@section('content')
    <section class="section">
        <div class="container">
            <div class="section-head reveal">
                <h1>Chính sách riêng tư</h1>
                <p>Chúng tôi chỉ ghi nhận những gì cần thiết để vận hành website và ứng dụng, đồng thời nói rõ dữ liệu nào ở lại máy bạn.</p>
                <p data-note>Có hiệu lực từ ngày 18/12/2026 (cập nhật lần gần nhất 18/12/2026).</p>
            </div>

            <div class="prose reveal">
                <h2>1. Phạm vi và đơn vị quản lý</h2>
                <p>
                    Chính sách này áp dụng cho website <strong>vvc.ai.vn</strong>, ứng dụng desktop
                    <strong>Trợ Lý Vvc</strong>, extension trình duyệt <strong>Trợ Lý Vvc Browser Connector</strong>
                    và trang Ưu đãi mở trong ứng dụng. Trang công khai không có chức năng đăng ký tài khoản hay
                    bình luận của người dùng; khu vực quản trị là trang riêng dành cho người vận hành website.
                </p>
                <p>
                    Đơn vị quản lý dữ liệu là Vi Văn Cáng — nhà phát triển Trợ Lý Vvc (website và ứng dụng cùng tên).
                    Mọi câu hỏi về chính sách này, bạn có thể gửi tới
                    @if ($contactEmail)
                        <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>
                    @else
                        một trong các kênh liên hệ ở chân trang website
                    @endif.
                </p>

                <h2>2. Dữ liệu website ghi nhận</h2>
                <p>
                    Khi bạn tải bộ cài đặt, website ghi nhận: thời gian, phiên bản/tệp được tải, nguồn
                    (web hoặc ứng dụng), trình duyệt (user-agent) và mã băm một chiều HMAC-SHA256 của địa chỉ IP.
                </p>
                <p>
                    Khi bạn bấm liên kết sản phẩm ở trang Ưu đãi, website ghi nhận: thời gian, sản phẩm, nguồn
                    (web hoặc ứng dụng), mã băm một chiều HMAC-SHA256 của địa chỉ IP và URL trang trước
                    (referer) nếu trình duyệt gửi kèm.
                </p>
                <p>
                    Chúng tôi không lưu địa chỉ IP gốc trong cơ sở dữ liệu của ứng dụng website. Mã băm được
                    dùng để chống đếm trùng lượt tải trong 10 phút và thống kê số lượt tải, lượt bấm; số liệu
                    tổng hợp giúp cải thiện nội dung và trang. Tuy nhiên, nhật ký truy cập của máy chủ web
                    (access log) có thể chứa IP, thời gian và user-agent; nhật ký này chỉ dùng cho vận hành/bảo
                    mật và được cấu hình xoay vòng, xóa trong thời gian ngắn (hiện tối đa 30 ngày).
                </p>

                <h2>3. Cookie và lưu trữ trên trình duyệt</h2>
                <p>
                    Website công khai chỉ dùng cookie thiết yếu do hệ thống tạo ra (cookie phiên và mã chống
                    giả mạo XSRF-TOKEN) để bảo vệ khu vực quản trị. Chúng tôi không dùng cookie quảng cáo hay
                    cookie theo dõi của bên thứ ba.
                </p>
                <p>
                    Lựa chọn giao diện sáng/tối được lưu trong bộ nhớ cục bộ (localStorage) của trình duyệt,
                    không gửi lên máy chủ.
                </p>

                <h2>4. Dữ liệu trong ứng dụng desktop và extension</h2>
                <p>
                    Ứng dụng Trợ Lý Vvc lưu dữ liệu trên chính máy của bạn (thư mục dữ liệu của app): cơ sở dữ
                    liệu bán hàng/bài viết/audit, cấu hình, bản sao lưu, ảnh/video/audio, mẫu giọng đã clone và
                    nhật ký kỹ thuật. API key được mã hóa bằng Windows DPAPI và chỉ nằm trên máy bạn. Chúng tôi
                    không có máy chủ nhận dữ liệu bán hàng, nội dung bài viết hay API key của bạn. Khi gỡ ứng
                    dụng, dữ liệu được giữ lại trừ khi bạn chọn xóa.
                </p>
                <p>
                    Extension chỉ đọc/ thao tác trên tab đang mở khi bạn yêu cầu và chuyển dữ liệu đó tới
                    Bridge chạy cục bộ trên máy bạn. Dữ liệu trang (chữ, DOM, ảnh chụp màn hình) chỉ được gửi
                    tới model đám mây khi bạn chọn model đó và bật tính năng tương ứng; extension không có máy
                    chủ trung gian riêng.
                </p>
                <p>
                    Ứng dụng có thể kết nối tới vvc.ai.vn để kiểm tra phiên bản mới, tới trang Ưu đãi khi bạn
                    mở web view, và tới nguồn phân phối model/SDK (ví dụ Hugging Face) khi bạn chủ động tải
                    model giọng đọc VieNeu. Các yêu cầu này có thể ghi nhận IP/user-agent ở phía máy chủ tương
                    ứng theo chính sách của họ.
                </p>

                <h2>5. Nội dung gửi tới nhà cung cấp AI và nền tảng bên thứ ba</h2>
                <p>
                    Khi bạn dùng tính năng đám mây bằng API key của chính mình, nội dung bạn gửi (văn bản, tệp,
                    ảnh, âm thanh, ảnh chụp trang) sẽ được xử lý bởi nhà cung cấp model hoặc nền tảng bạn chọn
                    (ví dụ OpenAI, Anthropic, Google Gemini, OpenRouter, Groq, KiraAI, Qianwen, Mistral,
                    DeepSeek, Meta/Facebook) theo điều khoản và chính sách riêng của họ. Việc bạn bấm gửi/đọc
                    là chỉ dẫn của bạn để chuyển dữ liệu tới nhà cung cấp đó; dữ liệu có thể được xử lý ngoài
                    Việt Nam. Hãy đọc chính sách của nhà cung cấp trước khi gửi thông tin quan trọng.
                </p>

                <h2>6. Liên kết tiếp thị và sản phẩm</h2>
                <p>
                    Trang Ưu đãi có liên kết tiếp thị tới các sàn thương mại điện tử. Khi bạn mua qua liên kết,
                    Trợ Lý Vvc có thể nhận hoa hồng, giá bạn trả không đổi. Thông tin sản phẩm, giá và tình
                    trạng hàng do sàn hoặc shop đăng bán quyết định; việc bạn rời website sang sàn chịu chính
                    sách của sàn đó.
                </p>

                <h2>7. Chia sẻ với bên thứ ba</h2>
                <p>
                    Chúng tôi không bán dữ liệu cá nhân. Dữ liệu ẩn danh nói trên có thể được xử lý bởi nhà
                    cung cấp hạ tầng lưu trữ/máy chủ của website. Các trang công khai dùng font chữ được lưu
                    trên chính website; riêng giao diện quản trị có thể tải font từ dịch vụ font CDN. Chúng
                    tôi chỉ cung cấp dữ liệu cho cơ quan nhà nước có thẩm quyền khi pháp luật yêu cầu.
                </p>

                <h2>8. Thời hạn lưu trữ</h2>
                <p>
                    Lượt tải và lượt bấm được lưu tối đa 180 ngày rồi tự động xóa theo lịch dọn dữ liệu của
                    website. Nhật ký kỹ thuật của máy chủ được lưu trong thời gian ngắn phục vụ vận hành và bảo
                    mật (hiện tối đa 30 ngày). Dữ liệu ứng dụng nằm trên máy bạn cho tới khi bạn tự xóa hoặc gỡ
                    ứng dụng và chọn xóa dữ liệu.
                </p>

                <h2>9. Biện pháp bảo mật</h2>
                <p>
                    Website dùng HTTPS, hạn chế quyền truy cập khu vực quản trị và băm IP trước khi lưu thống kê.
                    Ứng dụng mã hóa API key bằng Windows DPAPI, lưu dữ liệu cục bộ và không gửi dữ liệu bán hàng
                    lên máy chủ của chúng tôi. Không hệ thống nào an toàn tuyệt đối; nếu xảy ra sự cố ảnh hưởng
                    dữ liệu cá nhân, chúng tôi sẽ thông báo theo quy định pháp luật.
                </p>

                <h2>10. Quyền của bạn</h2>
                <p>
                    Theo pháp luật Việt Nam về bảo vệ dữ liệu cá nhân, bạn có quyền được biết về việc xử lý dữ
                    liệu, đồng ý hoặc rút lại sự đồng ý, truy cập và chỉnh sửa, xóa, hạn chế xử lý, phản đối xử
                    lý, yêu cầu chuyển dữ liệu, khiếu nại/tố cáo, yêu cầu bồi thường thiệt hại (nếu có) và các
                    quyền khác theo pháp luật. Bạn gửi yêu cầu qua
                    @if ($contactEmail)
                        <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>
                    @else
                        một trong các kênh liên hệ ở chân trang website
                    @endif.
                    Chúng tôi sẽ phản hồi trong vòng 72 giờ kể từ khi nhận được yêu cầu hợp lệ; trường hợp phức
                    tạp cần thêm thời gian, chúng tôi sẽ thông báo. Vì dữ liệu thống kê được ẩn danh hóa bằng
                    mã băm, chúng tôi có thể cần thêm thông tin để xác định đúng lượt ghi nhận (ví dụ thời
                    điểm tải).
                </p>

                <h2>11. Trẻ em</h2>
                <p>
                    Website và ứng dụng không hướng đến trẻ em dưới 16 tuổi. Chúng tôi không cố ý thu thập dữ
                    liệu của trẻ em; nếu phát hiện dữ liệu của trẻ em chưa có sự đồng ý của cha mẹ/người giám
                    hộ theo quy định, chúng tôi sẽ xóa.
                </p>

                <h2>12. Chuyển dữ liệu xuyên biên giới</h2>
                <p>
                    Khi bạn dùng tính năng đám mây, dữ liệu được chuyển tới nhà cung cấp AI bạn chọn và có thể
                    được xử lý ngoài Việt Nam theo chính sách của nhà cung cấp đó. Việc bạn chủ động gửi yêu
                    cầu tới model đám mây được xem là chỉ dẫn chuyển dữ liệu tương ứng. Hạ tầng lưu trữ website
                    có thể đặt tại Việt Nam hoặc nước ngoài tùy nhà cung cấp VPS được chọn.
                </p>

                <h2>13. Thay đổi chính sách</h2>
                <p>
                    Khi cần cập nhật, chúng tôi sẽ đăng chính sách mới trên trang này kèm ngày hiệu lực mới.
                    Việc tiếp tục sử dụng website hoặc ứng dụng sau ngày hiệu lực được hiểu là bạn chấp nhận
                    nội dung cập nhật.
                </p>

                <h2>14. Liên hệ</h2>
                <p>
                    Mọi thắc mắc hoặc yêu cầu về dữ liệu cá nhân, vui lòng gửi tới
                    @if ($contactEmail)
                        <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>
                    @else
                        một trong các kênh liên hệ ở chân trang website
                    @endif.
                    Xem thêm <a href="{{ url('/dieu-khoan') }}">Điều khoản sử dụng</a>.
                </p>
            </div>
        </div>
    </section>
@endsection
