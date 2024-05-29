<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class EventSubCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'ulid',
        'name',
        'event_category_id',
        'description',
        'active',
    ];

    public function eventCategories(): BelongsToMany
    {
        return $this->belongsToMany(EventCategory::class);
    }

}
