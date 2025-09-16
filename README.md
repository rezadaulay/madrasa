# Madrasa

**Madrasa** adalah aplikasi manajemen siswa, absensi, dan penilaian untuk kelas Tahsin & Tartil.  
Fokus utama aplikasi ini adalah pencatatan data siswa, absensi manual, penilaian akhir periode, dan pembuatan **KHS (Kartu Hasil Studi)** secara otomatis.

Proyek ini merupakan bagian dari ekosistem **Mosqube**, sebuah inisiatif untuk menyediakan sistem manajemen bagi masjid, seperti:
- Sistem kupon kurban  
- Tools kampanye untuk menarik infaq  
- Manajemen kebutuhan dan kegiatan masjid  
- Dan lain sebagainya


---

## 🚀 Fitur Utama

- **Manajemen Master Data**
  - CRUD siswa, guru, kelas, tingkatan, periode.
  - NIS (Nomor Induk Siswa) auto-generate.
  - Guru bisa mengajar > 1 kelas, siswa hanya boleh 1 kelas.

- **Absensi**
  - Absensi per pertemuan dicatat oleh guru/ketua kelas.
  - Rekap otomatis: hadir, izin, alpa.
  - Persentase kehadiran ditampilkan di KHS.

- **Penilaian**
  - Penilaian akhir periode (ujian akhir).
  - Indikator penilaian dinamis, sesuai tingkatan (Tahsin 1–3, Tartil 1–3).
  - Bobot per kelompok (Keterampilan, Hafalan, Keilmuan).
  - Perhitungan nilai & predikat otomatis.

- **KHS (Kartu Hasil Studi)**
  - Ringkasan nilai & absensi per periode.

- **Role-based Access**
  - Super Admin: full access.
  - Staff: master data.
  - Guru: absensi & input nilai.
  - Ketua kelas: absensi.
  - Siswa: lihat absensi & KHS.


---

## 🛠️ Teknologi

- [Laravel 11](https://laravel.com/)  
- [Filament](https://filamentphp.com/) (admin panel)  
- Database: MySQL 

---

## 📦 Persyaratan Sistem

- PHP >= 8.3
- Composer  
- Node.js & NPM (opsional untuk asset/frontend)  
- MySQL

---

## ⚡ Instalasi

1. Clone repository:
```bash
   git clone https://github.com/your-org/mosqube.git
   cd mosqube
````

2. Install dependency:

```bash
   composer install
```

3. Setup environment:

```bash
   cp .env.example .env
   php artisan key:generate
```

4. Konfigurasi database di file `.env`.

5. Migrasi & seed data awal:

```bash
   php artisan migrate --seed
```

   Seeder akan membuat:

   * Super admin default (email & password bisa dicek di `DatabaseSeeder`).
   * Template penilaian untuk 6 tingkatan (Tahsin 1–3, Tartil 1–3).

6. Jalankan server:

```bash
   php artisan serve
```

---

## 🔑 Role & Hak Akses

* **Super Admin** → semua akses, manajemen role.
* **Staff** → CRUD master data (siswa, guru, kelas, periode, template).
* **Guru** → absensi kelas, input nilai akhir.
* **Ketua Kelas** → absensi kelas.
* **Siswa** → melihat absensi & KHS.

---

## 🔄 Alur Utama Sistem

1. **Setup awal** → Super admin membuat periode + tingkatan.
2. **Data siswa & guru** → Staff input & assign ke kelas.
3. **Absensi** → Guru/ketua kelas input absensi tiap pertemuan.
4. **Penilaian akhir** → Guru input nilai sesuai template indikator.
5. **KHS** → Sistem menghitung nilai, predikat, & absensi → siswa bisa unduh PDF.


---
## 📈 Rencana Ke Depan (Future Plans)
* **KHS (Kartu Hasil Studi)**
  - Ringkasan nilai & absensi per periode.
  - Bisa diakses siswa lewat dashboard.
  - Export PDF dan Excel.

* **Integrasi WhatsApp** dengan [expressjs-baileys](https://github.com/rezadaulay/expressjs-baileys) untuk:

  * Notifikasi batas absensi
  * Reminder absen harian
  * Reminder ujian
  * Notifikasi hasil nilai/KHS
  * Reset / lupa password via WhatsApp
---

## 👩‍💻 Kontribusi

1. Fork repo & buat branch baru:

   ```bash
   git checkout -b feature/nama-fitur
   ```

2. Commit dengan format [Conventional Commits](https://www.conventionalcommits.org/):

   * `feat:` untuk fitur baru.
   * `fix:` untuk bugfix.
   * `docs:` untuk dokumentasi.
   * `refactor:` untuk refactor.
   * `chore:` untuk hal non-kode.

3. Push branch & buat pull request.

---

## 📜 Lisensi

Proyek ini menggunakan lisensi MIT.
