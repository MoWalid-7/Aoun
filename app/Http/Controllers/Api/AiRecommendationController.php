<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Donor;
use App\Models\DonationRequest;
use App\Http\Resources\Api\DonationRequestResource;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Exception;

class AiRecommendationController extends Controller
{
    protected AiService $aiService;

    public function __construct(AiService $aiService)
    {
        $this->aiService = $aiService;
    }

    /**
     * Get AI-powered recommendations for a donor.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function recommend(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'max_results' => 'sometimes|integer|min:1|max:10'
        ]);

        $donor = Donor::find($request->user()->id);

        if (!$donor) {
            return response()->json([
                'status' => 'error',
                'message' => 'User is not a donor'
            ], 403);
        }

        $cases = DonationRequest::where('status', 'Active')->get();

        if ($cases->isEmpty()) {
            return response()->json([
                'status' => 'success',
                'recommendations' => [],
                'debug_info' => 'No cases found with status Active in database. Please add cases.'
            ]);
        }

        try {
            $recommendedCases = $this->aiService->getRecommendations(
                $donor,
                $cases,
                $validated['max_results'] ?? 5
            );

            return response()->json([
                'status' => 'success',
                'recommendations' => DonationRequestResource::collection($recommendedCases),
                'debug_info' => 'AI Recommendations generated. Number of matching cases: ' . $recommendedCases->count()
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'AI recommendation failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Fallback/Heuristic recommendations based on matching attributes.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function recommendations_Ai(Request $request): JsonResponse
    {
        $donor = Donor::find($request->user()->id);

        if (!$donor) {
            return response()->json([
                'status' => 'error',
                'message' => 'Donor not found'
            ], 404);
        }

        $cases = DonationRequest::with(['foundation', 'donations'])
            ->where('status', 'Active')
            ->where(function ($query) use ($donor) {
                $query->where('location', 'like', "%{$donor->location}%")
                    ->orWhere('category', $donor->preferred_donation);
            })->get();

        $recommendations = $cases->map(function ($case) use ($donor) {
            $matchPercentage = 0;

            if ($case->location === $donor->location) {
                $matchPercentage += rand(60, 80);
            } elseif (stripos($case->location, $donor->location) !== false) {
                $matchPercentage += rand(30, 50);
            }

            if ($case->category === $donor->preferred_donation) {
                $matchPercentage += rand(50, 70);
            }

            $matchPercentage = min($matchPercentage, 100);

            $totalDonated = $case->donations->sum('amount');
            $remainingAmount = $case->target_amount - $totalDonated;
            $percentageCompleted = $case->target_amount > 0
                ? round(($totalDonated / $case->target_amount) * 100)
                : 0;

            return [
                'id' => $case->id,
                'title' => $case->title,
                'description' => $case->description,
                'category' => $case->category,
                'target_amount' => $case->target_amount,
                'image_path' => $case->image_path,
                'location' => $case->location,
                'match_percentage' => $matchPercentage,
                'stats' => [
                    'total_donated' => $totalDonated,
                    'remaining_amount' => $remainingAmount,
                    'percentage_completed' => $percentageCompleted
                ],
                'foundation' => $case->foundation ? [
                    'id' => $case->foundation->id,
                    'foundation_name' => $case->foundation->foundation_name
                ] : null
            ];
        })->sortByDesc('match_percentage')->values();

        return response()->json([
            'status' => 'success',
            'recommendations' => $recommendations
        ]);
    }
}
