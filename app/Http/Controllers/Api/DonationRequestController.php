<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DonationRequest;
use App\Models\AssistanceRequest;
use App\Http\Resources\Api\DonationRequestResource;
use App\Services\DonationRequestFilter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Exception;

class DonationRequestController extends Controller
{
    protected DonationRequestFilter $filter;

    public function __construct(DonationRequestFilter $filter)
    {
        $this->filter = $filter;
    }

    /**
     * Display a listing of donation requests.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $cases = $this->filter->apply($request)->paginate(10);

        return DonationRequestResource::collection($cases)->response();
    }

    /**
     * Display the specified donation request.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        $case = DonationRequest::with(['foundation', 'donations'])->findOrFail($id);

        return response()->json([
            'status' => 'success',
            'data' => new DonationRequestResource($case)
        ]);
    }

    /**
     * Store a new public donation request (Case).
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $foundation = $request->user()->foundation;

        if (!$foundation) {
            return response()->json([
                'status' => 'error',
                'message' => 'Only foundations can create donation requests.'
            ], 403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'target_amount' => 'required|numeric|min:1',
            'category' => 'required|in:medical,social,education,other',
            'urgency' => 'required|in:Low,Medium,High',
            'location' => 'required|string',
            'image' => 'nullable|image|max:5120',
        ]);

        $imagePath = 'cases/default.jpg';
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('cases', 'public');
        }

        $donationRequest = DonationRequest::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'target_amount' => $validated['target_amount'],
            'donated_amount' => 0,
            'remaining_amount' => $validated['target_amount'],
            'status' => 'Active',
            'category' => $validated['category'],
            'urgency' => $validated['urgency'],
            'location' => $validated['location'],
            'image_path' => $imagePath,
            'foundation_id' => $foundation->id,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Donation request created successfully.',
            'data' => new DonationRequestResource($donationRequest->load('foundation'))
        ], 201);
    }

    /**
     * Publish an existing internal AssistanceRequest to a public DonationRequest.
     *
     * @param Request $request
     * @param int $assistanceId
     * @return JsonResponse
     */
    public function publish(Request $request, int $assistanceId): JsonResponse
    {
        if ($request->user()->role !== 'admin' && $request->user()->role !== 'foundation_admin') {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized.'], 403);
        }

        $assistance = AssistanceRequest::findOrFail($assistanceId);

        if ($assistance->status !== 'Pending') {
            return response()->json(['status' => 'error', 'message' => 'Only pending requests can be published.'], 400);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'target_amount' => 'required|numeric|min:1',
            'category' => 'required|in:medical,social,education,other',
            'urgency' => 'required|in:Low,Medium,High',
        ]);

        $donationRequest = DonationRequest::create([
            'title' => $validated['title'],
            'description' => $assistance->details,
            'target_amount' => $validated['target_amount'],
            'donated_amount' => 0,
            'remaining_amount' => $validated['target_amount'],
            'status' => 'Active',
            'category' => $validated['category'],
            'urgency' => $validated['urgency'],
            'location' => $assistance->foundation->location,
            'image_path' => !empty($assistance->file_paths) ? $assistance->file_paths[0] : 'cases/default.jpg',
            'foundation_id' => $assistance->foundation_id,
        ]);

        $assistance->update(['status' => 'Approved']);

        return response()->json([
            'status' => 'success',
            'message' => 'Assistance request published as a donation request.',
            'data' => new DonationRequestResource($donationRequest->load('foundation'))
        ], 201);
    }
}
