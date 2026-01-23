<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    //precisa de validação, logo é true
    public function authorize(): bool
    {
        return true; 
    }

    public function rules(): array
    {
        
        $produto = $this->route('produto');

        // se injetou: pega o id. Do contrário, é o número
        $id = is_object($produto) ? $produto->id : $produto;

        $uniqueRule = 'required|unique:products,numero_serie';
        if($id){
            $uniqueRule .= ',' . $id;
        }

        return [
            'nome'         => 'required|string|max:255',
            'marca'        => 'required|string',
            'numero_serie' => $uniqueRule,
            'quantidade'   => 'required|integer|min:1',
            'preco'        => 'required|numeric|min:0',
        ];
    }
}