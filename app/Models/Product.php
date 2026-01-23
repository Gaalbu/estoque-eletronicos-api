<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['nome', 'marca', 'numero_serie', 'quantidade', 'preco'];
}
