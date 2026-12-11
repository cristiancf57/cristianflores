<?php

namespace App\Models;

use App\Support\Imagenes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Servicio extends Model
{
    use HasFactory;

    protected $table = 'servicios';

    protected $fillable = [
        'titulo',
        'descripcion',
        'icono',
        'imagen',
        'url',
        'estado',
        'orden',
        'usuario_id',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class);
    }

    public function enlaces(): HasMany
    {
        return $this->hasMany(ServicioEnlace::class)->orderBy('orden')->orderBy('id');
    }

    public function scopeActivos($query)
    {
        return $query->where('estado', 'activo');
    }

    public function getImagenUrlAttribute(): ?string
    {
        return Imagenes::url($this->imagen, 'servicios');
    }
}
