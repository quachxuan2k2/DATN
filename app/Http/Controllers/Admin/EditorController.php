<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Awcodes\Curator\Models\Media;
use Illuminate\Http\Request;


class EditorController extends Controller
{
    public function upload(Request $request)
    {
        if ($request->hasFile('upload')) {
            $file = $request->file('upload');
            $originName = $file->getClientOriginalName();
            $extension = $file->getClientOriginalExtension();
            $fileName = pathinfo($originName, PATHINFO_FILENAME);
            $fileName = $fileName . '_' . time() . '.' . $extension;

            $filePath = $file->storeAs(
                'media',
                $fileName,
                'public'
            );

            Media::query()->create([
                'disk' => 'public',
                'directory' => 'media',
                'title' => $originName,
                'name' => $fileName,
                'path' => $filePath,
                'size' => $file->getSize(),
                'type' => $file->getMimeType(),
                'ext' => $extension,
            ]);

            return response()->json([
                'fileName' => $fileName,
                'uploaded' =>
                    1,
                'url' => asset('storage/' . $filePath)
            ]);
        }
        return response('', 419);
    }
}