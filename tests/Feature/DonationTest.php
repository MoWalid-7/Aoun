<?php

namespace Tests\Feature;

use App\Models\Donor;
use App\Models\DonationRequest;
use App\Models\Foundation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DonationTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function test_donor_can_create_donation()
    {
        $donor = Donor::factory()->create();

        Foundation::factory()->create();
        $request = DonationRequest::factory()->create([
            'target_amount' => 1000,
            'donated_amount' => 0,
            'remaining_amount' => 1000,
            'status' => 'Active'
        ]);

        $response = $this->actingAs($donor)->postJson('/api/donate', [
            'donation_request_id' => $request->id,
            'amount' => 100
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.amount', 100)
            ->assertJsonPath('data.donation_request.id', $request->id)
            ->assertJsonStructure(['data' => ['transaction_id']]);

        $this->assertDatabaseHas('donations', [
            'user_id' => $donor->id,
            'donation_case_id' => $request->id,
            'amount' => 100
        ]);

        $this->assertEquals(100, $request->fresh()->donated_amount);
        $this->assertEquals(900, $request->fresh()->remaining_amount);
    }
}
