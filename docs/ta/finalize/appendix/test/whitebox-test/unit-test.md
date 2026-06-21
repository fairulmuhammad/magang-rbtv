# Laporan Analisis Kode Pengujian White-box dan Unit Testing

Dokumen ini memuat seluruh pengujian white-box dan unit test. Penamaan test telah diseragamkan menggunakan prefiks `WB-`.

## 1. Lingkup Pengujian dan Prasyarat

Pengujian ini memvalidasi logika internal model, policy, dan aturan otorisasi yang berjalan pada lapisan kode tanpa interaksi HTTP langsung.

### Data Pengguna untuk Pengujian Manual
* Admin / Redaktur: `admin@rbtv.com` (Role: admin)
* Editor / Supervisor: `editor-fairul@rbtv.com` (Role: editor)
* Writer: `writer-fairul@rbtv.com` (Role: writer)

## 2. Ringkasan Eksekusi Pengujian Otomatis

Seluruh suite pengujian white-box / unit dijalankan di dalam kontainer Docker `magang-server-app` menggunakan perintah:

```bash
docker exec -it magang-server-app php artisan test \
tests/WhiteBox/CustomRBACUnitTest.php \
tests/WhiteBox/ArticlePolicyUnitTest.php \
tests/WhiteBox/ArticleModelUnitTest.php
```

| File Uji | Jumlah Kasus Uji | Jumlah Assertion | Status |
| :--- | :---: | :---: | :---: |
| `tests/WhiteBox/CustomRBACUnitTest.php` | 2 | 7 | PASS (100%) |
| `tests/WhiteBox/ArticlePolicyUnitTest.php` | 4 | 9 | PASS (100%) |
| `tests/WhiteBox/ArticleModelUnitTest.php` | 2 | 3 | PASS (100%) |

**Total White-box / Unit:** 8 Kasus Uji (19 Assertion) berhasil dilewati dengan tingkat kelulusan 100%.

## 3. Analisis File Pengujian dan Skenario Manual

### A. File Pengujian: `tests/WhiteBox/CustomRBACUnitTest.php`
Fungsi kode: menguji logika internal model `User.php` secara terisolasi.

##### 1. Test: `[WB-USR-001] & [WB-USR-002] fungsi isAdmin() mengembalikan boolean yang benar berdasarkan peran`
* Cara bekerja kode: memanggil `$user->isAdmin()` pada user admin dan writer.
* Skenario manual: login admin vs login writer untuk memeriksa akses kontrol admin.
* Status: PASS

##### 2. Test: `[WB-USR-003] & [WB-USR-004] & [WB-USR-005] fungsi hasPermission() mengeksekusi matrik akses Custom RBAC dengan akurat`
* Cara bekerja kode: memverifikasi hak `article.publish`, `article.approve`, `article.submit`, dan `article.review`.
* Skenario manual: cek menu aksi pada editor dan writer.
* Status: PASS

### B. File Pengujian: `tests/WhiteBox/ArticlePolicyUnitTest.php`
Fungsi kode: menguji `ArticlePolicy` untuk perlindungan manipulasi data artikel.

##### 1. Test: `[WB-POL-001] & [WB-POL-002] & [WB-POL-003] policy view memisahkan hak lihat berdasarkan kepemilikan dan peran`
* Cara bekerja kode: policy `view()` untuk penulis A, penulis B, dan editor.
* Skenario manual (MN-WRK-002): buka detail naskah milik orang lain.
* Status: PASS

##### 2. Test: `[WB-POL-004] & [WB-POL-005] policy update menjamin writer hanya mengedit artikel miliknya sendiri`
* Cara bekerja kode: policy `update()` untuk penulis asli dan penulis lain.
* Skenario manual (MN-WRK-002): buka halaman edit naskah milik orang lain.
* Status: PASS

##### 3. Test: `[WB-POL-006] & [WB-POL-007] policy submit hanya membolehkan penulis asli`
* Cara bekerja kode: policy `submit()` hanya true untuk pemilik naskah.
* Skenario manual: editor mencari tombol Submit pada draft milik orang lain.
* Status: PASS

##### 4. Test: `[WB-POL-008] & [WB-POL-009] policy publish terkunci eksklusif hanya untuk admin`
* Cara bekerja kode: policy `publish()` hanya true untuk admin.
* Skenario manual (MN-WRK-010): editor memeriksa opsi publish pada final review.
* Status: PASS

### C. File Pengujian: `tests/WhiteBox/ArticleModelUnitTest.php`
Fungsi kode: menguji manipulasi data pada level model `Article.php`.

##### 1. Test: `[WB-MOD-001] boot method secara otomatis meng-generate slug saat artikel dibuat`
* Cara bekerja kode: menyimpan artikel tanpa slug lalu mengecek slug otomatis terisi.
* Skenario manual (MN-MOD-001): buat artikel dengan judul tertentu lalu cek database.
* Status: PASS

##### 2. Test: `[WB-MOD-002] scopePublished() hanya mengembalikan artikel dengan status published`
* Cara bekerja kode: query `Article::published()->get()`.
* Skenario manual (MN-MOD-002): cek portal publik, pastikan draft/archived tidak tampil.
* Status: PASS