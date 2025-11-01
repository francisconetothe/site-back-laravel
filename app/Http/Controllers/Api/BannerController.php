<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    public function index()
    {
        $banner = Banner::first();

        $url = $banner && $banner->imagem
            ? asset(Storage::url($banner->imagem))
            : null;

        return response()->json([
            'imagem_url' => $url,
        ]);
    }

    public function store(Request $request)
{
    $request->validate([
        'imagem' => 'required|image|max:3048',
    ]);

    $path = $request->file('imagem')->store('banners', 'public');

    $banner = Banner::create(['imagem' => $path]);

    return response()->json([
        'id' => $banner->id,
        'imagem_url' => asset(Storage::url($path)),
    ]);
}
}