<?php

namespace App\Http\Controllers\Media;

use App\Http\Controllers\Controller;
use App\Models\AnimalPhoto;
use Illuminate\Http\Response;

class AnimalPhotoController extends Controller
{
    /**
     * Serve an uploaded photo directly from its database record. Unlike
     * /storage/... files this works on every Vercel container instance.
     */
    public function show(AnimalPhoto $photo): Response
    {
        abort_if($photo->photo_data === null, 404);

        $bytes = base64_decode((string) $photo->photo_data, true);

        abort_if($bytes === false, 404);

        $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $mime = in_array($photo->mime_type, $allowed, true)
            ? $photo->mime_type
            : 'application/octet-stream';

        return response($bytes, 200, [
            'Content-Type' => $mime,
            'Cache-Control' => 'public, max-age=31536000, immutable',
            'X-Content-Type-Options' => 'nosniff',
            'Content-Disposition' => 'inline',
        ]);
    }
}
