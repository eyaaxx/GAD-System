<?php

namespace App\Helpers;

use Gumlet\ImageResize;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileUploader
{
      public static function handle(Request $request, array $fileMap): array
      {
            $result = [];

            foreach ($fileMap as $field => $config) {
                  if (!$request->hasFile($field)) {
                        continue;
                  }

                  $isMultiple = $config['multiple'] ?? false;
                  $replaceOld = $config['replaceOldFile'] ?? false;
                  $directory  = $config['directory'] ?? $field;
                  $oldFiles   = $config['oldFilename'] ?? null;
                  $defaultFile = $config['default'] ?? 'default.jpg';
                  $defaultPath = str_contains($defaultFile, '/') ? $defaultFile : "$directory/$defaultFile";

                  $resize = $config['resize'] ?? ['width' => null, 'height' => null];
                  $width  = $resize['width'] ?? null;
                  $height = $resize['height'] ?? null;

                  $files   = $isMultiple ? $request->file($field) : [$request->file($field)];
                  $uploads = [];

                  if ($replaceOld && $oldFiles) {
                        self::deleteOldFiles($oldFiles, $defaultPath);
                  }

                  $storagePath = storage_path("app/public/$directory");
                  if (!is_dir($storagePath)) {
                        mkdir($storagePath, 0775, true);
                  }

                  foreach ($files as $file) {
                        $filename  = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                        $extension = $file->getClientOriginalExtension();

                        $uploads[] = self::processFile($file, $filename, $extension, $storagePath, $width, $height, $directory);
                  }

                  $result[$field] = $isMultiple ? $uploads : $uploads[0];
            }

            return $result;
      }

      private static function processFile($file, string $filename, string $extension, string $storagePath, $width = null, $height = null, string $directory): array
      {
            $mime = $file->getMimeType();
            $type = self::detectFileType($mime);

            if (str_starts_with($mime, 'image/')) {
                  $webpName = $filename . '_' . time() . '.webp';
                  $image = new ImageResize($file->getPathname());

                  $origWidth  = $image->getSourceWidth();
                  $origHeight = $image->getSourceHeight();

                  if ($width && $origWidth > $width && !$height) {
                        $image->resizeToWidth($width);
                  } elseif ($height && $origHeight > $height && !$width) {
                        $image->resizeToHeight($height);
                  } elseif ($width && $height) {
                        $newWidth  = min($width, $origWidth);
                        $newHeight = min($height, $origHeight);
                        $image->resize($newWidth, $newHeight);
                  }

                  $image->save("$storagePath/$webpName", IMAGETYPE_WEBP, 75);

                  return [
                        'filename' => $webpName,
                        'filesize' => filesize("$storagePath/$webpName"),
                        'filepath' => "$directory/$webpName",
                        'type'     => $type,
                  ];
            } else {
                  $originalName = $filename . '_' . time() . '.' . $extension;
                  $file->move($storagePath, $originalName);

                  return [
                        'filename' => $originalName,
                        'filesize' => filesize("$storagePath/$originalName"),
                        'filepath' => "$directory/$originalName",
                        'type'     => $type,
                  ];
            }
      }

      private static function detectFileType(string $mime): string
      {
            if (str_starts_with($mime, 'image/')) {
                  return 'image';
            } elseif (str_starts_with($mime, 'video/')) {
                  return 'video';
            } elseif (
                  str_starts_with($mime, 'application/') ||
                  str_starts_with($mime, 'text/')
            ) {
                  return 'document';
            }

            return 'other';
      }

      private static function deleteOldFiles(mixed $files, string $defaultPath): void
      {
            if (is_array($files)) {
                  foreach ($files as $file) {
                        if (is_array($file) && isset($file['filepath'])) {
                              if ($file['filepath'] === $defaultPath) continue;
                              if (filter_var($file['filepath'], FILTER_VALIDATE_URL)) continue;
                              Storage::disk('public')->delete($file['filepath']);
                        } elseif (is_string($file)) {
                              if ($file === $defaultPath) continue;
                              if (filter_var($file, FILTER_VALIDATE_URL)) continue;
                              Storage::disk('public')->delete($file);
                        }
                  }
            } elseif (is_string($files)) {
                  if ($files !== $defaultPath && !filter_var($files, FILTER_VALIDATE_URL)) {
                        Storage::disk('public')->delete($files);
                  }
            } elseif (isset($files['filepath']) && $files['filepath'] !== $defaultPath) {
                  if (!filter_var($files['filepath'], FILTER_VALIDATE_URL)) {
                        Storage::disk('public')->delete($files['filepath']);
                  }
            }
      }

      public static function deleteFiles(array $files): void
      {
            foreach ($files as $item) {
                  if (is_array($item)) {
                        foreach ($item as $sub) {
                              if (isset($sub['filepath'])) {
                                    Storage::disk('public')->delete($sub['filepath']);
                              }
                        }
                  } elseif (is_string($item)) {
                        Storage::disk('public')->delete($item);
                  }
            }
      }
}
