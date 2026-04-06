<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\DonationCase;
use App\Models\Foundation;
use App\Services\AiService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AiRecommendationTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_can_get_gemini_powered_recommendations()
    {
        $donor = User::factory()->create([
            'role' => 'donor',
            'preferred_donation' => 'medical',
            'location' => 'Cairo'
        ]);

        Foundation::factory()->create(); // Needed for DonationCase
        $cases = DonationCase::factory()->count(5)->create(['status' => 'Active']);
        $recommendedIds = [$cases[0]->id, $cases[2]->id];

        // Mock Gemini API response
        Http::fake([
            '*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => json_encode($recommendedIds)]
                            ]
                        ]
                    ]
                ]
            ], 200)
        ]);

        $response = $this->actingAs($donor)->postJson('/api/ai/recommend', [
            'donor_id' => $donor->id,
            'max_results' => 2
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonCount(2, 'recommendations');

        $this->assertEquals($recommendedIds[0], $response->json('recommendations.0.id'));
    }

    public function test_it_can_get_heuristic_recommendations()
    {
        $donor = User::factory()->create([
            'role' => 'donor',
            'location' => 'Cairo',
            'preferred_donation' => 'medical'
        ]);

        Foundation::factory()->create();
        // Case matching location
        $matchLocation = DonationCase::factory()->create([
            'location' => 'Cairo',
            'status' => 'Active'
        ]);

        // Case matching category
        $matchCategory = DonationCase::factory()->create([
            'category' => 'medical',
            'status' => 'Active'
        ]);

        $response = $this->actingAs($donor)->getJson("/api/ai/recommendations/{$donor->id}");

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success');

        $recommendationIds = collect($response->json('recommendations'))->pluck('id');
        $this->assertTrue($recommendationIds->contains($matchLocation->id));
        $this->assertTrue($recommendationIds->contains($matchCategory->id));
    }
}
