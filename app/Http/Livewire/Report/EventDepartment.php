<?php

namespace App\Http\Livewire\Report;

use App\Models\Department;
use App\Models\Event;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class EventDepartment extends Component
{
    public $selectedYear;
    public function render()
    {
        $departmentEvents = DB::table('user_department')
            ->join('users', 'user_department.user_id', '=', 'users.id')
            ->join('events', 'users.id', '=', 'events.created_by')
            ->join('departments', 'user_department.department_id', '=', 'departments.id')
            ->select('departments.dept_abbr', DB::raw('COUNT(events.id) as event_count'))
            ->groupBy('departments.dept_abbr')
            ->orderByDesc('event_count')
            ->limit(10)
            ->get();

        $labels = $departmentEvents->pluck('dept_abbr');
        $data = $departmentEvents->pluck('event_count');

        return view('livewire.report.event-department', [
            'labels' => $labels,
            'data' => $data,
        ]);
    }
    public function updatedSelectedYear()
    {
        $this->emit('filterUpdated', ['selectedYear' => $this->selectedYear]);
    }
}
