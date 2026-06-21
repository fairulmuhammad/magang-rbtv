# Laporan Analisis Kode Pengujian Black-box (Feature & UI Testing)

Dokumen ini memuat seluruh pengujian black-box (feature testing dan UI testing). Penamaan kasus uji menggunakan prefiks `BB-FT-` untuk Feature Testing (integrasi dan fungsional backend) dan `BB-UI-` untuk UI/Antarmuka Testing ( Filament CMS).

## 1. Lingkup Pengujian dan Prasyarat

Pengujian ini memvalidasi mekanisme keamanan RBAC, isolasi data, alur kerja artikel, pencatatan audit log, dan notifikasi workflow pada portal berita Kabar Jogja baik melalui HTTP request maupun antarmuka visual.

### Data Pengguna untuk Pengujian Manual
* Admin / Redaktur: `admin@rbtv.com` (Role: admin)
* Editor / Supervisor: `editor-fairul@rbtv.com` (Role: editor)
* Writer: `writer-fairul@rbtv.com` (Role: writer)

## 2. Ringkasan Eksekusi Pengujian Otomatis

Seluruh suite pengujian black-box dijalankan di dalam kontainer Docker `magang-server-app` menggunakan perintah:

```bash
docker exec -it magang-server-app php artisan test \
tests/BlackBox/BlackboxUITest.php \
tests/BlackBox/CustomRBACFeatureTest.php \
tests/BlackBox/ArticleWorkflowFeatureTest.php \
tests/BlackBox/AuditLogTest.php \
tests/BlackBox/WorkflowNotificationTest.php
```

| File Uji | Jumlah Kasus Uji | Jumlah Assertion | Status |
| :--- | :---: | :---: | :---: |
| `tests/BlackBox/BlackboxUITest.php` | 8 | 11 | PASS (100%) |
| `tests/BlackBox/CustomRBACFeatureTest.php` | 5 | 6 | PASS (100%) |
| `tests/BlackBox/ArticleWorkflowFeatureTest.php` | 10 | 11 | PASS (100%) |
| `tests/BlackBox/AuditLogTest.php` | 1 | 7 | PASS (100%) |
| `tests/BlackBox/WorkflowNotificationTest.php` | 5 | 21 | PASS (100%) |

**Total Black-box:** 29 Kasus Uji (56 Assertion) berhasil dilewati dengan tingkat kelulusan 100%.

## 3. Analisis File Pengujian dan Skenario Manual

### A. File Pengujian: `tests/BlackBox/BlackboxUITest.php`
Fungsi kode: menguji antarmuka sistem (CMS Filament) untuk mendeteksi kesesuaian hak akses visual dan fungsionalitas tombol/form di halaman web.

##### 1. Test: `[BB-UI-RBAC-001] guest dialihkan ke halaman login saat mencoba mengakses dashboard admin`
* Cara bekerja kode: GET ke `/admin` tanpa autentikasi dan assert redirect ke `/admin/login`.
* Skenario manual (MN-SEC-001): akses `http://localhost:8087/admin` saat guest.
* Hasil diharapkan: dialihkan ke `http://localhost:8087/admin/login`.
* Status: PASS

##### 2. Test: `[BB-UI-RBAC-002] & [BB-UI-RBAC-003] menu user management tidak dapat diakses oleh writer dan editor`
* Cara bekerja kode: GET ke `/admin/users` sebagai writer dan editor, assert `403 Forbidden`.
* Skenario manual (MN-SEC-002): login writer/editor lalu akses paksa `http://localhost:8087/admin/users`.
* Hasil diharapkan: halaman 403 dan menu Users tersembunyi.
* Status: PASS

##### 3. Test: `[BB-UI-RBAC-006] halaman user management berhasil diakses oleh admin`
* Cara bekerja kode: GET ke `/admin/users` sebagai admin, assert sukses.
* Skenario manual (MN-SEC-003): login admin lalu buka `http://localhost:8087/admin/users`.
* Hasil diharapkan: halaman user management tampil normal.
* Status: PASS

##### 4. Test: `[BB-UI-RBAC-004] & [BB-UI-RBAC-005] tabel artikel mengisolasi tampilan data berdasarkan ownership untuk writer`
* Cara bekerja kode: policy `view()` mengembalikan false untuk writer atas naskah orang lain dan true untuk editor.
* Skenario manual (MN-WRK-002): login writer lalu akses edit artikel milik admin.
* Hasil diharapkan: 403/404.
* Status: PASS

##### 5. Test: `[BB-UI-ART-001] & [BB-UI-ART-002] form pembuatan artikel memicu error validasi jika title atau content kosong`
* Cara bekerja kode: memverifikasi validasi form create article.
* Skenario manual (MN-MOD-001): kosongkan Title dan Content lalu klik Save.
* Hasil diharapkan: error validasi muncul.
* Status: PASS

##### 6. Test: `[BB-UI-ART-003] writer tidak menemukan opsi status published di form antarmuka`
* Cara bekerja kode: memeriksa `can('publish')` untuk writer bernilai false.
* Skenario manual (MN-WRK-010): buka form artikel sebagai writer.
* Hasil diharapkan: opsi Published tidak muncul.
* Status: PASS

##### 7. Test: `[BB-UI-ART-004] editor dilarang memberikan status revision requested tanpa catatan revisi di UI`
* Cara bekerja kode: status Revision Requested wajib memiliki catatan revisi.
* Skenario manual (MN-WRK-005 - Validasi): request revisions tanpa notes.
* Hasil diharapkan: pesan “Revision notes are required”.
* Status: PASS

##### 8. Test: `[BB-UI-USR-001] admin dicegah untuk menghapus akunnya sendiri (lockout prevention) dari aksi UI`
* Cara bekerja kode: policy `delete` menolak jika target user adalah user aktif.
* Skenario manual (MN-SEC-004): login admin lalu cek baris akun sendiri.
* Hasil diharapkan: tombol Delete disembunyikan/dinonaktifkan.
* Status: PASS

### B. File Pengujian: `tests/BlackBox/CustomRBACFeatureTest.php`
Fungsi kode: menguji efektivitas RBAC di level HTTP menggunakan middleware kustom.

##### 1. Test: `[BB-FT-RBAC-001] writer dicegah membaca daftar user oleh middleware`
* Skenario manual: login writer lalu akses `/admin/users`.
* Hasil diharapkan: 403 Forbidden.
* Status: PASS

##### 2. Test: `[BB-FT-RBAC-002] editor dicegah membaca daftar user oleh middleware`
* Skenario manual: login editor lalu akses `/admin/users`.
* Hasil diharapkan: 403 Forbidden.
* Status: PASS

##### 3. Test: `[BB-FT-RBAC-003] admin diberi izin membaca daftar user`
* Skenario manual: login admin lalu buka `/admin/users`.
* Hasil diharapkan: halaman terbuka sukses.
* Status: PASS

##### 4. Test: `[BB-FT-RBAC-004] admin berhasil mengeksekusi penghapusan user (CRUD Admin)`
* Skenario manual: login admin lalu hapus user lain.
* Hasil diharapkan: data user terhapus.
* Status: PASS

##### 5. Test: `[BB-FT-RBAC-005] admin dicegah melakukan manipulasi penghapusan pada akun sendiri`
* Skenario manual: login admin lalu cek aksi hapus pada akun sendiri.
* Hasil diharapkan: aksi hapus diblokir.
* Status: PASS

### C. File Pengujian: `tests/BlackBox/ArticleWorkflowFeatureTest.php`
Fungsi kode: menguji integrasi siklus editorial artikel melalui `ArticleWorkflowService`.

##### 1. Test: `[BB-FT-ART-001] writer menyimpan naskah baru dengan status draft secara default`
* Skenario manual (MN-WRK-001): login writer dan buat artikel baru.
* Hasil diharapkan: status Draft.
* Status: PASS

##### 2. Test: `[BB-FT-ART-002] writer tidak diizinkan mengubah (update) naskah milik writer lain`
* Skenario manual (MN-WRK-002): login writer lalu akses edit artikel milik writer lain.
* Hasil diharapkan: 403/404.
* Status: PASS

##### 3. Test: `[BB-FT-ART-003] writer melakukan submit naskah draft ke editor (Transisi Draft -> Submitted)`
* Skenario manual (MN-WRK-003): klik Submit to Editor pada draft milik sendiri.
* Hasil diharapkan: status Submitted.
* Status: PASS

##### 4. Test: `[BB-FT-ART-004] editor memulai peninjauan artikel (Transisi Submitted -> Under Review)`
* Skenario manual (MN-WRK-004): klik Start Review pada artikel submitted.
* Hasil diharapkan: status Under Review.
* Status: PASS

##### 5. Test: `[BB-FT-ART-005] & [BB-FT-ART-006] editor mengirim kembali naskah untuk direvisi oleh writer (Transisi Review -> Revision Requested)`
* Skenario manual (MN-WRK-005 - Success): isi catatan revisi lalu submit.
* Hasil diharapkan: status Revision Requested dan notifikasi terkirim.
* Status: PASS

##### 6. Test: `[BB-FT-ART-007] editor menyetujui artikel untuk diteruskan ke redaktur (Transisi Review -> Approved)`
* Skenario manual (MN-WRK-006): klik Approve & Send to Redaktur.
* Hasil diharapkan: status Approved by Supervisor.
* Status: PASS

##### 7. Test: `[BB-FT-ART-008] editor melakukan serah terima ke tahap akhir (Transisi Approved -> Final Review)`
* Skenario manual (MN-WRK-007): klik Send to Final Review.
* Hasil diharapkan: status Final Review by Redaktur.
* Status: PASS

##### 8. Test: `[BB-FT-ART-009] admin mempublikasikan naskah secara resmi (Transisi Final Review -> Published)`
* Skenario manual (MN-WRK-008): klik Publish sebagai admin.
* Hasil diharapkan: status Published.
* Status: PASS

##### 9. Test: `[BB-FT-ART-010] admin mengarsipkan naskah lawas (Transisi Published -> Archived)`
* Skenario manual (MN-WRK-009): pilih Archive pada artikel published.
* Hasil diharapkan: status Archived.
* Status: PASS

##### 10. Test: `[BB-FT-ART-011] writer secara paksa mem-bypass status ke published harus digagalkan (Exception)`
* Skenario manual (MN-WRK-010): writer mencoba mem-bypass ke Published.
* Hasil diharapkan: ditolak dan opsi Published tidak muncul.
* Status: PASS

### D. File Pengujian: `tests/BlackBox/AuditLogTest.php`
Fungsi kode: memastikan setiap transisi workflow dicatat di tabel `audit_logs`.

##### 1. Test: `[BB-FT-AL-001] workflow transition creates audit log entry`
* Skenario manual (MN-AUD-001): lakukan transisi status artikel lalu cek audit log.
* Hasil diharapkan: log baru tercatat dengan aktor, aksi, status asal, dan status tujuan.
* Status: PASS

### E. File Pengujian: `tests/BlackBox/WorkflowNotificationTest.php`
Fungsi kode: menguji pengiriman notifikasi internal saat status artikel berubah.

##### 1. Test: `[BB-FT-WN-001] submit notification reaches supervisors and redaktur with the expected payload`
* Skenario manual (MN-NOT-001): writer submit draft lalu cek notifikasi editor/admin.
* Status: PASS

##### 2. Test: `[BB-FT-WN-002] revision request notification includes the editor feedback for the author`
* Skenario manual (MN-NOT-002): editor request revisi lalu cek notifikasi writer.
* Status: PASS

##### 3. Test: `[BB-FT-WN-003] final review notification only reaches redaktur`
* Skenario manual (MN-NOT-003): editor kirim ke Final Review lalu cek notifikasi admin.
* Status: PASS

##### 4. Test: `[BB-FT-WN-004] publish notification reaches the author and editorial staff except the actor`
* Skenario manual (MN-NOT-004): admin publish lalu cek notifikasi penulis/editor lain.
* Status: PASS

##### 5. Test: `[BB-FT-WN-005] archive notification reaches the author and editorial staff except the actor`
* Skenario manual (MN-NOT-005): admin archive lalu cek notifikasi penulis/editor lain.
* Status: PASS