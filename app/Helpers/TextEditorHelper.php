<?php

namespace App\Helpers;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Helpers\FileUploader;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class TextEditorHelper
{
      public static function extractImages(string $htmlContent, string $directory, ?string $oldHtml = null, array $resize = ['width' => 800]): string
      {
            $dom = new \DOMDocument();
            libxml_use_internal_errors(true);
            $dom->loadHTML(mb_convert_encoding($htmlContent, 'HTML-ENTITIES', 'UTF-8'));
            libxml_clear_errors();

            $images = $dom->getElementsByTagName('img');

            foreach ($images as $img) {
                  $src = $img->getAttribute('src');

                  if (preg_match('/^data:image\/(\w+);base64,/', $src, $type)) {
                        $data = base64_decode(substr($src, strpos($src, ',') + 1));
                        $extension = strtolower($type[1]);
                        $filename = \Illuminate\Support\Str::random(10) . '.' . $extension;

                        $tempPath = storage_path("app/temp/$filename");
                        if (!is_dir(dirname($tempPath))) {
                              mkdir(dirname($tempPath), 0775, true);
                        }
                        file_put_contents($tempPath, $data);

                        $fakeFile = new UploadedFile($tempPath, $filename, "image/$extension", null, true);
                        $tempRequest = new Request();
                        $tempRequest->files->set('fake', $fakeFile);

                        $result = FileUploader::handle($tempRequest, [
                              'fake' => [
                                    'directory' => $directory,
                                    'resize' => ['width' => $resize],
                              ]
                        ]);

                        $img->setAttribute('src', asset(Storage::url($result['fake']['filepath'])));

                        unlink($tempPath);
                  }
            }

            if ($oldHtml) {
                  $oldDom = new \DOMDocument();
                  libxml_use_internal_errors(true);
                  $oldDom->loadHTML(mb_convert_encoding($oldHtml, 'HTML-ENTITIES', 'UTF-8'));
                  libxml_clear_errors();

                  $oldImages = $oldDom->getElementsByTagName('img');

                  $oldSrcs = [];
                  foreach ($oldImages as $oldImg) {
                        $oldSrcs[] = $oldImg->getAttribute('src');
                  }

                  $newSrcs = [];
                  foreach ($dom->getElementsByTagName('img') as $newImg) {
                        $newSrcs[] = $newImg->getAttribute('src');
                  }

                  foreach ($oldSrcs as $src) {
                        if (!in_array($src, $newSrcs) && str_starts_with($src, '/storage/')) {
                              $filePath = str_replace('/storage/', '', $src);
                              Storage::disk('public')->delete($filePath);
                        }
                  }
            }

            $newHtml = $dom->saveHTML($dom->getElementsByTagName('body')->item(0));
            return preg_replace('~<(?:/?body.*?)>~i', '', $newHtml);
      }
}
