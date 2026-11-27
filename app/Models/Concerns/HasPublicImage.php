<?php

namespace App\Models\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Photo stockée dans public/ (servie directement, sans `storage:link`).
 *
 * Le modèle déclare `public const UPLOAD_DIR = 'images/…/uploads';` et une colonne `image`
 * contenant un chemin relatif à public/. Seules les photos envoyées depuis l'admin
 * (dans UPLOAD_DIR) peuvent être supprimées : les images d'origine du site sont protégées.
 */
trait HasPublicImage
{
    public function getImageUrlAttribute(): ?string
    {
        if (blank($this->image)) {
            return null;
        }

        // Les noms de fichiers peuvent contenir des espaces ou des accents.
        return asset(implode('/', array_map('rawurlencode', explode('/', $this->image))));
    }

    public function hasUploadedImage(): bool
    {
        return filled($this->image) && Str::startsWith($this->image, static::UPLOAD_DIR . '/');
    }

    public function deleteUploadedImage(): void
    {
        if ($this->hasUploadedImage()) {
            File::delete(public_path($this->image));
        }
    }

    /** Range le fichier dans UPLOAD_DIR et renvoie le chemin à enregistrer en base. */
    public static function storeUploadedImage(UploadedFile $file, string $name): string
    {
        $dir = public_path(static::UPLOAD_DIR);
        File::ensureDirectoryExists($dir);

        $filename = (Str::slug($name) ?: 'image') . '-' . now()->format('YmdHis') . '-' . Str::lower(Str::random(4))
            . '.' . strtolower($file->getClientOriginalExtension());
        $file->move($dir, $filename);

        return static::UPLOAD_DIR . '/' . $filename;
    }
}
