<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventGuest extends Model
{
    use HasFactory;
    protected $fillable = ['first_name','last_name', 'phone', 'email', 'id_passport_no', 'ulid', 'event_id'];

    public function payments(){
        return $this->hasMany(Payment::class, 'guest_id');
    }
    public function event(){
        return $this->belongsTo(Event::class, 'event_id');
    }
}
