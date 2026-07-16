<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class ApiNotFoundController extends Controller
{
    public function __invoke(): JsonResponse
    {
        return response()->json(['message' => 'Not Found'], 404);
    }
}
