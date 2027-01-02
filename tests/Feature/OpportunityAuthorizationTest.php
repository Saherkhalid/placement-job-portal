<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OpportunityAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_create_opportunity(): void
    {
        $response = $this->post('/employer/opportunities', []);

        $response->assertRedirect('/login');
    }

    public function test_candidate_cannot_create_opportunity(): void
    {
        $candidate = User::factory()->create([
            'role' => 'candidate',
        ]);

        $response = $this->actingAs($candidate)
            ->post('/employer/opportunities', []);

        $response->assertStatus(403);
    }
}
