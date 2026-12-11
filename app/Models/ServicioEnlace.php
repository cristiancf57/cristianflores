<?php

namespace App\Models;

use App\Support\Imagenes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServicioEnlace extends Model
{
    use HasFactory;

    protected $table = 'servicio_enlaces';

    protected $fillable = [
        'servicio_id',
        'titulo',
        'url',
        'descripcion',
        'imagen',
        'orden',
    ];

    public function servicio(): BelongsTo
    {
        return $this->belongsTo(Servicio::class);
    }

    public function getImagenUrlAttribute(): ?string
    {
        return Imagenes::url($this->imagen, 'servicios/enlaces');
    }
}
