<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        
        
    ];

    public function arquivos()
    {
        return $this->hasMany("App\Models\CategoriaPhoto", "categoria_id");
    }




    /*public function search ($filter=null){


        $result = $this->where(function ($query) use ($filter){
        
        ifn($filter)
        $query-> where ('name', '=', $filter);
        
        }
        ->paginate();


*/
}
