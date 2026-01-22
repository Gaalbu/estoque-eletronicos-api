<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    //Atualizado para que tenha de fato uma validação(true)
    public function authorize(): bool
    {
        return true;
    }

    //Aqui vou detalhar cada regra, o que precisa.
    //É rodado toda vez que há uma validação dentro do código
    public function rules(): array
    {
        return [
            'nome' => 'required|string|max:255',
            'marca' => 'required|string',
            'numero_serie' => 'required|string|unique:products, numero_serie', . $this->product?->id,
            'quantidade' => 'required|integer|min:0',
            'preco' => 'required|numeric|min:0',
        ];
    }
}
