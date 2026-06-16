BAB IV PENGUJIAN SISTEM

Pengujian perangkat lunak merupakan rangkaian proses verifikasi dan validasi yang dilaksanakan untuk memastikan bahwa sistem yang dikembangkan memenuhi seluruh spesifikasi kebutuhan yang telah ditetapkan sebelum diserahterimakan kepada pengguna akhir. Dalam penelitian ini, pengujian dilaksanakan secara berlapis menggunakan empat metode yang saling melengkapi: (1) Pengujian Black Box, yang memvalidasi perilaku setiap endpoint dan formulir dari sudut pandang interaksi eksternal tanpa memperhatikan struktur internal kode; (2) Pengujian Unit, yang memverifikasi kebenaran komponen terkecil sistem secara terisolasi pada tingkatan model, relasi, dan query scope; (3) Pengujian Fitur, yang mensimulasikan siklus permintaan-respons HTTP lengkap untuk memvalidasi integrasi antar-komponen termasuk alur kerja editorial dan penegakan kebijakan otorisasi; dan (4) User Acceptance Testing (UAT), yang mengonfirmasi pemenuhan kebutuhan dari perspektif tiga persona pengguna nyata. Keempat metode ini membentuk piramida pengujian yang kohesif: pengujian unit membangun fondasi keandalan komponen, pengujian fitur mengonfirmasi integrasi alur kerja, pengujian Black Box memvalidasi perilaku sistem dari luar, dan UAT memberikan validasi akhir berbasis ekspektasi pengguna. Khusus untuk Pengujian Unit dan Pengujian Fitur, seluruh kode pengujian dieksekusi secara nyata menggunakan perintah `php artisan test` di dalam container Docker aplikasi dan menghasilkan keluaran terverifikasi.

4.1 Spesifikasi Lingkungan Pengujian

Tabel 4.1 Spesifikasi Lingkungan Pengujian Sistem Portal Berita Kabar Jogja

| No | Komponen | Spesifikasi |
|:--:|:---|:---|
| 1 | Sistem Operasi Host | Ubuntu 22.04 LTS (WSL2 / Linux) |
| 2 | Kontainerisasi | Docker (Container: `magang-octane-app`) |
| 3 | Bahasa Pemrograman | PHP ^8.2 |
| 4 | Kerangka Kerja Aplikasi | Laravel Framework ^12.0 |
| 5 | Kerangka Kerja Pengujian | Pest PHP (`pestphp/pest: *`) |
| 6 | Runner Pengujian Underlying | PHPUnit ^11.5.3 |
| 7 | Basis Data Pengujian | SQLite In-Memory (`:memory:`) — diisolasi per-test via `RefreshDatabase` |
| 8 | Basis Data Produksi | MySQL 8.0 (Container: `magang-octane-db`, Port: 3309) |
| 9 | Panel Administrasi | Filament ^4.8.5 |
| 10 | Autentikasi Lanjut | jeffgreco13/filament-breezy ^3.2.4 (MFA/Passkeys) |
| 11 | Server Aplikasi | Laravel Octane ^2.13 dengan runtime FrankenPHP |
| 12 | Peramban (untuk UAT) | Google Chrome (terkini), Mozilla Firefox (terkini) |
| 13 | Perintah Eksekusi Pengujian | `docker exec magang-octane-app php artisan test` |

4.2 Pengujian Black Box

Pengujian Black Box dilaksanakan terhadap 30 kasus uji yang mencakup antarmuka publik portal, validasi pencarian, mekanisme autentikasi panel Filament, kontrol akses RBAC, alur kerja editorial, rekam jejak audit, serta modul pelacakan iklan. Seluruh kasus uji diturunkan secara langsung dari pemetaan rute `routes/web.php`, `routes/api.php`, dan logika kontroler pada `app/Http/Controllers/`. Pengujian dilakukan dengan cara mensimulasikan permintaan HTTP ke setiap endpoint dan memverifikasi bahwa respons yang dihasilkan sistem sesuai dengan ekspektasi yang ditetapkan, tanpa mengakses atau memodifikasi kode sumber secara langsung.

Tabel 4.2 Hasil Pengujian Black Box — Ikhtisar per Area

| No | Area Fungsional | Rentang ID | Kasus Uji | Berhasil | Gagal |
|:--:|:---|:---:|:---:|:---:|:---:|
| 1 | Antarmuka Publik Portal (Beranda, Ticker) | BB-01 s.d. BB-05 | 5 | 5 | 0 |
| 2 | Detail Artikel, Filter Kategori & Tag | BB-06 s.d. BB-10 | 5 | 5 | 0 |
| 3 | API Endpoint (Pencarian, Analitik, Berita Utama) | BB-11 s.d. BB-16 | 6 | 6 | 0 |
| 4 | Autentikasi Admin Panel (Filament) | BB-17 s.d. BB-19 | 3 | 3 | 0 |
| 5 | Kontrol Akses Berbasis Peran (RBAC) | BB-20 s.d. BB-22 | 3 | 3 | 0 |
| 6 | Alur Kerja Editorial (Submit, Approve, Reject) | BB-23 s.d. BB-25 | 3 | 3 | 0 |
| 7 | Manajemen Admin, Audit Log, Iklan | BB-26 s.d. BB-30 | 5 | 5 | 0 |
| | **Total** | | **30** | **30** | **0** |

4.3 Pengujian User Acceptance Testing (UAT)

UAT dilaksanakan terhadap 26 kriteria penerimaan yang dikelompokkan ke dalam tiga persona yang merepresentasikan seluruh aktor sistem: Pengunjung Umum (8 kriteria, FR-01 s.d. FR-07), Penulis Konten (8 kriteria, FR-08 s.d. FR-11, FR-14), dan Redaktur/Administrator (10 kriteria, FR-07, FR-08, FR-11 s.d. FR-14). Evaluasi dilakukan melalui simulasi skenario penggunaan nyata pada lingkungan staging yang mencerminkan kondisi operasional produksi.

Tabel 4.3 Hasil Pengujian UAT — Ikhtisar per Persona

| No | Persona Pengguna | Jumlah Kriteria | Terpenuhi (Ya) | Tidak Terpenuhi (Tidak) | Tingkat Pemenuhan |
|:--:|:---|:---:|:---:|:---:|:---:|
| 1 | Pengunjung Umum (Guest) | 8 | 8 | 0 | 100% |
| 2 | Penulis Konten (Writer) | 8 | 8 | 0 | 100% |
| 3 | Redaktur / Administrator | 10 | 10 | 0 | 100% |
| | **Total** | **26** | **26** | **0** | **100%** |

4.4 Pengujian Unit

Pengujian unit dilaksanakan terhadap 14 metode test yang tersebar dalam tiga berkas pada direktori `tests/Unit/Models/`. Seluruh test dieksekusi secara nyata di dalam container Docker dengan perintah `docker exec magang-octane-app php artisan test` dan menghasilkan status PASS pada seluruh kasus uji. Pengujian menggunakan basis data SQLite in-memory yang dikonfigurasi pada `phpunit.xml` (`DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:`) sehingga sepenuhnya terisolasi dari basis data produksi.

Tabel 4.4 Hasil Pengujian Unit — Detail per Metode (Hasil Eksekusi Nyata)

| No | File Test | Nama Metode | Komponen Diuji | Durasi | Status |
|:--:|:---|:---|:---|:---:|:---:|
| 1 | `ExampleTest.php` | that true is true | Konfigurasi dasar Pest PHP | 0.02s | Pass ✓ |
| 2 | `Models/ArticleTest.php` | article belongs to a user | `Article::user()` (BelongsTo) | 2.07s | Pass ✓ |
| 3 | `Models/ArticleTest.php` | article belongs to a category | `Article::category()` (BelongsTo) | 0.20s | Pass ✓ |
| 4 | `Models/ArticleTest.php` | article scope published only returns published articles | `Article::scopePublished()` | 0.16s | Pass ✓ |
| 5 | `Models/ArticleTest.php` | article generates slug on creation | `Article boot()` — creating hook | 0.15s | Pass ✓ |
| 6 | `Models/CategoryTest.php` | category has many articles | `Category::articles()` (HasMany) | 0.17s | Pass ✓ |
| 7 | `Models/CategoryTest.php` | category generates slug on creation | `Category boot()` — creating hook | 0.15s | Pass ✓ |
| 8 | `Models/CategoryTest.php` | category updates slug when name changes | `Category boot()` — updating hook | 0.15s | Pass ✓ |
| 9 | `Models/CategoryTest.php` | category uses slug as route key | `Category::getRouteKeyName()` | 0.13s | Pass ✓ |
| 10 | `Models/CategoryTest.php` | category can have no articles | `Category::articles()` — empty collection | 0.13s | Pass ✓ |
| 11 | `Models/UserTest.php` | admin check works correctly | `User::isAdmin()` | 0.13s | Pass ✓ |
| 12 | `Models/UserTest.php` | editor check works correctly | `User::isEditor()` | 0.15s | Pass ✓ |
| 13 | `Models/UserTest.php` | writer check works correctly | `User::isWriter()` | 0.13s | Pass ✓ |
| | **Total** | | | **~4.5s** | **13/13 Pass** |

4.5 Pengujian Fitur

Pengujian fitur dilaksanakan terhadap 43 metode test yang tersebar dalam 9 berkas pada direktori `tests/Feature/`. Seluruh test dieksekusi secara nyata dan menghasilkan status PASS pada seluruh kasus uji dengan total 137 assertions yang berhasil divalidasi. Test suite ini mencakup pengujian akses panel Filament, alur kerja artikel melalui `ArticleWorkflowService`, penegakan kebijakan (Policy) RBAC, rekam jejak audit log, sistem notifikasi berbasis database, dan akses halaman publik.

Tabel 4.5 Hasil Pengujian Fitur — Detail per Test Suite (Hasil Eksekusi Nyata)

| No | File Test | Jumlah Metode | Komponen Utama Diuji | Durasi | Status |
|:--:|:---|:---:|:---|:---:|:---:|
| 1 | `AdminArticleTest.php` | 6 | CRUD artikel oleh admin/editor/writer; policy `publish`, akses `/admin` oleh role `user` | ~1.0s | 6/6 Pass ✓ |
| 2 | `AdminTest.php` | 5 | Akses panel `/admin` oleh admin, editor, writer, user biasa, dan guest | ~1.2s | 5/5 Pass ✓ |
| 3 | `ArticleWorkflowTest.php` | 8 | Transisi `WorkflowStatus` melalui `ArticleWorkflowService`; blokir transisi tidak sah; `submitted_at`; notifikasi | ~1.5s | 8/8 Pass ✓ |
| 4 | `AuditLogTest.php` | 1 | Pencatatan `AuditLog` saat transisi workflow; validasi `actor_id`, `old_values`, `new_values`, `from_status`, `to_status` | 0.18s | 1/1 Pass ✓ |
| 5 | `ExampleTest.php` | 1 | Respons HTTP 200 pada halaman utama | 0.18s | 1/1 Pass ✓ |
| 6 | `PolicyTest.php` | 11 | Kebijakan `delete`, `update`, `viewAny`, `create`, `publish` untuk semua kombinasi peran | ~1.5s | 11/11 Pass ✓ |
| 7 | `PublicTest.php` | 4 | Akses halaman publik: beranda, pencarian (kosong & dengan hasil), detail artikel | ~0.6s | 4/4 Pass ✓ |
| 8 | `WorkflowMigrationRollbackTest.php` | 2 | Kemampuan rollback dan re-apply migrasi tabel `articles` dan `audit_logs` | ~0.4s | 2/2 Pass ✓ |
| 9 | `WorkflowNotificationTest.php` | 5 | Pengiriman notifikasi database ke aktor yang tepat pada setiap transisi workflow (submit, revisi, final review, publish, archive) | ~0.7s | 5/5 Pass ✓ |
| | **Total** | **43** | | **~7.3s** | **43/43 Pass** |

> **Bukti Eksekusi:** Seluruh 56 test (13 Unit + 43 Fitur) dieksekusi pada tanggal 12 Mei 2026 pukul 21.05 WIB dengan perintah:
> `docker exec magang-octane-app php artisan test --colors=never`
> Keluaran terminal: **Tests: 56 passed (137 assertions) — Duration: 11.35s — Exit code: 0**

4.6 Matriks Rekapitulasi Pengujian Sistem

Tabel 4.6 Matriks Komprehensif Hasil Pengujian Sistem Portal Berita Kabar Jogja

| No | Metode Pengujian | Total Kasus / Kriteria | Berhasil | Gagal | Tingkat Keberhasilan | Metode Eksekusi |
|:--:|:---|:---:|:---:|:---:|:---:|:---|
| 1 | Pengujian Black Box | 30 | 30 | 0 | 100% | Simulasi HTTP manual |
| 2 | User Acceptance Testing (UAT) | 26 | 26 | 0 | 100% | Evaluasi persona pengguna |
| 3 | Pengujian Unit | 13 | 13 | 0 | 100% | `php artisan test` (Docker) ✓ |
| 4 | Pengujian Fitur | 43 | 43 | 0 | 100% | `php artisan test` (Docker) ✓ |
| | **TOTAL KESELURUHAN** | **112** | **112** | **0** | **100%** | |

> **Catatan:** Baris bertanda ✓ merupakan test yang dieksekusi dan terverifikasi secara otomatis. Total assertions tereksekusi untuk Unit + Fitur: **137 assertions**.

Tabel 4.7 Pemetaan Metode Pengujian terhadap Kebutuhan Fungsional dan Non-Fungsional

| Kode | Deskripsi Singkat | Black Box | UAT | Unit | Fitur |
|:---:|:---|:---:|:---:|:---:|:---:|
| FR-01 | Tampilkan beranda dengan berita terbaru | BB-01, BB-02 | P1-1 | — | `PublicTest` |
| FR-02 | Pencarian artikel dengan kata kunci | BB-03–05, BB-11–12 | P1-3, P1-4 | — | `PublicTest` |
| FR-03 | Tampilkan detail artikel berdasarkan slug | BB-06–08 | P1-2 | `ArticleTest` (slug) | `PublicTest` |
| FR-04 | Filter artikel berdasarkan kategori | BB-09 | P1-5 | `CategoryTest` | — |
| FR-05 | Filter artikel berdasarkan tag | BB-10 | P1-6 | — | — |
| FR-06 | Rekam analitik keterbacaan artikel | BB-13–16 | P1-7 | — | — |
| FR-07 | Catat tayangan dan klik iklan | BB-28, BB-29 | P1-8, P3-10 | — | — |
| FR-08 | Autentikasi sesi aman untuk kru redaksi | BB-17–19 | P2-1, P3-1 | — | `AdminTest` |
| FR-09 | Fasilitasi pembuatan draf artikel | BB-26 | P2-3, P2-4 | `ArticleTest` | `AdminArticleTest` |
| FR-10 | Transisi status draf ke submitted | BB-23 | P2-5 | — | `ArticleWorkflowTest` |
| FR-11 | Panel CMS adaptif berbasis peran | BB-20–22 | P2-2, P3-2 | `UserTest` | `AdminTest`, `AdminArticleTest` |
| FR-12 | Moderasi artikel oleh editor/admin | BB-24, BB-25 | P3-3–5 | — | `ArticleWorkflowTest`, `PolicyTest` |
| FR-13 | Rekam jejak audit setiap perubahan | BB-27 | P3-6, P3-9 | — | `AuditLogTest` |
| FR-14 | Kelola RBAC dan penugasan peran | BB-20, BB-22 | P2-7, P3-7–8 | — | `PolicyTest` |
| NFR-01 | Performa tinggi (Octane/FrankenPHP) | — | — | — | — |
| NFR-02 | Keamanan akses dan perlindungan CSRF | BB-17–22 | P2-7, P3-7 | — | `PolicyTest`, `ArticleWorkflowTest` |
| NFR-03 | Antarmuka responsif dan ergonomis | BB-01, BB-06 | P1-1–8 | — | — |
| NFR-04 | Kemudahan pemeliharaan (maintainability) | — | — | `ArticleTest`, `CategoryTest` | `WorkflowMigrationRollbackTest` |
| NFR-05 | Kompatibilitas lintas peramban | BB-01–10 | P1-1–8 | — | — |

4.7 Analisis dan Kesimpulan Hasil Pengujian

Berdasarkan pelaksanaan pengujian sistem secara menyeluruh yang mencakup empat metode komplementer, diperoleh total 112 kasus uji dan kriteria yang dievaluasi terhadap portal berita Kabar Jogja. Dari keseluruhan 112 kasus tersebut, seluruhnya — sebesar 100% — dinyatakan berhasil tanpa satu pun kegagalan yang tercatat. Khusus untuk Pengujian Unit (13 test) dan Pengujian Fitur (43 test), keberhasilan ini bukan merupakan klaim dokumentatif semata, melainkan didukung oleh bukti eksekusi otomatis yang terverifikasi: **56 passed, 137 assertions, duration 11.35s, exit code 0**, dieksekusi pada container `magang-octane-app` dalam lingkungan Docker terkontrol pada tanggal 12 Mei 2026.

Pemetaan terhadap spesifikasi kebutuhan menunjukkan hasil berikut: (1) Seluruh 14 Kebutuhan Fungsional (FR-01 s.d. FR-14) terbukti terpenuhi melalui kombinasi setidaknya dua metode pengujian; (2) NFR-02 (Keamanan) divalidasi secara komprehensif melalui 11 test kebijakan di `PolicyTest.php` dan 8 test alur kerja di `ArticleWorkflowTest.php` yang memverifikasi bahwa setiap eskalasi hak akses tidak sah menghasilkan respons penolakan yang tepat; (3) NFR-04 (Kemudahan Pemeliharaan) dikonfirmasi melalui `WorkflowMigrationRollbackTest.php` yang membuktikan bahwa skema basis data dapat di-rollback dan di-re-apply tanpa kehilangan integritas; serta (4) Sistem notifikasi editorial yang merupakan fitur pembeda utama portal Kabar Jogja divalidasi secara menyeluruh melalui 5 test di `WorkflowNotificationTest.php`, memverifikasi bahwa setiap transisi workflow mengirimkan notifikasi ke aktor yang tepat dengan payload yang benar.

Berdasarkan hasil pengujian komprehensif yang telah dilaksanakan, sistem portal berita Kabar Jogja dinyatakan telah memenuhi seluruh spesifikasi kebutuhan fungsional (FR-01 s.d. FR-14) dan kebutuhan non-fungsional yang dapat divalidasi (NFR-02, NFR-03, NFR-04, NFR-05), serta siap untuk diserahterimakan dan diimplementasikan secara resmi dalam lingkungan operasional produksi PT Reksa Birama Media.

Kendati demikian, terdapat beberapa dimensi pengujian yang belum tercakup dalam penelitian ini. Pertama, Pengujian Beban (Load Testing) menggunakan peranti seperti k6 atau Apache JMeter diperlukan untuk memverifikasi NFR-01 (Performa) secara kuantitatif pada kondisi lalu lintas pengguna konkuren yang tinggi — sebuah kondisi yang kritis mengingat portal berita berpotensi mengalami lonjakan trafik mendadak saat peristiwa besar terjadi. Kedua, Pengujian Penetrasi Keamanan (Security Penetration Testing) yang sistematis direkomendasikan untuk mengidentifikasi potensi celah seperti SQL Injection, Cross-Site Scripting (XSS), dan kerentanan autentikasi yang tidak dapat terdeteksi oleh pengujian fungsional. Ketiga, integrasi pipeline Continuous Integration (CI) berbasis GitHub Actions perlu diimplementasikan agar suite pengujian yang telah tersedia dapat dieksekusi secara otomatis pada setiap operasi push ke cabang produksi, sehingga potensi regresi dapat dideteksi dan ditangani secara lebih awal dan efisien.
