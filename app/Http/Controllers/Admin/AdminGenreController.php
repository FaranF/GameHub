<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGenreRequest;
use App\Http\Requests\UpdateGenreRequest;
use App\Models\Genre;
use Illuminate\Http\JsonResponse;

class AdminGenreController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Genre::query()->latest()->paginate());
    }

    public function store(StoreGenreRequest $request): JsonResponse
    {
        $genre = Genre::query()->create($request->validated());

        return response()->json($genre, 201);
    }

    public function show(Genre $genre): JsonResponse
    {
        return response()->json($genre);
    }

    public function update(UpdateGenreRequest $request, Genre $genre): JsonResponse
    {
        $genre->update($request->validated());

        return response()->json($genre->fresh());
    }

    public function destroy(Genre $genre): JsonResponse
    {
        $genre->delete();

        return response()->json(null, 204);
    }
}
