<?php

namespace App\Http\Controllers;

use App\Http\Requests\Storegame_list_itemRequest;
use App\Http\Requests\Updategame_list_itemRequest;
use App\Models\game_list_item;

class GameListItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Storegame_list_itemRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(game_list_item $game_list_item)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(game_list_item $game_list_item)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Updategame_list_itemRequest $request, game_list_item $game_list_item)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(game_list_item $game_list_item)
    {
        //
    }
}
