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
        'description',
        'active',
    ];

    public function eventCategories()
    {
        return $this->belongsToMany(EventCategory::class, 'event_sub_categories', 'event_sub_category_id', 'id');
    }

}
