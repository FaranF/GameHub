<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePlatformRequest;
use App\Http\Requests\UpdatePlatformRequest;
use App\Models\Platform;
use Illuminate\Http\JsonResponse;

class AdminPlatformController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Platform::query()->latest()->paginate());
    }

    public function store(StorePlatformRequest $request): JsonResponse
    {
        $platform = Platform::query()->create($request->validated());

        return response()->json($platform, 201);
    }

    public function show(Platform $platform): JsonResponse
    {
        return response()->json($platform);
    }

    public function update(UpdatePlatformRequest $request, Platform $platform): JsonResponse
    {
        $platform->update($request->validated());

        return response()->json($platform->fresh());
    }

    public function destroy(Platform $platform): JsonResponse
    {
        $platform->delete();

        return response()->json(null, 204);
    }
}
