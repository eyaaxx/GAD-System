<?php

namespace App\Helpers;

use Illuminate\Http\JsonResponse;

class Response
{
      public static function make(string $type, string $message, int $duration = 2000, bool $reload = false, string $redirect = null, array $additionalRecords = [], bool $showMessage = true): JsonResponse
      {
            return response()->json([
                  'type' => $type,
                  'message' => $message,
                  'duration' => $duration,
                  'reload' => $reload,
                  'redirect' => $redirect,
                  'data' => $additionalRecords,
                  'showMessage' => $showMessage
            ]);
      }
}
