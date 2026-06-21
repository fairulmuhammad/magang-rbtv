# Laporan Analisis Kode Pengujian White-box (Unit & Path Testing)

Dokumen ini memuat seluruh pengujian white-box (unit testing dan path testing). Penamaan kasus uji menggunakan prefiks `WB-UT-` untuk Unit Testing dan `WB-PT-` untuk Path/Control Flow Testing.

## 1. Lingkup Pengujian dan Prasyarat

Pengujian ini memvalidasi logika internal model, policy, aturan otorisasi, serta jalur percabangan layanan workflow yang berjalan pada lapisan kode tanpa interaksi HTTP langsung.

### Data Pengguna untuk Pengujian Manual
* Admin / Redaktur: `admin@rbtv.com` (Role: admin)
* Editor / Supervisor: `editor-fairul@rbtv.com` (Role: editor)
* Writer: `writer-fairul@rbtv.com` (Role: writer)

## 2. Ringkasan Eksekusi Pengujian Otomatis

Seluruh suite pengujian white-box dijalankan di dalam kontainer Docker `magang-server-app` menggunakan perintah:

```bash
docker exec -it magang-server-app php artisan test \
tests/WhiteBox/CustomRBACUnitTest.php \
tests/WhiteBox/ArticlePolicyUnitTest.php \
tests/WhiteBox/ArticleModelUnitTest.php \
tests/WhiteBox/WhiteBoxTest.php
```

| File Uji | Jumlah Kasus Uji | Jumlah Assertion | Status |
| :--- | :---: | :---: | :---: |
| `tests/WhiteBox/CustomRBACUnitTest.php` | 2 | 7 | PASS (100%) |
| `tests/WhiteBox/ArticlePolicyUnitTest.php` | 4 | 9 | PASS (100%) |
| `tests/WhiteBox/ArticleModelUnitTest.php` | 2 | 3 | PASS (100%) |
| `tests/WhiteBox/WhiteBoxTest.php` | 14 | 33 | PASS (100%) |

**Total White-box:** 22 Kasus Uji (52 Assertion) berhasil dilewati dengan tingkat kelulusan 100%.

## 3. Analisis File Pengujian dan Skenario Manual

### A. File Pengujian: `tests/WhiteBox/CustomRBACUnitTest.php`
Fungsi kode: menguji logika internal model `User.php` secara terisolasi.

##### 1. Test: `[WB-UT-USR-001] & [WB-UT-USR-002] fungsi isAdmin() mengembalikan boolean yang benar berdasarkan peran`
* Cara bekerja kode: memanggil `$user->isAdmin()` pada user admin dan writer.
* Skenario manual: login admin vs login writer untuk memeriksa akses kontrol admin.
* Status: PASS

##### 2. Test: `[WB-UT-USR-003] & [WB-UT-USR-004] & [WB-UT-USR-005] fungsi hasPermission() mengeksekusi matrik akses Custom RBAC dengan akurat`
* Cara bekerja kode: memverifikasi hak `article.publish`, `article.approve`, `article.submit`, dan `article.review`.
* Skenario manual: cek menu aksi pada editor dan writer.
* Status: PASS

### B. File Pengujian: `tests/WhiteBox/ArticlePolicyUnitTest.php`
Fungsi kode: menguji `ArticlePolicy` untuk perlindungan manipulasi data artikel.

##### 1. Test: `[WB-UT-POL-001] & [WB-UT-POL-002] & [WB-UT-POL-003] policy view memisahkan hak lihat berdasarkan kepemilikan dan peran`
* Cara bekerja kode: policy `view()` untuk penulis A, penulis B, dan editor.
* Skenario manual (MN-WRK-002): buka detail naskah milik orang lain.
* Status: PASS

##### 2. Test: `[WB-UT-POL-004] & [WB-UT-POL-005] policy update menjamin writer hanya mengedit artikel miliknya sendiri`
* Cara bekerja kode: policy `update()` untuk penulis asli dan penulis lain.
* Skenario manual (MN-WRK-002): buka halaman edit naskah milik orang lain.
* Status: PASS

##### 3. Test: `[WB-UT-POL-006] & [WB-UT-POL-007] policy submit hanya membolehkan penulis asli`
* Cara bekerja kode: policy `submit()` hanya true untuk pemilik naskah.
* Skenario manual: editor mencari tombol Submit pada draft milik orang lain.
* Status: PASS

##### 4. Test: `[WB-UT-POL-008] & [WB-UT-POL-009] policy publish terkunci eksklusif hanya untuk admin`
* Cara bekerja kode: policy `publish()` hanya true untuk admin.
* Skenario manual (MN-WRK-010): editor memeriksa opsi publish pada final review.
* Status: PASS

### C. File Pengujian: `tests/WhiteBox/ArticleModelUnitTest.php`
Fungsi kode: menguji manipulasi data pada level model `Article.php`.

##### 1. Test: `[WB-UT-MOD-001] boot method secara otomatis meng-generate slug saat artikel dibuat`
* Cara bekerja kode: menyimpan artikel tanpa slug lalu mengecek slug otomatis terisi.
* Skenario manual (MN-MOD-001): buat artikel dengan judul tertentu lalu cek database.
* Status: PASS

##### 2. Test: `[WB-UT-MOD-002] scopePublished() hanya mengembalikan artikel dengan status published`
* Cara bekerja kode: query `Article::published()->get()`.
* Skenario manual (MN-MOD-002): cek portal publik, pastikan draft/archived tidak tampil.
* Status: PASS

### D. File Pengujian: `tests/WhiteBox/WhiteBoxTest.php`
Fungsi kode: melakukan pengujian basis path / control flow testing terhadap `ArticleWorkflowService` dan notifikasi alur kerja.

##### 1. Test: `[WB-PT-M1-P1] s.d [WB-PT-M1-P9] pengujian basis path alur kerja editorial`
* Cara bekerja kode: menguji semua kemungkinan transisi status, validasi hak transisi, pencatatan waktu transisi, dan pencatatan audit log secara otomatis.
* Skenario manual: simulasi transisi status artikel dari draft hingga terbit / diarsipkan serta pemeriksaan log database.
* Status: PASS

##### 2. Test: `[WB-PT-M2-P1] s.d [WB-PT-M2-P5] pengujian basis path notifikasi alur kerja`
* Cara bekerja kode: memastikan notifikasi dikirimkan hanya kepada peran yang berhak menerima saat terjadi transisi status tertentu.
* Skenario manual: memverifikasi kotak masuk notifikasi untuk masing-masing pengguna (penulis, editor, admin) setelah transisi.
* Status: PASS