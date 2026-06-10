<?php

namespace App\Http\Controllers\Api;

use App\Models\MetodoPago;
use App\Http\Controllers\Controller;
use App\Services\AsientoService;
use Illuminate\Http\JsonResponse;
use App\Models\Asiento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MetodoPagoController extends Controller
{
    public function index()
    {
        $metodos = MetodoPago::select('id', 'name')->get();
        return response()->json($metodos, 200);
    }
}
