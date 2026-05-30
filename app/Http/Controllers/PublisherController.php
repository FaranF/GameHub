<?php

namespace App\Http\Controllers;

use App\Models\Publisher;
use Illuminate\Http\JsonResponse;

class PublisherController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Publisher::query()->latest()->paginate());
    }

    public function show(Publisher $publisher): JsonResponse
    {
        return response()->json($publisher);
    }
}
