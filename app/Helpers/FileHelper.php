<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;

class FileHelper
{
      public static function formatSize(int $bytes, int $precision = 2): string
      {
            if ($bytes < 1024) {
                  return $bytes . ' B';
            }

            $units = ['KB', 'MB', 'GB', 'TB'];
            $bytes = $bytes / 1024;
            $unitIndex = 0;

            while ($bytes >= 1024 && $unitIndex < count($units) - 1) {
                  $bytes /= 1024;
                  $unitIndex++;
            }

            return round($bytes, $precision) . ' ' . $units[$unitIndex];
      }

      public static function getFileData(?string $path, bool $urlOnly = false)
      {
            if (!$path || !Storage::disk('public')->exists($path)) {
                  $result = [
                        'url' => null,
                        'size' => null,
                        'extension' => null,
                  ];
                  return $urlOnly ? $result['url'] : $result;
            }

            $size = Storage::disk('public')->size($path);
            $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
            $url = Storage::disk('public')->url($path);
            $fullUrl = url($url);

            if ($extension === 'pdf') {
                  $fullUrl = url("/pdf-viewer/web/viewer.html?file=" . urlencode($fullUrl));
            }

            $result = [
                  'url' => $fullUrl,
                  'size' => self::formatSize($size),
                  'extension' => $extension,
            ];

            return $urlOnly ? $result['url'] : $result;
      }

      public static function getImageUrl(string $path): string
      {
            return Storage::disk('public')->url($path);
      }

      public static function saveBase64Image(string $base64Image, string $filename): string
      {
            $image = preg_replace('/^data:image\/\w+;base64,/', '', $base64Image);
            $image = str_replace(' ', '+', $image);

            $decoded = base64_decode($image);

            $path = "qr_codes/{$filename}.png";
            Storage::disk('public')->put($path, $decoded);

            return $path;
      }

      public static function imageToBase64(string $path): ?string
      {
            if (!Storage::disk('public')->exists($path)) {
                  return null;
            }
            $file = Storage::disk('public')->get($path);
            $mime = Storage::disk('public')->mimeType($path);

            return 'data:' . $mime . ';base64,' . base64_encode($file);
      }
}
