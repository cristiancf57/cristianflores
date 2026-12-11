<?php

namespace App\Models;

use App\Support\Imagenes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proyecto extends Model
{
    use HasFactory;

    protected $table = 'proyectos';

    protected $fillable = [
        'titulo',
        'funcion',
        'fecha_inicio',
        'fecha_fin',
        'url',
        'imagen',
        'descripcion',
        'usuario_id',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }

    public function getImagenUrlAttribute(): string
    {
        return Imagenes::url($this->imagen ?: 'default.jpg', 'portafolio')
            ?? asset('assets/img/portafolio/default.jpg');
    }
}
