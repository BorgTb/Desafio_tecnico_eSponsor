<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Apoyo extends Model
{
    use HasFactory;

    // Especifica la tabla si el nombre no sigue la convención (en este caso es 'apoyos')
    protected $table = 'apoyos';

    // Los campos que se pueden asignar masivamente (Mass Assignment)
    protected $fillable = [
        'creador_id',
        'supporter_name',
        'message',
        'amount',
    ];

    /**
     * Un apoyo pertenece a un creador.
     */
    public function creador()
    {
        return $this->belongsTo(Creador::class);
    }
}
