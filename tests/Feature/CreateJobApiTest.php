<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateJobApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_job(): void
    {
        $user = User::factory()->create(['id' => 1]);

        $payload = [
            'title' => 'API Engineer',
            'company' => 'Acme Corp',
            'location' => 'Remote',
            'type' => 'Full-time',
            'salary' => 150000,
            'description' => 'Work on API platform',
            'is_active' => true,
        ];

        $response = $this->withHeader('Authorization', 'Bearer secret-token-123')
            ->postJson('/api/jobs', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('data.title', 'API Engineer')
            ->assertJsonPath('data.created_by', $user->id);
    }
}


