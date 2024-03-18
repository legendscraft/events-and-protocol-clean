<?php

namespace App\Models;

use App\Models\Event;
use App\Models\FacilitatorItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TemporaryEventFacilitatorItem extends Model
{
    use HasFactory;

    protected $table = 'temporary_event_facilitator_items';
    // protected $primaryKey = ['event_id', 'facilitator_item_id'];
    protected $fillable = [
        'event_id',
        'facilitator_item_id',
        'requested_units',
    ];
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function facilitatorItem(): BelongsTo
    {
        return $this->belongsTo(FacilitatorItem::class, 'facilitator_item_id');
    }

    
}
