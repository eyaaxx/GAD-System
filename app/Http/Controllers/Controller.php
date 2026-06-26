<?php

namespace App\Http\Controllers;

use App\Helpers\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

abstract class Controller
{
    protected function validateAndRespond(array $data, array $rules, array $messages = []): array|JsonResponse
    {
        $validator = Validator::make($data, $rules, $messages);

        if ($validator->fails()) {
            return Response::make('error', $validator->errors()->first(), additionalRecords: ['errors' => $validator->errors()]);
        }

        return $validator->validated();
    }
}
