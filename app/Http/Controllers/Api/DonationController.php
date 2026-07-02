<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\DonationResource;
use App\Services\DonationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Exception;

class DonationController extends Controller
{
    protected DonationService $donationService;

    public function __construct(DonationService $donationService)
    {
        $this->donationService = $donationService;
    }

    /**
     * Store a new donation.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'donation_request_id' => 'required|exists:donation_cases,id',
            'amount' => 'required|numeric|min:1',
            'value' => 'nullable|string|max:255',
            'transaction_id' => 'nullable|string|unique:donations,transaction_id',
        ]);

        try {
            $donation = $this->donationService->processDonation(
                $request->user()->id,
                $request->donation_request_id,
                $request->amount,
                $request->value,
                $request->transaction_id
            );

            return response()->json([
                'status' => 'success',
                'message' => 'Donation processed successfully.',
                'data' => new DonationResource($donation->load(['donationCase', 'user']))
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 400);
        }
    }
}
