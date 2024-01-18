<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Facilitator extends Model
{
    use HasFactory;

    # protected $guarded = ['id'];
    protected $fillable = [
        'name',
        'email',
        'contact_person',
        'description',
        'active',
        'created_by',
        'created_at',
        'updated_at',
    ];

    public function facilitatorItems()
    {
        return $this->hasMany(FacilitatorItem::class);
    }

}
