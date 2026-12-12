# Aplikasi Surat Desa

Aplikasi web untuk pengelolaan surat menyurat tingkat desa. Penduduk dapat mengajukan surat secara daring, dan petugas desa dapat memverifikasi, menyetujui, serta mencetak surat.

Dibangun dengan **Laravel 12**, **Tailwind CSS 4**, dan **Spatie Laravel Permission**.

---

## Daftar Isi

- [Fitur](#fitur)
- [Teknologi](#teknologi)
- [Akun Default](#akun-default)
- [Alur Status Surat](#alur-status-surat)
- [Struktur Direktori](#struktur-direktori)
- [Lisensi](#lisensi)

---

## Fitur

### Panel Penduduk

- Login menggunakan **NIK** dan password.
- Melihat daftar surat yang pernah diajukan.
- Mengajukan surat baru berdasarkan template yang tersedia.
- Mencetak surat yang sudah selesai diproses.
- Melihat ringkasan status pengajuan pada dashboard.

### Panel Admin

- **Dashboard** berisi statistik penduduk, surat, pengajuan tertunda, dan surat selesai.
- **Kelola Penduduk** — tambah, ubah, dan hapus data penduduk.
- **Kelola Template Surat** — atur jenis surat beserta isi templatnya.
- **Surat Masuk** — verifikasi pengajuan dan ubah statusnya.
- **Surat Selesai** — cetak surat yang sudah disetujui.
- **Kelola Pengguna** — manajemen akun petugas.
- **Kelola Role dan Permission** — pengaturan hak akses berbasis peran.
- **Pengaturan Desa** — identitas desa, pejabat penanda tangan, dan logo.

---

## Teknologi

| Komponen | Versi |
| --- | --- |
| PHP | 8.2+ |
| Laravel | 12 |
| Tailwind CSS | 4 |
| Vite | 6 |
| Spatie Laravel Permission | 8 |
| Database | SQLite (default), MySQL/MariaDB/PostgreSQL didukung |

---

## Akun Default

Data awal dibuat oleh `DatabaseSeeder`. Ganti password setelah login pertama.

| Peran | Kredensial | URL Login |
| --- | --- | --- |
| Administrator | `admin@desa.test` / `password` | `/login` |
| Penduduk | NIK `3200000000000001` / `password` | `/penduduk/login` |

---

## Alur Status Surat

1. Penduduk mengajukan surat → status **`pending`**.
2. Admin memverifikasi pengajuan:
   - **`approved`** — pengajuan diterima dan nomor surat dapat diisi.
   - **`rejected`** — pengajuan ditolak.
3. Setelah surat ditandatangani, admin mengubah status menjadi **`completed`**.
4. Surat berstatus `completed` dapat dicetak oleh penduduk maupun admin.

---

## Struktur Direktori

```
app/
├── Http/Controllers/
│   ├── AuthController.php          # Login admin
│   ├── ResidentController.php      # Login & pengajuan penduduk
│   └── Admin/                      # Controller panel admin
├── Models/                         # User, Resident, Letter, LetterTemplate, Role, Permission, Setting
database/
├── migrations/                     # Skema tabel
└── seeders/DatabaseSeeder.php      # Data awal (akun, permission, template)
resources/views/
├── admin/                          # Tampilan panel admin
├── resident/                       # Tampilan panel penduduk
├── layouts/                        # Layout utama
└── partials/                       # Komponen cetak surat
routes/web.php                      # Definisi seluruh rute
```

---

## Lisensi

Proyek ini dibuat untuk keperluan akademik (Ujian Tengah Semester mata kuliah Pemrograman Berbasis Framework).

**Penulis:** Kayis Bintang Saputra — 322241004 — DIII Teknik Informatika