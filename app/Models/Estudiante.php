<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estudiante extends Model
{
    use HasFactory;
    // definir los campos que se pueden asignar masivamente
    protected $fillable = [
        'nombre',
        'email',
    ];
    // fin definicion

    // definir la relacion con prestamos de uno a muchos
    public function prestamos()
    {
        return $this->hasMany(Prestamo::class); 
    }
    // fin relacion
}
