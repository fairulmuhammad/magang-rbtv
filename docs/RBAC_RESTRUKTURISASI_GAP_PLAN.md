# Gap Analysis dan Rencana Implementasi
## Restrukturisasi CMS Portal Berita Kabar Jogja dengan RBAC

## 1. Ruang Lingkup Audit
Audit dilakukan pada source code aplikasi (bukan dependensi `vendor`), meliputi:
- `app/` (Models, Policies, Middleware, Controllers, Filament Resources, Widgets, Observers)
- `routes/`
- `database/migrations`, `database/seeders`, `database/factories`
- `tests/`
- Dokumen teknis terkait RBAC di `docs/`

Kesimpulan singkat: sistem sudah memiliki fondasi role-based authorization, tetapi belum memenuhi target judul TA yang menuntut **restrukturisasi CMS + RBAC yang lebih formal, granular, terukur, dan terdokumentasi melalui pengujian**.

---

## 2. Temuan Utama: Apa yang Kurang Saat Ini

### 2.1 Kesenjangan Arsitektur RBAC
1. RBAC masih berbasis kolom tunggal `users.role` (enum), belum berbasis entitas `roles` dan `permissions`.
   - Referensi: `database/migrations/2025_10_02_132332_add_role_to_users_table.php`
2. Belum ada tabel permission mapping (`permissions`, `role_permission`, opsional `user_role`).
   - Tidak ditemukan migration untuk tabel-tabel tersebut.
3. Otorisasi masih campuran antara Gate, Policy, dan pengecekan role manual (`isAdmin`, `isEditor`, `isWriter`) tanpa satu sumber kebenaran.
   - Referensi: `app/Providers/AuthServiceProvider.php`, `app/Models/User.php`

Dampak: sistem sulit diskalakan untuk kebutuhan permission granular, sulit dibuktikan sebagai implementasi RBAC matang pada TA.

### 2.2 Kesenjangan Workflow Editorial
1. Status artikel hanya `draft`, `published`, `archived`.
   - Referensi: `database/migrations/2025_10_02_132403_create_articles_table.php`
2. Belum ada state workflow editorial bertahap (`submitted`, `reviewed`, `approved`, `revisions`) dan aturan transisinya.
3. `ArticlePolicy` belum memvalidasi transisi status berbasis state + role.
   - Referensi: `app/Policies/ArticlePolicy.php`
4. Bulk action publish langsung update status tanpa guard transisi workflow.
   - Referensi: `app/Filament/Resources/Articles/Tables/ArticlesTable.php`

Dampak: belum bisa membuktikan kontrol editorial yang ketat sesuai klaim restrukturisasi.

### 2.3 Kesenjangan Audit Trail
1. Belum ada tabel audit log operasional (siapa, kapan, apa yang diubah, sebelum/sesudah).
2. Observer artikel saat ini fokus optimasi gambar, bukan logging aktivitas RBAC/workflow.
   - Referensi: `app/Observers/ArticleObserver.php`

Dampak: tidak ada jejak bukti untuk operasi kritis (approve/publish/ubah role).

### 2.4 Kesenjangan Enforcement dan Konsistensi
1. Kontradiksi akses writer:
   - Gate `access-admin-panel` mengizinkan writer.
   - `canAccessPanel()` hanya admin/editor.
   - Referensi: `app/Providers/AuthServiceProvider.php`, `app/Models/User.php`
2. `ArticleForm` mengandalkan disable field di UI untuk writer, namun belum menjadi validasi transisi backend terpusat.
   - Referensi: `app/Filament/Resources/Articles/Schemas/ArticleForm.php`
3. `AdResource` tidak override `canViewAny/canCreate/canEdit/canDelete`; ketergantungan penuh pada policy implicit.
   - Referensi: `app/Filament/Resources/Ads/AdResource.php`

Dampak: kontrol akses berpotensi inkonsisten antar modul.

### 2.5 Kesenjangan Kualitas Kode/Data (yang mengganggu reliabilitas)
1. Inkonistensi nama kolom view:
   - Ada `views_count` di artikel.
   - Masih ada pemakaian `view_count` di controller/widget.
   - Referensi: `app/Models/Article.php`, `app/Http/Controllers/ArticleController.php`, `app/Http/Controllers/HomeController.php`, `app/Filament/Widgets/LatestArticlesWidget.php`
2. Widget memakai relasi `author.name`, padahal model artikel menggunakan relasi `user`.
   - Referensi: `app/Filament/Widgets/LatestArticlesWidget.php`
3. Migration index memakai `Schema::hasColumn()` untuk mengecek index (logika salah, index bisa tidak terbuat).
   - Referensi: `database/migrations/2025_12_12_143200_add_performance_indexes_to_articles_table.php`
4. Ditemukan migration kosong/duplikat yang menambah technical debt.
   - Referensi: `database/migrations/2025_10_20_032320_add_clicks_to_ads_table.php`, `database/migrations/2025_10_02_143730_add_color_description_active_to_categories_table.php`, `database/migrations/2025_10_03_171541_add_missing_fields_to_categories_table.php`

Dampak: menurunkan kredibilitas implementasi saat diuji/dipresentasikan.

### 2.6 Kesenjangan Testing untuk Klaim TA
1. Sudah ada test policy dasar, tetapi belum ada test workflow transisi state per role.
   - Referensi: `tests/Feature/PolicyTest.php`, `tests/Feature/AdminArticleTest.php`
2. Belum ada test audit log.
3. Belum ada test negatif endpoint kritis (403) untuk semua aksi sensitif.
4. Saat audit runtime, test suite gagal dijalankan karena environment belum memiliki SQLite driver (`could not find driver`), sehingga bukti uji belum siap di environment ini.

---

## 3. Apa yang Harus Ditambahkan (Wajib agar sesuai judul)

### 3.1 Restruktur Data dan Domain RBAC
1. Tambah tabel `roles`.
2. Tambah tabel `permissions`.
3. Tambah tabel pivot `role_permission`.
4. Opsional tetapi direkomendasikan: `user_role` untuk multi-role (future-proof).
5. Tambah enum/constant permission terpusat (misal `article.create`, `article.submit`, `article.review`, `article.approve`, `article.publish`, `user.manage`, `role.manage`).

### 3.2 Restruktur Workflow Editorial
1. Tambah kolom `workflow_status` pada artikel.
2. Definisikan state minimum: `draft`, `submitted`, `reviewed`, `revisions`, `approved`, `published`, `archived`.
3. Tambah service transisi workflow terpusat (single entrypoint).
4. Perketat policy agar setiap transisi tervalidasi role + state asal.

### 3.3 Audit Trail Operasi Kritis
1. Tambah tabel `audit_logs`.
2. Log event minimal:
   - create/update/delete artikel
   - transisi workflow status
   - publish/unpublish
   - perubahan role/permission user
3. Simpan `actor`, `action`, `target`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`.

### 3.4 Pengetatan Enforcement
1. Samakan aturan akses panel admin antara Gate dan `canAccessPanel()`.
2. Pastikan setiap aksi sensitif terlindungi backend policy/middleware, bukan hanya disable field UI.
3. Batasi bulk action publish dengan policy dan validasi transisi.
4. Konsolidasikan definisi otorisasi agar tidak duplikatif.

### 3.5 Hardening Kualitas Kode Pendukung
1. Standardisasi penggunaan `views_count` di seluruh code.
2. Perbaiki relasi widget dari `author.name` ke `user.name`.
3. Perbaiki migration index agar benar-benar membuat index.
4. Bersihkan migration kosong/duplikat (arsipkan atau merge secara aman untuk instalasi baru).

### 3.6 Penguatan Pengujian
1. Tambah `ArticleWorkflowTest` untuk transisi valid/invalid.
2. Tambah `AuditLogTest` untuk verifikasi pencatatan aktivitas.
3. Tambah test endpoint admin sensitif dengan skenario 403.
4. Siapkan environment test yang konsisten (SQLite driver aktif atau DB test alternatif terdefinisi).

---

## 4. Rencana Implementasi Bertahap

## Phase 1 - Foundation (Minggu 1)
Tujuan: menyiapkan pondasi RBAC + workflow + audit.

Checklist:
- Buat migration tabel RBAC (`roles`, `permissions`, `role_permission`, opsional `user_role`).
- Buat migration `workflow_status` dan metadata editorial pada `articles`.
- Buat migration `audit_logs`.
- Buat model/enum/constant permission dan workflow status.
- Buat seeder role-permission awal.

Output:
- Struktur data siap untuk RBAC granular.
- Workflow editorial memiliki state formal.

## Phase 2 - Enforcement (Minggu 2)
Tujuan: semua aturan dijalankan konsisten di backend.

Checklist:
- Refactor `AuthServiceProvider` + Policy agar berbasis permission terstruktur.
- Implement service transisi workflow.
- Integrasikan policy checks pada resource/action (termasuk bulk actions).
- Sinkronkan aturan akses panel admin.
- Tambahkan logging operasi kritis via observer/service.

Output:
- Tidak ada aksi sensitif yang lolos tanpa otorisasi backend.

## Phase 3 - Stabilization (Minggu 3)
Tujuan: perbaikan kualitas dan reliabilitas data.

Checklist:
- Benahi semua mismatch `view_count` vs `views_count`.
- Benahi relasi widget `author` -> `user`.
- Perbaiki migration index.
- Rapikan migration duplikat/kosong.

Output:
- Basis kode lebih stabil untuk diuji dan dipresentasikan.

## Phase 4 - Verification dan Bukti TA (Minggu 4)
Tujuan: menghasilkan bukti objektif untuk dokumen/sidang.

Checklist:
- Tambah test workflow dan audit log.
- Tambah test negatif akses (403) untuk role tidak berhak.
- Jalankan test suite di environment valid.
- Kumpulkan bukti before-after dan tabel hasil uji.

Output:
- Bukti implementasi kuat untuk Bab IV-V.

---

## 5. Mapping ke Dokumen Tugas Akhir

## Bab IV (Analisis dan Perancangan)
Wajib tampilkan:
- Matriks role-permission final.
- State machine workflow editorial dan aturan transisi.
- Rancangan audit trail.

## Bab V (Implementasi dan Pengujian)
Wajib tampilkan:
- Potongan implementasi policy/service/observer.
- Tabel uji akses per role (positif/negatif).
- Bukti log aktivitas operasi kritis.
- Hasil before-after restrukturisasi.

---

## 6. Risiko Jika Tidak Ditangani
1. Judul menyebut restrukturisasi RBAC, tetapi implementasi terlihat hanya role sederhana.
2. Klaim keamanan tidak bisa dibuktikan tanpa audit log dan uji akses negatif.
3. Workflow editorial tidak dianggap matang jika belum ada state transition enforcement.

---

## 7. Definisi Selesai (Definition of Done)
Target dianggap tercapai jika:
1. RBAC granular berbasis role-permission aktif di database dan kode.
2. Workflow editorial bertahap terimplementasi dengan validasi transisi backend.
3. Audit log operasi kritis tersedia dan dapat ditelusuri.
4. Test RBAC + workflow + audit log lulus di environment pengujian.
5. Bab IV-V memiliki bukti teknis yang konsisten dengan implementasi.
