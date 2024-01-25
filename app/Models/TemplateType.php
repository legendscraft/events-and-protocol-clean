<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class   TemplateType extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'active',
        'description',
        'created_by',
        'created_at',
        'updated_at',
    ];
    public function templateUploads(): HasMany
    {
        return $this->hasMany(TemplateUpload::class);
    }
}
