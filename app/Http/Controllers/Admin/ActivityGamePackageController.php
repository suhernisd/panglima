<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\ActivityGameSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;
use ZipArchive;

class ActivityGamePackageController extends Controller
{
    private const MAX_ZIP_SIZE = 51200; // 50 MB
    private const MAX_ENTRIES = 500;
    private const MAX_TOTAL_SIZE = 209715200; // 200 MB
    private const MAX_FILE_SIZE = 52428800; // 50 MB
    private const MAX_COMPRESSION_RATIO = 100;
    private const MAX_ENTRY_FILE_SIZE = 2097152; // 2 MB

    private const BLOCKED_EXTENSIONS = [
        'php', 'php3', 'php4', 'php5', 'php7', 'php8',
        'phtml', 'phar', 'phps',
        'cgi', 'pl', 'py', 'sh',
        'exe', 'dll', 'bat', 'cmd', 'com',
        'msi', 'scr', 'ps1', 'vbs', 'jar',
    ];

    public function upload(Request $request, Activity $activity)
    {
        // Hanya Super Admin yang memiliki izin games.package.manage.
        abort_unless(
            $request->user()?->hasPermissionTo('games.package.manage'),
            403,
            'Hanya Super Admin yang dapat mengelola paket game.'
        );

        abort_unless($activity->type === 'game', 404);

        $validated = $request->validate([
            'package' => [
                'required',
                'file',
                'max:' . self::MAX_ZIP_SIZE,
            ],
        ], [
            'package.required' => 'Pilih file ZIP game terlebih dahulu.',
            'package.file' => 'File yang diunggah tidak valid.',
            'package.max' => 'Ukuran paket maksimal 50 MB.',
        ]);

        if (!class_exists(ZipArchive::class)) {
            return back()->withErrors([
                'package' => 'Ekstensi PHP ZIP belum aktif. Aktifkan ZipArchive pada konfigurasi PHP.'
            ]);
        }

        if (!class_exists(\finfo::class)) {
            return back()->withErrors([
                'package' => 'Ekstensi PHP Fileinfo belum aktif.'
            ]);
        }

        $file = $validated['package'];
        $originalExtension = strtolower($file->getClientOriginalExtension());

        if ($originalExtension !== 'zip') {
            return back()->withErrors([
                'package' => 'File harus menggunakan ekstensi ZIP.'
            ]);
        }

        // Periksa MIME berdasarkan isi file, bukan nama file.
        $mime = (new \finfo(FILEINFO_MIME_TYPE))
            ->file($file->getRealPath());

        $allowedMimes = [
            'application/zip',
            'application/x-zip',
            'application/x-zip-compressed',
            'application/octet-stream',
        ];

        if (!in_array($mime, $allowedMimes, true)) {
            return back()->withErrors([
                'package' => 'Isi file tidak terdeteksi sebagai arsip ZIP yang valid.'
            ]);
        }

        $zip = new ZipArchive();

        if ($zip->open($file->getRealPath()) !== true) {
            return back()->withErrors([
                'package' => 'File ZIP rusak atau tidak dapat dibuka.'
            ]);
        }

        $validationError = null;
        $totalSize = 0;
        $entryFileFound = false;
        $entryFileSize = 0;
        $seenPaths = [];

        try {
            if ($zip->numFiles < 1 || $zip->numFiles > self::MAX_ENTRIES) {
                $validationError = 'Jumlah file dalam ZIP harus antara 1 sampai 500.';
            }

            for ($i = 0; !$validationError && $i < $zip->numFiles; $i++) {
                $stat = $zip->statIndex($i);

                if (!$stat || !isset($stat['name'])) {
                    $validationError = 'Struktur arsip ZIP tidak valid.';
                    break;
                }

                $name = $stat['name'];
                $size = (int) ($stat['size'] ?? 0);
                $compressedSize = (int) ($stat['comp_size'] ?? 0);

                // Validasi nama dan path.
                if (
                    $name === '' ||
                    str_contains($name, "\0") ||
                    str_contains($name, '\\') ||
                    preg_match('/[\x00-\x1F\x7F]/', $name) ||
                    str_starts_with($name, '/') ||
                    str_starts_with($name, '//') ||
                    preg_match('/^[A-Za-z]:/', $name)
                ) {
                    $validationError = 'Paket mengandung nama file atau path yang tidak aman.';
                    break;
                }

                $isDirectory = str_ends_with($name, '/');
                $normalizedName = rtrim($name, '/');
                $segments = explode('/', $normalizedName);

                foreach ($segments as $segment) {
                    if (
                        $segment === '' ||
                        $segment === '.' ||
                        $segment === '..' ||
                        str_contains($segment, ':')
                    ) {
                        $validationError = 'Paket mengandung path traversal atau nama path yang tidak diizinkan.';
                        break 2;
                    }
                }

                // Tolak path duplikat tanpa membedakan huruf besar/kecil.
                $pathKey = strtolower($normalizedName);

                if (isset($seenPaths[$pathKey])) {
                    $validationError = 'Paket mengandung nama file atau folder duplikat.';
                    break;
                }

                $seenPaths[$pathKey] = true;

                // Tolak symbolic link.
                $opsys = 0;
                $attributes = 0;

                if ($zip->getExternalAttributesIndex($i, $opsys, $attributes)) {
                    if ($opsys === ZipArchive::OPSYS_UNIX) {
                        $fileType = ($attributes >> 16) & 0170000;

                        if ($fileType === 0120000) {
                            $validationError = 'Paket tidak boleh mengandung symbolic link.';
                            break;
                        }
                    }
                }

                // Tolak file terenkripsi.
                if (
                    isset($stat['encryption_method']) &&
                    defined(ZipArchive::class . '::EM_NONE') &&
                    $stat['encryption_method'] !== ZipArchive::EM_NONE
                ) {
                    $validationError = 'Paket ZIP terenkripsi tidak diperbolehkan.';
                    break;
                }

                if ($isDirectory) {
                    continue;
                }

                // Validasi ukuran setiap file.
                if ($size < 0 || $size > self::MAX_FILE_SIZE) {
                    $validationError = 'Ada file dalam paket yang melebihi batas 50 MB.';
                    break;
                }

                $totalSize += $size;

                if ($totalSize > self::MAX_TOTAL_SIZE) {
                    $validationError = 'Total ukuran isi ZIP melebihi batas 200 MB.';
                    break;
                }

                // Deteksi rasio kompresi yang mencurigakan.
                if ($size > 1024 * 1024) {
                    if ($compressedSize <= 0) {
                        $validationError = 'Paket memiliki ukuran kompresi yang tidak valid.';
                        break;
                    }

                    $ratio = $size / $compressedSize;

                    if ($ratio > self::MAX_COMPRESSION_RATIO) {
                        $validationError = 'Paket memiliki rasio kompresi yang mencurigakan (potensi ZIP bomb).';
                        break;
                    }
                }

                $extension = strtolower(
                    pathinfo($normalizedName, PATHINFO_EXTENSION)
                );

                if (in_array($extension, self::BLOCKED_EXTENSIONS, true)) {
                    $validationError = 'Paket mengandung file executable atau server-side yang dilarang: ' . $normalizedName;
                    break;
                }

                // index.html wajib berada langsung di root ZIP.
                if ($normalizedName === 'index.html') {
                    $entryFileFound = true;
                    $entryFileSize = $size;
                }

                // Tolak file HTML yang menyisipkan tag PHP.
                if (
                    in_array($extension, ['html', 'htm'], true) &&
                    $size <= self::MAX_ENTRY_FILE_SIZE
                ) {
                    $content = $zip->getFromIndex($i);

                    if (
                        $content === false ||
                        preg_match('/<\?(?:php|=)/i', $content)
                    ) {
                        $validationError = 'File HTML mengandung tag PHP atau tidak dapat dibaca.';
                        break;
                    }
                }
            }

            if (!$validationError && !$entryFileFound) {
                $validationError = 'File index.html wajib berada langsung di root ZIP.';
            }

            if (!$validationError && $entryFileSize < 1) {
                $validationError = 'File index.html tidak boleh kosong.';
            }
        } finally {
            $zip->close();
        }

        if ($validationError) {
            return back()->withErrors([
                'package' => $validationError
            ]);
        }

        $setting = ActivityGameSetting::firstOrCreate(
            ['activity_id' => $activity->id],
            [
                'game_engine' => 'html5',
                'game_version' => '1.0.0',
                'entry_file' => 'index.html',
                'package_status' => 'quarantined',
            ]
        );

        $oldPackagePath = $setting->package_path;

        $directory = 'panglima-games/' . $activity->id;
        $filename = Str::uuid() . '.zip';

        $storedPath = null;

        try {
            $storedPath = Storage::disk('local')->putFileAs(
                $directory,
                $file,
                $filename
            );

            if (!$storedPath) {
                throw new \RuntimeException('Gagal menyimpan file ZIP.');
            }

            $checksum = hash_file('sha256', $file->getRealPath());

            if (!$checksum) {
                throw new \RuntimeException('Gagal menghitung checksum paket.');
            }

            DB::transaction(function () use (
                $setting,
                $storedPath,
                $checksum,
                $request
            ) {
                $setting->update([
                    'package_path' => $storedPath,
                    'extracted_path' => null,
                    'package_checksum' => $checksum,
                    'package_status' => 'quarantined',
                    'entry_file' => 'index.html',
                    'uploaded_by' => $request->user()->id,
                    'uploaded_at' => now(),
                ]);
            });

            // Hapus paket lama setelah paket baru tersimpan.
            if ($oldPackagePath && $oldPackagePath !== $storedPath) {
                Storage::disk('local')->delete($oldPackagePath);
            }
        } catch (Throwable $e) {
            if ($storedPath) {
                Storage::disk('local')->delete($storedPath);
            }

            report($e);

            return back()->withErrors([
                'package' => 'Terjadi kesalahan saat menyimpan paket game. Paket lama tetap dipertahankan.'
            ]);
        }

        return redirect()
            ->route('admin.activities.games.edit', $activity)
            ->with(
                'success',
                'Paket berhasil diunggah dan lolos pemeriksaan struktur awal. Status tetap KARANTINA sampai pemeriksaan keamanan lanjutan selesai.'
            );
    }
}
