# Strategi Pengujian Otomatis QA (Automated QA Strategy)
**Fokus Utama:** Manajemen Artikel (Article Workflow), Peran Pengguna (User Roles), dan Custom Role-Based Access Control (RBAC).

Dokumen ini berisi hasil analisis dan rancangan strategis pengujian sistem berdasarkan instruksi *Deep Semantic Analysis*, yang difokuskan khusus pada ruang lingkup tesis: **"Restrukturisasi Content Management System Portal Berita Kabar Jogja dengan Role Based Access Control"**.

Berdasarkan *scanning* pada repositori, arsitektur sistem terkonfirmasi menggunakan **Custom RBAC** yang diimplementasikan secara langsung (native) melalui pivot table `user_role` dan relasi di model `User.php` dengan metode evaluasi `hasPermission()`, dan **bukan** menggunakan pustaka pihak ketiga seperti `spatie/laravel-permission`.

---

## FASE 2 — RISK ASSESSMENT & PRIORITIZATION

Sebelum merancang *test case*, dilakukan analisis berbasis risiko (Risk-Based Testing) untuk memprioritaskan area yang paling rentan dan krusial bagi integritas sistem.

**Risk Factors (Skor 1-5):**
1. **Business Criticality** (Kekritisan Bisnis)
2. **Complexity** (Kompleksitas Logika)
3. **Frequency of Use** (Frekuensi Penggunaan)
4. **Blast Radius** (Dampak Kegagalan)
5. **Security Sensitivity** (Sensitivitas Keamanan/Akses)

| Module | Business Criticality | Complexity | Frequency | Blast Radius | Security | **Total Risk Score** | **Test Priority** |
|--------|----------------------|------------|-----------|--------------|----------|----------------------|-------------------|
| **Custom RBAC Logic (`hasPermission`)** | 5 | 5 | 5 | 5 | 5 | **25** | **Critical** |
| **Article Workflow Engine** | 5 | 5 | 4 | 4 | 4 | **22** | **Critical** |
| **Article Authorization (`Policy`)** | 5 | 4 | 5 | 4 | 5 | **23** | **Critical** |
| **User Management CRUD** | 4 | 3 | 2 | 5 | 5 | **19** | **High** |
| **Article Form Validations** | 4 | 3 | 5 | 2 | 3 | **17** | **High** |

*Strategi Cakupan (Coverage Strategy): Modul dengan skor Critical (16+) diwajibkan memiliki pengujian ekstensif yang mencakup skenario batas (edge cases).*

---

## FASE 3 — MATRIKS PENGUJIAN MAKSIMAL (EXHAUSTIVE TEST CASES)

### 3.1 Blackbox Testing (Fokus: UI & Pencegahan Akses Ilegal)
Pengujian ini menitikberatkan pada perspektif aktor pengguna di tingkat antarmuka Filament.

| Test ID | Aktor | Skenario UI & Alur Kerja | Expected Result | Rationale / Tujuan |
|---------|-------|--------------------------|-----------------|--------------------|
| `BB-RBAC-001` | Guest | Mengakses URL `/admin` tanpa login. | Redirect ke `/admin/login`. | Mengamankan pintu masuk utama. |
| `BB-RBAC-002` | Writer | Mengakses menu *User Management* di sidebar Filament. | Menu disembunyikan. | Prinsip hak akses minimum (Least Privilege). |
| `BB-RBAC-003` | Editor | Mengakses menu *User Management* di sidebar Filament. | Menu disembunyikan. | Hanya Admin yang berhak mengelola pengguna. |
| `BB-RBAC-004` | Writer | Membuka *Resource* Daftar Artikel. | Hanya melihat artikel miliknya sendiri di tabel. | Scope data protection. |
| `BB-RBAC-005` | Editor | Membuka *Resource* Daftar Artikel. | Melihat artikel milik semua penulis. | Editor butuh akses holistik. |
| `BB-RBAC-006` | Admin | Membuka *Resource* Daftar Artikel. | Melihat seluruh artikel beserta tombol "Publish". | Akses super-user. |
| `BB-ART-001` | Writer | Mengosongkan kolom *Title* saat membuat artikel baru. | Tampil *Validation Error: Title is required*. | Mencegah anomali data (Data Integrity). |
| `BB-ART-002` | Writer | Mengirim artikel tanpa mengisi *Content*. | Tampil *Validation Error: Content is required*. | Mencegah artikel kosong diterbitkan. |
| `BB-ART-003` | Writer | Memilih status *Published* di form (bypass UI). | Dropdown opsi *Published* tidak tersedia. | Enforce alur kerja di lapisan UI. |
| `BB-ART-004` | Editor | Memberikan *Revision Requested* tanpa alasan (catatan revisi). | Tampil *Validation Error: Revision notes required*. | Akuntabilitas proses redaksional. |
| `BB-USR-001` | Admin | Menghapus akunnya sendiri melalui antarmuka UI. | Tombol/Aksi *Delete* tidak dapat dieksekusi. | Mencegah kondisi "System Lockout". |

### 3.2 Feature Testing (Fokus: Integrasi HTTP, Middleware, dan Database)
Pengujian ini memvalidasi keamanan routing (HTTP request) dan memastikan persistensi ke database berjalan akurat.

| Test ID | Action / Endpoint | Aktor | Payload / Kondisi Request | Expected Database State / Response | Rationale |
|---------|-------------------|-------|---------------------------|------------------------------------|-----------|
| `FT-RBAC-001` | GET `/admin/users` | Writer | Meminta halaman daftar pengguna. | HTTP 403 Forbidden. | Proteksi route (Bypass attempt). |
| `FT-RBAC-002` | GET `/admin/users` | Editor | Meminta halaman daftar pengguna. | HTTP 403 Forbidden. | Proteksi route (Bypass attempt). |
| `FT-RBAC-003` | GET `/admin/users` | Admin | Meminta halaman daftar pengguna. | HTTP 200 OK. | Validasi hak akses sah. |
| `FT-RBAC-004` | DELETE `/admin/users/2` | Admin | Mengirim request hapus user 'Editor'. | User terhapus secara fisik, HTTP 200. | Fungsionalitas CRUD Admin. |
| `FT-RBAC-005` | DELETE `/admin/users/1` | Admin | Mengirim request hapus akun sendiri. | HTTP 403 / 422 Error. | Self-deletion protection. |
| `FT-ART-001` | POST Create | Writer | Menyimpan naskah baru. | `status`='draft', `workflow_status`='draft'. | Nilai *default* saat pembuatan. |
| `FT-ART-002` | PATCH Update | Writer | Mengubah artikel milik Writer lain. | HTTP 403 Forbidden. | Cross-user data modification protection. |
| `FT-ART-003` | PATCH Workflow | Writer | Submit dari Draft -> Submitted. | `workflow_status`='submitted', Event Notifikasi ke Editor terpicu. | Transisi State Machine tahap 1. |
| `FT-ART-004` | PATCH Workflow | Editor | Start Review artikel Submitted. | `workflow_status`='under_review', Log Audit menyimpan perpindahan state. | Transisi State Machine tahap 2. |
| `FT-ART-005` | PATCH Workflow | Editor | Request Revision ke Writer. | `workflow_status`='revision_requested', Notifikasi ke Writer. | Proses iterasi Editorial. |
| `FT-ART-006` | PATCH Workflow | Writer | Submit hasil perbaikan (Revised). | `workflow_status`='revised'. | Respon dari permintaan revisi. |
| `FT-ART-007` | PATCH Workflow | Editor | Approve by Editor. | `workflow_status`='approved_by_editor'. | Eskalasi ke Redaktur pelaksana. |
| `FT-ART-008` | PATCH Workflow | Editor | Send to Redaktur (Final Review). | `workflow_status`='final_review'. | Serah terima naskah akhir. |
| `FT-ART-009` | PATCH Workflow | Admin | Publish naskah di Final Review. | `workflow_status`='published', `published_at` terisi datetime saat ini. | Penyelesaian State Machine. |
| `FT-ART-010` | PATCH Workflow | Admin | Archive artikel aktif. | `workflow_status`='archived'. | Data retention management. |
| `FT-ART-011` | PATCH Workflow | Writer | Bypass paksa dari Draft ke Published. | HTTP 403 Authorization Exception. | Pencegahan injeksi modifikasi state ilegal. |

### 3.3 Unit Testing (Fokus: Logika Terisolasi Policy & Eksekusi RBAC Kelas Internal)
Memastikan inti pemrosesan model (Bisnis Logika) beroperasi presisi dan menolak instruksi ilegal di luar konteks HTTP.

| Test ID | Kelas :: Metode | Konteks Argumen | Expected Output | Rationale |
|---------|-----------------|-----------------|-----------------|-----------|
| `UT-USR-001` | `User::isAdmin()` | User Model ber-role `admin` | `true` | Pemastian fungsi utilitas boolean admin. |
| `UT-USR-002` | `User::isAdmin()` | User Model ber-role `writer` | `false` | Pemastian fungsi utilitas boolean admin. |
| `UT-USR-003` | `User::hasPermission()` | Admin mengecek parameter `ARTICLE_PUBLISH` | `true` | Sifat *omnipresent* hak super-user. |
| `UT-USR-004` | `User::hasPermission()` | Writer mengecek parameter `ARTICLE_PUBLISH` | `false` | Fallback permission matrix menolak. |
| `UT-USR-005` | `User::hasPermission()` | Editor mengecek parameter `ARTICLE_APPROVE` | `true` | Fallback permission matrix menerima. |
| `UT-POL-001` | `ArticlePolicy::view()` | Writer (A) melihat Artikel (A) miliknya | `true` | Owner viewing rule. |
| `UT-POL-002` | `ArticlePolicy::view()` | Writer (A) melihat Artikel (B) milik orang lain | `false` | Isolasi akses antar Writer. |
| `UT-POL-003` | `ArticlePolicy::view()` | Editor melihat Artikel (A) milik Writer | `true` | Editor memiliki hak akses *View Any*. |
| `UT-POL-004` | `ArticlePolicy::update()`| Writer memperbarui artikel sendiri | `true` | Owner updating rule. |
| `UT-POL-005` | `ArticlePolicy::update()`| Writer memperbarui artikel orang lain | `false` | Isolasi modifikasi antar Writer. |
| `UT-POL-006` | `ArticlePolicy::submit()`| Writer men-submit Draft miliknya | `true` | Legal state transition rule. |
| `UT-POL-007` | `ArticlePolicy::submit()`| Editor mencoba men-submit Draft milik Writer | `false` | Strict ownership rule (Hanya penulis yang boleh submit). |
| `UT-POL-008` | `ArticlePolicy::publish()`| Admin mempublish artikel | `true` | RBAC final action clearance. |
| `UT-POL-009` | `ArticlePolicy::publish()`| Editor mempublish artikel | `false` | Mencegah Editor mengambil alih tugas Redaktur. |
| `UT-MOD-001` | `Article::boot()` | Pembuatan instance Artikel tanpa atribut `slug` | Slug otomatis digenerate (Str::slug). | Model observer integrity. |
| `UT-MOD-002` | `Article::scopePublished()`| Query di Builder yang berisi beragam status artikel | Eksekusi DB hanya menarik artikel dengan `status`=published. | Menjaga Query integrity di frontend (Scope Leak). |

---

## FASE 4 — VALIDASI, REDUNDANSI, DAN PRIORITAS EKSEKUSI

**Redundansi Berlapis Sebagai Strategi Pertahanan (Defense in Depth):**
Dalam matriks di atas, terdapat kesan repetitif antara *Blackbox*, *Feature*, dan *Unit*. Misalnya:
- Writer diblokir menerbitkan artikel di UI (`BB-ART-003`).
- Writer diblokir menerbitkan artikel melalui HTTP request (`FT-ART-011`).
- `ArticlePolicy::publish()` menolak akses untuk Writer/Editor (`UT-POL-009`).

Pendekatan ini **disengaja (by design)**. Jika UI gagal menyembunyikan tombol (karena *bug* *frontend*), *Feature Test* membuktikan celah HTTP akan memutus rantai tersebut. Jika celah *Controller* HTTP di-*bypass*, lapisan fungsi inti (`Policy` Unit) terbukti tidak akan menyetujui transaksi. Inilah representasi sistem RBAC yang kokoh yang dievaluasi secara terukur dalam laporan pengujian Tesis ini.

**Urutan Eksekusi Ideal di Lingkungan Integrasi Berkelanjutan (CI/CD):**
1. Eksekusi `Unit Tests` (Paling ringan dan efisien mendeteksi salah konfigurasi metode dasar/Enum/Policy).
2. Eksekusi `Feature Tests` (Menguji ketahanan rute dari permintaan ilegal sebelum dioperasikan di staging).
3. Eksekusi `Blackbox Tests` (Memverifikasi pengalaman akhir dan *blind spot* dari UI pengguna).

---

## FASE 5 & 6 — CODE SKELETONS & FINAL DELIVERABLES

Implementasi kerangka kerja ini secara penuh telah disesuaikan dengan **Pest PHP**. Abstraksi kode untuk pelaporan pada Bab 4 (Hasil Implementasi Pengujian) dapat mengacu pada struktur file fisik yang sebelumnya telah dibangun pada *commit* repositori cabang `server` (misal: `tests/Feature/ArticleWorkflowFeatureTest.php` dan `tests/Feature/PolicyFeatureTest.php`). Matriks di atas secara utuh merangkum rasionalisasi fungsional dari pengkodean tersebut untuk memperkuat metodologi skripsi Anda.
