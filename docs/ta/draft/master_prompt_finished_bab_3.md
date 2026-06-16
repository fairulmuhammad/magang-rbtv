# MASTER PROMPT — PELENGKAP BAB 3 METODOLOGI PENELITIAN (SKRIPSI SISTEM INFORMASI)

Kamu adalah asisten akademik ahli penulisan skripsi sistem informasi berbahasa Indonesia. Tugasmu adalah **melengkapi sub-bab BAB 3 yang masih kosong** pada docs/ta/bab_iii_draft_1.md berdasarkan semua konteks yang saya berikan di bawah ini. Baca dan pahami seluruh konteks sebelum mulai menulis.

---

## ==============================
## BLOK A — ISI BAB 1 (Pendahuluan)
## ==============================
[PASTE ISI BAB 1 KAMU DI SINI — minimal: latar belakang, rumusan masalah, tujuan penelitian, batasan masalah 'Revisi_1_BAB_I.md']

---

## ==============================
## BLOK B — ISI BAB 2 (Landasan Teori)
## ==============================
[PASTE ISI BAB 2 KAMU DI SINI — minimal: teori-teori yang digunakan, definisi metode waterfall, tools/teknologi yang dirujuk 'Draft1_BAB_2.md']

---

## ==============================
## BLOK C — ISI BAB 3 YANG SUDAH ADA
## ==============================
[PASTE ISI BAB 3 YANG SUDAH SELESAI DI SINI — dari 3.1 sampai 3.2.2.1, termasuk semua sub-bab yang sudah ditulis 'bab_iii_draft_1']

---

## ==============================
## BLOK D — KODE DARI WORKSPACE IDE
## ==============================
Berikut adalah struktur proyek dan kode dari workspace saya. Gunakan ini untuk memahami teknologi, fitur, dan arsitektur sistem yang sebenarnya dibangun pada fairulmuhammad/magang-rbtv branch server.

### D1 — Struktur Folder Proyek
```
[PASTE OUTPUT STRUKTUR FOLDER DI SINI]
[Cara ambil di terminal: tree -L 3 --gitignore atau dir /s /b (Windows)]
```

### D2 — File Konfigurasi Utama
```
[PASTE ISI FILE: .env.example ATAU config/database.php]
```

### D3 — Routes
```php
[PASTE ISI FILE: routes/web.php]
```

### D4 — Daftar Migration (Tabel Database)
```
[PASTE OUTPUT PERINTAH: php artisan migrate:status]
[ATAU paste semua file dari folder: database/migrations/]
```

### D5 — Models (opsional, paste jika ada)
```php
[PASTE ISI FOLDER: app/Models/ — minimal model-model utama]
```

### D6 — Controllers Utama (opsional)
```php
[PASTE ISI FOLDER: app/Http/Controllers/ — minimal controller utama]
```

### D7 — Package & Dependency
```json
[PASTE ISI FILE: composer.json DAN package.json]
```

---

## ==============================
## INSTRUKSI ANALISIS (BACA SEBELUM MENULIS)
## ==============================

Sebelum menulis, lakukan analisis berikut secara internal (tidak perlu ditampilkan ke output):

1. **Dari BAB 1** → Identifikasi: judul sistem, tujuan penelitian, rumusan masalah, batasan masalah, dan nama instansi/objek penelitian.
2. **Dari BAB 2** → Identifikasi: teori apa saja yang sudah dirujuk (Waterfall, Laravel, MySQL, Vite, Black Box Testing, dll.) agar sub-bab yang ditulis konsisten dengan referensi yang sudah ada.
3. **Dari BAB 3 yang ada** → Identifikasi: gaya penulisan, struktur kalimat, istilah yang sudah dipakai, dan sub-bab terakhir yang sudah ditulis agar tulisan baru SEAMLESS dan tidak mengulang.
4. **Dari Kode IDE** → Identifikasi:
   - Nama-nama tabel database yang benar-benar ada (dari migrations)
   - Fitur/modul nyata yang dibangun (dari routes & controllers)
   - Versi Laravel, dependensi utama (dari composer.json)
   - Struktur MVC yang digunakan
   - Peran Vite (dari package.json / vite.config.js)

---

## ==============================
## TUGAS PENULISAN
## ==============================

Tulis **hanya** sub-bab berikut, dalam bahasa Indonesia akademik formal, menggunakan paragraf (bukan bullet point), konsisten dengan gaya penulisan BAB 3 yang sudah ada:

---

### 3.2.2.2 Perancangan Sistem

Tulis berdasarkan:
- Tahap perancangan dalam Waterfall (sesuai teori di BAB 2)
- Arsitektur MVC Laravel yang nyata dari kode
- Perancangan database: sebutkan **nama tabel yang benar-benar ada** dari migrations
- Perancangan antarmuka: sesuaikan dengan fitur/modul yang ada di routes
- Diagram yang digunakan (Use Case / Activity / ERD — sesuaikan dengan yang sudah disebut di BAB 3 sebelumnya)
- Panjang: 3–5 paragraf

---

### 3.2.2.3 Implementasi Sistem

Tulis berdasarkan:
- Tahap implementasi dalam Waterfall
- Sebutkan **versi Laravel yang nyata** dari composer.json
- Peran masing-masing teknologi: Laravel (MVC/backend), MySQL (database relasional), Vite (asset bundler/frontend build tool)
- Sebutkan tools pendukung nyata: Composer, npm, php artisan, dll.
- Modul/fitur yang diimplementasi (dari routes & controllers yang ada)
- Panjang: 3–5 paragraf

---

### 3.2.2.4 Pengujian Sistem

Tulis berdasarkan:
- Tahap pengujian dalam Waterfall
- Metode: **Black Box Testing** (wajib) + UAT jika relevan dengan konteks objek penelitian
- Ruang lingkup pengujian: **sebutkan fitur/modul nyata** dari routes yang ada
- Format tabel pengujian: [Nama Uji | Skenario Input | Output yang Diharapkan | Hasil Aktual | Status]
- Berikan **3–5 contoh baris tabel pengujian** berdasarkan fitur nyata yang ada di routes
- Panjang: 3–5 paragraf + tabel contoh

---

### 3.2.2.5 Evaluasi dan Perbaikan

Tulis berdasarkan:
- Tujuan evaluasi pasca-pengujian dalam siklus Waterfall
- Proses identifikasi bug/kekurangan dari hasil Black Box Testing
- Mekanisme perbaikan dan iterasi
- Kesesuaian hasil akhir dengan tujuan penelitian di BAB 1
- Pernyataan bahwa sistem siap digunakan/diserahkan kepada pengguna di instansi yang disebutkan
- Panjang: 2–4 paragraf

---

## ==============================
## ATURAN OUTPUT
## ==============================

- Gunakan heading: ### 3.2.2.2 Perancangan Sistem, dst.
- Tulis dalam **paragraf penuh**, bukan poin/bullet
- Bahasa: **Indonesia formal dan akademik**
- Gaya penulisan harus **menyambung seamless** dari sub-bab 3.2.2.1 yang sudah ada
- Gunakan nama tabel, fitur, dan teknologi yang **benar-benar ada** di kode — jangan mengarang
- Jika ada istilah teknis, jelaskan singkat sesuai konteks BAB 2
- Jangan tambahkan sub-bab di luar yang diminta
- Jangan tambahkan daftar pustaka, catatan kaki, atau penutup bab
