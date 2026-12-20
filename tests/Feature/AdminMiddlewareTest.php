<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AdminMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware(['api', 'auth:sanctum', 'admin'])
            ->get('/api/_test-admin', fn () => response()->json(['ok' => true]));
    }

    public function test_halaman_utama_bisa_dibuka(): void
    {
        $res=$this->get('/');
        $res->assertStatus(200);
        $res->assertSee('TopUp Game');
        $res->assertSee('Keranjang Belanja');
    }

    public function test_guest_ditolak_middleware_admin(): void
    {
        $res=$this->getJson('/api/_test-admin');
        $res->assertStatus(401);
    }

    public function test_customer_ditolak_middleware_admin(): void
    {
        $user=User::factory()->create(['role'=>'customer']);

        $res=$this->actingAs($user, 'sanctum')->getJson('/api/_test-admin');
        $res->assertStatus(403);
    }

    public function test_admin_bisa_lewat_middleware_admin(): void
    {
        $admin=User::factory()->create(['role'=>'admin']);

        $res=$this->actingAs($admin, 'sanctum')->getJson('/api/_test-admin');
        $res->assertStatus(200)->assertJson(['ok'=>true]);
    }
}
