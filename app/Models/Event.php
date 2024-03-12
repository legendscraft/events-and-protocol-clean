<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    use HasFactory;
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'uuid',
        'title',
        'purpose',
        'vip_present',
        'start',
        'end',
        'no_of_attendees',
        'hod_approved',
        'event_admin_approved',
        'created_by',
        'facilitator_id',
        'venue',
        'external_venue_details',
    ];
    public function templateUploads(): HasMany
    {
        return $this->hasMany(TemplateUpload::class);
    }

    public function guests(): HasMany
    {
        return $this->hasMany(Guest::class);
    }

    public function departments(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }
}
