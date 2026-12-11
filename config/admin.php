<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Usuario administrador inicial
    |--------------------------------------------------------------------------
    |
    | Estos valores se usan únicamente al ejecutar los seeders. La contraseña
    | nunca se guarda en el repositorio; se define en el entorno del servidor.
    |
    */

    'nombre' => env('ADMIN_NOMBRE', 'Cristian Humberto'),
    'apellido' => env('ADMIN_APELLIDO', 'Flores Castillo'),
    'email' => env('ADMIN_EMAIL'),
    'username' => env('ADMIN_USERNAME'),
    'password' => env('ADMIN_PASSWORD'),
    'fecha_nacimiento' => env('ADMIN_FECHA_NACIMIENTO', '1995-07-14'),
    'telefono' => env('ADMIN_TELEFONO', '65633276'),
    'telefono2' => env('ADMIN_TELEFONO2', '67120168'),
    'direccion' => env('ADMIN_DIRECCION', 'El Alto, La Paz, Bolivia'),

];
