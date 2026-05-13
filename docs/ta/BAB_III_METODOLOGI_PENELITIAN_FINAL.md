# BAB III METODOLOGI PENELITIAN

Bab ini menguraikan metodologi penelitian dan kerangka kerja konseptual yang digunakan untuk merestrukturisasi sistem manajemen konten (CMS) pada portal berita Kabar Jogja. Sebagaimana telah dirumuskan pada Bab I, permasalahan utama yang dihadapi oleh redaksi adalah ketiadaan kontrol publikasi yang terpusat serta redundansi akses penulis yang berisiko pada ketidakakuratan rilis informasi. Oleh karena itu, bab ini akan membedah secara terstruktur tahapan penyelesaian masalah tersebut, mulai dari pemilihan model pengembangan perangkat lunak, ekstraksi analisis kebutuhan fungsional dan non-fungsional, pembenaran atas pemilihan teknologi, hingga perancangan arsitektur basis data relasional. Seluruh tahapan perancangan ini bermuara pada kesiapan implementasi *Role-Based Access Control* (RBAC) yang presisi untuk memastikan tata kelola alur kerja (workflow) redaksi berjalan secara aman, terstruktur, dan efisien.

## 3.1 Metode Pengembangan Sistem

Pengembangan sistem manajemen konten pada portal berita Kabar Jogja dalam penelitian ini diimplementasikan menggunakan metodologi Rapid Application Development (RAD). Menurut Roger S. Pressman dalam bukunya Software Engineering: A Practitioner's Approach, metodologi RAD merupakan model proses pengembangan perangkat lunak secara inkremental yang menekankan pada siklus pengembangan yang sangat pendek guna menghasilkan sistem fungsional berkualitas tinggi secara cepat. Hal ini didukung oleh pandangan Ian Sommerville dalam Software Engineering yang menyatakan bahwa pendekatan pengembangan cepat sangat sesuai untuk sistem interaktif dan aplikasi bisnis berbasis web yang kebutuhan spesifiknya sering kali baru teridentifikasi secara presisi ketika pengguna mulai berinteraksi dengan purwarupa antarmuka. Pemilihan metode RAD pada penelitian ini sangat tepat dan beralasan kuat, mengingat pengembangan bertumpu pada penggunaan kerangka kerja PHP Laravel yang dipadukan dengan panel administrasi Filament. Pustaka Filament pada dasarnya dirancang secara khusus sebagai instrumen RAD untuk membangun antarmuka administrasi (admin panel) yang kompleks dengan meminimalisasi penulisan kode repetitif (boilerplate code). Kombinasi tumpukan teknologi tersebut memungkinkan implementasi fitur Role-Based Access Control (RBAC) serta integrasi alur kerja (workflow) keredaksian dapat diselesaikan dalam rentang waktu yang terukur tanpa mengorbankan stabilitas fungsionalitas inti aplikasi.

Metodologi RAD umumnya terdiri dari empat tahapan utama yang dapat dipetakan secara empiris terhadap struktur dan riwayat pengembangan pada repositori proyek ini. Tahapan pertama adalah Perencanaan Kebutuhan (Requirements Planning), di mana analisis terhadap permasalahan redundansi kode dan ketiadaan kontrol publikasi penulis yang dibahas pada Bab I diterjemahkan menjadi spesifikasi teknis. Bukti konkret dari fase ini terlihat pada direktori dokumentasi kustom (docs/ta/) yang memuat rincian arsitektur, pemodelan Unified Modeling Language (UML), serta penyusunan skenario pengujian Black Box Testing sebagaimana yang menjadi landasan teori pada Bab II. Tahapan kedua, yaitu Desain Pengguna (User Design), direalisasikan melalui perancangan purwarupa antarmuka (UI/UX) menggunakan peranti lunak Figma, yang kemudian ditranslasikan secara struktural ke dalam arsitektur sistem. Pemisahan komponen visual ini tervalidasi pada organisasi struktur proyek Laravel yang menempatkan berkas templat (blade views) di dalam direktori resources/ serta konfigurasi instrumen antarmuka di dalam direktori app/Filament/. 

Tahapan ketiga dari metode RAD adalah fase Konstruksi (Construction), yang karakteristik inkrementalnya sangat tercermin pada riwayat eksekusi dan pengelolaan berkas migrasi basis data (database migrations) dalam direktori database/migrations/. Pembuatan skema basis data tidak dilakukan secara serentak dalam satu waktu layaknya model sekuensial, melainkan dieksekusi secara bertahap menyesuaikan fokus pengembangan purwarupa fungsional. Proses ini diawali dengan pembuatan entitas dasar seperti tabel pengguna, artikel, dan kategori pada bulan Oktober tahun sebelumnya, lalu dilanjutkan dengan penguatan sistem sesi (sessions) dan passkeys pada bulan Februari. Proses konstruksi mencapai puncak iterasi utamanya pada kurun waktu bulan April hingga Mei melalui implementasi infrastruktur RBAC yang melibatkan tabel peran (roles), hak akses (permissions), dan tabel perantara pivot, beserta penyematan modul rekam jejak aktivitas (audit logs) untuk mendukung perombakan CMS secara menyeluruh. Tahapan terakhir dalam siklus ini adalah Peralihan (Cutover), yang mencakup pengujian komprehensif dan persiapan rilis. Bukti nyata dari fase peralihan ini dapat diobservasi pada ketersediaan direktori tests/ yang memuat skrip pengujian otomatis menggunakan kerangka kerja Pest PHP, serta kehadiran direktori docker/ dan skrip otomatisasi peladen (start.sh) guna menjamin konsistensi lingkungan produksi ketika sistem siap diterapkan oleh tim redaksi Kabar Jogja.

Pada akhirnya, penerapan metodologi Rapid Application Development secara keseluruhan memastikan bahwa luaran dari penelitian ini mampu memenuhi standar kualitas mutu akademis maupun operasional teknis perangkat lunak. Penggunaan metode RAD secara eksplisit mendukung penyelesaian masalah ketiadaan sistem verifikasi editorial dengan memfasilitasi integrasi perlindungan akses (gates dan policies Laravel) secara cepat, aman, dan modular. Dengan metodologi ini, sistem yang dihasilkan tidak hanya berhasil menuntaskan objektif restrukturisasi manajemen konten berbasis pembatasan peran pengguna, melainkan juga dibuktikan melalui struktur kode yang sangat mudah dipelihara (maintainable), tahan terhadap potensi celah kegagalan berkat integrasi pengujian berlapis, serta siap untuk mengakomodasi skalabilitas kebutuhan pemrosesan informasi publik dalam lingkup PT Reksa Birama Media di masa mendatang.

Setelah kerangka metodologi *Rapid Application Development* (RAD) ditetapkan sebagai landasan filosofis dan praktis pengembangan sistem, langkah krusial selanjutnya adalah mendefinisikan rincian fungsionalitas aplikasi itu sendiri. Spesifikasi perangkat lunak operasional ini perlu diterjemahkan ke dalam parameter analisis kebutuhan sistem guna memastikan setiap instrumen yang dibangun selaras dengan hierarki otorisasi kendali mutu redaksional.

## 3.2 Analisis Kebutuhan Sistem

Analisis kebutuhan sistem merupakan tahapan krusial untuk memastikan bahwa perangkat lunak yang dibangun selaras dengan spesifikasi fungsional dan non-fungsional proyek. Berdasarkan hasil pemindaian struktur repositori, konfigurasi rute, logika kontroler, serta relasi basis data pada kerangka kerja Laravel yang digunakan, kebutuhan sistem portal berita Kabar Jogja dijabarkan secara rinci ke dalam tiga elemen utama, yaitu kebutuhan fungsional, kebutuhan non-fungsional, dan karakteristik pengguna.

**A. Kebutuhan Fungsional (Functional Requirements)**

Kebutuhan fungsional mendeskripsikan kapabilitas dasar dan proses interaktif yang mutlak harus difasilitasi oleh sistem. Merujuk pada pemetaan rute publik (web.php dan api.php) serta rute internal administrasi, kebutuhan ini diklasifikasikan berdasarkan batasan peran pengguna.

Kelompok Pengunjung atau Guest:
1. FR-01: Sistem harus dapat menampilkan halaman beranda utama yang memuat daftar berita terbaru dan struktur tajuk utama (headline) secara terpusat.
2. FR-02: Sistem harus dapat memproses pencarian artikel berita secara global dan mengembalikan data rekomendasi kata kunci secara dinamis.
3. FR-03: Sistem harus dapat merender dan menampilkan keseluruhan isi dari konten artikel berita spesifik berdasarkan identitas tautan unik (slug).
4. FR-04: Sistem harus dapat melakukan pemfilteran dan menampilkan daftar artikel yang diurutkan spesifik berdasarkan parameter kategori tertentu.
5. FR-05: Sistem harus dapat melakukan ekstraksi dan penayangan kumpulan artikel berita yang memiliki keterikatan terhadap label atau tag tertentu.
6. FR-06: Sistem harus dapat merekam kalkulasi analitik keterbacaan (read completeness) secara komprehensif ketika pembaca telah menyelesaikan pembacaan konten artikel.
7. FR-07: Sistem harus dapat mencatat impresi tayangan iklan (ad view) dan merekam jejak interaksi klik (ad click) dari pengunjung untuk kepentingan komersial.

Kelompok Pengguna Terdaftar (Penulis):
8. FR-08: Sistem harus dapat memberikan otentikasi masuk sesi yang aman bagi kru redaksi, baik menggunakan kata sandi reguler maupun kunci akses otentikasi pihak ketiga.
9. FR-09: Sistem harus dapat memfasilitasi pembuatan draf artikel baru yang mencakup elemen fundamental seperti judul, isi teks, aset media gambar, serta penetapan kategori dan tag.
10. FR-10: Sistem harus dapat mengeksekusi perpindahan status alur kerja (workflow) berita dari bentuk draf menjadi status pengajuan (submitted) kepada penyunting.

Kelompok Administrator dan Editor:
11. FR-11: Sistem harus dapat menyajikan panel dasbor administratif (CMS) yang secara dinamis menyesuaikan menu berdasarkan otoritas yang tertanam dalam peran (role middleware).
12. FR-12: Sistem harus dapat memberikan kewenangan kepada penyunting untuk menetapkan status persetujuan (approve) maupun penolakan (reject) disertai fitur pencatatan alasan revisi pada naskah berita.
13. FR-13: Sistem harus dapat mengeksekusi pencatatan riwayat perubahan (audit trail) secara sistematis untuk setiap aktivitas penambahan, penyuntingan, maupun penghapusan entitas data.
14. FR-14: Sistem harus dapat memfasilitasi administrator dalam mengelola hierarki peran (Role-Based Access Control) dan menugaskan hak akses (permissions) secara terpusat kepada masing-masing akun pekerja redaksi.

**B. Kebutuhan Non-Fungsional (Non-Functional Requirements)**

Kebutuhan non-fungsional berfokus pada kualitas jaminan mutu sistem yang melingkupi performa, keamanan, hingga skalabilitas perangkat lunak.

1. NFR-01 (Performance): Sistem harus mampu menangani tingkat kepadatan lalu lintas akses yang tinggi dengan waktu respons pemuatan halaman yang sangat singkat. Stabilitas performa ini dipastikan melalui integrasi pustaka Laravel Octane dengan runtime FrankenPHP yang berfungsi memaksimalkan siklus hidup eksekusi aplikasi di lingkungan produksi.
2. NFR-02 (Security): Sistem harus dapat melindungi integritas basis data dari potensi penyusupan formulir serta eskalasi hak akses ilegal. Keamanan tersebut dijamin secara hierarkis melalui middleware auth, perlindungan eksploitasi manipulasi lintas situs (CSRF Protection) bawaan Laravel, otorisasi Role-Based Access Control (RBAC), serta penyematan ekstensi Filament Breezy untuk otentikasi multi-faktor.
3. NFR-03 (Usability): Sistem harus menyajikan tata letak visual yang ergonomis, mudah dioperasikan, dan adaptif (responsive) pada layar resolusi berukuran kecil hingga besar. Pemenuhan kebutuhan antarmuka ini disokong penuh oleh utilitas Tailwind CSS 4 pada sisi pengunjung publik, serta struktur komponen antarmuka bawaan pustaka Filament pada panel sisi redaksi.
4. NFR-04 (Maintainability): Sistem harus memiliki struktur fondasi kode yang kohesif agar proses perbaikan galat atau ekspansi fungsional di kemudian hari dapat dikerjakan secara modular tanpa mengintervensi ekosistem secara utuh. Indikator pemeliharaan ini dijawab oleh kedisiplinan perancangan arsitektur Model-View-Controller (MVC) standar Laravel, struktur riwayat migrasi basis data yang berurut, serta ketersediaan pustaka inspeksi memori Laravel Telescope.
5. NFR-05 (Compatibility): Sistem dituntut untuk mampu merender aset grafis maupun elemen interaktif secara ekuivalen pada pelbagai jenis peramban (browser) modern. Jaminan komparabilitas antarmuka ini dicapai melalui pemanfaatan mesin pengompilasi Vite dan PostCSS yang menyatukan (bundling) aset statis ke dalam format standar universal web yang efisien.

**C. Analisis Pengguna (User Analysis)**

Analisis profil pengguna memetakan batasan wewenang dan tingkat kecakapan aktor yang akan mengoperasikan aplikasi berdasarkan lapisan otorisasi (middleware) yang terdefinisi pada logika bisnis.

1. Pengunjung Portal (Guest)
Pengunjung mewakili entitas masyarakat pembaca umum yang mengakses informasi berita harian secara nirkata-sandi. Tingkat literasi digital pengguna pada kelompok ini sangat bervariasi, membentang dari tingkat pemula hingga mahir. Tujuan interaksi fundamental mereka adalah memfilter, mencari, dan mengonsumsi teks atau multimedia jurnalistik yang terkini secara pragmatis. Frekuensi interaksi pengguna di kelas ini sangat tinggi yang terjadi setiap hari, namun dengan rentang durasi sesi (session time) kunjungan pembacaan yang relatif sangat singkat di setiap kliknya.

2. Penulis Berita (Writer / Pengguna Terdaftar)
Kategori penulis merujuk pada staf kontributor konten atau jurnalis lapangan di lingkup internal Kabar Jogja. Pengguna di kelas ini diproyeksikan memiliki tingkat literasi teknis yang moderat, mengingat jam terbang mereka dalam mengoperasikan peranti pengolah kata dan formulir unggah berkas berbasis daring. Tujuan utama interaksi harian mereka terpusat pada penyusunan redaksi naskah berwujud draf, mengunggah aset dokumentasi pendukung, serta memicu pengajuan dokumen (submit) ke antrean meja redaktur pelaksana. Frekuensi interaksi kelompok ini dinilai sangat aktif dan repetitif karena berkaitan secara langsung dengan produksi liputan reguler.

3. Penyunting Naskah (Editor)
Penyunting naskah merupakan entitas kontrol kualitas (quality control) manajerial di lini tengah yang dipersyaratkan memiliki keahlian literasi digital tingkat menengah hingga mahir. Secara logis, mereka menguasai taksonomi data konten visual maupun tertulis. Tujuan pokok pada saat mereka mengeksekusi sistem adalah guna membedah antrean tulisan gubahan penulis, menerapkan penyuntingan leksikal, melampirkan catatan revisi kolaboratif, serta secara definitif menetapkan status alur kerja (workflow) menjadi tervalidasi siap tayang. Tingkat frekuensi akses bersifat konstan dan ritmis, disesuaikan dengan pola pemantauan jadwal penayangan antrean berita.

4. Administrator Sistem (Admin)
Administrator adalah hierarki wewenang absolut yang diperuntukkan secara khusus bagi pengelola teknologi informasi (IT Support) atau manajer inti redaksi. Tingkat kapabilitas komputasi mereka diwajibkan dalam persentil tertinggi. Tujuan fundamental eksistensi akses administrator ini difokuskan pada pengoperasian arsitektur inti situs yang dilarang dijangkau publik, mengendalikan kendali mutlak matriks Role-Based Access Control (RBAC) pada setiap awak portal, memantau riwayat rekaman pergerakan aktivitas melalui jejak rekam (audit trails), serta meluruskan galat sistematis jika diperlukan. Frekuensi penggunaan tergolong sangat rendah bila ditakar dari operasional penayangan rutinan, dikarenakan utilitas modul ini baru didayagunakan tatkala merespons pemeliharaan struktural atau proses orientasi karyawan.

Dengan terpetakannya seluruh elemen fungsional (FR) dan non-fungsional (NFR) berdasarkan profil penggunanya, fondasi teknis berikutnya yang harus diformulasikan adalah infrastruktur teknologi pendukung. Pemilihan spesifikasi kerangka kerja lunak dan arsitektur peladen yang presisi akan menentukan sejauh mana kapabilitas kontrol akses dan beban performa baca dapat diakomodasi.

## 3.3 Teknologi dan Arsitektur Sistem

Arsitektur sistem pada portal berita Kabar Jogja mengadopsi pola desain Model-View-Controller (MVC) yang secara inheren didukung oleh kerangka kerja Laravel. Pola arsitektur MVC secara sistematis memisahkan logika aplikasi menjadi tiga komponen utama untuk mempermudah pengembangan kode. Dalam operasional portal berita ini, alur pemrosesan data dimulai ketika seorang pembaca mengakses dan mengklik sebuah artikel. Permintaan HTTP tersebut pertama-tama diterima oleh lapisan Router yang berada pada direktori `routes/`. Rute yang dituju kemudian akan meneruskan permintaan peladen melalui pemeriksaan berlapis pada Middleware yang berpusat di direktori `app/Http/Middleware/` guna memastikan validitas keamanan dan otorisasi dari pengunjung. Setelah diotorisasi, rute mengirimkan sinyal kendali kepada lapisan Controller yang bermukim di dalam direktori `app/Http/Controllers/`. Kontroler di sini berfungsi sebagai otak logika yang akan memerintahkan lapisan Model pada `app/Models/` (misalnya model Article) untuk memanipulasi kueri dan mengekstraksi data naskah redaksi dari basis data. Begitu Model mengembalikan himpunan data yang valid, Kontroler akan langsung mengantarkannya ke lapisan antarmuka yang dinamakan View di dalam direktori `resources/views/`. Lapisan View inilah yang mentranslasikan abstraksi data artikel dan gambar menjadi struktur bahasa markah HTML final sebelum disajikan secara dinamis di layar peramban (browser) pembaca.

**A. Justifikasi Pemilihan Teknologi**

**1. Laravel (PHP Framework)**
Laravel adalah kerangka kerja pengembangan aplikasi web berbasis bahasa pemrograman PHP yang menonjolkan prinsip penulisan sintaks yang sangat ekspresif, rapi, dan elegan (Otwell, 2025). Kerangka kerja ini secara fungsional lebih unggul dan dipilih dibandingkan dengan CodeIgniter atau Symfony karena ekosistem Laravel telah dilengkapi perkakas orkestrasi prapaket (pre-packaged tools) seperti fitur Eloquent ORM dan modul antarmuka komando otomatis (Artisan) yang mempercepat siklus kerja (Aminudin, 2015). Untuk arsitektur portal berita Kabar Jogja, kapabilitas Eloquent ORM dari Laravel memiliki peran yang teramat krusial dalam menyederhanakan dan mengamankan pemrosesan kueri kompleks yang mempertautkan entitas puluhan ribu data artikel, kategori, relasi tag, hingga manajemen akses peran (Role-Based Access Control) tanpa mengkhawatirkan serangan injeksi.

**2. MySQL (Database Management System)**
MySQL merupakan sebuah peranti lunak sistem manajemen basis data relasional (RDBMS) yang mengadopsi bahasa kueri terstruktur (SQL) standar sebagai fondasi manipulasi datanya (Oracle, 2025). Bila dibandingkan dengan PostgreSQL yang kerap membutuhkan manuver peladen lebih rumit atau MongoDB yang murni berbasis non-relasional (NoSQL) sehingga berisiko menciptakan anomali inkonsistensi struktur data, MySQL jauh lebih direkomendasikan. Justifikasinya dilandasi pada fakta bahwa MySQL dan PHP merupakan standar perpaduan industri (LAMP/LEMP stack) yang terbukti mendemonstrasikan reliabilitas tingkat baca (read-heavy performance) yang sangat optimal (Pressman, 2015). Pola stabilitas kinerja ini sangat mutlak dibutuhkan oleh platform portal berita di mana frekuensi pembaca mengeksekusi kueri penayangan konten jauh lebih masif ketimbang proses penulis menyisipkan draf berita baru.

**3. Tailwind CSS (Frontend Framework)**
Tailwind CSS didefinisikan sebagai kerangka kerja penataan gaya (CSS utility-first) kontemporer yang merekayasa antarmuka elemen desain dengan menyematkan komposisi kelas utilitas tingkat dasar secara langsung pada baris kode HTML (Wathan, 2025). Berbanding terbalik dengan tradisi Bootstrap atau Foundation yang memaksa arsitek antarmuka terikat pada cetakan blok komponen kaku, Tailwind memberikan independensi radikal bagi pengembang untuk mendikte piksel per piksel purwarupa. Dalam konteks wajah portal berita, implementasi teknologi ini adalah kunci dari perancangan pengalaman visual UI/UX yang adaptif (responsive viewport) di aneka perangkat resolusi para pembaca. Utilitas kompilasinya yang tajam secara otomatis mengeliminasi kelas ukuran mati yang tak terpakai (unused CSS), sebuah keunggulan penunjang performa esensial bagi situs berita web modern.

**4. Filament (Admin Panel Framework)**
Filament adalah sebuah himpunan perkakas komprehensif (berbasis teknologi TALL stack) yang difungsikan untuk mempercepat konstruksi antarmuka manajemen administrasi berbasis Laravel (Filament, 2025). Pengadopsian Filament diprioritaskan ketimbang memprogram kerangka panel CMS secara manual seutuhnya dari awal lantaran Filament telah membekali fungsionalitas kompleks yang dituntut standar operasional industri media secara bawaan. Secara spesifik, kehadiran instrumen Filament menjawab langsung kebutuhan fungsional ruang redaktur; menciptakan tata ruang manajerial interaktif yang kohesif guna mengelola pemetaan matriks akses wewenang ganda (RBAC), memverifikasi alur kerja publikasi naskah (workflow validation), hingga memeriksa rincian riwayat perubahan log artikel dengan seketika tanpa keharusan membangun antarmuka dari landasan nol.

**B. Tabel Spesifikasi Teknologi**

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

Pemahaman komprehensif mengenai arsitektur MVC pada Laravel beserta ekosistem teknologi di sekitarnya menjadi fondasi material dari perangkat lunak ini. Guna mentranslasikan spesifikasi teknis tersebut ke dalam operasional interaktif, tahapan selanjutnya adalah merumuskan perancangan sistem yang melibatkan skenario aliran aktivitas pengguna hingga hierarki relasional penyimpanan datanya.

## 3.4 Perancangan Sistem

Bagian ini menguraikan arsitektur internal sistem portal berita Kabar Jogja, yang dirancang berbasis kerangka kerja Laravel. Pemodelan fungsional, aliran aktivitas interaktif, rekayasa basis data, dan rancangan visual antarmuka dijabarkan secara rinci untuk memastikan sistem dapat mengatasi kompleksitas operasional CMS editorial secara andal.

**A. Pemodelan Fungsional (Use Case Diagram)**

Pemetaan fungsional interaksi perangkat lunak diklasifikasikan ke dalam tiga entitas aktor pengguna dengan wewenang yang berbeda. Rincian deskripsi fungsionalitas disajikan pada daftar berikut:

1. UC-01 | Membaca Berita | Pengunjung | Mengakses dan membaca halaman artikel berita secara utuh. | Pengunjung berada di beranda situs atau halaman kategori. | Sistem menampilkan antarmuka artikel beserta atribut metadata dan mencatat analitik _view_.
2. UC-02 | Mencari Berita | Pengunjung | Menggunakan modul pencarian untuk mengekstraksi berita berdasarkan kata kunci. | Pengunjung memasukkan teks di bilah penelusuran. | Sistem mengembalikan daftar artikel yang beririsan dengan kata kunci kueri.
3. UC-03 | Mengelola Draf Berita | Penulis | Menciptakan, memperbarui, dan menyimpan naskah berita mentah. | Penulis telah lolos otentikasi (login) ke panel dasbor CMS. | Draf naskah tersimpan secara utuh di basis data dengan penanda status '_draft_'.
4. UC-04 | Mengajukan Publikasi | Penulis | Mengirimkan draf berita ke meja redaksi untuk dilakukan moderasi kelayakan. | Draf artikel telah rampung dan terisi parameter esensialnya. | Penanda status artikel berubah secara sistematis menjadi '_submitted_'.
5. UC-05 | Moderasi Naskah | Redaktur | Melakukan pratinjau naskah kontributor, memberikan rincian revisi, menyetujui, atau menolaknya. | Draf artikel berada pada antrean peninjauan berstatus '_submitted_'. | Status naskah beralih menjadi '_approved_' atau '_rejected_' beserta lampiran rekam catatan penyunting.
6. UC-06 | Kelola Otorisasi Akses (RBAC) | Administrator | Menentukan kapabilitas modul sistem yang boleh diakses masing-masing jenjang staf. | Administrator berada pada bilah pengaturan otoritas CMS. | Konfigurasi pemetaan matriks hak akses dan peran (roles) pengguna diperbarui secara absolut.

Diagram Use Case portal berita Kabar Jogja memetakan secara gamblang interaksi fungsional antara tiga aktor utama, yakni Pengunjung, Penulis, serta jajaran Redaktur/Administrator, dengan batasan otoritas yang telah dikonfigurasi melalui intervensi lapisan middleware Laravel. Pengunjung sebagai aktor eksternal memiliki privilese absolut pada antarmuka publik untuk mengeksplorasi etalase beranda, meramban artikel lintas rubrik kategori, serta mendayagunakan instrumen pencarian tanpa tendensi kewajiban otentikasi. Di lini operasional internal, Penulis merepresentasikan aktor terotentikasi tingkat pertama yang wilayah kerjanya dibatasi secara eksklusif pada lini produksi konten; mencakup pengonsepan draf berita tekstual maupun visual, penetapan parameter taksonomi tag, hingga eskalasi pengajuan draf menuju tahap peninjauan. Pada tingkat otoritas vertikal tertinggi, Redaktur dan Administrator memegang hak prerogatif (quality control) atas daur hidup sistem seutuhnya. Redaktur diberikan instrumen moderasi mutlak guna mengelola presisi transisi alur kerja (workflow) redaksional, sementara Administrator secara teknis mengendalikan tuas infrastruktur arsitektur Role-Based Access Control (RBAC), memonitor jejak pelacakan (audit trail), dan memastikan tidak terjadi penyalahgunaan privilese di segala titik eksekusi.

**B. Pemodelan Alur Aktivitas (Activity Diagram)**

Guna memvisualisasikan mekanika internal yang kompleks, berikut diuraikan rincian alur kerja dari dua sistem operasi fundamental di dalam perangkat lunak:

1. Alur Kerja Publikasi Editorial (Article Workflow)
- Titik Awal (Start): Penulis menekan perintah pemicu "Ajukan Publikasi" (Submit) pada dasbor CMS.
- Aksi Eksekusi 1: Sistem mengubah flag parameter naskah dari '_draft_' menjadi '_submitted_'.
- Aksi Eksekusi 2: Naskah ditransmisikan dan dimunculkan ke dalam antrean (queue) meja Redaktur.
- Titik Keputusan (Decision Diamond): Redaktur melakukan validasi terhadap kelayakan naskah berita.
  - Alur [Penolakan / Butuh Revisi]: 
    - Aksi Eksekusi 3: Redaktur menyisipkan narasi perbaikan pada kolom 'revision_notes'.
    - Aksi Eksekusi 4: Sistem mengembalikan status artikel ke wujud '_rejected_'.
    - Titik Akhir (End): Alur dikembalikan secara putar balik ke dasbor Penulis untuk direkonstruksi.
  - Alur [Persetujuan Kelayakan]:
    - Aksi Eksekusi 5: Redaktur menekan persetujuan. Sistem memodifikasi status secara definitif menjadi '_approved_'.
    - Aksi Eksekusi 6: Sistem menyuntikkan stempel waktu pada parameter 'published_at'.
- Aksi Eksekusi 7: Pustaka sistem merender artikel tersebut secara langsung (_live_) ke etalase publik antarmuka situs.
- Titik Akhir (End): Artikel valid, terpampang, dan dapat mulai dikonsumsi oleh lalu lintas Pengunjung.

2. Alur Otentikasi Lanjut Kredensial Redaksi
- Titik Awal (Start): Staf internal redaksi mengakses peramban pada bilah antarmuka rute '/admin/login'.
- Aksi Eksekusi 1: Staf melakukan input kombinasi surat elektronik dan konstelasi kata sandi.
- Titik Keputusan 1 (Validitas Kredensial):
  - Alur [Data Tidak Cocok]: Sistem memunculkan interupsi peringatan penolakan akses. (End)
  - Alur [Data Valid]: Sistem melanjutkan pemeriksaan kapabilitas Multi-Factor Authentication (MFA).
- Titik Keputusan 2 (Status Ekstensi MFA/Passkeys Aktif?):
  - Alur [MFA Pasif]: Sistem merilis otoritas token sesi secara langsung. (Lanjut ke Aksi Eksekusi 3)
  - Alur [MFA Aktif]: Perangkat lunak menangguhkan transisi dan memunculkan jendela interupsi verifikasi dua lapis tingkat lanjut.
    - Aksi Eksekusi 2: Staf menginput token pemindai biometrik atau kode generator numerik.
    - Titik Keputusan 3 (Otentisitas MFA Valid?):
      - Opsi [Ditolak]: Akses langsung digugurkan. (End)
      - Opsi [Diterima]: Melanjutkan siklus izin akses.
- Aksi Eksekusi 3: Perangkat lunak meregenerasi penanda identitas lapisan perlindungan (_session guard_).
- Titik Akhir (End): Staf diterbangkan secara aman masuk menembus pertahanan lapisan dasbor CMS administratif.

**C. Perancangan Skema Basis Data (Entity Relationship Diagram)**

Ekstraksi struktur riwayat migrasi basis data mendefinisikan rancangan hierarki penyimpanan entitas sebagai berikut:

1. Tabel: `users`
   - Atribut: id (Primary Key, BigInt), name (String), email (String), password (String), remember_token (String), created_at (Timestamp).
2. Tabel: `categories`
   - Atribut: id (Primary Key, BigInt), name (String), slug (String), created_at (Timestamp).
3. Tabel: `tags`
   - Atribut: id (Primary Key, BigInt), name (String), slug (String), created_at (Timestamp).
4. Tabel: `articles`
   - Atribut: id (Primary Key, BigInt), title (String), slug (String), content (LongText), image (String), status (Enum), category_id (Foreign Key, BigInt), user_id (Foreign Key, BigInt), published_at (Timestamp), revision_notes (Text).
5. Tabel Pivot: `article_tag`
   - Atribut: article_id (Foreign Key, BigInt), tag_id (Foreign Key, BigInt).
6. Tabel: `roles` (Infrastruktur RBAC)
   - Atribut: id (Primary Key, BigInt), name (String), guard_name (String).

Deskripsi Relasional Entitas:
- Entitas `users` memiliki relasi One-to-Many dengan entitas `articles` melalui foreign key `user_id`.
- Entitas `categories` memiliki relasi One-to-Many dengan entitas `articles` melalui foreign key `category_id`.
- Entitas `articles` memiliki relasi Many-to-Many dengan entitas `tags` melalui tabel perantara _pivot_ `article_tag` menggunakan komposit foreign key `article_id` dan `tag_id`.

Perancangan basis data pada portal berita Kabar Jogja dibangun secara relasional dengan menempatkan entitas `articles` sebagai sumbu pusat transaksi informasi yang menghubungkan entitas pekerja redaksional dengan pemetaan pengelompokan taksonomi konten. Skema tingkat tinggi ini dirancang menggunakan arsitektur pemetaan Object-Relational Mapping (ORM) dari komponen Eloquent bawaan Laravel yang mendikte integritas pertautan data antar-tabel secara tegas. Pada fondasi utamanya, struktur arsitektur kategori berita direpresentasikan secara kaku melalui definisi relasi One-to-Many mutlak yang menghubungkan entitas `categories` terhadap `articles`, yang memastikan tata kelola klasifikasi rubrik tunggal tidak akan terdistorsi dan tumpang tindih. Sementara itu, untuk mengakomodasi fleksibilitas taksonomi pendamping secara mikro, diimplementasikan pertalian Many-to-Many di antara entitas `articles` dengan metadata entitas `tags` melalui penanaman tabel perantara (pivot table) `article_tag`. Tingkat kepemilikan dan autentisitas konten juga dijaga dengan ketat melalui relasi fundamental One-to-Many dari entitas `users` terhadap himpunan `articles`, memastikan setiap goresan draf berita dapat dilacak secara transparan (auditabilitas absolut) terhubung pada satu penulis spesifik.

**D. Perancangan Visual Antarmuka (Interface Design Overview)**

Pemetaan antarmuka dirancang untuk membagi fokus ergonomi pengguna (UI/UX) pada sisi konsumsi (publik) dan sisi manajerial (CMS), mencakup desain layar fundamental berikut:

1. Halaman Beranda (Public Homepage)
Halaman ini dirancang menggunakan struktur tata letak kolom grid yang responsif guna menyajikan sorotan tajuk berita utama (headline) secara masif dan sentral di bagian paling atas. Matriks data yang diekspos meliputi gambar dimensi keluku (thumbnail), cetak tebal judul berita, nama label kategori, dan sepenggal paragraf pembuka artikel (excerpt) yang dirancang psikologis untuk memicu interaksi awal atau klik dari pengunjung portal.

2. Halaman Eksplorasi Detail Artikel (Article View)
Layar antarmuka ini terisolasi dan difokuskan mutlak pada esensi keterbacaan (readability), di mana formasi teks narasi diletakkan secara sentral dengan penghilangan elemen visual yang berpotensi menjadi distraksi di batas sampingnya. Layar krusial ini membedah metadata publikasi secara lengkap mencakup rincian waktu tayang, identitas nama penulis, susunan tagar linier, serta merender jalinan bongkahan paragraf dan susupan galeri foto/aset visual penunjang dalam balutan resolusi tertingginya.

3. Halaman Dasbor Pengendali Administrator (CMS Dashboard)
Satu-satunya layar yang berperan layaknya pusat komando bagi pengguna taraf manajerial, dicitrakan dengan fitur manipulasi navigasi menu sisi (sidebar) yang tersembunyi atau mekar secara dinamis selaras dengan ekuivalensi level otorisasi akses pegawainya. Elemen metrik operasional yang disuguhkan membentang dari deretan rekapitulasi ringkasan hitung mundur artikel tertunda, matriks statistik volume data total aplikasi, hingga tabel rincian kronologi pergeseran operasi (logs) riwayat penyuntingan CMS.

4. Formulir Ruang Rakit Artikel (Article Form Editor)
Perangkat komponen formulir visual ini dirancang sangat ergonomis berlandaskan prinsip pendekatan modifikasi seketika (What You See Is What You Get) atau WYSIWYG yang terintegrasi secara utuh untuk menunjang ritme penulisan jurnalistik. Komposisi struktur halamannya memuat baris masukan teks esensial perihal judul, selektor kaskade pemetik ranah kategori (dropdown menu), tuas transisi status alur perpindahan naskah editorial (submit/approve action), lengkap beserta komponen kotak dialog pemaparan cacatan evaluatif dan perintah revisi dari pimpinan dewan redaksi.

Keseluruhan uraian komprehensif pada Bab III ini telah meletakkan cetak biru (blueprint) perancangan yang esensial bagi arsitektur restrukturisasi portal berita Kabar Jogja. Mulai dari penetapan RAD sebagai fondasi metodologis adaptif, rincian hierarki kebutuhan berbasis peran, injeksi teknologi kontemporer Laravel dan Filament, hingga artikulasi skema ERD yang mengokohkan fondasi integritas manajemen konten. Konsep yang telah terstrukrisasi secara saksama ini dipersiapkan secara absolut guna memandu fasa eksekusi konstruksi komputasional dan tahapan validasi uji fungsional, yang akan dieksplorasi secara mendalam pada Bab IV menyangkut Implementasi dan Pengujian Sistem.
