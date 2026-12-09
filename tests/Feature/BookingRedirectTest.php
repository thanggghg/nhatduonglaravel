<?php

namespace Tests\Feature;

use App\Models\Route as BusRoute;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_route_without_external_booking_url_opens_live_departures_with_date_and_locale(): void
    {
        $route = BusRoute::create([
            'name' => 'TP. Hồ Chí Minh - Cam Ranh',
            'slug' => 'tp-ho-chi-minh-cam-ranh',
            'from_location' => 'TP. Hồ Chí Minh',
            'to_location' => 'Cam Ranh',
            'estimated_time' => '7 giờ',
            'booking_url' => 'https://example.com/book',
            'status' => true,
        ]);

        $response = $this->get(route('booking.redirect', [
            'route_id' => $route->id,
            'source_page' => 'route_detail',
            'lang' => 'vi',
        ]));

        $response->assertRedirect(route('booking.search', [
            'route_id' => $route->id,
            'departDate' => now()->format('d-m-Y'),
            'lang' => 'vi',
        ]));
        $response->assertSessionHasNoErrors();
    }

    public function test_route_detail_booking_links_preserve_the_page_locale(): void
    {
        $route = BusRoute::create([
            'name' => 'TP. Hồ Chí Minh - Cam Ranh',
            'slug' => 'tp-ho-chi-minh-cam-ranh',
            'from_location' => 'TP. Hồ Chí Minh',
            'to_location' => 'Cam Ranh',
            'estimated_time' => '7 giờ',
            'status' => true,
        ]);

        $response = $this->get(route('routes.show', ['slug' => $route->slug, 'lang' => 'ru']));

        $response->assertOk();
        foreach (['route_detail', 'route_detail_bottom'] as $sourcePage) {
            $response->assertSee(route('booking.redirect', [
                'route_id' => $route->id,
                'source_page' => $sourcePage,
                'lang' => 'ru',
            ]));
        }
    }

    public function test_valid_external_booking_url_still_redirects_to_the_provider(): void
    {
        $route = BusRoute::create([
            'name' => 'TP. Hồ Chí Minh - Cam Ranh',
            'slug' => 'tp-ho-chi-minh-cam-ranh',
            'from_location' => 'TP. Hồ Chí Minh',
            'to_location' => 'Cam Ranh',
            'estimated_time' => '7 giờ',
            'booking_url' => 'https://booking.example.org/cam-ranh',
            'status' => true,
        ]);

        $this->get(route('booking.redirect', ['route_id' => $route->id, 'lang' => 'vi']))
            ->assertRedirect('https://booking.example.org/cam-ranh');
    }
}
