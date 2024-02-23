<?php

namespace App\Http\Livewire\TemplateUpload;

use App\Imports\GuestListImport;
use App\Models\Event;
use App\Models\Guest;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\TemplateType;
use App\Models\TemplateUpload;
use Maatwebsite\Excel\Facades\Excel;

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
//            'eventId' => $this->templateTypeId == TemplateType::where('name', 'Guest List')->first()->id ? 'required|exists:events,id' : '',
//        ]);
//
//        $templateType = TemplateType::find($validatedData['templateTypeId']);
//
//        if (!$templateType) {
//            session()->flash('message', 'Invalid template type');
//            session()->flash('alert-class', 'alert-danger');
//            return redirect('template-upload');
//        }
//
//        $file = $validatedData['file'];
//
//        // Get the file contents as an array
//        $excelData = Excel::toCollection([], $file)->first();
//
//        // Check if the Excel data is not empty
//        if ($excelData->isNotEmpty()) {
//            // Iterate through each row in the Excel data, skipping the header row
//            foreach ($excelData->skip(1) as $row) {
//                // Create a new Guest model instance with data from the current row
//                $guest = new Guest([
//                    'surname' => $row[0],
//                    'other_names' => $row[1],
//                    'id_passport_number' => $row[2],
//                    'phone_number' => $row[3],
//                    'vehicle_no_plate' => $row[4],
//                    'is_vip' => ($row[5] ?? '') == 'YES',
//                    'event_id' => $validatedData['eventId'],
//                ]);
//
//                // Save the Guest model to the database
//                $guest->save();
//            }
//
//
//    }
//
//        // Save the template upload record
//        $templateUpload = new TemplateUpload([
//            'name' => $templateType->name,
//            'description' => $templateType->description,
//            'file_path' => $this->storeFile($file),
//            'created_by' => auth()->user()->id,
//        ]);
//
//        // Set the template_type_id based on the selected template type
//        $templateUpload->template_type_id = $templateType->id;
//
//        // If the selected template type is "Guest List", associate the event
//        if ($templateType->name === 'Guest List') {
//            $event = Event::find($validatedData['eventId']);
//            $event->templateUploads()->save($templateUpload);
//        } else {
//            $templateType->templateUploads()->save($templateUpload);
//        }
//
//        // Show success message
//        session()->flash('message', 'Excel Uploaded Successfully');
//        session()->flash('alert-class', 'alert-success');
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


        if (!$templateType) {
            session()->flash('message', 'Invalid template type');
            session()->flash('alert-class', 'alert-danger');
            return redirect('template-upload');
        }

        $file = $validatedData['file'];

        $fileExtension = $file->getClientOriginalExtension();

        // Save the template upload record
        $templateUpload = new TemplateUpload([
            'name' => $templateType->name,
            'description' => $templateType->description,
            'file_path' => $this->storeFile($file),
            'created_by' => auth()->user()->id,
        ]);

        // Set the template_type_id based on the selected template type
        $templateUpload->template_type_id = $templateType->id;

        if ($templateType->name === 'Guest List' && $fileExtension === 'xlsx') {
            // Process Excel data only for Guest List uploads
            $excelData = Excel::toCollection([], $file)->first();

            if ($excelData->isNotEmpty()) {

                foreach ($excelData->skip(1) as $row) {
                    // Iterate through each row in the Excel data, skipping the header row
                        if (!empty($row[0]) && !empty($row[1]) && !empty($row[2]) && !empty($row[3]) && !empty($row[4])) {
                            // Create a new Guest model instance with data from the current row
                    $guest = new Guest([
                        'surname' => $row[0],
                        'other_names' => $row[1],
                        'id_passport_number' => $row[2],
                        'phone_number' => $row[3],
                        'vehicle_no_plate' => $row[4],
                        'is_vip' =>strtoupper($row[5] ?? '') == 'YES',
                        'event_id' => $validatedData['eventId'],
                    ]);

                    $guest->save();
                }
            }
            }
        }

        // If the selected template type is "Guest List", associate the event
        if ($templateType->name === 'Guest List') {
            $event = Event::find($validatedData['eventId']);
            $event->templateUploads()->save($templateUpload);
        } else {
            $templateType->templateUploads()->save($templateUpload);
        }

        // Show success message
        session()->flash('message', 'Document Uploaded Successfully');
        session()->flash('alert-class', 'alert-success');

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


    private function storeFile()
    {
        $originalName = pathinfo($this->file->getClientOriginalName(), PATHINFO_FILENAME);
        $extension = $this->file->getClientOriginalExtension();
        $fileName = $originalName . '.' . $extension;
        $path = $this->file->storeAs('template_uploads', $fileName);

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
