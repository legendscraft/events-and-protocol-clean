<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;
    protected $fillable = ["ulid", "guest_id", "phone_number", "method", "reference_code", "status", "description", "event_id", "amount", "merchant_request_id"];

    public function guest(){
        return $this->belongsTo(EventGuest::class);
    }
    public function event(){
        return $this->belongsTo(Event::class);
    }
}
