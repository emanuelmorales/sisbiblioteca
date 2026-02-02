<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prestamo extends Model
{
    use HasFactory;

    protected $fillable = [
        'estudiante_id',
        'libro_id',
        'fecha_prestamo',
        'fecha_devolucion',
        'estado',
    ];

    // un prestamos pertenece a un estudiante
    public function Estudiante()
    {
        return $this->belongsTo(Estudiante::class);
    }

    // un prestamos pertenee a un libro
    public function Libro()
    {
        return $this->belongsTo(Libro::class);
    }
}
