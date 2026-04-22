<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetallePrestamo extends Model
{
    protected $table = 'detalle_prestamos'; 
    protected $fillable = ['id_prestamo', 'id_libro'];

    public $timestamps = false;
}