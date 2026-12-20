<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\VexereTmsTokenService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminVexereTicketTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config()->set('services.vexere_tms.username', null);
        config()->set('services.vexere_tms.password', null);
    }

    public function test_only_admin_can_view_ticket_list(): void
    {
        $this->get(route('admin.vexere-tickets.index'))
            ->assertRedirect(route('admin.login'));

        $this->actingAs(User::factory()->create())
            ->get(route('admin.vexere-tickets.index'))
            ->assertForbidden();
    }

    public function test_admin_sees_merged_ticket_table_from_two_api_requests(): void
    {
        $admin = User::factory()->create();
        Role::create(['name' => 'admin']);
        $admin->assignRole('admin');
        config()->set('services.vexere_tms.token', 'test-only-token');
        config()->set('services.vexere_tms.company_id', 32151);
        config()->set('services.vexere_tms.detail_company_id', 39221);

        Http::preventStrayRequests();
        Http::fake([
            'vctrip.vexere.com/daterange*' => Http::response([
                'data' => ['booking' => [
                    ['code' => 'AE3310', 'booking_code' => 'LU31C18'],
                    ['code' => 'O620Q8', 'booking_code' => '2E2CGHU'],
                ]],
            ]),
            'api.vexere.com/v1/booking/bylistbookingcode*' => Http::response([
                'data' => [[
                    'code' => 'LU31C18',
                    'trip_date' => '22-12-2026 05:00',
                    'from' => 'TP. Hồ Chí Minh',
                    'to' => 'Cam Ranh',
                    'customer' => ['name' => 'Khách thử', 'phone' => '0900000000', 'id_number' => 'DO_NOT_SHOW'],
                    'ticket' => ['code' => 'AE3310', 'detail_info' => [
                        ['seat' => 'A01|1|1|1', 'customer_name' => 'Khách thử', 'fare' => 500000],
                    ]],
                    'final_price' => 500000,
                ]],
            ]),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.vexere-tickets.index', [
                'from_date' => '15-12-2026',
                'to_date' => '31-12-2026',
            ]))
            ->assertOk()
            ->assertSee('AE3310')
            ->assertSee('LU31C18')
            ->assertSee('O620Q8')
            ->assertSee('Khách thử')
            ->assertSee('A01')
            ->assertDontSee('DO_NOT_SHOW')
            ->assertDontSee('test-only-token');

        Http::assertSentCount(2);
        Http::assertSent(fn ($request) =>
            $request->hasHeader('Authorization', 'Bearer test-only-token')
            && $request['company_id'] == 32151
            && $request['num_of_row'] == 10
            && $request['from_date'] === '15-12-2026'
            && $request['to_date'] === '31-12-2026'
            && $request['group_conditions'] === 'BookingCode,TripId'
        );
        Http::assertSent(fn ($request) =>
            str_contains($request->url(), '/v1/booking/bylistbookingcode')
            && $request['list_booking_code[0]'] === 'LU31C18'
            && $request['list_booking_code[1]'] === '2E2CGHU'
            && $request['company_id'] == 39221
            && $request['is_bms_ticket_report'] == 1
        );
    }

    public function test_ten_tickets_are_enriched_in_one_batched_detail_request(): void
    {
        $admin = User::factory()->create();
        Role::create(['name' => 'admin']);
        $admin->assignRole('admin');
        config()->set('services.vexere_tms.token', 'test-only-token');
        $items = array_map(fn ($i) => [
            'code' => 'T'.str_pad((string) $i, 3, '0', STR_PAD_LEFT),
            'booking_code' => 'B'.str_pad((string) $i, 3, '0', STR_PAD_LEFT),
        ], range(1, 10));
        Http::preventStrayRequests();
        Http::fake([
            'vctrip.vexere.com/daterange*' => Http::response(['data' => ['booking' => $items]]),
            'api.vexere.com/v1/booking/bylistbookingcode*' => Http::response([
                'data' => [['code' => 'B010', 'customer' => ['name' => 'Khách cuối']]],
            ]),
        ]);

        $this->actingAs($admin)->get(route('admin.vexere-tickets.index'))
            ->assertOk()->assertSee('Khách cuối')->assertSee('Trang tiếp');

        Http::assertSentCount(2);
        Http::assertSent(fn ($request) =>
            str_contains($request->url(), '/v1/booking/bylistbookingcode')
            && $request['list_booking_code[0]'] === 'B001'
            && $request['list_booking_code[9]'] === 'B010'
            && $request['num_of_row'] == 10
        );
    }

    public function test_missing_token_does_not_call_tms(): void
    {
        $admin = User::factory()->create();
        Role::create(['name' => 'admin']);
        $admin->assignRole('admin');
        config()->set('services.vexere_tms.token', null);
        config()->set('services.vexere_tms.refresh_token', null);
        config()->set('services.vexere.client_id', null);
        config()->set('services.vexere.client_secret', null);
        Http::fake();

        $this->actingAs($admin)
            ->get(route('admin.vexere-tickets.index'))
            ->assertOk()
            ->assertSee('Chưa cấu hình tài khoản OAuth');

        Http::assertNothingSent();
    }

    public function test_invalid_date_range_never_calls_tms(): void
    {
        $admin = User::factory()->create();
        Role::create(['name' => 'admin']);
        $admin->assignRole('admin');
        config()->set('services.vexere_tms.token', 'test-only-token');
        Http::fake();

        $this->actingAs($admin)
            ->get(route('admin.vexere-tickets.index', [
                'from_date' => '31-12-2026',
                'to_date' => '15-12-2026',
            ]))
            ->assertRedirect()
            ->assertSessionHasErrors('from_date');

        Http::assertNothingSent();
    }

    public function test_admin_refreshes_tms_token_server_side_and_caches_it(): void
    {
        $admin = User::factory()->create();
        Role::create(['name' => 'admin']);
        $admin->assignRole('admin');
        config()->set('app.key', 'base64:'.base64_encode(str_repeat('x', 32)));
        config()->set('services.vexere_tms.token', null);
        config()->set('services.vexere_tms.refresh_token', 'test-refresh-token');

        Http::preventStrayRequests();
        Http::fake([
            'account-service.vexere.com/v1/oauth/token' => Http::response([
                'access_token' => 'test-access-token',
                'refresh_token' => 'test-rotated-refresh-token',
                'expires_in' => 3600,
            ]),
            'vctrip.vexere.com/daterange*' => Http::response([
                'data' => ['booking' => [['code' => 'AE3310', 'booking_code' => 'LU31C18']]],
            ]),
            'api.vexere.com/v1/booking/bylistbookingcode*' => Http::response(['data' => []]),
        ]);

        $this->actingAs($admin)->get(route('admin.vexere-tickets.index'))
            ->assertOk()
            ->assertSee('LU31C18')
            ->assertDontSee('test-access-token')
            ->assertDontSee('test-refresh-token');
        $this->actingAs($admin)->get(route('admin.vexere-tickets.index'))
            ->assertOk();

        Http::assertSentCount(5); // One refresh, two list requests, two batched detail requests.
        Http::assertSent(fn ($request) =>
            str_contains($request->url(), '/v1/oauth/token')
            && $request['grant_type'] === 'refresh_token'
            && $request['refresh_token'] === 'test-refresh-token'
            && $request->hasHeader('origin-request-product', 'bms')
        );
        $this->assertSame('test-access-token', app(VexereTmsTokenService::class)->token());
    }

    public function test_tms_unauthorized_response_renews_access_token_once(): void
    {
        $admin = User::factory()->create();
        Role::create(['name' => 'admin']);
        $admin->assignRole('admin');
        config()->set('app.key', 'base64:'.base64_encode(str_repeat('x', 32)));
        config()->set('services.vexere_tms.token', null);
        config()->set('services.vexere_tms.refresh_token', 'initial-refresh');

        $refreshes = 0;
        $lookups = 0;
        Http::preventStrayRequests();
        Http::fake(function ($request) use (&$refreshes, &$lookups) {
            if (str_contains($request->url(), '/v1/oauth/token')) {
                $refreshes++;
                return Http::response([
                    'access_token' => 'access-'.$refreshes,
                    'refresh_token' => 'refresh-'.$refreshes,
                    'expires_in' => 3600,
                ]);
            }
            if (str_contains($request->url(), '/v1/booking/bylistbookingcode')) {
                return Http::response(['data' => []]);
            }
            $lookups++;
            return $lookups === 1
                ? Http::response([], 401)
                : Http::response(['data' => ['booking' => [['code' => 'AE3310', 'booking_code' => 'LU31C18']]]]);
        });

        $this->actingAs($admin)->get(route('admin.vexere-tickets.index'))
            ->assertOk()->assertSee('LU31C18');

        $this->assertSame(2, $refreshes);
        $this->assertSame(2, $lookups);
        $this->assertSame('access-2', app(VexereTmsTokenService::class)->token());
    }

    public function test_existing_website_oauth_is_used_when_no_tms_token_is_configured(): void
    {
        $admin = User::factory()->create();
        Role::create(['name' => 'admin']);
        $admin->assignRole('admin');
        config()->set('services.vexere_tms.token', null);
        config()->set('services.vexere_tms.refresh_token', null);
        config()->set('services.vexere.client_id', 'website-client');
        config()->set('services.vexere.client_secret', 'website-secret');

        Http::preventStrayRequests();
        Http::fake([
            'account-service.nhaxenhatduong.com/v1/oauth/token' => Http::response([
                'access_token' => 'website-oauth-token',
            ]),
            'vctrip.vexere.com/daterange*' => Http::response([], 403),
        ]);

        $this->actingAs($admin)->get(route('admin.vexere-tickets.index'))
            ->assertOk()
            ->assertSee('Token OAuth của website không có quyền TMS')
            ->assertDontSee('website-oauth-token');

        Http::assertSentCount(2);
        Http::assertSent(fn ($request) =>
            str_contains($request->url(), '/v1/oauth/token')
            && $request['grant_type'] === 'client_credentials'
            && $request['client_id'] === 'website-client'
        );
    }

    public function test_tms_password_login_uses_backend_bms_payload_without_exposing_credentials(): void
    {
        $admin = User::factory()->create();
        Role::create(['name' => 'admin']);
        $admin->assignRole('admin');
        config()->set('app.key', 'base64:'.base64_encode(str_repeat('x', 32)));
        config()->set('services.vexere_tms.token', null);
        config()->set('services.vexere_tms.refresh_token', null);
        config()->set('services.vexere_tms.username', 'private-bms-user');
        config()->set('services.vexere_tms.password', 'private-bms-password');
        config()->set('services.vexere_tms.device_id', str_repeat('a', 32));

        Http::preventStrayRequests();
        Http::fake([
            'account-service.vexere.com/v1/oauth/token' => Http::response([
                'access_token' => 'private-user-token',
                'expires_in' => 3600,
            ]),
            'vctrip.vexere.com/daterange*' => Http::response([
                'data' => ['booking' => [['code' => 'AE3310', 'booking_code' => 'LU31C18']]],
            ]),
            'api.vexere.com/v1/booking/bylistbookingcode*' => Http::response(['data' => []]),
        ]);

        $this->actingAs($admin)->get(route('admin.vexere-tickets.index'))
            ->assertOk()
            ->assertSee('LU31C18')
            ->assertDontSee('private-bms-user')
            ->assertDontSee('private-bms-password')
            ->assertDontSee('private-user-token');

        Http::assertSent(fn ($request) =>
            str_contains($request->url(), '/v1/oauth/token')
            && $request['grant_type'] === 'password'
            && $request['username'] === 'private-bms-user'
            && $request['device']['finger_id'] === str_repeat('a', 32)
            && $request->hasHeader('Origin-Request-Product', 'bms')
        );
        Http::assertSentCount(3);
    }
}
