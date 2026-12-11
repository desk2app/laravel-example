<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\OrderNotifier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// End-to-end against your desk2app project (real HTTP calls). Run: php artisan test --filter=Desk2App
class Desk2AppTest extends TestCase
{
    use RefreshDatabase;

    public function test_pairing_notification_and_approval(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson('/desk2app/pair')->assertOk()->assertJsonStructure(['code', 'url', 'expiresAt']);
        $this->actingAs($user)->postJson('/quotes/Q-2041/send')->assertOk()->assertJsonStructure(['approvalId']);
        app(OrderNotifier::class)->newOrder((object) ['id' => 1042, 'owner_id' => $user->id, 'total' => '1,250', 'customer' => 'Acme BV']);
    }

    public function test_pairing_requires_login(): void
    {
        $this->postJson('/desk2app/pair')->assertUnauthorized();
    }
}
