<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EventRegisterEmail extends Model
{
    use HasFactory, Notifiable;
    protected $fillable = ['ulid','event_id','email', 'verified'];

    public function event(){
        return $this->belongsTo(Event::class, 'event_id');
    }

}
