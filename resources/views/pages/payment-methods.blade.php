@extends('layouts.app')

@push('styles')
<style>
    .payment-policy { background:#f5faf4; color:#17392b; }
    .payment-policy__hero { padding:55px 20px; color:#fff; background:linear-gradient(115deg,#062d1c,#0b6540); }
    .payment-policy__shell { width:min(920px,100%); margin:0 auto; }
    .payment-policy__hero a { color:#d6eddf; text-decoration:none; font-size:13px; }
    .payment-policy__hero h1 { margin:16px 0 10px; font-size:clamp(32px,5vw,48px); line-height:1.15; }
    .payment-policy__hero p { max-width:680px; margin:0; color:#d6eddf; line-height:1.7; }
    .payment-policy__body { padding:38px 20px 64px; }
    .payment-policy__card { margin-bottom:18px; padding:26px 30px; background:#fff; border:1px solid #dbe9dd; border-radius:14px; box-shadow:0 8px 22px rgba(11,75,39,.05); }
    .payment-policy__card h2 { display:flex; align-items:baseline; gap:12px; margin:0 0 15px; color:#0a5133; font-size:21px; }
    .payment-policy__card h2 span { color:#b58510; font-size:15px; }
    .payment-policy__card p,.payment-policy__card li { color:#495e51; line-height:1.8; }
    .payment-policy__card p { margin:0 0 12px; }
    .payment-policy__card p:last-child { margin-bottom:0; }
    .payment-policy__card ul { margin:0 0 12px; padding-left:23px; }
    .payment-policy__notice { padding:19px 24px; background:#fff8df; border-left:4px solid #e9ae16; border-radius:7px; color:#574816; line-height:1.7; }
    .payment-policy__notice a { color:#0b6540; font-weight:800; }
    @media(max-width:600px) { .payment-policy__card { padding:22px 19px; } .payment-policy__card h2 { font-size:19px; } }
</style>
@endpush

@section('content')
<div class="payment-policy">
    <header class="payment-policy__hero">
        <div class="payment-policy__shell">
            <a href="{{ route('home', ['lang' => 'vi']) }}">Trang chủ</a> / Chính sách thanh toán
            <h1>Chính sách thanh toán</h1>
            <p>Tham khảo các phương thức thanh toán đang được hỗ trợ khi đặt vé cùng Nhà xe Nhật Dương.</p>
        </div>
    </header>

    <div class="payment-policy__body payment-policy__shell">
        <section class="payment-policy__card">
            <h2><span>01</span> Đặt chỗ trước, thanh toán sau</h2>
            <p>Với các đặt chỗ được nhà xe tiếp nhận để xác nhận thủ công, nhân viên sẽ liên hệ xác nhận thông tin vé và hướng dẫn quý khách thanh toán bằng tiền mặt hoặc chuyển khoản theo phương thức phù hợp.</p>
            <p>Phương thức thanh toán sau chỉ áp dụng khi được nhà xe xác nhận; quý khách vui lòng không tự chuyển tiền nếu chưa có hướng dẫn thanh toán cụ thể.</p>
        </section>

        <section class="payment-policy__card">
            <h2><span>02</span> Thanh toán bằng mã VietQR / chuyển khoản</h2>
            <p>Khi đặt vé trực tuyến và chọn thanh toán chuyển khoản, hệ thống hiển thị mã QR cùng số tiền và nội dung chuyển khoản của đơn đặt vé. Quý khách có thể quét mã bằng ứng dụng ngân hàng để thực hiện giao dịch.</p>
            <ul>
                <li>Kiểm tra kỹ người nhận, số tiền và nội dung chuyển khoản trước khi xác nhận trong ứng dụng ngân hàng.</li>
                <li>Sau khi ngân hàng hoàn tất giao dịch, hệ thống kiểm tra trạng thái thanh toán và cập nhật đơn đặt vé.</li>
                <li>Nếu đã chuyển khoản nhưng trạng thái chưa cập nhật, dùng nút kiểm tra thanh toán trên trang đơn hàng hoặc liên hệ hotline để được hỗ trợ. Vui lòng chuẩn bị mã đặt vé, số tiền và thời gian giao dịch.</li>
            </ul>
            <p>Trường hợp nhập sai thông tin chuyển khoản, quý khách cần liên hệ ngân hàng và nhà xe để được hỗ trợ đối soát.</p>
        </section>

        <div class="payment-policy__notice">
            <strong>Cần hỗ trợ thanh toán?</strong> Gọi <a href="tel:19002879">1900 2879</a> hoặc gửi email tới <a href="mailto:Binhminhbus@gmail.com">Binhminhbus@gmail.com</a>.
        </div>
    </div>
</div>
@endsection
