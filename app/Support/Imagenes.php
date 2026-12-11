<?php

namespace App\Support;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class Imagenes
{
    /**
     * Resolve the public URL for an uploaded image.
     *
     * It first checks the legacy public/assets/img location (seeded images
     * and uploads made before the storage refactor) and then the public
     * storage disk, which can be mounted on a persistent Railway volume.
     */
    public static function url(?string $archivo, string $carpeta): ?string
    {
        if (! $archivo) {
            return null;
        }

        $rutaPublica = public_path('assets/img/'.$carpeta.'/'.$archivo);

        if (File::exists($rutaPublica)) {
            return asset('assets/img/'.$carpeta.'/'.$archivo);
        }

        if (Storage::disk('public')->exists($carpeta.'/'.$archivo)) {
            return Storage::disk('public')->url($carpeta.'/'.$archivo);
        }

        return asset('assets/img/'.$carpeta.'/'.$archivo);
    }
}
