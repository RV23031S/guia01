<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Categoria extends Model
{
    protected $table = 'categorias';
    protected $fillable = ['nombre'];

    // Una categoría tiene muchos libros
    public function libros()
    {
        return $this->hasMany(Libro::class, 'id_categoria');
    }

    public $timestamps = false;
}