# BAB IV
HASIL DAN PEMBAHASAN

## 4.1 Hasil Perancangan Sistem

Tahap perancangan sistem merupakan realisasi dari spesifikasi kebutuhan fungsional dan non-fungsional yang telah didefinisikan pada Bab III. Hasil perancangan ini mencakup perancangan basis data, arsitektur *Model-View-Controller* (MVC), visualisasi *Unified Modeling Language* (UML) berupa *use case* dan *activity diagram*, serta desain struktur pengaturan hak akses menggunakan pendekatan *Custom Role-Based Access Control* (RBAC). Rancangan ini ditujukan untuk merestrukturisasi fungsionalitas dan memperkuat pengendalian alur kerja (*workflow*) redaksional pada *Content Management System* (CMS) Kabar Jogja.

### 4.1.1 Perancangan Basis Data

Perancangan basis data memetakan relasi dan penyimpanan entitas sistem guna mendukung aktivitas pengelolaan berita yang dinamis serta implementasi pengamanan peran berlapis. Sistem diimplementasikan pada *Relational Database Management System* (RDBMS) MySQL. Tabel 4.1 berikut menjabarkan spesifikasi struktur tabel utama yang telah diimplementasikan ke dalam basis data aplikasi.

**Tabel 4.1 Spesifikasi Tabel Basis Data Utama**

| Nama Tabel | Deskripsi | Kolom Utama | Relasi |
|---|---|---|---|
| `users` | Entitas untuk menyimpan kredensial dan identitas autentikasi pengguna sistem. | `id`, `name`, `email`, `password`, `created_at` | 1:N dengan `articles`, 1:N dengan `audit_logs`, N:M dengan `roles` melalui `user_role` |
| `roles` | Entitas rujukan master data peran (*role*) yang mendefinisikan tingkatan fungsional (seperti Administrator, Editor, Penulis). | `id`, `name`, `slug`, `created_at` | N:M dengan `users`, N:M dengan `permissions` |
| `permissions` | Entitas yang mencatat data izin spesifik secara mendetail (granular) untuk operasi fungsional (misal: `ARTICLE_PUBLISH`). | `id`, `name`, `slug`, `created_at` | N:M dengan `roles` melalui `role_permission` |
| `user_role` | Tabel *pivot* relasional untuk menugaskan satu atau banyak peran kepada seorang pengguna (basis struktur *Custom RBAC*). | `user_id`, `role_id` | Foreign key merujuk ke `users(id)` dan `roles(id)` |
| `articles` | Entitas primer untuk menyimpan naskah berita, konfigurasi taksonomi, dan *state* tahapan *workflow* terkini. | `id`, `title`, `slug`, `content`, `status`, `workflow_status`, `author_id`, `published_at` | N:1 dengan `users` (*author*), M:N dengan `categories` dan `tags` |
| `audit_logs` | Entitas untuk mencatat riwayat pergerakan *workflow*, penolakan/revisi, dan jejak aktivitas (*audit trail*). | `id`, `article_id`, `user_id`, `action`, `notes`, `created_at` | N:1 dengan `articles`, N:1 dengan `users` |

![Gambar 4.1 ERD Hasil Implementasi](path/to/erd.png)
*Gambar 4.1 Entity Relationship Diagram hasil implementasi database*

Gambar 4.1 menampilkan gambaran skema *Entity Relationship Diagram* (ERD) hasil implementasi *database migrations* secara utuh.

### 4.1.2 Perancangan Arsitektur Sistem (MVC)

Pemrograman sistem portal berita dibangun di atas pondasi *framework* Laravel 12 yang mengadopsi pola arsitektur *Model-View-Controller* (MVC). Pendekatan MVC digunakan untuk memisahkan logika pemrosesan data (basis data), tata letak antarmuka, dan logika bisnis agar struktur kode lebih modular, mudah dipelihara, dan aman dari penetrasi data secara langsung.

**Tabel 4.2 Pemetaan Arsitektur Komponen MVC Laravel**

| Layer | Komponen Implementasi | Contoh File/Path | Fungsi Logis |
|---|---|---|---|
| **Model** | `User.php`, `Article.php`, `Role.php`, `Permission.php` | `app/Models/` | Menangani abstraksi *query* ke basis data MySQL, merumuskan relasi *Eloquent ORM*, serta menyimpan fungsi utilitas RBAC (*hasPermission*). |
| **View** | Blade Templates, Filament Resource Pages | `resources/views/`, direktori *frontend* terkait | Bertugas sebagai penampil *User Interface* (*dashboard*, tabel artikel, *form* revisi) untuk merespons interaksi balik dari pengguna. |
| **Controller** | `ArticleController.php`, Filament Resources classes | `app/Http/Controllers/`, `app/Filament/Resources/` | Mengatur alur logika permintaan HTTP, memeriksa kebijakan hak akses (melalui *Policies*), serta memandu siklus *state machine* artikel. |

### 4.1.3 Perancangan Use Case & Activity Diagram

Perancangan proses bisnis direpresentasikan ke dalam skema sistem melalui *Use Case Diagram* dan *Activity Diagram* yang menspesifikasikan kewenangan mutlak masing-masing aktor (Administrator, Editor, Penulis).
- **Administrator** memiliki hak kelola super, termasuk intervensi final (publikasi naskah) dan perumusan otoritas sistem (CRUD *User*, *Role*, *Permission*).
- **Editor** bertanggung jawab sebagai *gatekeeper* moderasi. Editor melakukan eksekusi tinjauan (*review*), pendelegasian revisi, hingga penerusan ke Administrator, namun tidak diberikan rute administratif ke pengaturan akses.
- **Penulis** adalah inisiator alur kerja yang bertugas menulis artikel (*draft*), men-*submit* untuk divalidasi, dan mengerjakan revisi apabila ditolak oleh Editor.

![Gambar 4.2 Use Case Diagram](path/to/usecase.png)
*Gambar 4.2 Use Case Diagram manajemen artikel*

![Gambar 4.3 Activity Diagram Workflow Artikel](path/to/activity.png)
*Gambar 4.3 Activity Diagram workflow artikel*

Gambar 4.3 memperlihatkan diagram aktivitas pengelolaan artikel secara komprehensif, mulai dari *Draft* yang ditransisikan oleh Penulis menjadi *Submitted*, lalu berubah *state* menjadi *Under Review* oleh Editor, dan secara paralel dapat ditolak (*Revision Requested*) atau diteruskan ke Administrator (*Approved By Editor*). Tahap akhir bermuara pada status *Published* oleh Administrator.

### 4.1.4 Perancangan Role-Based Access Control (RBAC)

Berdasarkan tinjauan konfigurasi di dalam repositori sistem (BLOK E), arsitektur pembatasan akses **tidak menggunakan** pustaka standar dari pihak ketiga seperti `spatie/laravel-permission`. Sebagai gantinya, rancangan dibangun menggunakan **Custom RBAC** atau pendekatan RBAC murni secara *native* dan spesifik.
Model kontrol akses digerakkan oleh struktur tabel *pivot* `user_role` serta pemeriksaan iteratif *permission* dalam kelas `User.php` (`hasPermission()`). Kebijakan akses lintas modul diamankan dalam *Laravel Policies* (misalnya `ArticlePolicy`).

**Tabel 4.3 Pemetaan Role dan Permission Sistem (Custom RBAC)**

| Role | Daftar Permission Utama | Deskripsi Wewenang |
|---|---|---|
| **Administrator** | `ARTICLE_PUBLISH`, `ARTICLE_VIEW_ALL`, `USER_MANAGE`, `ROLE_MANAGE`, `ARTICLE_DELETE`, `ARTICLE_ARCHIVE`, `CATEGORY_MANAGE`, `TAG_MANAGE`, `SYSTEM_CONFIG`, `AUDIT_VIEW` | Akses puncak yang membentangi seluruh siklus CMS, termasuk wewenang penetapan kebijakan keamanan akun, finalisasi artikel (*Published* / *Archived*), pengelolaan kategori dan *tag*, konfigurasi sistem, serta akses *audit log*. |
| **Editor** | `ARTICLE_VIEW_ALL`, `ARTICLE_APPROVE`, `ARTICLE_REJECT`, `ARTICLE_EDIT_ANY`, `COMMENT_MANAGE` | Akses fungsional tingkat menengah yang memfokuskan tindakan pada fungsi koreksi redaksional, validasi literatur, pengembalian revisi konten lintas Penulis, serta pengelolaan komentar revisi. |
| **Penulis** | `ARTICLE_CREATE`, `ARTICLE_UPDATE_OWN`, `ARTICLE_SUBMIT`, `ARTICLE_DELETE_OWN`, `COMMENT_VIEW` | Akses fungsional akar. Terisolasi hanya untuk pengelolaan naskahnya sendiri (*Ownership*) dan intervensi awal memulai mesin alur kerja (*Submit*), serta melihat komentar revisi. |

Sistem ini mengimplementasikan **17 *permission* spesifik** yang terdistribusi pada tiga tingkat peran, menciptakan pemisahan tugas yang jelas sesuai prinsip *Separation of Duty* (SoD). Daftar lengkap 17 *permission* adalah sebagai berikut:

1. `ARTICLE_CREATE` — Membuat artikel baru
2. `ARTICLE_UPDATE_OWN` — Mengubah artikel milik sendiri
3. `ARTICLE_DELETE_OWN` — Menghapus artikel milik sendiri
4. `ARTICLE_SUBMIT` — Mengajukan artikel ke tahap *review*
5. `ARTICLE_VIEW_ALL` — Melihat seluruh artikel (lintas Penulis)
6. `ARTICLE_EDIT_ANY` — Mengubah artikel apa pun (Editor)
7. `ARTICLE_APPROVE` — Menyetujui artikel (Editor)
8. `ARTICLE_REJECT` — Menolak/mengembalikan artikel (Editor)
9. `ARTICLE_PUBLISH` — Mempublikasikan artikel (Administrator)
10. `ARTICLE_DELETE` — Menghapus artikel apa pun (Administrator)
11. `ARTICLE_ARCHIVE` — Mengarsipkan artikel (Administrator)
12. `CATEGORY_MANAGE` — Mengelola kategori berita (Administrator)
13. `TAG_MANAGE` — Mengelola *tag* berita (Administrator)
14. `USER_MANAGE` — Mengelola data pengguna (Administrator)
15. `ROLE_MANAGE` — Mengelola peran dan *permission* (Administrator)
16. `SYSTEM_CONFIG` — Mengkonfigurasi parameter sistem (Administrator)
17. `AUDIT_VIEW` — Melihat *log audit* (Administrator)

---

## 4.2 Implementasi Sistem

Tahapan implementasi perangkat lunak dilakukan dengan merangkai baris kode dan mengintegrasikan ekosistem teknologi (*Laravel 12*, *PHP 8.2*, dan *Docker Octane*) berdasarkan kerangka desain di Sub-bab 4.1. Implementasi berfokus secara utuh pada pengembangan sisi *back-end* (CMS) tanpa berfokus memodifikasi portal publik pembaca secara substansial.

### 4.2.1 Implementasi Basis Data

Implementasi struktur relasional sistem ke dalam MySQL dikonversi melalui pemrosesan *Database Migrations* bawaan Laravel. Pengeksekusian perintah `php artisan migrate` membangun tabel dasar dan skema relasional, termasuk indeks korelasi kunci (*foreign keys*) demi menjamin normalisasi pangkalan data. Setelah struktur rampung, prosedur `php artisan db:seed` dieksekusi guna menyuntikkan (injeksi) himpunan data krusial (*seeder*), yang berisikan struktur mutlak `Role`, pemetaan rinci `Permission`, serta penciptaan akun-akun fundamental (Akun Administrator, Editor, Penulis) untuk tahap awal operasional sistem.

### 4.2.2 Implementasi Modul/Fitur Utama

Sistem CMS Portal Berita Kabar Jogja dibangun atas integrasi beberapa fitur krusial yang saling terkait dalam menjamin keberhasilan perlindungan fungsi (RBAC) serta pemaksaan (*enforcement*) aturan redaksi.

**4.2.2.1 Modul Manajemen Artikel**
Modul ini bertindak sebagai penampung interaksi dasar pembuatan dan modifikasi draf naskah. Secara teknis, Penulis mengisi atribut seperti `title`, `content`, `category`, dan lampiran *thumbnail*. Fungsi ini diproteksi oleh lapisan validasi (*Form Request Validation*) di mana kolom yang wajib (*required*) akan memblokir upaya *bypass* penyimpanan data kosong. Pengaksesan dokumen dalam layar senarai (*list*) tunduk pada aturan isolasi `ArticlePolicy`, di mana Penulis hanya dapat melihat (dan mengubah) data artikel buatannya sendiri.

**4.2.2.2 Modul Workflow Editorial**
Modul ini merupakan inti restrukturisasi alur redaksional Kabar Jogja. Logika bisnis berjalan selayaknya *State Machine* (Harel, 1987), di mana pemindahan *status* dokumen hanya dibolehkan melintasi rute linear yang sudah dirancang kodenya, guna mencegah perlewatan tahapan (misal: Penulis mempublikasi karyanya secara mandiri langsung tanpa di-*review* Editor). 
Tindakan perubahan (*Submit*, *Request Revision*, *Publish*) direkam otomatis oleh fungsi *Observer* atau logika dalam *Controller* menuju ke dalam entri tabel `audit_logs`. Catatan revisi yang diberikan Editor terjamin tercatat secara historis dalam CMS tanpa perlu mengandalkan komunikasi pesan terpisah (misal WhatsApp).

**4.2.2.3 Modul Custom RBAC (Role & Permission Management)**
Di luar fungsionalitas naskah, sistem mewadahi instrumen pengaturan pengguna. Administrator dapat menunjuk dan mencabut *Role* spesifik kepada akun, maupun mengaitkan *Permission* secara granular terhadap *Role* tertentu. Lapisan otorisasi dijaga sangat ketat oleh pemblokiran *HTTP Middleware* Laravel yang memanggil kelas *Policy* dan logika fungsional `hasPermission()` di dalam objek model `User`. Jika seorang Penulis mengakses URL administratif secara paksa (contoh: `/admin/users`), sistem merespons secara reaktif menggunakan eksepsi `403 Forbidden` atau `AuthorizationException`.

**4.2.2.4 Modul Halaman Publik (Frontend)**
Sistem memuat kerangka dasar untuk rute *public-facing* dari artikel. Artikel yang termuat ke antarmuka pembaca dijamin hanyalah artikel di mana atribut `status` di dalam sistem basis data adalah *published*. Mekanisme penyaringan (*query filtering*) tingkat model menggunakan fungsi lingkup (*Local Scope* seperti `scopePublished()`) pada model `Article.php` digunakan guna mencegah artikel berstatus *Draft* bocor atau sengaja ditarik di layar pencarian luar.

### 4.2.3 Implementasi Antarmuka Pengguna (UI/UX)

Antarmuka dibangun dengan mengadopsi struktur *dashboard* panel administrasi yang elegan, bersih, serta responsif (*mobile-friendly*) guna menanggulangi kendala akses mobilitas dari jurnalis/Penulis di lapangan.
Filosofi desain panel menyesuaikan kapabilitas penggunanya (*Role-Based UI Rendering*).
- **Dashboard Administrator**: Tampilan merangkum agregasi angka statistik menyeluruh, seluruh daftar entitas laporan berita, dan ketersediaan manuver menu konfigurasi Administrator.
- **Dashboard Editor**: Tampilan difokuskan mereduksi navigasi berlebih, terfokus memonitor antrean tugas-tugas *Pending Review*, perbandingan perbaikan revisi, serta *log* aktivitas Editor.
- **Dashboard Penulis**: Sangat terisolasi. Penulis disambut oleh antarmuka minimalis, berorientasi hanya pada penulisan cepat *Rich Text Editor*, status artikel terkirim miliknya, dan indikator persetujuan.

![Gambar 4.4 Screenshot Login](path/to/login.png)
*Gambar 4.4 Tampilan halaman login sistem*

![Gambar 4.5 Screenshot Dashboard Administrator](path/to/dashboard.png)
*Gambar 4.5 Tampilan dashboard Administrator*

![Gambar 4.6 Screenshot Workflow Artikel](path/to/workflow.png)
*Gambar 4.6 Tampilan manajemen artikel dengan status workflow*

![Gambar 4.7 Screenshot RBAC](path/to/rbac.png)
*Gambar 4.7 Tampilan manajemen role dan permission*

---

## 4.3 Hasil Pengujian Sistem

Pelaksanaan uji kelayakan sistem dieksekusi menggunakan metodologi pengujian otomatis berbasis *framework* Pest PHP. Fokus validasi membedah fungsionalitas stabilitas *Article Workflow Machine* dan kekuatan pertahanan autentikasi *Custom Role-Based Access Control* (RBAC).
Berdasarkan log hasil eksekusi pengujian, sistem telah melewati **51 skenario pengujian terstruktur** yang mencakup *White-box Testing* (Unit & Path Testing) serta *Black-box Testing* (Feature & UI Testing) dengan predikat keberhasilan **100% PASS**.

### 4.3.1 Pengujian White-box (Unit & Path Testing)

Uji white-box difokuskan untuk mengkalibrasi logika pemrograman dasar pada level kelas, fungsi, policy, serta jalur kontrol alur kerja (*basis path*) secara terisolasi tanpa interaksi HTTP langsung.

**Tabel 4.4 Rekapitulasi Hasil Pengujian White-box (Unit & Path Testing)**

| Kode Uji | Fungsi / Komponen yang Diuji | Skenario Evaluasi Input | Hasil Analisis / *Assertions* | Status |
|---|---|---|---|---|
| `WB-UT-USR-001` | `User::isAdmin()` | Pemanggilan fungsi dari representasi akun Administrator. | Parameter logika mengembalikan nilai `true`. | ✅ Pass |
| `WB-UT-USR-003` | `User::hasPermission()` | Simulasi *Administrator* menguji kapabilitas `ARTICLE_PUBLISH`. | Mengembalikan nilai otorisasi *Omnipresent privilege* sah (`true`). | ✅ Pass |
| `WB-UT-USR-004` | `User::hasPermission()` | Simulasi *Penulis* menguji kapabilitas Administrator `ARTICLE_PUBLISH`. | Memblokir upaya *privilege escalation* secara eksplisit (`false`). | ✅ Pass |
| `WB-UT-POL-002` | `ArticlePolicy::view()` | Subjek *Penulis A* memaksa meninjau Naskah milik *Penulis B*. | Sistem melarang dan menjaga integritas hak privasi tulisan (`false`). | ✅ Pass |
| `WB-UT-POL-007` | `ArticlePolicy::submit()` | Subjek *Editor* menekan aksi *Submit* paksa di draf *Penulis*. | Otoritas hak cipta menolak perampasan komando tahapan (`false`). | ✅ Pass |
| `WB-UT-MOD-001` | `Article::boot()` | Penyimpanan artikel baru tanpa slug secara manual. | Menguji pembuatan slug otomatis yang ramah URL dari judul artikel. | ✅ Pass |
| `WB-UT-MOD-002` | `Article::scopePublished()` | Eksekusi kueri agregat *database* di rute umum (publik). | *Query Builder* membuang seluruh relasi yang berstatus *Draft*. | ✅ Pass |
| `WB-PT-M1-P1` | `ArticleWorkflowService` | Transisi status tidak sah (Draft ke Published oleh Writer). | Menolak transisi ilegal dengan melempar `AuthorizationException`. | ✅ Pass |
| `WB-PT-M1-P9` | `ArticleWorkflowService` | Transisi status yang sukses (Draft ke Submitted oleh Writer). | Memverifikasi pencatatan entri baru pada tabel `audit_logs`. | ✅ Pass |
| `WB-PT-M2-P1` | `WorkflowNotification` | Pengiriman notifikasi saat transisi Draft -> Submitted. | Mengirimkan notifikasi ke Editor/Admin, tidak ke Writer (aktor). | ✅ Pass |

### 4.3.2 Pengujian Black-box (Feature & UI Testing)

Uji fungsional eksternal (*Black-box*) difokuskan untuk menilai efektivitas rute HTTP, filter *middleware*, pemrosesan bisnis terintegrasi, serta kesesuaian antarmuka CMS Filament secara visual saat dijalankan oleh peran yang berbeda.

**Tabel 4.5 Rekapitulasi Hasil Pengujian Black-box (Feature & UI Testing)**

| Kode Uji | Rute Uji / Konteks Tindakan | Aktor | Hasil Ekspektasi Transisi Modul / UI | Status |
|---|---|---|---|---|
| `BB-FT-RBAC-001` | GET `/admin/users` (Akses Manajemen) | *Penulis* | Intervensi ditolak paksa pada tingkat *Middleware* (HTTP 403 Forbidden). | ✅ Pass |
| `BB-FT-RBAC-004` | DELETE `/admin/users/{id}` (Hapus User) | *Administrator* | Sistem merespons aksi administratif, rekaman pengguna hilang di DB. | ✅ Pass |
| `BB-FT-ART-003` | PATCH/Transition (Draft → Submitted) | *Penulis* | Penulis menyerahkan tulisan; `workflow_status` bermutasi ke *submitted*. | ✅ Pass |
| `BB-FT-ART-005` | PATCH/Transition (Review → Revision) | *Editor* | Penolakan naskah; Catatan dimasukkan, status beralih ke *revision_requested*. | ✅ Pass |
| `BB-FT-ART-009` | PATCH/Transition (Final Review → Published)| *Administrator* | Publikasi akhir; status menjadi *published*, penanda waktu tersimpan. | ✅ Pass |
| `BB-FT-ART-011` | PATCH/Transition (*Bypass* Draft → Published) | *Penulis* | Upaya bypass secara paksa diblokade oleh `AuthorizationException`. | ✅ Pass |
| `BB-FT-WN-002` | Notifikasi Masukan Revisi | *Editor* | Mengirimkan feedback catatan revisi secara akurat kepada Penulis. | ✅ Pass |
| `BB-FT-AL-001` | Pencatatan Audit Log | *System* | Setiap transisi workflow sukses mencatat log aktor, aksi, dan status. | ✅ Pass |
| `BB-UI-RBAC-001` | Akses Dashboard / Halaman Admin | *Guest* | Pengunjung tidak terautentikasi otomatis dialihkan ke `/admin/login`. | ✅ Pass |
| `BB-UI-RBAC-002` | Akses Menu User Management | *Penulis* | Elemen navigasi Users disembunyikan dan akses langsung diblokir (403). | ✅ Pass |
| `BB-UI-ART-003` | Form Edit / Pembuatan Artikel | *Penulis* | Pilihan status Published disembunyikan/tidak muncul di form UI. | ✅ Pass |
| `BB-UI-ART-004` | Form Tinjauan Editorial | *Editor* | Tombol request revisi dinonaktifkan/error jika notes revisi kosong. | ✅ Pass |
| `BB-UI-USR-001` | Tombol Hapus pada Profil Aktif | *Administrator* | Tombol delete untuk akun sendiri disembunyikan (lockout prevention). | ✅ Pass |

### 4.3.4 Analisis Hasil Pengujian

Berdasarkan paparan di atas, restrukturisasi rancangan CMS Portal Berita Kabar Jogja melalui penanaman fungsi alur kerja prosedural terpusat serta regulasi hak kustom (*Custom RBAC*) mampu memberikan hasil kinerja paripurna.
- Seluruh perlindungan gerbang, dari skala tampilan grafis, tembakan kueri URL HTTP, hingga pencegatan mutlak barisan abstraksi *Policy* berjalan serempak tanpa saling berbenturan. 
- Logika pertahanan berlapis (*Defense in Depth*) yang diuji membuktikan hipotesis bahwa mekanisme paksa (*workflow enforcement*) sanggup meredam kekacauan tata kelola naskah redaksi, yang mana Penulis sama sekali kehilangan kemampuan menyusup melangkahi tahap perizinan Editor dalam rute manapun.
- Sistem membuktikan kemapanannya di level *error handling*, di mana interaksi ceroboh (kelalaian mengisi nilai) disikapi sistem lewat teguran notifikasi *form error* alih-alih meledak (*system crash*) menjadi kerusakan basis data. 

---

## 4.4 Pembahasan

Sub-bab pembahasan ini mengulas esensi perolehan integrasi CMS berbasis Laravel terhadap rujukan permasalahan dan target implementasi fungsional di ranah manajerial redaksi Kabar Jogja, serta menelaahnya dengan pencapaian yang tertulis dalam Bab I.

### 4.4.1 Pencapaian Tujuan Penelitian

Uji korelatif di bawah ini memetakan jawaban konkret sistem di lapangan sebagai perwujudan tanggapan atas tujuan penelitian di Bab 1.2:

1. **Tujuan 1: Merancang desain antarmuka (UI/UX) CMS portal berita Kabar Jogja menggunakan alat bantu Figma.**
   - **Hasil & Pembahasan:** Perancangan antarmuka visual berhasil diformulasikan memanfaatkan kanvas interaktif Figma (*wireframe* dasar). Rancangan visual sistem diwujudkan ke dalam wujud antarmuka (*dashboard*) Laravel yang mempraktikkan pengklasifikasian fitur navigasi (penyederhanaan menu) agar adaptif terhadap porsi jabatan akses pengguna, sehingga menyuguhkan pola penanganan perangkat yang fleksibel bagi tim jurnalis.

2. **Tujuan 2: Membangun sistem CMS yang memiliki pembatasan hak akses berdasarkan peran pengguna menggunakan metode RBAC.**
   - **Hasil & Pembahasan:** Restrukturisasi hak penggunanya terlaksana secara komprehensif menggunakan kerangka keamanan *Custom Role-Based Access Control* (RBAC) pada *pivot tables*. Terpisahnya tingkatan hak (*roles*) yang dipasangkan dengan kekuasaan mikroskopik (*permissions*) sukses menumpas ketidakberaturan administrasi. Sistem mengimplementasikan **17 *permission* spesifik** yang terdistribusi pada tiga peran: Administrator (10 *permission*), Editor (5 *permission*), dan Penulis (5 *permission*). Administrator berhak mencabut, Editor berhak mendikte, Penulis berhak mengarang (dengan batasan).

3. **Tujuan 3: Membuat fitur alur kerja berita berbasis State Machine yang menghubungkan peran Penulis, Editor, dan Administrator secara sistematis.**
   - **Hasil & Pembahasan:** Modul *Editorial Workflow* yang dikembangkan menggunakan paradigma *State Machine* (Harel, 1987) tereksekusi paripurna. Ketiadaan struktur dalam versi lama (CMS WordPress) telah dimusnahkan. Pertukaran estafet naskah dari status *Draft*, *Review*, hingga *Published* hanya dapat bergeser jika peran otorisasi sistem memberikan legalitas. Koordinasi revisi pun terekam abadi lewat jejak *Audit Log*, meniadakan disorganisasi obrolan revisi via WhatsApp.

4. **Tujuan 4: Melakukan pengujian fungsional pada sistem.**
   - **Hasil & Pembahasan:** Kepatuhan fungsional dievaluasi lewat **51 skenario pengujian otomatis** di dalam Pest PHP dengan kelulusan absolut (100% *Pass*). Skenario pengujian terdiri dari 22 *White-box Tests* (Tabel 4.4) dan 29 *Black-box Tests* (Tabel 4.5). Mesin *automated QA testing* mematangkan kepastian perlindungan aplikasi (mencegah cacat pemrograman) apabila institusi hendak memekarkan skala utilitas fitur di masa depan.

### 4.4.2 Perbandingan dengan Penelitian Terdahulu

Kehadiran integrasi *Custom RBAC* dan pembekuan tahapan *Workflow* dalam kerangka platform ini menghadirkan nilai penyelesaian unik (inovatif) apabila disandingkan dengan tinjauan rekam akademis pada kajian pustaka yang identik.

**Tabel 4.7 Matriks Perbandingan Sistem Berjalan dengan Penelitian Terkait**

| Aspek Komparasi | Mary dan Febriyani (2025) | Firmansyah et al. (2025) | Nasich et al. (2025) | Penelitian CMS Kabar Jogja (Saat Ini) |
|---|---|---|---|---|
| **Objek / Konteks Penelitian** | Sistem Informasi Berita | Sistem Administrasi Web | *Enterprise System* (SDRE) | Portal Berita Redaksi (Kabar Jogja) |
| **Teknologi Integrasi** | Laravel 12 (Keamanan dasar) | Laravel | Formulasi Skema Teoretis | Laravel 12, Octane, Pest PHP, Custom RBAC |
| **Metode RBAC** | Standar Otorisasi Basis | Role-Fungsional Standar | RBAC Granular (SDRE) | *Custom RBAC* Native (Relasional *Pivot*) |
| **Intervensi *Workflow*** | Tidak terintegrasi ke *state* | Terbatas secara hierarkis | Teoretis murni (Reduksi hak) | **Terintegrasi utuh ke sistem *State Machine* editorial.** |
| **Metodologi Uji Perangkat** | *Black Box* (Manual) | Uji Fungsional Manual | Uji Konseptual Akademis | Uji Otomatis Lapis Tiga (Unit, Feature, UI) via Pest PHP. |

Terdapat kekosongan ranah eksplorasi (celah) dari referensi terdahulu yang luput dalam meleburkan fungsi regulasi RBAC dan regulasi *State Machine Workflow* ke dalam nafas eksekusi operasional tunggal. Sistem dalam penelitian ini dengan sukses mengisi celah hampa tersebut dengan membakukan penggabungan kedua belah prinsip, sedemikian rupa RBAC tidak sebatas membatasi siapa yang berhak menekan menu, tetapi dengan ketat menentukan kapan (pada *status* naskah tahap ke berapa) tindakan revisi/penerbitan legal dilakukan.

### 4.4.3 Analisis Kelebihan dan Keterbatasan Sistem

**Kelebihan Sistem:**
- Regulasi Alur Kerja Terpusat: Penyisipan logika kepemilikan dan kewajiban transisi *state* naskah memaksa alur kerja menjadi kaku, sehingga mengantisipasi kekeliruan (publikasi naskah prematur tanpa persetujuan pihak penyunting).
- Stabilitas Arsitektur Autentikasi Keamanan: Pemakaian *Custom RBAC* menaikkan eskalasi fleksibilitas manajemen identitas tingkat lanjut (*scalable permissions*).
- Jaminan Integritas dan *Maintainability* (Pengujian Otomatis 100% lulus): Membuka karpet merah guna pemeliharaan *source code* secara keberlanjutan oleh teknisi IT RBTV berkat tameng Pest PHP.

**Keterbatasan Sistem (Evaluasi):**
- Kedalaman Ruang Lingkup Hak Akses: Kendati RBAC menyokong isolasi jabatan secara fungsional primer, ketiadaan pengembangan kontrol atributif kontekstual (misalnya batasan masa jabatan kontrak jurnalistik atau filter demografis kanal) menahan laju perluasan manajemen identitas beraneka faset.
- Uji Beban Terhadap Volume Transaksi Skala Ekstrem: Meski Laravel Octane telah terpasang, sistem uji dalam riset kali ini murni berbasis kapabilitas fungsional antarmuka, bukan pada pengujian ketahanan konkurensi koneksi pangkalan data saat volume lalu-lintas pembaca/redaksi terlampau masif (*Stress/Load Testing*). Pembatasan masalah riset sedari Bab I ini mengeliminasi ekskavasi ranah parameter *throughput* kinerja per detik (QPS).

### 4.4.4 Implikasi Hasil Penelitian

**1. Implikasi Praktis bagi PT Birama Media (RBTV) - Operasional Redaksi Kabar Jogja**
Implementasi portal ini menghadirkan efisiensi yang signifikan pada lini manajemen produksi. Interaksi penguasa keredaksian (Editor) memperoleh wadah formal dalam mendelegasikan wewenang reparasi teks tanpa berurusan lagi dengan penelusuran riwayat teks di luar instrumen pendamping yang merepotkan (grup pesan singkat). Kesalahan *human error* dari divisi penulisan tidak lagi mendegradasi mutu literatur karena rute publikasi kini terkunci otomatis.

**2. Implikasi Akademis dan Ilmu Pengetahuan**
Keberadaan karya ini memberikan sumbangsih empiris dalam ranah pengembangan Sistem Informasi Manajemen berarsitektur modern. Peleburan teknis *Custom RBAC* yang dikalibrasikan bersama arsitektur persneling *State-Machine* CMS membuktikan teori bahwa *Authorization matrix* mampu dijalin secara linear terhadap pergerakan siklus data berjalan (artikel editorial), menjadi teladan implementasi keamanan alur perangkat lunak berbasis kerangka Laravel yang terotomasi penuh.

**3. Saran Rujukan Penelitian Tingkat Lanjut**
Keperluan modernisasi teknologi selanjutnya dapat dilanjutkan pada perluasan kapabilitas otorisasi ke paradigma fleksibel *Attribute-Based Access Control* (ABAC), implementasi notifikasi kolaborasi penyuntingan sinkronous murni bertipe *Real-time WebSockets* (mirip ekosistem Google Docs), serta pelebaran aspek parameter riset menelusuri optimasi arsitektur pergerakan data berskala tinggi (skenario *Load Balancing*) demi menyempurnakan performa ketersediaan portal pada momentum diseminasi informasi masif.
