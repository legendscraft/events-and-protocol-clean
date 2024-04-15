<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Guest extends Model
{
    use HasFactory;

    protected $table = 'event_guests';

    protected $fillable = [
        'event_id', 'ulid', ' comment','last_name', 'first_name', 'phone', 'email', 'is_vip', 'id_passport_no', 'type', 'file_path',
    ];
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
    public function templateUpload(): BelongsTo
    {
        return $this->belongsTo(TemplateUpload::class);
    }



}
