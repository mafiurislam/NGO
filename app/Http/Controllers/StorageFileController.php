<?php

namespace App\Http\Controllers;

class StorageFileController extends Controller
{
    /**
     * Serve public storage files when the storage symlink is unavailable on shared hosting.
     */
    public function __invoke(string $path)
    {
        $base = realpath(storage_path('app/public'));
        $full = $base ? realpath($base . DIRECTORY_SEPARATOR . $path) : false;

        if (!$base || !$full || !str_starts_with($full, $base . DIRECTORY_SEPARATOR) || !is_file($full)) {
            abort(404);
        }

        $mime = str_ends_with(strtolower($full), '.svg')
            ? 'image/svg+xml'
            : (mime_content_type($full) ?: 'application/octet-stream');

        return response()->file($full, ['Content-Type' => $mime]);
    }
}
