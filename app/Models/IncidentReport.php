<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncidentReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'location',
        'incident_time',
        'incident_type',
        'description',
        'attachment',
        'is_anonymous',
        'flagged',
        'status',
        // ✅ Add AI fields
        'ai_category',
        'ai_severity',
        'ai_sentiment',
        'ai_keywords',
    ];

    protected $casts = [
        'incident_time' => 'datetime',
        'is_anonymous'  => 'boolean',
        'flagged'       => 'boolean',
        'ai_severity'   => 'integer',
        'ai_sentiment'  => 'float',
        'ai_keywords'   => 'array', // ✅ JSON column is treated as array
    ];

    /**
     * Define the relationship to User model
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Helper to display "Anonymous" if user is anonymous
    public function getReporterNameAttribute(): string
    {
        return $this->is_anonymous ? 'Anonymous' : ($this->user->name ?? 'No Name');
    }
}