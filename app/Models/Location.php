<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Country; 
use App\Models\Department; 

class Location extends Model
{
    protected $primaryKey = 'location_id';
    public $incrementing = false;
    public $timestamps = false;

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class, 'country_id', 'country_id');
    }

    public function departments(): HasMany
    {
        return $this->hasMany(Department::class, 'location_id', 'location_id');
    }
}