<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Noticia extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'text',
        'author_id',
    ];

    public function arquivos()
    {
        return $this->hasMany("App\Models\NoticiaPhoto", "noticias_id");
    }

}
