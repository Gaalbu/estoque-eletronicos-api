<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{

    //formatação da resposta da API 
    public function toArray(Request $request): array
    {
        return[
            'id' => $this->id,
            'nome_do_item' => $this->nome,
            'fabricante' => $this->marca,
            'sn' => $this->numero_serie,
            'em_estoque' => $this->quantidade,
            'preco_unitario' => 'R$ ' . number_format($this->preco, 2, ',', '.')
        ];
    }
}
