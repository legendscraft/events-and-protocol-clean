<?php

namespace App\Http\Livewire\TemplateType;

use App\Models\TemplateType;
use Carbon\Carbon;
use Livewire\Component;

class Edit extends Component
{
    public $template_type;
    public $name;
    public $description;
    public $active;

    public function mount($id)
    {
        /*if (!auth()->user()->hasRole('Admin') && !auth()->user()->hasRole('EventsAdmin')) {
            return redirect('dashboard');
        }*/

        $this->template_type = TemplateType::find($id);
        $this->name = $this->template_type->name;
        $this->description = $this->template_type->description;
        $this->active = $this->template_type->active;
    }

    public function update()
    {
        //----------------------Set the Default Time Zone
        date_default_timezone_set(env('DEFAULT_TIME_ZONE'));

        $validatedData = $this->validate([
            'name' => 'required|min:1|max:255',
            'description' => 'max:255|nullable'
        ]);

        if($this->active){
            $validatedData['active'] = 1;
        }else{
            $validatedData['active'] = 0;
        }

        $updateArray = array(
            'name' => $validatedData['name'],
            'description' => $validatedData['description'],
            'created_by' => auth()->user()->id,
            'active' => $validatedData['active'],
            'updated_at' => Carbon::parse(date('Y-m-d h:i:s'))
        );

        $findtemplate_type = TemplateType::where('name',$validatedData['name'])->first();
        if(!is_null($findtemplate_type)){
            unset($updateArray['name']);
        }

        $message = 'Failed to Update Template Type';
        $alert_class = 'alert-danger';
        $template_types = Create::getAllTemplateTypes();

        if(TemplateType::where('id' , $this->template_type->id)->update($updateArray)){
            $message = 'Template Type Updated Successfully';
            $alert_class = 'alert-success';
        }

        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);
        return back()->with($template_types);
    }

    public function render()
    {
        $template_types = Create::getAllTemplateTypes();
        return view('livewire.template-type.edit', compact('template_types'));
    }
}
