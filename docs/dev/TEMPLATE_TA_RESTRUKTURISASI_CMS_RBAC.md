# Template Dokumen Tugas Akhir
## Restrukturisasi CMS Portal Berita Kabar Jogja dengan Role-Based Access Control (RBAC)

## Cara Pakai Dokumen Ini
- Dokumen ini adalah kerangka siap isi untuk naskah Tugas Akhir.
- Struktur disusun agar sinkron dengan implementasi web app CMS berbasis RBAC.
- Ganti bagian bertanda [isi] dengan data riil proyek kamu.

---

## BAB I PENDAHULUAN

### 1.1 Latar Belakang
Portal berita membutuhkan alur editorial yang tertib dan pengendalian akses yang ketat agar kualitas konten, keamanan sistem, dan akuntabilitas operasional tetap terjaga. Pada sistem CMS sebelumnya, pembagian hak akses belum terstruktur secara formal, sehingga berpotensi menimbulkan tindakan tidak sah, inkonsistensi proses publikasi, dan kesulitan pelacakan aktivitas pengguna.

Berdasarkan kondisi tersebut, diperlukan restrukturisasi CMS yang menekankan pemisahan peran, pembatasan hak akses, dan penguatan alur kerja editorial melalui pendekatan Role-Based Access Control (RBAC).

### 1.2 Identifikasi Masalah
- Pembagian kewenangan pengguna belum terdefinisi secara granular.
- Proses editorial belum memiliki kontrol transisi status yang ketat.
- Belum tersedia mekanisme audit trail yang memadai.
- Potensi akses tidak sah pada fitur kritis masih terbuka.

### 1.3 Rumusan Masalah
- Bagaimana merestrukturisasi CMS portal berita agar alur editorial lebih terkontrol?
- Bagaimana menerapkan RBAC agar hak akses tiap peran sesuai tanggung jawab?
- Bagaimana menguji efektivitas implementasi RBAC pada proses manajemen berita?

### 1.4 Batasan Masalah
- Implementasi difokuskan pada modul CMS internal portal berita.
- Modul utama mencakup manajemen berita, manajemen pengguna, role, dan permission.
- Evaluasi dibatasi pada pengujian fungsional dan pengujian kontrol akses berbasis peran.
- Integrasi pihak ketiga di luar scope utama tidak dibahas mendalam.

### 1.5 Tujuan Penelitian
- Membangun struktur CMS yang lebih jelas dan modular.
- Menerapkan model RBAC untuk mengendalikan akses fitur kritis.
- Memastikan proses editorial dari draft sampai publish berjalan sesuai kebijakan peran.
- Menghasilkan bukti uji yang menunjukkan kontrol akses berjalan benar.

### 1.6 Manfaat Penelitian
- Meningkatkan keamanan dan tata kelola akses pada CMS.
- Meminimalkan risiko kesalahan operasional dalam publikasi berita.
- Menyediakan fondasi pengembangan lanjutan berbasis arsitektur akses yang lebih kuat.

---

## BAB II TINJAUAN PUSTAKA

### 2.1 Content Management System (CMS)
[isi teori CMS, fungsi, dan karakteristik CMS pada portal berita]

### 2.2 Role-Based Access Control (RBAC)
[isi teori RBAC, konsep user-role-permission, least privilege, separation of duties]

### 2.3 Keamanan Aplikasi Web
[isi teori otentikasi, otorisasi, validasi input, proteksi endpoint]

### 2.4 Workflow Editorial Portal Berita
[isi teori alur editorial: draft, review, approval, publish, archive]

### 2.5 Penelitian Terkait
[isi ringkasan penelitian terdahulu yang relevan + gap penelitian]

---

## BAB III METODOLOGI PENELITIAN

### 3.1 Metode Pengembangan
Metode yang digunakan adalah [isi: iteratif/waterfall/prototyping], dengan tahapan analisis kebutuhan, perancangan, implementasi, dan pengujian.

### 3.2 Tahapan Penelitian
1. Analisis sistem berjalan.
2. Perancangan model RBAC dan alur editorial.
3. Restrukturisasi modul CMS.
4. Implementasi kontrol akses di backend dan antarmuka.
5. Pengujian fungsional dan pengujian otorisasi.
6. Evaluasi hasil.

### 3.3 Teknik Pengumpulan Data
- Observasi alur kerja redaksi.
- Wawancara pemangku peran (admin/editor/reporter).
- Studi dokumentasi sistem.

### 3.4 Kebutuhan Sistem
- Kebutuhan fungsional: [isi daftar kebutuhan]
- Kebutuhan non-fungsional: [isi keamanan, performa, usability]

### 3.5 Kriteria Keberhasilan
- Semua fitur sensitif memiliki pembatasan akses berbasis role-permission.
- Role yang tidak berwenang menerima penolakan akses.
- Alur status berita berjalan sesuai workflow yang didefinisikan.
- Aktivitas kritis tercatat dalam audit log.

---

## BAB IV ANALISIS DAN PERANCANGAN SISTEM

### 4.1 Analisis Sistem Berjalan
[isi kelemahan sistem lama, terutama pada kontrol akses dan alur editorial]

### 4.2 Analisis Kebutuhan Sistem Usulan
[isi kebutuhan rinci berdasarkan role dan proses bisnis]

### 4.3 Perancangan RBAC
#### 4.3.1 Definisi Role
- Super Admin
- Editor
- Reviewer
- Reporter

#### 4.3.2 Matriks Role-Permission
| Permission | Super Admin | Editor | Reviewer | Reporter |
|---|---|---|---|---|
| create_article | Ya | Ya | Tidak | Ya |
| edit_own_article | Ya | Ya | Tidak | Ya |
| edit_any_article | Ya | Ya | Tidak | Tidak |
| submit_review | Ya | Ya | Ya | Tidak |
| approve_article | Ya | Ya | Tidak | Tidak |
| publish_article | Ya | Ya | Tidak | Tidak |
| manage_users | Ya | Tidak | Tidak | Tidak |
| manage_roles | Ya | Tidak | Tidak | Tidak |

### 4.4 Perancangan Workflow Editorial
Status yang digunakan:
- Draft
- Submitted
- Reviewed
- Approved
- Published
- Archived

Aturan transisi:
- Reporter: Draft ke Submitted
- Reviewer: Submitted ke Reviewed atau Revisi
- Editor: Reviewed ke Approved dan Published
- Super Admin: seluruh transisi sesuai kebijakan

### 4.5 Perancangan Arsitektur Otorisasi
- Pembatasan route menggunakan middleware otorisasi.
- Validasi aksi berbasis policy per resource.
- Pembatasan tampilan menu berdasarkan permission aktif.
- Pencatatan audit log untuk operasi kritis.

### 4.6 Perancangan Basis Data
[isi ERD tabel users, roles, permissions, role_user, permission_role, articles, audit_logs]

---

## BAB V IMPLEMENTASI DAN PENGUJIAN

### 5.1 Implementasi Sistem
- Implementasi modul manajemen berita.
- Implementasi modul role dan permission.
- Implementasi kontrol akses pada endpoint backend.
- Implementasi audit log aktivitas pengguna.

### 5.2 Skenario Pengujian RBAC
| No | Aktor | Aksi | Expected Result | Actual Result | Status |
|---|---|---|---|---|---|
| 1 | Reporter | Akses publish artikel | Ditolak (403) | [isi] | [isi] |
| 2 | Editor | Approve artikel | Berhasil | [isi] | [isi] |
| 3 | Reviewer | Kelola user | Ditolak (403) | [isi] | [isi] |
| 4 | Super Admin | Kelola role | Berhasil | [isi] | [isi] |

### 5.3 Hasil Pengujian
[isi ringkasan hasil, temuan, dan analisis efektivitas kontrol akses]

### 5.4 Evaluasi Before-After
Gunakan indikator terukur, misalnya:
- Jumlah aksi tidak sah yang dapat dieksekusi.
- Waktu validasi alur editorial.
- Konsistensi status artikel terhadap role pelaku.

---

## BAB VI KESIMPULAN DAN SARAN

### 6.1 Kesimpulan
[isi jawaban rumusan masalah berdasarkan hasil implementasi dan pengujian]

### 6.2 Saran
[isi pengembangan lanjutan, misalnya integrasi MFA, notifikasi workflow, dashboard analitik]

---

## Lampiran yang Disarankan
- Lampiran A: Matriks role-permission final.
- Lampiran B: Daftar endpoint dan kebijakan otorisasi.
- Lampiran C: Bukti screenshot per role.
- Lampiran D: Dokumen test case dan hasil uji.
- Lampiran E: Contoh audit log operasi kritis.
- Lampiran F: Panduan demo sidang end-to-end.

---

## Checklist Persiapan Sidang
- Scope implementasi konsisten dengan judul.
- Kontrol akses tidak hanya di UI, tetapi juga tervalidasi di backend.
- Skenario akses ditolak telah diuji dan didokumentasikan.
- Bukti before-after restrukturisasi tersedia.
- Bab IV dan Bab V sinkron dengan implementasi nyata.
- Akun demo per role siap untuk presentasi.
