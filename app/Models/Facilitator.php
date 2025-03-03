<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Facilitator extends Model
{
    use HasFactory;

    # protected $guarded = ['id'];
    protected $fillable = [
        'ulid',
        'department_id',
        'name',
        'email',
        'description',
        'requires_notification',
        'min_booking_hours',
        'active',
    ];

    public function facilitatorItems()
    {
        return $this->hasMany(FacilitatorItem::class);
    }

    public function facilitatorItemCharge()
    {
        return $this->belongsToMany(FacilitatorItem::class);
    }
    public function facilitatorApprovals()
    {
        return $this->belongsToMany(User::class,'facilitator_approvers', 'facilitator_id', 'approver_id');
    }

    public function eventItems(): HasMany
    {
        return $this->hasMany(EventItem::class);
    }
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function events(): BelongsToMany
    {
        return $this->belongsToMany(Event::class, 'event_facilitators', 'facilitator_id', 'event_id')->withPivot('is_email_sent');
    }
}
