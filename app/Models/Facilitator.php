<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Facilitator extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function facilitatorItems(): BelongsToMany
    {
        return $this->belongsToMany(FacilitatorItem::class, 'facilitator_facilitator_item');
    }

}
