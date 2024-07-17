<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class EventGuest extends Model
{
    use HasFactory, Notifiable;
    protected $fillable = ['first_name','last_name', 'phone','type', 'email','is_vip', 'id_passport_no', 'ulid', 'event_id','file_path','via_fileupload','consent'];

    public function payments(){
        return $this->hasMany(Payment::class, 'guest_id');
    }
    public function event(){
        return $this->belongsTo(Event::class, 'event_id');
    }
}
