<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FacilitatorApproval extends Model
{
    protected $table = 'facilitator_approvers';

    use HasFactory;
//    protected $fillable = [
//        'facilitator_id', 'approver_id', 'active', 'created_at', 'updated_at',
//    ];
    protected $guarded = [
        'id'
    ];

    public function facilitator(): BelongsTo
    {
        return $this->belongsTo(Facilitator::class, 'facilitator_id');
    }
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approver_id');
    }
}
