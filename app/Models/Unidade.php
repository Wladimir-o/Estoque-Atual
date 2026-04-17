<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unidade extends Model
{
    protected $fillable = [
        'nome',
        'ativo',
    ];

    public function movimentacoes()
    {
        return $this->hasMany(Movimentacao::class, 'id_unidade');
    }
}
