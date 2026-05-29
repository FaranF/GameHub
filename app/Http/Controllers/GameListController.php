<?php

namespace App\Http\Controllers;

use App\Http\Requests\Storegame_listRequest;
use App\Http\Requests\Updategame_listRequest;
use App\Models\game_list;

class GameListController extends Controller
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
    public function store(Storegame_listRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(game_list $game_list)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(game_list $game_list)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Updategame_listRequest $request, game_list $game_list)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(game_list $game_list)
    {
        //
    }
}
