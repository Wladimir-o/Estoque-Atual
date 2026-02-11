<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NoticiaPhoto extends Model
{
    use HasFactory;


   protected $fillable = [
    'tipo',
    'arquivo',
    'noticias_id',
];
}
