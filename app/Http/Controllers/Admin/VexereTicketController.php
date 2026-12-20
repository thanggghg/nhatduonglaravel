<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\VexereTmsBookingDetailService;
use App\Services\VexereTmsTokenService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Throwable;

class VexereTicketController extends Controller
{
    public function index(Request $request, VexereTmsTokenService $tmsTokens, VexereTmsBookingDetailService $bookingDetails)
    {
        $today = Carbon::today('Asia/Ho_Chi_Minh');
        $filters = $request->validate([
            'from_date' => ['sometimes', 'required', 'date_format:d-m-Y'],
            'to_date' => ['sometimes', 'required', 'date_format:d-m-Y'],
            'page' => ['sometimes', 'integer', 'min:1', 'max:1000'],
            'selected' => ['sometimes', 'string', 'max:50'],
        ]);

        $fromDate = $filters['from_date'] ?? $today->copy()->subDays(7)->format('d-m-Y');
        $toDate = $filters['to_date'] ?? $today->format('d-m-Y');
        $from = Carbon::createFromFormat('!d-m-Y', $fromDate);
        $to = Carbon::createFromFormat('!d-m-Y', $toDate);
        if ($from->gt($to) || $from->diffInDays($to) > 90) {
            return back()->withErrors(['from_date' => 'Khoảng ngày cần theo thứ tự và không quá 90 ngày.'])->withInput();
        }

        $page = (int) ($filters['page'] ?? 1);
        $tickets = [];
        $error = null;
        $hasNext = false;
        $baseQuery = [];

        if (!$tmsTokens->configured()) {
            $error = 'Chưa cấu hình tài khoản OAuth hoặc token VeXeRe TMS trên máy chủ.';
        } else {
            try {
                $sources = array_merge([[200, 210]], array_map(
                    static fn (int $id) => [$id],
                    [220, 230, 310, 320, 330, 340, 350, 360, 370, 380, 410, 420, 500, 700, 800, 900]
                ));
                $baseQuery = [
                    'page' => $page,
                    'num_of_row' => 100,
                    'status' => -3,
                    'type' => '2,3,4',
                    'is_bms_confirmed' => 0,
                    'has_sold_date' => 0,
                    'company_id' => config('services.vexere_tms.company_id'),
                    'customer_status' => 0,
                    'sort' => 'asc',
                    'sort_by' => 'created_date',
                    'source_filter' => json_encode(array_map(
                        static fn (array $ids) => ['ticket_source' => count($ids) === 1 ? $ids[0] : $ids],
                        $sources
                    ), JSON_THROW_ON_ERROR),
                    'condition' => 'created_date',
                    'group_conditions' => 'BookingCode,TripId',
                    'from_date' => $fromDate,
                    'to_date' => $toDate,
                ];
                $fetch = fn (string $token) => Http::acceptJson()
                    ->withToken($token)
                    ->withHeaders(['origin-request-product' => 'tms'])
                    ->connectTimeout(5)
                    ->timeout(15)
                    ->get(config('services.vexere_tms.ticket_url'), $baseQuery);
                $response = $fetch($tmsTokens->token());
                if ($response->status() === 401 && $tmsTokens->canRenew()) {
                    $tmsTokens->invalidate();
                    $response = $fetch($tmsTokens->refresh());
                }

                if (!$response->successful()) {
                    $error = match (true) {
                        $response->status() === 403 && $tmsTokens->usingWebsiteOAuth()
                            => 'Token OAuth của website không có quyền TMS. Cần refresh token của tài khoản BMS/TMS để xem vé.',
                        in_array($response->status(), [401, 403], true)
                            => 'Token VeXeRe không hợp lệ hoặc không có quyền xem vé. Vui lòng kiểm tra tài khoản TMS.',
                        default => 'Chưa lấy được danh sách vé từ VeXeRe. Vui lòng thử lại sau.',
                    };
                } elseif (!is_array($response->json('data.booking'))) {
                    $error = 'Dữ liệu vé VeXeRe trả về không đúng định dạng dự kiến.';
                } else {
                    // Only expose the two fields confirmed by the TMS API, never the raw payload.
                    foreach ($response->json('data.booking') as $item) {
                        if (!is_array($item)) continue;
                        $code = $item['code'] ?? null;
                        $bookingCode = $item['booking_code'] ?? null;
                        if (!is_string($code) || !is_string($bookingCode)) continue;
                        $tickets[] = ['code' => $code, 'booking_code' => $bookingCode];
                    }
                    $hasNext = count($response->json('data.booking')) >= 100;
                }
            } catch (RuntimeException $exception) {
                $error = 'Không lấy được token VeXeRe. Vui lòng kiểm tra cấu hình xác thực trên máy chủ.';
            } catch (Throwable $exception) {
                report($exception);
                $error = 'Không kết nối được với VeXeRe. Vui lòng thử lại sau.';
            }
        }

        $selected = collect($tickets)->firstWhere('code', $filters['selected'] ?? '');
        $details = [];
        $detailError = null;
        if ($selected && !$error) {
            try {
                $details = $bookingDetails->lookup($selected['booking_code'], $baseQuery, $tmsTokens);
                if (!$details) {
                    $detailError = 'Chưa tìm thấy chi tiết cho mã đặt chỗ này trên VeXeRe.';
                }
            } catch (Throwable) {
                $detailError = 'Không tải được thông tin chi tiết vé. Vui lòng thử chọn lại sau.';
            }
        }

        return response()->view('admin.vexere-tickets.index', compact(
            'tickets', 'selected', 'details', 'detailError', 'fromDate', 'toDate', 'page', 'hasNext', 'error'
        ))->header('Cache-Control', 'private, no-store');
    }
}
