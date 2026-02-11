<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agravo extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'ativo'
    ];

    public function arquivos()
    {
        return $this->hasMany("App\Models\AgravoPhoto", "agravo_id");
    }


    /*public function search ($filter=null){


        $result = $this->where(function ($query) use ($filter){
        
        ifn($filter)
        $query-> where ('name', '=', $filter);
        
        }
        ->paginate();


*/
}
