<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;

class PortofolioHelper
{
    protected function generateUniqueFileName($directory, $baseName, $extension)
    {
        $fileName = $baseName . '.' . $extension;
        $counter = 1;

        while (Storage::disk('public')->exists($directory . '/' . $fileName)) {
            $fileName = $baseName . '-' . $counter . '.' . $extension;
            $counter++;
        }

        return $fileName;
    }

    protected function optimizeAndSaveImage($imageFile, $directory, $baseName, $maxWidth = 1200, $quality = 80)
    {
        $extension = strtolower($imageFile->getClientOriginalExtension());
        $slugBaseName = Str::slug($baseName);
        $fileName = $this->generateUniqueFileName($directory, $slugBaseName, $extension);

        // Buat ImageManager
        $manager = new ImageManager(new GdDriver());

        // Baca gambar
        $img = $manager->read($imageFile->getRealPath());

        // Resize tanpa merusak rasio
        $img->scale(width: $maxWidth);

        // Simpan ke storage/public
        Storage::disk('public')->put(
            $directory . '/' . $fileName,
            (string) $img->encodeByExtension($extension, $quality)
        );


        return $directory . '/' . $fileName;
    }
}
