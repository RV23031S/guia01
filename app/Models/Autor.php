<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Autor extends Model
{
        
    protected $table = 'Autores';
    protected $fillable = ['nombre'];

    //Un autor puede tener muchos libros
    public function libros()
    {
        return $this->belongsToMany(Libro::class, 'libro_autor', 'id_autor', 'id_libro');
    }

    public $timestamps = false;
}