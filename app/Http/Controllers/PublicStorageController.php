<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Serves public-disk images (sliders, logos, photos) when the
 * public/storage symlink is missing, as on Hostinger without SSH.
 * With the symlink in place the web server answers first and this never runs.
 */
class PublicStorageController extends Controller
{
    public function __invoke(string $path): StreamedResponse
    {
        $disk = Storage::disk('public');

        abort_if(str_contains($path, '..') || ! $disk->exists($path), 404);

        return $disk->response($path, null, ['Cache-Control' => 'public, max-age=604800']);
    }
}
