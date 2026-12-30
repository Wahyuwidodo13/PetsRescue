<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Report extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'animal_type',
        'animal_name',
        'color',
        'condition',
        'location_name',
        'address',
        'city',
        'latitude',
        'longitude',
        'verification_status',
        'handling_status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(ReportPhoto::class);
    }

    public function primaryPhoto()
    {
        return $this->hasOne(ReportPhoto::class)
            ->where('is_primary', true);
    }

    public function getGoogleMapsUrlAttribute(): ?string
    {
        if ($this->latitude === null || $this->longitude === null) {
            return null;
        }

        return 'https://www.google.com/maps?q='
            . $this->latitude . ',' . $this->longitude;
    }
}
