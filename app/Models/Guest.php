<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Guest extends Model
{
    use HasFactory;
    protected $fillable = [
        'surname', 'other_names', 'id_passport_number', 'phone_number', 'vehicle_no_plate', 'is_vip', 'event_id', 'template_upload_id'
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
