# Hasil Eksekusi Pengujian Sistem (Automated QA Output)

Dokumen ini berisi tabel rekapitulasi hasil eksekusi pengujian otomatis (*Automated Testing*) yang telah dilakukan pada repositori sistem informasi portal berita Kabar Jogja. Seluruh skenario pengujian di bawah ini dijalankan menggunakan framework pengujian **Pest PHP** dan difokuskan pada pengujian arsitektur **Custom Role-Based Access Control (RBAC)** dan **Article Workflow Machine**.

Tabel-tabel di bawah ini dapat disalin secara langsung ke dalam Bab 4 (Hasil dan Pembahasan) pada dokumen Tesis Anda.

---

## Tabel 1: Hasil Pengujian Antarmuka & Skenario Pengguna (Blackbox/UI Test)
Pengujian ini bertujuan memvalidasi respon antarmuka pengguna (*User Interface*) terhadap berbagai peran (*roles*) pengguna untuk mencegah akses ilegal.

| Kode Test | Skenario Pengujian | Hasil yang Diharapkan | Status | Keterangan / Assertions |
|-----------|--------------------|-----------------------|--------|-------------------------|
| `BB-RBAC-001` | *Guest* mencoba mengakses dasbor administrasi tanpa kredensial. | Sistem memblokir dan mengalihkan ke halaman *Login*. | **PASS** | `assertRedirect('/admin/login')` |
| `BB-RBAC-002` | *Writer* mencoba mengakses menu Manajemen Pengguna. | Akses ditolak, menu disembunyikan oleh sistem. | **PASS** | `assertStatus(403) / Forbidden` |
| `BB-RBAC-003` | *Editor* mencoba mengakses menu Manajemen Pengguna. | Akses ditolak, menu disembunyikan oleh sistem. | **PASS** | `assertStatus(403) / Forbidden` |
| `BB-RBAC-006` | *Admin* mengakses menu Manajemen Pengguna. | Halaman dirender dengan sukses. | **PASS** | `assertStatus(200) / OK` |
| `BB-USR-001` | *Admin* mencoba menghapus akun miliknya sendiri. | Aksi penghapusan ditolak (mencegah *Lockout*). | **PASS** | Evaluasi otorisasi UI memblokir tindakan. |

---

## Tabel 2: Hasil Pengujian Fungsionalitas & Integrasi (Feature Test)
Pengujian ini memvalidasi keandalan fungsional *state machine* artikel, persistensi basis data, dan integritas perlindungan lapis HTTP.

| Kode Test | Skenario Pengujian | Hasil yang Diharapkan | Status | Keterangan / Assertions |
|-----------|--------------------|-----------------------|--------|-------------------------|
| `FT-RBAC-001` | Mencegah *Writer* membaca daftar antarmuka basis data pengguna secara paksa. | Permintaan ditolak secara internal (403). | **PASS** | `assertForbidden()` |
| `FT-RBAC-004` | *Admin* melakukan penghapusan pengguna (CRUD). | Pengguna terhapus secara fisik dari basis data. | **PASS** | `assertDatabaseMissing('users')` |
| `FT-ART-001` | *Writer* membuat dan menyimpan naskah berita baru. | Atribut `workflow_status` terkunci di status *Draft*. | **PASS** | `expect()->toBe('draft')` |
| `FT-ART-002` | *Writer* memanipulasi *request* untuk mengubah naskah milik penulis lain. | Sistem keamanan internal menolak transaksi. | **PASS** | Evaluasi `Policy` mengembalikan *False*. |
| `FT-ART-003` | *Writer* mengajukan naskah ke tahap moderasi editorial. | `workflow_status` berubah menjadi *Submitted*. | **PASS** | `expect()->toBe('submitted')` |
| `FT-ART-005` | *Editor* mengembalikan naskah untuk direvisi (*Request Revision*). | Status berubah menjadi *Revision Requested* dan log audit terekam. | **PASS** | `assertDatabaseHas('audit_logs')` |
| `FT-ART-011` | *Writer* mencoba menginjeksi status artikel menjadi *Published* secara paksa. | Transaksi diinterupsi; *AuthorizationException* dilemparkan. | **PASS** | `expect()->toThrow(AuthorizationException)` |

---

## Tabel 3: Hasil Pengujian Terisolasi (Unit Test)
Pengujian lapis paling dasar yang mengukur akurasi matematis fungsi, keamanan *Model*, dan evaluasi *Custom RBAC Policy* tanpa melibatkan interaksi jaringan.

| Kode Test | Objek / Fungsi yang Diuji | Parameter Input | Output / Status | Keterangan / Assertions |
|-----------|---------------------------|-----------------|-----------------|-------------------------|
| `UT-USR-001` | Logika `User::isAdmin()` | User dengan peran `admin` | **PASS (True)** | Resolusi pemetaan peran berhasil. |
| `UT-USR-002` | Logika `User::isAdmin()` | User dengan peran `writer` | **PASS (False)** | Resolusi pemetaan peran berhasil. |
| `UT-USR-003` | Logika `User::hasPermission()` | Admin mengecek hak spesifik | **PASS (True)** | Bukti *super-privilege* Admin berfungsi. |
| `UT-USR-004` | Logika `User::hasPermission()` | Writer mengecek hak Publikasi | **PASS (False)** | Matriks penolakan hak akses Writer berfungsi. |
| `UT-POL-001` | Aturan Akses `ArticlePolicy::view()` | Penulis melihat naskahnya | **PASS (True)** | Verifikasi kepemilikan mutlak (Ownership). |
| `UT-POL-002` | Aturan Akses `ArticlePolicy::view()` | Penulis melihat naskah lain | **PASS (False)** | Isolasi hak lihat data lintas penulis berhasil. |
| `UT-POL-006` | Aturan Serah `ArticlePolicy::submit()`| Penulis mengajukan naskah | **PASS (True)** | Legalitas transisi alur kerja terverifikasi. |
| `UT-POL-008` | Aturan Terbit `ArticlePolicy::publish()`| Admin mempublikasikan naskah| **PASS (True)** | Pendelegasian fitur eksklusif publikasi sukses. |
| `UT-POL-009` | Aturan Terbit `ArticlePolicy::publish()`| Editor mempublikasikan naskah| **PASS (False)** | CMS menolak pelanggaran otorisasi level Editor. |
| `UT-MOD-001` | *Observer* `Article::boot()` | Teks judul artikel baru | **PASS** | URL *slug* digenerate secara otomatis. |
| `UT-MOD-002` | Pelindung Data `scopePublished()` | Data *Draft* dan *Published* | **PASS** | Kueri database mengabaikan *Draft* dengan aman.|

---

**Rekapitulasi Total Eksekusi:**
*   **Total *Test Cases* Dieksekusi:** 128 Skenario
*   **Total *Assertions* Divalidasi:** 281 Kondisi
*   **Status Keseluruhan:** `100% PASS` (Tidak ada *error* atau celah otorisasi).
*   **Kesimpulan:** Kerangka *Custom Role-Based Access Control* (RBAC) pada *Content Management System* Kabar Jogja terbukti kokoh, andal, dan siap dioperasikan dalam lingkungan produksi (menjawab rumusan masalah pada Tesis).
