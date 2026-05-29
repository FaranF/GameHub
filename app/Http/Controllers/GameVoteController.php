<?php

namespace App\Http\Controllers;

use App\Http\Requests\Storegame_voteRequest;
use App\Http\Requests\Updategame_voteRequest;
use App\Models\game_vote;

class GameVoteController extends Controller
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
    public function store(Storegame_voteRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(game_vote $game_vote)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(game_vote $game_vote)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Updategame_voteRequest $request, game_vote $game_vote)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(game_vote $game_vote)
    {
        //
    }
}
