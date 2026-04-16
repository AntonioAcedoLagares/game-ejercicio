<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Game;
use Illuminate\Http\Request;

class GameCotroller extends Controller
{
    public function index()
    {
        return response()->json(Game::with(['empresa','plataforms'])->get(), 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'fecha_lanzamiento' => 'required|date',
            'precio' => 'required|numeric',
        ]);
        $game = Game::create($request->all());
        return response()->json($game, 201);
    }

    public function show($id)
    {
        $game = Game::find($id);
        if (!$game) {
            return response()->json(['message' => 'Game no encontrado'], 404);
        }
        return response()->json($game->load(["empresa","plataforms"]), 200);
    }

    public function update(Request $request, $id)
    {

        $request->validate([
            'titulo' => 'required|string|max:255',
            'fecha_lanzamiento' => 'required|date',
            'precio' => 'required|numeric',
        ]);
        $game = Game::find($id);
        if (!$game) {
            return response()->json(['message' => 'Game no encontrado'], 404);
        }
        $game->update($request->all());
        return response()->json($game, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $game = Game::find($id);
        if (!$game) {
            return response()->json(['message' => 'Game no encontrado'], 404);
        }
        return response()->json($game->delete(), 200);
    }


    public function asignarEmpresa(Request $request, $id)
    {
        $game = Game::find($id);
        if (!$game) return response()->json(['message' => 'Game no encontrado'], 404);

        $request->validate(['empresa_id' => 'required|exists:empresas,id']);
        $game->empresa_id = $request->empresa_id;
        $game->save();
        return response()->json(['message' => 'Autor asignado correctamente',
            'Game' => $game->load('empresa')], 200);
    }

    public function asignarPlataforma(Request $request, $id){
        $game = Game::find($id);
        if (!$game) return response()->json(['message' => 'Game no encontrado'], 404);
        $request->validate([
            'plataforms' => 'required|array',
            'plataforms.*' => 'exists:plataforms,id'
        ]);

        $game->plataforms()->sync($request->plataforms);
        return response()->json(['message' => 'Plataformas asignadas correctamente',
            'Game' => $game->load('plataforms')]);
    }
}
