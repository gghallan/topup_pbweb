<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\JsonResponse;

class GameController extends Controller
{
    /**
     * GET /api/games : daftar game
     */
    public function index(): JsonResponse
    {
        $games = Game::select('id', 'name', 'slug', 'logo')
            ->orderBy('name')
            ->get();

        return response()->json(['data' => $games]);
    }

    /**
     * GET /api/games/{id} : detail game
     */
    public function show(int $id): JsonResponse
    {
        $game = Game::find($id);

        if (! $game) {
            return response()->json(['message' => 'Game tidak ditemukan'], 404);
        }

        return response()->json(['data' => $game]);
    }

    /**
     * GET /api/games/{id}/products : daftar nominal milik satu game
     */
    public function products(int $id): JsonResponse
    {
        $game = Game::find($id);

        if (! $game) {
            return response()->json(['message' => 'Game tidak ditemukan'], 404);
        }

        $products = $game->products()
            ->orderBy('price')
            ->get(['id', 'game_id', 'name', 'price']);

        return response()->json(['data' => $products]);
    }
}
