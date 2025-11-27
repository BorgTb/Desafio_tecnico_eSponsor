<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Creador extends Model
{
    use HasFactory;

    // Especifica la tabla si el nombre no sigue la convención
    protected $table = 'creadores';

    // Los campos que se pueden asignar masivamente
    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'bio',
        'avatar',
    ];

    /**
     * Un creador tiene muchos apoyos.
     */
    public function apoyos()
    {
        return $this->hasMany(Apoyo::class);
    }

    /**
     * Un creador tiene muchos links.
     */
    public function links()
    {
        return $this->hasMany(Link::class)->orderBy('order');
    }

    /**
     * Relación inversa: un creador pertenece a un usuario.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
