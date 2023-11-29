<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class FacilitatorItem extends Model
{
    use HasFactory;
    protected $table = 'facilitators_item';
    protected $guarded = ['id'];

    public function facilitators(): BelongsToMany
    {
        return $this->belongsToMany(Facilitator::class, 'facilitator_facilitator_items');
    }

}
