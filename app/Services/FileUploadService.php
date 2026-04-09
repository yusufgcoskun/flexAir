<?php

namespace App\Services;

use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image; // v4 Facade'ını doğrudan çağırıyoruz

class FileUploadService
{
    public function upload($file)
    {
        if ($file->getSize() > 76 * 1024 * 1024) {
            throw new \Exception('Dosya boyutu 76MB geçemez');
        }

        $folder = date('m.Y');
        $basePath = storage_path("app/public/uploads/{$folder}");

        if (!file_exists($basePath)) {
            mkdir($basePath, 0755, true);
        }

        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $extension = strtolower($file->getClientOriginalExtension());

        $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'webp']);
        if ($isImage) { $extension = 'webp'; }

        $filename = $this->generateFileName($originalName, $extension, $basePath);
        $fullPath = "{$basePath}/{$filename}";

        if ($isImage) {
            // V4 SİHRİ BURADA: read() veya make() yok, artık decode() kullanıyoruz!
            $img = Image::decode($file);

            // Oranları koruyarak genişliği 1920'ye ayarla
            $img->scaleDown(width: 1920);

            // WebP olarak 75 kaliteyle kaydet
           $img->save($fullPath, quality: 75);
        } else {
            $file->move($basePath, $filename);
        }

        return [
            'file_name' => $filename,
            'original_name' => $file->getClientOriginalName(),
            'path' => "uploads/{$folder}/{$filename}",
            'url'  => asset("storage/uploads/{$folder}/{$filename}"),
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize()
        ];
    }

    private function generateFileName($name, $extension, $path)
    {
        $name = $this->turkishToEnglish($name);
        $name = Str::slug($name);
        $name = $name ?: 'file';
        $filename = "{$name}.{$extension}";
        $counter = 1;
        while (file_exists("{$path}/{$filename}")) {
            $filename = "{$name}-{$counter}.{$extension}";
            $counter++;
        }
        return $filename;
    }

    private function turkishToEnglish($text)
    {
        $search = ['ç','Ç','ğ','Ğ','ı','İ','ö','Ö','ş','Ş','ü','Ü'];
        $replace = ['c','c','g','g','i','i','o','o','s','s','u','u'];
        return str_replace($search, $replace, $text);
    }
}