<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class EventCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'ulid',
        'name',
        'description',
        'active',
    ];

//    public function eventSubcategories(): BelongsToMany
//    {
//        return $this->belongsToMany(EventSubCategory::class, 'event_sub_categories', 'event_category_id', 'id');
//    }

}
