<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Country;

class Region extends Model
{
    protected $primaryKey = 'region_id';
    public $incrementing = false;
    public $timestamps = false;

    public function countries(): HasMany
    {
        return $this->hasMany(Country::class, 'region_id', 'region_id');
    }
}