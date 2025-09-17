<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Producto extends Model
{
    use HasFactory;

    public $table = 'productos';

    // Agregamos 'stock' aquí
    public $fillable = [
        'nombre',
        'precio',
        'stock',
    ];

    protected $casts = [
        'nombre' => 'string',
        'precio' => 'integer',
        'stock'  => 'integer', // lo casteamos también
    ];

    public static $rules = [
        'nombre' => 'required|string|max:255',
        'precio' => 'required|integer|min:0',
        'stock'  => 'required|integer|min:0', // lo agregamos a las validaciones
    ];
}
