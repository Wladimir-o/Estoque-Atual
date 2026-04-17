<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Produto extends Model
{
    protected $fillable = [
        'id_categoria',
        'nome',
        'descricao',
        'numero_tombamento',
        'user_id',
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'id_categoria');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function movimentacoes()
    {
        return $this->hasMany(Movimentacao::class, 'id_produto');
    }
}
