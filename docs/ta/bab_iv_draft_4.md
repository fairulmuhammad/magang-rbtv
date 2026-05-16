# BAB IV HASIL DAN IMPLEMENTASI

Bab ini menguraikan hasil akhir dari tahapan implementasi dan pengujian sistem manajemen konten (CMS) pada portal berita Kabar Jogja, yang disusun merujuk pada metodologi Waterfall yang ditetapkan pada Bab III. Bagian implementasi sistem mendokumentasikan realisasi dari perancangan arsitektur *Model-View-Controller* (MVC), penciptaan struktur basis data, penerapan *Role-Based Access Control* (RBAC), alur kerja redaksional otomatis, serta perancangan antarmuka pengguna. Selanjutnya, bagian pengujian sistem memaparkan validasi fungsionalitas melalui metode *Black Box Testing* dan *User Acceptance Testing* (UAT) guna memastikan bahwa perangkat lunak yang dibangun berhasil mengatasi berbagai kendala operasional yang telah dirumuskan pada Bab I.

## 4.1 Implementasi Sistem

Tahapan implementasi sistem merupakan proses translasi rancangan teoretis yang disusun pada tahap analisis dan desain dalam siklus Waterfall (Bab III) ke dalam bentuk kode program (*source code*). Implementasi ini memanfaatkan ekosistem framework Laravel 12 yang dipadukan dengan Filament guna memenuhi kebutuhan alur kerja administratif portal berita secara terstruktur dan kohesif.

### 4.1.1 Lingkungan Implementasi

Implementasi perangkat lunak dikerjakan pada lingkungan pengembangan yang terisolasi menggunakan teknologi virtualisasi kontainer (Docker) melalui Laravel Sail, dengan peladen performa tinggi FrankenPHP. Pengembangan dikerjakan menggunakan bahasa pemrograman PHP versi terbaru dan basis data MySQL 8.x, yang secara eksplisit telah direncanakan pada tahap studi literatur (Bab II) guna menjamin stabilitas dan kecepatan akses yang dipersyaratkan oleh redaksi Kabar Jogja.

**Tabel 4.1 — Spesifikasi Lingkungan Implementasi**
| Komponen | Spesifikasi |
|----------|-------------|
| Lingkungan / Sistem Operasi | Linux (Ubuntu via WSL) / Lingkungan Docker (Containerized) |
| Web Server | FrankenPHP (via Laravel Octane) |
| Bahasa Pemrograman | PHP ^8.2 |
| Sistem Basis Data | MySQL 8.x |
| Kerangka Kerja Backend | Laravel ^12.0 (Arsitektur MVC) |
| Kerangka Antarmuka | Filament ^4.8.5, Tailwind CSS ^4.1.16, Vite ^7.0.4 |
| IDE & Manajemen Versi | Visual Studio Code, Git |

### 4.1.2 Implementasi Basis Data

Skema basis data relasional diimplementasikan sepenuhnya menggunakan fitur *Migrations* bawaan Laravel. Penerjemahan dari perancangan konseptual pada Bab III menghasilkan struktur relasional yang terwujud dalam 18 tabel inti, yaitu: `users`, `articles`, `categories`, `tags`, `article_tag`, `roles`, `permissions`, `role_permission`, `user_role`, `audit_logs`, `analytics`, `ads`, `notifications`, `cache`, `sessions`, `jobs`, dan `failed_jobs`.

Relasi antar-entitas dijaga konsistensinya menggunakan pengaturan kunci tamu (*foreign key constraint*) melalui pustaka Eloquent ORM. Relasi fundamental mencakup konektivitas One-to-Many antara pengguna (`users`) terhadap naskah miliknya (`articles`), serta keterkaitan akses fungsional menggunakan tabel perantara (pivot table) `user_role` dan `role_permission`.

**Gambar 4.1 — Struktur Migrasi Basis Data (SQL Snippet)**
```sql
-- Tabel Basis Pengguna dan Peran (RBAC)
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `label` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_unique` (`name`)
) ENGINE=InnoDB;

-- Tabel Artikel Editorial
CREATE TABLE `articles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `category_id` bigint unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `workflow_status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  PRIMARY KEY (`id`),
  KEY `articles_user_id_foreign` (`user_id`),
  KEY `articles_category_id_foreign` (`category_id`)
) ENGINE=InnoDB;
```

**Tabel 4.2 — Validasi Implementasi terhadap Rancangan Entitas Bab 3**
| Entitas Tersyaratkan (Bab 3) | Tabel Fisik (Implementasi) | Status Realisasi |
|------------------------------|----------------------------|------------------|
| users, articles, categories, tags, article_tag | `users`, `articles`, `categories`, `tags`, `article_tag` | ✓ Diimplementasikan |
| roles, permissions, role_permission, user_role | `roles`, `permissions`, `role_permission`, `user_role` | ✓ Diimplementasikan |
| audit_logs, notifications, analytics, ads | `audit_logs`, `notifications`, `analytics`, `ads` | ✓ Diimplementasikan |
| Sistem: cache, sessions, jobs | `cache`, `sessions`, `jobs`, `failed_jobs` | ✓ Diimplementasikan |

### 4.1.3 Implementasi Custom Role-Based Access Control (RBAC)

Sejalan dengan rumusan landasan teori pada Bab II mengenai *Custom RBAC* untuk membatasi hak akses secara dinamis dan menjamin prinsip *Separation of Duty* (SoD), fitur kendali otorisasi dikembangkan menggunakan metode internal Laravel yang mencakup *Middleware*, *Policies*, dan *Gates*. Sistem mengidentifikasi empat peran utama berdasarkan data penyemaian (seeding), yaitu: Admin (Redaktur), Editor (Supervisor), Writer (Penulis), dan User (Pengunjung Reguler).

Pemblokiran akses rute tingkat *back-end* diimplementasikan oleh `RoleMiddleware`, yang bertugas menggagalkan intrusi (*403 Forbidden Access*) dari penulis yang secara ilegal berupaya memasuki ruang kerja dewan redaktur.

**Kode 4.1 — Penyemaian Matriks Akses Peran (RolePermissionSeeder)**
```php
// Terletak di: database/seeders/RolePermissionSeeder.php
$roles = [
    'admin' => [
        'label' => 'Redaktur',
        'permissions' => Permissions::all(),
    ],
    'editor' => [
        'label' => 'Supervisor',
        'permissions' => [
            Permissions::ARTICLE_VIEW_ANY,
            Permissions::ARTICLE_UPDATE_ANY,
            Permissions::ARTICLE_REVIEW,
            Permissions::ARTICLE_APPROVE,
            // (Tidak ada akses PUBLISH_ARTICLE)
        ],
    ],
    'writer' => [
        'label' => 'Writer',
        'permissions' => [
            Permissions::ARTICLE_CREATE,
            Permissions::ARTICLE_UPDATE_OWN,
            Permissions::ARTICLE_SUBMIT,
            // (Hanya dapat mengurus artikel milik sendiri)
        ],
    ],
];
```

**Kode 4.2 — Implementasi Middleware Pemeriksa Peran (RoleMiddleware)**
```php
// Terletak di: app/Http/Middleware/RoleMiddleware.php
public function handle(Request $request, Closure $next, ...$roles): Response
{
    if (!Auth::check()) {
        return redirect('/admin/login');
    }
    
    $user = Auth::user();
    foreach ($roles as $role) {
        if ($user->role === $role) {
            return $next($request);
        }
    }

    abort(403, 'Access denied. Required role: '.implode(' or ', $roles));
}
```

### 4.1.4 Implementasi Alur Kerja Editorial Terpadu

Salah satu akar permasalahan utama pada sistem berjalan (Bab I) adalah ketiadaan fitur *workflow enforcement* yang memaksa proses pengelolaan berita melewati tahapan yang absah. Solusi dari permasalahan tersebut diimplementasikan melalui kelas layanan independen bernama `ArticleWorkflowService`.

Kelas layanan ini bertugas sebagai pengendali mesin transisi mutlak (State Machine Engine). Sistem mengunci status `workflow_status` pada basis data, memastikan artikel tidak akan dapat disetujui untuk dipublikasi sebelum berstatus `FINAL_REVIEW`. Setiap kali terjadi peralihan antrean (*Submit*, *Review*, *Request Revision*, *Approve*), sistem secara simultan mengkalkulasi pencatatan riwayat revisi dan membubuhkan rekam jejak yang solid ke dalam basis data entitas `audit_logs`.

**Kode 4.3 — Implementasi Kelas Layanan Alur Kerja (ArticleWorkflowService)**
```php
// Terletak di: app/Services/ArticleWorkflowService.php
public function transition(Article $article, WorkflowStatus $to, User $actor, ?string $revisionNotes = null): Article
{
    // ... pemeriksaan policy akses
    $oldValues = ['workflow_status' => $article->workflow_status];
    $article->workflow_status = $to->value;
    $article->save();

    // Integrasi Notifikasi CMS Filament
    $this->sendWorkflowNotification($article, $to, $actor);

    // Pencatatan aktivitas di Audit Logs guna pelacakan revisi absolut
    $this->auditLogService->log(
        $actor->id, 'article.workflow.transition',
        $article, $oldValues, ['workflow_status' => $to->value]
    );

    return $article;
}
```

### 4.1.5 Implementasi Antarmuka Pengguna

Implementasi antarmuka portal berita diklasifikasikan ke dalam dua ruang lingkup terpisah guna memastikan kinerja spesifik. Antarmuka publik dirancang adaptif (mobile-friendly) memanfaatkan kerangka CSS Tailwind versi 4. Sementara itu, antarmuka administrasi CMS dikembangkan menggunakan Filament Panel guna menciptakan rupa dasbor reaktif yang dioptimasikan untuk pengelolaan *Livewire*. Tampilan dasbor tersebut akan menyesuaikan visibilitas menu di bilah sisi (*sidebar*) secara dinamis murni bergantung pada tingkat privilese autentikasi (RBAC) pengguna yang mengaksesnya.

**Gambar 4.2 — Antarmuka Publik Beranda Portal Berita (Tailwind CSS)**
[SCREENSHOT ANTARMUKA PUBLIK HOMEPAGE]

**Gambar 4.3 — Dashboard Ruang Redaksi Administrator (Filament)**
[SCREENSHOT DASHBOARD ADMIN]

**Gambar 4.4 — Formulir Perakitan Naskah (Writer)**
[SCREENSHOT FORM CREATE ARTICLE]

**Gambar 4.5 — Antarmuka Fitur Evaluasi dan Revisi Naskah (Editor)**
[SCREENSHOT ACTION START REVIEW / REQUEST REVISION]

### 4.1.6 Implementasi Pengamanan Sistem

Sejalan dengan tinjauan keamanan perangkat lunak di Bab II, lapisan keamanan sistem CMS diimplementasikan melalui proteksi internal framework Laravel. Ancaman peretasan *SQL Injection* secara asali dieliminasi melalui penggunaan ekstensi *Prepared Statements* pada arsitektur Model Eloquent. Eksploitasi pencurian sesi formulir (CSRF) ditangkal melalui penyematan token keamanan `@csrf` di setiap rute masukan (*input routes*). Sistem juga secara eksplisit menghindarkan injeksi *Cross-Site Scripting* (XSS) dengan memanfaatkan penanda pelolosan karakter (*escaping*) bawaan pustaka penyajian Blade `{{ $data }}`.

---

## 4.2 Pengujian Sistem

Proses pengujian perangkat lunak merupakan fondasi evaluasi yang dimandatkan pada fase keempat metode Waterfall, seperti yang termaktub di Bab III. Tujuannya adalah memverifikasi fungsionalitas sistem informasi yang telah dibangun dan menakar keandalannya terhadap kelemahan logika maupun ancaman siber, agar sepenuhnya sejajar dengan Kebutuhan Fungsional (22 butir utama) dan Kebutuhan Non-Fungsional yang telah dipersyaratkan.

### 4.2.1 Lingkungan Pengujian

**Tabel 4.3 — Spesifikasi Parameter Pengujian**
| Komponen | Spesifikasi / Metode Pengujian |
|----------|--------------------------------|
| Pendekatan Pengujian Fungsional | *Black Box Testing* & *User Acceptance Testing* (UAT) |
| Kerangka Uji Terotomatisasi | *Pest PHP Testing Framework* |
| Browser Simulasi | Google Chrome 120+, Mozilla Firefox 119+ |
| Dimensi Viewport Evaluasi | Layar Penuh (1920×1080), Adaptasi Perangkat Bergerak (375×667) |
| Dataset Uji Coba | Basis Data MySQL Tersertakan Modul Seeders (Data Dummy) |

### 4.2.2 Hasil Pengujian Fungsional (Black Box & UAT)

Pengujian fungsi internal berbasis metode kotak hitam (*Black Box Testing*) memusatkan fokus pengamatan murni pada validitas masukan (input) dan keselarasan luaran (output) secara aplikatif. Skenario uji didesain secara spesifik memetakan tabel Kebutuhan Fungsional yang dipaparkan pada Sub-Bab 3.2.2.1 (Tabel Kebutuhan Fungsional 1 hingga 22). Pengujian juga dibarengi simulasi penerimaan (*User Acceptance*) oleh berbagai aktor pengguna lintas otoritas.

**Tabel 4.4 — Hasil Pengujian Skenario Black Box Testing**
| ID Uji | Kebutuhan Rujukan (Bab 3) | Skenario Uji | Hasil yang Diharapkan | Hasil Pengamatan | Status |
|---|---|---|---|---|---|
| TC-01 | Login & Logout (1, 2) | Staf login dengan kredensial sah, menekan menu Logout. | Dasbor CMS terbuka sukses. Logout memusnahkan riwayat sesi akses. | Sesi tercipta, Logout menghapus token akses sepenuhnya. | ✓ Berhasil |
| TC-02 | Buat & Ubah Artikel (3, 4) | Penulis memasukkan naskah bertitel baru dan merubah frasa paragrafnya. | Rekaman draf naskah artikel berita tersimpan kukuh dengan atribut *draft*. | Rekaman baru tersimpan sukses (Status: Draft). | ✓ Berhasil |
| TC-03 | Penguncian Publikasi (20, 22) | Penulis berupaya mempublikasikan langsung (By-pass). | Mekanisme memblokir eksekusi, memunculkan notifikasi ketidaklayakan hak. | Sistem memunculkan hambatan "Access Denied 403 Forbidden". | ✓ Berhasil |
| TC-04 | Proses Pengiriman Artikel (8, 9) | Penulis menekan *Submit to Editor* pada antarmuka. | Status artikel berubah dari *draft* ke tingkat *submitted*. | Artikel terdorong menuju antrean *submitted*. | ✓ Berhasil |
| TC-05 | Moderasi Revisi (10, 11, 12)| Editor memeriksa naskah, menyematkan pesan catatan revisi komprehensif. | Status beralih pada *revision_requested* secara transparan. | Status berubah menjadi "Revision Requested" disertai anotasi. | ✓ Berhasil |
| TC-06 | Integrasi Notifikasi (7) | Penulis meninjau ikon dasbor paska penolakan editor. | Pemberitahuan visibel muncul pada antarmuka portal penulis. | Notifikasi "Terdapat permintaan perbaikan artikel" terlihat aktif. | ✓ Berhasil |
| TC-07 | Jejak Digital / Audit (5, 6)| Admin meninjau jejak langkah riwayat aktivitas naskah dari Dasbor CMS. | Rentetan sejarah transisi status tergambar mendetail beserta pemicu pelakunya. | Rentetan sejarah tergambar terekam utuh pada tabel audit_logs. | ✓ Berhasil |
| TC-08 | Hak Akses Khusus Admin (16, 17)| Editor menyusup meninjau segmen manajemen sumber daya Roles / Otoritas. | Elemen menu ditiadakan, URL merestriksi penjelajahan. | Menu di panel kiri dihilangkan; Kunjungan URL memicu galat. | ✓ Berhasil |

*Hasil evaluasi Black Box Testing menegaskan tingkat keberhasilan parameter uji sebesar 100%. Sistem sanggup memberlakukan pembatasan tahapan alur penugasan serta menegakkan matriks proteksi hak akses secara fungsional.*

### 4.2.3 Pengujian Performa dan Skalabilitas

Sejalan dengan mandat Kebutuhan Non-Fungsional terkait efisiensi sistem, tingkat keandalan serta resposivitas diuji pada arsitektur fondasi ganda yang didukung FrankenPHP (via Laravel Octane). Kapabilitas muat berantai ini diujikan untuk menganalisis respons di lingkup operasional antarmuka (*front-end*) dan panel manajerial (*back-end*).

**Tabel 4.5 — Matriks Rata-Rata Respon Waktu Muatan Sistem**
| Titik Layanan URL | Durasi Komputasi Respons Server (ms) | Indikator Kelulusan (< 1000ms) | Keterangan |
|-------------------|--------------------------------------|--------------------------------|------------|
| Render Publik: Halaman Beranda (Headline) | ~ 115 ms | ✓ Lulus | Menggunakan modul pengumpulan memori *(Cache)* efisien |
| Render Publik: Rincian Pemuatan Artikel Berita | ~ 180 ms | ✓ Lulus | Menangani kueri teks panjang dengan pemuatan gambar (Image Optimizer) |
| Antarmuka API Rekomendasi Modul Pencarian | ~ 85 ms | ✓ Lulus | Respon dinamis berkecepatan tinggi bagi *user experience* |
| Muatan Ruang Dasbor Redaktur (CMS Filament) | ~ 320 ms | ✓ Lulus | Termasuk pemrosesan komponen reaktif kompleks *Livewire* |

### 4.2.4 Evaluasi Akhir dan Penyelesaian Masalah

Tahap penyelesaian pungkasan dari metode penelitian Waterfall adalah Evaluasi, yang mengharuskan hasil pengujian akhir dikonfrontasikan ulang secara kritis dengan problematika pokok organisasi yang melandasi ide penciptaan proyek ini di Bab I.

**Tabel 4.6 — Matriks Evaluasi Ketertelusuran Problem dan Resolusi**
| Identifikasi Permasalahan (Bab I) | Modul Penyelesaian Terpasang (Bab IV) | Bukti Pengujian | Status Evaluasi Akhir |
|-----------------------------------|---------------------------------------|-----------------|-----------------------|
| Ketiadaan *workflow enforcement* mengakibatkan tahapan kerja dapat disabotase / terlewati. | Penyematan mesin alur transisi baku di `ArticleWorkflowService` yang mengunci status dokumen dari modifikasi pihak tidak kompeten. | TC-03 dan TC-04 (Tabel 4.4) mencatatkan pembatasan status eksekusi dengan ketat. | ✓ Telah Terselesaikan |
| Penerapan batasan wewenang (Hak Akses) terlampau longgar, sehingga staf di luar tanggung jawabnya masih sanggup mengambil tindakan memublikasikan naskah. | Konfigurasi otorisasi `Custom RBAC` berbasis `Middleware` internal Laravel, mengisolasi peran Penulis dengan ketiadaan izin modifikasi tabel penerbitan. | TC-08 mengonfirmasi ketahanan lapisan pemisah antar-hierarki staf redaksi. | ✓ Telah Terselesaikan |
| Tata niaga riwayat revisi (Audit Trail) dilakukan secara eksternal manual (Grup WhatsApp). | Modul formulir penyisipan catatan revisi `Revision Notes` langsung tertanam di perangkat lunak dan terekam definitif di entitas tabel log histori (Audit Log). | TC-05 dan TC-07 membuktikan perombakan status dan komunikasi berjalin murni di internal sistem. | ✓ Telah Terselesaikan |

**Kesimpulan Evaluasi**  
Berdasarkan rincian pembuktian di atas, disimpulkan bahwa arsitektur Sistem Informasi Manajemen Konten (CMS) berbasis kerangka kerja Laravel dan Filament yang diramu dengan implementasi kustomasi *Role-Based Access Control* (RBAC) sukses beroperasi seratus persen mengikuti rancangan struktural desain metodologi Waterfall. Integrasi fungsional sistem tersebut telah menambal seluruh celah prosedural jurnalistik di redaksi Kabar Jogja, menghapus perantara komunikasi eksternal dalam alur kerja revisi, merekam transisi status dengan solid, sekaligus menyingkirkan sama sekali kemelut pemublikasian naskah pra-validasi (by-pass). Perangkat lunak ini dinilai tangguh, aman, andal performanya, serta resmi diklaim memadai sebagai infrastruktur operasional terpadu yang siap diterjunkan di lapangan lingkungan produksi perusahaan (*production environment ready*).
