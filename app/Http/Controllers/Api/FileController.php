<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\File;
use App\Services\FileUploadService;
use Illuminate\Support\Facades\Log;

class FileController extends Controller
{
    protected $uploadService;

    public function __construct(FileUploadService $uploadService)
    {
        $this->uploadService = $uploadService;
    }

    // LIST
    public function index()
    {
        return File::latest()->get();
    }

    // UPLOAD + CREATE
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|image|mimes:jpeg,png,jpg,webp,gif|max:77824',
        ]);

        $allowFile = $request->file('file');
        $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp', 'image/gif'];
        
        if (!in_array($allowFile->getMimeType(), $allowedMimeTypes)) {
            return response()->json(['error' => 'Geçersiz dosya türü. Sadece JPEG, PNG, JPG, WEBP ve GIF desteklenir.'], 400);
        }

        $data = $this->uploadService->upload($request->file('file'));
        $file = File::create($data);

        return response()->json(['message' => 'Resim başarıyla yüklendi.', 'file' => $file], 201);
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

    // Validasyon
    $request->validate([
        'file_name' => 'required|string|max:255',
        'file'      => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:77824', // Dosya zorunlu değil
    ]);

    // 1. İsim Güncelleme
    $file->file_name = $request->file_name;

    // 2. Eğer Yeni Bir Dosya Yüklendiyse
    if ($request->hasFile('file')) {
        // Eski fiziksel dosyayı sil
        $oldPath = storage_path('app/public/' . $file->path);
        if (file_exists($oldPath)) {
            unlink($oldPath);
        }

        // Yeni dosyayı yükle (FileUploadService kullanarak)
        $uploadData = $this->uploadService->upload($request->file('file'));
        
        // Veritabanı bilgilerini güncelle
        $file->path = $uploadData['path'];
        $file->url = $uploadData['url'];
    }

    $file->save();

    return response()->json([
        'message' => 'Dosya ve bilgiler başarıyla güncellendi.',
        'file' => $file
    ], 200);
}

    // DELETE
    public function destroy($id)
    {
        $file = File::find($id); 
        if (!$file) {
            return response()->json(['error' => 'Dosya bulunamadı.'], 404);
        }

        $fullPath = storage_path('app/public/' . $file->path);
        
        if (file_exists($fullPath)) {
            unlink($fullPath);
        }
        
        $file->delete();

        return response()->json(['message' => 'Dosya başarıyla silindi.'], 200);
    }
}