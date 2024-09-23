<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailChecker extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function approvalLevel()
    {
        return $this->belongsTo(ApprovalLevel::class);
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
