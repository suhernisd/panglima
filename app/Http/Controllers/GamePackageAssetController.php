<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class GamePackageAssetController extends Controller
{
    public function show(
        Request $request,
        Activity $activity,
        ActivityAttempt $attempt,
        string $path
    ): Response {
        abort_unless(
            $attempt->user_id === $request->user()->id &&
            $attempt->activity_id === $activity->id &&
            $attempt->status === 'in_progress',
            404
        );

        abort_unless(
            $activity->type === 'game' &&
            $activity->status === 'published',
            404
        );

        $setting = $activity->gameSetting;

        abort_unless(
            $setting &&
            $setting->package_status === 'approved' &&
            $setting->extracted_path,
            404
        );

        $path = str_replace('\\', '/', $path);

        abort_if(
            $path === '' ||
            str_starts_with($path, '/') ||
            preg_match('/[\x00-\x1F\x7F:]/', $path),
            404
        );

        $segments = explode('/', $path);

        foreach ($segments as $segment) {
            abort_if(
                $segment === '' ||
                $segment === '.' ||
                $segment === '..',
                404
            );
        }

        $disk = Storage::disk('local');
        $basePath = trim($setting->extracted_path, '/');
        $filePath = $basePath . '/' . implode('/', $segments);

        abort_unless($disk->exists($filePath), 404);
        abort_if($disk->mimeType($filePath) === false, 404);

        $mime = $disk->mimeType($filePath);

        $allowedMimeTypes = [
            'text/html',
            'text/css',
            'text/javascript',
            'application/javascript',
            'application/json',
            'image/png',
            'image/jpeg',
            'image/gif',
            'image/webp',
            'image/svg+xml',
            'image/x-icon',
            'font/woff',
            'font/woff2',
            'application/font-woff',
            'audio/mpeg',
            'audio/ogg',
            'audio/wav',
        ];

        abort_unless(in_array($mime, $allowedMimeTypes, true), 404);


        $contentSecurityPolicy = implode('; ', [
            "default-src 'none'",
            "script-src 'unsafe-inline'",
            "style-src 'unsafe-inline'",
            "img-src data:",
            "font-src data:",
            "media-src data:",
            "connect-src 'none'",
            "object-src 'none'",
            "base-uri 'none'",
            "form-action 'none'",
            "frame-ancestors 'self'",
        ]);

        return response(
            $disk->get($filePath),
            200,
            [
                'Content-Type' => $mime,
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'private, no-store',
                'Content-Security-Policy' => $contentSecurityPolicy,
                'Referrer-Policy' => 'no-referrer',
            ]
        );

    }
}
