3.3 Teknologi dan Arsitektur Sistem

Arsitektur sistem pada portal berita Kabar Jogja mengadopsi pola desain Model-View-Controller (MVC) yang secara inheren didukung oleh kerangka kerja Laravel. Pola arsitektur MVC secara sistematis memisahkan logika aplikasi menjadi tiga komponen utama untuk mempermudah pengembangan kode. Dalam operasional portal berita ini, alur pemrosesan data dimulai ketika seorang pembaca mengakses dan mengklik sebuah artikel. Permintaan HTTP tersebut pertama-tama diterima oleh lapisan Router yang berada pada direktori `routes/`. Rute yang dituju kemudian akan meneruskan permintaan peladen melalui pemeriksaan berlapis pada Middleware yang berpusat di direktori `app/Http/Middleware/` guna memastikan validitas keamanan dan otorisasi dari pengunjung. Setelah diotorisasi, rute mengirimkan sinyal kendali kepada lapisan Controller yang bermukim di dalam direktori `app/Http/Controllers/`. Kontroler di sini berfungsi sebagai otak logika yang akan memerintahkan lapisan Model pada `app/Models/` (misalnya model Article) untuk memanipulasi kueri dan mengekstraksi data naskah redaksi dari basis data. Begitu Model mengembalikan himpunan data yang valid, Kontroler akan langsung mengantarkannya ke lapisan antarmuka yang dinamakan View di dalam direktori `resources/views/`. Lapisan View inilah yang mentranslasikan abstraksi data artikel dan gambar menjadi struktur bahasa markah HTML final sebelum disajikan secara dinamis di layar peramban (browser) pembaca.

A. Justifikasi Pemilihan Teknologi

1. Laravel (PHP Framework)
Laravel adalah kerangka kerja pengembangan aplikasi web berbasis bahasa pemrograman PHP yang menonjolkan prinsip penulisan sintaks yang sangat ekspresif, rapi, dan elegan (Otwell, 2025). Kerangka kerja ini secara fungsional lebih unggul dan dipilih dibandingkan dengan CodeIgniter atau Symfony karena ekosistem Laravel telah dilengkapi perkakas orkestrasi prapaket (pre-packaged tools) seperti fitur Eloquent ORM dan modul antarmuka komando otomatis (Artisan) yang mempercepat siklus kerja (Aminudin, 2015). Untuk arsitektur portal berita Kabar Jogja, kapabilitas Eloquent ORM dari Laravel memiliki peran yang teramat krusial dalam menyederhanakan dan mengamankan pemrosesan kueri kompleks yang mempertautkan entitas puluhan ribu data artikel, kategori, relasi tag, hingga manajemen akses peran (Role-Based Access Control) tanpa mengkhawatirkan serangan injeksi.

2. MySQL (Database Management System)
MySQL merupakan sebuah peranti lunak sistem manajemen basis data relasional (RDBMS) yang mengadopsi bahasa kueri terstruktur (SQL) standar sebagai fondasi manipulasi datanya (Oracle, 2025). Bila dibandingkan dengan PostgreSQL yang kerap membutuhkan manuver peladen lebih rumit atau MongoDB yang murni berbasis non-relasional (NoSQL) sehingga berisiko menciptakan anomali inkonsistensi struktur data, MySQL jauh lebih direkomendasikan. Justifikasinya dilandasi pada fakta bahwa MySQL dan PHP merupakan standar perpaduan industri (LAMP/LEMP stack) yang terbukti mendemonstrasikan reliabilitas tingkat baca (read-heavy performance) yang sangat optimal (Pressman, 2015). Pola stabilitas kinerja ini sangat mutlak dibutuhkan oleh platform portal berita di mana frekuensi pembaca mengeksekusi kueri penayangan konten jauh lebih masif ketimbang proses penulis menyisipkan draf berita baru.

3. Tailwind CSS (Frontend Framework)
Tailwind CSS didefinisikan sebagai kerangka kerja penataan gaya (CSS utility-first) kontemporer yang merekayasa antarmuka elemen desain dengan menyematkan komposisi kelas utilitas tingkat dasar secara langsung pada baris kode HTML (Wathan, 2025). Berbanding terbalik dengan tradisi Bootstrap atau Foundation yang memaksa arsitek antarmuka terikat pada cetakan blok komponen kaku, Tailwind memberikan independensi radikal bagi pengembang untuk mendikte piksel per piksel purwarupa. Dalam konteks wajah portal berita, implementasi teknologi ini adalah kunci dari perancangan pengalaman visual UI/UX yang adaptif (responsive viewport) di aneka perangkat resolusi para pembaca. Utilitas kompilasinya yang tajam secara otomatis mengeliminasi kelas ukuran mati yang tak terpakai (unused CSS), sebuah keunggulan penunjang performa esensial bagi situs berita web modern.

4. Filament (Admin Panel Framework)
Filament adalah sebuah himpunan perkakas komprehensif (berbasis teknologi TALL stack) yang difungsikan untuk mempercepat konstruksi antarmuka manajemen administrasi berbasis Laravel (Filament, 2025). Pengadopsian Filament diprioritaskan ketimbang memprogram kerangka panel CMS secara manual seutuhnya dari awal lantaran Filament telah membekali fungsionalitas kompleks yang dituntut standar operasional industri media secara bawaan. Secara spesifik, kehadiran instrumen Filament menjawab langsung kebutuhan fungsional ruang redaktur; menciptakan tata ruang manajerial interaktif yang kohesif guna mengelola pemetaan matriks akses wewenang ganda (RBAC), memverifikasi alur kerja publikasi naskah (workflow validation), hingga memeriksa rincian riwayat perubahan log artikel dengan seketika tanpa keharusan membangun antarmuka dari landasan nol.

B. Tabel Spesifikasi Teknologi

| No | Teknologi | Versi | Fungsi dalam Sistem |
|:--:|:---|:---|:---|
| 1 | PHP | ^8.2 | Bahasa pemrograman _server-side_ utama pemroses komputasi. |
| 2 | Laravel Framework | ^12.0 | Kerangka kerja pengembangan sistem pola arsitektur MVC utama. |
| 3 | Filament | ^4.8.5 | Pustaka kerangka antarmuka pembangun dasbor administratif (CMS). |
| 4 | Intervention Image | ^3.11 | Pustaka manipulasi dan optimasi kompresi pemuatan berkas gambar web. |
| 5 | Laravel Octane | ^2.13 | Modul peningkat performa dan penanganan konkurensi berbasis _FrankenPHP_. |
| 6 | Tailwind CSS | ^4.1.16 | Kerangka kerja _styling_ CSS dan perancangan tata letak antarmuka. |
| 7 | Vite | ^7.0.4 | Perkakas pengompilasi dan pembangun (bundler) aset statis antarmuka. |
| 8 | MySQL | 8.0 | Sistem manajemen basis data utama penyimpan relasional entitas berita. |
