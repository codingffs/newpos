<?php

namespace Tests\Feature;

use App\User;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SmokeTest extends TestCase
{
    public function test_public_pages_load_successfully(): void
    {
        $this->get('/')->assertStatus(200);
        $this->get('/login')->assertStatus(200);
        $this->get('/business/register')->assertStatus(200);
    }

    public function test_authenticated_pos_and_essentials_routes_render(): void
    {
        $user = User::where('username', 'admin')->first()
            ?? User::where('status', 'active')->first();
        $this->assertNotNull($user, 'Expected an active user in pos database for smoke testing.');

        $routes = [
            '/home',
            '/products',
            '/sells',
            '/pos/create',
            '/contacts?type=customer',
            '/reports/profit-loss',
            '/reports/expense-report',
            '/reports/trending-products',
            '/backup',
            '/business/settings',
            '/essentials/dashboard',
            '/essentials/todo',
            '/hrm/dashboard',
            '/hrm/leave',
            '/hrm/attendance',
        ];

        $this->actingAs($user);

        foreach ($routes as $uri) {
            $response = $this->get($uri);
            $this->assertSame(
                200,
                $response->getStatusCode(),
                "Expected HTTP 200 on {$uri}, got {$response->getStatusCode()} (Location: " . $response->headers->get('Location', 'none') . ')'
            );
        }
    }

    public function test_passport_token_issuance_works_within_transaction(): void
    {
        $user = User::where('username', 'admin')->first()
            ?? User::where('status', 'active')->first();
        $this->assertNotNull($user);

        DB::beginTransaction();
        try {
            $token = $user->createToken('SmokeTest')->accessToken;
            $this->assertIsString($token);
            $this->assertNotEmpty($token);
        } finally {
            DB::rollBack();
        }
    }

    public function test_barcode_and_pdf_generators_instantiate(): void
    {
        $barcodeHtml = \DNS1D::getBarcodeHTML('123456', 'C128');
        $this->assertStringContainsString('<div', $barcodeHtml);

        $mpdf = new \Mpdf\Mpdf(['tempDir' => public_path('uploads/temp')]);
        $this->assertInstanceOf(\Mpdf\Mpdf::class, $mpdf);
    }
}
