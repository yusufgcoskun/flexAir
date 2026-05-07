<?php

namespace App\Services;

use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image; // v4 Facade'ını doğrudan çağırıyoruz

class FileUploadService
{
    public function upload($file)
    {
        // Bellek limitini temporarely artır
        $oldMemoryLimit = ini_get('memory_limit');
        ini_set('memory_limit', '512M');

        if ($file->getSize() > 76 * 1024 * 1024) {
            ini_set('memory_limit', $oldMemoryLimit);
            throw new \Exception('Dosya boyutu 76MB geçemez');
        }

        $folder = date('m.Y');
        $basePath = storage_path("app/public/uploads/{$folder}");

        if (!file_exists($basePath)) {
            mkdir($basePath, 0755, true);
        }

        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $extension = strtolower($file->getClientOriginalExtension());
        $mimeType = $file->getMimeType();
        $size = $file->getSize();

        $isGif = $extension === 'gif';
        $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'webp']);
        if ($isImage) { $extension = 'webp'; }

        $filename = $this->generateFileName($originalName, $extension, $basePath);
        $fullPath = "{$basePath}/{$filename}";

        try {
            if ($isGif) {
                // Animasyonlu GIF'i olduğu gibi sakla, böylece hareket bozulmaz.
                $file->move($basePath, $filename);
            } elseif ($isImage) {
                // GD kütüphanesi ile doğrudan işle (daha az bellek tüketir)
                $this->processImageWithGD($file->getPathname(), $fullPath);
            } else {
                $file->move($basePath, $filename);
            }

            $result = [
                'file_name' => $filename,
                'original_name' => $file->getClientOriginalName(),
                'path' => "uploads/{$folder}/{$filename}",
                'url'  => asset("storage/uploads/{$folder}/{$filename}"),
                'mime_type' => $mimeType,
                'size' => $size
            ];
        } finally {
            // Bellek limitini geri yükle
            ini_set('memory_limit', $oldMemoryLimit);
            gc_collect_cycles();
        }

        return $result;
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

    private function processImageWithGD($sourcePath, $destPath)
    {
        // Dosya türünü belirle
        $info = @getimagesize($sourcePath);
        if ($info === false) {
            throw new \Exception('Resim bilgisi okunamadı');
        }
        
        list($origWidth, $origHeight) = $info;
        $mime = $info['mime'] ?? '';

        // Çok büyük resimleri kontrol et (bellek koruma)
        if ($origWidth > 8000 || $origHeight > 8000) {
            throw new \Exception('Resim çözünürlüğü çok yüksek (max 8000x8000)');
        }

        // Orijinal resmi yükle
        if (strpos($mime, 'jpeg') !== false) {
            $image = @imagecreatefromjpeg($sourcePath);
        } elseif (strpos($mime, 'png') !== false) {
            $image = @imagecreatefrompng($sourcePath);
            if ($image) {
                imagepalettetotruecolor($image);
                imagealphablending($image, false);
                imagesavealpha($image, true);
            }
        } elseif (strpos($mime, 'gif') !== false) {
            $image = @imagecreatefromgif($sourcePath);
        } elseif (strpos($mime, 'webp') !== false) {
            $image = @imagecreatefromwebp($sourcePath);
        } else {
            throw new \Exception('Desteklenmeyen resim formatı: ' . $mime);
        }

        if ($image === false) {
            throw new \Exception('Resim yüklenemedi. Dosya bozuk olabilir');
        }

        try {
            // Yeni boyutları hesapla (maksimum genişlik 1920)
            $maxWidth = 1920;
            if ($origWidth > $maxWidth) {
                $ratio = $maxWidth / $origWidth;
                $newWidth = $maxWidth;
                $newHeight = (int)($origHeight * $ratio);
            } else {
                $newWidth = $origWidth;
                $newHeight = $origHeight;
            }

            // Yeni resmi oluştur (bellek tasarrufu için daha az renk derinliği)
            $resized = imagecreatetruecolor($newWidth, $newHeight);
            
            // Transparanlığı koru
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            $transparent = imagecolorallocatealpha($resized, 255, 255, 255, 127);
            imagefilledrectangle($resized, 0, 0, $newWidth, $newHeight, $transparent);

            // Resmi ölçekle (hızlı interpolasyon)
            imagecopyresampled(
                $resized, $image,
                0, 0, 0, 0,
                $newWidth, $newHeight,
                $origWidth, $origHeight
            );

            // WebP olarak kaydet (kalite: 30 - maksimum sıkıştırma)
            imagewebp($resized, $destPath, 30);

            imagedestroy($resized);
        } finally {
            imagedestroy($image);
            gc_collect_cycles();
        }
    }
}