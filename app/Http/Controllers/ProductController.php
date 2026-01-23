<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Http\Requests\ProductRequest;
use App\Http\Resources\ProductResource;
use Illuminate\Http\Request;

class ProductController extends Controller {
    
    // lista todos os produtos em estoque (collection)
    public function index() {
        return ProductResource::collection(Product::all());
    }

    
    //isso aqui cria um novo request (post) p/ api de um produto
    public function store(ProductRequest $request) {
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

    // procura por id e da um toArray(formatado em ProductResource) nele
    public function show (Product $produto)
    {
        return new ProductResource($produto);
    }

    // procura o id, retorna 404 se não achar
    public function update(ProductRequest $request, Product $produto)
    {
        
        $produto->update($request->validated());

        return new ProductResource($produto);
    }

    // destrói por id procurado automaticamente pelo Laravel
    public function destroy(Product $produto){
        $produto->delete();
        return response()->json(null, 204);
    }
}