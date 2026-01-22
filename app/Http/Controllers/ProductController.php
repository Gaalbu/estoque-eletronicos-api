<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller {
    public function index() {
        return Product::all();
    }

    
    //Isso aqui cria um novo request (post) p/ api de um produto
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

    public function show (Product $product){
        return new ProductResource($product);
    }

    public function update(ProductRequest $request, Product $product){
        $product->update($request->validated());
        return new ProductResource($product);
    }

    public function destroy(Product $product){
        $product->delete();
        return response()->json(['message' => 'Deletado com sucesso'], 204);
    }
}