3.2 Analisis Kebutuhan Sistem

Analisis kebutuhan sistem merupakan tahapan krusial untuk memastikan bahwa perangkat lunak yang dibangun selaras dengan spesifikasi fungsional dan non-fungsional proyek. Berdasarkan hasil pemindaian struktur repositori, konfigurasi rute, logika kontroler, serta relasi basis data pada kerangka kerja Laravel yang digunakan, kebutuhan sistem portal berita Kabar Jogja dijabarkan secara rinci ke dalam tiga elemen utama, yaitu kebutuhan fungsional, kebutuhan non-fungsional, dan karakteristik pengguna.

A. Kebutuhan Fungsional (Functional Requirements)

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

B. Kebutuhan Non-Fungsional (Non-Functional Requirements)

Kebutuhan non-fungsional berfokus pada kualitas jaminan mutu sistem yang melingkupi performa, keamanan, hingga skalabilitas perangkat lunak.

1. NFR-01 (Performance): Sistem harus mampu menangani tingkat kepadatan lalu lintas akses yang tinggi dengan waktu respons pemuatan halaman yang sangat singkat. Stabilitas performa ini dipastikan melalui integrasi pustaka Laravel Octane dengan runtime FrankenPHP yang berfungsi memaksimalkan siklus hidup eksekusi aplikasi di lingkungan produksi.
2. NFR-02 (Security): Sistem harus dapat melindungi integritas basis data dari potensi penyusupan formulir serta eskalasi hak akses ilegal. Keamanan tersebut dijamin secara hierarkis melalui middleware auth, perlindungan eksploitasi manipulasi lintas situs (CSRF Protection) bawaan Laravel, otorisasi Role-Based Access Control (RBAC), serta penyematan ekstensi Filament Breezy untuk otentikasi multi-faktor.
3. NFR-03 (Usability): Sistem harus menyajikan tata letak visual yang ergonomis, mudah dioperasikan, dan adaptif (responsive) pada layar resolusi berukuran kecil hingga besar. Pemenuhan kebutuhan antarmuka ini disokong penuh oleh utilitas Tailwind CSS 4 pada sisi pengunjung publik, serta struktur komponen antarmuka bawaan pustaka Filament pada panel sisi redaksi.
4. NFR-04 (Maintainability): Sistem harus memiliki struktur fondasi kode yang kohesif agar proses perbaikan galat atau ekspansi fungsional di kemudian hari dapat dikerjakan secara modular tanpa mengintervensi ekosistem secara utuh. Indikator pemeliharaan ini dijawab oleh kedisiplinan perancangan arsitektur Model-View-Controller (MVC) standar Laravel, struktur riwayat migrasi basis data yang berurut, serta ketersediaan pustaka inspeksi memori Laravel Telescope.
5. NFR-05 (Compatibility): Sistem dituntut untuk mampu merender aset grafis maupun elemen interaktif secara ekuivalen pada pelbagai jenis peramban (browser) modern. Jaminan komparabilitas antarmuka ini dicapai melalui pemanfaatan mesin pengompilasi Vite dan PostCSS yang menyatukan (bundling) aset statis ke dalam format standar universal web yang efisien.

C. Analisis Pengguna (User Analysis)

Analisis profil pengguna memetakan batasan wewenang dan tingkat kecakapan aktor yang akan mengoperasikan aplikasi berdasarkan lapisan otorisasi (middleware) yang terdefinisi pada logika bisnis.

1. Pengunjung Portal (Guest)
Pengunjung mewakili entitas masyarakat pembaca umum yang mengakses informasi berita harian secara nirkata-sandi. Tingkat literasi digital pengguna pada kelompok ini sangat bervariasi, membentang dari tingkat pemula hingga mahir. Tujuan interaksi fundamental mereka adalah memfilter, mencari, dan mengonsumsi teks atau multimedia jurnalistik yang terkini secara pragmatis. Frekuensi interaksi pengguna di kelas ini sangat tinggi yang terjadi setiap hari, namun dengan rentang durasi sesi (session time) kunjungan pembacaan yang relatif sangat singkat di setiap kliknya.

2. Penulis Berita (Writer / Pengguna Terdaftar)
Kategori penulis merujuk pada staf kontributor konten atau jurnalis lapangan di lingkup internal Kabar Jogja. Pengguna di kelas ini diproyeksikan memiliki tingkat literasi teknis yang moderat, mengingat jam terbang mereka dalam mengoperasikan peranti pengolah kata dan formulir unggah berkas berbasis daring. Tujuan utama interaksi harian mereka terpusat pada penyusunan redaksi naskah berwujud draf, mengunggah aset dokumentasi pendukung, serta memicu pengajuan dokumen (submit) ke antrean meja redaktur pelaksana. Frekuensi interaksi kelompok ini dinilai sangat aktif dan repetitif karena berkaitan secara langsung dengan produksi liputan reguler.

3. Penyunting Naskah (Editor)
Penyunting naskah merupakan entitas kontrol kualitas (quality control) manajerial di lini tengah yang dipersyaratkan memiliki keahlian literasi digital tingkat menengah hingga mahir. Secara logis, mereka menguasai taksonomi data konten visual maupun tertulis. Tujuan pokok pada saat mereka mengeksekusi sistem adalah guna membedah antrean tulisan gubahan penulis, menerapkan penyuntingan leksikal, melampirkan catatan revisi kolaboratif, serta secara definitif menetapkan status alur kerja (workflow) menjadi tervalidasi siap tayang. Tingkat frekuensi akses bersifat konstan dan ritmis, disesuaikan dengan pola pemantauan jadwal penayangan antrean berita.

4. Administrator Sistem (Admin)
Administrator adalah hierarki wewenang absolut yang diperuntukkan secara khusus bagi pengelola teknologi informasi (IT Support) atau manajer inti redaksi. Tingkat kapabilitas komputasi mereka diwajibkan dalam persentil tertinggi. Tujuan fundamental eksistensi akses administrator ini difokuskan pada pengoperasian arsitektur inti situs yang dilarang dijangkau publik, mengendalikan kendali mutlak matriks Role-Based Access Control (RBAC) pada setiap awak portal, memantau riwayat rekaman pergerakan aktivitas melalui jejak rekam (audit trails), serta meluruskan galat sistematis jika diperlukan. Frekuensi penggunaan tergolong sangat rendah bila ditakar dari operasional penayangan rutinan, dikarenakan utilitas modul ini baru didayagunakan tatkala merespons pemeliharaan struktural atau proses orientasi karyawan.
