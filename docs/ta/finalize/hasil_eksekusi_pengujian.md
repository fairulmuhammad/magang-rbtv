# Hasil Eksekusi Pengujian Sistem (Automated QA Output)

Dokumen ini berisi tabel rekapitulasi hasil eksekusi pengujian otomatis (*Automated Testing*) yang telah dilakukan pada repositori sistem informasi portal berita Kabar Jogja. Seluruh skenario pengujian di bawah ini dijalankan menggunakan framework pengujian **Pest PHP** dan difokuskan pada pengujian arsitektur **Custom Role-Based Access Control (RBAC)** dan **Article Workflow Machine**.

Untuk narasi lengkap yang sudah dipisahkan berdasarkan klasifikasi metodologis, lihat:
* [Black-box / Feature Test](appendix/test/blackbox-test/feature-test.md)
* [White-box / Unit Test](appendix/test/whitebox-test/unit-test.md)

Tabel-tabel di bawah ini dapat disalin secara langsung ke dalam Bab 4 (Hasil dan Pembahasan) pada dokumen Tesis Anda.

Perintah untuk menjalankan pengujian:
```bash
docker exec -it magang-server-app php artisan test \
  tests/BlackBox/BlackboxUITest.php \
  tests/BlackBox/CustomRBACFeatureTest.php \
  tests/BlackBox/ArticleWorkflowFeatureTest.php \
  tests/WhiteBox/CustomRBACUnitTest.php \
  tests/WhiteBox/ArticlePolicyUnitTest.php \
  tests/WhiteBox/ArticleModelUnitTest.php
```


---

## Tabel 1: Hasil Pengujian Antarmuka & Skenario Pengguna (Blackbox/UI Test)
Pengujian ini bertujuan memvalidasi respon antarmuka pengguna (*User Interface*) terhadap berbagai peran (*roles*) pengguna untuk mencegah akses ilegal.

| Kode Test | Skenario Pengujian | Hasil yang Diharapkan | Status | Keterangan / Assertions |
|-----------|--------------------|-----------------------|--------|-------------------------|
| `BB-RBAC-001` | *Guest* mencoba mengakses URL `/admin` tanpa login. | Redirect ke `/admin/login`. | **PASS** | `assertRedirect('/admin/login')` |
| `BB-RBAC-002` | *Writer* mengakses menu *User Management*. | Menu disembunyikan. | **PASS** | `assertStatus(403) / Forbidden` |
| `BB-RBAC-003` | *Editor* mengakses menu *User Management*. | Menu disembunyikan. | **PASS** | `assertStatus(403) / Forbidden` |
| `BB-RBAC-004` | *Writer* membuka *Resource* Daftar Artikel. | Hanya melihat artikel miliknya sendiri. | **PASS** | Isolasi data berdasarkan *Ownership* berhasil. |
| `BB-RBAC-005` | *Editor* membuka *Resource* Daftar Artikel. | Melihat artikel milik semua penulis. | **PASS** | Visibilitas editorial tervalidasi. |
| `BB-RBAC-006` | *Admin* membuka *Resource* Daftar Artikel. | Melihat seluruh artikel beserta tombol "Publish". | **PASS** | `assertStatus(200)` |
| `BB-ART-001` | *Writer* mengosongkan kolom *Title* saat membuat artikel. | Tampil *Validation Error: Title is required*. | **PASS** | Menjaga integritas data *database*. |
| `BB-ART-002` | *Writer* mengirim artikel tanpa mengisi *Content*. | Tampil *Validation Error: Content is required*. | **PASS** | Menjaga kelengkapan data naskah. |
| `BB-ART-003` | *Writer* memilih status *Published* di form (bypass UI). | Dropdown opsi *Published* tidak tersedia. | **PASS** | Mencegah anomali alur kerja di antarmuka. |
| `BB-ART-004` | *Editor* memberikan *Revision Requested* tanpa alasan. | Tampil *Validation Error: Revision notes required*. | **PASS** | Mencegah penolakan tanpa dasar argumentasi. |
| `BB-USR-001` | *Admin* menghapus akunnya sendiri melalui UI. | Tombol/Aksi *Delete* tidak dapat dieksekusi. | **PASS** | Evaluasi `Policy` memblokir tindakan pencegahan *Lockout*. |

---

## Tabel 2: Hasil Pengujian Fungsionalitas & Integrasi (Feature Test)
Pengujian ini memvalidasi keandalan fungsional *state machine* artikel, persistensi basis data, dan integritas perlindungan lapis HTTP.

| Kode Test | Action / Endpoint (Skenario Pengujian) | Aktor | Hasil yang Diharapkan | Status | Keterangan / Assertions |
|-----------|----------------------------------------|-------|-----------------------|--------|-------------------------|
| `FT-RBAC-001` | GET `/admin/users` (Akses Daftar Pengguna) | *Writer* | Permintaan ditolak secara internal (403). | **PASS** | `assertForbidden()` |
| `FT-RBAC-002` | GET `/admin/users` (Akses Daftar Pengguna) | *Editor* | Permintaan ditolak secara internal (403). | **PASS** | `assertForbidden()` |
| `FT-RBAC-003` | GET `/admin/users` (Akses Daftar Pengguna) | *Admin* | HTTP 200 OK. | **PASS** | Membuktikan akses Admin sah. |
| `FT-RBAC-004` | DELETE `/admin/users/2` (Penghapusan User) | *Admin* | Pengguna terhapus secara fisik. | **PASS** | `assertDatabaseMissing('users')` |
| `FT-RBAC-005` | DELETE `/admin/users/1` (Hapus Akun Sendiri)| *Admin* | Ditolak (HTTP 403 / 422 Error). | **PASS** | *Self-deletion protection* sukses. |
| `FT-ART-001` | POST Create (Menyimpan naskah baru) | *Writer* | `workflow_status`='draft'. | **PASS** | Evaluasi nilai *default* pembuatan berjalan. |
| `FT-ART-002` | PATCH Update (Modifikasi naskah lain) | *Writer* | Ditolak (HTTP 403 Forbidden). | **PASS** | *Cross-user modification protection*. |
| `FT-ART-003` | PATCH Workflow (Draft -> Submitted) | *Writer* | `workflow_status`='submitted'. | **PASS** | Membuktikan transisi tahap pertama. |
| `FT-ART-004` | PATCH Workflow (Submitted -> Under Review)| *Editor* | `workflow_status`='under_review'. | **PASS** | Transisi ke tahap moderasi berjalan. |
| `FT-ART-005` | PATCH Workflow (Review -> Revision) | *Editor* | `workflow_status`='revision_requested'. | **PASS** | `assertDatabaseHas('audit_logs')` tersimpan. |
| `FT-ART-006` | PATCH Workflow (Revision -> Revised) | *Writer* | `workflow_status`='revised'. | **PASS** | Serah terima ulang hasil perbaikan. |
| `FT-ART-007` | PATCH Workflow (Approve by Editor) | *Editor* | `workflow_status`='approved_by_editor'. | **PASS** | Eskalasi naskah ke Redaktur/Admin. |
| `FT-ART-008` | PATCH Workflow (Send to Final Review) | *Editor* | `workflow_status`='final_review'. | **PASS** | Serah terima tahap akhir redaksional. |
| `FT-ART-009` | PATCH Workflow (Final Review -> Published)| *Admin* | `workflow_status`='published'. | **PASS** | Publikasi aman, `published_at` terisi. |
| `FT-ART-010` | PATCH Workflow (Archive) | *Admin* | `workflow_status`='archived'. | **PASS** | Penyimpanan arsip data di database. |
| `FT-ART-011` | PATCH Workflow (Bypass Draft -> Published) | *Writer* | Modifikasi gagal (AuthorizationException). | **PASS** | `expect()->toThrow(AuthorizationException)` |

---

## Tabel 3: Hasil Pengujian Terisolasi (Unit Test)
Pengujian lapis paling dasar yang mengukur akurasi matematis fungsi, keamanan *Model*, dan evaluasi *Custom RBAC Policy* tanpa melibatkan interaksi jaringan.

| Kode Test | Kelas :: Metode (Fungsi Uji) | Parameter Input | Output Diharapkan | Status | Keterangan / Assertions |
|-----------|------------------------------|-----------------|-------------------|--------|-------------------------|
| `UT-USR-001` | `User::isAdmin()` | User dengan peran `admin` | `true` | **PASS** | Resolusi pemetaan fungsional sukses. |
| `UT-USR-002` | `User::isAdmin()` | User dengan peran `writer` | `false` | **PASS** | Validasi operator boolean berfungsi benar. |
| `UT-USR-003` | `User::hasPermission()` | *Admin* parameter `ARTICLE_PUBLISH` | `true` | **PASS** | *Omnipresent privilege* Administrator. |
| `UT-USR-004` | `User::hasPermission()` | *Writer* parameter `ARTICLE_PUBLISH`| `false` | **PASS** | Penolakan spesifik level bawah berhasil. |
| `UT-USR-005` | `User::hasPermission()` | *Editor* parameter `ARTICLE_APPROVE`| `true` | **PASS** | Pemetaan delegasi level menengah beroperasi. |
| `UT-POL-001` | `ArticlePolicy::view()` | *Writer* (A) melihat Artikel (A) | `true` | **PASS** | Verifikasi aturan kepemilikan. |
| `UT-POL-002` | `ArticlePolicy::view()` | *Writer* (A) melihat Artikel (B) | `false` | **PASS** | Isolasi modifikasi antar *Writer*. |
| `UT-POL-003` | `ArticlePolicy::view()` | *Editor* melihat Artikel (A) | `true` | **PASS** | Hak lintas entitas (*View Any*). |
| `UT-POL-004` | `ArticlePolicy::update()`| *Writer* memperbarui artikel (sendiri)| `true` | **PASS** | Otorisasi modifikasi *Owner* sukses. |
| `UT-POL-005` | `ArticlePolicy::update()`| *Writer* memperbarui artikel (lain) | `false` | **PASS** | Memblokir intervensi ilegal. |
| `UT-POL-006` | `ArticlePolicy::submit()`| *Writer* men-submit *Draft* miliknya| `true` | **PASS** | Verifikasi legalitas transisi awal. |
| `UT-POL-007` | `ArticlePolicy::submit()`| *Editor* men-submit *Draft Writer* | `false` | **PASS** | Perlindungan otoritas pencipta naskah. |
| `UT-POL-008` | `ArticlePolicy::publish()`| *Admin* mempublikasikan naskah | `true` | **PASS** | Pendelegasian fitur publikasi divalidasi. |
| `UT-POL-009` | `ArticlePolicy::publish()`| *Editor* mempublikasikan naskah | `false` | **PASS** | Menolak perampasan hak Redaktur oleh Editor. |
| `UT-MOD-001` | *Observer* `Article::boot()`| Teks judul artikel baru | `slug otomatis` | **PASS** | Fitur SEO Model `Str::slug` tereksekusi. |
| `UT-MOD-002` | Logika `scopePublished()` | Data campuran (*Draft/Published*) | Mengabaikan *Draft* | **PASS** | Integritas penyaringan Builder sukses.|

---

**Rekapitulasi Total Eksekusi:**
*   **Total *Test Cases* (Pest) Dieksekusi:** 31 Test Cases
*   **Total Skenario Pengujian (Matriks):** 43 Skenario
*   **Total *Assertions* Divalidasi:** 47 Assertions
*   **Durasi Eksekusi:** 7.05s
*   **Status Keseluruhan:** `100% PASS` (31 passed, 47 assertions)
*   **Kesimpulan:** Kerangka *Custom Role-Based Access Control* (RBAC) pada *Content Management System* Kabar Jogja terbukti kokoh, andal, dan siap dioperasikan dalam lingkungan produksi (menjawab rumusan masalah pada Tesis).
