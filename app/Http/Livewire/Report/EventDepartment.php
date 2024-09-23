<?php

namespace App\Http\Livewire\Report;

use App\Models\Department;
use App\Models\Event;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class EventDepartment extends Component
{
    public $selectedYear;

    public $labels;

    public $data;

    protected $listeners = ['filterUpdated' => 'updateSelectedYear', 'refresh' => '$refresh'];

    public function mount()
    {
        $this->selectedYear = now()->year;
    }


    public function loadData($year)
    {
        $departmentEvents = DB::table('user_department')
            ->join('users', 'user_department.user_id', '=', 'users.id')
            ->join('events', 'users.id', '=', 'events.created_by')
            ->join('departments', 'user_department.department_id', '=', 'departments.id')
            ->select('departments.dept_abbr', DB::raw('COUNT(events.id) as event_count'))
            ->groupBy('departments.dept_abbr')
            ->orderByDesc('event_count')
            ->limit(10)
            ->whereYear('events.created_at', $year)
            ->get();

        $labels = $departmentEvents->pluck('dept_abbr');
        $data = $departmentEvents->pluck('event_count');

        $this->labels = $labels;
        $this->data = $data;
    }

    public function render()
    {
        $this->loadData($this->selectedYear);

        return view('livewire.report.event-department', [
            'labels' => $this->labels,
            'data' => $this->data,
        ]);
    }
    public function updateSelectedYear($value)
    {
        $this->selectedYear = intval($value['selectedYear']);
        $this->loadData($this->selectedYear);
        $departmentEvents = DB::table('user_department')
            ->join('users', 'user_department.user_id', '=', 'users.id')
            ->join('events', 'users.id', '=', 'events.created_by')
            ->join('departments', 'user_department.department_id', '=', 'departments.id')
            ->select('departments.dept_abbr', DB::raw('COUNT(events.id) as event_count'))
            ->groupBy('departments.dept_abbr')
            ->orderByDesc('event_count')
            ->limit(10)
            ->whereYear('events.created_at', $this->selectedYear)
            ->get();
        $labels = $departmentEvents->pluck('dept_abbr');
        $data = $departmentEvents->pluck('event_count');
        $this->dispatchBrowserEvent('year-updated',
            ['year' => $this->selectedYear, 'labels' => $labels, 'data' => $data]);
//        $this->emitSelf('refresh');
    }
}
