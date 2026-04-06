<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['title', 'description', 'target_amount', 'donated_amount', 'remaining_amount', 'status', 'image_path', 'category', 'urgency', 'location', 'foundation_id'])]
class DonationCase extends Model
{
    use HasFactory;

    public function foundation(): BelongsTo
    {
        return $this->belongsTo(Foundation::class);
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }
}
