<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupportContact extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'contact_person',
        'phone_primary',
        'phone_secondary',
        'email',
        'address',
        'area',
        'services_offered',
        'availability',
        'is_verified',
        'is_active',
        'description',
        'website'
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'is_active' => 'boolean',
    ];

    // Scopes for filtering
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeByArea($query, $area)
    {
        return $query->where('area', 'like', '%' . $area . '%');
    }

    // Accessor for formatted phone
    public function getFormattedPhoneAttribute()
    {
        $primary = $this->phone_primary;
        $secondary = $this->phone_secondary;
        
        if ($secondary) {
            return $primary . ' / ' . $secondary;
        }
        return $primary;
    }

    // Get type badge color
    public function getTypeBadgeColorAttribute()
    {
        return match($this->type) {
            'ngo' => 'bg-success',
            'police' => 'bg-primary', 
            'helpline' => 'bg-warning',
            'legal_aid' => 'bg-info',
            'medical' => 'bg-danger',
            default => 'bg-secondary'
        };
    }
}