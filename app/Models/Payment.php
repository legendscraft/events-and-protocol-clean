<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;
    protected $fillable = ["ulid", "guest_id", "event_id", "amount"];

    public function payment(){
        return $this->belongsTo(EventGuest::class);
    }
}
