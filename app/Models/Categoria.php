<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $fillable = ['clasificacion'];

    public function gastos()
    {
        return $this->belongsToMany(Gasto::class, 'categoria_gasto_tabla');
    }
}