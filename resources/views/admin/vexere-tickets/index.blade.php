@extends('admin.layouts.app')

@section('title', 'Vé VeXeRe')
@section('page-title', 'Tra cứu vé VeXeRe')

@push('styles')
<style>
    .tms-page { max-width:1500px; margin:auto; color:#1e3c2d; font-family:Inter,system-ui,sans-serif; }
    .tms-head { margin-bottom:22px; }
    .tms-head h1 { margin:0; font-size:26px; font-weight:800; }
    .tms-head p { margin:8px 0 0; color:#617669; font-size:13px; line-height:1.6; }
    .tms-filter,.tms-table-wrap { background:#fff; border:1px solid #d9e7dc; border-radius:15px; box-shadow:0 7px 22px rgba(6,45,28,.05); }
    .tms-filter { display:flex; flex-wrap:wrap; align-items:end; gap:15px; padding:20px; margin-bottom:20px; }
    .tms-filter label { display:grid; gap:8px; font-size:12px; font-weight:700; }
    .tms-filter input { min-height:42px; width:150px; padding:8px 10px; color:#1e3c2d; border:1px solid #bfd4c4; border-radius:8px; }
    .tms-filter button { min-height:42px; padding:0 20px; color:#fff; background:#0b7f42; border:0; border-radius:8px; font-weight:800; cursor:pointer; }
    .tms-filter button:hover { background:#096b39; }
    .tms-error { padding:14px 18px; margin-bottom:18px; color:#923b22; background:#fff3ed; border:1px solid #efc4ae; border-radius:10px; font-size:13px; line-height:1.5; }
    .tms-heading { display:flex; justify-content:space-between; gap:12px; flex-wrap:wrap; align-items:baseline; padding:18px 20px; border-bottom:1px solid #e6eee8; }
    .tms-heading h2 { margin:0; font-size:16px; font-weight:800; }
    .tms-heading small { color:#718678; font-size:12px; }
    .tms-scroll { overflow-x:auto; }
    .tms-table { width:100%; min-width:1180px; border-collapse:collapse; text-align:left; }
    .tms-table th { padding:13px 14px; color:#4c6653; background:#f3f8f4; border-bottom:1px solid #d9e7dc; font-size:11px; font-weight:800; white-space:nowrap; }
    .tms-table td { padding:14px; vertical-align:top; border-bottom:1px solid #ebf0ec; font-size:12px; line-height:1.6; overflow-wrap:anywhere; }
    .tms-table tbody tr:hover { background:#fafdfb; }
    .tms-table strong { display:block; color:#06452c; font-size:12px; }
    .tms-muted { color:#718678; }
    .tms-amount { color:#096b39; font-weight:800; white-space:nowrap; }
    .tms-table td:first-child { min-width:124px; }
    .tms-table td:nth-child(2) { min-width:137px; }
    .tms-table td:nth-child(3) { min-width:150px; }
    .tms-table td:nth-child(4) { min-width:146px; }
    .tms-table td:nth-child(5) { min-width:132px; }
    .tms-table td:nth-child(6) { min-width:130px; }
    .tms-table td:nth-child(7) { min-width:128px; }
    .tms-table td:nth-child(8) { min-width:163px; }
    .tms-extra { margin-top:8px; }
    .tms-extra summary { width:max-content; color:#0b7f42; font-weight:800; cursor:pointer; }
    .tms-extra div { margin-top:7px; color:#4c6653; }
    .tms-empty { padding:32px 22px !important; color:#687f70; text-align:center; font-size:13px; }
    .tms-pager { display:flex; align-items:center; justify-content:space-between; gap:12px; padding:16px 20px; font-size:12px; }
    .tms-pager a { padding:8px 12px; color:#0b7f42; border:1px solid #b9dcc4; border-radius:8px; text-decoration:none; font-weight:700; }
    .tms-pager a:hover { background:#e7f7eb; }
    @media(max-width:640px) { .tms-filter input { width:135px; } .tms-head h1 { font-size:22px; } }
</style>
@endpush

@section('content')
<div class="tms-page">
    <div class="tms-head">
        <h1>Danh sách vé VeXeRe</h1>
        <p>Mã vé và thông tin hành trình được ghép trong cùng một bảng. Mỗi trang lấy tối đa 10 vé từ hai API VeXeRe.</p>
    </div>

    <form method="GET" action="{{ route('admin.vexere-tickets.index') }}" class="tms-filter">
        <label>Từ ngày
            <input type="text" name="from_date" value="{{ old('from_date', $fromDate) }}" placeholder="dd-mm-yyyy" inputmode="numeric" required aria-describedby="tms-date-help">
        </label>
        <label>Đến ngày
            <input type="text" name="to_date" value="{{ old('to_date', $toDate) }}" placeholder="dd-mm-yyyy" inputmode="numeric" required aria-describedby="tms-date-help">
        </label>
        <button type="submit">Xem danh sách</button>
        <span id="tms-date-help" class="tms-muted" style="font-size:11px;">Định dạng ngày-tháng-năm · tối đa 90 ngày</span>
    </form>

    @if ($errors->any()) <div class="tms-error" role="alert">{{ $errors->first() }}</div> @endif
    @if ($error) <div class="tms-error" role="alert">{{ $error }}</div> @endif
    @if ($detailError) <div class="tms-error" role="alert">{{ $detailError }}</div> @endif

    <section class="tms-table-wrap" aria-label="Bảng vé VeXeRe">
        <div class="tms-heading">
            <h2>Vé trong khoảng ngày</h2>
            <small>Trang {{ $page }} · {{ count($tickets) }} vé · Dùng mã đặt chỗ để ghép chi tiết</small>
        </div>
        <div class="tms-scroll">
            <table class="tms-table">
                <thead>
                    <tr>
                        <th scope="col">Mã vé</th>
                        <th scope="col">Mã đặt chỗ</th>
                        <th scope="col">Ngày tạo / ngày đi</th>
                        <th scope="col">Hành trình</th>
                        <th scope="col">Hành khách</th>
                        <th scope="col">Ghế</th>
                        <th scope="col">Giá / thanh toán</th>
                        <th scope="col">Đón trả / xe</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tickets as $ticket)
                        @php $detail = $ticket['details'][0] ?? null; @endphp
                        <tr>
                            <td><strong>{{ $ticket['code'] }}</strong>
                                @if ($detail && $detail['status'] !== null)
                                    <span class="tms-muted">Mã trạng thái: {{ $detail['status'] }}</span>
                                @endif
                            </td>
                            <td><strong>{{ $ticket['booking_code'] }}</strong>
                                @if ($detail && $detail['trip_code']) <span class="tms-muted">Chuyến: {{ $detail['trip_code'] }}</span> @endif
                            </td>
                            <td>
                                @if ($detail)
                                    <span class="tms-muted">Tạo: {{ $detail['created_date'] ?: '—' }}</span><br>
                                    <strong>Đi: {{ $detail['trip_date'] ?: '—' }}</strong>
                                @else <span class="tms-muted">Chưa có chi tiết</span> @endif
                            </td>
                            <td>
                                @if ($detail)
                                    <strong>{{ $detail['from'] ?: '—' }} → {{ $detail['to'] ?: '—' }}</strong>
                                    @if ($detail['trip_name']) <span class="tms-muted">{{ $detail['trip_name'] }}</span> @endif
                                @else <span class="tms-muted">—</span> @endif
                            </td>
                            <td>
                                @if ($detail)
                                    <strong>{{ $detail['customer_name'] ?: $detail['caller_name'] ?: '—' }}</strong>
                                    <span class="tms-muted">{{ $detail['customer_phone'] ?: $detail['caller_number'] ?: '—' }}</span>
                                    @if ($detail['customer_email']) <br><span class="tms-muted">{{ $detail['customer_email'] }}</span> @endif
                                @else <span class="tms-muted">—</span> @endif
                            </td>
                            <td>
                                @if ($detail)
                                    <strong>{{ $detail['seat_codes'] ? implode(', ', $detail['seat_codes']) : '—' }}</strong>
                                    @if ($detail['seats'])
                                        <details class="tms-extra">
                                            <summary>Chi tiết ghế</summary>
                                            @foreach ($detail['seats'] as $seat)
                                                <div>{{ $seat['seat'] ?: '—' }} · {{ $seat['name'] ?: '—' }}{{ $seat['phone'] ? ' · '.$seat['phone'] : '' }}</div>
                                            @endforeach
                                        </details>
                                    @endif
                                @else <span class="tms-muted">—</span> @endif
                            </td>
                            <td>
                                @if ($detail)
                                    <span class="tms-amount">{{ $detail['total'] !== null ? number_format($detail['total'], 0, ',', '.').' đ' : '—' }}</span>
                                    @if ($detail['payment']) <br><span class="tms-muted">{{ $detail['payment'] }}</span> @endif
                                @else <span class="tms-muted">—</span> @endif
                            </td>
                            <td>
                                @if ($detail)
                                    @if ($detail['pickup_name']) <strong>Đón: {{ $detail['pickup_name'] }}</strong> @endif
                                    @if ($detail['dropoff_name']) <span>Trả: {{ $detail['dropoff_name'] }}</span><br> @endif
                                    @if ($detail['license_plate'] || $detail['vehicle_name'])
                                        <span class="tms-muted">Xe: {{ $detail['license_plate'] ?: $detail['vehicle_name'] }}</span>
                                    @endif
                                    @if ($detail['pickup_address'] || $detail['dropoff_address'] || $detail['note'] || count($ticket['details']) > 1)
                                        <details class="tms-extra">
                                            <summary>Xem thêm</summary>
                                            @if ($detail['pickup_address']) <div>Địa chỉ đón: {{ $detail['pickup_address'] }}</div> @endif
                                            @if ($detail['dropoff_address']) <div>Địa chỉ trả: {{ $detail['dropoff_address'] }}</div> @endif
                                            @if ($detail['note']) <div>Ghi chú: {{ $detail['note'] }}</div> @endif
                                            @if (count($ticket['details']) > 1) <div>Có {{ count($ticket['details']) }} bản ghi cùng mã đặt chỗ.</div> @endif
                                        </details>
                                    @endif
                                @else <span class="tms-muted">—</span> @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="tms-empty">{{ $error ? 'Chưa thể hiển thị danh sách vé.' : 'Không có vé trong khoảng ngày đã chọn.' }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <nav class="tms-pager" aria-label="Trang danh sách vé">
            @if ($page > 1)
                <a href="{{ route('admin.vexere-tickets.index', ['from_date' => $fromDate, 'to_date' => $toDate, 'page' => $page - 1]) }}">← Trang trước</a>
            @else <span></span> @endif
            @if ($hasNext)
                <a href="{{ route('admin.vexere-tickets.index', ['from_date' => $fromDate, 'to_date' => $toDate, 'page' => $page + 1]) }}">Trang tiếp →</a>
            @endif
        </nav>
    </section>
</div>
@endsection
