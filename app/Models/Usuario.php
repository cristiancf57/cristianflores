<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

// use Illuminate\Database\Eloquent\Model;

class Usuario extends Authenticatable
{
    use HasFactory;

    protected $table = 'usuarios';

    protected $fillable = [
        'nombre',
        'apellido',
        'email',
        'username',
        'password',
        'fecha_nacimiento',
        'telefono',
        'telefono2',
        'direccion',
        'perfil',
        'portada',
        'presentacion',
        'descripcion',
        'rol_id', // Agregado para la relación con Rol
    ];

    protected $hidden = [
        'password',
        // 'remember_token',
    ];

    public function rol()
    {
        return $this->belongsTo(Rol::class, 'rol_id');
    }

    public function habilidades()
    {
        return $this->hasMany(Habilidad::class);
    }

    public function certificados()
    {
        return $this->hasMany(Certificado::class);
    }

    public function titulos()
    {
        return $this->hasMany(Titulo::class);
    }

    public function proyectos()
    {
        return $this->hasMany(Proyecto::class);
    }

    public function redes()
    {
        return $this->hasMany(Red::class);
    }

    public function servicios()
    {
        return $this->hasMany(Servicio::class);
    }
}
