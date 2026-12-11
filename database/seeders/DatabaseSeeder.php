<?php

namespace Database\Seeders;

use App\Models\Pasien;
use App\Models\Pegawai;
use App\Models\Poli;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Data awal yang sama dengan data contoh di aplikasi Flutter.
     * Jalankan: php artisan db:seed
     */
    public function run(): void
    {
        foreach (['Poli Anak', 'Poli Kandungan', 'Poli Gigi', 'Poli THT'] as $nama) {
            Poli::firstOrCreate(['nama_poli' => $nama]);
        }

        $pegawai = [
            ['198501012010011001', 'Budi Santoso', '1985-01-01', '081234567890', 'budi@klinik.com', 'budi123'],
            ['199002022015022002', 'Siti Aminah', '1990-02-02', '081298765432', 'siti@klinik.com', 'siti123'],
            ['199203032018031003', 'Andi Wijaya', '1992-03-03', '085711112222', 'andi@klinik.com', 'andi123'],
        ];
        foreach ($pegawai as [$nip, $nama, $lahir, $telp, $email, $password]) {
            Pegawai::firstOrCreate(['nip' => $nip], [
                'nama' => $nama,
                'tanggal_lahir' => $lahir,
                'nomor_telepon' => $telp,
                'email' => $email,
                'password' => $password,
            ]);
        }

        $pasien = [
            ['RM-0001', 'Ahmad Fauzi', '1995-05-10', '081311112222', 'Jl. Merdeka No. 10, Cikarang'],
            ['RM-0002', 'Dewi Lestari', '1988-08-17', '081322223333', 'Jl. Industri No. 5, Bekasi'],
            ['RM-0003', 'Rizky Pratama', '2001-12-25', '081333334444', 'Jl. Raya Cibarusah No. 20, Bekasi'],
        ];
        foreach ($pasien as [$rm, $nama, $lahir, $telp, $alamat]) {
            Pasien::firstOrCreate(['nomor_rm' => $rm], [
                'nama' => $nama,
                'tanggal_lahir' => $lahir,
                'nomor_telepon' => $telp,
                'alamat' => $alamat,
            ]);
        }
    }
}
