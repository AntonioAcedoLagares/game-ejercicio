<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Game;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "Games",
    properties: [
        new OA\Property(property: "id", type: "integer",example: 1),
        new OA\Property(property:"titulo",type: "string", example: "Elden Ring")
        ]
)]

class GameCotroller extends Controller
{
    #[OA\Get(
        path: "/games",
        summary: "Lista de juegos",
        tags: ["Games"],
        responses: [
            new OA\Response(response: "200", description: "Lista de juegos")
            ]
    )]
    public function index(Request $request )
    {
        $query = Game::with(['empresa','plataforms']);

        If(request()->filled('titulo')){
            $query->where('titulo','like','%'.request('titulo').'%');
        }
        if($request->filled('min_precio')){
            $query->where('precio','>=',request('min_precio'));
        }
        if($request->filled('camps')){
            $camps = explode(',',$request->camps);
            $query->select($camps);
        }
        if($request->filled('empresa_id')){
            $query->where('empresa_id',$request->empresa_id);
        }
        $sortField = $request->get('ordena_por','id');
        $sortOrder = $request->get('orden','asc');
        $query->orderBy($sortField,$sortOrder);
        return response()->json($query->get(),200);
    }


    #[OA\Post(
        path: "/games",
        summary: "Crear un nuevo juego",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "titulo", type: "string", example: "Elden Ring"),
                    new OA\Property(property: "fecha_lanzamiento", type: "string", format: "date", example: "2022-02-25"),
                    new OA\Property(property: "precio", type: "number", format: "float", example: 59.99),
                    new OA\Property(property: "empresa_id", type: "integer", example: 1)
                ]
            )
        ),
        tags: ["Games"],
        responses: [
            new OA\Response(response: 201, description: "Juego creado"),
            new OA\Response(response: 422, description: "Error de validación")
        ]
    )]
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
    #[OA\Get(
    path: "/games/{id}",
    summary: "Mostrar un juego específico",
    tags: ["Games"],
    parameters: [new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))],
    responses: [
    new OA\Response(response: 200, description: "Detalles del juego"),
    new OA\Response(response: 404, description: "No encontrado")
    ]
    )]
    public function show($id)
    {
        $game = Game::find($id);
        if (!$game) {
            return response()->json(['message' => 'Game no encontrado'], 404);
        }
        return response()->json($game->load(["empresa","plataforms"]), 200);
    }

    #[OA\Put(
        path: "/games/{id}",
        summary: "Actualizar un juego",
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(ref: "#/components/schemas/Games")
        ),
        tags: ["Games"],
        parameters: [new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))],
        responses: [
            new OA\Response(response: 200, description: "Juego actualizado"),
            new OA\Response(response: 404, description: "No encontrado")
        ]
    )]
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

    #[OA\Delete(
        path: "/games/{id}",
        summary: "Eliminar un juego",
        tags: ["Games"],
        parameters: [new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))],
        responses: [
            new OA\Response(response: 200, description: "Juego eliminado"),
            new OA\Response(response: 404, description: "No encontrado")
        ]
    )]
    public function destroy($id)
    {
        $game = Game::find($id);
        if (!$game) {
            return response()->json(['message' => 'Game no encontrado'], 404);
        }
        return response()->json($game->delete(), 200);
    }

    #[OA\Put(
        path: "/games/{id}/asignar-empresa",
        summary: "Asignar una empresa desarrolladora a un juego",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "empresa_id", description: "ID de la empresa existente", type: "integer", example: 1)
                ]
            )
        ),
        tags: ["Games"],
        parameters: [
            new OA\Parameter(
                name: "id",
                description: "ID del juego",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Empresa asignada correctamente"
            ),
            new OA\Response(
                response: 404,
                description: "El juego no existe"
            ),
            new OA\Response(
                response: 422,
                description: "Error de validación (la empresa no existe)"
            )
        ]
    )]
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
    #[OA\Post(
        path: "/games/{id}/asignar-plataforma",
        summary: "Asignar plataformas a un juego",
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "plataforms", type: "array", items: new OA\Items(type: "integer"), example: [1, 2])
                ]
            )
        ),
        tags: ["Games"],
        parameters: [new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))],
        responses: [
            new OA\Response(response: 200, description: "Plataformas vinculadas")
        ]
    )]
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

    #[OA\Get(
        path: "/games/recientes",
        summary: "Obtener los 5 juegos más recientes",
        tags: ["Games"],
        responses: [
            new OA\Response(response: 200, description: "Lista de juegos recientes")
        ]
    )]
    public function recientes(){
        $game = Game::orderBy('fecha_lanzamiento','desc')->take(5)->get();
        return response()->json($game);
    }
}
