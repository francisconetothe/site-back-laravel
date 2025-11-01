<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\QuemSomos;
use Illuminate\Http\Request;

class QuemSomosController extends Controller
{
    public function index()
    {
        $info = QuemSomos::first();

        return response()->json([
            'titulo' => $info?->titulo,
            'texto' => $info?->texto,
        ]);
    }

    public function store(Request $request)
{
    $request->validate([
        'titulo' => 'required|string|max:255',
        'texto' => 'required|string',
    ]);

    $quemSomos = QuemSomos::create([
        'titulo' => $request->titulo,
        'texto' => $request->texto,
    ]);

    return response()->json([
        'id' => $quemSomos->id,
        'titulo' => $quemSomos->titulo,
        'texto' => $quemSomos->texto,
    ]);
}
}