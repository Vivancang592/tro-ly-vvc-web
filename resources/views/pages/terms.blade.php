@extends('layouts.app')

@php
    $contactEmail = \App\Models\Setting::get('email');
@endphp

@section('title', 'Điều khoản sử dụng')
@section('description', 'Điều khoản sử dụng website, ứng dụng Trợ Lý Vvc, extension trình duyệt và các liên kết tiếp thị trên trang.')

@section('content')
    <section class="section">
        <div class="container">
            <div class="section-head reveal">
                <h1>Điều khoản sử dụng</h1>
                <p>Vui lòng đọc kỹ trước khi sử dụng website, ứng dụng và extension Trợ Lý Vvc.</p>
                <p data-note>Có hiệu lực từ ngày 18/12/2026 (cập nhật lần gần nhất 18/12/2026).</p>
            </div>

            <div class="prose reveal">
                <h2>1. Chấp nhận điều khoản</h2>
                <p>
                    Khi truy cập website hoặc tải, cài đặt và sử dụng ứng dụng Trợ Lý Vvc cùng extension trình
                    duyệt đi kèm (gọi chung là “Dịch vụ”), bạn đồng ý bị ràng buộc bởi các điều khoản này. Nếu
                    không đồng ý, vui lòng không sử dụng Dịch vụ.
                </p>
                <p>
                    Riêng việc sử dụng ứng dụng desktop còn chịu sự điều chỉnh của Thỏa thuận cấp quyền sử dụng
                    (EULA) hiển thị lần đầu khi mở ứng dụng. Nếu có khác biệt về quyền và nghĩa vụ đối với ứng
                    dụng, EULA được ưu tiên áp dụng cho phần ứng dụng.
                </p>

                <h2>2. Nhà phát triển và phạm vi dịch vụ</h2>
                <p>
                    Ứng dụng Trợ Lý Vvc được viết, phát triển và phát hành bởi chính Trợ Lý Vvc (đội ngũ phát
                    triển website này), không phải sản phẩm của bên thứ ba. Trợ Lý Vvc cung cấp: (a) website
                    giới thiệu, hướng dẫn, tin tức và trang Ưu đãi; (b) ứng dụng miễn phí cho Windows giúp viết
                    nội dung, tạo ảnh, video, giọng đọc (gồm giọng dựng sẵn và clone giọng từ mẫu âm thanh), làm
                    việc với Office/SSH và quản lý bán hàng trên máy người dùng; (c) extension trình duyệt kết
                    nối với ứng dụng; (d) trang tổng hợp sản phẩm gợi ý có chứa liên kết tiếp thị.
                </p>
                <p>
                    Ứng dụng chỉ là công cụ hỗ trợ; các model AI mà ứng dụng gọi tới do nhà cung cấp bên thứ
                    ba vận hành theo tài khoản và API key của chính bạn. Ứng dụng có thể dùng model chạy cục bộ
                    trên máy (ví dụ VieNeu-TTS) và tải tệp model cần thiết từ nguồn phân phối chính thức khi bạn
                    yêu cầu.
                </p>

                <h2>3. Tải và sử dụng ứng dụng</h2>
                <p>
                    Ứng dụng được cung cấp miễn phí, nguyên trạng (“as is”), không kèm bảo hành nào. Bạn tự
                    chịu rủi ro khi cài đặt và sử dụng. Ứng dụng có thể cần API key của nhà cung cấp AI bên
                    thứ ba; chi phí phát sinh với nhà cung cấp đó do bạn tự trả và tuân theo điều khoản của họ.
                    Bạn có trách nhiệm bảo quản API key, tài khoản nhà cung cấp và các khóa truy cập khác.
                </p>
                <p>
                    Bạn tự kiểm soát và tự chịu trách nhiệm toàn bộ công việc, nội dung do mình tạo, chỉnh
                    sửa, đăng tải hoặc gửi đi bằng ứng dụng (bài viết, hình ảnh, video, giọng đọc, tin nhắn
                    khách hàng…). Bạn có trách nhiệm tự kiểm tra tính chính xác, chất lượng, bản quyền và
                    tính hợp pháp của nội dung trước khi sử dụng cho mục đích kinh doanh hay pháp lý. Hãy tự
                    sao lưu dữ liệu quan trọng; ứng dụng lưu dữ liệu trên máy của bạn.
                </p>
                <p>
                    Bạn nên tải bộ cài từ <a href="{{ url('/tai-ve') }}">trang Tải về</a> chính thức và có thể
                    đối chiếu mã SHA-256 được công bố để kiểm tra toàn vẹn tệp. Ứng dụng có thể kiểm tra phiên
                    bản mới qua API công khai trên vvc.ai.vn và mở trang tải bản mới bằng trình duyệt của bạn.
                </p>

                <h2>4. Nội dung do AI tạo và giọng nói</h2>
                <p>
                    Nội dung do AI tạo ra có thể sai sót, thiên lệch hoặc không phù hợp với mục đích cụ thể;
                    bạn cần tự kiểm tra và chịu trách nhiệm trước khi sử dụng, công bố. Khi đăng tải nội dung
                    do AI tạo lên nền tảng khác, bạn phải tuân thủ quy định của nền tảng đó về gắn nhãn hoặc
                    công bố nội dung AI.
                </p>
                <p>
                    Với tính năng clone giọng: bạn chỉ được sử dụng giọng của chính mình hoặc giọng của người
                    khác khi đã có sự đồng ý rõ ràng của chủ giọng. Bạn không được clone giọng, ghép hoặc giả
                    mạo hình ảnh/giọng nói của người khác nhằm lừa đảo, mạo danh, xúc phạm, quấy rối, phát tán
                    thông tin sai lệch hoặc bất kỳ mục đích trái pháp luật. Bạn chịu trách nhiệm về mọi nội
                    dung audio/video tạo ra bằng tính năng này.
                </p>

                <h2>5. Liên kết tiếp thị và sản phẩm bên thứ ba</h2>
                <p>
                    Các sản phẩm trên <a href="{{ url('/uu-dai') }}">trang Ưu đãi</a> là gợi ý, không phải
                    hàng do Trợ Lý Vvc bán. Chúng tôi không phải bên bán và không xử lý đơn hàng, thanh toán,
                    giao nhận, đổi trả hay bảo hành. Giá, tồn kho, mô tả và khuyến mãi do sàn thương mại điện
                    tử hoặc shop đăng bán quyết định và có thể thay đổi.
                </p>
                <p>
                    Sản phẩm gắn nhãn “Tiếp thị” được chọn tự động từ sàn và có thể chưa được kiểm chứng;
                    nhãn “Đối tác” là sản phẩm đã được chúng tôi kiểm tra và dùng thử; nhãn “Shop Vvc” là
                    sản phẩm do shop Trợ Lý Vvc đăng bán. Khi phát sinh tranh chấp về đơn hàng, vui lòng liên
                    hệ trực tiếp sàn hoặc shop bán.
                </p>

                <h2>6. Hành vi bị cấm</h2>
                <p>Bạn không được sử dụng ứng dụng hoặc website để:</p>
                <ul>
                    <li>
                        <strong>Spam</strong>: gửi tin nhắn, email, bình luận, bài đăng hoặc yêu cầu hàng loạt
                        khi chưa được phép; tạo tài khoản ảo, tương tác giả, quảng cáo rác hoặc làm phiền
                        người khác.
                    </li>
                    <li>
                        Thực hiện hành vi vi phạm pháp luật hoặc xâm phạm quyền, lợi ích hợp pháp của bên khác:
                        lừa đảo, giả mạo, phát tán nội dung sai lệch, xúc phạm, quấy rối, vi phạm bản quyền,
                        xâm phạm dữ liệu cá nhân.
                    </li>
                    <li>
                        Tạo hoặc phát tán nội dung khiêu dâm, bạo lực, kích động thù địch hay bất kỳ nội dung
                        nào bị pháp luật Việt Nam cấm.
                    </li>
                    <li>
                        Clone giọng, giả mạo giọng nói/hình ảnh hoặc tạo deepfake của người khác mà không có
                        sự đồng ý; dùng nội dung AI để mạo danh, lừa đảo hoặc gây hiểu lầm.
                    </li>
                    <li>
                        Sử dụng ứng dụng để vi phạm điều khoản của nhà cung cấp AI, Meta/Facebook hay nền tảng
                        bên thứ ba khác; gửi nội dung trái phép tới các dịch vụ đó.
                    </li>
                    <li>
                        Tấn công, dò quét, phá hoại hoặc gửi yêu cầu tự động quá mức làm ảnh hưởng website;
                        phát tán mã độc; sao chép, bán lại ứng dụng hoặc tạo sản phẩm phái sinh khi chưa có
                        sự đồng ý bằng văn bản, trừ trường hợp pháp luật hoặc giấy phép nguồn mở tương ứng cho
                        phép.
                    </li>
                </ul>

                <h2>7. Quyền sở hữu trí tuệ và nội dung của người dùng</h2>
                <p>
                    Tên, logo, giao diện, nội dung bài viết, tài liệu hướng dẫn và mã nguồn website thuộc
                    quyền của Vi Văn Cáng (Trợ Lý Vvc) hoặc bên cấp phép. Bạn được xem và chia sẻ liên kết tới nội dung,
                    không được sao chép thương mại khi chưa được phép.
                </p>
                <p>
                    Bạn giữ quyền sở hữu đối với nội dung, dữ liệu đầu vào và kết quả do bạn tạo ra bằng ứng
                    dụng. Chúng tôi không sử dụng nội dung của bạn cho mục đích khác ngoài việc xử lý cục bộ
                    trên máy bạn hoặc chuyển tới nhà cung cấp mà bạn chủ động yêu cầu. Ứng dụng có thể chứa
                    thành phần mã nguồn mở; quyền và nghĩa vụ với các thành phần đó được điều chỉnh bởi giấy
                    phép tương ứng, không bị hạn chế bởi điều khoản này.
                </p>

                <h2>8. Giới hạn trách nhiệm</h2>
                <p>
                    Trong phạm vi pháp luật cho phép, Trợ Lý Vvc không chịu bất kỳ trách nhiệm nào đối với
                    thiệt hại, tổn thất, khiếu nại hay hậu quả pháp lý (dân sự, hành chính, hình sự nếu có)
                    do người dùng gây ra hoặc phát sinh từ việc người dùng sử dụng ứng dụng, sử dụng nội dung
                    do ứng dụng tạo ra hoặc vi phạm Điều khoản này. Người dùng tự chịu hoàn toàn trách nhiệm
                    về hành vi và nội dung của mình.
                </p>
                <p>
                    Chúng tôi cũng không chịu trách nhiệm cho thiệt hại gián tiếp, mất dữ liệu, mất lợi nhuận
                    hay thiệt hại do việc dùng hoặc không dùng được Dịch vụ, kể cả khi website tạm ngừng hoặc
                    thay đổi. Nội dung do AI tạo ra có thể sai sót; bạn cần tự kiểm tra trước khi sử dụng.
                    Các giới hạn này không loại trừ quyền của người tiêu dùng theo quy định bắt buộc của pháp
                    luật.
                </p>

                <h2>9. Bồi thường và xử lý vi phạm</h2>
                <p>
                    Bạn đồng ý bồi thường cho Trợ Lý Vvc và người phát triển trước các khiếu nại, thiệt hại,
                    chi phí hợp lý phát sinh từ việc bạn vi phạm Điều khoản này, vi phạm quyền của bên thứ ba
                    hoặc sử dụng Dịch vụ trái pháp luật, trừ phần do lỗi cố ý hoặc bất cẩn nghiêm trọng của
                    chúng tôi. Chúng tôi có thể tạm ngừng hoặc từ chối cung cấp dịch vụ, gỡ bỏ nội dung/liên
                    kết vi phạm khi phát hiện hoặc nhận được khiếu nại hợp lệ.
                </p>

                <h2>10. Thay đổi và ngừng dịch vụ</h2>
                <p>
                    Chúng tôi có thể cập nhật, tạm ngừng hoặc ngừng một phần Dịch vụ hay phát hành phiên bản
                    mới bất cứ lúc nào. Ứng dụng có thể kiểm tra phiên bản mới qua trang web chính thức. Chúng
                    tôi không đảm bảo Dịch vụ luôn liên tục, không lỗi hoặc tương thích với mọi thiết bị, nhà
                    cung cấp AI hay hệ điều hành.
                </p>

                <h2>11. Luật áp dụng và giải quyết tranh chấp</h2>
                <p>
                    Các điều khoản này được điều chỉnh bởi pháp luật Việt Nam. Hai bên ưu tiên thương lượng;
                    nếu không thống nhất được, tranh chấp sẽ được giải quyết tại Tòa án có thẩm quyền theo
                    quy định pháp luật Việt Nam. Quyền khiếu nại, tố cáo và các quyền bảo vệ người tiêu dùng
                    theo quy định pháp luật vẫn được bảo lưu.
                </p>

                <h2>12. Thay đổi điều khoản và điều khoản chung</h2>
                <p>
                    Điều khoản có thể được cập nhật và đăng trên trang này kèm ngày hiệu lực mới. Việc tiếp
                    tục sử dụng Dịch vụ sau ngày hiệu lực được hiểu là bạn đồng ý với nội dung cập nhật. Nếu
                    bất kỳ điều khoản nào bị cơ quan có thẩm quyền tuyên vô hiệu, các điều khoản còn lại vẫn
                    có hiệu lực. Việc chúng tôi không thực hiện quyền nào không được coi là từ bỏ quyền đó.
                    Chúng tôi không chịu trách nhiệm khi không thực hiện được nghĩa vụ do sự kiện bất khả
                    kháng ngoài tầm kiểm soát hợp lý.
                </p>

                <h2>13. Liên hệ</h2>
                <p>
                    Mọi câu hỏi về điều khoản, vui lòng gửi tới
                    @if ($contactEmail)
                        <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>
                    @else
                        một trong các kênh liên hệ ở chân trang website
                    @endif.
                    Xem thêm <a href="{{ url('/chinh-sach') }}">Chính sách riêng tư</a>.
                </p>
            </div>
        </div>
    </section>
@endsection
