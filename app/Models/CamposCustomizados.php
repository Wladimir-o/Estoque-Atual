<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CamposCustomizados extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'id_agravo',
        'nome_campo',
        'obrigatorio',
        'tipo_do_campo',
        'opcoes_resposta',    
    ];

    
    /*public function search ($filter=null){


        $result = $this->where(function ($query) use ($filter){
        
        ifn($filter)
        $query-> where ('name', '=', $filter);
        
        }
        ->paginate();


*/
}
