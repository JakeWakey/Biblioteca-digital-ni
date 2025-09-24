<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use Illuminate\Http\Request;
use App\Http\Resources\LibroResource;

class LibroController extends Controller
{
    public function index(Request $request)
    {
        $query = Libro::query();

        if ($s = $request->query('search')) {
            $query->where('titulo', 'like', "%$s%")
                  ->orWhere('autor', 'like', "%$s%");
        }

        return LibroResource::collection($query->orderBy('libro_id', 'desc')->paginate(5));
    }

    public function show(Libro $libro)
    {
        return new LibroResource($libro);
    }
}
