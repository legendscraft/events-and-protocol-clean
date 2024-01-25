<?php

namespace App\Http\Livewire\TemplateUpload;

use App\Models\TemplateType;
use Livewire\Component;

class Index extends Component
{
    public function mount()
    {
        // Your role check logic here
    }

    public static function getAllTemplateUploads()
    {
        return \App\Models\TemplateUpload::leftJoin('users', 'users.id', '=', 'template_uploads.created_by')
            ->leftJoin('template_types', 'template_types.id', '=', 'template_uploads.template_type_id')
            ->select('template_uploads.*', 'users.other_names', 'template_types.*')
            ->get();
    }

    public function render()
    {
        $template_uploads = $this->getAllTemplateUploads();
        return view('livewire.template-upload.index', compact('template_uploads'));
    }
}
