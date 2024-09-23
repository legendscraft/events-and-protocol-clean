<?php

namespace App\Http\Livewire\TemplateUpload;

use App\Models\Guest;
use App\Models\TemplateType;
use App\Models\TemplateUpload;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\Uid\Ulid;

class Edit extends Component
{
    use WithFileUploads;

    public $templateUpload;
    public $templateTypes;
    public $template_type_id;
    public $file;
    public $name;
    public $active;
    public $userName;
    public $description;





    public function mount($id)
    {
        $this->templateUpload = TemplateUpload::find($id);
        $this->templateTypes = TemplateType::all();
        $this->template_type_id = $this->templateUpload->template_type_id;
        $this->active = $this->templateUpload->active;

        // Fetch name and description from the related templateType
        $templateType = $this->templateUpload->templateType;
        $this->name = $templateType->name;
        $this->description = $templateType->description;

        $this->file = $this->templateUpload->file;

    }


    public function update()
    {
        $rules = [
            'template_type_id' => 'required|exists:template_types,id',
            'name' => 'required|min:1|max:255',
            'description' => 'nullable|max:255',
        ];

        // Conditionally include file validation rule
        if ($this->file) {
            $rules['file'] = $this->getFileValidationRule();
        }

        $validatedData = $this->validate($rules);

        if ($this->active) {
            $validatedData['active'] = 1;
        } else {
            $validatedData['active'] = 0;
        }

        $updateArray = [
            'template_type_id' => $validatedData['template_type_id'],
            'name' => $validatedData['name'],
            'description' => $validatedData['description'],
            'created_by' => auth()->user()->id,
            'active' => $validatedData['active'],
            'updated_at' => Carbon::now(),
        ];

        // Check if a new file has been uploaded
        if ($this->file) {
            // Update the file_path with the original filename
            $updateArray['file_path'] = $this->storeFile($this->file);

            // Process Excel data for Guest List uploads
            $this->processExcelData($this->file);
        }

        $this->templateUpload->update($updateArray);

        session()->flash('message', 'Document Updated Successfully');
        session()->flash('alert-class', 'alert-success');

        // Redirect back to the edit page
        return redirect()->route('template-upload', $this->templateUpload->id);
    }

    private function processExcelData($file)
    {
        $templateType = TemplateType::find($this->template_type_id);

        if ($templateType && $templateType->name === 'Guest List') {
            // Process Excel data only for Guest List uploads
            $excelData = Excel::toCollection([], $file)->first();

            $guestUlid = (string)Ulid::generate();

            if ($excelData->isNotEmpty()) {
                foreach ($excelData->skip(1) as $row) {
                    // Iterate through each row in the Excel data, skipping the header row
                    if (!empty($row[0]) && !empty($row[1]) && !empty($row[2]) && !empty($row[3]) && !empty($row[4])) {
                        // Create a new Guest model instance with data from the current row
                        $guest = new Guest([
                            'ulid' => $guestUlid,
                            'last_name' => $row[0],
                            'first_name' => $row[1],
                            'phone' => $row[2],
                            'email' => $row[3],
                            'is_vip' => strtoupper($row[4] ?? '') == 'YES',
                            'id_passport_no' => $row[5],
                            'type' => $row[6],
                            'event_id' => $this->eventId,
                        ]);

                        $guest->save();
                    }
                }
            }
        }
    }


    private function getFileValidationRule()
    {
        $templateType = TemplateType::find($this->template_type_id);

        if (!$templateType) {
            return '';
        }

        if ($templateType->name === 'Guest List') {
            // Only allow Excel files for the Guest List
            return 'required|nullable|file|mimes:xlsx';
        } else {
            // Allow PDF files for other template types
            return 'required|nullable|file|mimes:pdf';
        }
    }



//    public function clearFile()
//    {
//        // Remove the uploaded file
//        Storage::delete($this->templateUpload->file_path);
//
//        // Clear the file_path in the database
//        $this->templateUpload->update(['file_path' => null]);
//
//        // Clear the file property in the Livewire component
//        $this->file = null;
//
//        session()->flash('alert-class', 'alert-success');
//    }

    public function clearFile()
    {
        // Remove the uploaded file
        Storage::delete($this->templateUpload->file_path);

        // Clear the file_path in the database
        $this->templateUpload->update(['file_path' => null]);

        // Clear the file property in the Livewire component
        $this->file = null;

        try {
            $this->templateUpload->guests()->delete();
        } catch (Exception $e) {
            Log::error($e);
        }


        session()->flash('alert-class', 'alert-success');
    }


    private function storeFile($file)
    {
        // Use the original filename as the stored filename
        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $extension = $file->getClientOriginalExtension();

        $fileName = $originalName . '.' . $extension;

        $path = $file->storeAs('template_uploads', $fileName);

        return $path;
    }


    public function render()
    {
//        $this->templateTypes = TemplateType::where('active',1)->get();
        $templateUploads = Create::getAllTemplateUploads();
        return view('livewire.template-upload.edit',compact('templateUploads'));
    }
}
