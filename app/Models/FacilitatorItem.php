<?php

namespace App\Models;

use App\Models\FacilitatorItemCharge;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FacilitatorItem extends Model
{
    use HasFactory;
    protected $fillable = [
        'ulid',
        'facilitator_id',
        'name',
        'description',
        'is_sharable',
        // 'charges',
    ];

    public function facilitator()
    {
        return $this->belongsTo('App\Models\Facilitator', "facilitator_id", "id");
    }

    public function user()
    {
        return $this->belongsTo('App\Models\User', "created_by", "id");
    }
    public function facilitatorItemCharges()
    {
        return $this->hasMany(FacilitatorItemCharge::class, 'facilitator_item_id', 'id');
    }
}
