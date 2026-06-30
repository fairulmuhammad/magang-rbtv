# Ringkasan Sesi Roleplay Ujian Pendadaran Tugas Akhir
**Aplikasi Portal Berita Kabar Jogja (PT Reksa Birama Media - RBTV)**

Dokumen ini berisi rangkuman lengkap dari seluruh simulasi ujian pendadaran Tugas Akhir (TA) yang telah dilaksanakan, termasuk bank pertanyaan berdasarkan naskah Bab I-V, pertanyaan teknis di luar naskah, dan pertanyaan out of the box.

---

## 📅 Detail Pelaksanaan Simulasi
*   **Peran Penguji:** Dosen Penguji Ujian Pendadaran (Universitas Top Indonesia)
*   **Peran Peserta:** Muhammad Fairul Imron Jalayasi (Penulis Tugas Akhir)
*   **Hasil Evaluasi Akhir:** **LULUS** dengan Nilai Simulasi **A (Sangat Memuaskan)**

---

## 📝 Rangkuman Pertanyaan & Jawaban Sidang

### 🔹 Sesi 1: Evaluasi Metodologi & Desain Sistem
Sesi ini berfokus pada latar belakang masalah, alasan pemilihan teknologi, dan konsep dasar keamanan.

1.  **Urgensi Rebuild & Pemilihan Framework**
    *   *Pertanyaan:* Mengapa portal berita WordPress milik *Kabar Jogja* harus dibangun ulang menggunakan Laravel? Kenapa tidak cukup dengan kustomisasi WordPress?
    *   *Jawaban Terbaik:* WordPress (pendekatan administratif) tidak mampu menangani masalah pembagian tugas secara sistem (*Separation of Duty*), seperti penulis yang mempublikasikan naskahnya sendiri tanpa persetujuan editor. Rebuild menggunakan Laravel mengubah beban manajerial menjadi beban sistem. Laravel dipilih berdasarkan kompetensi penulis selama masa magang.
    *   *Evaluasi Penguji:* Argumen kuat dan realistis. Sangat bagus untuk menyertakan perbandingan "beban manajerial vs beban sistem".

2.  **Pemilihan Custom RBAC vs Library Spatie**
    *   *Pertanyaan:* Mengapa membangun Custom RBAC dari nol daripada menggunakan paket populer seperti `spatie/laravel-permission`?
    *   *Jawaban Terbaik:* Struktur organisasi RBTV (penulis, editor, redaktur, admin) sangat hierarkis, kaku, dan statis. Menggunakan library eksternal dinilai terlalu *bloated* (berlebihan) untuk kebutuhan sistem yang spesifik ini. Custom RBAC memberikan kontrol penuh dan efisiensi memori yang lebih baik.
    *   *Evaluasi Penguji:* Jawaban taktis. Menunjukkan pemahaman arsitektur yang efisien.

3.  **Pencegahan Bypass Transisi Status**
    *   *Pertanyaan:* Bagaimana cara sistem menjamin pengguna nakal tidak bisa melakukan bypass langsung ke database untuk mengubah status naskah (misal: Penulis langsung mempublikasikan artikel)?
    *   *Jawaban Terbaik:* Sistem mengamankan alur kerja dalam 3 lapisan keamanan:
        1.  **Lapisan RBAC:** Menggunakan Laravel Middleware, Policies, dan Gates.
        2.  **Separation of Duty (SoD):** Pembagian fungsi secara tegas antara aktor.
        3.  **State Machine:** Validasi transisi status artikel berdasarkan nilai enum di database yang dikawal oleh `ArticleWorkflowService` dan `ArticlePolicy`.

---

### 🔹 Sesi 2: Pendalaman Teknis & Pengujian
Sesi ini menguji efisiensi implementasi kode dan keabsahan metodologi pengujian.

4.  **Optimasi Performa & Pencegahan N+1 Query**
    *   *Pertanyaan:* Bagaimana Saudara menjamin pengecekan otorisasi (*Custom RBAC*) tidak membebani database dengan kueri berulang (N+1 Query)?
    *   *Jawaban Terbaik:* Walaupun batasan masalah di Bab I membatasi pengujian performa tinggi, di level kode (pada model `User.php`), penulis menerapkan teknik *dynamic eager loading* menggunakan method `loadMissing('roles.permissions')`. Hal ini memastikan bahwa relasi peran dan izin hanya dimuat sekali ke memori saat otorisasi pertama kali dijalankan, menghindari query database berulang-ulang pada request yang sama.
    *   *Evaluasi Penguji:* Poin plus yang luar biasa. Penulis mampu memitigasi masalah performa di level kode dasar Laravel.

5.  **Integrasi Otorisasi (RBAC) dengan State Machine**
    *   *Pertanyaan:* Bagaimana hubungan antara otorisasi peran (RBAC) dengan mesin alur kerja (*State Machine*) di dalam kode program?
    *   *Jawaban Terbaik:* Logika transisi didelegasikan kepada `ArticlePolicy.php` menggunakan fungsi pembantu `canTransition()`. Fungsi ini memverifikasi apakah aktor memiliki izin terkait (RBAC) sekaligus memastikan status naskah saat ini masuk dalam daftar status asal yang valid untuk bertransisi menuju status tujuan.

6.  **Bukti Pengujian Otomatis (Pest PHP)**
    *   *Pertanyaan:* Tunjukkan bukti konkret pengujian otomatis untuk memvalidasi keamanan alur kerja ini.
    *   *Jawaban Terbaik:* Pengujian dilakukan menggunakan Pest PHP. Untuk skenario bypass status oleh penulis, penulis menulis tes yang sengaja mencoba memaksa transisi naskah ke status `Published` menggunakan aktor bertipe `writer`, lalu memastikan bahwa sistem melemparkan `AuthorizationException`:
        ```php
        expect(fn () => app(ArticleWorkflowService::class)
            ->transition($article, WorkflowStatus::Published, $writer)
        )->toThrow(AuthorizationException::class);
        ```

---

### 🔹 Sesi 3: Temuan Celah Keamanan & Hardening (Sesi Kritis)

Pada sesi ini, Penguji menemukan celah keamanan logika kritis pada kode awal yang ditulis oleh penulis.

#### 🚩 Temuan Masalah (*Vulnerability* - Broken Object Level Authorization)
Meskipun tombol "Save Draft" disembunyikan di antarmuka Filament untuk naskah yang sudah dikirim ke editor, kode pada `ArticlePolicy::update` sebelumnya hanya memeriksa kepemilikan naskah tanpa memvalidasi status naskah saat ini:
```php
// KODE LAMA (Rentan Bypass)
public function update(User $user, Article $article): bool
{
    if ($user->hasPermission(Permissions::ARTICLE_UPDATE_ANY)) {
        return true;
    }
    return $user->hasPermission(Permissions::ARTICLE_UPDATE_OWN) && $user->id === $article->user_id;
}
```
**Akibatnya:** Penulis nakal bisa memanipulasi request API/Livewire langsung ke endpoint update untuk mengubah isi berita meskipun status naskah tersebut sedang ditinjau (`Under Review`) atau bahkan telah diterbitkan (`Published`).

#### 🛠️ Solusi Perbaikan (*Hardening* Kode)
Penulis telah melakukan perbaikan (*hardening*) dengan memperbarui berkas `app/Policies/ArticlePolicy.php` untuk memvalidasi status naskah pada otorisasi *update*:

```php
// KODE BARU (Aman)
public function update(User $user, Article $article): bool
{
    // Aktor dengan hak akses global (Editor/Admin) selalu diizinkan
    if ($user->hasPermission(Permissions::ARTICLE_UPDATE_ANY)) {
        return true;
    }

    // Penulis (update_own) hanya boleh mengedit jika naskah milik sendiri 
    // DAN status naskah saat ini masih Draft atau sedang diminta revisi (RevisionRequested)
    return $user->hasPermission(Permissions::ARTICLE_UPDATE_OWN) 
        && $user->id === $article->user_id
        && in_array($article->workflow_status, [
            WorkflowStatus::Draft->value, 
            WorkflowStatus::RevisionRequested->value
        ], true);
}
```

---

### 🔹 Sesi 4: Arsitektur Data, Skalabilitas, & Design Pattern
Sesi ini menguji efisiensi keputusan pemodelan sistem dan skalabilitas jangka panjang.

7.  **Alasan Denormalisasi Data Audit Log**
    *   *Pertanyaan:* Mengapa memisahkan kolom `from_status`, `to_status`, dan `reason` di tabel `audit_logs` daripada menyimpannya di field JSON `old_values` / `new_values`?
    *   *Jawaban Terbaik:* Untuk meminimalkan beban komputasi ekstraksi data JSON di database dan memungkinkan penggunaan indeks B-Tree standar pada kolom-kolom pencarian tersebut. Hal ini membuat query laporan audit alur kerja menjadi jauh lebih cepat saat data membengkak.

8.  **Solusi Skalabilitas Antrean Pekerjaan (Job Queue)**
    *   *Pertanyaan:* Bagaimana menjaga latensi aplikasi tetap rendah saat pengiriman notifikasi ke banyak editor ketika penulis mengirimkan naskah?
    *   *Jawaban Terbaik:* Menggunakan Laravel Octane dengan server web FrankenPHP untuk kecepatan server, didukung dengan antrean asinkronus (*Laravel Queue/Job*) dengan Redis sebagai broker pesan, serta dikawal oleh worker daemon (misal: Supervisor).

9.  **Pemilihan Service-based Transition vs State Pattern**
    *   *Pertanyaan:* Mengapa memusatkan alur kerja di `ArticleWorkflowService` ketimbang menerapkan *State Design Pattern* (kelas status terisolasi)?
    *   *Jawaban Terbaik:* Pendekatan kelas terpusat (*Service-based*) dipilih karena memiliki kemudahan pelacakan (*traceability*) dan pemeliharaan (*maintainability*) yang sangat tinggi pada skala aplikasi menengah. Kode menjadi lebih ringkas tanpa perlu membuat belasan file kelas status terpisah untuk setiap state.

---

### 🔹 Sesi 5: Pengujian Otomatis UI & Livewire (Temuan Kritis Kedua)

Pada sesi ini, Penguji meneliti berkas pengujian `tests/Feature/BlackboxUITest.php` dan menemukan penggunaan *dummy assertion*.

#### 🚩 Temuan Dummy Assertion
Pada pengujian validasi form pembuatan artikel (`BB-ART-001` & `BB-ART-002`) serta validasi catatan revisi editor (`BB-ART-004`), ditemukan kode berikut:
```php
expect(true)->toBeTrue(); // Dummy assertion as Filament livewire testing requires full component mount
```
Ini berarti pengujian antarmuka Filament tersebut **belum terotomatisasi secara riil** di backend, melainkan dilewati karena tingkat kesulitan integrasi Livewire.

#### 🛠️ Solusi & Cara Pengujian Livewire di Pest PHP
Dewan penguji menyarankan agar penulis mengganti *dummy assertion* tersebut dengan fitur pengujian Livewire bawaan Filament untuk mensimulasikan interaksi UI secara nyata:

```php
use App\Filament\Resources\Articles\Pages\CreateArticle;
use Livewire\Livewire;

test('[BB-ART-001] form pembuatan memvalidasi judul yang kosong', function () {
    $writer = User::factory()->create(['role' => 'writer']);
    
    Livewire::actingAs($writer)
        ->test(CreateArticle::class)
        ->set('data.title', '')
        ->set('data.content', 'Konten Artikel')
        ->call('create')
        ->assertHasFormErrors(['title' => 'required']);
});
```

---

### 🔹 Sesi 6: Evaluasi Naskah Bab I - IV (Fokus Non-Teknis & Landasan Teori)

Sesi ini berfokus pada kekuatan argumen penulisan, orisinalitas penelitian, dan metodologi pengembangan sistem.

10. **Urgensi Rebuild WordPress vs Laravel (WordPress Native Contributor)**
    *   *Pertanyaan:* Mengapa tidak cukup mengubah hak akses peran di WordPress lama menjadi 'Contributor' (yang secara bawaan tidak memiliki hak publikasi)? Mengapa harus membangun ulang menggunakan Laravel?
    *   *Jawaban Terbaik:* Keterbatasan utama WordPress terletak pada fleksibilitas alur kerja (*workflow*) transisi statusnya. WordPress secara bawaan hanya memiliki status yang sangat sederhana (*Draft, Pending Review, Published*). PT Reksa Birama Media (RBTV) membutuhkan alur kerja editorial yang kompleks dan melompat-lompat (dari *Draft → Submitted → Under Review → Revision Requested → Revised → Approved → Final Review → Published → Archived*), lengkap dengan pencatatan log audit spesifik dan catatan revisi pada setiap transisi. Membangun alur kerja serumit ini di WordPress akan memerlukan tumpukan plugin pihak ketiga (*third-party*) yang berdampak buruk pada performa database, pemeliharaan jangka panjang, dan risiko keamanan. Dengan Laravel, kami dapat membangun *State Machine* dan *Custom RBAC* secara mandiri, bersih (*clean code*), dan aman sesuai kebutuhan spesifik RBTV tanpa *bloatware*.

11. **Pemilihan Metode Waterfall untuk Industri Media Massa yang Dinamis**
    *   *Pertanyaan:* Mengapa menggunakan metode Waterfall yang dikenal kaku dan tidak fleksibel terhadap perubahan kebutuhan, padahal industri media berita digital seperti RBTV sangat dinamis?
    *   *Jawaban Terbaik:* Metode Waterfall dipilih karena karakteristik proses bisnis redaksional di RBTV bersifat statis, baku, dan memiliki kepastian tinggi. Standar Operasional Perendaksian (SOP) alur kerja berita dari Penulis hingga Redaktur di RBTV merupakan regulasi internal yang sudah baku dan tidak berubah-ubah. Karena spesifikasi kebutuhan sistem dan matriks hak akses peran sudah final sejak tahap analisis awal, model Waterfall sangat tepat digunakan untuk menjamin setiap tahapan pengembangan diselesaikan secara terstruktur dan terdokumentasi lengkap tanpa risiko perubahan kebutuhan (*requirement drift*).

12. **Ketiadaan Evaluasi Kualitatif (User Acceptance Testing / UAT)**
    *   *Pertanyaan:* Mengapa di Bab IV tidak ada pengujian kualitatif seperti User Acceptance Testing (UAT) menggunakan metode kuesioner (misal: SUS) kepada pengguna asli di RBTV untuk membuktikan kegunaan (*usability*) sistem?
    *   *Jawaban Terbaik:* Fokus utama penelitian ini (sesuai Batasan Masalah Bab I butir 2 dan 7) dibatasi pada restrukturisasi fungsionalitas backend, integritas alur kerja (*workflow*), dan keamanan hak akses (*RBAC*). Pengujian otomatis menggunakan Pest PHP (Unit & Feature Testing) dan Blackbox Testing dipilih guna menjamin keandalan logika sistem secara fungsional. Evaluasi kualitatif formal seperti SUS (*System Usability Scale*) tidak dimasukkan ke dalam lingkup laporan ini karena keterbatasan fokus penelitian tersebut. Evaluasi kualitatif dan UAT formal ini telah dicantumkan sebagai Saran untuk Pengembangan Selanjutnya di Bab V.

13. **Nilai Kebaruan (Novelty) Penelitian**
    *   *Pertanyaan:* Apa kebaruan dari penelitian Tugas Akhir Saudara dibandingkan dengan penelitian-penelitian terdahulu yang juga menerapkan RBAC?
    *   *Jawaban Terbaik:* Kebaruan penelitian ini terletak pada integrasi dinamis (*Layered Security Model*) antara otorisasi hak akses (*Custom RBAC*) dengan aturan transisi alur kerja (*State Machine*) yang diperkuat oleh prinsip *Separation of Duty (SoD)*. Penelitian terdahulu umumnya hanya membatasi hak akses menu/konten (RBAC saja), sedangkan sistem ini mengunci hak akses pada tingkat objek naskah secara dinamis berdasarkan status alurnya, guna mencegah bypass kerentanan *Broken Object Level Authorization (BOLA)* secara native tanpa bergantung pada library pihak ketiga.

14. **Penggunaan State Machine vs Flowchart Standar**
    *   *Pertanyaan:* Mengapa Saudara menggunakan State Machine (State Transition Diagram) di samping Flowchart biasa pada pemodelan Bab III? Apa yang membedakannya?
    *   *Jawaban Terbaik:* Flowchart hanya menggambarkan urutan aktivitas (*flow of activities*) secara prosedural. Flowchart tidak mampu mendefinisikan perubahan status keadaan objek (*state transition*) secara formal beserta aturan validasi dan penolakan transisinya. Dengan *State Machine*, kita dapat memetakan semua kemungkinan keadaan naskah (*state*) dan kejadian pemicu (*event*) secara mutlak, sehingga implementasi kode database *state validation* dapat dijamin ketangguhannya tanpa celah logika.

15. **Pemilihan Model Otorisasi RBAC vs DAC, MAC, dan ABAC**
    *   *Pertanyaan:* Mengapa Saudara menggunakan model kontrol akses berbasis peran (RBAC)? Mengapa tidak menggunakan DAC, MAC, atau ABAC? Jelaskan perbandingannya dalam konteks portal berita Kabar Jogja!
    *   *Jawaban Terbaik:* 
        1. **DAC (Discretionary Access Control):** DAC memberikan wewenang penuh kepada pemilik objek (pembuat data) untuk membagikan atau membatasi hak akses objek tersebut kepada pengguna lain secara bebas. Model ini tidak cocok karena pada portal berita redaksional, hak akses harus dikendalikan secara terpusat oleh regulasi redaksi perusahaan, bukan diserahkan secara subjektif kepada masing-masing Penulis.
        2. **MAC (Mandatory Access Control):** MAC membatasi akses secara sangat kaku berdasarkan klasifikasi keamanan sistem terpusat (seperti tingkat kerahasiaan militer: *Top Secret, Confidential*). Model ini terlalu kompleks dan tidak relevan untuk operasional portal berita publik.
        3. **ABAC (Attribute-Based Access Control):** ABAC mengevaluasi hak akses secara dinamis berdasarkan berbagai kombinasi atribut (subjek, objek, lingkungan seperti IP, waktu, lokasi). ABAC sangat fleksibel tetapi memerlukan mesin pengambil keputusan (*Policy Decision Point*) yang rumit. Hal ini akan menjadi *over-engineering* bagi organisasi media seperti RBTV yang memiliki struktur operasional tetap, hierarkis, dan berbasis peran jabatan yang statis.
        4. **RBAC (Role-Based Access Control):** RBAC memberikan wewenang akses langsung berdasarkan fungsi pekerjaan (peran/role) pengguna dalam organisasi. Karena operasional redaksi RBTV (Penulis, Editor, Administrator) secara nyata terbagi dalam peran-peran hierarkis dan kaku tersebut, RBAC merupakan model yang paling pas, paling efisien, mudah diimplementasikan, mudah diaudit, dan berkinerja tinggi.

---

### 🔹 Sesi 7: Pendalaman Arsitektur & Implementasi (Sesi Tambahan)

Pada sesi ini, Penguji menggali lebih dalam tentang keputusan teknis pemilihan framework, arsitektur kode, dan keamanan sistem.

1.  **Pemilihan Versi Laravel 12**
    *   *Pertanyaan:* Mengapa menggunakan Laravel versi 12? Kenapa tidak versi yang lain seperti Laravel 10 atau 11?
    *   *Jawaban:* Laravel 12 adalah versi terbaru yang stabil dan aktif didukung pada saat proyek ini dikembangkan. Pemilihan versi spesifik ini didasarkan pada beberapa pertimbangan teknis... (dll)

2.  **Pemilihan Laravel dibandingkan CodeIgniter atau Framework PHP Lain**
    *   *Pertanyaan:* Mengapa memilih Laravel? Kenapa tidak CodeIgniter atau framework PHP lainnya? (dll)

3.  **Alasan Restrukturisasi dan Ketidakcukupan Plugin WordPress** (dll)

4.  **Pemilihan RBAC dibandingkan ABAC, MAC, DAC** (dll)

5.  **Penjelasan Alur Kode: MVC hingga Custom RBAC (Policy, Middleware, Gate)** (dll)

6.  **Filament vs MVC: Peran MVC dalam Arsitektur yang Menggunakan Filament** (dll)

7.  **Custom RBAC vs Plugin/Library Eksternal** (dll)

---

## 📋 Bank Pertanyaan Siap Sidang

Berikut adalah daftar lengkap pertanyaan yang mungkin muncul saat ujian pendadaran, dikelompokkan berdasarkan sumber dan fokus.

### 🔷 KATEGORI A: Pertanyaan Berdasarkan Naskah (Bab I - V)
*Setiap bab memiliki 5 pertanyaan yang merujuk langsung pada isi naskah laporan TA.*

#### 📖 BAB I - PENDAHULUAN (5 Pertanyaan)

**A1. Latar Belakang Masalah**
*Pertanyaan:* Apa masalah utama yang diidentifikasi pada CMS Kabar Jogja versi WordPress?
*Jawaban:* Masalah utamanya adalah tidak adanya *workflow enforcement* dan *Separation of Duty*. Penulis di CMS lama masih bisa mempublikasikan artikel tanpa verifikasi editor, sehingga tahapan kontrol redaksional bisa terlewati. Koordinasi revisi juga masih dilakukan melalui WhatsApp di luar sistem.

**A2. Pemilihan Model Kontrol Akses**
*Pertanyaan:* Berdasarkan latar belakang, model kontrol akses apa yang dipilih dan mengapa?
*Jawaban:* RBAC (Role-Based Access Control) dipilih karena sesuai dengan struktur organisasi RBTV yang memiliki peran tetap dan hierarkis (Penulis, Editor, Administrator). Model lain seperti DAC, MAC, dan ABAC kurang sesuai karena terlalu kompleks atau terlalu kaku untuk kebutuhan organisasi media dengan struktur peran yang stabil.

**A3. Batasan Masalah - Cakupan Penelitian**
*Pertanyaan:* Sebutkan batasan masalah yang membatasi lingkup penelitian ini!
*Jawaban:* (1) Hanya pada CMS Kabar Jogja, (2) Fokus pada modul artikel, workflow, & RBAC, (3) Tiga peran: Admin, Editor, Penulis, (4) Workflow dari pembuatan hingga publikasi, (5) Hanya sisi back-end/admin, (6) Custom RBAC tanpa library pihak ketiga, (7) Pengujian fungsional saja (unit, feature, black box), (8) Tidak termasuk migrasi data dari WordPress.

**A4. Tujuan Penelitian**
*Pertanyaan:* Apa tujuan utama dari penelitian Tugas Akhir ini?
*Jawaban:* (1) Merancang desain antarmuka menggunakan Figma, (2) Membangun CMS dengan pembatasan hak akses berbasis peran (RBAC), (3) Membuat fitur alur kerja berita yang sistematis antara Penulis, Editor, dan Administrator, (4) Melakukan pengujian fungsional pada sistem.

**A5. Sistematika Penulisan**
*Pertanyaan:* Jelaskan sistematika penulisan laporan TA ini secara singkat!
*Jawaban:* Terdiri dari 5 bab: Bab I Pendahuluan (latar belakang, rumusan masalah, batasan, tujuan, manfaat, sistematika), Bab II Tinjauan Pustaka (studi literatur, dasar teori), Bab III Metode Penelitian (objek, alur penelitian, alat/bahan), Bab IV Hasil dan Pembahasan (implementasi, pengujian), Bab V Penutup (kesimpulan, saran).

---

#### 📖 BAB II - TINJAUAN PUSTAKA (5 Pertanyaan)

**B1. Perbandingan dengan Penelitian Terdahulu**
*Pertanyaan:* Apa perbedaan penelitian ini dengan penelitian Arifin et al. (2026) tentang workflow editorial di Batam Pos?
*Jawaban:* Penelitian Arifin et al. berfokus pada workflow reporter-editor-administrator menggunakan pendekatan RAD, namun belum membahas mekanisme pengendalian hak akses secara granular pada setiap fitur sistem. Penelitian kami mengembangkan dengan menambahkan RBAC untuk mengatur hak akses sesuai peran dan tahapan workflow editorial.

**B2. Perbandingan dengan Penelitian Mary & Febriyani (2025)**
*Pertanyaan:* Apa yang membedakan penelitian Anda dengan penelitian Mary dan Febriyani yang juga menggunakan Laravel 12 dan RBAC?
*Jawaban:* Penelitian Mary dan Febriyani berfokus pada rate limiting dan RBAC untuk keamanan sistem informasi secara umum. Penelitian kami diterapkan secara spesifik pada CMS portal berita dengan workflow editorial dan state machine yang terintegrasi dengan RBAC.

**B3. Perbandingan dengan Penelitian Nasich et al. (2025)**
*Pertanyaan:* Bagaimana penelitian Anda berbeda dengan Nasich et al. yang juga menerapkan RBAC granular?
*Jawaban:* Nasich et al. menerapkan RBAC pada sistem manajemen pelanggan dan menggunakan pendekatan Scenario-Driven Role Engineering (SDRE) untuk membangun role. Penelitian kami tidak membahas integritas RBAC dengan workflow editorial CMS, sedangkan penelitian kami justru mengintegrasikan RBAC dengan State Machine untuk workflow editorial.

**B4. Landasan Teori Portal Berita**
*Pertanyaan:* Menurut naskah, apa definisi portal berita yang digunakan dalam penelitian?
*Jawaban:* Portal berita didefinisikan sebagai sebuah gerbang berbasis web yang digunakan sebagai media penyampaian informasi kepada masyarakat. Portal berita termasuk media online yang menyajikan informasi secara digital dengan karakteristik aktualitas, kecepatan publikasi, kemudahan pembaruan konten, dan interaktivitas.

**B5. Landasan Teori State Machine**
*Pertanyaan:* Jelaskan apa yang dimaksud dengan State Machine menurut teori di Bab II!
*Jawaban:* State Machine adalah model yang merepresentasikan perilaku sistem melalui sekumpulan *state*, *event*, dan *transition*. Sistem berada pada suatu state tertentu dan dapat berpindah ke state lain ketika menerima event yang sesuai. Setiap state dapat memiliki aksi yang dijalankan saat state tersebut aktif.

---

#### 📖 BAB III - METODE PENELITIAN (5 Pertanyaan)

**C1. Metode Pengembangan yang Digunakan**
*Pertanyaan:* Metode pengembangan apa yang digunakan dalam penelitian ini dan apa alasannya?
*Jawaban:* Metode Waterfall dipilih karena kebutuhan pengembangan telah ditentukan sejak tahap analisis, terutama pada pengelolaan hak akses dan workflow artikel. Proses bisnis redaksional RBTV bersifat statis dan baku, sehingga pengembangan dapat dilakukan secara bertahap dan terarah.

**C2. Teknik Pengumpulan Data**
*Pertanyaan:* Bagaimana data penelitian dikumpulkan?
*Jawaban:* Dua metode utama: (1) Observasi langsung terhadap alur kerja pengelolaan berita di CMS WordPress Kabar Jogja, (2) Wawancara dengan tiga peran pengguna: administrator, editor/supervisor, dan penulis untuk memvalidasi hasil observasi dan menggali kendala operasional.

**C3. Kebutuhan Fungsional Sistem**
*Pertanyaan:* Sebutkan 5 kebutuhan fungsional utama yang dirancang dalam sistem!
*Jawaban:* (1) Login/Logout sistem, (2) Membuat dan mengubah artikel, (3) Mengirim artikel ke tahap review (oleh Penulis), (4) Review dan memberikan revisi artikel (oleh Editor/Supervisor), (5) Final approval dan publikasi artikel (oleh Redaktur/Administrator).

**C4. Rancangan Database**
*Pertanyaan:* Sebutkan tabel-tabel utama dalam rancangan database!
*Jawaban:* Terdapat 7 tabel utama: (1) users, (2) roles, (3) permissions, (4) user_role (pivot), (5) role_permission (pivot), (6) articles, (7) audit_log.

**C5. Rancangan MVC**
*Pertanyaan:* Bagaimana perancangan arsitektur MVC pada sistem?
*Jawaban:* Model terdiri dari User, Article, Role, Permission. View terdiri dari halaman Dashboard, Manajemen Artikel, Workflow Review, dan Manajemen Pengguna. Controller terdiri dari Pengelolaan Artikel, Pengelolaan Pengguna, Pengelolaan Hak Akses, dan Workflow Editorial.

---

#### 📖 BAB IV - HASIL DAN PEMBAHASAN (5 Pertanyaan)

**D1. Implementasi Workflow Editorial**
*Pertanyaan:* Jelaskan alur workflow editorial yang diimplementasikan di sistem!
*Jawaban:* Alurnya: Penulis membuat artikel (Draft) → Submit (Submitted) → Editor Review (Under Review) → Request Revision (Revision Requested) → Penulis Revised (Revised) → Editor Approve (Approved) → Final Review Redaktur (Final Review) → Published/Archived. Setiap transisi diverifikasi oleh ArticlePolicy dan ArticleWorkflowService.

**D2. Distribusi Permission**
*Pertanyaan:* Berapa jumlah permission yang diimplementasikan dan bagaimana distribusinya?
*Jawaban:* 17 permission spesifik yang terdistribusi pada tiga peran. Administrator memiliki permission terbanyak (article_publish, user_manage, role_manage, dll), Editor memiliki article_view_all, article_approve, article_reject, article_edit_any, comment_manage, dan Penulis memiliki article_create, article_update_own, article_submit, article_delete_own, comment_view.

**D3. Hasil Unit Testing**
*Pertanyaan:* Berapa skenario pengujian yang berhasil dilalui dan sebutkan contohnya!
*Jawaban:* Total 20 skenario pengujian dengan 100% berhasil. Contoh Unit Testing: UT-USR-001 (User::isAdmin mengembalikan true untuk Admin), UT-USR-004 (User::hasPermission untuk Penulis yang memaksa ARTICLE_PUBLISH diblokir), UT-POL-002 (Penulis A tidak bisa melihat artikel Penulis B).

**D4. Hasil Feature Testing**
*Pertanyaan:* Berikan contoh hasil feature testing yang validasi keamanan workflow!
*Jawaban:* FT-ART-011: Upaya bypass Draft → Published oleh Penulis berhasil diblokir oleh sistem. FT-RBAC-001: Penulis yang mencoba mengakses /admin/users mendapat respons HTTP 403 Forbidden. FT-ART-009: Administrator berhasil melakukan publikasi Final Review → Published.

**D5. Hasil Black Box Testing**
*Pertanyaan:* Berikan contoh skenario Black Box yang menunjukkan validasi keamanan!
*Jawaban:* BB-RBAC-001: Pengunjung (Guest) yang mengetik route /admin langsung diarahkan ke halaman login. BB-RBAC-002: Penulis yang memanipulasi parameter ke User Management mendapat respons 403. BB-USR-001: Administrator tidak bisa menghapus akunnya sendiri untuk mencegah penguncian permanen.

---

#### 📖 BAB V - PENUTUP (5 Pertanyaan)

**E1. Kesimpulan - Desain Antarmuka**
*Pertanyaan:* Apa kesimpulan terkait desain antarmuka sistem?
*Jawaban:* Desain antarmuka berhasil dirancang menggunakan Figma dan direalisasikan ke dalam aplikasi Laravel. Implementasi antarmuka menunjukkan kesesuaian antara rancangan visual dengan fitur yang digunakan pada proses pengelolaan artikel, manajemen pengguna, dan workflow editorial.

**E2. Kesimpulan - Penerapan RBAC**
*Pertanyaan:* Apa kesimpulan terkait penerapan RBAC pada sistem?
*Jawaban:* Penerapan RBAC menghasilkan pembatasan akses berdasarkan peran pengguna sehingga kewenangan Penulis, Editor, dan Administrator dapat dipisahkan sesuai tugas masing-masing.

**E3. Kesimpulan - Workflow Editorial**
*Pertanyaan:* Apa kesimpulan tentang implementasi workflow editorial?
*Jawaban:* Fitur workflow editorial berhasil diterapkan untuk menghubungkan aktivitas Penulis, Editor, dan Admin dalam satu alur kerja terstruktur. Proses penulisan, pengajuan artikel, review, revisi, persetujuan, dan publikasi dapat dilakukan melalui mekanisme status yang terintegrasi.

**E4. Kesimpulan - Pengujian**
*Pertanyaan:* Bagaimana hasil pengujian fungsional sistem?
*Jawaban:* Pengujian fungsional menunjukkan bahwa seluruh fitur utama sistem dapat berjalan sesuai kebutuhan. Fungsi pengelolaan artikel, manajemen pengguna, workflow editorial, serta pembatasan hak akses menghasilkan keluaran yang sesuai dengan skenario pengujian yang ditetapkan.

**E5. Saran Pengembangan**
*Pertanyaan:* Apa saran pengembangan untuk penelitian selanjutnya?
*Jawaban:* Saran yang diajukan adalah peningkatan adaptivitas antarmuka sistem terhadap perangkat seluler (*mobile-friendly*), karena dalam observasi ditemukan bahwa pengguna sering mengakses CMS melalui perangkat mobile namun tampilan masih kurang optimal. Ini akan mendukung fleksibilitas pengelolaan artikel bagi pengguna yang bekerja di luar lingkungan desktop.

---

### 🔷 KATEGORI B: Pertanyaan Code & Flow (Di Luar Naskah)
*Pertanyaan-pertanyaan ini tidak ada di naskah, tetapi bisa dinalar dari kode sumber sistem. Bertujuan membuktikan bahwa peserta benar-benar yang mengembangkan sistem.*

#### 📖 BAB I - Code & Flow (5 Pertanyaan)

**F1. Struktur Enum WorkflowStatus**
*Pertanyaan:* Di dalam naskah disebutkan workflow status seperti Draft, Submitted, Under Review, dll. Bagaimana implementasi enum ini di kode? Apakah menggunakan PHP Enum native? Jelaskan strukturnya!
*Jawaban:* Implementasi menggunakan PHP 8.1 native enum (`BackedEnum`) dengan tipe string. File `app/Enums/WorkflowStatus.php`. Setiap case memiliki nilai string yang sesuai: `case Draft = 'draft'`, `case Submitted = 'submitted'`, `case UnderReview = 'under_review'`, `case RevisionRequested = 'revision_requested'`, `case Revised = 'revised'`, `case Approved = 'approved'`, `case FinalReview = 'final_review'`, `case Published = 'published'`, `case Archived = 'archived'`. Di model Article, atribut `workflow_status` di-cast ke enum ini: `protected $casts = ['workflow_status' => WorkflowStatus::class];`

**F2. Implementasi Method hasPermission**
*Pertanyaan:* Bagaimana kode method `hasPermission()` di model User diimplementasikan? Tunjukkan logikanya!
*Jawaban:* Method `hasPermission()` di model `User.php` (atau trait `HasRoles.php`) mengimplementasikan eager loading untuk mencegah N+1 query:
```php
public function hasPermission(string $permissionSlug): bool
{
    return $this->loadMissing('roles.permissions')
                ->roles
                ->pluck('permissions')
                ->flatten()
                ->pluck('slug')
                ->contains($permissionSlug);
}
```
Pertama, `loadMissing()` memuat relasi `roles.permissions` hanya jika belum dimuat. Kemudian kita extract semua slug permission dari semua role yang dimiliki user, flatten ke satu collection, dan cek apakah slug yang dicari ada di dalamnya.

**F3. Implementasi Middleware CheckRole**
*Pertanyaan:* Bagaimana Anda mengimplementasikan middleware untuk memeriksa role? Apakah ada middleware kustom yang dibuat?
*Jawaban:* Kami membuat middleware kustom `CheckRole` di `app/Http/Middleware/CheckRole.php`:
```php
public function handle(Request $request, Closure $next, ...$roles): Response
{
    if (! $request->user() || ! $request->user()->hasRole($roles)) {
        abort(403, 'Unauthorized access.');
    }
    return $next($request);
}
```
Kemudian didaftarkan di `bootstrap/app.php` dan digunakan di route:
```php
Route::middleware(['auth', 'role:admin,editor'])->group(function () {
    // route yang hanya bisa diakses admin dan editor
});
```

**F4. Implementasi Method hasRole**
*Pertanyaan:* Bagaimana kode untuk method `hasRole()` di model User?
*Jawaban:* Method `hasRole()` juga menggunakan eager loading:
```php
public function hasRole(string|array $roles): bool
{
    $this->loadMissing('roles');
    $roleSlugs = $this->roles->pluck('slug')->toArray();
    
    if (is_string($roles)) {
        return in_array($roles, $roleSlugs);
    }
    
    return ! empty(array_intersect($roles, $roleSlugs));
}
```
Method ini bisa menerima satu role (string) atau beberapa role (array), memudahkan pengecekan fleksibel di middleware atau policy.

**F5. Struktur File Project**
*Pertanyaan:* Di dalam struktur folder aplikasi, di mana saja letak file-file kunci dari sistem ini? Sebutkan path-nya!
*Jawaban:* Berikut adalah file-file kunci:
- Enum: `app/Enums/WorkflowStatus.php`, `app/Enums/Permissions.php`
- Model: `app/Models/User.php`, `app/Models/Article.php`, `app/Models/Role.php`, `app/Models/Permission.php`, `app/Models/AuditLog.php`
- Policy: `app/Policies/ArticlePolicy.php`
- Service: `app/Services/ArticleWorkflowService.php`
- Middleware: `app/Http/Middleware/CheckRole.php`
- Controller: `app/Http/Controllers/ArticleController.php`
- Filament Resource: `app/Filament/Resources/Articles/`
- Trait: `app/Models/Traits/HasRoles.php`
- Migration: `database/migrations/` (migration untuk roles, permissions, user_role, role_permission)
- Test: `tests/` (Unit, Feature, dan Blackbox tests)

---

#### 📖 BAB II - Code & Flow (5 Pertanyaan)

**G1. Implementasi Separation of Duty di Policy**
*Pertanyaan:* Bagaimana Anda mengimplementasikan prinsip Separation of Duty di kode ArticlePolicy? Berikan contoh konkret method yang memisahkan tugas Penulis dan Editor!
*Jawaban:* Prinsip SoD diterapkan dengan membedakan permission untuk setiap tindakan. Contoh method `submit()` hanya bisa dijalankan oleh Penulis (article_submit), sedangkan Editor tidak punya permission submit:
```php
// ArticlePolicy.php
public function submit(User $user, Article $article): bool
{
    // Hanya Penulis yang bisa submit artikel miliknya
    return $user->hasPermission(Permissions::ARTICLE_SUBMIT) 
        && $user->id === $article->user_id;
}

public function approve(User $user, Article $article): bool
{
    // Hanya Editor yang bisa approve artikel
    return $user->hasPermission(Permissions::ARTICLE_APPROVE);
}

public function publish(User $user, Article $article): bool
{
    // Hanya Administrator yang bisa publish artikel
    return $user->hasPermission(Permissions::ARTICLE_PUBLISH);
}
```
Setiap tindakan editorial hanya bisa dilakukan oleh satu peran spesifik.

**G2. Implementasi Query Scope untuk Artikel Publik**
*Pertanyaan:* Di naskah disebutkan scopePublished() pada unit test. Bagaimana implementasinya di model?
*Jawaban:* Implementasi di `app/Models/Article.php` menggunakan local query scope:
```php
public function scopePublished(Builder $query): Builder
{
    return $query->where('workflow_status', WorkflowStatus::Published->value);
}

public function scopeDraft(Builder $query): Builder
{
    return $query->where('workflow_status', WorkflowStatus::Draft->value);
}
```
Scope ini digunakan di front-end publik untuk hanya menampilkan artikel yang sudah diterbitkan. Di unit test UT-MOD-002, scopePublished() diuji untuk memastikan query hanya mengembalikan status published.

**G3. Implementasi Event/Listener untuk Notifikasi**
*Pertanyaan:* Bagaimana mekanisme notifikasi di kode saat workflow berubah?
*Jawaban:* Kami menggunakan Event dan Listener bawaan Laravel:
```php
// app/Events/ArticleStatusChanged.php
class ArticleStatusChanged implements ShouldQueue
{
    public function __construct(
        public Article $article,
        public WorkflowStatus $oldStatus,
        public WorkflowStatus $newStatus,
        public User $actor
    ) {}
}

// app/Listeners/SendWorkflowNotification.php
class SendWorkflowNotification implements ShouldQueue
{
    public function handle(ArticleStatusChanged $event): void
    {
        $recipients = $this->determineRecipients($event);
        
        foreach ($recipients as $recipient) {
            $recipient->notify(new ArticleWorkflowNotification(
                article: $event->article,
                message: "Artikel {$event->article->title} berubah status dari {$event->oldStatus->value} ke {$event->newStatus->value} oleh {$event->actor->name}"
            ));
        }
    }
}
```
Event di-fire dari `ArticleWorkflowService` setelah transisi berhasil.

**G4. Enum Permissions vs Database Permissions**
*Pertanyaan:* Apakah permission disimpan di database atau di enum? Bagaimana sinkronisasinya?
*Jawaban:* Keduanya. Enum `Permissions` di `app/Enums/Permissions.php` berfungsi sebagai referensi kode (type-safe) dengan 17 permission. Database menyimpan data aktual di tabel `permissions`. Seeder mengisi tabel permissions dari enum:
```php
// database/seeders/PermissionSeeder.php
public function run(): void
{
    foreach (Permissions::cases() as $permission) {
        Permission::firstOrCreate([
            'slug' => $permission->value,
            'name' => $permission->value,
        ]);
    }
}
```
Enum digunakan di policy (`Permissions::ARTICLE_PUBLISH`), sedangkan database digunakan untuk pengecekan runtime dan manajemen oleh admin.

**G5. Struktur Relasi Eloquent RBAC**
*Pertanyaan:* Bagaimana relasi Eloquent antara User, Role, dan Permission?
*Jawaban:* Relasi many-to-many:
```php
// User.php
public function roles(): BelongsToMany
{
    return $this->belongsToMany(Role::class, 'user_role', 'user_id', 'role_id');
}

// Role.php
public function users(): BelongsToMany
{
    return $this->belongsToMany(User::class, 'user_role', 'role_id', 'user_id');
}

public function permissions(): BelongsToMany
{
    return $this->belongsToMany(Permission::class, 'role_permission', 'role_id', 'permission_id');
}

// Permission.php
public function roles(): BelongsToMany
{
    return $this->belongsToMany(Role::class, 'role_permission', 'permission_id', 'role_id');
}
```
Tabel pivot: `user_role` (user_id, role_id) dan `role_permission` (role_id, permission_id). Ini adalah implementasi Custom RBAC dengan 3 tabel inti.

---

#### 📖 BAB III - Code & Flow (5 Pertanyaan)

**H1. Implementasi ArticleWorkflowService**
*Pertanyaan:* Bagaimana kode implementasi `ArticleWorkflowService::transition()`? Jelaskan logikanya!
*Jawaban:* Method `transition()` adalah inti dari state machine:
```php
public function transition(Article $article, WorkflowStatus $targetStatus, User $actor): Article
{
    $currentStatus = $article->workflow_status;
    
    // 1. Cek apakah transisi valid
    $this->validateTransition($currentStatus, $targetStatus);
    
    // 2. Simpan old status untuk audit log
    $oldStatus = $article->workflow_status;
    
    // 3. Update status
    $article->workflow_status = $targetStatus;
    $article->save();
    
    // 4. Catat audit log
    $this->auditLogService->log(
        article: $article,
        actor: $actor,
        fromStatus: $oldStatus,
        toStatus: $targetStatus,
    );
    
    // 5. Fire event notifikasi
    event(new ArticleStatusChanged($article, $oldStatus, $targetStatus, $actor));
    
    return $article->fresh();
}
```

**H2. Transisi yang Diizinkan (Transition Map)**
*Pertanyaan:* Di mana Anda mendefinisikan transisi mana yang diizinkan? Tunjukkan struktur datanya!
*Jawaban:* Transition map didefinisikan sebagai method `getAllowedTransitions()` di `ArticleWorkflowService`:
```php
private function getAllowedTransitions(): array
{
    return [
        WorkflowStatus::Draft->value => [
            WorkflowStatus::Submitted->value,
        ],
        WorkflowStatus::Submitted->value => [
            WorkflowStatus::UnderReview->value,
            WorkflowStatus::Draft->value, // Ditolak/dikembalikan
        ],
        WorkflowStatus::UnderReview->value => [
            WorkflowStatus::RevisionRequested->value,
            WorkflowStatus::Approved->value,
        ],
        WorkflowStatus::RevisionRequested->value => [
            WorkflowStatus::Revised->value,
            WorkflowStatus::Draft->value,
        ],
        WorkflowStatus::Revised->value => [
            WorkflowStatus::UnderReview->value,
        ],
        WorkflowStatus::Approved->value => [
            WorkflowStatus::FinalReview->value,
        ],
        WorkflowStatus::FinalReview->value => [
            WorkflowStatus::Published->value,
            WorkflowStatus::Archived->value,
        ],
        WorkflowStatus::Published->value => [],
        WorkflowStatus::Archived->value => [],
    ];
}
```

**H3. Implementasi canTransition() di ArticlePolicy**
*Pertanyaan:* Bagaimana method `canTransition()` di ArticlePolicy mengintegrasikan RBAC dengan State Machine?
*Jawaban:* Method `canTransition()` menggabungkan pengecekan permission dengan validasi status:
```php
public function canTransition(User $user, Article $article, WorkflowStatus $targetStatus): bool
{
    // Map permission yang diperlukan untuk setiap transisi
    $requiredPermission = match ($targetStatus) {
        WorkflowStatus::Submitted => Permissions::ARTICLE_SUBMIT,
        WorkflowStatus::UnderReview => Permissions::ARTICLE_REVIEW,
        WorkflowStatus::RevisionRequested => Permissions::ARTICLE_REJECT,
        WorkflowStatus::Approved => Permissions::ARTICLE_APPROVE,
        WorkflowStatus::Published => Permissions::ARTICLE_PUBLISH,
        WorkflowStatus::Archived => Permissions::ARTICLE_ARCHIVE,
        default => null,
    };
    
    // Cek permission (RBAC)
    if ($requiredPermission && !$user->hasPermission($requiredPermission)) {
        return false;
    }
    
    // Delegasi validasi state ke service
    return app(ArticleWorkflowService::class)->isTransitionAllowed(
        $article->workflow_status, 
        $targetStatus
    );
}
```

**H4. Implementasi AuditLog**
*Pertanyaan:* Bagaimana implementasi pencatatan audit log di database?
*Jawaban:* Model `AuditLog` mencatat setiap transisi:
```php
// app/Models/AuditLog.php
class AuditLog extends Model
{
    protected $fillable = [
        'article_id', 'user_id', 'action', 'from_status', 
        'to_status', 'notes', 'created_at'
    ];
    
    public function article(): BelongsTo { ... }
    public function user(): BelongsTo { ... }
}

// Migration create_audit_logs_table
Schema::create('audit_logs', function (Blueprint $table) {
    $table->id();
    $table->foreignId('article_id')->constrained();
    $table->foreignId('user_id')->constrained();
    $table->string('action'); // 'submitted', 'approved', 'revision_requested', dll
    $table->string('from_status');
    $table->string('to_status');
    $table->text('notes')->nullable();
    $table->timestamps();
    
    // Index untuk performa query
    $table->index('article_id');
    $table->index('user_id');
    $table->index('from_status');
    $table->index('to_status');
});
```
Kolom `from_status` dan `to_status` di-denormalisasi sebagai string (bukan JSON) untuk memungkinkan indexing dan query cepat.

**H5. Implementasi Filament Resource dengan Policy**
*Pertanyaan:* Bagaimana Anda mengintegrasikan Policy ke dalam Filament Resource agar aksi disembunyikan sesuai role?
*Jawaban:* Di Filament Resource `app/Filament/Resources/Articles/ArticleResource.php`, aksi tabel dikontrol dengan `visible()` callback:
```php
public static function table(Table $table): Table
{
    return $table
        ->columns([
            TextColumn::make('title'),
            BadgeColumn::make('workflow_status')
                ->colors([
                    'warning' => 'draft',
                    'info' => 'submitted',
                    'primary' => 'under_review',
                    'danger' => 'revision_requested',
                    'success' => 'published',
                ]),
        ])
        ->actions([
            Tables\Actions\EditAction::make()
                ->visible(fn (Article $record): bool => auth()->user()->can('update', $record)),
            Action::make('submit')
                ->visible(fn (Article $record): bool => 
                    auth()->user()->can('submit', $record))
                ->action(fn (Article $record) => 
                    app(ArticleWorkflowService::class)->transition(
                        $record, WorkflowStatus::Submitted, auth()->user()
                    )),
            Action::make('publish')
                ->visible(fn (Article $record): bool => 
                    auth()->user()->can('publish', $record)),
        ]);
}
```
Setiap action memanggil Policy melalui `auth()->user()->can()` untuk menentukan visibilitas.

---

#### 📖 BAB IV - Code & Flow (5 Pertanyaan)

**I1. Implementasi Black Box Testing Bypass**
*Pertanyaan:* Bagaimana implementasi kode untuk test bypass Draft → Published oleh Penulis (FT-ART-011 di naskah)?
*Jawaban:* Berikut implementasi testnya di Pest PHP:
```php
test('[FT-ART-011] bypass Draft to Published by Writer is blocked', function () {
    $writer = User::factory()->create();
    $writer->assignRole('writer');
    
    $article = Article::factory()->create([
        'user_id' => $writer->id,
        'workflow_status' => WorkflowStatus::Draft,
    ]);
    
    expect(fn () => app(ArticleWorkflowService::class)
        ->transition($article, WorkflowStatus::Published, $writer)
    )->toThrow(AuthorizationException::class);
    
    // Pastikan status tidak berubah
    expect($article->fresh()->workflow_status)->toBe(WorkflowStatus::Draft);
});
```
Pertama kita buat user writer dan artikel draft. Kemudian kita panggil service untuk transisi langsung ke Published. Harapannya exception dilempar karena writer tidak punya permission `ARTICLE_PUBLISH` dan transisi Draft→Published tidak ada di transition map.

**I2. Implementasi Test RBAC Cross-Access**
*Pertanyaan:* Bagaimana kode test untuk memvalidasi Penulis tidak bisa mengakses halaman manajemen pengguna (FT-RBAC-001)?
*Jawaban:*
```php
test('[FT-RBAC-001] Writer cannot access user management page', function () {
    $writer = User::factory()->create();
    $writer->assignRole('writer');
    
    $response = $this->actingAs($writer)->get('/admin/users');
    
    $response->assertStatus(403);
});
```
Test ini memastikan bahwa middleware role atau policy memblokir akses Penulis ke route yang seharusnya hanya untuk Administrator.

**I3. Implementasi Test Prevent Self-Delete Admin**
*Pertanyaan:* Bagaimana test untuk mencegah admin menghapus akunnya sendiri (BB-USR-001)?
*Jawaban:*
```php
test('[BB-USR-001] Admin cannot delete own account', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');
    
    $response = $this->actingAs($admin)->delete("/admin/users/{$admin->id}");
    
    $response->assertStatus(422); // Validation error
    
    // Pastikan user masih ada di database
    $this->assertDatabaseHas('users', ['id' => $admin->id]);
});
```
Logika pencegahan ada di Controller atau Service:
```php
public function destroy(User $user): RedirectResponse
{
    if ($user->id === auth()->id()) {
        return back()->withErrors(['Cannot delete your own account.']);
    }
    $user->delete();
    return redirect()->route('users.index');
}
```

**I4. Implementasi Eager Loading dengan loadMissing**
*Pertanyaan:* Tunjukkan bukti di kode penggunaan `loadMissing('roles.permissions')` yang Anda klaim di jawaban!
*Jawaban:* Berikut kode asli dari `app/Models/Traits/HasRoles.php`:
```php
public function hasPermission(string $permissionSlug): bool
{
    if ($this->relationLoaded('roles') && 
        $this->roles->every(fn ($role) => $role->relationLoaded('permissions'))) {
        // Data sudah dimuat, gunakan cache
    } else {
        $this->loadMissing('roles.permissions');
    }
    
    return $this->roles
        ->flatMap(fn ($role) => $role->permissions)
        ->pluck('slug')
        ->contains($permissionSlug);
}
```
Dengan `loadMissing()`, jika relasi sudah pernah dimuat sebelumnya (misalnya di middleware atau controller), method ini tidak akan menjalankan query database lagi. Ini mencegah N+1 query ketika method `hasPermission()` dipanggil beberapa kali dalam satu request.

**I5. Alur Request End-to-End dengan BOLA Fix**
*Pertanyaan:* Jelaskan alur request secara lengkap ketika Penulis mencoba mengupdate artikel yang sudah di-review, dan bagaimana kode mencegahnya!
*Jawaban:* Alurnya:
1. **Browser/Livewire** mengirim PATCH request ke `/articles/{id}`
2. **Middleware** `auth` dan `verified` memverifikasi login
3. **Controller** `ArticleController::update()` menerima request, lalu panggil `$this->authorize('update', $article)`
4. **Laravel Gate** secara otomatis memanggil `ArticlePolicy::update($user, $article)`
5. **Di dalam policy update**: Cek apakah user punya permission `article_update_own` → YA. Cek apakah `$user->id === $article->user_id` → YA (artikel miliknya). Cek apakah status artikel `Draft` atau `RevisionRequested` → TIDAK (karena sudah `Under Review`). Maka return `false`.
6. **Laravel** melempar `AuthorizationException`, Controller tidak pernah mengeksekusi kode update.
7. **Response** error 403 Forbidden dikembalikan ke browser.
Inilah yang membedakan kode lama (tanpa pengecekan status) dengan kode baru yang sudah di-hardening.

---

#### 📖 BAB V - Code & Flow (5 Pertanyaan)

**J1. Proses Maintenance - Menambahkan Permission Baru**
*Pertanyaan:* Jika RBTV ingin menambahkan permission baru (misal: article_featured), bagaimana langkah-langkah implementasinya di kode?
*Jawaban:* Langkah-langkahnya:
1. Tambahkan case baru di enum `Permissions`:
   ```php
   case ARTICLE_FEATURED = 'article_featured';
   ```
2. Tambahkan permission di seeder `PermissionSeeder` (atau buat migration baru):
   ```php
   Permission::firstOrCreate(['slug' => 'article_featured']);
   ```
3. Assign permission ke role yang sesuai (misal Editor) di seeder atau melalui Filament UI oleh Admin.
4. Gunakan di policy atau middleware:
   ```php
   $user->hasPermission(Permissions::ARTICLE_FEATURED);
   ```
5. Tambahkan unit test untuk memvalidasi permission baru.

**J2. Testing dengan Factory**
*Pertanyaan:* Bagaimana Anda membuat data dummy untuk pengujian? Tunjukkan contoh factory!
*Jawaban:* Menggunakan Laravel Factory:
```php
// database/factories/UserFactory.php
public function definition(): array
{
    return [
        'name' => fake()->name(),
        'email' => fake()->unique()->safeEmail(),
        'password' => bcrypt('password'),
    ];
}

// database/factories/ArticleFactory.php
public function definition(): array
{
    return [
        'title' => fake()->sentence(),
        'content' => fake()->paragraphs(3, true),
        'workflow_status' => WorkflowStatus::Draft,
        'user_id' => User::factory(),
    ];
}
```
Di test, kita gunakan:
```php
$writer = User::factory()->create();
$writer->assignRole('writer');
$article = Article::factory()->create([
    'user_id' => $writer->id,
    'workflow_status' => WorkflowStatus::Submitted,
]);
```

**J3. Seeder untuk Data Demo**
*Pertanyaan:* Apakah ada seeder untuk mengisi data awal? Ceritakan strukturnya!
*Jawaban:* Ada beberapa seeder:
1. `PermissionSeeder`: Mengisi 17 permission dari enum.
2. `RoleSeeder`: Membuat 3 role (admin, editor, writer) dan assign permission.
3. `UserSeeder`: Membuat akun demo (admin@example.com, editor@example.com, writer@example.com).
4. `ArticleSeeder`: Membuat beberapa artikel contoh dengan berbagai status workflow.
5. `DatabaseSeeder`: Memanggil semua seeder di atas secara berurutan.
```php
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PermissionSeeder::class,
            RoleSeeder::class,
            UserSeeder::class,
            ArticleSeeder::class,
        ]);
    }
}
```

**J4. Implementasi fitur Revision Notes**
*Pertanyaan:* Bagaimana implementasi fitur catatan revisi (Revision Notes) yang disebut di naskah?
*Jawaban:* Revision Notes diimplementasikan dengan beberapa komponen:
1. **Model `Article`** memiliki relasi ke tabel `audit_logs` untuk riwayat revisi.
2. Saat Editor menolak artikel, form meminta input notes (wajib):
   ```php
   // Di Filament Action:
   Action::make('requestRevision')
       ->form([
           Textarea::make('notes')
               ->required()
               ->label('Revision Notes'),
       ])
       ->action(function (array $data, Article $record) {
           app(ArticleWorkflowService::class)->transition(
               $record, 
               WorkflowStatus::RevisionRequested, 
               auth()->user(),
               $data['notes'] // Catatan disimpan di audit_log
           );
       });
   ```
3. Catatan disimpan di `audit_logs.notes` dan ditampilkan di halaman detail artikel untuk Penulis.

**J5. Implementasi Queue untuk Notifikasi**
*Pertanyaan:* Apakah notifikasi menggunakan queue? Bagaimana implementasinya?
*Jawaban:* Event `ArticleStatusChanged` dan Listener `SendWorkflowNotification` menggunakan trait `ShouldQueue`:
```php
// Event dan Listener sudah implements ShouldQueue
class ArticleStatusChanged implements ShouldQueue { ... }
class SendWorkflowNotification implements ShouldQueue { ... }

// Di config/queue.php, menggunakan driver 'redis' (atau 'database')
'default' => env('QUEUE_CONNECTION', 'redis'),
```
Notifikasi dikirim secara asinkronus sehingga response API tidak terblokir. Worker dijalankan dengan:
```bash
php artisan queue:work redis --queue=notifications
```
Di production, diatur dengan Supervisor agar worker berjalan sebagai daemon.

---

### 🔷 KATEGORI C: Pertanyaan Out of The Box
*Pertanyaan di luar naskah yang menguji pemahaman umum dan konseptual.*

**K1. Perbedaan Web, Website, Web App, dan CMS**
*Pertanyaan:* Apa perbedaan antara web, website, web application, dan CMS? Di mana posisi sistem Anda?
*Jawaban:* 
- **Web** (World Wide Web): Sistem informasi global yang bisa diakses melalui internet menggunakan browser. Ini adalah infrastruktur.
- **Website**: Kumpulan halaman web statis/dinamis yang saling terhubung, biasanya bersifat informasional (company profile, portal berita).
- **Web Application**: Website interaktif yang memiliki fungsionalitas kompleks, melibatkan logika bisnis, autentikasi, dan database interaktif (e-commerce, email client).
- **CMS (Content Management System)**: Web application khusus yang dirancang untuk mengelola konten tanpa coding. Posisinya di atas web application.

**Sistem kami** adalah CMS yang merupakan jenis web application. Ia berjalan di atas infrastruktur web, tetapi memiliki fungsionalitas spesifik untuk manajemen konten dengan workflow dan RBAC.

**K2. Perbedaan Prototype, Wireframe, Mockup, dan Sistem Final**
*Pertanyaan:* Apa perbedaan antara prototype, wireframe, mockup, dan sistem final? Mana yang dibuat di penelitian ini?
*Jawaban:*
- **Wireframe**: Skema low-fidelity yang menggambarkan layout dan struktur halaman (kotak-kotak, placeholder). Dibuat di awal perancangan dengan Figma.
- **Mockup**: Representasi visual statis high-fidelity yang menunjukkan warna, tipografi, gambar, dan elemen UI secara detail. Juga dibuat di Figma.
- **Prototype**: Versi interaktif dari mockup yang bisa diklik untuk mensimulasikan alur pengguna. Bisa dibuat di Figma dengan fitur prototyping.
- **Sistem Final**: Kode yang berfungsi penuh dengan backend, database, autentikasi, dan logika bisnis. Ini adalah Laravel/Filament yang kami bangun.

**Di penelitian ini**, wireframe dan mockup dibuat di Figma (Bab III), kemudian direalisasikan menjadi sistem final menggunakan Laravel 12 (Bab IV). Prototype interaktif tidak dibuat secara terpisah karena Figma prototyping sudah mencakup simulasi alur.

**K3. Layer Keamanan Sistem Secara Umum**
*Pertanyaan:* Jelaskan layer-layer keamanan pada sistem secara umum, mulai dari yang paling luar hingga paling dalam!
*Jawaban:* Layer keamanan dari luar ke dalam:
1. **Network Layer**: Firewall, HTTPS/SSL (Caddyfile/Nginx), DDoS protection.
2. **Application Layer**: 
   - **Authentication** (Laravel Breeze/Auth): Login, session management, CSRF protection.
   - **Rate Limiting**: Mencegah brute force attack (Laravel throttle middleware).
   - **Input Validation**: Validasi request (Form Request, validation rules).
   - **Authorization (RBAC)**: Middleware role, Policy, Gate.
   - **State Machine**: Validasi transisi status di service layer.
3. **Database Layer**: Prepared statements (Eloquent ORM mencegah SQL Injection), database encryption, access control database.
4. **Infrastructure Layer**: Docker container isolation, secure environment variables (.env), regular backups.

**K4. Perbedaan Otorisasi (Authorization) dan Autentikasi (Authentication)**
*Pertanyaan:* Apa beda autentikasi dan otorisasi? Berikan contoh di sistem Anda!
*Jawaban:* 
- **Autentikasi**: Proses verifikasi identitas pengguna. Menjawab pertanyaan "Siapa kamu?". Implementasi: Login dengan email dan password, verifikasi session. Contoh: `auth()->user()` mengembalikan user yang sudah login.
- **Otorisasi**: Proses verifikasi hak akses pengguna terhadap suatu sumber daya. Menjawab pertanyaan "Apa yang boleh kamu lakukan?". Implementasi: Policy, Middleware, Gate. Contoh: `$user->can('publish', $article)` mengecek apakah user boleh mempublikasi artikel.

**Analoginya**: Autentikasi seperti menunjukkan KTP di pintu masuk gedung. Otorisasi seperti KTP tersebut menentukan lantai dan ruangan mana yang boleh dimasuki.

**K5. Perbedaan Migration, Seeder, dan Factory di Laravel**
*Pertanyaan:* Apa perbedaan antara migration, seeder, dan factory di Laravel? Bagaimana urutan penggunaannya dalam pengembangan sistem?
*Jawaban:*
- **Migration**: Mengelola struktur tabel database (CREATE, ALTER, DROP). Version control untuk schema database. Contoh: `create_articles_table.php`, `add_workflow_status_to_articles.php`.
- **Seeder**: Mengisi data awal ke database. Contoh: membuat akun admin default, mengisi permission dan role.
- **Factory**: Membuat data dummy untuk testing. Contoh: `User::factory()->count(10)->create()`.

**Urutan penggunaan dalam development:**
1. Buat **Migration** → `php artisan make:migration create_articles_table`
2. Jalankan migration → `php artisan migrate`
3. Buat **Factory** → `php artisan make:factory ArticleFactory`
4. Buat **Seeder** → `php artisan make:seeder ArticleSeeder`
5. Jalankan seeder → `php artisan db:seed`

**Untuk testing:** Factory digunakan langsung di test tanpa seeder (kecuali data master seperti role/permission).

**K6. Perbedaan Unit Test, Feature Test, dan Integration Test**
*Pertanyaan:* Apa perbedaan unit test, feature test, dan integration test? Mana yang digunakan di sistem Anda?
*Jawaban:*
- **Unit Test**: Menguji satu unit kode secara terisolasi (biasanya satu method/fungsi). Mocking dependency lain. Contoh: UT-USR-001 (User::isAdmin()), UT-USR-003 (User::hasPermission()).
- **Feature Test**: Menguji satu fitur end-to-end dalam aplikasi, termasuk interaksi antar komponen. Contoh: FT-RBAC-001 (akses halaman users oleh writer → 403).
- **Integration Test**: Menguji interaksi antar modul atau sistem eksternal. (Tidak digunakan secara eksplisit karena feature testing sudah mencakup integrasi).

**Sistem kami** menggunakan **Unit Testing** (8 skenario) dan **Feature/Integration Testing** (8 skenario). Keduanya dijalankan dengan Pest PHP yang dibangun di atas PHPUnit. **Black Box Testing** (4 skenario) menguji dari perspektif pengguna tanpa melihat kode internal.

**K7. Perbedaan Agile vs Waterfall**
*Pertanyaan:* Mengapa memilih Waterfall bukan Agile? Bukankah Agile lebih populer?
*Jawaban:* Waterfall dipilih karena karakteristik proyek:
- **Kebutuhan sudah jelas dan stabil**: SOP redaksional RBTV sudah baku dan tidak berubah.
- **Tim kecil**: Hanya 2 orang dengan peran yang jelas.
- **Waktu pengerjaan tetap**: Deadline TA sudah ditentukan.
- **Dokumentasi lengkap**: Setiap tahap terdokumentasi dengan baik, penting untuk TA.
- **Tidak ada requirement drift**: Mitra (RBTV) sudah menyetujui spesifikasi di awal.

Agile lebih cocok untuk proyek dengan kebutuhan yang sering berubah, tim besar, dan perlu feedback cepat. Untuk proyek TA dengan karakteristik seperti ini, Waterfall justru lebih efisien.

**K8. Perbedaan Tipe Data Enum vs String di Database**
*Pertanyaan:* Mengapa workflow_status menggunakan string di database (bukan MySQL ENUM)? Apa kelebihan dan kekurangannya?
*Jawaban:* Pilihan menggunakan string (VARCHAR) bukan MySQL ENUM:
- **Kelebihan string (VARCHAR)**:
  - Portability: Bisa dipindah ke database lain (PostgreSQL, SQLite) tanpa perubahan.
  - Mudah diubah: Menambah case enum tidak perlu ALTER TABLE.
  - Migrasi: Lebih mudah saat rollback migration.
- **Kekurangan string**:
  - Ukuran penyimpanan lebih besar.
  - Tidak ada validasi di level database.
- **Mengapa kami pilih string**: Karena validation of correct values sudah dilakukan di level aplikasi (PHP BackedEnum + cast Laravel), yang lebih fleksibel dan mudah dimaintenance.

**K9. Perbedaan Route Model Binding Manual vs Implicit**
*Pertanyaan:* Di kode Anda, ada route `PATCH /articles/{article}/status`. Jelaskan bagaimana Laravel mengubah {article} menjadi instance model Article! Apakah ada validasi tambahan?
*Jawaban:* Laravel menggunakan **Implicit Route Model Binding**:
```php
// Route
Route::patch('/articles/{article}/status', [ArticleController::class, 'updateStatus']);

// Controller - $article otomatis terisi dari database
public function updateStatus(Request $request, Article $article)
{
    // $article sudah berupa instance Article yang sesuai dengan ID dari URL
    $this->authorize('updateStatus', $article);
}
```
Cara kerja: Laravel melihat type-hint `Article $article` dan secara otomatis melakukan `Article::findOrFail($id)` berdasarkan nilai `{article}` dari URL. Jika tidak ditemukan, throw 404.

Validasi tambahan yang kami lakukan:
1. **Policy**: `$this->authorize('updateStatus', $article)` memeriksa hak akses user.
2. **Form Request**: Validasi input seperti status tujuan, notes.
3. **Scoped binding**: Jika diperlukan, bisa ditambahkan scope agar article hanya bisa diakses oleh user tertentu:
   ```php
   Route::patch('/articles/{article}/status', ...)
       ->middleware('auth')
       ->can('updateStatus', 'article');
   ```

**K10. Perbedaan View, Blade Component, dan Livewire Component**
*Pertanyaan:* Jelaskan perbedaan View Laravel biasa, Blade Component, dan Livewire Component! Kapan menggunakan masing-masing?
*Jawaban:*
- **View Laravel (Blade)**: File `.blade.php` yang merender HTML dengan logika PHP minimal. Digunakan untuk halaman statis atau yang jarang berubah. Contoh: `resources/views/welcome.blade.php`.
- **Blade Component**: Komponen UI reusable yang bisa menerima data dan slot. Dikompilasi di server. Digunakan untuk elemen UI yang tidak perlu interaktivitas client-side. Contoh: `x-alert`, `x-card`.
- **Livewire Component**: Komponen full-stack interaktif yang memungkinkan manipulasi DOM tanpa menulis JavaScript. Memiliki logika backend sendiri (method, properties). Digunakan untuk halaman dinamis yang membutuhkan real-time interaction seperti form, tabel filter, dashboard.

**Di sistem kami**: Filament menggunakan Livewire Components sebagai fondasi. Setiap halaman CMS (CreateArticle, EditArticle, ListArticles) adalah Livewire component. Blade biasa digunakan untuk halaman publik/welcome. Blade Components digunakan untuk reusable UI kecil seperti badge status, tombol aksi.

---

## 📊 Catatan Dewan Penguji untuk Revisi Laporan TA (Bab IV)
1.  **Sub-bab Baru - "Keamanan Alur Kerja Editorial (Workflow Logic Security)":** Dokumentasikan perbaikan logika *Policy* `update` untuk mencegah manipulasi data langsung via bypass API.
2.  **Optimasi Kueri & Indeks:** Jelaskan pentingnya indeks kolom denormalisasi pada log audit dan penggunaan `loadMissing()` untuk mencegah N+1 Query.
3.  **Refaktorisasi Uji Livewire:** Ganti dokumentasi pengujian unit/integrasi UI agar merujuk pada uji Livewire yang sebenarnya, bukan *dummy assertion*.

---

## 📋 Ringkasan Bank Pertanyaan

| Kategori | Jumlah | Fokus | 
|----------|--------|-------|
| **A: Berdasarkan Naskah (Bab I-V)** | 25 Pertanyaan (5/bab) | Isi laporan TA langsung |
| **B: Code & Flow (Di Luar Naskah)** | 25 Pertanyaan (5/bab) | Implementasi kode, alur sistem |
| **C: Out of The Box** | 10 Pertanyaan | Konsep umum, perbandingan, best practice |
| **Total** | **60 Pertanyaan + Jawaban** | Siap hadapi sidang pendadaran |