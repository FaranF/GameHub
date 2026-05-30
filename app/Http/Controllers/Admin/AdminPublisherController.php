<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePublisherRequest;
use App\Http\Requests\UpdatePublisherRequest;
use App\Models\Publisher;
use Illuminate\Http\JsonResponse;

class AdminPublisherController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Publisher::query()->latest()->paginate());
    }

    public function store(StorePublisherRequest $request): JsonResponse
    {
        $publisher = Publisher::query()->create($request->validated());

        return response()->json($publisher, 201);
    }

    public function show(Publisher $publisher): JsonResponse
    {
        return response()->json($publisher);
    }

    public function update(UpdatePublisherRequest $request, Publisher $publisher): JsonResponse
    {
        $publisher->update($request->validated());

        return response()->json($publisher->fresh());
    }

    public function destroy(Publisher $publisher): JsonResponse
    {
        $publisher->delete();

        return response()->json(null, 204);
    }
}
