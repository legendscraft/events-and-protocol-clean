<?php

namespace App\Models;

use App\Models\Venue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class VenueCharge extends Model
{
    use HasFactory;
    protected $fillable = [
        'venue_id',
        'event_type_id',
        'event_owner_id',
        'charges',
        'charge_per_capacity',
        'active',
    ];
    public function venue(): BelongsTo
    {
        return $this->belongsTo(Venue::class);
    }
    public function eventType(): BelongsTo
    {
        return $this->belongsTo(EventType::class, 'event_type_id');
    }

    public function eventOwner(): BelongsTo{
        return $this->belongsTo(EventOwnerType::class, 'event_owner_id');
    }

}
