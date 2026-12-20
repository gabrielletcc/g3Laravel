<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Assets use https behind a proxy (Render, ngrok).
class ProxyTest extends TestCase
{
    use RefreshDatabase;

    public function test_pages_behind_an_https_tunnel_link_their_assets_over_https(): void
    {
        $this->withHeaders([
            'X-Forwarded-Proto' => 'https',
            'X-Forwarded-Host' => 'abcd-1234.ngrok-free.app',
            'X-Forwarded-Port' => '443',
        ])->get('/')
            ->assertOk()
            ->assertSee('https://abcd-1234.ngrok-free.app/css/customer.css', false);
    }
}
