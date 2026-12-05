<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategoryMigration extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['id' => 1, 'name' => 'CCTV & Keamanan Digital (Cek/Tarik Rekaman, Kamera Mati/Buram, DVR/NVR)'],
            ['id' => 2, 'name' => 'Audio & Sound System Sekolah (Mic Upacara/Aula/Masjid, Speaker Kelas)'],
            ['id' => 3, 'name' => 'Smart TV & Interactive Display (Interactive Flat Panel, Android TV, Dongle)'],
            ['id' => 4, 'name' => 'Komputer, Laptop & Perangkat Keras (PC Lab/Guru, Lambat, Blue Screen, RAM/SSD)'],
            ['id' => 5, 'name' => 'Printer, Scanner & Mesin Fotokopi (Paper Jam, Tinta/Toner Habis, Sharing Printer)'],
            ['id' => 6, 'name' => 'Proyektor Kelas & Screen (Proyektor Redup/Mati, Tidak Konek Laptop, Layar)'],
            ['id' => 7, 'name' => 'Jaringan Internet, LAN & WiFi (WiFi Putus/Lemot, Kabel LAN, Access Point)'],
            ['id' => 8, 'name' => 'Website, SIMS & Sistem Database (Portal Sekolah, Raport Online, E-Learning)'],
            ['id' => 9, 'name' => 'Akun, Email & Software Lisensi (Google Workspace, Office 365, Reset Sandi)'],
            ['id' => 10, 'name' => 'Desain Grafis, Dokumentasi & Publikasi (Banner, Flyer, Foto/Video Dokumentasi)'],
            ['id' => 11, 'name' => 'Kebijakan IT, Supervisi & Pengadaan (Konsultasi Alat IT, Pengadaan Perangkat Baru)'],
            ['id' => 12, 'name' => 'Kendala Teknis & Bantuan Umum Lainnya (Pendampingan Ujian/Event, dll)'],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(
                ['id' => $cat['id']],
                ['name' => $cat['name'], 'unit_id' => null]
            );
        }
    }
}
