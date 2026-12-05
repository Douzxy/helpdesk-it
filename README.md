# Helpdesk IT — Ticketing & Support Management System

![Helpdesk IT Super Admin Dashboard](screenshot/super-admin.png)

Sistem manajemen layanan & tiket dukungan IT berbasis **Laravel, Filament, MySQL, dan Spatie Permissions** yang menyediakan portal pengaduan publik serta panel admin berjenjang untuk pengelolaan kategori, unit, status tiket, dan hak akses pengguna.

---

## Cuplikan Antarmuka

**Daftar Tiket & Pengelolaan Status**
![Daftar Tiket Helpdesk IT](screenshot/daftar-tiket.png)

**Portal Publik Pengajuan Tiket**
![Portal Publik Helpdesk IT](screenshot/portal-publik.jpg)

---

## Fitur Utama

- **Portal Publik Pengajuan Tiket**: Pengguna dapat mengirim laporan kendala IT dan memantau nomor tiket tanpa perlu masuk ke panel admin.
- **Panel Admin Filament**: Antarmuka manajemen lengkap untuk `TicketResource`, `CategoryResource`, `TicketStatusResource`, dan `UnitResource`.
- **Role-Based Access Control (RBAC)**: Pengaturan hak akses bertingkat (Super Admin, Teknisi/Staff, User) menggunakan Filament Spatie Roles & Permissions.
- **Autentikasi & API**: Dukungan Laravel Sanctum, Socialite OAuth, edit profil, serta pengaturan sistem berbasis plugin.
- **Multi-Bahasa**: Pengalihan bahasa antarmuka admin menggunakan Filament Language Switch.
- **Static Analysis & Testing**: Konfigurasi PHPStan (`phpstan.neon.dist`), PHP CS Fixer, dan PHPUnit (`phpunit.xml`).

---

## Teknologi

- **Backend**: PHP & Laravel Framework
- **Admin Panel**: Filament
- **Autentikasi & Otorisasi**: Laravel Sanctum, Filament Socialite, Spatie Laravel Permissions
- **Database**: MySQL / Relasional (Laravel Migrations & Eloquent)
- **Kualitas Kode**: PHPStan, Laravel Pint / PHP CS Fixer, PHPUnit

---

## Struktur Project

```text
├── app/
│   ├── Exceptions/             # Penanganan error aplikasi
│   └── Filament/
│       ├── Pages/              # Halaman Dashboard & Setting panel admin
│       └── Resources/          # Resource Ticket, Category, TicketStatus & Unit
├── config/                     # Konfigurasi Laravel, Filament & permission
├── database/                   # Migrasi & seeder database
├── lang/                       # File lokalisasi multi-bahasa
├── phpstan.neon.dist           # Konfigurasi static analysis PHPStan
├── phpunit.xml                 # Konfigurasi automated testing PHPUnit
└── screenshot/                 # Tangkapan layar dokumentasi aplikasi
```

---

## Kontak

- **Website**: [https://edopriyatna.my.id](https://edopriyatna.my.id)
- **LinkedIn**: [https://www.linkedin.com/in/edopriyatna](https://www.linkedin.com/in/edopriyatna)
- **GitHub**: [https://github.com/Douzxy](https://github.com/Douzxy)
- **Email**: `edopriyatna.tech@gmail.com`
