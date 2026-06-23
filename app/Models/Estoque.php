<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Produto;
use Aoo\Models\Movimento;

class Estoque extends Model
{
    protected $fillable = [
        'produto_id', 'num_estoque', 'estoque_atual', 'estoque_min'
    ];

    public function produto() {
        return $this->belongsTo(Produto::class);
    }

    public function movimentos() {
        return $this->hasmany(Movimento::class);
    }
}
