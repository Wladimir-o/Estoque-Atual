<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoriasNoticias extends Model
{
    use HasFactory;
    protected $table = 'categorias_noticias';
    protected $fillable = [
        'id_categoria',
        'id_noticia',
        'user_id',
        'created_at',
        'updated_at',
    ];

    
}
