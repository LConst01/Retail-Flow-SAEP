<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Estoque;

class Movimento extends Model
{
    protected $fillable = [
        'estoque_id', 'tipo_movimento', 'quantidade', 'data_movimento'
    ];

    public function estoque() {
        return $this->belongsTo(Estoque::class);
    }
}
