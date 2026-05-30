<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGameRequest;
use App\Http\Requests\UpdateGameRequest;
use App\Models\Game;
use Illuminate\Http\JsonResponse;

class AdminGameController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Game::query()->with('publisher')->latest()->paginate());
    }

    public function store(StoreGameRequest $request): JsonResponse
    {
        $game = Game::query()->create($request->validated());

        return response()->json($game, 201);
    }

    public function show(Game $game): JsonResponse
    {
        return response()->json($game->load('publisher'));
    }

    public function update(UpdateGameRequest $request, Game $game): JsonResponse
    {
        $game->update($request->validated());

        return response()->json($game->fresh());
    }

    public function destroy(Game $game): JsonResponse
    {
        $game->delete();

        return response()->json(null, 204);
    }
}
