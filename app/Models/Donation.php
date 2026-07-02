<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'donation_case_id', 'amount', 'value', 'transaction_id', 'status'])]
class Donation extends Model
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function donationCase(): BelongsTo
    {
        return $this->belongsTo(DonationCase::class);
    }
}
