<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // 🌟 Cambiado a true para que Laravel permita procesar la actualización
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nombre'       => 'required|string|min:3|max:100',
            'descripcion'  => 'nullable|string|max:500',
            'precio'       => 'required|numeric|min:0.01|max:99999',
            'stock'        => 'required|integer|min:0',
            'categoria_id' => 'nullable|exists:categorias,id',
            'imagen'       => 'nullable|image|mimes:jpg,png,webp|max:2048',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'nombre.required'     => 'El nombre del producto es obligatorio.',
            'nombre.min'          => 'El nombre debe tener al menos :min caracteres.',
            'precio.required'     => 'Debes indicar un precio.',
            'precio.min'          => 'El precio debe ser mayor a cero.',
            'stock.required'      => 'El stock es requerido.',
            'stock.integer'       => 'El stock debe ser un número entero.',
            'stock.min'           => 'El stock no puede ser negativo.',
            'categoria_id.exists' => 'La categoría seleccionada no existe.',
            'imagen.image'        => 'El archivo cargado debe ser una imagen.',
            'imagen.mimes'        => 'La imagen debe ser un formato válido: JPG, PNG o WEBP.',
            'imagen.max'          => 'La imagen no puede superar los 2 MB.',
        ];
    }
}