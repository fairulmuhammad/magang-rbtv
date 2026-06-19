# Ringkasan Sesi Roleplay Ujian Pendadaran Tugas Akhir
**Aplikasi Portal Berita Kabar Jogja (PT Reksa Birama Media - RBTV)**

Dokumen ini berisi rangkuman lengkap dari seluruh simulasi ujian pendadaran Tugas Akhir (TA) yang telah dilaksanakan. Simulasi ini dirancang menggunakan draf Laporan Tugas Akhir yang terintegrasi dengan penelusuran kode sumber nyata aplikasi berbasis Laravel 12 dan Filament.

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
    *   *Jawaban Terbaik:* Keterbatasan utama WordPress terletak pada fleksibilitas alur kerja (*workflow*) transisi statusnya. WordPress secara bawaan hanya memiliki status yang sangat sederhana (*Draft, Pending Review, Published*). PT Reksa Birama Media (RBTV) membutuhkan alur kerja editorial yang kompleks dan melompat-lompat (dari *Draft $\rightarrow$ Submitted $\rightarrow$ Under Review $\rightarrow$ Revision Requested $\rightarrow$ Revised $\rightarrow$ Approved $\rightarrow$ Final Review $\rightarrow$ Published $\rightarrow$ Archived*), lengkap dengan pencatatan log audit spesifik dan catatan revisi pada setiap transisi. Membangun alur kerja serumit ini di WordPress akan memerlukan tumpukan plugin pihak ketiga (*third-party*) yang berdampak buruk pada performa database, pemeliharaan jangka panjang, dan risiko keamanan. Dengan Laravel, kami dapat membangun *State Machine* dan *Custom RBAC* secara mandiri, bersih (*clean code*), dan aman sesuai kebutuhan spesifik RBTV tanpa *bloatware*.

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

---

## 📊 Catatan Dewan Penguji untuk Revisi Laporan TA (Bab IV)
1.  **Sub-bab Baru - "Keamanan Alur Kerja Editorial (Workflow Logic Security)":** Dokumentasikan perbaikan logika *Policy* `update` untuk mencegah manipulasi data langsung via bypass API.
2.  **Optimasi Kueri & Indeks:** Jelaskan pentingnya indeks kolom denormalisasi pada log audit dan penggunaan `loadMissing()` untuk mencegah N+1 Query.
3.  **Refaktorisasi Uji Livewire:** Ganti dokumentasi pengujian unit/integrasi UI agar merujuk pada uji Livewire yang sebenarnya, bukan *dummy assertion*.
