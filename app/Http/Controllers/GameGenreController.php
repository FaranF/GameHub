<?php

namespace App\Http\Controllers;

use App\Http\Requests\Storegame_genreRequest;
use App\Http\Requests\Updategame_genreRequest;
use App\Models\game_genre;

class GameGenreController extends Controller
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
    public function store(Storegame_genreRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(game_genre $game_genre)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(game_genre $game_genre)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Updategame_genreRequest $request, game_genre $game_genre)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(game_genre $game_genre)
    {
        //
    }
}
