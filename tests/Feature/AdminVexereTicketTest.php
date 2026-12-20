<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminVexereTicketTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_admin_can_view_ticket_list(): void
    {
        $this->get(route('admin.vexere-tickets.index'))
            ->assertRedirect(route('admin.login'));

        $this->actingAs(User::factory()->create())
            ->get(route('admin.vexere-tickets.index'))
            ->assertForbidden();
    }

    public function test_admin_can_select_ticket_from_tms_response(): void
    {
        $admin = User::factory()->create();
        Role::create(['name' => 'admin']);
        $admin->assignRole('admin');
        config()->set('services.vexere_tms.token', 'test-only-token');
        config()->set('services.vexere_tms.company_id', 32151);

        Http::fake(['vctrip.vexere.com/daterange*' => Http::response([
            'data' => ['booking' => [
                ['code' => 'AE3310', 'booking_code' => 'LU31C18'],
                ['code' => 'O620Q8', 'booking_code' => '2E2CGHU'],
            ]],
        ])]);

        $this->actingAs($admin)
            ->get(route('admin.vexere-tickets.index', [
                'from_date' => '15-12-2026',
                'to_date' => '31-12-2026',
                'selected' => 'AE3310',
            ]))
            ->assertOk()
            ->assertSee('AE3310')
            ->assertSee('LU31C18')
            ->assertSee('O620Q8')
            ->assertDontSee('test-only-token');

        Http::assertSent(fn ($request) =>
            $request->hasHeader('Authorization', 'Bearer test-only-token')
            && $request['company_id'] == 32151
            && $request['from_date'] === '15-12-2026'
            && $request['to_date'] === '31-12-2026'
            && $request['group_conditions'] === 'BookingCode,TripId'
        );
    }

    public function test_missing_token_does_not_call_tms(): void
    {
        $admin = User::factory()->create();
        Role::create(['name' => 'admin']);
        $admin->assignRole('admin');
        config()->set('services.vexere_tms.token', null);
        Http::fake();

        $this->actingAs($admin)
            ->get(route('admin.vexere-tickets.index'))
            ->assertOk()
            ->assertSee('Chưa cấu hình token');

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
}
