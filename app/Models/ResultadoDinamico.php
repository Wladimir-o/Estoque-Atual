<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResultadoDinamico extends Model
{
    use HasFactory;
    protected $table = 'resultados_dinamicos';
    protected $fillable = [
                    
                    'id_agravo',
                    'id_campo_customizado',
                    'resposta',
                    'id_formulario_dinamico',
                    ];

   
}