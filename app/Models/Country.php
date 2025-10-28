<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Region; 
use App\Models\Location; 

class Country extends Model
{
    protected $primaryKey = 'country_id';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class, 'region_id', 'region_id');
    }

    public function locations(): HasMany
    {
        return $this->hasMany(Location::class, 'country_id', 'country_id');
    }
}