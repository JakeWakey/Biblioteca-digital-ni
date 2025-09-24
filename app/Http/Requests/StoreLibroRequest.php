<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLibroRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titulo' => 'required|string',
            'autor' => 'required|string',
            'isbn' => 'nullable|string',
            'anio_publicacion' => 'nullable|integer',
        ];
    }
}