<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\JsonResponse;

class GenreController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Genre::query()->latest()->paginate());
    }

    public function show(Genre $genre): JsonResponse
    {
        return response()->json($genre);
    }
}
