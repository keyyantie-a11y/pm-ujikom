<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pelanggan;
use Illuminate\Support\Facades\DB;


class PelangganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       DB::table('pelanggans')->insert([
    [
        'PelangganID' => 1,
        'NamaPelanggan' => 'Ani',
        'Alamat' => 'Jakarta',
        'NomorTelepon' => '08123456789',
    ],
    [
        'PelangganID' => 2,
        'NamaPelanggan' => 'Budi',
        'Alamat' => 'Bandung',
        'NomorTelepon' => '08987654321',
    ],
]);

    }
}