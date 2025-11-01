<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HeaderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{
    $header = \App\Models\Header::first();
    $url = $header && $header->logo_path
        ? asset(\Illuminate\Support\Facades\Storage::url($header->logo_path))
        : null;

    return response()->json(['logo_url' => $url]);
}


    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    $request->validate([
        'logo' => 'required|image|max:2048'
    ]);

    $path = $request->file('logo')->store('logo', 'public');

    $header = \App\Models\Header::firstOrCreate([]);
    $header->logo_path = $path;
    $header->save();

    return response()->json(['logo_url' => asset(\Illuminate\Support\Facades\Storage::url($path))]);
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}