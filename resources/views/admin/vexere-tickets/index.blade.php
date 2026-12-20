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
    .tms-layout { display:grid; grid-template-columns:minmax(0,1.5fr) minmax(275px,1fr); gap:20px; align-items:start; }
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
    .tms-detail dl { display:grid; gap:17px; margin:0; padding:22px; }
    .tms-detail dt { color:#718678; font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.08em; }
    .tms-detail dd { margin:5px 0 0; overflow-wrap:anywhere; color:#06452c; font-size:19px; font-weight:800; }
    .tms-note { padding:0 22px 22px; color:#718678; font-size:12px; line-height:1.6; }
    @media(max-width:800px) { .tms-layout { grid-template-columns:1fr; } .tms-detail { position:static; } }
</style>
@endpush

@section('content')
<div class="tms-page">
    <div class="tms-head">
        <h1>Danh sách vé VeXeRe</h1>
        <p>Chọn khoảng ngày tạo vé, sau đó chọn một vé để xem mã vé và mã đặt chỗ. Dữ liệu lấy trực tiếp từ VeXeRe TMS.</p>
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
                <p>{{ $selected ? 'Dữ liệu từ VeXeRe TMS' : 'Chọn một vé trong danh sách' }}</p>
            </div>
            @if ($selected)
                <dl>
                    <div><dt>Mã vé</dt><dd>{{ $selected['code'] }}</dd></div>
                    <div><dt>Mã đặt chỗ</dt><dd>{{ $selected['booking_code'] }}</dd></div>
                </dl>
                <p class="tms-note">API hiện chỉ cung cấp hai mã này. Các thông tin khác sẽ được bổ sung khi có dữ liệu tương ứng.</p>
            @else
                <p class="tms-empty">Chọn một vé bên trái để xem hai mã được API cung cấp.</p>
            @endif
        </section>
    </div>
</div>
@endsection
