<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Libro extends Model
{
    protected $table = 'libros';

    //Campos a llenar masivamente
    protected $fillable = [
        'titulo',
        'anio_publicacion',
        'id_categoria'
    ];

    //Un libro pertenece a una categoria
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'id_categoria');
    }

    //Un libro puede tener muchos autores
    public function autores()
    {
        return $this->belongsToMany(Autor::class, 'libro_autor', 'id_libro', 'id_autor');
    }

    public $timestamps = false;
}