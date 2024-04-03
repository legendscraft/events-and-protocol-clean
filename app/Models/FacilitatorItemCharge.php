<?php

namespace App\Models;

use App\Models\EventType;
use App\Models\FacilitatorItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FacilitatorItemCharge extends Model
{
    use HasFactory;
    protected $fillable = [
        'facilitator_item_id',
        'event_type_id',
        'charges',
    ];
    public function facilitator_item(): BelongsTo
    {
        return $this->belongsTo(FacilitatorItem::class,'facilitator_item_id');
    }
    public function eventType(): BelongsTo
    {
        return $this->belongsTo(EventType::class, 'event_type_id');
    }
}
