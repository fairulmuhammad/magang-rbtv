# BAB III: PELAKSANAAN TUGAS AKHIR

## 3.1 Tinjauan Umum Pelaksanaan
Bab ini membahas secara detail mengenai pelaksanaan implementasi dan pengembangan ulang Portal Berita Kabar Jogja. Pelaksanaan berfokus pada penyelesaian masalah redundansi kode, refactoring antarmuka (UI/UX) pada sisi pengguna (front-end), serta penerapan arsitektur sistem manajemen konten (CMS) yang aman dan terstruktur dengan Filament PHP. 

Sistem yang dibangun difokuskan untuk memfasilitasi alur kerja (workflow) keredaksian yang kompleks dengan melibatkan multi-role access control, guna mencegah publikasi konten secara tidak sah serta mempercepat proses distribusi berita.

## 3.2 Arsitektur Alur Kerja Keredaksian (Editorial Workflow Architecture)
Salah satu poin krusial dalam pengembangan ini adalah perancangan sistem alur kerja keredaksian. Workflow ini memastikan bahwa setiap artikel yang diterbitkan telah melalui proses penyuntingan dan kurasi ketat sesuai standar jurnalistik.

Workflow ini membagi aktor ke dalam tiga peran (Role) utama, yang dikelola menggunakan skema Role-Based Access Control (RBAC):
1. **Writer (Penulis)**: Bertugas membuat draf artikel, memasukkan isi, serta mengirimkan draf kepada editor (Supervisor).
2. **Supervisor (Editor/Redaktur Pelaksana)**: Bertugas memeriksa, merevisi, meminta perbaikan, dan memberikan persetujuan (approval) sebelum artikel dilanjutkan ke tahap finalisasi.
3. **Redaktur (Administrator Utama)**: Memegang kontrol penuh atas publikasi akhir. Redaktur melakukan *final review* sebelum artikel resmi ditayangkan ke publik atau diarsipkan.

**Diagram Transisi Status Workflow (9-State Transition)**:
- `Draft` -> Artikel baru dibuat.
- `Submitted` -> Dikirim oleh Writer ke Supervisor.
- `Under Review` -> Sedang direview oleh Supervisor.
- `Revision Requested` -> Dikembalikan ke Writer dengan catatan.
- `Revised` -> Diperbaiki oleh Writer dan disubmit kembali.
- `Approved By Editor` -> Disetujui oleh Supervisor.
- `Final Review` -> Dikirim ke Redaktur untuk tinjauan akhir.
- `Published` -> Tayang ke publik.
- `Archived` -> Disembunyikan/diarsipkan.

Sistem secara otomatis menangani *Event Notifications* (Notifikasi In-App) setiap kali transisi status terjadi, memastikan setiap aktor mengetahui tugas yang menanti pada antrian (*Queue*) masing-masing.

## 3.3 Pembaruan Antarmuka dan Pengalaman Pengguna (UI/UX Refactoring)
Untuk mengatasi masalah visual yang monoton pada versi sebelumnya, dilakukan refactoring UI/UX pada sisi *reader* (halaman depan/publik) tanpa menghilangkan identitas "Kabar Jogja".

### 3.3.1 Implementasi Modern Typography
Menggunakan *Google Fonts: Inter* secara global untuk seluruh halaman pembaca (Homepage, Detail Artikel, Pencarian). Hal ini meningkatkan keterbacaan (readability) pada berbagai perangkat, memberikan kesan visual yang modern, bersih, dan premium.

### 3.3.2 Rendering Seksi Kategori Dinamis
Desain sebelumnya menampilkan kategori statis (Politik, Olahraga, Budaya), yang mengakibatkan kategori lain yang populer tidak mendapatkan eksposur. Algoritma perenderan diubah menjadi dinamis (`Dynamic Category Rendering`), di mana sistem secara otomatis menampilkan *section* untuk 4 kategori dengan jumlah artikel terbanyak. Perubahan ini mengurangi ruang kosong (*gap*) yang tidak perlu dan mendistribusikan lalu lintas pembaca ke kategori yang relevan.

## 3.4 Peningkatan Keamanan Infrastruktur dan Stabilitas Database
Selama pengembangan, ditemukan isu kritikal terkait manajemen migrasi yang menyebabkan konflik skema dan hilangnya data saat pembaruan (deployment). Untuk itu, dilakukan standarisasi lingkungan (*Environment Standardization*).

Pembaruan yang dilakukan meliputi:
- **Skrip Setup Satu Pintu (`start.sh`)**: Mengotomatiskan proses containerization dengan Docker, import data, perbaikan skema database tanpa memicu *crash* (`fix-schema.php`), *seeding* RBAC, dan instalasi *assets* front-end (Filament assets) dalam satu perintah tunggal.
- **Pencegahan Penghapusan Database Otomatis (Anti-Wipe Guards)**: Menambahkan modul pencadangan (`Safety Backup`) otomatis ke dalam proses import, dan pemblokiran eksekusi jika database telah memuat data produksi. Hal ini krusial untuk mencegah kegagalan migrasi di server produksi.

## 3.5 Pengujian Sistem Berbasis Skenario (Blackbox Testing)
Untuk memastikan fungsionalitas utama berjalan sesuai dengan kebutuhan keredaksian, skenario pengujian Blackbox dirancang dan dipetakan. Pengujian ini berfokus pada validasi *Equivalence Partitioning* dan *Boundary Value Analysis* pada panel administrasi.

Skenario mencakup:
1. Validasi akses komponen Editor teks interaktif (*RichEditor*) khusus untuk peran Writer.
2. Keberhasilan perpindahan artikel dari status `Approved By Editor` ke dalam antrian *Redaktur Queue*.
3. Verifikasi ketersediaan tombol tindakan (Approve, Reject, Publish) yang responsif terhadap role saat ini dan status spesifik artikel.

Pembaruan skema pengujian ini juga telah diintegrasikan ke dalam *Continuous Integration* (CI) menggunakan GitHub Actions, yang secara otomatis menjalankan inspeksi kualitas kode (Static Analysis) dan pengujian otomatis (Pest Framework) pada setiap aktivitas pull request menuju repositori utama.
