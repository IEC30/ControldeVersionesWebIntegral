<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    protected $table = 'productos';
    protected $fillable = [
        'nombre', 
        'descripcion', 
        'precio'
    ];
}
