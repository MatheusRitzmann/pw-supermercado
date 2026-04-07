<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Models\Produto;

class Categoria extends Model
{
    protected $fillable = ['nome'];
    use HasFactory;

    function produtos(){
        return $this->hasMany(Produto::class);
    }
}
