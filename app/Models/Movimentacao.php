<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Movimentacao extends Model
{
    protected $table = 'movimentacoes';

    protected $fillable = [
        'id_produto',
        'id_unidade',
        'tipo',
        'quantidade',
        'numero_sei',
        'descricao',
        'user_id',
    ];

    public function produto()
    {
        return $this->belongsTo(Produto::class, 'id_produto');
    }

    public function unidade()
    {
        return $this->belongsTo(Unidade::class, 'id_unidade');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
