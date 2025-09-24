<?php

namespace App\Http\Controllers;

use App\Models\Prestamo;
use Illuminate\Http\Request;
use App\Http\Resources\PrestamoResource;

class PrestamoController extends Controller
{
    public function index(Request $request)
    {
        $query = Prestamo::query();

        if ($s = $request->query('search')) {
            $query->where('fecha_prestamo', 'like', "%$s%")
                  ->orWhere('fecha_devolucion_esperada', 'like', "%$s%")
                  ->orWhere('estado', 'like', "%$s%");
        }

        return PrestamoResource::collection($query->orderBy('prestamo_id', 'desc')->paginate(5));
    }

    public function show(Prestamo $prestamo)
    {
        return new PrestamoResource($prestamo);
    }
}
