<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Link extends Model
{
    use HasFactory;

    protected $table = 'links';

    protected $fillable = [
        'creador_id',
        'title',
        'url',
        'order',
    ];

    /**
     * Un link pertenece a un creador.
     */
    public function creador()
    {
        return $this->belongsTo(Creador::class);
    }
}
