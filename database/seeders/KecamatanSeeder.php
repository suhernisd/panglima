<?php

namespace Database\Seeders;

use App\Models\Kecamatan;
use Illuminate\Database\Seeder;

class KecamatanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['kode' => '321101', 'nama' => 'Wado'],
            ['kode' => '321102', 'nama' => 'Jatinunggal'],
            ['kode' => '321103', 'nama' => 'Darmaraja'],
            ['kode' => '321104', 'nama' => 'Cibugel'],
            ['kode' => '321105', 'nama' => 'Cisitu'],
            ['kode' => '321106', 'nama' => 'Situraja'],
            ['kode' => '321107', 'nama' => 'Conggeang'],
            ['kode' => '321108', 'nama' => 'Paseh'],
            ['kode' => '321109', 'nama' => 'Surian'],
            ['kode' => '321110', 'nama' => 'Buahdua'],
            ['kode' => '321111', 'nama' => 'Tanjungsari'],
            ['kode' => '321112', 'nama' => 'Sukasari'],
            ['kode' => '321113', 'nama' => 'Pamulihan'],
            ['kode' => '321114', 'nama' => 'Cimanggung'],
            ['kode' => '321115', 'nama' => 'Jatinangor'],
            ['kode' => '321116', 'nama' => 'Rancakalong'],
            ['kode' => '321117', 'nama' => 'Sumedang Selatan'],
            ['kode' => '321118', 'nama' => 'Sumedang Utara'],
            ['kode' => '321119', 'nama' => 'Ganeas'],
            ['kode' => '321120', 'nama' => 'Tanjungkerta'],
            ['kode' => '321121', 'nama' => 'Tanjungmedar'],
            ['kode' => '321122', 'nama' => 'Cimalaka'],
            ['kode' => '321123', 'nama' => 'Cisarua'],
            ['kode' => '321124', 'nama' => 'Tomo'],
            ['kode' => '321125', 'nama' => 'Ujungjaya'],
            ['kode' => '321126', 'nama' => 'Jatigede'],
        ];

        foreach ($data as $item) {
            Kecamatan::updateOrCreate(
                ['kode' => $item['kode']],
                [
                    'nama' => $item['nama'],
                    'is_active' => true,
                ]
            );
        }
    }
}
