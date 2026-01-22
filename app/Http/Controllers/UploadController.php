<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UploadController extends Controller
{
    public function upload(Request $request)
    {
        // Validation
        $request->validate([
             'file' => 'required|file|image|max:10240',
        ]);

        // File upload logic
        // $path = $request->file('file')->store('uploads');

        return $this->success([
            'id' => 'f_' . time(),
            'url' => 'https://placeholder.com/img.jpg'
        ], 'Upload OK');
    }
}
