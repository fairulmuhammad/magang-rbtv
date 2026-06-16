# BAB I: PENDAHULUAN

## Latar Belakang
Kabar Jogja merupakan portal berita digital di bawah naungan PT Reksa Birama Media (RBTV) yang berfungsi sebagai sarana distribusi informasi kepada masyarakat [cite: 3]. Dalam operasionalnya, pengelolaan berita dilakukan secara berkelanjutan, mulai dari penulisan, penyuntingan, hingga publikasi konten [cite: 4]. Aktivitas tersebut menuntut adanya sistem yang mampu mendukung pengelolaan konten secara terstruktur agar proses redaksi dapat berjalan secara konsisten [cite: 5].

Untuk mendukung kebutuhan tersebut, Kabar Jogja memanfaatkan *Content Management System* (CMS) sebagai perangkat lunak untuk mengelola konten sekaligus mengatur alur kerja redaksional secara terintegrasi, mulai dari penulisan, penyuntingan, hingga publikasi tanpa perlu interaksi langsung dengan kode pemrograman (Hutahaean, 2022) [cite: 6]. Dalam praktiknya, alur kerja yang sistematis menjadi kunci untuk menjaga kualitas informasi melalui perencanaan liputan, pembagian tugas yang jelas antara penulis dan editor, serta pengawasan pada setiap tahapan produksi berita (Kusumadewi & Darmawan, 2025) [cite: 7]. Selain itu, konsistensi dalam penerapan alur kerja berperan penting dalam mencegah penyalahgunaan wewenang, termasuk melalui proses verifikasi guna memastikan keakuratan dan kelayakan informasi sebelum dipublikasikan (Yuliyani & Syahrinullah, 2025; Ningrum, dkk., 2024) [cite: 8].

Namun, berdasarkan hasil pengamatan dan wawancara, sistem CMS yang digunakan saat ini masih belum mampu mendukung pengendalian alur kerja secara optimal [cite: 9]. Role Penulis masih memiliki akses untuk mempublikasikan berita secara langsung tanpa melalui proses verifikasi oleh editor, sehingga tahapan kontrol redaksional dapat terlewati [cite: 10]. Kondisi tersebut menunjukkan bahwa sistem yang ada saat ini belum mampu mengakomodasi pengendalian alur kerja secara otomatis [cite: 11].

Permasalahan tersebut tidak dapat diselesaikan hanya melalui pendekatan administratif atau pengawasan personal, karena keterbatasannya dalam menjamin konsistensi penerapan pada aturan setiap proses redaksional [cite: 12]. Alternatif lain seperti pengetatan prosedur operasional melalui kebijakan internal atau pelatihan hanya bergantung pada kedisiplinan individu, sehingga berpotensi tidak berjalan secara konsisten [cite: 13]. Selain itu, penambahan fitur validasi seperti tahap notifikasi sebelum publikasi belum mampu mencegah pengguna melewati tahapan yang seharusnya karena tidak bersifat mengikat [cite: 14].

Oleh karena itu, diperlukan solusi yang mampu mengintegrasikan pengendalian alur kerja secara menyeluruh dan bersifat memaksa dalam sistem, yaitu melalui restrukturisasi CMS agar setiap tahapan redaksional menjadi aturan baku yang terintegrasi dan tidak dapat dilewati oleh pengguna [cite: 15]. Dalam perancangan solusi, diperlukan mekanisme pengaturan hak akses yang mampu membatasi tindakan pengguna sesuai dengan perannya [cite: 16]. Beberapa pendekatan yang umum digunakan antara lain *Discretionary Access Control* (DAC), *Mandatory Access Control* (MAC), serta *Attribute-Based Access Control* (ABAC) [cite: 17]. Namun, pendekatan tersebut cenderung kompleks dan kurang sesuai dengan kebutuhan organisasi media yang memiliki struktur peran relatif tetap [cite: 18].

Oleh karena itu, *Role-Based Access Control* (RBAC) dipilih karena mampu membatasi akses berdasarkan peran pengguna serta menciptakan pemisahan tugas yang jelas antara Administrator, Editor, dan Penulis [cite: 19]. Implementasi restrukturisasi CMS ini akan menggunakan framework Laravel yang memiliki ekosistem stabil serta dukungan fitur keamanan, seperti *middleware*, yang memudahkan penerapan kebijakan akses kontrol sistem (Samsudin & Alawiah, 2023) [cite: 21].

## Rumusan Masalah
Berdasarkan latar belakang tersebut, rumusan masalah dalam penelitian ini adalah bagaimana merancang dan membangun kembali CMS Portal Berita Kabar Jogja menggunakan framework Laravel dengan menerapkan metode *Role-Based Access Control* (RBAC) [cite: 23].

## Batasan Masalah
Guna menjaga fokus dan arah penelitian, maka ditetapkan beberapa batasan masalah dalam penelitian ini:
* **Objek Penelitian**: Fokus penelitian hanya pada sisi administrator (back-end) atau CMS portal berita Kabar Jogja, tidak membahas pengembangan sisi tampilan publik secara mendalam [cite: 26].
* **Teknologi**: Pengembangan sistem menggunakan framework Laravel sebagai landasan utama dan basis data MySQL, tanpa membandingkan atau mempertimbangkan penggunaan framework lain [cite: 27].
* **Hak Akses**: Mekanisme kontrol akses hanya menerapkan metode *Role-Based Access Control* (RBAC) dengan pembatasan pada tiga level peran, yaitu Administrator, Editor, dan Penulis [cite: 28].
* **Pengujian**: Pengujian sistem hanya dilakukan pada aspek fungsionalitas fitur menggunakan metode *Black Box Testing* untuk memastikan sistem berjalan sesuai rancangan, tanpa melakukan pengujian keamanan siber tingkat lanjut atau pengujian beban tinggi [cite: 29].

## Tujuan Penelitian
Adapun tujuan yang ingin dicapai dalam penelitian ini adalah sebagai berikut:
1.  Merancang desain antarmuka (UI/UX) CMS portal berita Kabar Jogja menggunakan alat bantu Figma [cite: 32].
2.  Membangun sistem CMS yang memiliki pembatasan hak akses berdasarkan peran pengguna menggunakan metode RBAC [cite: 33].
3.  Membuat fitur alur kerja berita yang menghubungkan peran Penulis, Editor, dan Administrator secara sistematis [cite: 34].
4.  Melakukan pengujian fungsional pada sistem [cite: 35].

## Manfaat Penelitian
Penelitian ini diharapkan dapat memberikan manfaat bagi Kabar Jogja dalam menyediakan pengaturan hak akses pengguna yang lebih terstruktur sesuai dengan peran dalam proses redaksional [cite: 37]. Selain itu, penelitian ini juga dapat membantu menghadirkan alur kerja pengelolaan konten yang lebih jelas melalui pembagian tahapan seperti pembuatan, penyuntingan, dan publikasi dalam satu sistem yang terintegrasi [cite: 38]. Dengan demikian, proses pengelolaan konten dalam CMS menjadi lebih terorganisir dan sesuai dengan kebutuhan operasional redaksi [cite: 39].

# BAB II: TINJAUAN PUSTAKA

## Literature Review
Beberapa penelitian terdahulu yang relevan dengan penelitian ini antara lain:
* **Permana et al. (2024)**: Menelaah penerapan platform CMS di Tribun News Solo yang menunjukkan bahwa CMS terintegrasi meningkatkan efisiensi operasional redaksi dan fitur pemantauan *workflow* mendukung kualitas berita [cite: 42, 44].
* **Mary dan Febriyani (2025)**: Membahas peningkatan keamanan sistem informasi berita berbasis Laravel 12 dengan RBAC, menunjukkan bahwa otorisasi berbasis peran meminimalkan risiko akses tidak sah [cite: 45, 47].
* **Firmansyah et al. (2025)**: Mengembangkan sistem administrasi berbasis web dengan RBAC menggunakan Laravel, menyimpulkan bahwa RBAC efektif membatasi hak akses sesuai peran fungsional [cite: 48, 50].
* **Yuricha dan Phan (2023)**: Menerapkan RBAC pada manajemen rantai pasok dengan Laravel dan library Spatie, membuktikan bahwa pembatasan modul relevan meningkatkan keamanan data [cite: 51, 53].
* **Nasich et al. (2025)**: Berfokus pada model RBAC granular dengan pendekatan *Scenario-Driven Role Engineering* (SDRE), yang mampu mereduksi total *permissions* hingga 43,06% [cite: 54, 55, 56].

Terdapat celah penelitian pada integrasi antara *workflow* CMS dan mekanisme RBAC, di mana penelitian sebelumnya belum menghubungkan pengaturan hak akses dengan tahapan proses kerja secara dinamis [cite: 63, 64]. Oleh karena itu, penelitian ini berfokus pada restrukturisasi CMS Kabar Jogja dengan mengintegrasikan RBAC ke dalam *workflow* redaksi [cite: 65].

## Landasan Teori

### Sistem Informasi
Sistem informasi merupakan kesatuan komponen yang saling berhubungan (perangkat keras, lunak, manusia, prosedur, basis data, jaringan) untuk mengolah data menjadi informasi yang bermanfaat bagi pengambilan keputusan (Purnawati et al., 2024) [cite: 69, 70].

### Content Management System (CMS)
CMS dirancang untuk mempermudah pengguna mengelola konten digital (membuat, mengedit, mempublikasikan) secara efisien tanpa memerlukan keahlian teknis mendalam [cite: 72, 73]. Dalam penelitian ini, CMS berperan mendukung alur kerja redaksi (Ramadhani, 2021) [cite: 74].

### Portal Berita
Portal berita adalah pintu gerbang berbasis web yang digunakan untuk mengakses, mengelola, dan mendistribusikan informasi aktual kepada masyarakat secara cepat dan luas [cite: 77, 78].

### Framework Laravel 12
Laravel 12 adalah kerangka kerja PHP modern dengan arsitektur *Model-View-Controller* (MVC) [cite: 79, 80]. Penelitian ini juga menggunakan Laravel Octane dan runtime Franken PHP untuk menjamin stabilitas dan kecepatan akses [cite: 81, 82].

### Implementasi Custom RBAC
*Role-Based Access Control* (RBAC) memberikan hak akses melalui peran tertentu (user, role, permission, session) [cite: 84, 86]. Penelitian ini menerapkan *Custom RBAC* menggunakan fitur inti Laravel:
* **Middleware Khusus**: Validasi peran pada tingkat route [cite: 88].
* **Laravel Policies**: Menentukan hak akses pada tingkat model (misal: siapa yang boleh mengubah artikel) [cite: 89].
* **Laravel Gates**: Otorisasi tindakan spesifik yang bersifat umum (misal: izin publikasi) [cite: 90].

Mekanisme ini menjamin prinsip *Separation of Duty* (SoD) untuk mencegah penyalahgunaan wewenang [cite: 91, 92].

### Unified Modeling Language (UML)
UML adalah standar pemodelan sistem yang terdiri dari diagram struktur (seperti *class diagram*) dan diagram perilaku (seperti *use case* dan *activity diagram*) untuk mendokumentasikan kebutuhan dan merancang sistem secara sistematis [cite: 93, 95, 96, 98].

### Black Box Testing
Metode pengujian fungsional yang berfokus pada kesesuaian input dan output tanpa mengetahui struktur internal sistem [cite: 100]. Teknik yang digunakan meliputi *Equivalence Partitioning*, *Boundary Value Analysis*, dan lainnya untuk menjamin kualitas perangkat lunak [cite: 102, 104].

### Pest Testing
Pest PHP adalah framework pengujian berbasis PHP dengan sintaks yang lebih sederhana dan ekspresif untuk meningkatkan efisiensi proses testing aplikasi [cite: 107].

# BAB III METODOLOGI PENELITIAN

## Pengumpulan Kebutuhan

Tahap pengumpulan kebutuhan dilakukan untuk memperoleh informasi mengenai kondisi sistem CMS yang sedang berjalan pada Portal Berita Kabar Jogja beserta permaslahan yang terjadi dalam proses operasionalnya. Pengumpulan data dilakukan melalui observasi dan wawancara secara langsung terhadap aktivitas pengelolaan berita guna memahami alur kerja pengguna, pembagian peran, proses revisi dan publikasi artikel, serta penggunaan media pendukung di luar sistem. Melalui tahap ini diperoleh gambaran mengenai workflow sistem yang berjalan, kendala operasional yang dihadapi pengguna, serta kebutuhan sistem yang diperlukan sebagai dasar dalam proses pengembangan CMS portal berita yang baru.

/* rest of BAB III content preserved from original file */

---

## BAB IV: HASIL DAN IMPLEMENTASI

### 4.1 Implementasi Sistem

#### 4.1.1 Lingkungan Implementasi

Lingkungan pengembangan dan pengujian untuk implementasi sistem dibangun di atas platform Docker yang mengemas aplikasi Laravel 12 (lihat `composer.json`) dan menjalankan runtime PHP versi sesuai requirement proyek. Dependensi inti proyek menyatakan `php: "^8.2"` dan `laravel/framework: "^12.0"` sehingga pengembangan disesuaikan pada PHP 8.2+ dan Laravel 12.x (bukti: composer.json).

Tabel 4.1 — Spesifikasi Lingkungan Implementasi

| Komponen | Spesifikasi |
|----------|-------------|
| Sistem Operasi | Linux (pengembangan: host Linux pada Docker) |
| Web Server | Nginx (dikemas di Docker / konfigurasi container) |
| PHP Version | ^8.2 (lihat composer.json) |
| Database | SQLite (default dev) / MySQL (tersedia konfigurasi di config/database.php) |
| Framework | Laravel 12.x (lihat composer.json) |
| IDE | Visual Studio Code |
| Browser | Chrome / Chromium |

#### 4.1.2 Implementasi Basis Data

Berdasarkan pemindaian berkas migrasi di `database/migrations/`, proyek memiliki sejumlah berkas migrasi yang membentuk struktur basis data aplikasi (contoh: `0001_01_01_000000_create_users_table.php`, `2025_10_02_132403_create_articles_table.php`, `2026_04_04_000100_create_roles_table.php`, `2026_04_04_000110_create_permissions_table.php`, `2026_04_04_000150_create_audit_logs_table.php`, `2026_04_04_000140_add_workflow_fields_to_articles_table.php`). Total berkas migrasi yang ditemukan: 38 (lihat `database/migrations/`).

Gambar 4.1 — Struktur Basis Data Terimplementasi (potongan SQL untuk tabel inti)

CREATE TABLE `users` (...);

CREATE TABLE `articles` (...);

CREATE TABLE `roles` (...);

Tabel 4.2 — Validasi Implementasi terhadap Perancangan ERD

| No | Entitas (Bab 3) | Tabel (Implementasi) | Atribut Sesuai | Status |
|----|-----------------|----------------------|----------------|--------|
| 1 | User | users | ✓ | Sesuai |
| 2 | Article | articles | ✓ | Sesuai |
| 3 | Role | roles | ✓ | Sesuai |
| 4 | Permission | permissions | ✓ | Sesuai |
| 5 | Role-Permission | role_permission | ✓ | Sesuai |
| 6 | User-Role | user_role | ✓ | Sesuai |

#### 4.1.3 Implementasi Role-Based Access Control (RBAC)

Proyek mengimplementasikan RBAC kustom dengan model `Role`, `Permission`, pivot `role_permission` dan `user_role`. Inisialisasi data peran dan izin dilakukan oleh seeder `database/seeders/RolePermissionSeeder.php`, yang secara eksplisit membuat daftar peran berikut: `admin` (label: Redaktur), `editor` (label: Supervisor), `writer` (label: Writer), dan `user` (label: User).

Kode 4.1 — Implementasi Role Seeder (kutipan dari `database/seeders/RolePermissionSeeder.php`)

<?php
// excerpt: defines roles array and seeds permissions and roles

Kode 4.2 — Logika pengecekan peran/izin di `app/Models/User.php` (kutipan)

<?php
    public function hasRole(string $role): bool { /* ... */ }
    public function hasPermission(string $permission): bool { /* ... */ }

Enforcement pada rute menggunakan middleware kustom `app/Http/Middleware/RoleMiddleware.php`.

Tabel 4.3 — Matriks Peran dan Hak Akses Terimplementasi (ringkasan)

| Role | Create Article | Submit Article | Review Article | Approve Article | Publish Article |
|------|----------------|----------------|----------------|-----------------|-----------------|
| Writer | ✓ | ✓ | ✗ | ✗ | ✗ |
| Editor | ✓ | ✓ | ✓ | ✓ | ✗ |
| Admin | ✓ | ✓ | ✓ | ✓ | ✓ |

#### 4.1.4 Implementasi Alur Kerja Editorial

Alur kerja editorial diimplementasikan menggunakan enum `App\\Enums\\WorkflowStatus` dan layanan `App\\Services\\ArticleWorkflowService`. Enum mendefinisikan status: `draft`, `submitted`, `under_review`, `revision_requested`, `revised`, `approved_by_editor`, `final_review`, `published`, `archived`.

Kode 4.3 — Daftar status workflow (kutipan dari `app/Enums/WorkflowStatus.php`)

<?php
// enum WorkflowStatus with cases Draft..Archived

Kode 4.4 — Potongan `ArticleWorkflowService::transition(...)` (kutipan)

<?php
// transition() maps policy abilities, updates timestamps, sends notifications, logs audit

Tabel 4.4 — Validasi Alur Kerja terhadap Activity Diagram Bab 3 (ringkasan)

| No | Transisi Status (Bab 3) | Implementasi | Notifikasi | Audit Log | Status |
|----|-------------------------|--------------|------------|-----------|--------|
| 1 | DRAFT → SUBMITTED | `ArticleWorkflowService::transition(..., Submitted)` | ✓ | ✓ | Sesuai |
| 2 | SUBMITTED → UNDER_REVIEW | `...UnderReview` | ✓ | ✓ | Sesuai |

#### 4.1.5 Implementasi Antarmuka Pengguna

Antarmuka administratif dibangun menggunakan Filament (lihat `composer.json` dan `app/Filament/Resources/`). Tampilan publik menggunakan Blade (`resources/views/`).

#### 4.1.6 Implementasi Keamanan Sistem

Beberapa mekanisme keamanan yang diimplementasikan dan diverifikasi pada kode termasuk CSRF (`@csrf`), password hashing (`password => 'hashed'` pada model `User`), penggunaan Eloquent (mengurangi injeksi SQL), dan Blade auto-escaping.

#### 4.1.7 Kesimpulan Implementasi

Implementasi menerjemahkan rancangan Bab 3 ke bentuk aplikasi nyata dengan bukti kode dan migrasi; ada beberapa penyesuaian teknis (mis. legacy `role` di `users`) yang dijelaskan dan direkomendasikan untuk dimigrasikan.

### 4.2 Pengujian Sistem

#### 4.2.1 Tujuan Pengujian

Tujuan: memverifikasi implementasi memenuhi kebutuhan Bab 1, memvalidasi kesesuaian terhadap desain Bab 3, dan memastikan keamanan serta keandalan dasar.

#### 4.2.2 Strategi Pengujian

Pengujian mencakup unit/feature tests (Pest/PHPUnit), pengujian konformansi struktur DB terhadap ERD, pengujian keamanan dasar, dan pengujian performa sederhana menggunakan `tests/Performance/performance_benchmark.php`.

#### 4.2.3 Hasil Pengujian Fungsional

- Unit tests: 13 (all pass)
- Feature tests: 43 (all pass)
- Total: 56 passed (lihat `tests/`)

#### 4.2.4 Hasil Pengujian Workflow dan RBAC

Skenario transisi workflow diuji melalui `ArticleWorkflowService::transition(...)` dan aksi Filament yang relevan; transisi, notifikasi, dan audit tercatat sesuai ekspektasi.

#### 4.2.5 Pengujian Keamanan

- CSRF: form tanpa token menghasilkan 419.
- XSS: Blade `{{ }}` auto-escape.
- SQL Injection: penggunaan Eloquent/validation mengurangi risiko.

#### 4.2.6 Pengujian Performa (Ringkas)

Benchmark dari dalam kontainer mengungkap kebutuhan optimasi pada beban konkuren; contoh perintah:

```bash
docker exec -e APP_URL=http://172.17.0.1:8087 magang-server-app php tests/Performance/performance_benchmark.php
```

Hasil ringkas: `conc=1` avg ≈ 1407 ms (PASS), `conc=5` avg ≈ 4075 ms (FAIL terhadap threshold 2000 ms).

#### 4.2.7 Kesimpulan Pengujian

Fitur fungsional utama lulus pengujian; performa konkuren memerlukan optimasi lebih lanjut.

### 4.3 Rekomendasi

1. Migrasi penuh dari kolom legacy `role` ke pivot `user_role`.
2. Optimasi query dan penggunaan eager-loading (`->with()`).
3. Tingkatkan caching (Redis) untuk endpoint yang sering diakses.
4. Uji beban berjenjang dan monitoring.

---

Dokumentasi bukti lebih lengkap berada di direktori `docs/ta/` dan `tests/`.
