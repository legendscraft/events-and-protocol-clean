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
            'active' => 'required|boolean', // Add 'active' validation rule
        ];

        $validatedData = $this->validate($rules);

        $updateArray = [
            'template_type_id' => $validatedData['template_type_id'],
            'name' => $validatedData['name'],
            'description' => $validatedData['description'],
            'created_by' => auth()->user()->id,
            'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
        ];

        // Add conditional assignment for 'active'
        if (isset($validatedData['active'])) {
            $updateArray['active'] = $validatedData['active'] ? 1 : 0;
        }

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
