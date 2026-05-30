<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGameListGameRequest;
use App\Http\Requests\StoreGameListRequest;
use App\Http\Requests\UpdateGameListRequest;
use App\ListType;
use App\Models\GameList;
use App\Models\GameListItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GameListController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $lists = GameList::query()
            ->where('user_id', $request->user()->id)
            ->with('items.game')
            ->latest()
            ->paginate();

        return response()->json($lists);
    }

    public function store(StoreGameListRequest $request): JsonResponse
    {
        $list = GameList::query()->create([
            'user_id' => $request->user()->id,
            'title' => $request->validated('title'),
            'type' => $request->enum('type', ListType::class) ?? ListType::Custom,
            'is_public' => $request->validated('is_public', true),
        ]);

        return response()->json($list, 201);
    }

    public function show(Request $request, GameList $list): JsonResponse
    {
        $this->authorizeListOwner($request, $list);

        return response()->json($list->load('items.game'));
    }

    public function update(UpdateGameListRequest $request, GameList $list): JsonResponse
    {
        $this->authorizeListOwner($request, $list);

        $list->update($request->validated());

        return response()->json($list->fresh()->load('items.game'));
    }

    public function destroy(Request $request, GameList $list): JsonResponse
    {
        $this->authorizeListOwner($request, $list);

        $list->delete();

        return response()->json(null, 204);
    }

    public function addGame(StoreGameListGameRequest $request, GameList $list): JsonResponse
    {
        $this->authorizeListOwner($request, $list);

        $item = GameListItem::query()->firstOrCreate([
            'list_id' => $list->id,
            'game_id' => $request->validated('game_id'),
        ]);

        return response()->json($item->load('game'), 201);
    }

    public function removeGame(StoreGameListGameRequest $request, GameList $list): JsonResponse
    {
        $this->authorizeListOwner($request, $list);

        GameListItem::query()
            ->where('list_id', $list->id)
            ->where('game_id', $request->validated('game_id'))
            ->delete();

        return response()->json(null, 204);
    }

    private function authorizeListOwner(Request $request, GameList $list): void
    {
        if ($request->user()?->id !== $list->user_id) {
            abort(403);
        }
    }
}
