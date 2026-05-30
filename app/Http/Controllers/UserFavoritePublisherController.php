<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFavoritePublisherRequest;
use App\Models\Publisher;
use App\Models\UserFavoritePublisher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserFavoritePublisherController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $favorites = UserFavoritePublisher::query()
            ->where('user_id', $request->user()->id)
            ->with('publisher')
            ->latest()
            ->paginate();

        return response()->json($favorites);
    }

    public function store(StoreFavoritePublisherRequest $request): JsonResponse
    {
        $favorite = UserFavoritePublisher::query()->firstOrCreate([
            'user_id' => $request->user()->id,
            'publisher_id' => $request->validated('publisher_id'),
        ]);

        return response()->json($favorite->load('publisher'), 201);
    }

    public function destroy(Request $request, Publisher $publisher): JsonResponse
    {
        UserFavoritePublisher::query()
            ->where('user_id', $request->user()->id)
            ->where('publisher_id', $publisher->id)
            ->delete();

        return response()->json(null, 204);
    }
}
