<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller {
    public function index() {
        return Product::all();
    }

    public function store(Request $request) {
        // Validação básica direta no controller para testar rápido
        $data = $request->validate([
            'nome' => 'required',
            'marca' => 'required',
            'numero_serie' => 'required|unique:products',
            'quantidade' => 'required|integer',
            'preco' => 'required|numeric',
        ]);

        return Product::create($data);
    }
}