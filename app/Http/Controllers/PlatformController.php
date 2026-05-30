<?php

namespace App\Http\Controllers;

use App\Models\Platform;
use Illuminate\Http\JsonResponse;

class PlatformController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Platform::query()->latest()->paginate());
    }

    public function show(Platform $platform): JsonResponse
    {
        return response()->json($platform);
    }
}
