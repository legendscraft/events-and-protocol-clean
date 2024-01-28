<?php

namespace App\Http\Controllers;

use App\Models\TemplateUpload;
use Illuminate\Http\Request;

class TemplateUploadController extends Controller
{
    public function downloadTemplate($id)
    {
        $templateUpload = TemplateUpload::findOrFail($id);

        $filePath = storage_path("app/{$templateUpload->file_path}");

        if (file_exists($filePath)) {
            $originalName = pathinfo($filePath, PATHINFO_FILENAME);
            $extension = pathinfo($filePath, PATHINFO_EXTENSION);

            $downloadFileName = "{$originalName}_{$templateUpload->id}.{$extension}";

            return response()->download($filePath, $downloadFileName);
        } else {
            abort(404, 'File not found');
        }
    }

}
