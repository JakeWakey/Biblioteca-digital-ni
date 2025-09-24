<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePrestamoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'libro_id' => 'required|integer',
            'usuario_id' => 'required|integer',
            'fecha_prestamo' => 'required|date',
            'fecha_devolucion_esperada' => 'nullable|date',
            'estado' => 'nullable|string',
        ];
    }
}
