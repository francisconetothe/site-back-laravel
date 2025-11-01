<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Foto;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class FotoController extends Controller
{
    public function index()
{
    $fotos = Foto::all()->map(function ($foto) {
        return [
            'id' => $foto->id,
            'imagem_url' => asset(Storage::url($foto->imagem)),
        ];
    });

    return response()->json($fotos);
}

public function store(Request $request)
{
    $request->validate([
        'imagem' => 'required|image|max:5120', // até 5MB
    ]);

    $path = $request->file('imagem')->store('fotos', 'public');

    $foto = Foto::create([
        'imagem' => $path,
    ]);

    return response()->json([
        'id' => $foto->id,
        'imagem_url' => asset(Storage::url($foto->imagem)),
    ]);
}

}