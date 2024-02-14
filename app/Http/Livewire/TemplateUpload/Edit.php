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


    public function clearFile()
    {
        // Check if a file is present before attempting to delete
        if ($this->file) {
            // Delete the file from storage
            Storage::delete($this->file);
        }

        // Reset the file property
        $this->reset('file');
    }


    public function mount($id)
    {
        $this->templateUpload = TemplateUpload::find($id);
        $this->templateTypes = TemplateType::all();
        $this->template_type_id = $this->templateUpload->template_type_id;

        // Fetch name and description from the related templateType
        $templateType = $this->templateUpload->templateType;
        $this->name = $templateType->name;
        $this->description = $templateType->description;

        $this->file = $this->templateUpload->file;
        $this->active = $this->templateUpload->active;

    }

    public function update()
    {
        $rules = [
            'template_type_id' => 'required|exists:template_types,id',
            'name' => 'required|min:1|max:255',
            'description' => 'nullable|max:255',
        ];

        if($this->active){
            $validatedData['active'] = 1;
        }else{
            $validatedData['active'] = 0;
        }

        // Add conditional validation for 'file' during update
        if (!$this->templateUpload->file_path) {
            // Check if the template type is 'Guest List'
            $isGuestList = $this->template_type_id == TemplateType::where('name', 'Guest List')->first()->id;

            // Set the file validation rule based on the template type
            $rules['file'] = $isGuestList ? 'required|file|mimes:xlsx' : 'required|file|mimes:pdf';
        } elseif ($this->templateUpload->file) {
            // If there is an existing file, validate it as a PDF
            $rules['file'] = 'nullable|file|mimes:pdf';
        }

        $validatedData = $this->validate($rules);

        $updateArray = [
            'template_type_id' => $validatedData['template_type_id'],
            'name' => $validatedData['name'],
            'description' => $validatedData['description'],
            'created_by' => auth()->user()->id,
            'active' => $validatedData['active'],
            'updated_at' => Carbon::parse(date('Y-m-d h:i:s'))

        ];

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
        $this->templateTypes = TemplateType::where('active',1)->get();
        $templateUploads = Create::getAllTemplateUploads();
        return view('livewire.template-upload.edit',compact('templateUploads'));
    }
}
