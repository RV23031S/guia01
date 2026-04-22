<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Prestamo extends Model
{
    protected $table = 'prestamos';
    protected $fillable = ['id_usuario', 'fecha_prestamo', 'fecha_devolucion'];

    // El préstamo pertenece a un usuario
    public function usuario()
    {
        return $this->belongsTo(User::class, 'id_usuario');
    }

    // Un préstamo tiene muchos libros (Relación a través de detalle_prestamos)
    public function libros()
    {
        return $this->belongsToMany(Libro::class, 'detalle_prestamos', 'id_prestamo', 'id_libro');
    }

    public $timestamps = false;
}