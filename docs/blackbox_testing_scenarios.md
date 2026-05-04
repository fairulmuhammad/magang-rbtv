# Skenario Pengujian Blackbox (Blackbox Testing Scenarios)

Dokumen ini memetakan skenario pengujian Blackbox (berdasarkan metode Equivalence Partitioning dan Boundary Value Analysis) yang relevan dengan pengujian otomatis (Pest/PHPUnit) yang sudah ada di sistem. Pengujian ini difokuskan pada Alur Kerja (Workflow), Manajemen Hak Akses (RBAC), Notifikasi, dan Log Audit.

## 1. Pengujian Hak Akses Pengguna (Role-Based Access Control)
**Referensi Test:** `tests/Feature/PolicyTest.php`, `tests/Feature/AdminArticleTest.php`

| ID | Skenario Pengujian | Kondisi Awal (Pre-condition) | Langkah-langkah | Hasil yang Diharapkan (Expected Result) | Status |
|---|---|---|---|---|---|
| TC-RBAC-01 | Writer mengakses halaman Buat Artikel | Login sebagai Writer | 1. Buka dashboard admin<br>2. Klik menu "Articles"<br>3. Klik tombol "New Article" | Halaman form pembuatan artikel terbuka dan form `content` aktif. | [ ] |
| TC-RBAC-02 | Writer mencoba mempublikasikan artikel | Login sebagai Writer, Berada di halaman Edit Artikel | 1. Cari tombol "Publish" atau ubah status ke "Published"<br>2. Simpan perubahan | Tombol "Publish" tidak tersedia dan dropdown status "Published" didisable. | [ ] |
| TC-RBAC-03 | Supervisor mereview artikel Writer | Login sebagai Supervisor, Ada artikel berstatus "Submitted" | 1. Buka menu "Articles"<br>2. Klik "Edit" pada artikel "Submitted"<br>3. Klik aksi "Start Review" | Status artikel berubah menjadi "Under Review" dan Supervisor tercatat sebagai reviewer. | [ ] |
| TC-RBAC-04 | Redaktur mempublikasikan artikel | Login sebagai Redaktur, Ada artikel berstatus "Final Review" | 1. Buka menu "Articles"<br>2. Klik aksi "Publish" | Artikel berhasil dipublikasikan dan status berubah menjadi "Published". | [ ] |

## 2. Pengujian Alur Kerja (Workflow Transitions)
**Referensi Test:** `tests/Feature/ArticleWorkflowTest.php`

| ID | Skenario Pengujian | Kondisi Awal (Pre-condition) | Langkah-langkah | Hasil yang Diharapkan (Expected Result) | Status |
|---|---|---|---|---|---|
| TC-WF-01 | Submit artikel dari Draft | Login sebagai Writer, Ada artikel "Draft" | 1. Buka halaman edit artikel<br>2. Klik "Submit to Supervisor" | Status berubah menjadi "Submitted" (atau submitted_at terisi). | [ ] |
| TC-WF-02 | Meminta Revisi dengan Catatan Kosong | Login sebagai Supervisor, Ada artikel "Under Review" | 1. Klik "Request Revisions"<br>2. Kosongkan textarea catatan<br>3. Submit | Sistem menampilkan pesan error validasi "Catatan wajib diisi". Status tidak berubah. | [ ] |
| TC-WF-03 | Meminta Revisi dengan Catatan Valid | Login sebagai Supervisor, Ada artikel "Under Review" | 1. Klik "Request Revisions"<br>2. Isi catatan > 10 karakter<br>3. Submit | Status berubah menjadi "Revision Requested". Penulis dapat melihat catatan revisi. | [ ] |
| TC-WF-04 | Setujui Artikel oleh Supervisor | Login sebagai Supervisor, Ada artikel "Under Review" | 1. Klik "Approve & Send to Redaktur" | Status berubah menjadi "Approved By Editor". | [ ] |
| TC-WF-05 | Redaktur mengirim balik untuk direvisi | Login sebagai Redaktur, Ada artikel "Approved By Editor" | 1. Klik "Request Revisions"<br>2. Isi catatan revisi<br>3. Submit | Status kembali menjadi "Revision Requested" ke penulis asli. | [ ] |

## 3. Pengujian Notifikasi
**Referensi Test:** `tests/Feature/WorkflowNotificationTest.php`

| ID | Skenario Pengujian | Kondisi Awal (Pre-condition) | Langkah-langkah | Hasil yang Diharapkan (Expected Result) | Status |
|---|---|---|---|---|---|
| TC-NOTIF-01 | Notifikasi Artikel Baru Disubmit | Login sebagai Writer | 1. Buat artikel baru<br>2. Klik "Submit to Editor" | Supervisor menerima notifikasi sistem bahwa ada artikel baru yang harus direview. | [ ] |
| TC-NOTIF-02 | Notifikasi Permintaan Revisi | Login sebagai Supervisor | 1. Buka artikel "Under Review"<br>2. Lakukan "Request Revisions" dengan catatan | Writer menerima notifikasi berisi pesan permintaan revisi dan cuplikan catatan yang ditulis Supervisor. | [ ] |
| TC-NOTIF-03 | Notifikasi Artikel Dipublikasikan | Login sebagai Redaktur | 1. Buka artikel "Final Review"<br>2. Klik "Publish" | Writer dan Supervisor menerima notifikasi bahwa artikel berhasil dipublikasikan. | [ ] |

## 4. Pengujian Log Audit (Audit Trail)
**Referensi Test:** `tests/Feature/AuditLogTest.php`

| ID | Skenario Pengujian | Kondisi Awal (Pre-condition) | Langkah-langkah | Hasil yang Diharapkan (Expected Result) | Status |
|---|---|---|---|---|---|
| TC-AUDIT-01 | Perekaman Transisi Status | Sistem memiliki artikel yang telah melewati seluruh workflow | 1. Login sebagai Admin/Redaktur<br>2. Buka halaman Edit artikel tersebut<br>3. Periksa panel "Audit Timeline" | Semua transisi dari Draft hingga Published tercatat dengan waktu, aktor (user), status awal, dan status akhir yang benar. | [ ] |
| TC-AUDIT-02 | Perekaman Catatan Revisi | Ada artikel yang pernah direvisi | 1. Buka panel "Audit Timeline" artikel | Jejak audit harus menampilkan alasan/catatan (reason) pada log transisi ke "Revision Requested". | [ ] |
