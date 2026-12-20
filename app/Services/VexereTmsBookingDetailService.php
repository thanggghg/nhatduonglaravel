<?php

namespace App\Services;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class VexereTmsBookingDetailService
{
    public function lookupMany(array $bookingCodes, array $baseQuery, VexereTmsTokenService $tokens): array
    {
        $bookingCodes = array_slice(array_values(array_unique(array_filter(
            $bookingCodes, static fn ($code) => is_string($code) && $code !== ''
        ))), 0, 10);
        if (!$bookingCodes) {
            return [];
        }

        $query = Arr::except($baseQuery, ['from_date', 'to_date']);
        $query['page'] = 1;
        $query['num_of_row'] = 10;
        $query['company_id'] = config('services.vexere_tms.detail_company_id');
        $query['is_bms_ticket_report'] = 1;
        foreach ($bookingCodes as $index => $code) {
            $query["list_booking_code[$index]"] = $code;
        }

        $fetch = fn (string $token) => Http::acceptJson()
            ->withToken($token)
            ->withHeaders([
                'origin-request-product' => 'tms',
                'Origin' => 'https://banve.vexere.com',
                'Referer' => 'https://banve.vexere.com/',
            ])
            ->connectTimeout(5)
            ->timeout(15)
            ->get(config('services.vexere_tms.detail_url'), $query);

        $response = $fetch($tokens->token());
        if ($response->status() === 401 && $tokens->canRenew()) {
            $tokens->invalidate();
            $response = $fetch($tokens->refresh());
        }

        if (!$response->successful() || !is_array($response->json('data'))) {
            throw new RuntimeException('TMS booking detail is unavailable.');
        }

        $bookings = [];
        foreach ($response->json('data') as $item) {
            if (!is_array($item) || !in_array($item['code'] ?? null, $bookingCodes, true)) {
                continue;
            }
            $customer = is_array($item['customer'] ?? null) ? $item['customer'] : [];
            $vehicle = is_array($item['vehicle'] ?? null) ? $item['vehicle'] : [];
            $pickup = is_array($item['pickup_info_obj'] ?? null) ? $item['pickup_info_obj'] : [];
            $dropoff = is_array($item['drop_off_info_obj'] ?? null) ? $item['drop_off_info_obj'] : [];
            $payment = is_array($item['payment_info_obj'] ?? null) ? $item['payment_info_obj'] : [];
            $detailInfo = data_get($item, 'ticket.detail_info', []);
            $seats = [];
            foreach (is_array($detailInfo) ? $detailInfo : [] as $detail) {
                if (!is_array($detail)) continue;
                $seats[] = [
                    'seat' => explode('|', self::text($detail['seat'] ?? null) ?? '')[0],
                    'name' => self::text($detail['customer_name'] ?? null),
                    'phone' => self::text($detail['customer_phone'] ?? null),
                    'fare' => self::amount($detail['fare'] ?? null),
                    'status' => self::text($detail['status'] ?? null),
                ];
            }

            $bookings[$item['code']][] = [
                'booking_code' => self::text($item['code'] ?? null),
                'ticket_code' => self::text(data_get($item, 'ticket.code')),
                'trip_id' => self::text($item['trip_id'] ?? null),
                'trip_code' => self::text($item['trip_code'] ?? null),
                'trip_name' => self::text($item['trip_name'] ?? null),
                'trip_date' => self::text($item['trip_date'] ?? null),
                'from' => self::text($item['from'] ?? null),
                'to' => self::text($item['to'] ?? null),
                'created_date' => self::text($item['created_date'] ?? null),
                'customer_name' => self::text($customer['name'] ?? null),
                'customer_phone' => self::text($customer['phone'] ?? null),
                'customer_email' => self::text($customer['email'] ?? null),
                'caller_name' => self::text($item['caller_name'] ?? null),
                'caller_number' => self::text($item['caller_number'] ?? null),
                'seat_codes' => array_values(array_filter(array_map(
                    self::text(...), is_array($item['seat_codes'] ?? null) ? $item['seat_codes'] : []
                ))),
                'seats' => $seats,
                'fare' => self::amount($item['fare'] ?? null),
                'total' => self::amount($item['final_price'] ?? null),
                'payment' => self::text($payment['payment_name'] ?? $item['payment_info'] ?? null),
                'status' => self::text($item['status'] ?? null),
                'pickup_name' => self::text($pickup['pickup_name'] ?? null),
                'pickup_address' => self::text($pickup['pickup_address'] ?? null),
                'dropoff_name' => self::text($dropoff['dropoff_name'] ?? null),
                'dropoff_address' => self::text($dropoff['dropoff_address'] ?? null),
                'vehicle_name' => self::text($vehicle['vehicle_name'] ?? null),
                'license_plate' => self::text($vehicle['license_plate'] ?? null),
                'note' => self::text($item['note'] ?? null),
            ];
        }

        return $bookings;
    }

    private static function text(mixed $value): ?string
    {
        return is_scalar($value) && (string) $value !== '' ? (string) $value : null;
    }

    private static function amount(mixed $value): ?int
    {
        return is_numeric($value) ? (int) $value : null;
    }
}
