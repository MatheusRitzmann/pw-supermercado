<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Categoria;

class Produto extends Model
{
    protected $fillable = ['nome', 'valor', 'estoque', 'categoria_id'];
    use HasFactory;

    function categoria(){
        return $this->belongsTo(Categoria::class);
    }
}
