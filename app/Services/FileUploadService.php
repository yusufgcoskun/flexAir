<?php

namespace App\Services;

use Illuminate\Support\Str;

class FileUploadService
{
    /*product image yükleme ayarı*/
    private const PRODUCT_MIN_WIDTH = 800;
    private const PRODUCT_HARD_MIN_WIDTH = 300; // bunun altı reddedilir (ikon/bozuk görsel koruması)

    // kolon => [en fazla genişlik, webp kalitesi]
    private const PRODUCT_SIZES = [
        'path'        => [1600, 82],  // zoom / masaüstü
        'medium_path' => [960, 80],   // ürün detay / tablet
        'thumb_path'  => [480, 75],   // liste / mobil
    ];

    /* ════════════════════════════════════════════════════
     |  Genel resim yükleme (mevcut)
     ════════════════════════════════════════════════════ */
    public function upload($file)
    {
        $oldMemoryLimit = ini_get('memory_limit');
        ini_set('memory_limit', '512M');

        if ($file->getSize() > 76 * 1024 * 1024) {
            ini_set('memory_limit', $oldMemoryLimit);
            throw new \Exception('Dosya boyutu 76MB geçemez');
        }

        $folder   = date('m.Y');
        $basePath = storage_path("app/public/uploads/{$folder}");

        if (!file_exists($basePath)) {
            mkdir($basePath, 0755, true);
        }

        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $extension    = strtolower($file->getClientOriginalExtension());
        $mimeType     = $file->getMimeType();
        $size         = $file->getSize();

        $isGif   = $extension === 'gif';
        $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'webp']);
        if ($isImage) { $extension = 'webp'; }

        $filename = $this->generateFileName($originalName, $extension, $basePath);
        $fullPath = "{$basePath}/{$filename}";

        try {
            if ($isGif) {
                $file->move($basePath, $filename);
            } elseif ($isImage) {
                $this->processImageWithGD($file->getPathname(), $fullPath);
            } else {
                $file->move($basePath, $filename);
            }

            $result = [
                'file_name'     => $filename,
                'original_name' => $file->getClientOriginalName(),
                'path'          => "uploads/{$folder}/{$filename}",
                'url'           => asset("storage/uploads/{$folder}/{$filename}"),
                'mime_type'     => $mimeType,
                'size'          => $size,
            ];
        } finally {
            ini_set('memory_limit', $oldMemoryLimit);
            gc_collect_cycles();
        }

        return $result;
    }

    /* ════════════════════════════════════════════════════
     |  SLIDE yükleme
     |  → Desktop  : 1920×600  (sabit kırpma)
     |  → Mobile   : 768×400   (sabit kırpma, -{$baseName}-mobile.webp)
     |  Kayıt yeri : storage/app/public/uploads/slides/{m.Y}/
     ════════════════════════════════════════════════════ */
    public function uploadSlide($file): array
    {
        $oldMemoryLimit = ini_get('memory_limit');
        ini_set('memory_limit', '512M');

        if ($file->getSize() > 76 * 1024 * 1024) {
            ini_set('memory_limit', $oldMemoryLimit);
            throw new \Exception('Dosya boyutu 76MB geçemez');
        }

        $folder   = date('m.Y');
        $basePath = storage_path("app/public/uploads/slides/{$folder}");

        if (!file_exists($basePath)) {
            mkdir($basePath, 0755, true);
        }

        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $baseName     = $this->slugify($originalName) ?: 'slide';
        $mimeType     = $file->getMimeType();
        $size         = $file->getSize();
        $sourcePath   = $file->getPathname();

        // Benzersiz isim üret (desktop)
        $desktopName = $this->generateFileName($baseName, 'webp', $basePath);
        $nameWithout = pathinfo($desktopName, PATHINFO_FILENAME); // uzantısız

        // Mobile adı desktop ile aynı base'i paylaşır
        $mobileName = $nameWithout . '-mobile.webp';
        // Çakışma kontrolü mobile için
        $mobileCounter = 1;
        while (file_exists("{$basePath}/{$mobileName}")) {
            $mobileName = $nameWithout . '-mobile-' . $mobileCounter . '.webp';
            $mobileCounter++;
        }

        try {
            // ── Desktop: 1920×600, center crop ──────────────
            $this->cropAndSave($sourcePath, "{$basePath}/{$desktopName}", 1920, 600, 82);

            // ── Mobile: max 768px genişlik, orantılı küçültme ──
            $this->resizeAndSave($sourcePath, "{$basePath}/{$mobileName}", 768, 80);

            $result = [
                'file_name'     => $desktopName,
                'mobile_name'   => $mobileName,
                'original_name' => $file->getClientOriginalName(),
                'path'          => "uploads/slides/{$folder}/{$desktopName}",
                'mobile_path'   => "uploads/slides/{$folder}/{$mobileName}",
                'url'           => asset("storage/uploads/slides/{$folder}/{$desktopName}"),
                'mobile_url'    => asset("storage/uploads/slides/{$folder}/{$mobileName}"),
                'mime_type'     => $mimeType,
                'size'          => $size,
            ];
        } finally {
            ini_set('memory_limit', $oldMemoryLimit);
            gc_collect_cycles();
        }

        return $result;
    }

        /* ════════════════════════════════════════════════════
     |  ÜRÜN resmi yükleme
     |  → 3 boyut (1600 / 960 / 480 px), orantılı küçültme (kırpma ve büyütme yok)
     |  Kayıt yeri : storage/app/public/uploads/products/{m.Y}/{ad}.webp
     |  Not: files tablosuna YAZILMAZ, kaydı ProductController açar.
     ════════════════════════════════════════════════════ */
    public function uploadProductImage($file): array
    {
        $sourcePath = $file->getPathname();

        $info = @getimagesize($sourcePath);
        if (!$info) {
            throw new \Exception('Resim bilgisi okunamadı.');
        }

        [$origW, $origH] = $info;
        $mime = $info['mime'] ?? '';

        if ($origW < self::PRODUCT_HARD_MIN_WIDTH) {
            throw new \Exception('Resim çok küçük. Minimum genişlik ' . self::PRODUCT_HARD_MIN_WIDTH . ' px olmalıdır.');
        }
        if ($origW > 8000 || $origH > 8000) {
            throw new \Exception('Resim çözünürlüğü çok yüksek (max 8000×8000).');
        }

        $oldMemoryLimit = ini_get('memory_limit');
        ini_set('memory_limit', '512M');

        $folder   = 'uploads/products/' . date('m.Y');
        $basePath = storage_path("app/public/{$folder}");
        if (!file_exists($basePath)) {
            mkdir($basePath, 0755, true);
        }

        $base = $this->slugify(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'product';
        $name = $base;
        $i    = 1;
        while (
            file_exists("{$basePath}/{$name}.webp") ||
            file_exists("{$basePath}/{$name}-medium.webp") ||
            file_exists("{$basePath}/{$name}-thumb.webp")
        ) {
            $name = "{$base}-{$i}";
            $i++;
        }

        $suffixes = ['path' => '', 'medium_path' => '-medium', 'thumb_path' => '-thumb'];
        $written  = [];
        $dims     = null;
        $src      = null;

        try {
            $src = $this->loadImageGD($sourcePath, $mime);
            if (!$src) {
                throw new \Exception('Resim yüklenemedi.');
            }

            // 800 px'den küçükse taban genişliği 800 px'e çıkar (en-boy korunur)
            $baseW = max($origW, self::PRODUCT_MIN_WIDTH);

            foreach (self::PRODUCT_SIZES as $key => [$maxWidth, $quality]) {
                $targetW  = min($baseW, $maxWidth);
                $fileName = "{$name}{$suffixes[$key]}.webp";

                $size = $this->saveResizedFromGD(
                    $src,
                    $origW,
                    $origH,
                    "{$basePath}/{$fileName}",
                    $targetW,
                    $quality
                );

                $written[$key] = "{$folder}/{$fileName}";

                if ($key === 'path') {
                    $dims = $size;
                }
            }
        } catch (\Throwable $e) {
            foreach ($written as $p) {
                @unlink(storage_path("app/public/{$p}"));
            }
            throw $e;
        } finally {
            if ($src) {
                imagedestroy($src);
            }
            ini_set('memory_limit', $oldMemoryLimit);
            gc_collect_cycles();
        }

        return [
            'file_name'     => "{$name}.webp",
            'original_name' => $file->getClientOriginalName(),
            'path'          => $written['path'],
            'medium_path'   => $written['medium_path'],
            'thumb_path'    => $written['thumb_path'],
            'mime_type'     => 'image/webp',
            'size'          => filesize(storage_path("app/public/{$written['path']}")),
            'width'         => $dims[0],
            'height'        => $dims[1],
        ];
    }

    /**
     * Bellekteki GD kaynağını hedef genişliğe orantılı ölçekler (büyütme veya küçültme) ve WebP kaydeder.
     */
    private function saveResizedFromGD($src, int $origW, int $origH, string $destPath, int $targetW, int $quality = 80): array
    {
        $newW = $targetW;
        $newH = (int) round($origH * ($targetW / $origW));

        $canvas = imagecreatetruecolor($newW, $newH);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        $transparent = imagecolorallocatealpha($canvas, 255, 255, 255, 127);
        imagefilledrectangle($canvas, 0, 0, $newW, $newH, $transparent);

        imagecopyresampled($canvas, $src, 0, 0, 0, 0, $newW, $newH, $origW, $origH);

        $ok = imagewebp($canvas, $destPath, $quality);
        imagedestroy($canvas);

        if (!$ok) {
            throw new \Exception('Failed to save image.');
        }
        return [$newW, $newH];
    }

    /* ════════════════════════════════════════════════════
     |  PRIVATE HELPERS
     ════════════════════════════════════════════════════ */

    /**
     * GD ile orantılı küçültme + WebP kayıt (kırpmaz)
     */
    private function resizeAndSave(string $sourcePath, string $destPath, int $maxWidth, int $quality = 80): array
    {
        $info = @getimagesize($sourcePath);
        if (!$info) throw new \Exception('Resim bilgisi okunamadı');

        [$origW, $origH] = $info;
        $mime = $info['mime'] ?? '';

        if ($origW > 8000 || $origH > 8000) throw new \Exception('Resim çözünürlüğü çok yüksek');

        $src = $this->loadImageGD($sourcePath, $mime);
        if (!$src) throw new \Exception('Resim yüklenemedi');

        try {
            if ($origW <= $maxWidth) {
                // Zaten küçük, direkt kaydet
                $newW = $origW;
                $newH = $origH;
            } else {
                $ratio = $maxWidth / $origW;
                $newW  = $maxWidth;
                $newH  = (int) round($origH * $ratio);
            }

            $canvas = imagecreatetruecolor($newW, $newH);
            imagealphablending($canvas, false);
            imagesavealpha($canvas, true);
            imagecopyresampled($canvas, $src, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
            imagewebp($canvas, $destPath, $quality);
            imagedestroy($canvas);
        } finally {
            imagedestroy($src);
        }
        return [$newW, $newH];
    }

    /**
     * GD ile merkez kırpma + WebP kayıt
     */
    private function cropAndSave(string $sourcePath, string $destPath, int $targetW, int $targetH, int $quality = 80): void
    {
        $info = @getimagesize($sourcePath);
        if (!$info) throw new \Exception('Resim bilgisi okunamadı');

        [$origW, $origH] = $info;
        $mime = $info['mime'] ?? '';

        if ($origW > 8000 || $origH > 8000) {
            throw new \Exception('Resim çözünürlüğü çok yüksek (max 8000×8000)');
        }

        $src = $this->loadImageGD($sourcePath, $mime);
        if (!$src) throw new \Exception('Resim yüklenemedi');

        try {
            // Ölçekleme oranı: en-boy oranını koruyarak hedef boyutu tamamen kaplayacak şekilde büyüt
            $scaleByW = $targetW / $origW;
            $scaleByH = $targetH / $origH;
            $scale    = max($scaleByW, $scaleByH); // küçük kenar hedef boyuta sığsın

            $scaledW = (int) round($origW * $scale);
            $scaledH = (int) round($origH * $scale);

            // Ortalanmış kırpma ofseti
            $offsetX = (int) round(($scaledW - $targetW) / 2);
            $offsetY = (int) round(($scaledH - $targetH) / 2);

            $canvas = imagecreatetruecolor($targetW, $targetH);
            imagealphablending($canvas, false);
            imagesavealpha($canvas, true);

            // Tek seferde: ölçekle + kırp
            imagecopyresampled(
                $canvas, $src,
                0, 0,
                (int) round($offsetX / $scale), (int) round($offsetY / $scale),
                $targetW, $targetH,
                (int) round($targetW / $scale), (int) round($targetH / $scale)
            );

            imagewebp($canvas, $destPath, $quality);
            imagedestroy($canvas);
        } finally {
            imagedestroy($src);
        }
    }

    private function loadImageGD(string $path, string $mime)
    {
        if (str_contains($mime, 'jpeg')) return @imagecreatefromjpeg($path);
        if (str_contains($mime, 'png'))  {
            $img = @imagecreatefrompng($path);
            if ($img) { imagepalettetotruecolor($img); imagealphablending($img, false); imagesavealpha($img, true); }
            return $img;
        }
        if (str_contains($mime, 'gif'))  return @imagecreatefromgif($path);
        if (str_contains($mime, 'webp')) return @imagecreatefromwebp($path);
        throw new \Exception('Desteklenmeyen format: ' . $mime);
    }

    private function generateFileName(string $name, string $extension, string $path): string
    {
        $name     = $this->slugify($name) ?: 'file';
        $filename = "{$name}.{$extension}";
        $counter  = 1;
        while (file_exists("{$path}/{$filename}")) {
            $filename = "{$name}-{$counter}.{$extension}";
            $counter++;
        }
        return $filename;
    }

    private function slugify(string $text): string
    {
        $tr  = ['ç','Ç','ğ','Ğ','ı','İ','ö','Ö','ş','Ş','ü','Ü'];
        $en  = ['c','c','g','g','i','i','o','o','s','s','u','u'];
        return Str::slug(str_replace($tr, $en, $text));
    }

    /* ── Eski processImageWithGD (mevcut upload() tarafından kullanılıyor) ── */
    private function processImageWithGD(string $sourcePath, string $destPath): void
    {
        $info = @getimagesize($sourcePath);
        if (!$info) throw new \Exception('Resim bilgisi okunamadı');

        [$origW, $origH] = $info;
        $mime = $info['mime'] ?? '';

        if ($origW > 8000 || $origH > 8000) throw new \Exception('Resim çözünürlüğü çok yüksek');

        $image = $this->loadImageGD($sourcePath, $mime);
        if (!$image) throw new \Exception('Resim yüklenemedi');

        try {
            $maxWidth = 1920;
            if ($origW > $maxWidth) {
                $ratio    = $maxWidth / $origW;
                $newW     = $maxWidth;
                $newH     = (int) ($origH * $ratio);
            } else {
                $newW = $origW;
                $newH = $origH;
            }

            $resized = imagecreatetruecolor($newW, $newH);
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            $transparent = imagecolorallocatealpha($resized, 255, 255, 255, 127);
            imagefilledrectangle($resized, 0, 0, $newW, $newH, $transparent);
            imagecopyresampled($resized, $image, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
            imagewebp($resized, $destPath, 30);
            imagedestroy($resized);
        } finally {
            imagedestroy($image);
            gc_collect_cycles();
        }
    }
}