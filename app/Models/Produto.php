<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Estoque;
class Produto extends Model
{
    protected $fillable = [
        'nome', 'codigo_produto', 'categoria', 'preco', 'temperatura', 'data_validade', 'data_cadastro'
    ];

    public function estoque(){
        return $this->hasOne(Estoque::class);
    }
}
