<?php

namespace App\Http\Livewire\TemplateUpload;

use App\Models\Event;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\TemplateType;
use App\Models\TemplateUpload;

class Create extends Component
{
    use WithFileUploads;

    public $templateTypeId;
    public $templateTypes;
    public $name;
    public $description;
    public $file;
    public $eventId;
    public $events;


    public function mount()
    {
        /*if (!auth()->user()->hasRole('Admin') && !auth()->user()->hasRole('EventsAdmin')) {
                    return redirect('dashboard');
                }*/
    }

    public function clearFile()
    {
        $this->reset('file');
    }

    public function updatedTemplateTypeId()
    {
        $templateType = TemplateType::find($this->templateTypeId);

        if ($templateType) {
            $this->name = $templateType->name;
            $this->description = $templateType->description;

            // If the selected template type is "Guest List", fetch and set events
            if ($templateType->name === 'Guest List') {
                $this->events = Event::all(); // Fetch all events
            }
        }
    }

    public function downloadTemplate()
    {
        $filePath = base_path('public/guest_list.xlsx');

        if (file_exists($filePath)) {
            return response()->download($filePath, 'guest_list.xlsx');
        } else {
            abort(404, 'File not found');
        }
    }


//    public function submit()
//    {
//        $validatedData = $this->validate([
//            'templateTypeId' => 'required|exists:template_types,id',
//            'file' => $this->getFileValidationRule(),
//            'eventId' => $this->templateTypeId ==
//            TemplateType::where('name', 'Guest List')->first()->id ? 'required|exists:events,id' : '',
//        ]);
//
//        $templateType = TemplateType::find($validatedData['templateTypeId']);
//
//        if ($templateType) {
//            $templateUpload = new TemplateUpload([
//                'name' => $templateType->name,
//                'description' => $templateType->description,
//                'file_path' => $this->storeFile($validatedData['file']),
//                'created_by' => auth()->user()->id,
//            ]);
//
//            // If the selected template type is "Guest List", associate the event
//            if ($templateType->name === 'Guest List') {
//                $event = Event::find($validatedData['eventId']);
//                $event->templateUploads()->save($templateUpload);
//            } else {
//                $templateType->templateUploads()->save($templateUpload);
//            }
//            $message = 'Document Uploaded Successfully ';
//            $alert_class = 'alert-success';
//        } else {
//            $message = 'Document could not be uploaded';
//            $alert_class = 'alert-danger';
//        }
//
//        session()->flash('message', $message);
//        session()->flash('alert-class', $alert_class);
//
//        return redirect('template-upload');
//    }
    public function submit()
    {
        $validatedData = $this->validate([
            'templateTypeId' => 'required|exists:template_types,id',
            'file' => $this->getFileValidationRule(),
            'eventId' => $this->templateTypeId == TemplateType::where('name', 'Guest List')->first()->id ? 'required|exists:events,id' : '',
        ]);

        $templateType = TemplateType::find($validatedData['templateTypeId']);

        if ($templateType) {
            $templateUpload = new TemplateUpload([
                'name' => $templateType->name,
                'description' => $templateType->description,
                'file_path' => $this->storeFile($validatedData['file']),
                'created_by' => auth()->user()->id,
            ]);

            // Set the template_type_id based on the selected template type
            $templateUpload->template_type_id = $templateType->id;

            // If the selected template type is "Guest List", associate the event
            if ($templateType->name === 'Guest List') {
                $event = Event::find($validatedData['eventId']);
                $event->templateUploads()->save($templateUpload);
            } else {
                $templateType->templateUploads()->save($templateUpload);
            }

            $message = 'Document Uploaded Successfully ';
            $alert_class = 'alert-success';
        } else {
            $message = 'Document could not be uploaded';
            $alert_class = 'alert-danger';
        }

        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);

        return redirect('template-upload');
    }


    private function getFileValidationRule()
    {
        // Determine the accepted file types based on templateTypeId
        $templateType = TemplateType::find($this->templateTypeId);

        if ($templateType && $templateType->name === 'Guest List') {
            // Only allow Excel files for the Guest List
            return 'required|file|mimes:xlsx';
        } else {
            // Allow PDF files for other template types
            return 'required|file|mimes:pdf';
        }
    }


    private function storeFile($file)
    {
        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $extension = $file->getClientOriginalExtension();

        $fileName = $originalName . '.' . $extension;

        $path = $file->storeAs('template_uploads', $fileName);

        return $path;
    }


    public function render()
    {
        $this->templateTypes = TemplateType::where('active',1)->get();
        $template_uploads = Create::getAllTemplateUploads();
        return view('livewire.template-upload.create', compact('template_uploads'));
    }

    public static function getAllTemplateUploads()
    {
        $activetemplate_uploads = TemplateUpload::where( 'active','=',1)->count();
        $inactivetemplate_uploads = TemplateUpload::where( 'active','=',0)->count();
        $template_uploads['Active_Template_Uploads'] = $activetemplate_uploads;
        $template_uploads['Inactive_Template_Uploads'] = $inactivetemplate_uploads;

        return json_encode($template_uploads);
    }
}
