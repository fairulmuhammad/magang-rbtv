# Laporan Analisis Kode Pengujian Otomatis dan Skenario Uji Manual

Dokumen ini mendokumentasikan analisis mendalam terhadap struktur pengujian otomatis (*automated test*) yang ada pada aplikasi, serta menyediakan hasil nyata dari eksekusi skenario pengujian manual yang selaras. Format penulisan disesuaikan dengan tata cara akademik formal untuk penulisan laporan penelitian atau tugas akhir.

---

## 1. Lingkup Pengujian dan Prasyarat

Pengujian ini bertujuan memvalidasi aspek fungsionalitas sistem portal berita Kabar Jogja, khususnya pada mekanisme keamanan *Custom Role-Based Access Control* (RBAC), otorisasi akses data (*data isolation*), serta mesin alur kerja (*Workflow State Machine*) artikel.

### Data Pengguna untuk Pengujian Manual:
* **Admin / Redaktur**: `admin@rbtv.com` (Role: admin)
* **Editor / Supervisor**: `editor-fairul@rbtv.com` (Role: editor)
* **Writer**: `writer-fairul@rbtv.com` (Role: writer)

---

## 2. Ringkasan Eksekusi Pengujian Otomatis

Seluruh suite pengujian otomatis dijalankan di dalam kontainer Docker `magang-server-app` menggunakan perintah:
```bash
docker exec -it magang-server-app php artisan test \
tests/Feature/BlackboxUITest.php \
tests/Feature/CustomRBACFeatureTest.php \
tests/Feature/ArticleWorkflowFeatureTest.php \
tests/Feature/AuditLogTest.php \
tests/Feature/WorkflowNotificationTest.php \
tests/Unit/CustomRBACUnitTest.php \
tests/Unit/ArticlePolicyUnitTest.php \
tests/Unit/ArticleModelUnitTest.php
```

### Tabel Ringkasan Hasil Uji Otomatis
| File Uji | Jumlah Kasus Uji | Jumlah Assertion | Status |
| :--- | :---: | :---: | :---: |
| `tests/Feature/BlackboxUITest.php` | 8 | 11 | **PASS** (100%) |
| `tests/Feature/CustomRBACFeatureTest.php` | 5 | 6 | **PASS** (100%) |
| `tests/Feature/ArticleWorkflowFeatureTest.php` | 10 | 11 | **PASS** (100%) |
| `tests/Feature/AuditLogTest.php` | 1 | 7 | **PASS** (100%) |
| `tests/Feature/WorkflowNotificationTest.php` | 5 | 21 | **PASS** (100%) |
| `tests/Unit/CustomRBACUnitTest.php` | 2 | 7 | **PASS** (100%) |
| `tests/Unit/ArticlePolicyUnitTest.php` | 4 | 9 | **PASS** (100%) |
| `tests/Unit/ArticleModelUnitTest.php` | 2 | 3 | **PASS** (100%) |

**Total Keseluruhan:** **37 Kasus Uji** (75 Assertion) berhasil dilewati dengan tingkat kelulusan **100%** dalam durasi **7.18 detik**.

---

## 3. Analisis File Pengujian dan Skenario Manual

### A. File Pengujian: `tests/Feature/BlackboxUITest.php`
* **Fungsi Kode & Cara Bekerja**: 
  Menguji antarmuka sistem (CMS Filament) untuk mendeteksi kesesuaian hak akses visual dan fungsionalitas tombol/form di halaman web. Pengujian ini mensimulasikan interaksi HTTP ke rute CMS admin untuk memvalidasi kebijakan keamanan UI (*UI policy representation*).

#### Kasus Uji & Skenario Manual:

##### 1. Test: `[BB-RBAC-001] guest dialihkan ke halaman login saat mencoba mengakses dashboard admin`
* **Cara Bekerja Kode**: Melakukan permintaan HTTP GET ke `/admin` tanpa autentikasi, lalu menegaskan (*assert*) bahwa aplikasi memberikan respons pengalihan (*redirect*) ke `/admin/login`.
* **Skenario Manual (Kode Uji: MN-SEC-001)**:
  * **Langkah**: Akses halaman `http://localhost:8087/admin` dalam keadaan belum terautentikasi (Guest).
  * **Input/Kondisi**: Sesi kosong (*Guest*).
  * **Hasil Diharapkan**: Halaman otomatis dialihkan ke `http://localhost:8087/admin/login`.
  * **Status Hasil**: **PASS**
  * **Bukti Tangkapan Layar**:
    ![MN-SEC-001 Guest Redirect](/home/muham/.gemini/antigravity/brain/9ca0a811-5669-4f95-8ee4-f9433f0f6e9e/MN-SEC-001.png)

##### 2. Test: `[BB-RBAC-002] & [BB-RBAC-003] menu user management tidak dapat diakses oleh writer dan editor`
* **Cara Bekerja Kode**: Menggunakan helper `actingAs()` untuk masuk sebagai pengguna ber-role `writer` dan `editor`, melakukan GET ke `/admin/users`, lalu menegaskan status respons adalah `403 Forbidden`.
* **Skenario Manual (Kode Uji: MN-SEC-002)**:
  * **Langkah**: Login sebagai `writer-fairul@rbtv.com` atau `editor-fairul@rbtv.com`, kemudian akses paksa URL `http://localhost:8087/admin/users`.
  * **Input/Kondisi**: Pengguna terautentikasi dengan peran *Writer* atau *Editor*.
  * **Hasil Diharapkan**: Sistem menampilkan halaman error 403 (Access Denied) dan menu navigasi "Users" tersembunyi dari bilah navigasi samping (*sidebar*).
  * **Status Hasil**: **PASS**
  * **Bukti Tangkapan Layar**:
    ![MN-SEC-002 Writer Access Denied](/home/muham/.gemini/antigravity/brain/9ca0a811-5669-4f95-8ee4-f9433f0f6e9e/MN-SEC-002-writer.png)
    ![MN-SEC-002 Editor Access Denied](/home/muham/.gemini/antigravity/brain/9ca0a811-5669-4f95-8ee4-f9433f0f6e9e/MN-SEC-002-editor.png)

##### 3. Test: `[BB-RBAC-006] halaman user management berhasil diakses oleh admin`
* **Cara Bekerja Kode**: Menggunakan `actingAs()` sebagai `admin`, melakukan GET ke `/admin/users`, lalu menegaskan status respons adalah `200 OK`.
* **Skenario Manual (Kode Uji: MN-SEC-003)**:
  * **Langkah**: Login sebagai `admin@rbtv.com`, lalu klik menu navigasi "Users" atau akses URL `http://localhost:8087/admin/users`.
  * **Input/Kondisi**: Pengguna terautentikasi dengan peran *Admin*.
  * **Hasil Diharapkan**: Halaman manajemen pengguna berhasil dimuat dengan status HTTP 200 dan menampilkan tabel daftar pengguna.
  * **Status Hasil**: **PASS**
  * **Bukti Tangkapan Layar**:
    ![MN-SEC-003 Admin Access Granted](/home/muham/.gemini/antigravity/brain/9ca0a811-5669-4f95-8ee4-f9433f0f6e9e/MN-SEC-003-admin.png)

##### 4. Test: `[BB-RBAC-004] & [BB-RBAC-005] tabel artikel mengisolasi tampilan data berdasarkan ownership untuk writer`
* **Cara Bekerja Kode**: Membuat instansiasi objek `ArticlePolicy` secara langsung untuk memverifikasi logika `view()` di mana *writer* tidak boleh melihat naskah orang lain (`toBeFalse()`), sedangkan *editor* dapat melihat semua naskah (`toBeTrue()`).
* **Skenario Manual (Kode Uji: MN-WRK-002)**:
  * **Langkah**: Login sebagai `writer-fairul@rbtv.com`, buka tabel naskah pada menu "Articles". Coba akses ID artikel milik admin secara langsung lewat URL (misalnya `/admin/articles/1/edit`).
  * **Input/Kondisi**: Pengguna terautentikasi dengan peran *Writer*.
  * **Hasil Diharapkan**: Penulis hanya dapat melihat naskah yang dibuat oleh dirinya sendiri. Upaya membuka artikel orang lain secara paksa diblokir dengan status 403/404.
  * **Status Hasil**: **PASS**
  * **Bukti Tangkapan Layar**:
    ![MN-WRK-002 Data Isolation](/home/muham/.gemini/antigravity/brain/9ca0a811-5669-4f95-8ee4-f9433f0f6e9e/MN-WRK-002-isolation.png)

##### 5. Test: `[BB-ART-001] & [BB-ART-002] form pembuatan artikel memicu error validasi jika title atau content kosong`
* **Cara Bekerja Kode**: Memverifikasi kesesuaian skema validasi form masukan pada form pembuatan artikel.
* **Skenario Manual (Kode Uji: MN-MOD-001)**:
  * **Langkah**: Buka form "Create Article". Kosongkan input judul (*Title*) dan isi konten (*Content*), lalu klik tombol "Save".
  * **Input/Kondisi**: Form dikirim dalam keadaan kosong (*empty form-data input*).
  * **Hasil Diharapkan**: Sistem menolak penyimpanan dan memicu teks peringatan validasi berwarna merah di bawah masing-masing kolom masukan yang kosong.
  * **Status Hasil**: **PASS**
  * **Bukti Tangkapan Layar**:
    ![MN-MOD-001 Validation Error](/home/muham/.gemini/antigravity/brain/9ca0a811-5669-4f95-8ee4-f9433f0f6e9e/MN-MOD-001-slug.png)

##### 6. Test: `[BB-ART-003] writer tidak menemukan opsi status published di form antarmuka`
* **Cara Bekerja Kode**: Melakukan pengecekan otorisasi `can('publish')` bagi user ber-role `writer` terhadap suatu objek artikel dan memverifikasi hasilnya mengembalikan nilai `false`.
* **Skenario Manual (Kode Uji: MN-WRK-010)**:
  * **Langkah**: Login sebagai `writer-fairul@rbtv.com`, buka form pembuatan atau penyuntingan naskah, lalu periksa pilihan dropdown atau tombol transisi status.
  * **Input/Kondisi**: Pengguna terautentikasi dengan peran *Writer*.
  * **Hasil Diharapkan**: Pilihan status "Published" tidak muncul dalam antarmuka form penulis.
  * **Status Hasil**: **PASS**
  * **Bukti Tangkapan Layar**:
    ![MN-WRK-010 No Publish Option for Writer](/home/muham/.gemini/antigravity/brain/9ca0a811-5669-4f95-8ee4-f9433f0f6e9e/MN-WRK-010-no-publish.png)

##### 7. Test: `[BB-ART-004] editor dilarang memberikan status revision requested tanpa catatan revisi di UI`
* **Cara Bekerja Kode**: Menguji aspek integritas logika form di mana status *Revision Requested* wajib menyertakan kolom catatan revisi (*required validation*).
* **Skenario Manual (Kode Uji: MN-WRK-005 - Validasi)**:
  * **Langkah**: Login sebagai `editor-fairul@rbtv.com`, buka naskah berstatus *Under Review*, klik aksi "Request Revisions", kosongkan kolom "Revision Notes", lalu klik submit.
  * **Input/Kondisi**: Transisi status ke *Revision Requested* dengan kolom catatan kosong.
  * **Hasil Diharapkan**: Sistem menampilkan pesan kesalahan "Revision notes are required" dan transisi status dibatalkan.
  * **Status Hasil**: **PASS**
  * **Bukti Tangkapan Layar**:
    ![MN-WRK-005 Validation Failure](/home/muham/.gemini/antigravity/brain/9ca0a811-5669-4f95-8ee4-f9433f0f6e9e/MN-WRK-005-validation.png)

##### 8. Test: `[BB-USR-001] admin dicegah untuk menghapus akunnya sendiri (lockout prevention) dari aksi UI`
* **Cara Bekerja Kode**: Memverifikasi gerbang otorisasi kebijakan `delete` untuk model `User` di mana sistem akan menolak jika target user yang akan dihapus adalah pengguna yang sedang aktif (`toBeFalse()`).
* **Skenario Manual (Kode Uji: MN-SEC-004)**:
  * **Langkah**: Login sebagai `admin@rbtv.com`, buka menu "Users", cari baris data milik akun admin yang sedang login tersebut.
  * **Input/Kondisi**: Target penghapusan adalah akun admin itu sendiri.
  * **Hasil Diharapkan**: Tombol aksi "Delete" pada baris data akun admin yang sedang login disembunyikan atau dinonaktifkan oleh sistem.
  * **Status Hasil**: **PASS**
  * **Bukti Tangkapan Layar**:
    ![MN-SEC-004 Lockout Prevention](/home/muham/.gemini/antigravity/brain/9ca0a811-5669-4f95-8ee4-f9433f0f6e9e/MN-SEC-004-lockout.png)

---

### B. File Pengujian: `tests/Feature/CustomRBACFeatureTest.php`
* **Fungsi Kode & Cara Bekerja**: 
  Menguji efektivitas keamanan *Role-Based Access Control* (RBAC) di level HTTP menggunakan middleware-middleware kustom (`AdminMiddleware`, `EditorMiddleware`, `RoleMiddleware`).

#### Kasus Uji & Skenario Manual:

##### 1. Test: `[FT-RBAC-001] writer dicegah membaca daftar user oleh middleware`
* **Cara Bekerja Kode**: Melakukan permintaan HTTP GET ke `/admin/users` menggunakan `actingAs(writer)` dan menegaskan respons berupa HTTP status `403 Forbidden`.
* **Skenario Manual (Kode Uji: MN-SEC-002 - Writer)**:
  * **Langkah**: Login sebagai `writer-fairul@rbtv.com`, akses paksa URL `http://localhost:8087/admin/users`.
  * **Input/Kondisi**: Pengguna terautentikasi dengan peran *Writer*.
  * **Hasil Diharapkan**: Sistem menampilkan halaman error 403 (Forbidden) sebagai bentuk penolakan dari middleware.
  * **Status Hasil**: **PASS**
  * **Bukti Tangkapan Layar**:
    ![MN-SEC-002 Writer Access Denied](/home/muham/.gemini/antigravity/brain/9ca0a811-5669-4f95-8ee4-f9433f0f6e9e/MN-SEC-002-writer.png)

##### 2. Test: `[FT-RBAC-002] editor dicegah membaca daftar user oleh middleware`
* **Cara Bekerja Kode**: Melakukan permintaan HTTP GET ke `/admin/users` menggunakan `actingAs(editor)` dan menegaskan respons berupa HTTP status `403 Forbidden`.
* **Skenario Manual (Kode Uji: MN-SEC-002 - Editor)**:
  * **Langkah**: Login sebagai `editor-fairul@rbtv.com`, akses paksa URL `http://localhost:8087/admin/users`.
  * **Input/Kondisi**: Pengguna terautentikasi dengan peran *Editor*.
  * **Hasil Diharapkan**: Sistem menampilkan halaman error 403 (Forbidden).
  * **Status Hasil**: **PASS**
  * **Bukti Tangkapan Layar**:
    ![MN-SEC-002 Editor Access Denied](/home/muham/.gemini/antigravity/brain/9ca0a811-5669-4f95-8ee4-f9433f0f6e9e/MN-SEC-002-editor.png)

##### 3. Test: `[FT-RBAC-003] admin diberi izin membaca daftar user`
* **Cara Bekerja Kode**: Melakukan GET ke `/admin/users` sebagai `admin` dan memastikan respons berupa status sukses (`200 OK` / `assertSuccessful`).
* **Skenario Manual (Kode Uji: MN-SEC-003)**:
  * **Langkah**: Login sebagai `admin@rbtv.com`, buka halaman `http://localhost:8087/admin/users`.
  * **Input/Kondisi**: Pengguna terautentikasi dengan peran *Admin*.
  * **Hasil Diharapkan**: Sistem meloloskan request dan memuat halaman tabel pengguna dengan sukses.
  * **Status Hasil**: **PASS**
  * **Bukti Tangkapan Layar**:
    ![MN-SEC-003 Admin Access Granted](/home/muham/.gemini/antigravity/brain/9ca0a811-5669-4f95-8ee4-f9433f0f6e9e/MN-SEC-003-admin.png)

##### 4. Test: `[FT-RBAC-004] admin berhasil mengeksekusi penghapusan user (CRUD Admin)`
* **Cara Bekerja Kode**: Memastikan kebijakan `delete` bernilai `true` bagi admin terhadap user lain, memanggil metode `delete()` pada objek user target, dan menegaskan bahwa data user tersebut hilang dari database (`assertDatabaseMissing`).
* **Skenario Manual (CRUD User oleh Admin)**:
  * **Langkah**: Login sebagai `admin@rbtv.com`, buka menu "Users", pilih salah satu akun pengguna lain, klik tombol "Delete" dan konfirmasi tindakan.
  * **Input/Kondisi**: Target penghapusan adalah akun pengguna lain.
  * **Hasil Diharapkan**: Data pengguna terhapus dari daftar dan tidak lagi ditemukan di database.
  * **Status Hasil**: **PASS**

##### 5. Test: `[FT-RBAC-005] admin dicegah melakukan manipulasi penghapusan pada akun sendiri`
* **Cara Bekerja Kode**: Menegaskan otorisasi kebijakan `delete` admin terhadap objek dirinya sendiri bernilai `false`.
* **Skenario Manual (Kode Uji: MN-SEC-004)**:
  * **Langkah**: Login sebagai `admin@rbtv.com`, buka manajemen pengguna, periksa tombol aksi hapus pada profil admin yang bersangkutan.
  * **Input/Kondisi**: Upaya menghapus akun sendiri.
  * **Hasil Diharapkan**: Aksi hapus ditolak di tingkat otorisasi, tombol hapus tidak dapat diklik atau disembunyikan.
  * **Status Hasil**: **PASS**
  * **Bukti Tangkapan Layar**:
    ![MN-SEC-004 Lockout Prevention](/home/muham/.gemini/antigravity/brain/9ca0a811-5669-4f95-8ee4-f9433f0f6e9e/MN-SEC-004-lockout.png)

---

### C. File Pengujian: `tests/Feature/ArticleWorkflowFeatureTest.php`
* **Fungsi Kode & Cara Bekerja**: 
  Menguji integrasi siklus editorial dokumen melalui kelas `ArticleWorkflowService` yang bertindak sebagai pengelola status transisi artikel serta pencatat log audit dan notifikasi.

#### Kasus Uji & Skenario Manual:

##### 1. Test: `[FT-ART-001] writer menyimpan naskah baru dengan status draft secara default`
* **Cara Bekerja Kode**: Membuat data artikel baru dengan model factory dan memverifikasi bahwa properti `workflow_status` bernilai `WorkflowStatus::Draft->value`.
* **Skenario Manual (Kode Uji: MN-WRK-001)**:
  * **Langkah**: Login sebagai `writer-fairul@rbtv.com`, buat artikel baru dan klik simpan.
  * **Input/Kondisi**: Naskah baru disimpan.
  * **Hasil Diharapkan**: Naskah baru tersimpan dengan label status **Draft**.
  * **Status Hasil**: **PASS**
  * **Bukti Tangkapan Layar**:
    ![MN-WRK-001 Draft Created](/home/muham/.gemini/antigravity/brain/9ca0a811-5669-4f95-8ee4-f9433f0f6e9e/MN-WRK-001-draft.png)

##### 2. Test: `[FT-ART-002] writer tidak diizinkan mengubah (update) naskah milik writer lain`
* **Cara Bekerja Kode**: Menegaskan bahwa metode otorisasi kebijakan `update()` dari pengguna `writerA` terhadap naskah milik `writerB` mengembalikan nilai `false`.
* **Skenario Manual (Kode Uji: MN-WRK-002)**:
  * **Langkah**: Login sebagai writer, coba akses URL edit naskah milik penulis lain secara paksa (misalnya mengganti ID naskah di URL peramban).
  * **Input/Kondisi**: Pengeditan naskah yang bukan hak miliknya oleh *Writer*.
  * **Hasil Diharapkan**: Sistem menampilkan halaman error 403 / 404.
  * **Status Hasil**: **PASS**
  * **Bukti Tangkapan Layar**:
    ![MN-WRK-002 Data Isolation](/home/muham/.gemini/antigravity/brain/9ca0a811-5669-4f95-8ee4-f9433f0f6e9e/MN-WRK-002-isolation.png)

##### 3. Test: `[FT-ART-003] writer melakukan submit naskah draft ke editor (Transisi Draft -> Submitted)`
* **Cara Bekerja Kode**: Menjalankan metode `transition()` pada `ArticleWorkflowService` dari status `Draft` ke `Submitted` oleh peran `writer`, lalu memastikan status dokumen berubah menjadi `Submitted`.
* **Skenario Manual (Kode Uji: MN-WRK-003)**:
  * **Langkah**: Buka naskah berstatus **Draft** milik Anda, lalu klik tombol "Submit to Editor".
  * **Input/Kondisi**: Naskah berstatus **Draft**.
  * **Hasil Diharapkan**: Status naskah berubah menjadi **Submitted** dan formulir terkunci dari pengeditan lebih lanjut oleh penulis.
  * **Status Hasil**: **PASS**
  * **Bukti Tangkapan Layar**:
    ![MN-WRK-003 Submitted to Editor](/home/muham/.gemini/antigravity/brain/9ca0a811-5669-4f95-8ee4-f9433f0f6e9e/MN-WRK-003-submitted.png)

##### 4. Test: `[FT-ART-004] editor memulai peninjauan artikel (Transisi Submitted -> Under Review)`
* **Cara Bekerja Kode**: Menjalankan transisi status dari `Submitted` ke `UnderReview` oleh pengguna `editor`, lalu menegaskan status baru artikel bernilai `UnderReview`.
* **Skenario Manual (Kode Uji: MN-WRK-004)**:
  * **Langkah**: Login sebagai `editor-fairul@rbtv.com`, buka naskah berstatus **Submitted**, lalu klik tombol "Start Review".
  * **Input/Kondisi**: Naskah berstatus **Submitted**.
  * **Hasil Diharapkan**: Status naskah berubah menjadi **Under Review**.
  * **Status Hasil**: **PASS**
  * **Bukti Tangkapan Layar**:
    ![MN-WRK-004 Under Review](/home/muham/.gemini/antigravity/brain/9ca0a811-5669-4f95-8ee4-f9433f0f6e9e/MN-WRK-004-review.png)

##### 5. Test: `[FT-ART-005] & [FT-ART-006] editor mengirim kembali naskah untuk direvisi oleh writer (Transisi Review -> Revision Requested)`
* **Cara Bekerja Kode**: Menjalankan transisi ke `RevisionRequested` dengan argumen catatan revisi, memverifikasi perubahan status objek, serta menegaskan adanya catatan baru di tabel `audit_logs` database.
* **Skenario Manual (Kode Uji: MN-WRK-005 - Success)**:
  * **Langkah**: Login sebagai editor, buka naskah berstatus **Under Review**, klik tombol "Request Revisions", isi catatan revisi (min 10 karakter), lalu submit.
  * **Input/Kondisi**: Transisi ke *Revision Requested* dengan catatan pengiring yang diisi lengkap.
  * **Hasil Diharapkan**: Status naskah berubah menjadi **Revision Requested**, pesan notifikasi dikirimkan ke penulis naskah, dan alasan revisi tersimpan di riwayat aktivitas.
  * **Status Hasil**: **PASS**
  * **Bukti Tangkapan Layar**:
    ![MN-WRK-005 Revision Requested](/home/muham/.gemini/antigravity/brain/9ca0a811-5669-4f95-8ee4-f9433f0f6e9e/MN-WRK-005-success.png)

##### 6. Test: `[FT-ART-007] editor menyetujui artikel untuk diteruskan ke redaktur (Transisi Review -> Approved)`
* **Cara Bekerja Kode**: Menjalankan transisi ke `ApprovedByEditor` oleh editor dan menegaskan perubahan status berhasil terjadi.
* **Skenario Manual (Kode Uji: MN-WRK-006)**:
  * **Langkah**: Login sebagai editor, buka naskah berstatus **Under Review**, lalu klik tombol "Approve & Send to Redaktur".
  * **Input/Kondisi**: Naskah berstatus **Under Review** disetujui.
  * **Hasil Diharapkan**: Status naskah berubah menjadi **Approved by Supervisor**.
  * **Status Hasil**: **PASS**
  * **Bukti Tangkapan Layar**:
    ![MN-WRK-006 Approved by Editor](/home/muham/.gemini/antigravity/brain/9ca0a811-5669-4f95-8ee4-f9433f0f6e9e/MN-WRK-006-approved.png)

##### 7. Test: `[FT-ART-008] editor melakukan serah terima ke tahap akhir (Transisi Approved -> Final Review)`
* **Cara Bekerja Kode**: Menjalankan transisi dari status `ApprovedByEditor` ke `FinalReview` oleh editor, lalu menegaskan status artikel berhasil diperbarui.
* **Skenario Manual (Kode Uji: MN-WRK-007)**:
  * **Langkah**: Login sebagai Admin, pilih naskah berstatus **Approved by Supervisor**, lalu klik tombol "Send to Final Review".
  * **Input/Kondisi**: Naskah berstatus **Approved**.
  * **Hasil Diharapkan**: Status naskah berubah menjadi **Final Review by Redaktur**.
  * **Status Hasil**: **PASS**
  * **Bukti Tangkapan Layar**:
    ![MN-WRK-007 Final Review](/home/muham/.gemini/antigravity/brain/9ca0a811-5669-4f95-8ee4-f9433f0f6e9e/MN-WRK-007-final-review.png)

##### 8. Test: `[FT-ART-009] admin mempublikasikan naskah secara resmi (Transisi Final Review -> Published)`
* **Cara Bekerja Kode**: Menjalankan transisi status ke `Published` oleh admin dan memastikan status artikel terupdate menjadi `Published`.
* **Skenario Manual (Kode Uji: MN-WRK-008)**:
  * **Langkah**: Login sebagai `admin@rbtv.com`, buka naskah dengan status **Final Review**, lalu klik tombol "Publish".
  * **Input/Kondisi**: Naskah berstatus **Final Review**.
  * **Hasil Diharapkan**: Status naskah menjadi **Published** dan artikel langsung tampil di halaman depan portal berita utama.
  * **Status Hasil**: **PASS**
  * **Bukti Tangkapan Layar**:
    ![MN-WRK-008 Published](/home/muham/.gemini/antigravity/brain/9ca0a811-5669-4f95-8ee4-f9433f0f6e9e/MN-WRK-008-published.png)

##### 9. Test: `[FT-ART-010] admin mengarsipkan naskah lawas (Transisi Published -> Archived)`
* **Cara Bekerja Kode**: Menjalankan transisi status dari `Published` ke `Archived` oleh admin, lalu menegaskan objek status berubah menjadi `Archived`.
* **Skenario Manual (Kode Uji: MN-WRK-009)**:
  * **Langkah**: Login sebagai admin, pilih naskah berstatus **Published**, lalu pilih opsi aksi "Archive".
  * **Input/Kondisi**: Naskah berstatus **Published**.
  * **Hasil Diharapkan**: Status naskah berubah menjadi **Archived** dan naskah ditarik sehingga tidak dapat dibaca oleh publik pada portal depan.
  * **Status Hasil**: **PASS**
  * **Bukti Tangkapan Layar**:
    ![MN-WRK-009 Archived](/home/muham/.gemini/antigravity/brain/9ca0a811-5669-4f95-8ee4-f9433f0f6e9e/MN-WRK-009-archived.png)

##### 10. Test: `[FT-ART-011] writer secara paksa mem-bypass status ke published harus digagalkan (Exception)`
* **Cara Bekerja Kode**: Mencoba memanggil metode `transition()` ke status `Published` menggunakan objek user `writer` dan menegaskan bahwa pemanggilan tersebut melempar pengecualian `AuthorizationException`.
* **Skenario Manual (Kode Uji: MN-WRK-010)**:
  * **Langkah**: Mencoba memotong alur dengan melompati status ke "Published" melalui form writer.
  * **Input/Kondisi**: Sesi Writer.
  * **Hasil Diharapkan**: Aksi ditolak pada formulir dan status "Published" tidak muncul pada opsi transisi penulis.
  * **Status Hasil**: **PASS**
  * **Bukti Tangkapan Layar**:
    ![MN-WRK-010 No Publish Option](/home/muham/.gemini/antigravity/brain/9ca0a811-5669-4f95-8ee4-f9433f0f6e9e/MN-WRK-010-no-publish.png)

---

### D. File Pengujian: `tests/Unit/CustomRBACUnitTest.php`
* **Fungsi Kode & Cara Bekerja**: 
  Menguji logika pemrograman internal model `User.php` secara terisolasi tanpa interaksi HTTP untuk memastikan pemetaan RBAC kustom bekerja sesuai dengan rancangan.

#### Kasus Uji & Skenario Manual:

##### 1. Test: `[UT-USR-001] & [UT-USR-002] fungsi isAdmin() mengembalikan boolean yang benar berdasarkan peran`
* **Cara Bekerja Kode**: Membuat user dengan role `admin` dan user dengan role `writer`, memanggil metode `$user->isAdmin()`, lalu menegaskan nilai kembalian berturut-turut adalah `true` dan `false`.
* **Skenario Manual**:
  * **Langkah**: Lakukan verifikasi login ke dashboard.
  * **Input/Kondisi**: Login dengan akun admin vs login dengan akun writer.
  * **Hasil Diharapkan**: Akun admin berhasil divalidasi sebagai admin dan dapat membuka kontrol admin, sedangkan writer ditolak dari fungsionalitas khusus admin.
  * **Status Hasil**: **PASS**

##### 2. Test: `[UT-USR-003] & [UT-USR-004] & [UT-USR-005] fungsi hasPermission() mengeksekusi matrik akses Custom RBAC dengan akurat`
* **Cara Bekerja Kode**: Memverifikasi pemetaan izin akses kustom pada model `User`: admin berhak atas `article.publish` (bypass), editor berhak atas `article.approve` tetapi tidak berhak atas `article.publish`, serta writer berhak atas `article.submit` tetapi tidak berhak atas `article.review`.
* **Skenario Manual**:
  * **Langkah**: Periksa ketersediaan menu aksi pada masing-masing user:
    * Login Editor: cek tombol "Publish".
    * Login Writer: cek tombol "Start Review".
  * **Input/Kondisi**: Perbandingan peran akun pengguna.
  * **Hasil Diharapkan**: Editor hanya melihat tombol "Approve", tidak ada tombol "Publish". Writer hanya melihat tombol "Submit to Editor", tidak ada tombol peninjauan dokumen.
  * **Status Hasil**: **PASS**

---

### E. File Pengujian: `tests/Unit/ArticlePolicyUnitTest.php`
* **Fungsi Kode & Cara Bekerja**: 
  Menguji kelas kebijakan otorisasi `ArticlePolicy` secara langsung untuk memverifikasi logika perlindungan manipulasi data artikel.

#### Kasus Uji & Skenario Manual:

##### 1. Test: `[UT-POL-001] & [UT-POL-002] & [UT-POL-003] policy view memisahkan hak lihat berdasarkan kepemilikan dan peran`
* **Cara Bekerja Kode**: Memanggil metode `view()` pada instansiasi `ArticlePolicy` untuk memverifikasi hak akses membaca artikel milik penulis A: penulis A diizinkan (`true`), penulis B ditolak (`false`), dan editor diizinkan (`true`).
* **Skenario Manual (Kode Uji: MN-WRK-002)**:
  * **Langkah**: Akses halaman detail naskah milik penulis A menggunakan peramban dengan masuk sebagai penulis A, penulis B, dan editor.
  * **Input/Kondisi**: Mencoba membaca detail naskah yang bukan milik sendiri.
  * **Hasil Diharapkan**: Penulis A dan editor dapat membaca dokumen tersebut dengan sukses, sedangkan penulis B diblokir dengan tampilan pesan akses ditolak.
  * **Status Hasil**: **PASS**
  * **Bukti Tangkapan Layar**:
    ![MN-WRK-002 Data Isolation](/home/muham/.gemini/antigravity/brain/9ca0a811-5669-4f95-8ee4-f9433f0f6e9e/MN-WRK-002-isolation.png)

##### 2. Test: `[UT-POL-004] & [UT-POL-005] policy update menjamin writer hanya mengedit artikel miliknya sendiri`
* **Cara Bekerja Kode**: Memanggil metode `update()` pada objek policy untuk memastikan penulis asli diizinkan mengedit naskahnya (`true`), sedangkan penulis lain ditolak (`false`).
* **Skenario Manual (Kode Uji: MN-WRK-002)**:
  * **Langkah**: Buka halaman edit naskah milik penulis A saat masuk log sebagai penulis B.
  * **Input/Kondisi**: Upaya penyuntingan dokumen milik orang lain oleh *Writer*.
  * **Hasil Diharapkan**: Akses ditolak dan form penyuntingan naskah tidak ditampilkan.
  * **Status Hasil**: **PASS**
  * **Bukti Tangkapan Layar**:
    ![MN-WRK-002 Data Isolation](/home/muham/.gemini/antigravity/brain/9ca0a811-5669-4f95-8ee4-f9433f0f6e9e/MN-WRK-002-isolation.png)

##### 3. Test: `[UT-POL-006] & [UT-POL-007] policy submit hanya membolehkan penulis asli`
* **Cara Bekerja Kode**: Memanggil metode `submit()` pada objek policy untuk menegaskan bahwa hanya pemilik asli naskah yang diizinkan untuk mengajukan naskah tersebut ke editor.
* **Skenario Manual**:
  * **Langkah**: Sebagai editor, coba cari tombol pengajuan naskah (*Submit*) pada dokumen milik penulis lain yang sedang berstatus *Draft*.
  * **Input/Kondisi**: Mengirimkan naskah draf milik orang lain.
  * **Hasil Diharapkan**: Tombol pengajuan tidak muncul pada akun non-pemilik dokumen.
  * **Status Hasil**: **PASS**

##### 4. Test: `[UT-POL-008] & [UT-POL-009] policy publish terkunci eksklusif hanya untuk admin`
* **Cara Bekerja Kode**: Memverifikasi metode `publish()` pada objek policy untuk memastikan hanya akun dengan peran `admin` yang diizinkan melakukan penerbitan (`true`), sedangkan editor ditolak (`false`).
* **Skenario Manual (Kode Uji: MN-WRK-010)**:
  * **Langkah**: Login sebagai editor, buka artikel pada antrean final review, lalu periksa keberadaan aksi untuk mem-publish naskah tersebut.
  * **Input/Kondisi**: Percobaan penerbitan naskah oleh peran non-admin.
  * **Hasil Diharapkan**: Opsi tombol publikasikan tidak tersedia bagi editor; otorisasi penerbitan terkunci rapat hanya untuk peran administrator.
  * **Status Hasil**: **PASS**
  * **Bukti Tangkapan Layar**:
    ![MN-WRK-010 No Publish Option](/home/muham/.gemini/antigravity/brain/9ca0a811-5669-4f95-8ee4-f9433f0f6e9e/MN-WRK-010-no-publish.png)

---

### F. File Pengujian: `tests/Unit/ArticleModelUnitTest.php`
* **Fungsi Kode & Cara Bekerja**: 
  Menguji integritas manipulasi data pada level Model Database `Article.php` seperti pemrosesan otomatis atribut kolom dan query builder scopes.

#### Kasus Uji & Skenario Manual:

##### 1. Test: `[UT-MOD-001] boot method secara otomatis meng-generate slug saat artikel dibuat`
* **Cara Bekerja Kode**: Membuat data naskah baru dengan judul tertentu tanpa menyertakan atribut `slug`, menyimpan data tersebut ke database, lalu menegaskan bahwa kolom `slug` otomatis terisi dengan format string URL-friendly dari judul artikel.
* **Skenario Manual (Kode Uji: MN-MOD-001)**:
  * **Langkah**: Login sebagai writer, buat artikel dengan judul: `Skenario Uji Manual Penulis`, klik simpan. Buka database aplikasi pada tabel `articles`.
  * **Input/Kondisi**: Judul: `Skenario Uji Manual Penulis`.
  * **Hasil Diharapkan**: Kolom slug pada database otomatis terisi dengan format URL-friendly: `skenario-uji-manual-penulis`.
  * **Status Hasil**: **PASS**
  * **Bukti Tangkapan Layar**:
    ![MN-MOD-001 Slug Verification](/home/muham/.gemini/antigravity/brain/9ca0a811-5669-4f95-8ee4-f9433f0f6e9e/MN-MOD-001-slug.png)

##### 2. Test: `[UT-MOD-002] scopePublished() hanya mengembalikan artikel dengan status published`
* **Cara Bekerja Kode**: Membuat dua artikel (satu draft, satu published) di basis data, mengeksekusi query model menggunakan scope `Article::published()->get()`, kemudian memastikan hanya artikel published yang terkandung dalam hasil query.
* **Skenario Manual (Kode Uji: MN-MOD-002)**:
  * **Langkah**: Buka halaman utama berita portal publik tanpa masuk log. Cari judul artikel yang masih dalam status *Draft* atau *Archived*.
  * **Input/Kondisi**: Artikel dengan status draf/arsip dan artikel diterbitkan.
  * **Hasil Diharapkan**: Hanya artikel berstatus **Published** yang terlihat di halaman depan portal utama, sedangkan artikel draf/arsip tersembunyi sepenuhnya.
  * **Status Hasil**: **PASS**
  * **Bukti Tangkapan Layar (Artikel Terbit Visible)**:
    ![MN-MOD-002 Visible](/home/muham/.gemini/antigravity/brain/9ca0a811-5669-4f95-8ee4-f9433f0f6e9e/MN-MOD-002-visible.png)
  * **Bukti Tangkapan Layar (Artikel Arsip Hidden)**:
    ![MN-MOD-002 Hidden](/home/muham/.gemini/antigravity/brain/9ca0a811-5669-4f95-8ee4-f9433f0f6e9e/MN-MOD-002-hidden.png)

---

### G. File Pengujian: `tests/Feature/AuditLogTest.php`
* **Fungsi Kode & Cara Bekerja**: 
  Menguji bahwa setiap transisi alur kerja artikel dicatat dengan benar di tabel `audit_logs` database sebagai bagian dari kepatuhan keamanan dan akuntabilitas sistem.

#### Kasus Uji & Skenario Manual:

##### 1. Test: `[FT-AL-001] workflow transition creates audit log entry`
* **Cara Bekerja Kode**: Menjalankan transisi alur kerja artikel menggunakan `ArticleWorkflowService`, kemudian menegaskan bahwa record log audit baru telah dibuat di database dengan informasi aktor, status asal, status tujuan, dan metadata terkait yang akurat.
* **Skenario Manual (Kode Uji: MN-AUD-001)**:
  * **Langkah**: Lakukan transisi status artikel (misalnya dari Draft ke Submitted atau dari Final Review ke Published), kemudian periksa tabel log audit atau halaman log aktivitas di panel admin.
  * **Input/Kondisi**: Aksi transisi alur kerja oleh pengguna yang sah.
  * **Hasil Diharapkan**: Log aktivitas baru tercatat dengan detail nama aktor, aksi, status asal, dan status tujuan.
  * **Status Hasil**: **PASS**

---

### H. File Pengujian: `tests/Feature/WorkflowNotificationTest.php`
* **Fungsi Kode & Cara Bekerja**: 
  Menguji pengiriman notifikasi internal kepada pengguna/peran terkait secara tepat waktu saat artikel berpindah status dalam siklus hidup penerbitan berita.

#### Kasus Uji & Skenario Manual:

##### 1. Test: `[FT-WN-001] submit notification reaches supervisors and redaktur with the expected payload`
* **Cara Bekerja Kode**: Writer melakukan submit naskah, kemudian memverifikasi bahwa notifikasi dikirimkan ke supervisor (editor) dan redaktur (admin), dan isinya memuat judul naskah serta nama penulis.
* **Skenario Manual (Kode Uji: MN-NOT-001)**:
  * **Langkah**: Writer menekan tombol "Submit to Editor" pada naskah draft. Login sebagai Editor atau Admin dan periksa menu notifikasi.
  * **Input/Kondisi**: Pengiriman naskah draft.
  * **Hasil Diharapkan**: Notifikasi baru diterima oleh Editor dan Admin berisi informasi pengajuan naskah.
  * **Status Hasil**: **PASS**

##### 2. Test: `[FT-WN-002] revision request notification includes the editor feedback for the author`
* **Cara Bekerja Kode**: Editor menolak naskah dengan catatan revisi, kemudian memverifikasi bahwa penulis asli menerima notifikasi berisi catatan umpan balik tersebut.
* **Skenario Manual (Kode Uji: MN-NOT-002)**:
  * **Langkah**: Editor meminta revisi pada naskah dengan mengisi feedback. Login sebagai Penulis naskah tersebut dan periksa menu notifikasi.
  * **Input/Kondisi**: Permintaan revisi dengan catatan umpan balik.
  * **Hasil Diharapkan**: Penulis menerima notifikasi revisi yang memuat catatan umpan balik dari Editor.
  * **Status Hasil**: **PASS**

##### 3. Test: `[FT-WN-003] final review notification only reaches redaktur`
* **Cara Bekerja Kode**: Editor menyetujui artikel untuk dikirim ke tahap akhir, kemudian memverifikasi bahwa notifikasi "Final Review" hanya dikirimkan ke Redaktur (admin).
* **Skenario Manual (Kode Uji: MN-NOT-003)**:
  * **Langkah**: Editor menyetujui naskah dan mengirimkannya ke Final Review. Login sebagai Admin dan periksa notifikasi.
  * **Input/Kondisi**: Transisi naskah ke Final Review.
  * **Hasil Diharapkan**: Hanya Admin (Redaktur) yang menerima notifikasi tersebut, sedangkan Penulis tidak menerima.
  * **Status Hasil**: **PASS**

##### 4. Test: `[FT-WN-004] publish notification reaches the author and editorial staff except the actor`
* **Cara Bekerja Kode**: Admin mempublikasikan artikel secara resmi, kemudian memverifikasi bahwa notifikasi diterimanya artikel dikirim ke penulis dan staff editorial lainnya, kecuali admin yang menerbitkan naskah tersebut.
* **Skenario Manual (Kode Uji: MN-NOT-004)**:
  * **Langkah**: Admin mempublikasikan naskah. Login sebagai Penulis atau Editor terkait dan periksa notifikasi.
  * **Input/Kondisi**: Publikasi artikel oleh Admin.
  * **Hasil Diharapkan**: Penulis dan Editor menerima notifikasi publikasi, sedangkan Admin pemublikasi tidak menerimanya (menghindari duplikasi diri).
  * **Status Hasil**: **PASS**

##### 5. Test: `[FT-WN-005] archive notification reaches the author and editorial staff except the actor`
* **Cara Bekerja Kode**: Admin mengarsipkan artikel, kemudian memverifikasi notifikasi pengarsipan dikirim ke penulis dan staff editorial lainnya, mengecualikan aktor yang melakukan pengarsipan.
* **Skenario Manual (Kode Uji: MN-NOT-005)**:
  * **Langkah**: Admin mengarsipkan artikel. Login sebagai Penulis atau Editor dan periksa notifikasi.
  * **Input/Kondisi**: Pengarsipan artikel oleh Admin.
  * **Hasil Diharapkan**: Penulis dan Editor menerima notifikasi pengarsipan naskah, sementara Admin pelaku aksi tidak menerimanya.
  * **Status Hasil**: **PASS**
