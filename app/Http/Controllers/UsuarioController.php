<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use App\Http\Resources\UsuarioResource;

class UsuarioController extends Controller
{
    public function index(Request $request)
    {
        $query = Usuario::query();

        if ($s = $request->query('search')) {
            $query->where('nombre', 'like', "%$s%")
                  ->orWhere('email', 'like', "%$s%")
                  ->orWhere('tipo', 'like', "%$s%");
        }

        return UsuarioResource::collection($query->orderBy('usuario_id', 'desc')->paginate(5));
    }

    public function show(Usuario $usuario)
    {
        return new UsuarioResource($usuario);
    }
}
