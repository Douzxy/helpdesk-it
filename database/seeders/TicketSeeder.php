<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;

class TicketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $edo = User::where('email', 'edo.priyatna@example.com')->first();
        $budi = User::where('email', 'budi.santoso@example.com')->first();
        $dimas = User::where('email', 'dimas.pratama@example.com')->first();
        $rina = User::where('email', 'rina.kusuma@example.com')->first();
        $fajar = User::where('email', 'fajar.nugroho@example.com')->first();

        $tickets = [
            // 1. Akun & Email - Resolved
            [
                'ticket_number' => '10001',
                'priority_id' => 2, // Sedang
                'unit_id' => 3, // Primary School
                'category_id' => 9, // Akun, Email & Software Lisensi
                'reporter_salutation' => 'Ms',
                'reporter_name' => 'Siti Rahmawati, S.Pd.',
                'reporter_position' => 'Koordinator Kurikulum & Guru Kelas',
                'reporter_phone' => '081289123001',
                'reporter_email' => 'siti.rahma@example.com',
                'location' => 'Ruang Guru Gedung Primary Lt. 2',
                'title' => 'Aktivasi Akun Google Workspace & Email Guru Baru',
                'description' => 'Mohon dibuatkan 3 akun Google Workspace resmi (@example.com) untuk staf pengajar baru yang mulai aktif pekan ini.',
                'ticket_statuses_id' => 5, // Selesai (Resolved)
                'responsible_id' => $rina?->id,
                'status_updated_at' => now()->subHours(4),
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subHours(4),
                'comments' => [
                    [
                        'user_id' => $rina?->id,
                        'comment' => "<strong>Tindak Lanjut IT:</strong> 3 Akun Google Workspace baru telah berhasil di-generate dan didaftarkan pada OU Staff. Kredensial akun telah dikirimkan ke email koordinator.",
                        'created_at' => now()->subHours(4),
                    ],
                    [
                        'user_id' => null,
                        'comment' => "Terima kasih banyak tim IT, akun sudah diterima dan berhasil dicoba login oleh para guru baru.",
                        'created_at' => now()->subHours(3),
                    ],
                ],
            ],

            // 2. Hardware / Printer - In Progress
            [
                'ticket_number' => '10002',
                'priority_id' => 3, // Tinggi
                'unit_id' => 5, // Staf
                'category_id' => 5, // Printer, Scanner & Mesin Fotokopi
                'reporter_salutation' => 'Ms',
                'reporter_name' => 'Dewi Lestari, S.E.',
                'reporter_position' => 'Staf Administrasi Keuangan',
                'reporter_phone' => '081289123002',
                'reporter_email' => 'dewi.lestari@example.com',
                'location' => 'Ruang Tata Usaha & Kasir Gedung A Lt. 1',
                'title' => 'Printer HP LaserJet Mengalami Paper Jam & Indikator E3 Berkedip',
                'description' => 'Printer di ruang administrasi keuangan macet saat mencetak kuitansi dan slip pembayaran. Kertas tersangkut di roller penarik dan tidak bisa ditarik manual.',
                'ticket_statuses_id' => 3, // Diproses (In Progress)
                'responsible_id' => $budi?->id,
                'status_updated_at' => now()->subHours(2),
                'created_at' => now()->subHours(3),
                'updated_at' => now()->subHours(2),
                'comments' => [
                    [
                        'user_id' => $budi?->id,
                        'comment' => "<strong>Kunjungan Teknisi:</strong> Teknisi sedang melakukan pembersihan paper pick-up roller dan melepas sisa serpihan kertas pada jalur fuser printer.",
                        'created_at' => now()->subHours(2),
                    ],
                ],
            ],

            // 3. Proyektor Kelas - Resolved
            [
                'ticket_number' => '10003',
                'priority_id' => 3, // Tinggi
                'unit_id' => 4, // Secondary School
                'category_id' => 6, // Proyektor Kelas & Screen
                'reporter_salutation' => 'Mr',
                'reporter_name' => 'Bambang Wijaya, M.Pd.',
                'reporter_position' => 'Wali Kelas 8 & Guru Matematika',
                'reporter_phone' => '081289123003',
                'reporter_email' => 'bambang.wijaya@example.com',
                'location' => 'Ruang Kelas 8A Gedung Secondary Lt. 3',
                'title' => 'Layar Proyektor Kelas 8A Berkedip Merah dan Mati Mendadak',
                'description' => 'Proyektor plafon Epson di kelas 8A mati saat pembelajaran interaktif sedang berlangsung. Lampu indikator status berkedip warna oranye/merah cepat.',
                'ticket_statuses_id' => 5, // Selesai (Resolved)
                'responsible_id' => $budi?->id,
                'status_updated_at' => now()->subHours(8),
                'created_at' => now()->subDays(1),
                'updated_at' => now()->subHours(8),
                'comments' => [
                    [
                        'user_id' => $budi?->id,
                        'comment' => "<strong>Perbaikan Selesai:</strong> Filter udara proyektor dibersihkan dari debu tebal dan soket kabel power HDMI diganti baru. Proyektor telah dites menyala normal selama 45 menit.",
                        'created_at' => now()->subHours(8),
                    ],
                ],
            ],

            // 4. Jaringan WiFi - Open
            [
                'ticket_number' => '10004',
                'priority_id' => 2, // Sedang
                'unit_id' => 7, // Perpustakaan
                'category_id' => 7, // Jaringan Internet, LAN & WiFi
                'reporter_salutation' => 'Ms',
                'reporter_name' => 'Dian Puspitasari, S.I.Pust.',
                'reporter_position' => 'Kepala Perpustakaan',
                'reporter_phone' => '081289123004',
                'reporter_email' => 'dian.pustaka@example.com',
                'location' => 'Gedung Perpustakaan & Ruang Baca Lt. 2',
                'title' => 'Sinyal WiFi Access Point Perpustakaan Sering Terputus (Drop)',
                'description' => 'Koneksi internet di area meja baca digital sering mengalami time out / disconnected setiap ada lebih dari 15 siswa yang mengakses katalog buku daring.',
                'ticket_statuses_id' => 2, // Terbuka (Open)
                'responsible_id' => $budi?->id,
                'status_updated_at' => now()->subHours(1),
                'created_at' => now()->subHours(2),
                'updated_at' => now()->subHours(1),
            ],

            // 5. CCTV - Selesai
            [
                'ticket_number' => '10005',
                'priority_id' => 3, // Tinggi
                'unit_id' => 6, // GA Security
                'category_id' => 1, // CCTV & Keamanan Digital
                'reporter_salutation' => 'Mr',
                'reporter_name' => 'Wahyu Hidayat',
                'reporter_position' => 'Koordinator Security & Keamanan',
                'reporter_phone' => '081289123005',
                'reporter_email' => 'wahyu.security@example.com',
                'location' => 'Pos Security Gerbang Utama',
                'title' => 'Permintaan Tarik Rekaman CCTV Area Parkir Gerbang Depan',
                'description' => 'Mohon backup rekaman CCTV tanggal 8 November 2026 pukul 13.00 - 15.30 WIB di kamera nomor 4 dan 5 untuk verifikasi kendaraan tamu.',
                'ticket_statuses_id' => 5, // Selesai
                'responsible_id' => $rina?->id,
                'status_updated_at' => now()->subHours(12),
                'created_at' => now()->subDays(1),
                'updated_at' => now()->subHours(12),
                'comments' => [
                    [
                        'user_id' => $rina?->id,
                        'comment' => "<strong>Export Selesai:</strong> Rekaman video format MP4 telah diekstrak dan diserahkan dalam flashdisk aman ke pos sekuriti.",
                        'created_at' => now()->subHours(12),
                    ],
                ],
            ],

            // 6. Desain & Multimedia - In Progress
            [
                'ticket_number' => '10006',
                'priority_id' => 2, // Sedang
                'unit_id' => 6, // Humas
                'category_id' => 10, // Desain Grafis, Dokumentasi & Publikasi
                'reporter_salutation' => 'Ms',
                'reporter_name' => 'Putri Handayani, S.I.Kom.',
                'reporter_position' => 'Staf Publikasi & Media Sosial',
                'reporter_phone' => '081289123006',
                'reporter_email' => 'putri.marketing@example.com',
                'location' => 'Ruang Pemasaran Gedung B Lt. 1',
                'title' => 'Pembuatan Desain Banner Backdrop & E-Flyer Seminar Nasional',
                'description' => 'Permohonan desain grafis untuk kebutuhan seminar perusahaan bulan depan: backdrop panggung utama ukuran 4x2 meter dan template posting Instagram.',
                'ticket_statuses_id' => 3, // Diproses (In Progress)
                'responsible_id' => $dimas?->id,
                'status_updated_at' => now()->subHours(3),
                'created_at' => now()->subDays(1),
                'updated_at' => now()->subHours(3),
                'comments' => [
                    [
                        'user_id' => $dimas?->id,
                        'comment' => "<strong>Draft Desain:</strong> Draft konsep pertama tema modern clean sudah disiapkan. File preview telah dikirimkan melalui email internal untuk review awal.",
                        'created_at' => now()->subHours(3),
                    ],
                ],
            ],

            // 7. Kebijakan & Supervisi IT - Baru (New)
            [
                'ticket_number' => '10007',
                'priority_id' => 1, // Rendah
                'unit_id' => 1, // Yayasan
                'category_id' => 11, // Kebijakan IT, Supervisi & Pengadaan
                'reporter_salutation' => 'Mr',
                'reporter_name' => 'Hendra Gunawan, S.E.',
                'reporter_position' => 'Manajer Sarana & Prasarana',
                'reporter_phone' => '081289123007',
                'reporter_email' => 'hendra.sarpras@example.com',
                'location' => 'Kantor Manajemen Yayasan Lt. 3',
                'title' => 'Rapat Perencanaan Anggaran Pengadaan Lab Komputer 2 Tahun 2027',
                'description' => 'Mohon pendampingan teknis dan spesifikasi rekomendasi PC (Core i5, 16GB RAM, SSD 512GB) untuk rencana pembaruan 30 unit komputer Lab 2 tahun ajaran mendatang.',
                'ticket_statuses_id' => 1, // Baru (New)
                'responsible_id' => $edo?->id,
                'status_updated_at' => now()->subHours(2),
                'created_at' => now()->subHours(2),
                'updated_at' => now()->subHours(2),
            ],

            // 8. Komputer PC Lab - Pending (Menunggu Sparepart)
            [
                'ticket_number' => '10008',
                'priority_id' => 2, // Sedang
                'unit_id' => 4, // Secondary School
                'category_id' => 4, // Komputer, Laptop & Perangkat Keras
                'reporter_salutation' => 'Mr',
                'reporter_name' => 'Rizky Ramadhan, S.Kom.',
                'reporter_position' => 'Laboran Komputer SMP & SMA',
                'reporter_phone' => '081289123008',
                'reporter_email' => 'rizky.lab@example.com',
                'location' => 'Laboratorium Komputer 1 Gedung B Lt. 2',
                'title' => 'Penggantian Power Supply (PSU) PC Client Lab 1 Meja No. 12',
                'description' => 'PC Lab meja 12 mati total dan tercium bau sangit komponen listrik. Setelah dicek teknisi, unit power supply 450W mengalami lonjakan arus dan perlu diganti.',
                'ticket_statuses_id' => 4, // Menunggu (Pending)
                'responsible_id' => $budi?->id,
                'status_updated_at' => now()->subHours(5),
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subHours(5),
                'comments' => [
                    [
                        'user_id' => $budi?->id,
                        'comment' => "<strong>Status Komponen:</strong> Telah dibuatkan form permohonan pengadaan 1 unit PSU 500W 80+ Bronze ke logistik. Menunggu ketersediaan suku cadang tiba.",
                        'created_at' => now()->subHours(5),
                    ],
                ],
            ],

            // 9. Sistem Website & Raport - Resolved
            [
                'ticket_number' => '10009',
                'priority_id' => 3, // Tinggi
                'unit_id' => 2, // Pre School
                'category_id' => 8, // Website, SIMS & Sistem Database
                'reporter_salutation' => 'Ms',
                'reporter_name' => 'Maya Safitri, S.Pd.',
                'reporter_position' => 'Wali Kelas & Operator E-Raport TK',
                'reporter_phone' => '081289123009',
                'reporter_email' => 'maya.safitri@example.com',
                'location' => 'Ruang Guru Pre School Gedung C',
                'title' => 'Sinkronisasi Nilai Hasil Belajar Semester pada Portal Akademik Siswa',
                'description' => 'Modul cetak rapor narasi perkembangan motorik siswa di portal SIMS mengalami kendala data kosong saat diekspor ke PDF.',
                'ticket_statuses_id' => 5, // Selesai
                'responsible_id' => $rina?->id,
                'status_updated_at' => now()->subDays(1),
                'created_at' => now()->subDays(3),
                'updated_at' => now()->subDays(1),
                'comments' => [
                    [
                        'user_id' => $rina?->id,
                        'comment' => "<strong>Patch Sistem Berhasil:</strong> Ditemukan bug pada query parsing field template narasi. Patch telah diaplikasikan ke server aplikasi dan ekspor PDF telah terverifikasi normal.",
                        'created_at' => now()->subDays(1),
                    ],
                ],
            ],

            // 10. Sound System - Selesai
            [
                'ticket_number' => '10010',
                'priority_id' => 2, // Sedang
                'unit_id' => 1, // Yayasan
                'category_id' => 2, // Audio & Sound System Sekolah
                'reporter_salutation' => 'Mr',
                'reporter_name' => 'Fajar Nugraha, S.Pd.',
                'reporter_position' => 'Guru Penjaskes & Pembina Upacara',
                'reporter_phone' => '081289123010',
                'reporter_email' => 'fajar.pjok@example.com',
                'location' => 'Lapangan Utama Sekolah & Sound Room',
                'title' => 'Pengecekan Wireless Mic & Horn Speaker Upacara Senin Pagi',
                'description' => 'Suara mic wireless podium pembina upacara kerap mengalami suara kresek-kresek dan intervensi frekuensi gelombang radio eksternal.',
                'ticket_statuses_id' => 5, // Selesai
                'responsible_id' => $fajar?->id,
                'status_updated_at' => now()->subDays(2),
                'created_at' => now()->subDays(4),
                'updated_at' => now()->subDays(2),
                'comments' => [
                    [
                        'user_id' => $fajar?->id,
                        'comment' => "<strong>Penyetelan Selesai:</strong> Frekuensi receiver mic nirkabel dipindahkan ke kanal UHF 650.500 MHz yang bersih dari noise, dan baterai rechargeable diganti baru.",
                        'created_at' => now()->subDays(2),
                    ],
                ],
            ],

            // 11. Smart TV Kelas - In Progress
            [
                'ticket_number' => '10011',
                'priority_id' => 2, // Sedang
                'unit_id' => 3, // Primary School
                'category_id' => 3, // Smart TV & Interactive Display
                'reporter_salutation' => 'Ms',
                'reporter_name' => 'Anisa Rahayu, S.Pd.',
                'reporter_position' => 'Guru Bahasa Inggris Primary',
                'reporter_phone' => '081289123011',
                'reporter_email' => 'anisa.rahayu@example.com',
                'location' => 'Ruang Multimedia & Smart Classroom Lt. 1',
                'title' => 'Wireless Display Dongle pada Smart TV 65 Inch Tidak Dapat Di-pairing',
                'description' => 'Fitur screen mirroring dari laptop guru ke Interactive Flat Panel TV gagal terhubung dengan notifikasi connection rejected.',
                'ticket_statuses_id' => 3, // Diproses
                'responsible_id' => $fajar?->id,
                'status_updated_at' => now()->subHours(1),
                'created_at' => now()->subHours(4),
                'updated_at' => now()->subHours(1),
            ],

            // 12. Kendala Teknis Umum - Baru
            [
                'ticket_number' => '10012',
                'priority_id' => 2, // Sedang
                'unit_id' => 5, // Staf
                'category_id' => 12, // Kendala Teknis & Bantuan Umum
                'reporter_salutation' => 'Mr',
                'reporter_name' => 'Rudi Hermawan',
                'reporter_position' => 'Staf Front Office',
                'reporter_phone' => '081289123012',
                'reporter_email' => 'rudi.fo@example.com',
                'location' => 'Lobby Utama Pelayanan Tamu',
                'title' => 'Pemasangan Kabel Ekstensi Listrik & Stop Kontak Meja Pendaftaran Tamu',
                'description' => 'Diperlukan penambahan steker colokan listrik aman untuk operasional laptop barcode scanner buku tamu pendaftaran siswa baru.',
                'ticket_statuses_id' => 1, // Baru
                'responsible_id' => $budi?->id,
                'status_updated_at' => now()->subMinutes(45),
                'created_at' => now()->subMinutes(45),
                'updated_at' => now()->subMinutes(45),
            ],

            // 13. Akun & Email - Resolved
            [
                'ticket_number' => '10013',
                'priority_id' => 2, // Sedang
                'unit_id' => 5, // Staf
                'category_id' => 9, // Akun & Email
                'reporter_salutation' => 'Ms',
                'reporter_name' => 'Citra Permata, S.Psi.',
                'reporter_position' => 'Konselor BK & Psikolog Sekolah',
                'reporter_phone' => '081289123013',
                'reporter_email' => 'citra.bk@example.com',
                'location' => 'Ruang Bimbingan Konseling Gedung A Lt. 2',
                'title' => 'Reset Kata Sandi Akun Email Google Workspace Terkunci',
                'description' => 'Akun dinas terkunci akibat lupa sandi saat penggantian berkala 90 hari. Mohon dibantu reset sandi sementara.',
                'ticket_statuses_id' => 5, // Selesai
                'responsible_id' => $rina?->id,
                'status_updated_at' => now()->subHours(6),
                'created_at' => now()->subHours(10),
                'updated_at' => now()->subHours(6),
                'comments' => [
                    [
                        'user_id' => $rina?->id,
                        'comment' => "<strong>Sandi Di-reset:</strong> Password sementara telah dibuat dan dikirimkan lewat WhatsApp resmi staf. Pengguna diminta mengganti sandi baru saat login pertama.",
                        'created_at' => now()->subHours(6),
                    ],
                ],
            ],

            // 14. Hardware Komputer - Closed
            [
                'ticket_number' => '10014',
                'priority_id' => 1, // Rendah
                'unit_id' => 7, // GA Housekeeping
                'category_id' => 4, // Komputer & Laptop
                'reporter_salutation' => 'Mr',
                'reporter_name' => 'Tri Santoso',
                'reporter_position' => 'Staf Logistik & Inventaris',
                'reporter_phone' => '081289123014',
                'reporter_email' => 'tri.logistik@example.com',
                'location' => 'Gudang Logistik & Inventaris Basement',
                'title' => 'Pembersihan Rutin Debu Hardware PC Kasir & Barcode Gudang',
                'description' => 'Permintaan jadwal maintenance bulanan pembersihan blower CPU dan sensor barcode scanner inventaris.',
                'ticket_statuses_id' => 6, // Ditutup (Closed)
                'responsible_id' => $budi?->id,
                'status_updated_at' => now()->subDays(5),
                'created_at' => now()->subDays(6),
                'updated_at' => now()->subDays(5),
                'comments' => [
                    [
                        'user_id' => $budi?->id,
                        'comment' => "Pembersihan berkala telah selesai dilakukan dan fungsi barcode normal.",
                        'created_at' => now()->subDays(5),
                    ],
                ],
            ],

            // 15. Desain Grafis - Selesai
            [
                'ticket_number' => '10015',
                'priority_id' => 2, // Sedang
                'unit_id' => 4, // Secondary
                'category_id' => 10, // Desain Grafis
                'reporter_salutation' => 'Mr',
                'reporter_name' => 'Ilham Pratama, S.Sn.',
                'reporter_position' => 'Guru Kesenian & Pembina OSIS',
                'reporter_phone' => '081289123015',
                'reporter_email' => 'ilham.osis@example.com',
                'location' => 'Ruang OSIS Gedung Secondary Lt. 1',
                'title' => 'Desain Sertifikat Penghargaan Siswa Berprestasi Lomba Sains',
                'description' => 'Permohonan pembuatan layout sertifikat formal bertanda tangan pimpinan dengan resolusi siap cetak 300 DPI.',
                'ticket_statuses_id' => 5, // Selesai
                'responsible_id' => $dimas?->id,
                'status_updated_at' => now()->subDays(3),
                'created_at' => now()->subDays(5),
                'updated_at' => now()->subDays(3),
                'comments' => [
                    [
                        'user_id' => $dimas?->id,
                        'comment' => "Template sertifikat PDF siap cetak sudah diunggah ke Google Drive panitia lomba.",
                        'created_at' => now()->subDays(3),
                    ],
                ],
            ],
        ];

        foreach ($tickets as $t) {
            $comments = $t['comments'] ?? [];
            unset($t['comments']);

            $ticket = Ticket::updateOrCreate(
                ['ticket_number' => $t['ticket_number']],
                $t
            );

            // Seed realistic comments if not already present
            if (! empty($comments) && $ticket->comments()->count() === 0) {
                foreach ($comments as $c) {
                    Comment::create([
                        'tiket_id' => $ticket->id,
                        'user_id' => $c['user_id'] ?? null,
                        'comment' => $c['comment'],
                        'created_at' => $c['created_at'] ?? now(),
                        'updated_at' => $c['created_at'] ?? now(),
                    ]);
                }
            }
        }
    }
}
