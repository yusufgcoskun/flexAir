<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\File;
use App\Services\FileUploadService;

class FileController extends Controller
{
    protected $uploadService;

    public function __construct(FileUploadService $uploadService)
    {
        $this->uploadService = $uploadService;
    }

    // LIST — mobile slide varyantlarını gizle
    public function index()
    {
        return File::latest()
            ->where(function($q) {
                // slides klasöründe -mobile içerenleri hariç tut
                $q->where('path', 'not like', '%slides/%')
                  ->orWhere(function($q2) {
                      $q2->where('path', 'like', '%slides/%')
                         ->where('file_name', 'not like', '%-mobile%');
                  });
            })
            ->get();
    }

    // UPLOAD + CREATE (genel)
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|image|mimes:jpeg,png,jpg,webp,gif|max:77824',
        ]);

        $allowFile = $request->file('file');
        $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp', 'image/gif'];

        if (!in_array($allowFile->getMimeType(), $allowedMimeTypes)) {
            return response()->json(['error' => 'Geçersiz dosya türü.'], 400);
        }

        $data = $this->uploadService->upload($request->file('file'));
        $file = File::create($data);

        return response()->json(['message' => 'Resim başarıyla yüklendi.', 'file' => $file], 201);
    }

    // SLIDE UPLOAD
    // POST /api/files/slide
    // Döner: { file: { url, mobile_url, ... } }
    public function storeSlide(Request $request)
    {
        $request->validate([
            'file' => 'required|image|mimes:jpeg,png,jpg,webp|max:77824',
        ]);

        $allowFile = $request->file('file');
        $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp', 'image/jfif', 'image/gif'];

        if (!in_array($allowFile->getMimeType(), $allowedMimeTypes)) {
            return response()->json(['error' => 'Geçersiz dosya türü. GIF desteklenmez.'], 400);
        }

        try {
            $data = $this->uploadService->uploadSlide($request->file('file'));
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }

        // Her iki varyantı da File tablosuna kaydet
        $desktop = File::create([
            'file_name'     => $data['file_name'],
            'original_name' => $data['original_name'],
            'path'          => $data['path'],
            'url'           => $data['url'],
            'mime_type'     => 'image/webp',
            'size'          => $data['size'],
        ]);

        $mobile = File::create([
            'file_name'     => $data['mobile_name'],
            'original_name' => $data['original_name'],
            'path'          => $data['mobile_path'],
            'url'           => $data['mobile_url'],
            'mime_type'     => 'image/webp',
            'size'          => $data['size'],
        ]);

        return response()->json([
            'message' => 'Slide görselleri başarıyla yüklendi.',
            'file'    => $desktop,        // admin picker için ana URL
            'mobile'  => $mobile,
            'urls'    => [
                'desktop' => $data['url'],
                'mobile'  => $data['mobile_url'],
            ],
        ], 201);
    }

    // SHOW
    public function show($id)
    {
        return File::findOrFail($id);
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $file = File::findOrFail($id);

        $request->validate([
            'file_name' => 'required|string|max:255',
            'file'      => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:77824',
        ]);

        $file->file_name = $request->file_name;

        if ($request->hasFile('file')) {
            $oldPath = storage_path('app/public/' . $file->path);
            if (file_exists($oldPath)) unlink($oldPath);

            $uploadData  = $this->uploadService->upload($request->file('file'));
            $file->path  = $uploadData['path'];
            $file->url   = $uploadData['url'];
        }

        $file->save();

        return response()->json(['message' => 'Dosya güncellendi.', 'file' => $file], 200);
    }

    // DELETE
    public function destroy($id)
    {
        $file = File::find($id);
        if (!$file) {
            return response()->json(['error' => 'Dosya bulunamadı.'], 404);
        }

        $fullPath = storage_path('app/public/' . $file->path);
        if (file_exists($fullPath)) unlink($fullPath);

        $file->delete();

        return response()->json(['message' => 'Dosya silindi.'], 200);
    }
}