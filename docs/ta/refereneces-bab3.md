# METODOLOGI PENELITIAN

## Pengumpulan Kebutuhan atau Alat dan bahan

Alur penelitian pada Tugas Akhir ini disusun secara sistematis untuk memastikan bahwa perancangan dan pengembangan sistem informasi donasi berbasis web berjalan sesuai dengan tujuan dan kebutuhan pengguna, khususnya donatur. Berikut adalah tahapan-tahapan dalam alur penelitian:Gambar ‎III.1. Gambar Alur Penelitian

## Identifikasi Masalah

Tahap awal ini bertujuan untuk mengenali permasalahan yang ada di lapangan terkait proses donasi barang bekas. Peneliti menganalisis proses yang berjalan, hambatan yang dialami pengguna, serta potensi solusi yang dapat diberikan melalui teknologi informasi.

## Pengumpulan Data

Data dikumpulkan melalui studi pustaka, observasi, dan wawancara dengan calon pengguna (donatur dan lembaga). Informasi ini digunakan sebagai dasar untuk memahami kebutuhan dan perilaku pengguna yang menjadi target sistem.

## Analisis Kebutuhan Donatur

Berdasarkan data yang telah dikumpulkan, dilakukan analisis kebutuhan donatur. Tujuannya untuk mengetahui fitur dan layanan seperti apa yang dibutuhkan donatur dalam melakukan proses donasi secara digital.

## Perancangan Sistem Awal

Tahap ini melibatkan pembuatan rancangan awal sistem, baik dari segi antarmuka (UI/UX) maupun arsitektur sistem. Prototipe dirancang untuk memberikan gambaran fungsionalitas sistem secara menyeluruh.

## Pengujian Awal oleh Donatur

Prototipe yang telah dibuat diuji oleh calon pengguna (donatur) untuk mengetahui sejauh mana sistem memenuhi kebutuhan mereka. Feedback yang diberikan sangat berperan dalam menyempurnakan sistem.

## Evaluasi dan Revisi Sistem

Hasil dari pengujian awal digunakan untuk mengevaluasi kelebihan dan kekurangan sistem. Berdasarkan masukan pengguna, dilakukan perbaikan dan penyempurnaan sistem agar lebih sesuai dengan ekspektasi pengguna.

## Kesimpulan dan Saran

Setelah proses pengembangan dan evaluasi selesai, dibuat kesimpulan mengenai hasil penelitian. Saran juga diberikan sebagai masukan untuk pengembangan sistem lebih lanjut di masa depan.

## Metode Menggunakan Analisis SWOT

Penelitian ini dilakukan melalui beberapa tahapan yang sistematis, sebagai berikut:

# Table ‎III-1. Tabel Analisis SWOT

| Komponen SWOT | Penjelasan |
| --- | --- |
| Strength (Kekuatan) | · Ases yang mudah dari berbagai perangkat, seperti komputer dan smartphone, yang memungkinkan donatur untuk menggunakan sistem secara fleksibel · Fitur pelacakan donasi dan notifikasi otomatis memberikan transparansi terhadap proses donasi dan meningkatkan kepercayaan pengguna. · Antarmuka yang responsif dan user-friendly, sehingga pengguna dapat berinteraksi dengan sistem secara intuitif tanpa memerlukan pelatihan teknis. |
| Weakness (Kelemahan) | · Keterbatasan jumlah personel pengembang, yang dapat memperlambat proses pengembangan dan pemeliharaan sistem. · Sistem belum memiliki versi aplikasi mobile native, sehingga penggunaan pada perangkat seluler belum seoptimal aplikasi berbasis Android atau iOS. · Ketergantungan pada layanan pihak ketiga seperti Firebase dan API eksternal juga menjadi kelemahan, karena kestabilan sistem sangat dipengaruhi oleh performa dan kebijakan dari penyedia layanan tersebut. |
| Opportunities (Peluang) | · Tren donasi digital terus mengalami peningkatan, seiring dengan berkembangnya teknologi dan perubahan perilaku masyarakat. · Terdapat potensi untuk menjalin kerja sama strategis dengan berbagai lembaga sosial, yang dapat memperluas jaringan distribusi dan dampak sosial dari sistem. · Sistem ini memiliki peluang untuk berkembang menjadi aplikasi komersial berskala lebih luas, seperti platform jual-beli barang bekas yang tetap berorientasi pada nilai sosial. |
| Threats (Ancaman) | · Gangguan teknis pada server atau layanan hosting yang dapat menyebabkan sistem tidak dapat diakses oleh pengguna. · Ancaman serangan siber yang dapat membahayakan keamanan data dan kepercayaan pengguna terhadap sistem. · Perubahan kebutuhan selama proyek berlangsung juga menjadi ancaman tersendiri. · Dinamika kebutuhan dari pengguna atau stakeholder dapat menyebabkan adanya perubahan fitur atau tujuan sistem di tengah proses pengembangan, sehingga dibutuhkan fleksibilitas dalam desain dan implementasi agar sistem tetap relevan dan adaptif terhadap perubahan tersebut. |

## Gambaran Objek

## Gambaran Umum Spesifikasi Proyek

Relf CONNECT dirancang sebagai platform digital untuk mendukung aktivitas donasi barang, seperti pakaian, alat sekolah, atau barang elektronik bekas. Aplikasi ini menghubungkan donatur dan lembaga amal, serta menyediakan pelacakan status barang hingga diterima.

Jenis pengguna sistem:

- Admin: Memverifikasi lembaga dan memantau kampanye.
- Lembaga Amal: Mengelola kampanye, update status donasi, membuat laporan.
- Donatur: Mendaftar, mencari kampanye, berdonasi, dan melacak barang.

## Gambaran Umum Desain Sistem

## Teknologi

### Front-End

Menggunakan HTML, CSS, dan Bootstrap agar tampil responsif di berbagai perangkat.

### Back-End

Dikembangkan dengan CodeIgniter 3, framework PHP yang ringan dan efisien untuk membangun RESTful API serta mengelola data backend.

### API

Menerapkan arsitektur RESTful API untuk memisahkan frontend dan backend, memudahkan akses data oleh antarmuka maupun pihak ketiga.

### Hosting

Menggunakan Firebase untuk autentikasi dan notifikasi, serta VPS untuk hosting backend agar sistem berjalan mandiri dan lebih aman.

### Menejemen Proyek dan Versi

Proyek dikelola dengan GitHub untuk kolaborasi tim, pelacakan versi, serta dokumentasi pengembangan secara real-time.

## Basis Data

Sistem RELF CONNECT menggunakan MySQL sebagai sistem manajemen basis data relasional yang andal. Struktur basis data dirancang untuk mendukung kebutuhan aplikasi secara menyeluruh dan mendukung integritas data. Tabel-tabel utama antara lain:

- Pengguna
- Kampanye
- Donasi
- Riwayat
- Notifikasi
- Laporan

## Analisis Kebutuhan Sistem

Agar sistem RELF CONNECT dapat berjalan secara optimal, diperlukan spesifikasi perangkat serta kebutuhan sistem yang mendukung proses pengembangan, implementasi, dan operasionalnya. Kebutuhan ini mencakup dua aspek utama, yaitu kebutuhan perangkat (baik keras maupun lunak) serta kebutuhan sistem dari sisi fungsional dan non-fungsional.

# Table ‎III-2. Table Analisis Kebutuhan

| Aspek Kebutuhan | Rincian Kebutuhan |
| --- | --- |
| Fungsional | · Registrasi & Login · Manajemen Kampanye · Pengguna · Pelacakan Donasi · Notifikasi · Laporan Aktivitas · Pemulihan Akun · Keamanan Akses |
| Non-Fungsional | · Ketersediaan 24/7, downtime ≤1% · Keandalan 99.9% · Antarmuka sederhana (usability) · Skalabilitas tinggi · Keamanan (HTTPS, enkripsi) · Waktu respon ≤2 detik · Dukungan multi-platform (Windows, Linux, macOS) |
| Perangkat | Perangkat Lunak : · Frontend: HTML, CSS · Backend: PHP (CodeIgniter 3) · Database: MySQL · API: REST API |
|  | Perangkat Keras : · Server: RAM 16GB, SSD 1TB · Admin: Laptop RAM 8GB · Pengguna: PC/smartphone |

# Perancangan

## Use Case Diagram

Gambar ‎III.2. Diagram Use Case

Use case diagram menggambarkan hubungan antara aktor (pengguna sistem) dengan fungsi-fungsi utama yang disediakan oleh sistem informasi donasi barang bekas berbasis web. Diagram ini membantu memahami bagaimana interaksi pengguna berlangsung dengan sistem berdasarkan peran masing-masing.

## Donatur

Donatur merupakan pengguna yang ingin menyumbangkan barang bekas melalui platform. Donatur memiliki akses terhadap beberapa fungsi utama, yaitu:

- Registrasi dan Login
- Pelacakan Donasi
- Notifikasi dan Laporan

## Lembaga Amal

Lembaga amal adalah pihak yang menerima, memverifikasi, dan menyalurkan donasi dari para donatur. Lembaga amal dapat menggunakan sistem untuk:

- Registrasi dan Login
- Pelacakan Donasi
- Notifikasi dan Laporan
- Buat Kampanye

## Admin

Admin bertugas mengelola sistem secara keseluruhan. Peran admin meliputi:

- Verifikasi Akun
- Menejemen Pengguna

Setiap aktor dalam sistem memiliki akses terhadap fitur yang sesuai dengan peran dan tanggung jawabnya. Donatur, lembaga amal, dan admin berinteraksi dengan sistem melalui fungsi-fungsi yang telah ditentukan, guna menjalankan proses donasi secara efektif. Beberapa fitur, seperti Pelacakan Donasi dan Notifikasi & Laporan, digunakan oleh lebih dari satu aktor, yaitu donatur dan lembaga amal, yang mencerminkan adanya proses kolaboratif dalam sistem. Sementara itu, admin memiliki kontrol penuh terhadap pengelolaan akses pengguna dan validasi identitas, guna memastikan keamanan dan integritas sistem secara menyeluruh.

## Class Diagram

Class diagram menggambarkan struktur sistem secara berorientasi objek, meliputi kelas-kelas utama, atribut, metode, dan relasi antar objek dalam sistem donasi barang bekas berbasis web.Gambar ‎III.3. Gambar Class Diagram

## Class user

Merepresentasikan pengguna sistem, baik donatur, lembaga amal, maupun admin. Atribut utamanya adalah userID, username, password, dan role, dengan metode login() dan logout().

## Class Campaign

Digunakan oleh lembaga amal untuk membuat kampanye donasi. Memiliki atribut campaignID, title, description, dan status, serta metode create() dan update().

## Class DonationItem

Mencatat barang yang didonasikan. Atribut yang digunakan meliputi itemID, name, quantity, dan condition, dengan metode add() dan update().

## Class Tracking

Digunakan untuk melacak status pengiriman barang donasi. Atributnya mencakup trackingID, status, dan deliveryDate, serta metode updateStatus().

Relasi antar kelas menunjukkan bahwa satu pengguna dapat membuat kampanye, kampanye memiliki beberapa barang donasi, dan tiap barang dapat dilacak status pengirimannya. Class diagram ini menjadi dasar penting dalam implementasi sistem.