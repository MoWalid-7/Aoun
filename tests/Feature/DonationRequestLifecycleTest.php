<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Foundation;
use App\Models\AssistanceRequest;
use App\Models\DonationRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DonationRequestLifecycleTest extends TestCase
{
    use RefreshDatabase;

    public function test_foundation_can_create_donation_request_directly()
    {
        $user = User::factory()->create(['role' => 'foundation_admin']);
        $foundation = Foundation::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->postJson('/api/donation-requests', [
            'title' => 'Test Donation Case',
            'description' => 'Help us build a school.',
            'target_amount' => 5000,
            'category' => 'education',
            'urgency' => 'Medium',
            'location' => 'Sample City'
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('status', 'success');

        $this->assertDatabaseHas('donation_cases', [
            'title' => 'Test Donation Case',
            'foundation_id' => $foundation->id,
            'status' => 'Active'
        ]);
    }

    public function test_admin_can_publish_assistance_request()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $foundation = Foundation::factory()->create();
        $assistance = AssistanceRequest::create([
            'foundation_id' => $foundation->id,
            'details' => 'Original assistance details.',
            'file_paths' => ['reports/test.pdf'], // Required field
            'status' => 'Pending'
        ]);

        $response = $this->actingAs($admin)->postJson("/api/assistance-requests/{$assistance->id}/publish", [
            'title' => 'New Public Case',
            'target_amount' => 1000,
            'category' => 'social',
            'urgency' => 'High'
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('status', 'success');

        $this->assertDatabaseHas('donation_cases', [
            'title' => 'New Public Case',
            'description' => 'Original assistance details.',
            'status' => 'Active'
        ]);

        $this->assertEquals('Approved', $assistance->fresh()->status);
    }
}
