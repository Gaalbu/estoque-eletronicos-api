<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    //Precisa de validação (true)?
    public function authorize(): bool
    {
        return true; 
    }

    public function rules(): array
    {
        
        $produto = $this->route('produto');

        // se injetou: pega o id. Do contrário, é o número
        $id = is_object($produto) ? $produto->id : $produto;

        return [
            'nome'         => 'required|string|max:255',
            'marca'        => 'required|string',
            'numero_serie' => 'required|unique:products,numero_serie,' . $id,
            'quantidade'   => 'required|integer|min:0',
            'preco'        => 'required|numeric|min:0',
        ];
    }
}