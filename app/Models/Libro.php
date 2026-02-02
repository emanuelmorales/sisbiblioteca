<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    use HasFactory;
    protected $fillable = [
        'titulo',
        'autor',
        'editorial',
        'cantidad',
    ];

    // definir la relacion con prestamos de uno a muchos
    protected function prestamos()
    {
        return $this->hasMany(Prestamo::class);
    }
}
