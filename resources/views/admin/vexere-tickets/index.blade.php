@extends('admin.layouts.app')

@section('title', 'Vé VeXeRe')
@section('page-title', 'Tra cứu vé VeXeRe')

@push('styles')
<style>
    .tms-page { max-width:1200px; margin:auto; color:#1e3c2d; font-family:Inter,system-ui,sans-serif; }
    .tms-head { margin-bottom:24px; }
    .tms-head p { margin:8px 0 0; color:#617669; font-size:13px; line-height:1.6; }
    .tms-head h1 { margin:0; font-size:26px; font-weight:800; }
    .tms-filter,.tms-list,.tms-detail { background:#fff; border:1px solid #d9e7dc; border-radius:15px; box-shadow:0 7px 22px rgba(6,45,28,.05); }
    .tms-filter { display:flex; flex-wrap:wrap; align-items:end; gap:15px; padding:20px; margin-bottom:20px; }
    .tms-filter label { display:grid; gap:8px; font-size:12px; font-weight:700; }
    .tms-filter input { min-height:42px; width:150px; padding:8px 10px; color:#1e3c2d; border:1px solid #bfd4c4; border-radius:8px; }
    .tms-filter button { min-height:42px; padding:0 20px; color:white; background:#0b7f42; border:0; border-radius:8px; font-weight:800; cursor:pointer; }
    .tms-filter button:hover { background:#096b39; }
    .tms-error { padding:14px 18px; margin-bottom:20px; color:#923b22; background:#fff3ed; border:1px solid #efc4ae; border-radius:10px; font-size:13px; }
    .tms-layout { display:grid; grid-template-columns:minmax(270px,.9fr) minmax(0,1.4fr); gap:20px; align-items:start; }
    .tms-list,.tms-detail { overflow:hidden; }
    .tms-card-head { padding:20px 22px; border-bottom:1px solid #e6eee8; }
    .tms-card-head h2 { margin:0; font-size:16px; font-weight:800; }
    .tms-card-head p { margin:5px 0 0; color:#778b7d; font-size:12px; }
    .tms-items { max-height:660px; overflow:auto; }
    .tms-item { display:grid; grid-template-columns:1fr auto; align-items:center; gap:12px; padding:15px 22px; border-bottom:1px solid #edf1ed; text-decoration:none; color:#1e3c2d; }
    .tms-item:hover,.tms-item:focus-visible { background:#f1faf4; outline:0; }
    .tms-item[aria-current="true"] { background:#e7f7eb; box-shadow:inset 3px 0 #0b7f42; }
    .tms-item strong,.tms-item small { display:block; }
    .tms-item strong { font-size:14px; letter-spacing:.025em; }
    .tms-item small { margin-top:5px; color:#687f70; font-size:12px; }
    .tms-item > span:last-child { color:#0b7f42; font-size:18px; }
    .tms-empty { padding:32px 22px; color:#687f70; font-size:13px; line-height:1.6; }
    .tms-pager { display:flex; align-items:center; justify-content:space-between; gap:12px; padding:16px 20px; font-size:12px; }
    .tms-pager a { padding:8px 12px; color:#0b7f42; border:1px solid #b9dcc4; border-radius:8px; text-decoration:none; font-weight:700; }
    .tms-pager a:hover { background:#e7f7eb; }
    .tms-detail { position:sticky; top:105px; }
    .tms-detail dl { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:17px; margin:0; padding:18px 22px 22px; }
    .tms-detail dt { color:#718678; font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.08em; }
    .tms-detail dd { margin:5px 0 0; overflow-wrap:anywhere; color:#06452c; font-size:13px; font-weight:700; line-height:1.5; }
    .tms-note { padding:0 22px 22px; color:#718678; font-size:12px; line-height:1.6; }
    .tms-detail__group { border-bottom:1px solid #e6eee8; }
    .tms-detail__group:last-child { border-bottom:0; }
    .tms-detail__group h3 { margin:0; padding:19px 22px 0; font-size:13px; color:#096b39; font-weight:800; }
    .tms-detail__group ul { margin:0; padding:12px 22px 22px; list-style:none; }
    .tms-detail__group li { padding:12px 0; border-bottom:1px solid #edf1ed; color:#375645; font-size:12px; line-height:1.6; }
    .tms-detail__group li:last-child { border-bottom:0; }
    .tms-detail__group li strong { display:block; color:#06452c; font-size:13px; }
    .tms-detail__status { padding:16px 22px; color:#923b22; background:#fff8f4; font-size:12px; line-height:1.6; }
    @media(max-width:900px) { .tms-layout { grid-template-columns:1fr; } .tms-detail { position:static; } }
    @media(max-width:520px) { .tms-detail dl { grid-template-columns:1fr; } }
</style>
@endpush

@section('content')
<div class="tms-page">
    <div class="tms-head">
        <h1>Danh sách vé VeXeRe</h1>
        <p>Chọn khoảng ngày tạo vé, sau đó chọn một vé để xem hành trình, hành khách, ghế và thanh toán. Dữ liệu lấy trực tiếp từ VeXeRe TMS.</p>
    </div>

    <form method="GET" action="{{ route('admin.vexere-tickets.index') }}" class="tms-filter">
        <label>Từ ngày
            <input type="text" name="from_date" value="{{ old('from_date', $fromDate) }}" placeholder="dd-mm-yyyy" inputmode="numeric" required aria-describedby="tms-date-help">
        </label>
        <label>Đến ngày
            <input type="text" name="to_date" value="{{ old('to_date', $toDate) }}" placeholder="dd-mm-yyyy" inputmode="numeric" required aria-describedby="tms-date-help">
        </label>
        <button type="submit">Xem danh sách</button>
        <span id="tms-date-help" style="color:#778b7d;font-size:11px;">Định dạng: ngày-tháng-năm · tối đa 90 ngày</span>
    </form>
    @if ($errors->any())
        <div class="tms-error" role="alert">{{ $errors->first() }}</div>
    @endif
    @if ($error)
        <div class="tms-error" role="alert">{{ $error }}</div>
    @endif

    <div class="tms-layout">
        <section class="tms-list" aria-label="Danh sách vé">
            <div class="tms-card-head">
                <h2>Vé trong khoảng ngày</h2>
                <p>Trang {{ $page }} · {{ count($tickets) }} vé được trả về</p>
            </div>
            <div class="tms-items">
                @forelse ($tickets as $ticket)
                    <a class="tms-item" href="{{ route('admin.vexere-tickets.index', ['from_date' => $fromDate, 'to_date' => $toDate, 'page' => $page, 'selected' => $ticket['code']]) }}" @if($selected && $selected['code'] === $ticket['code']) aria-current="true" @endif>
                        <span><strong>{{ $ticket['code'] }}</strong><small>Mã đặt chỗ: {{ $ticket['booking_code'] }}</small></span>
                        <span aria-hidden="true">›</span>
                    </a>
                @empty
                    <p class="tms-empty">{{ $error ? 'Chưa thể hiển thị danh sách vé.' : 'Không có vé trong khoảng ngày đã chọn.' }}</p>
                @endforelse
            </div>
            <nav class="tms-pager" aria-label="Trang danh sách vé">
                @if ($page > 1)
                    <a href="{{ route('admin.vexere-tickets.index', ['from_date' => $fromDate, 'to_date' => $toDate, 'page' => $page - 1]) }}">← Trang trước</a>
                @else
                    <span></span>
                @endif
                @if ($hasNext)
                    <a href="{{ route('admin.vexere-tickets.index', ['from_date' => $fromDate, 'to_date' => $toDate, 'page' => $page + 1]) }}">Trang tiếp →</a>
                @endif
            </nav>
        </section>
        <section class="tms-detail" aria-label="Thông tin vé đã chọn">
            <div class="tms-card-head">
                <h2>Thông tin vé</h2>
                <p>{{ $selected ? 'Dữ liệu từ VeXeRe TMS · mã đặt chỗ '.$selected['booking_code'] : 'Chọn một vé trong danh sách' }}</p>
            </div>
            @if ($selected)
                @if ($detailError)
                    <p class="tms-detail__status" role="status">{{ $detailError }}</p>
                @endif
                @forelse ($details as $detail)
                    <div class="tms-detail__group">
                        <h3>Mã vé & hành trình</h3>
                        <dl>
                            <div><dt>Mã vé</dt><dd>{{ $detail['ticket_code'] ?: $selected['code'] }}</dd></div>
                            <div><dt>Mã đặt chỗ</dt><dd>{{ $detail['booking_code'] }}</dd></div>
                            @if ($detail['trip_name']) <div><dt>Chuyến xe</dt><dd>{{ $detail['trip_name'] }}</dd></div> @endif
                            @if ($detail['trip_code'] || $detail['trip_id']) <div><dt>Mã chuyến</dt><dd>{{ $detail['trip_code'] ?: $detail['trip_id'] }}</dd></div> @endif
                            @if ($detail['from'] || $detail['to']) <div><dt>Tuyến</dt><dd>{{ $detail['from'] }} → {{ $detail['to'] }}</dd></div> @endif
                            @if ($detail['trip_date']) <div><dt>Ngày giờ chạy</dt><dd>{{ $detail['trip_date'] }}</dd></div> @endif
                            @if ($detail['created_date']) <div><dt>Ngày tạo vé</dt><dd>{{ $detail['created_date'] }}</dd></div> @endif
                            @if ($detail['status'] !== null) <div><dt>Mã trạng thái</dt><dd>{{ $detail['status'] }}</dd></div> @endif
                        </dl>
                    </div>
                    <div class="tms-detail__group">
                        <h3>Hành khách & ghế</h3>
                        <dl>
                            @if ($detail['customer_name']) <div><dt>Hành khách</dt><dd>{{ $detail['customer_name'] }}</dd></div> @endif
                            @if ($detail['customer_phone']) <div><dt>Số điện thoại</dt><dd>{{ $detail['customer_phone'] }}</dd></div> @endif
                            @if ($detail['customer_email']) <div><dt>Email</dt><dd>{{ $detail['customer_email'] }}</dd></div> @endif
                            @if ($detail['seat_codes']) <div><dt>Số ghế</dt><dd>{{ implode(', ', $detail['seat_codes']) }}</dd></div> @endif
                            @if ($detail['caller_name']) <div><dt>Người liên hệ</dt><dd>{{ $detail['caller_name'] }}</dd></div> @endif
                            @if ($detail['caller_number']) <div><dt>SĐT liên hệ</dt><dd>{{ $detail['caller_number'] }}</dd></div> @endif
                        </dl>
                        @if ($detail['seats'])
                            <ul>
                                @foreach ($detail['seats'] as $seat)
                                    <li><strong>Ghế {{ $seat['seat'] ?: '—' }}{{ $seat['name'] ? ' · '.$seat['name'] : '' }}</strong>
                                        @if ($seat['phone']) SĐT: {{ $seat['phone'] }} @endif
                                        @if ($seat['fare'] !== null) · Giá: {{ number_format($seat['fare'], 0, ',', '.') }} đ @endif
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                    <div class="tms-detail__group">
                        <h3>Thanh toán & điểm đón/trả</h3>
                        <dl>
                            @if ($detail['fare'] !== null) <div><dt>Giá vé</dt><dd>{{ number_format($detail['fare'], 0, ',', '.') }} đ</dd></div> @endif
                            @if ($detail['total'] !== null) <div><dt>Thành tiền</dt><dd>{{ number_format($detail['total'], 0, ',', '.') }} đ</dd></div> @endif
                            @if ($detail['payment']) <div><dt>Thanh toán</dt><dd>{{ $detail['payment'] }}</dd></div> @endif
                            @if ($detail['pickup_name'] || $detail['pickup_address']) <div><dt>Điểm đón</dt><dd>{{ $detail['pickup_name'] }}{{ $detail['pickup_address'] ? ' · '.$detail['pickup_address'] : '' }}</dd></div> @endif
                            @if ($detail['dropoff_name'] || $detail['dropoff_address']) <div><dt>Điểm trả</dt><dd>{{ $detail['dropoff_name'] }}{{ $detail['dropoff_address'] ? ' · '.$detail['dropoff_address'] : '' }}</dd></div> @endif
                            @if ($detail['vehicle_name'] || $detail['license_plate']) <div><dt>Xe</dt><dd>{{ $detail['vehicle_name'] }}{{ $detail['license_plate'] ? ' · '.$detail['license_plate'] : '' }}</dd></div> @endif
                            @if ($detail['note']) <div><dt>Ghi chú</dt><dd>{{ $detail['note'] }}</dd></div> @endif
                        </dl>
                    </div>
                @empty
                    <dl><div><dt>Mã vé</dt><dd>{{ $selected['code'] }}</dd></div><div><dt>Mã đặt chỗ</dt><dd>{{ $selected['booking_code'] }}</dd></div></dl>
                @endforelse
            @else
                <p class="tms-empty">Chọn một vé bên trái để xem thông tin chi tiết.</p>
            @endif
        </section>
    </div>
</div>
@endsection
