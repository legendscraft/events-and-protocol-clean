<?php

namespace App\Models;

use App\Models\FacilitatorItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Event extends Model
{
    use HasFactory;
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'ulid',
        'title',
        'start',
        'end',
        'purpose',
        'event_department',
        'venue_type',
        'event_category',
        'event_sub_category',
        'no_of_attendees',
        'vip_present',
        'event_type',
        'user_id',
        'venue',
        'approved',
        'has_registration_fees',
        'is_recurring',
        'active',
        'parent_id',
    ];

    public function templateUploads(): HasMany
    {
        return $this->hasMany(TemplateUpload::class);
    }

    public function guests(): HasMany
    {
        return $this->hasMany(Guest::class);
    }

    public function departments(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'event_department');
    }
    public function facilitators(): BelongsTo
    {
        return $this->belongsTo(Facilitator::class);
    }

    public function venues(): BelongsTo
    {
        return $this->belongsTo(Venue::class, 'venue');
    }
    public function eventType(): BelongsTo
    {
        return $this->belongsTo(EventType::class, 'event_type');
    }

    public function facilitatorItems(): BelongsToMany
    {
        return $this->belongsToMany(FacilitatorItem::class, 'temporary_event_facilitator_items', 'event_id', 'facilitator_item_id')
                    ->withPivot('requested_units');
    }
//    public function eventFacilitatorItems()
//    {
//        return $this->belongsToMany(FacilitatorItem::class, 'event_facilitator_items', 'event_id', 'facilitator_item_id')
//                    ->withPivot('requested_units');
//    }
    public function approvalWorkflows(): HasMany
    {
        return $this->hasMany(ApprovalWorkflow::class, 'request_ulid', 'ulid' );
    }

    public function approvers(): HasMany
    {
        return $this->hasMany(Approver::class, 'department_id', 'event_department');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function eventFacilitators(): BelongsToMany
    {
        return $this->belongsToMany(Facilitator::class, 'event_facilitators', 'event_id', 'facilitator_id')
                    ->withTimestamps();
    }

    public function eventCategory(): BelongsTo
    {
        return $this->belongsTo(EventCategory::class);
    }
    public function children(): HasMany
    {
        return $this->hasMany(Event::class, 'parent_id');
    }


}
