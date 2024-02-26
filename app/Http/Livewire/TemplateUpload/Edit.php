<?php

namespace App\Http\Livewire\TemplateUpload;

use App\Models\TemplateType;
use App\Models\TemplateUpload;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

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

        $validatedData = $this->validate([
            'template_type_id' => 'required|exists:template_types,id',
            'name' => 'required|min:1|max:255',
            'description' => 'nullable|max:255',
            'file' => $this->getFileValidationRule(),
        ]);
//        $rules = [
//            'template_type_id' => 'required|exists:template_types,id',
//            'name' => 'required|min:1|max:255',
//            'description' => 'nullable|max:255',

//        ];
//
//        $validatedData = $this->validate($rules);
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
            'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
        ];

        // Check if a new file has been uploaded
        if (isset($validatedData['file'])) {
            // Update the file_path with the original filename
            $updateArray['file_path'] = $this->storeFile($validatedData['file']);
        }

        $this->templateUpload->update($updateArray);

        session()->flash('message', 'Template Upload Updated Successfully');
        session()->flash('alert-class', 'alert-success');

        // Redirect back to the edit page
        return redirect()->route('edit-template-upload', $this->templateUpload->id);
    }

    private function getFileValidationRule()
    {
        $templateType = TemplateType::find($this->template_type_id);

        if (!$templateType) {
            return '';
        }

        if ($templateType->name === 'Guest List') {
            // Only allow Excel files for the Guest List
            return 'nullable|file|mimes:xlsx';
        } else {
            // Allow PDF files for other template types
            return 'nullable|file|mimes:pdf';
        }
    }



    public function clearFile()
    {
        // Remove the uploaded file
        Storage::delete($this->templateUpload->file_path);

        // Clear the file_path in the database
        $this->templateUpload->update(['file_path' => null]);

        // Clear the file property in the Livewire component
        $this->file = null;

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
