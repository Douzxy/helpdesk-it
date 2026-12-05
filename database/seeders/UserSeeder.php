<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Super Admin Default
        $superAdmin = User::withTrashed()->where('email', 'superadmin@example.com')->first();
        $adminData = [
            'name' => 'Super Admin',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
            'unit_id' => 1,
            'is_active' => true,
            'identity' => 'System Administrator',
        ];
        if ($superAdmin) {
            $superAdmin->restore();
            $superAdmin->update($adminData);
        } else {
            $superAdmin = User::create(array_merge(['email' => 'superadmin@example.com'], $adminData));
        }
        $superAdmin->syncRoles(['Super Admin']);

        // 2. Tim IT Helpdesk (5 Personil)
        $itStaffs = [
            [
                'name' => 'Edo Priyatna',
                'email' => 'edo.priyatna@example.com',
                'phone' => '081122334401',
                'identity' => 'Head of IT & Infrastructure',
                'roles' => ['Super Admin', 'Admin Unit'],
                'custom_fields' => [
                    'initials' => 'EP',
                    'jabatan' => 'Head of IT & Infrastructure',
                    'keahlian' => 'Kebijakan IT, Koordinasi Pimpinan, Pengadaan Perangkat, Supervisi & Eskalasi Khusus',
                    'bg_color' => 'bg-amber-50',
                    'text_color' => 'text-amber-700',
                    'border_color' => 'border-amber-200',
                ],
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@example.com',
                'phone' => '081122334402',
                'identity' => 'Koordinator Hardware & Jaringan',
                'roles' => ['Global Staff', 'Admin Unit'],
                'custom_fields' => [
                    'initials' => 'BS',
                    'jabatan' => 'Koordinator Hardware & Jaringan',
                    'keahlian' => 'Hardware Komputer & Laptop, Printer & Scanner, Proyektor Ruang Meeting, Jaringan LAN/WiFi & CCTV',
                    'bg_color' => 'bg-sky-50',
                    'text_color' => 'text-sky-700',
                    'border_color' => 'border-sky-200',
                ],
            ],
            [
                'name' => 'Dimas Pratama',
                'email' => 'dimas.pratama@example.com',
                'phone' => '081122334403',
                'identity' => 'Staf Multimedia & Desain Grafis',
                'roles' => ['Global Staff', 'Staff Unit'],
                'custom_fields' => [
                    'initials' => 'DP',
                    'jabatan' => 'Staf Multimedia & Desain Grafis',
                    'keahlian' => 'Desain Grafis, Spanduk & Banner, Poster Kegiatan, Dokumentasi Acara & Visual Publikasi',
                    'bg_color' => 'bg-rose-50',
                    'text_color' => 'text-rose-700',
                    'border_color' => 'border-rose-100',
                ],
            ],
            [
                'name' => 'Rina Kusuma',
                'email' => 'rina.kusuma@example.com',
                'phone' => '081122334404',
                'identity' => 'Staf Sistem Informasi & Web Administrator',
                'roles' => ['Global Staff', 'Admin Unit'],
                'custom_fields' => [
                    'initials' => 'RK',
                    'jabatan' => 'Staf Sistem Informasi & Web Administrator',
                    'keahlian' => 'Website & Portal, Sistem Informasi & Database, Google Workspace, Akun Email & Keamanan Digital',
                    'bg_color' => 'bg-indigo-50',
                    'text_color' => 'text-indigo-700',
                    'border_color' => 'border-indigo-100',
                ],
            ],
            [
                'name' => 'Fajar Nugroho',
                'email' => 'fajar.nugroho@example.com',
                'phone' => '081122334405',
                'identity' => 'Staf IT Support & Audio-Visual',
                'roles' => ['Global Staff', 'Admin Unit'],
                'custom_fields' => [
                    'initials' => 'FN',
                    'jabatan' => 'Staf IT Support & Audio-Visual',
                    'keahlian' => 'Audio & Sound System, Smart TV & Interactive Display, Proyektor, Maintenance Komputer & Bantuan Teknis',
                    'bg_color' => 'bg-emerald-50',
                    'text_color' => 'text-emerald-700',
                    'border_color' => 'border-emerald-200',
                ],
            ],
        ];

        foreach ($itStaffs as $staff) {
            $user = User::withTrashed()->where('email', $staff['email'])->first();
            $userData = [
                'name' => $staff['name'],
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
                'phone' => $staff['phone'],
                'identity' => $staff['identity'],
                'unit_id' => 1,
                'is_active' => true,
                'custom_fields' => $staff['custom_fields'],
            ];

            if ($user) {
                $user->restore();
                $user->update($userData);
            } else {
                $user = User::create(array_merge(['email' => $staff['email']], $userData));
            }

            $user->syncRoles($staff['roles'] ?? ['Staff Unit']);
        }

        // 3. User Pelapor / Requester Dummy
        $staffUser = User::withTrashed()->where('email', 'staff@example.com')->first();
        $staffData = [
            'name' => 'Siti Rahmawati',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
            'phone' => '081299887766',
            'identity' => 'Staf Tata Usaha & Akademik',
            'unit_id' => 3,
            'is_active' => true,
            'custom_fields' => [
                'initials' => 'SR',
                'jabatan' => 'Staf Tata Usaha & Administrasi',
                'keahlian' => 'Administrasi Surat, Arsip & Data Akademik',
            ],
        ];

        if ($staffUser) {
            $staffUser->restore();
            $staffUser->update($staffData);
        } else {
            $staffUser = User::create(array_merge(['email' => 'staff@example.com'], $staffData));
        }
        $staffUser->syncRoles(['Staff Unit']);
    }
}
