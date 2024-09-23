<?php

namespace App\Http\Livewire\TemplateType;

use Livewire\Component;

class Index extends Component
{

        public function mount()
    {
//        if (!auth()->user()->hasRole('Admin') && !auth()->user()->hasRole('EventsAdmin')) {
//            return redirect('dashboard');
//        }
    }

    public static function getAllTemplateTypes()
    {
        return \App\Models\TemplateType::leftJoin('users', 'users.id', '=', 'template_types.created_by') ->get(['template_types.*','users.other_names']);
    }

    public function render()
    {
        $template_types = $this->getAllTemplateTypes();
        return view('livewire.template-type.index',compact('template_types'));
    }
}
