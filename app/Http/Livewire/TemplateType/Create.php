<?php

namespace App\Http\Livewire\TemplateType;

use Livewire\Component;
use App\Models\TemplateType;

class Create extends Component
{
    public $name;
    public $description;

    public function mount()
    {
        /*if (!auth()->user()->hasRole('Admin') && !auth()->user()->hasRole('EventsAdmin')) {
            return redirect('dashboard');
        }*/

    }


    public function submit()
    {
        $validatedData = $this->validate([
            'name' => 'required|min:1|max:255',
            'description' => 'max:255|nullable'
        ]);

        $validatedData['created_by'] = auth()->user()->id;

        $message = 'Failed to Create Template Type';
        $alert_class = 'alert-danger';

        if(TemplateType::create($validatedData)){
            $message = 'Template Type Created Successfully';
            $alert_class = 'alert-success';
        }

        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);

        return redirect('template-type');
    }

    public function render()
    {
        $template_types = Create::getAllTemplateTypes();
        return view('livewire.template-type.create', compact('template_types'));
    }
    public static function getAllTemplateTypes()
    {
        $activetemplate_types = TemplateType::where( 'active','=',1)->count();
        $inactivetemplate_types = TemplateType::where( 'active','=',0)->count();
        $template_types['Active_Template_types'] = $activetemplate_types;
        $template_types['Inactive_Template_types'] = $inactivetemplate_types;

        return json_encode($template_types);
    }

}
