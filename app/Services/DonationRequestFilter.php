<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class DonationRequestFilter
{
    /**
     * Apply filters to the donation requests query.
     *
     * @param Request $request
     * @param Builder|null $query
     * @return Builder
     */
    public function apply(Request $request, Builder $query = null): Builder
    {
        $query = $query ?? \App\Models\DonationRequest::query();

        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        if ($request->has('urgency')) {
            $query->where('urgency', $request->urgency);
        }

        if ($request->has('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        } else {
            $query->where('status', 'Active');
        }

        return $query;
    }
}
