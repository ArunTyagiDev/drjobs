<?php

namespace Tests\Unit;

use App\Models\DbJob;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DbJobScopeTest extends TestCase
{
    use RefreshDatabase;

    public function test_filter_and_search_scopes_work(): void
    {
        $user = User::factory()->create();

        DbJob::create([
            'title' => 'Senior PHP Developer',
            'company' => 'Acme Inc',
            'location' => 'Remote',
            'type' => 'Full-time',
            'salary' => 120000,
            'description' => 'Build amazing APIs',
            'is_active' => true,
            'created_by' => $user->id,
        ]);

        DbJob::create([
            'title' => 'Junior PHP Developer',
            'company' => 'Beta LLC',
            'location' => 'NYC',
            'type' => 'Contract',
            'salary' => 60000,
            'description' => 'Assist in building apps',
            'is_active' => false,
            'created_by' => $user->id,
        ]);

        $results = DbJob::query()
            ->filter(['location' => 'Remote', 'min_salary' => 100000, 'is_active' => true])
            ->search('Senior')
            ->get();

        $this->assertCount(1, $results);
        $this->assertSame('Senior PHP Developer', $results->first()->title);
    }
}


