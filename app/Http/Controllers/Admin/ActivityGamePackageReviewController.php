<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;
use ZipArchive;

class ActivityGamePackageReviewController extends Controller
{
    private const MAX_ENTRIES = 500;
    private const MAX_FILE_SIZE = 52428800; // 50 MB
    private const MAX_TOTAL_SIZE = 209715200; // 200 MB

    private const BLOCKED_EXTENSIONS = [
        'php', 'php3', 'php4', 'php5', 'php7', 'php8',
        'phtml', 'phar', 'cgi', 'py', 'sh',
        'exe', 'dll', 'bat', 'cmd', 'com',
        'msi', 'scr', 'ps1', 'vbs', 'jar',
    ];

    private function authorizeReviewer(Request $request): void
    {
        abort_unless(
            $request->user()?->hasPermissionTo('games.package.manage'),
            403,
            'Hanya Super Admin yang dapat memeriksa paket game.'
        );
    }

    /**
     * Ekstraksi ZIP ke penyimpanan privat.
     */
    private function extractPackage(Activity $activity, string $packagePath): string
    {
        $disk = Storage::disk('local');

        if (!$disk->exists($packagePath)) {
            throw new RuntimeException('File ZIP tidak ditemukan.');
        }

        $zip = new ZipArchive();

        $zipPath = $disk->path($packagePath);

        $opened = $zip->open($zipPath);

        if ($opened !== true) {
            throw new RuntimeException('Paket ZIP tidak dapat dibuka.');
        }

        $extractPath = 'panglima-games/' . $activity->id
            . '/extracted/' . Str::uuid();

        $absoluteExtractPath = $disk->path($extractPath);

        $totalSize = 0;
        $entryCount = $zip->numFiles;
        $seenPaths = [];
        $hasIndex = false;

        try {
            if ($entryCount < 1 || $entryCount > self::MAX_ENTRIES) {
                throw new RuntimeException(
                    'Jumlah file dalam ZIP tidak memenuhi batas keamanan.'
                );
            }

            File::ensureDirectoryExists($absoluteExtractPath);

            for ($i = 0; $i < $entryCount; $i++) {
                $stat = $zip->statIndex($i);

                if (!$stat || !isset($stat['name'])) {
                    throw new RuntimeException(
                        'Struktur file ZIP tidak valid.'
                    );
                }

                $originalName = $stat['name'];

                $name = str_replace('\\', '/', $originalName);

                if (
                    $name === '' ||
                    str_starts_with($name, '/') ||
                    preg_match('/^[A-Za-z]:/', $name) ||
                    preg_match('/[\x00-\x1F\x7F]/', $name) ||
                    str_contains($name, ':')
                ) {
                    throw new RuntimeException(
                        'Paket memiliki nama file atau direktori yang tidak aman.'
                    );
                }

                $isDirectory = str_ends_with($name, '/');

                $trimmedName = rtrim($name, '/');

                $segments = explode('/', $trimmedName);

                foreach ($segments as $segment) {
                    if (
                        $segment === '' ||
                        $segment === '.' ||
                        $segment === '..'
                    ) {
                        throw new RuntimeException(
                            'Paket memiliki struktur direktori yang tidak aman.'
                        );
                    }
                }

                $normalized = implode('/', $segments);
                $normalizedKey = strtolower($normalized);

                if (isset($seenPaths[$normalizedKey])) {
                    throw new RuntimeException(
                        'Paket memiliki nama file atau direktori duplikat.'
                    );
                }

                $seenPaths[$normalizedKey] = true;

                // Tolak symbolic link.
                if (method_exists($zip, 'getExternalAttributesIndex')) {
                    $opsys = 0;
                    $attributes = 0;

                    if ($zip->getExternalAttributesIndex(
                        $i,
                        $opsys,
                        $attributes
                    )) {
                        $unixMode = ($attributes >> 16) & 0170000;

                        if ($unixMode === 0120000) {
                            throw new RuntimeException(
                                'Paket mengandung symbolic link yang tidak diizinkan.'
                            );
                        }
                    }
                }

                // Tolak file terenkripsi.
                if (method_exists($zip, 'getEncryptionMethodIndex')) {
                    $encryptionMethod = $zip->getEncryptionMethodIndex($i);

                    if (
                        $encryptionMethod !== false &&
                        $encryptionMethod !== ZipArchive::EM_NONE
                    ) {
                        throw new RuntimeException(
                            'Paket terenkripsi tidak diizinkan.'
                        );
                    }
                }

                $destination = $absoluteExtractPath
                    . DIRECTORY_SEPARATOR
                    . str_replace('/', DIRECTORY_SEPARATOR, $normalized);

                if ($isDirectory) {
                    File::ensureDirectoryExists($destination);
                    continue;
                }

                $fileSize = (int) ($stat['size'] ?? 0);
                $compressedSize = (int) ($stat['comp_size'] ?? 0);

                if ($fileSize < 0 || $fileSize > self::MAX_FILE_SIZE) {
                    throw new RuntimeException(
                        'Ukuran salah satu file melebihi batas 50 MB.'
                    );
                }

                $totalSize += $fileSize;

                if ($totalSize > self::MAX_TOTAL_SIZE) {
                    throw new RuntimeException(
                        'Total ukuran hasil ekstraksi melebihi 200 MB.'
                    );
                }

                if (
                    $fileSize > 0 &&
                    $compressedSize > 0 &&
                    ($fileSize / $compressedSize) > 100
                ) {
                    throw new RuntimeException(
                        'Paket memiliki rasio kompresi yang tidak aman.'
                    );
                }

                $extension = strtolower(
                    pathinfo($normalized, PATHINFO_EXTENSION)
                );

                if (in_array($extension, self::BLOCKED_EXTENSIONS, true)) {
                    throw new RuntimeException(
                        'Paket mengandung jenis file yang tidak diizinkan.'
                    );
                }

                $parts = explode('.', basename($normalized));

                foreach (array_slice($parts, 1, -1) as $part) {
                    if (in_array(
                        strtolower($part),
                        self::BLOCKED_EXTENSIONS,
                        true
                    )) {
                        throw new RuntimeException(
                            'Paket mengandung ekstensi file berlapis yang tidak diizinkan.'
                        );
                    }
                }

                if (strtolower($normalized) === 'index.html') {
                    $hasIndex = true;
                }

                File::ensureDirectoryExists(dirname($destination));

                $source = $zip->getStream($originalName);

                if ($source === false) {
                    throw new RuntimeException(
                        'Salah satu file dalam ZIP tidak dapat dibaca.'
                    );
                }

                $target = fopen($destination, 'wb');

                if ($target === false) {
                    fclose($source);

                    throw new RuntimeException(
                        'File hasil ekstraksi tidak dapat disimpan.'
                    );
                }

                try {
                    $copied = stream_copy_to_stream($source, $target);

                    if ($copied === false || $copied !== $fileSize) {
                        throw new RuntimeException(
                            'Hasil ekstraksi tidak sesuai dengan ukuran file.'
                        );
                    }
                } finally {
                    fclose($source);
                    fclose($target);
                }
            }

            if (!$hasIndex) {
                throw new RuntimeException(
                    'File index.html wajib berada langsung di root ZIP.'
                );
            }

            return $extractPath;

        } catch (Throwable $e) {
            $disk->deleteDirectory($extractPath);

            throw $e;

        } finally {
            $zip->close();
        }
    }

    /**
     * Menyetujui paket dan menyiapkannya.
     */
    public function approve(Request $request, Activity $activity)
    {
        $this->authorizeReviewer($request);

        abort_unless($activity->type === 'game', 404);

        $setting = $activity->gameSetting;

        abort_unless(
            $setting && $setting->package_path,
            404,
            'Paket game belum tersedia.'
        );

        abort_unless(
            $setting->package_status === 'quarantined',
            422,
            'Hanya paket dalam karantina yang dapat disetujui.'
        );

        $oldExtractedPath = $setting->extracted_path;

        try {
            $extractPath = $this->extractPackage(
                $activity,
                $setting->package_path
            );

            $setting->update([
                'extracted_path' => $extractPath,
                'entry_file' => 'index.html',
                'package_status' => 'approved',
            ]);

            // Hapus hasil ekstraksi lama setelah persiapan baru berhasil.
            if (
                $oldExtractedPath &&
                $oldExtractedPath !== $extractPath &&
                str_starts_with(
                    $oldExtractedPath,
                    'panglima-games/' . $activity->id . '/extracted/'
                )
            ) {
                Storage::disk('local')->deleteDirectory(
                    $oldExtractedPath
                );
            }

        } catch (Throwable $e) {
            report($e);

            return back()->with(
                'error',
                'Paket belum dapat disetujui: ' . $e->getMessage()
            );
        }

        return back()->with(
            'success',
            'Paket berhasil diperiksa, diekstrak, dan disetujui. Paket siap memasuki tahap publikasi.'
        );
    }

    /**
     * Menolak paket.
     */
    public function reject(Request $request, Activity $activity)
    {
        $this->authorizeReviewer($request);

        abort_unless($activity->type === 'game', 404);

        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:1000'],
        ], [
            'reason.required' => 'Alasan penolakan wajib diisi.',
            'reason.max' => 'Alasan maksimal 1000 karakter.',
        ]);

        $setting = $activity->gameSetting;

        abort_unless(
            $setting && $setting->package_path,
            404,
            'Paket game belum tersedia.'
        );

        abort_unless(
            $setting->package_status === 'quarantined',
            422,
            'Hanya paket dalam karantina yang dapat ditolak.'
        );

        $setting->update([
            'package_status' => 'rejected',
            'extracted_path' => null,
        ]);

        return back()->with(
            'success',
            'Paket game ditolak. Alasan: ' . $validated['reason']
        );
    }
}
