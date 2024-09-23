<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FacilitatorApproval extends Model
{
    protected $table = 'facilitator_approvers';

    use HasFactory;
    protected $fillable = [
        'facilitator_id', 'approver_id', 'active', 'created_at', 'updated_at',
    ];

    public function facilitators(){
        return $this->belongsTo(Venue::class);
    }
    public function users()
    {
        return $this->belongsTo(User::class);
    }
}
