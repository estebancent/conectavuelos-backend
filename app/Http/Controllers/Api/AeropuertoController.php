<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


use App\Models\Aeropuerto;
use Illuminate\Support\Facades\DB;
class AeropuertoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        // Traemos el aeropuerto con su ciudad y la provincia de esa ciudad (Eager Loading)
            // Eager loading: Aeropuerto -> Ciudad -> Provincia -> Pais
            return Aeropuerto::where('is_active', true)
                ->with('ciudad.provincia.pais')
                ->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
