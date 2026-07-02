<?php

namespace App\Services;

use App\Models\Donation;
use App\Models\DonationRequest;
use App\Models\Donor;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Exception;

class DonationService
{
    /**
     * Process a donation for a specific case.
     *
     * @param int $userId
     * @param int $requestId
     * @param float $amount
     * @param string|null $value
     * @param string|null $transactionId
     * @return Donation
     * @throws Exception
     */
    public function processDonation(int $userId, int $requestId, float $amount, ?string $value = null, ?string $transactionId = null): Donation
    {
        return DB::transaction(function () use ($userId, $requestId, $amount, $value, $transactionId) {
            $request = DonationRequest::lockForUpdate()->findOrFail($requestId);

            if ($request->status === 'Completed') {
                throw new Exception("This donation request is already completed.");
            }

            if ($amount <= 0) {
                throw new Exception("Donation amount must be greater than zero.");
            }

            // Create the donation record
            $donation = Donation::create([
                'user_id' => $userId,
                'donation_case_id' => $requestId,
                'amount' => $amount,
                'value' => $value,
                'transaction_id' => $transactionId ?? 'TXN-' . strtoupper(Str::random(10)),
                'status' => 'Success', // Set by system after processing
            ]);

            // Update request amounts
            $request->donated_amount += $amount;
            $request->remaining_amount = max(0, $request->target_amount - $request->donated_amount);

            if ($request->remaining_amount <= 0) {
                $request->status = 'Completed';
            }

            $request->save();

            return $donation;
        });
    }
}
