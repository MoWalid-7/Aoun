<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

class DonationRequest extends DonationCase
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'donation_cases';

    /**
     * Alias for donations to match request terminology.
     */
    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class, 'donation_case_id');
    }
}
