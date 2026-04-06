<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;

class Donor extends User
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'users';

    /**
     * Perform any actions required after the model boots.
     *
     * @return void
     */
    protected static function booted()
    {
        static::addGlobalScope('donor', function (Builder $builder) {
            $builder->where('role', 'donor');
        });

        static::creating(function ($model) {
            $model->role = 'donor';
        });
    }

    /**
     * Alias for donations to match donor terminology.
     */
    public function donationRequests()
    {
        return $this->hasMany(Donation::class, 'user_id');
    }
}
