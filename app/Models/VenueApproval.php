<?php

namespace App\Models;

use App\Models\User;
use App\Models\Venue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class VenueApproval extends Model
{
    protected $table = 'venue_approvers';

    use HasFactory;
    protected $fillable = [
        'venue_id', 'approver_id', 'active', 'created_at', 'updated_at', 'created_by'
    ];

    public function Venue(){
        return $this->belongsTo(Venue::class);
    }
    public function users()
    {
        return $this->belongsTo(User::class);
    }
}
