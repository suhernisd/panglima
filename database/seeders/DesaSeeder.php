<?php

namespace Database\Seeders;

use App\Models\Desa;
use App\Models\Kecamatan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DesaSeeder extends Seeder
{
    public function run(): void
    {
        // Lokasi CSV sumber asli.
        $path = database_path(
            'seeders/data/diskominfo-od_kode_wilayah_dan_nama_wilayah_desa_kelurahan.csv'
        );

        // Pastikan file tersedia.
        if (!file_exists($path)) {
            throw new RuntimeException(
                'File CSV tidak ditemukan: ' . $path
            );
        }

        $file = fopen($path, 'r');

        if ($file === false) {
            throw new RuntimeException(
                'File CSV tidak dapat dibuka.'
            );
        }

        try {
            // Baca header CSV.
            $headers = fgetcsv($file);

            if (!$headers) {
                throw new RuntimeException(
                    'Header CSV tidak ditemukan.'
                );
            }

            // Hilangkan BOM UTF-8 jika ada.
            $headers[0] = preg_replace(
                '/^\xEF\xBB\xBF/',
                '',
                $headers[0]
            );

            // Rapikan nama kolom.
            $headers = array_map(
                fn ($header) => trim($header),
                $headers
            );

            // Pastikan kolom yang dibutuhkan tersedia.
            $kolomWajib = [
                'kemendagri_kota_nama',
                'kemendagri_kecamatan_kode',
                'kemendagri_kelurahan_kode',
                'kemendagri_kelurahan_nama',
            ];

            foreach ($kolomWajib as $kolom) {
                if (!in_array($kolom, $headers, true)) {
                    throw new RuntimeException(
                        'Kolom CSV tidak ditemukan: ' . $kolom
                    );
                }
            }

            // Ambil kode dan ID kecamatan dari database.
            $kecamatans = Kecamatan::pluck('id', 'kode');

            if ($kecamatans->isEmpty()) {
                throw new RuntimeException(
                    'Data kecamatan belum tersedia. Jalankan KecamatanSeeder terlebih dahulu.'
                );
            }

            $jumlah = 0;
            $jumlahDesa = 0;
            $jumlahKelurahan = 0;

            DB::transaction(function () use (
                $file,
                $headers,
                $kecamatans,
                &$jumlah,
                &$jumlahDesa,
                &$jumlahKelurahan
            ) {
                while (($values = fgetcsv($file)) !== false) {

                    // Lewati baris kosong atau format tidak sesuai.
                    if (count($values) !== count($headers)) {
                        continue;
                    }

                    $row = array_combine($headers, $values);

                    // Hanya ambil Kabupaten Sumedang.
                    $namaKabupaten = strtoupper(
                        trim($row['kemendagri_kota_nama'] ?? '')
                    );

                    if ($namaKabupaten !== 'KAB. SUMEDANG') {
                        continue;
                    }

                    // Ambil kode kecamatan.
                    $kodeKecamatan = preg_replace(
                        '/\D/',
                        '',
                        trim($row['kemendagri_kecamatan_kode'] ?? '')
                    );

                    // Ambil kode desa/kelurahan.
                    $rawKodeWilayah = trim(
                        $row['kemendagri_kelurahan_kode'] ?? ''
                    );

                    $kodeWilayah = preg_replace(
                        '/\D/',
                        '',
                        $rawKodeWilayah
                    );

                    // Ambil nama desa/kelurahan.
                    $namaWilayah = trim(
                        $row['kemendagri_kelurahan_nama'] ?? ''
                    );

                    // Abaikan baris tanpa data wilayah.
                    if (
                        !$kodeKecamatan ||
                        !$kodeWilayah ||
                        !$namaWilayah
                    ) {
                        continue;
                    }

                    // Abaikan kode kecamatan penampung 000000.
                    if ($kodeKecamatan === '000000') {
                        continue;
                    }

                    // Pastikan kecamatan tersedia di database.
                    if (!$kecamatans->has($kodeKecamatan)) {
                        throw new RuntimeException(
                            'Kecamatan tidak ditemukan: ' . $kodeKecamatan
                        );
                    }

                    // Ambil bagian terakhir kode wilayah.
                    $bagianKode = explode('.', $rawKodeWilayah);
                    $bagianAkhir = end($bagianKode);

                    // Kode 1xxx = kelurahan.
                    // Kode 2xxx = desa.
                    if (str_starts_with($bagianAkhir, '1')) {
                        $jenis = 'kelurahan';
                        $jumlahKelurahan++;
                    } elseif (str_starts_with($bagianAkhir, '2')) {
                        $jenis = 'desa';
                        $jumlahDesa++;
                    } else {
                        throw new RuntimeException(
                            'Jenis wilayah tidak dikenali: ' . $rawKodeWilayah
                        );
                    }

                    // Simpan atau perbarui data wilayah.
                    Desa::updateOrCreate(
                        [
                            'kode' => $kodeWilayah,
                        ],
                        [
                            'kecamatan_id' => $kecamatans->get(
                                $kodeKecamatan
                            ),
                            'nama' => $namaWilayah,
                            'jenis' => $jenis,
                            'is_active' => true,
                        ]
                    );

                    $jumlah++;
                }

                // Validasi jumlah keseluruhan.
                if (
                    $jumlah !== 277 ||
                    $jumlahDesa !== 270 ||
                    $jumlahKelurahan !== 7
                ) {
                    throw new RuntimeException(
                        "Jumlah data tidak sesuai. Total: {$jumlah}, " .
                        "Desa: {$jumlahDesa}, " .
                        "Kelurahan: {$jumlahKelurahan}."
                    );
                }
            });

            $this->command->info(
                "Berhasil memproses {$jumlah} desa/kelurahan."
            );

            $this->command->info(
                "Jumlah desa: {$jumlahDesa}"
            );

            $this->command->info(
                "Jumlah kelurahan: {$jumlahKelurahan}"
            );

        } finally {
            fclose($file);
        }
    }
}
