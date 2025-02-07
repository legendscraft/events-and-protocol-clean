<?php

namespace App\Http\Livewire\Facilitator;

use App\Models\ApprovalLevel;
use App\Models\Department;
use App\Models\Approver;
use App\Models\FacilitatorApproval;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Livewire\Component;
use App\Models\Facilitator;
use Symfony\Component\Uid\Ulid;

class Create extends Component
{
    public $name;
    public $description;
    public $active;
    public $department_id;
    public $departments;
    public $requires_notification;
    public $min_booking_hours;
    public $email;
    public $approver_ids = [];

    public function mount()
    {
        $this->departments = Department::all();
        $this->approvers = User::query()->where('active', 1)->whereHas('roles', fn(Builder $query) => $query->whereNot('name', 'BasicUser'))->get();
    }

    /**
     * @throws \Exception
     */
    public function submit()
    {
        $validatedData = $this->validate([
            'name' => 'required|min:1|max:255',
            'department_id' => 'required',
            'description' => 'max:255|nullable',
            'requires_notification' => 'nullable',
            'min_booking_hours' => 'required|integer|min:0|max:72',
            'email' => 'nullable',
            'active' => 'required',
            'approver_ids' => 'required|array|min:1',  // Validate that at least one approver is selected
        ]);

        $validatedData['ulid'] = Ulid::generate();

        // Create the facilitator
        $facilitator = Facilitator::create($validatedData);
        // get or create approver
        $approvers = [];

        $approvalLevelId = ApprovalLevel::where('slug', 'facilitator-approval')->value('id');

        if (!$approvalLevelId) {
            return response()->json(["error" => true, "message" => "Error: Campus is a required field"]);
        }
        foreach ($validatedData['approver_ids'] as $user_id) {
            // Ensure the user exists before proceeding
            if (!\App\Models\User::where('id', $user_id)->exists()) {
                return response()->json(["error" => true, "message" => "Error: Campus is a required field"]);
            }

            $approver = Approver::firstOrCreate(
                [
                    'approval_level_id' => $approvalLevelId,
                    'user_id' => $user_id,
                    'department_id' => $validatedData['department_id'],
                ],
                [
                    'ulid' => Str::ulid(),
                    'active' => 1,
                    'can_approve_own_requests' => 1,
                ]
            );

            $approvers[] = $approver;
        }

        foreach ($approvers as $approver) {
            FacilitatorApproval::create([
                'facilitator_id' => $facilitator->id,
                'approver_id' => $approver->user_id, // Ensure correct foreign key reference
                'active' => 1,
            ]);
        }

        $message = 'Failed to Create facilitator';
        $alert_class = 'alert-danger';

        if ($facilitator) {
            $message = 'Facilitator Created Successfully';
            $alert_class = 'alert-success';
        }

        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);

        return redirect('facilitator');
    }

    public function updatedDepartmentId($value)
    {
        $department = Department::find($value);
        if ($department) {
            $this->name = $department->dept_abbr . ' ';
        } else {
            $this->name = '';
        }
    }

    public function render()
    {
        $facilitators = Create::getAllFacilitators();
        $this->departments = Department::all()->where('active', '=', 1);
        return view('livewire.facilitator.create', compact('facilitators'));
    }

    public static function getAllFacilitators()
    {
        $activeFacilitators = Facilitator::where('active', '=', 1)->count();
        $inactiveFacilitators = Facilitator::where('active', '=', 0)->count();
        $facilitators['Active_Facilitators'] = $activeFacilitators;
        $facilitators['Inactive_Facilitators'] = $inactiveFacilitators;

        return json_encode($facilitators);
    }
}

