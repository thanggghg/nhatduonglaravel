<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_payment_policy_shows_only_supported_methods_and_company_details(): void
    {
        $this->get(route('payment.methods', ['lang' => 'vi']))
            ->assertOk()
            ->assertSee('Chính sách thanh toán')
            ->assertSee('VietQR')
            ->assertSee('Đặt chỗ trước, thanh toán sau')
            ->assertSee('CÔNG TY TNHH VẬN TẢI BÌNH MINH BUS')
            ->assertSee('0317425932')
            ->assertDontSee('ZaloPay')
            ->assertDontSee('Visa');
    }

    public function test_shared_footer_links_to_payment_policy(): void
    {
        $this->get(route('routes.index', ['lang' => 'vi']))
            ->assertOk()
            ->assertSee(route('payment.methods', ['lang' => 'vi']))
            ->assertSee('Binhminhbus@gmail.com');
    }
}
