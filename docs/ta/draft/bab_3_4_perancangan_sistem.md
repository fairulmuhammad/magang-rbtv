3.4 Perancangan Sistem

Bagian ini menguraikan arsitektur internal sistem portal berita Kabar Jogja, yang dirancang berbasis kerangka kerja Laravel. Pemodelan fungsional, aliran aktivitas interaktif, rekayasa basis data, dan rancangan visual antarmuka dijabarkan secara rinci untuk memastikan sistem dapat mengatasi kompleksitas operasional CMS editorial secara andal.

A. Pemodelan Fungsional (Use Case Diagram)

Pemetaan fungsional interaksi perangkat lunak diklasifikasikan ke dalam tiga entitas aktor pengguna dengan wewenang yang berbeda. Rincian deskripsi fungsionalitas disajikan pada daftar berikut:

1. UC-01 | Membaca Berita | Pengunjung | Mengakses dan membaca halaman artikel berita secara utuh. | Pengunjung berada di beranda situs atau halaman kategori. | Sistem menampilkan antarmuka artikel beserta atribut metadata dan mencatat analitik _view_.
2. UC-02 | Mencari Berita | Pengunjung | Menggunakan modul pencarian untuk mengekstraksi berita berdasarkan kata kunci. | Pengunjung memasukkan teks di bilah penelusuran. | Sistem mengembalikan daftar artikel yang beririsan dengan kata kunci kueri.
3. UC-03 | Mengelola Draf Berita | Penulis | Menciptakan, memperbarui, dan menyimpan naskah berita mentah. | Penulis telah lolos otentikasi (login) ke panel dasbor CMS. | Draf naskah tersimpan secara utuh di basis data dengan penanda status '_draft_'.
4. UC-04 | Mengajukan Publikasi | Penulis | Mengirimkan draf berita ke meja redaksi untuk dilakukan moderasi kelayakan. | Draf artikel telah rampung dan terisi parameter esensialnya. | Penanda status artikel berubah secara sistematis menjadi '_submitted_'.
5. UC-05 | Moderasi Naskah | Redaktur | Melakukan pratinjau naskah kontributor, memberikan rincian revisi, menyetujui, atau menolaknya. | Draf artikel berada pada antrean peninjauan berstatus '_submitted_'. | Status naskah beralih menjadi '_approved_' atau '_rejected_' beserta lampiran rekam catatan penyunting.
6. UC-06 | Kelola Otorisasi Akses (RBAC) | Administrator | Menentukan kapabilitas modul sistem yang boleh diakses masing-masing jenjang staf. | Administrator berada pada bilah pengaturan otoritas CMS. | Konfigurasi pemetaan matriks hak akses dan peran (roles) pengguna diperbarui secara absolut.

Diagram Use Case portal berita Kabar Jogja memetakan secara gamblang interaksi fungsional antara tiga aktor utama, yakni Pengunjung, Penulis, serta jajaran Redaktur/Administrator, dengan batasan otoritas yang telah dikonfigurasi melalui intervensi lapisan middleware Laravel. Pengunjung sebagai aktor eksternal memiliki privilese absolut pada antarmuka publik untuk mengeksplorasi etalase beranda, meramban artikel lintas rubrik kategori, serta mendayagunakan instrumen pencarian tanpa tendensi kewajiban otentikasi. Di lini operasional internal, Penulis merepresentasikan aktor terotentikasi tingkat pertama yang wilayah kerjanya dibatasi secara eksklusif pada lini produksi konten; mencakup pengonsepan draf berita tekstual maupun visual, penetapan parameter taksonomi tag, hingga eskalasi pengajuan draf menuju tahap peninjauan. Pada tingkat otoritas vertikal tertinggi, Redaktur dan Administrator memegang hak prerogatif (quality control) atas daur hidup sistem seutuhnya. Redaktur diberikan instrumen moderasi mutlak guna mengelola presisi transisi alur kerja (workflow) redaksional, sementara Administrator secara teknis mengendalikan tuas infrastruktur arsitektur Role-Based Access Control (RBAC), memonitor jejak pelacakan (audit trail), dan memastikan tidak terjadi penyalahgunaan privilese di segala titik eksekusi.

B. Pemodelan Alur Aktivitas (Activity Diagram)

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

C. Perancangan Skema Basis Data (Entity Relationship Diagram)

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

D. Perancangan Visual Antarmuka (Interface Design Overview)

Pemetaan antarmuka dirancang untuk membagi fokus ergonomi pengguna (UI/UX) pada sisi konsumsi (publik) dan sisi manajerial (CMS), mencakup desain layar fundamental berikut:

1. Halaman Beranda (Public Homepage)
Halaman ini dirancang menggunakan struktur tata letak kolom grid yang responsif guna menyajikan sorotan tajuk berita utama (headline) secara masif dan sentral di bagian paling atas. Matriks data yang diekspos meliputi gambar dimensi keluku (thumbnail), cetak tebal judul berita, nama label kategori, dan sepenggal paragraf pembuka artikel (excerpt) yang dirancang psikologis untuk memicu interaksi awal atau klik dari pengunjung portal.

2. Halaman Eksplorasi Detail Artikel (Article View)
Layar antarmuka ini terisolasi dan difokuskan mutlak pada esensi keterbacaan (readability), di mana formasi teks narasi diletakkan secara sentral dengan penghilangan elemen visual yang berpotensi menjadi distraksi di batas sampingnya. Layar krusial ini membedah metadata publikasi secara lengkap mencakup rincian waktu tayang, identitas nama penulis, susunan tagar linier, serta merender jalinan bongkahan paragraf dan susupan galeri foto/aset visual penunjang dalam balutan resolusi tertingginya.

3. Halaman Dasbor Pengendali Administrator (CMS Dashboard)
Satu-satunya layar yang berperan layaknya pusat komando bagi pengguna taraf manajerial, dicitrakan dengan fitur manipulasi navigasi menu sisi (sidebar) yang tersembunyi atau mekar secara dinamis selaras dengan ekuivalensi level otorisasi akses pegawainya. Elemen metrik operasional yang disuguhkan membentang dari deretan rekapitulasi ringkasan hitung mundur artikel tertunda, matriks statistik volume data total aplikasi, hingga tabel rincian kronologi pergeseran operasi (logs) riwayat penyuntingan CMS.

4. Formulir Ruang Rakit Artikel (Article Form Editor)
Perangkat komponen formulir visual ini dirancang sangat ergonomis berlandaskan prinsip pendekatan modifikasi seketika (What You See Is What You Get) atau WYSIWYG yang terintegrasi secara utuh untuk menunjang ritme penulisan jurnalistik. Komposisi struktur halamannya memuat baris masukan teks esensial perihal judul, selektor kaskade pemetik ranah kategori (dropdown menu), tuas transisi status alur perpindahan naskah editorial (submit/approve action), lengkap beserta komponen kotak dialog pemaparan cacatan evaluatif dan perintah revisi dari pimpinan dewan redaksi.
