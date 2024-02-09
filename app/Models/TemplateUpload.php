<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TemplateUpload extends Model
{
    use HasFactory;

    protected $fillable = [
        'template_type_id',
        'created_by',
        'file_path',
    ];

    public function templateType(): BelongsTo
    {
        return $this->belongsTo(TemplateType::class);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

}


