# BAB III METODOLOGI PENELITIAN

## Pengumpulan Kebutuhan

Tahap pengumpulan kebutuhan dilakukan untuk memperoleh informasi mengenai kondisi sistem CMS yang sedang berjalan pada Portal Berita Kabar Jogja beserta permaslahan yang terjadi dalam proses operasionalnya. Pengumpulan data dilakukan melalui observasi dan wawancara secara langsung terhadap aktivitas pengelolaan berita guna memahami alur kerja pengguna, pembagian peran, proses revisi dan publikasi artikel, serta penggunaan media pendukung di luar sistem. Melalui tahap ini diperoleh gambaran mengenai workflow sistem yang berjalan, kendala operasional yang dihadapi pengguna, serta kebutuhan sistem yang diperlukan sebagai dasar dalam proses pengembangan CMS portal berita yang baru.

### Objek Penelitian

Objek penelitian dalam tugas akhir ini adalah *Content Management System* (CMS) Portal Berita Kabar Jogja yang berada di bawah naungan PT Birama Media (RBTV). CMS tersebut digunakan sebagai sistem internal untuk mendukung proses pengelolaan konten berita, mulai dari penulisan, peyuntingan, revisi, hingga publikasi artikel ke portal berita Kabar Jogja. Penelitian difokuskan pada sisi back-end atau sistem administrasi CMS yang digunakan oleh pengguna dengan peran tertentu, seperti administrator, supervisor, dan penulis artikel. Fokus penelitian diarahkan pada analisis alur kerja pengelolaan berita, pembagian hak akses pengguna, serta proses workflow publikasi berita yang berjaln pada sistem saat ini.

### Metode Pengumpulan Data

Metode penelitian ini adalah suatu cara yang digunakan untuk mendapatkan informasi yang dibutuhkan dalam menyusun penelitian. Dalam penyusunan ini, peneliti menggunakan beberapa metode untuk mendapatkan informasi yang dibutuhkan.

1. **Observasi**

   Observasi dilakukan dengan mengamati secara langsung proses pengelolaan berita CMS Portal Berita Kabar Jogja. Kegiatan observasi difokuskan pada alur kerja pengelolaan berita mulai dari proses penulisan, revisi, supervisi, hingga publikasi artikel.

2. **Wawancara**

   Wawancara dilakukan untuk memvalidasi hasil observasi yang telah dilakukan sebelumnya serta memperoleh informasi yang lebih mendalam mengenai alur kerja dan penggunaan sistem CMS. Wawancara dilakukan dengan pihak yang terlibat dalam pengelolaan operasional berita dan workflow publikasi artikel pada Kabar Jogja. Melalui wawancraa ini diperoleh informasi mengenai pembagian peran pengguna, proses revisi dan publikasi berita, kendala penggunaan sistem, serta kebutuhan sisten yang diharapkan dalam mendukung proses kerja redaksi.

3. **Studi Pustaka**

   Studi pustaka dilakukan untuk memperoleh referensi dan landasan teori yang mendukung penelitian, meliputi konsep *Content Management System* (CMS), workflow pengelolaan berita, *Role-Based Access Control* (RBAC), *framework* Laravel, serta metode pengembangan sistem yang digunakan.

### Hasil Observasi Sistem Berjalan

Berdasarkan hasil observasi yang dilakukan pada sistem operasional portal berita Kabar Jogja, sistem yang digunakan saat ini merupakan *Content Management System* (CMS) berbasis WordPress. Sistem tersebut digunakan dalam proses pengelolaan berita mulai dari penulisan artikel hingga publikasi berita. CMS yang digunakan telah mendukung beberapa kebutuhan utama redaksi seperti pembuatan artikel, preview artikel, pengelolaan kategori berita, dan pengelolaan iklan.

Alur kerja pengelolaan berita dimulai dengan artikel berita yang berasal dari hasil peliputan ditulis ke dalam CMS oleh penulis, setelah artikel selesai dibuat, berita masuk ke tahap review oleh supervisor sebelum diteruskan kepada redaktur untuk dipublikasikan atau ditolak. Dalam pelaksanaannya, alur kerja yang diamati mengikuti pola kerja yang sudah digunakan selama ini di lingkungan redaksi. Untuk memperjelas tahaoan workflow pengelolaan berita pada sistem yang berjalan, alur proses tersebut ditunjukkan pada flowchart berikut.

*(gambar flowchart sistem eksisting)*

Dalam operasional sistem, teradpat tiga peran pengguna, yaitu admin atau redaktur, editor atau supervisor, dan penulis. Admin atau redaktur melakukan final review terhadap artikel sebelum dipublikasikan, editor atau supervisor melakukan validasi atau review artikel, sedangkan penulis bertugas mencari informasi dan menulis berita ke dalam CMS. Aktivitas masing-masing pengguna diamati sesuai dengan peran yang digunakan pada sistem. Aktivitas pengguna daam mengelola berita digambarkan melalui activity diagram berikut.

*(gambar activity diagram sistem eksisting)*

Pada penggunaan sistem, belum terlihat adanya batasan alur kerja yang jelas antar pengguna. Hak akses admin lebih berfokus pada pengelolaan pengguna, dan belum terlihat fitur pengendalian atau pembatasan tindakan otomatis pada sistem. Dalam salah satu proses berita yang diamati, penulis masih dapat melakukan publikasi artikel secara langsung melalui CMS.

Penggunaan grup WhatsApp terihat dalam koordinasi proses pengelolaan berita antar pengguna. Koordinasi tersebut dilakukan selama proses review dan publikasi artike berlangsung. Selain itu, CMS terlihat dapat diakses melalui perangkat mobile dengan tampilan yang responsif. Namun, pada proses review artikel yang diamati, koordinasi revisi artikel masih dilakukan melalui WhatsApp dibandingkan melalui CMS.

### Hasil Wawancara

Wawancara dilakukan kepada pihak yang terlibat dalam pengelolaan CMS Portal Berita Kabar Jogja, yaitu admnisitrator, editor, dan penulis. Wawancara ini bertujuan untuk memvalidasi hasil observasi sistem berjalan yang sebelumnya telah dilakukan serta guna mendapat informasi lebih mendalam, terutama terkait alur kerja pengelolaan berita, pembagian hak akses pengguna, proses koordinasi antar pengguna, serta kendala penggunaan sistem.

Berdasarkan hasil wawancraa, alur pengelolaan berita dimulai dari penulis membuat artikel, kemudian artikel diperiksa oleh supervisor apakah lanjut ke redaktur atau dikembalikan ke penulis untuk diperbaiki sebelum disetujui redaktur untuk dipublikasikan. Dalam prosesnya. Koordinasi revisi dan persetujuan masih banyak dilakukan melalui WhataApp.

Narasumber menjelaskan bahwa sistem telah memiliki pembagian peran seperti penulis, supervisor, dan redaktur. Namun, pembatasan aktivitas pengguna di dalam CMS belum sepenuhnya diterapkan sesuai peran tersebut. Dalam kondisi tertentu, penulis masih dapat mengunggah atau mempublikasikan artikel setelah memperoleh persetujuan melalui komunikasi eksternal.

Selain itu, sistem belum menyediakan fitur revisi atau komunikasi internal secara langsung di dalam CMS. Proses revisi maish dilakukan secara manual melalui media eksternal. Narasumber juga menyampaikan bahwa penggunaan CMS melalui perangkat mobile masih kurang nyaman dan penanganan error sistem masih bergantung pada pihak teknis.

Secara umum, hasil wawancara menunjukkan bahwa CMS telah digunakan untuk mendukung proses publikasi berita, namun beberapa proses kerja dan koordinasi masih dilakukan di luar sistem.

### Analsis Permasalahan Sistem Berjalan

Berdasarkan hasil observasi dan wawancara yang telah dilakukan, ditemukan beberapa permasalahan pada sistem CMS Portal Berita Kabar Jogja. Permasalahan tersebut dianalisis sebagai dasar dalam menentukan kebutuhan pengembangan sistem yang akan dibangun. Hasil analisi permasalahan sistem berjalan ditunjukkan pada Tabel x.x berikut.

| No. | Permasalahan | Penyebab | Dampak | Kebutuhan Sistem |
|-----|-------------|----------|--------|-----------------|
| 1. | Workflow pengelolaan berita belum terkontrol otomatis | Sistem belum memiliki mekanisme workflow enforcement dan penguncian tahapan proses | Tahapan kerja dapat dilewati dan proses validasi masih bergantung pada komunikasi manual | Sistem workflow terstruktur yang mampu mengontrol tahapan proses berita secara otomatis |
| 2. | Pembatasan hak akses pengguna belum berjalan optimal | Hak akses pengguna belum dibatasi secara ketat berdasarkan role dan status proses artikel | Pengguna masih dapat melakukan tindakan di luar tanggung jawab perannya | Penerapan RBAC sesuai dengan tugas dan tanggung jawab pengguna |
| 3. | Proses koordinasi dan revisi artikel belum terintegrasi | Sistem belum menyediakan fitur komunikasi, revisi, dan dokumentasi workflow secara internal | Riwayat revisi sulit dilacak dan koordinasi kerja dilakukan melalui WhatsApp | Fitur komunikasi, revisi, dan dokuemntasi workflow di dalam CMS |
| 4. | Penggunaan sistem pada perangkat mobile belum optimal | Antarmuka sistem kurang fleksibel untuk proses review dan pengelolaan artikel melalui perangkat mobile, terutama penggunaan di lapangan | Penggunaan lebih sering menggunakan media eksternal | Antarmuka sistem yang lebih fleksibel dan *mobile-friendly* |

Dari berbagai permasalahan yang ditemukan, penelitian ini difokuskan pada pengembangan workflow management dan RBAC pada CMS Portal Berita Kabar Jogja. Fokus tersebut dipilih karena penngendalian tahapan kerja dan pembatasan akses pengguna menjadi bagian yang berpengaruh terhadap proses pengelolaan berita secara keseluruhan. Melalui pengembangan tersebut, sistem diharapkan mampu mendukung proses pengelolaan berita yang lebih terstruktur, terkontrol, dan sesuai dengan peran masing-masing pengguna.

## Langkah Penelitian

Langkah penelitian dalam pengembangan CMS portal berita dilakukan secara bertahap mulai dari identifikasi maslaah hingga penyusunan laporan penelitian. Tahapan penelitian ini disusun secara terstruktur agar proses pengumpulan data, analisis kebutuhan sistem, hingga pengembangan aplikasi dapat berjalan secara terarah. Alur langkah penelitian dapat dilihat pada Gambar x.x.

![Gambar x.x - Alur Langkah Penelitian](media/image1.png)

Berdasarkan flowchart tersebut, tahapan penelitian yang dilakukan meliputi:

1. **Identifikasi Masalah**

   Tahap identifikasi masalah dilakukan untuk menentukan permasalahan utama pada CMS Portal Berita Kabar Jogja yang menjadi dasar pengembangan sistem. Pada tahap ini peneliti meninjau proses pengelolaan berita dan pengaturan hak akses pengguna pada sistem yang sedang digunakan. Hasil identifikasi menunjukkan bahwa pengelolaan hak akses pengguna belum diterapkan secara optimal berdasarkan peran masing-masing pengguna sehingga diperlukan pengembangan CMS yang mampu mengelola akses pengguna secara lebih terstruktur.

2. **Studi Literatur**

   Tahap studi literatur dilakukan dengan mempelajari berbagai referensi yang berkaitan dengan CMS, portal berita, workflow management, RBAC, Laravel, dan metode pengembangan waterfall. Studi literatur digunakan sebagai dasar pendukung dalam proses analisis dan pengembangan sistem.

3. **Pengumpulan Data**

   Tahap pengumpulan data dilakukan melalui observasi dan wawancara. Observasi dilakukan terlebih dahulu untuk memahami proses pengelolaan berita pada sistem berjalan, muali dari penulisan artikel hingga publikasi berita. Hasil observasi kemudian divalidasi dan diperdalam melalui wawancara dengan pihak yang terlibat dalam pengelolaan portal berita guna memperoleh informasi yang lebih detail mengenai kebutuhan sistem dan kendala yang dihadapi pengguna.

4. **Analisis Data**

   Data yang telah diperoleh dari hasil observasi dan wawancara kemudian dianalisis untuk mengidentifikasi permasalahan sistem serta kebutuhan pengguna terhadap CMS portal berita yang akan dikembangkan. Hasil analisis digunakan sebagai dasar dalam memetakan kebutuhan sistem pada tahap pengembangan, terutama terkait pengelolaan workflow artikel dan pembatasan hak akses pengguna berbasis peran.

5. **Pengembangan Sistem**

   Tahap pengembangan sistem dilakukan dengan membangun CMS portal berita berbasis web menggunakan metode Waterfall. Sistem dikembangkan dengan menerapkan fitur workflow artikel dan mekanisme RBAC agar proses pengelolaan berita menjadi lebih terstruktur dan hak akses pengguna dapat dibatasi sesuai peran masing-masing.

6. **Penyusunan Laporan**

   Tahap akhir dilakukan dengan menyusun laporan penelitian berdasarkan seluruh proses penelitian yang telah dilakukan mulai dari identifikasi masalah hingga hasil pengembangan dan pengujian sistem.

### Metode Pengembangan Sistem

Metode pengembangan sistem yang digunakan dalam penelitian ini adalah metode Waterfall. Metode ini dipilih karena kebutuhan pengembangan CMS Portal Berita Kabar Jogja telah ditentukan sejak tahap analisis, terutama pada pengelolaan hak akses pengguna dan workflow artikel, sehingga proses pengembangan dapat dilakukan secara bertahap dan terarah. Tahapan waterfall yang digunakan pada penelitian ini meliputi analisis, desain, implementasi, pengujian, dan maintenance. Alur metode waterfall dapat dilihat pada gambar x.x berikut.

![Gambar x.x - Metode Waterfall](media/image2.png)
(analisis -> Desain -> implementasi -> pengujian -> maintenance)

### Tahapan Penelitian

Tahap pengembangan sistem pada penelitian ini terdiri dari analisis kebutuhan, perancangan sistem, implementasi sistem, pengujian sistem, serta evaluasi dan perbaikan.

1. **Analisis Kebutuhan**

   Hasil analisis permasalahan pada sistem berjalan menjadi dasar dalam penyusunan kebutuhan sistem pada pengembangan CMS Portal Berita Kabar jogja. Kebutuhan sistem terdiri dari kebutuhan fungsional dan kebutuhan non-fungsional, seperti yang terlihat pada Tabel x.x, yang disusun berdasarkan kebutuhan workflow pengelolaan berita dan pembatasan pengguna pada sistem.

   **Tabel Kebutuhan Fungsional**

   | No. | Aktor | Kebutuhan Fungsional | Deskripsi |
   |-----|-------|---------------------|-----------|
   | 1. | Semua User | Login sistem | Sistem melakukan autentikasi pengguna menggunakan akun terdaftar |
   | 2. | | Logout sistem | Pengguna dapat keluar dari sistem setelah selesai menggunakan CMS |
   | | | Membuat artikel | Pengguna dapat membuat dan menyimpan artikel berita |
   | 3. | | Mengubah artikel | Pengguna dapat mengubah artikel sesuai kewenangan dan status workflow artikel |
   | 4. | | Melihat status workflow artikel | Sistem menampilkan status workflow artikel yang sedang diproses |
   | 5. | | Melihat riwayat aktivitas artikel | Sistem menampilkan riwayat revisi, approval, dan publikasi artikel |
   | 6. | | Memberikan komentar atau feedback | Sistem menyediakan fitur komentar atau catatan pada artikel |
   | 7. | | Menerima notifikasi workflow | Sistem memberikan notifikasi terkait perubahan status artikel |
   | 8. | Penulis | Mengirim artikel | Penulis dapat mengirim artikel ke tahap review supervisor |
   | 9. | | Melihat hasil review artikel | Penulis dapat melihat hasil revisi/atau catatan perbaikan artikel |
   | 10. | Supervisor | Review artikel | Supervisor dapat memeriksa artikel yang dikirim oleh penulis |
   | 11. | | Memberikan revisi artikel | Supervisor dapat memberikan revisi dan mengembalikan artikel kepada penulis |
   | 12. | | Menyetujui artikel | Supervisor dapat memberikan approval artikel sebelum diteruskan ke redaktur |
   | 13. | | Follow up artikel | Supervisor menindaklanjuti artikel yang telah disetujui untuk diteruskan ke redaktur |
   | 14. | Redaktur | Final approval artikel | Redaktur dapat melakukan persetujuan akhir terhadap artikel |
   | 15. | | Publikasi artikel | Redaktur dapat mempublikasikan artikel yang telah melewati seluruh tahapan |
   | 16. | | Kelola data pengguna | Redaktur dapat menambah, mengubah, dan menghapus data pengguna sistem |
   | 17. | | Kelola role/hak akses | Redaktur dapat mengatur hak akses pengguna |
   | 18. | | Monitoring aktivitas pengguna | Redaktur dapat memantau aktivitas pengguna dan proses workflow artikel |
   | 19. | Sistem | Validasi workflow artikel | Sistem memastikan artikel melewati tahapan workflow sesuai urutan proses yang ditetapkan |
   | 20. | | Penguncian tahapan workflow | Sistem mencegah pengguna melewati tahapan tanpa validasi |
   | 21. | | Pembatasan hak akses berbasis role | Sistem membatasi akses fitur dan tindakan pengguna berdasarkan role masing-masing |
   | 22. | | Pembatasan publikasi artikel | Sistem hanya mengizinkan role redaktur yang melakukan publikasi artikel |

   Selain kebutuhan fungsional, dalama mengembangkan sistem CMS Portal Berita Kabar Jogja dengan RBAC ini juga memetakan kebutuhan non-fungsional sebagai acuan kebutuhan yang menitikberatkan pada perilaku, kinerja, keamanan, dan batasan lingkungan yang mendukung beroperasinya sistem. Kebutuhan non-fungsional ini akan dirangkum dalam Tabel x.x berikut.

   **Tabel Kebutuhan Non-Fungsional**

   | No. | Kebutuhan Non Fungsional | Deskripsi |
   |-----|-------------------------|-----------|
   | 1. | Keamanan sistem | Akses pengguna dibatasai sesuai role dan hak akses masing-masing |
   | 2. | Kontrol workflow | Proses pengelolaan berita berjalan sesuai tahapan workflow yang telah ditentukan |
   | 3. | Kemudahan penggunaan | Tampilan dan fitur sistem mudah digunakan oleh pengguna |
   | 4. | Responsivitas sistem | Sistem perlu mendukung penggunaan multi-perangkat secara optimal |
   | 5. | Integrasi sistem | Proses pengelolaan berita dilakukan dalam satu sistem terintegrasi |
   | 6. | Dokumentasi aktivitas | Aktivitas seperti revisi, approval, dan publiksai tersimpan dalam sistem |
   | 7. | Efisiensi sistem | Sistem membantu megurangi koordinasi manual di luar CMS |
   | 8. | Kontrol aktivitas pengguna | Aktivitas pengguna dikontrol berdasarkan role dan tahapan workflow artikel |
   | 9. | Keandalan sistem | Sistem dapat digunakan dengan stabil selama proses pengelolaan berita berlangsung |

### 3.2.2.2 Perancangan Sistem

Perancangan sistem pada penelitian ini disusun mengikuti tahapan perancangan dalam metode Waterfall, yaitu menerjemahkan kebutuhan yang telah dianalisis menjadi model sistem yang siap dibangun secara terstruktur. Pada tahap ini, kerangka kerja Laravel digunakan sebagai dasar arsitektur *Model-View-Controller* (MVC), sehingga proses pengolahan data, tampilan, dan logika aplikasi dapat dipisahkan dengan jelas. Pemisahan tersebut tampak pada penggunaan *controller* untuk menangani alur permintaan, *model* untuk memetakan data, dan *view* untuk merender antarmuka kepada pengguna. Dengan pendekatan ini, rancangan sistem menjadi lebih mudah dikembangkan, diuji, dan dipelihara sesuai karakteristik aplikasi portal berita yang memiliki alur publik dan alur administrasi yang berbeda.

Secara konseptual, perancangan basis data diarahkan pada entitas yang memang digunakan di dalam aplikasi, yaitu `users`, `articles`, `categories`, `tags`, `article_tag`, `roles`, `permissions`, `role_permission`, `user_role`, `audit_logs`, `analytics`, `ads`, `notifications`, `cache`, `sessions`, `jobs`, dan `failed_jobs`. Tabel-tabel tersebut merepresentasikan kebutuhan sistem portal berita yang tidak hanya mengelola artikel, tetapi juga pengelolaan akses, pelacakan aktivitas, notifikasi, dan proses pendukung lain di tingkat framework. Relasi antarentitas dirancang agar artikel dapat dikaitkan dengan penulis, kategori, dan tag, sedangkan peran pengguna dapat dihubungkan dengan hak akses melalui tabel pivot RBAC. Dengan demikian, rancangan data mendukung proses redaksional yang berlapis sekaligus menjaga integritas informasi.

Pada sisi antarmuka, perancangan sistem disesuaikan dengan modul yang memang tersedia pada rute aplikasi. Antarmuka publik mencakup halaman beranda, pencarian artikel, detail artikel, kategori, dan tag, sedangkan antarmuka dinamis tambahan mencakup API berita utama, saran pencarian, serta pencatatan *read completion* dan pelacakan iklan. Di sisi administrasi, perancangan diarahkan pada panel CMS berbasis Filament yang digunakan untuk pengelolaan artikel, alur kerja editorial, dan pengendalian akses. Struktur ini selaras dengan diagram use case dan activity diagram yang telah dibahas pada sub-bab sebelumnya, karena aktor pengunjung, penulis, editor, dan administrator memperoleh ruang interaksi yang berbeda sesuai kewenangannya.

Perancangan sistem juga mempertimbangkan prinsip modularitas yang ditekankan pada teori MVC dan UML. Use case diagram digunakan untuk menggambarkan interaksi aktor dengan sistem, activity diagram digunakan untuk memetakan alur kerja submit, review, revisi, dan publikasi, sedangkan ERD digunakan untuk menegaskan hubungan antar data yang disimpan. Dengan kombinasi model tersebut, tahap perancangan tidak hanya menghasilkan rancangan visual, tetapi juga struktur logis yang dapat langsung diterjemahkan ke dalam implementasi Laravel. Oleh karena itu, sistem yang dirancang memiliki kesinambungan antara kebutuhan fungsional, model data, dan rancangan antarmuka yang akan dibangun pada tahap berikutnya.

### 3.2.2.3 Implementasi Sistem

Implementasi sistem dilakukan setelah rancangan dinyatakan cukup matang pada tahap desain dalam Waterfall. Pada tahap ini, rancangan yang telah disusun diterjemahkan menjadi kode program menggunakan Laravel versi 12.0 yang tercantum pada dependensi proyek. Laravel berfungsi sebagai kerangka kerja utama untuk mengelola arsitektur MVC, otentikasi, validasi, relasi data, middleware, dan routing. Penggunaan Laravel memungkinkan pengembangan modul portal berita dan modul administrasi CMS dilakukan secara terpadu tanpa harus membangun fondasi aplikasi dari awal.

Pada lapisan data, implementasi memanfaatkan basis data relasional yang pada lingkungan produksi diarahkan ke MySQL, sedangkan konfigurasi proyek juga menyediakan SQLite sebagai opsi pengujian lokal. Skema basis data diimplementasikan melalui migration sehingga seluruh tabel inti dapat dibentuk dan dilacak secara bertahap. Tabel seperti `articles`, `categories`, `tags`, `article_tag`, `roles`, `permissions`, `role_permission`, `user_role`, `audit_logs`, dan `analytics` menjadi fondasi penyimpanan data yang mendukung kebutuhan portal berita dan mekanisme RBAC. Model Eloquent pada Laravel digunakan untuk menghubungkan entitas tersebut sehingga proses query dan relasi antar tabel dapat dilakukan secara konsisten dan aman.

Implementasi antarmuka dan aset frontend memanfaatkan Tailwind CSS 4.1.16 sebagai kerangka utilitas visual dan Vite 7.0.4 sebagai *asset bundler* dan alat kompilasi frontend. Pada sisi manajemen konten, Filament 4.8.5 dipakai untuk membangun panel CMS agar administrator, editor, dan penulis dapat mengelola artikel dan workflow secara efisien. Di dalam proses pengembangan, Composer digunakan untuk mengelola dependensi PHP, npm untuk dependensi frontend, dan perintah `php artisan` digunakan untuk menjalankan migrasi, pengujian, serta fitur bawaan Laravel lainnya. Dengan kombinasi alat tersebut, implementasi sistem tidak hanya efisien, tetapi juga konsisten terhadap struktur proyek yang dianut framework.

Fitur yang diimplementasikan pada tahap ini mengikuti modul nyata yang ada di dalam rute aplikasi, yaitu beranda, pencarian artikel, detail artikel, kategori, tag, pelacakan iklan, API headline, saran pencarian, dan pencatatan *read completion*. Selain itu, implementasi juga mencakup panel administrasi untuk pengelolaan artikel dan alur kerja editorial melalui aksi submit, review, revisi, persetujuan, dan publikasi. Dengan demikian, tahap implementasi menghasilkan sistem yang sesuai dengan kebutuhan operasional portal berita Kabar Jogja sekaligus mendukung pengelolaan hak akses pengguna berdasarkan peran.

### 3.2.2.4 Pengujian Sistem

Tahap pengujian dilakukan untuk memastikan bahwa hasil implementasi telah sesuai dengan kebutuhan yang dirumuskan pada Bab I dan rancangan yang disusun pada Bab III. Dalam penelitian ini, metode utama yang digunakan adalah *Black Box Testing*, karena metode tersebut berfokus pada kesesuaian input dan output tanpa meninjau struktur internal kode program. Metode ini sesuai untuk memeriksa fitur-fitur yang dapat diamati langsung oleh pengguna, seperti halaman beranda, pencarian artikel, detail artikel, autentikasi admin, dan alur workflow pengelolaan berita.

Selain pengujian *black box*, pengujian penerimaan pengguna (*User Acceptance Testing* / UAT) juga relevan karena objek penelitian melibatkan beberapa aktor dengan kebutuhan berbeda, yaitu pengunjung, penulis, editor, dan administrator. UAT digunakan untuk memastikan bahwa sistem yang dibangun benar-benar mendukung aktivitas kerja masing-masing aktor pada lingkungan redaksi. Dengan demikian, pengujian tidak hanya memeriksa fungsi teknis, tetapi juga kesesuaian sistem terhadap kebutuhan operasional yang telah diidentifikasi pada tahap analisis.

Ruang lingkup pengujian mencakup modul-modul yang memang tersedia pada aplikasi, yaitu halaman beranda, pencarian artikel, kategori, tag, detail artikel, API headline, API saran pencarian, pencatatan *read completion*, pelacakan iklan, autentikasi admin panel, serta aksi workflow artikel di panel CMS. Pengujian dilakukan dengan menyusun skenario input pada setiap modul kemudian mencocokkannya dengan keluaran yang diharapkan. Hasil pengujian kemudian dicatat dalam bentuk tabel agar memudahkan proses evaluasi dan penelusuran jika ditemukan kesalahan atau perilaku yang belum sesuai.

Contoh format pengujian yang digunakan dalam penelitian ini disajikan pada tabel berikut.

| Nama Uji | Skenario Input | Output yang Diharapkan | Hasil Aktual | Status |
|----------|----------------|------------------------|--------------|--------|
| Akses beranda | Mengakses URL `/` | Halaman beranda tampil dengan daftar artikel terbaru | Halaman beranda tampil normal | Berhasil |
| Pencarian artikel | Mengakses URL `/search?q=jogja` | Sistem menampilkan artikel yang sesuai kata kunci | Hasil pencarian muncul | Berhasil |
| Detail artikel | Mengakses URL `/article/{slug}` untuk artikel berstatus published | Halaman artikel tampil lengkap | Artikel tampil sesuai data | Berhasil |
| Autentikasi admin | Login dengan akun terdaftar pada `/admin/login` | Pengguna diarahkan ke panel CMS | Login berhasil dan masuk ke dashboard | Berhasil |
| Submit workflow | Penulis memilih aksi submit pada artikel draft | Status berubah menjadi submitted | Status artikel berubah sesuai workflow | Berhasil |

### 3.2.2.5 Evaluasi dan Perbaikan

Tahap evaluasi dan perbaikan dilakukan setelah pengujian selesai untuk menilai sejauh mana hasil implementasi telah memenuhi kebutuhan yang ditetapkan pada Bab I. Dalam siklus Waterfall, tahap ini berfungsi sebagai proses verifikasi akhir terhadap kekurangan yang masih muncul pada hasil pengujian, baik berupa kesalahan fungsional, ketidaksesuaian alur kerja, maupun aspek antarmuka yang perlu disempurnakan. Evaluasi ini penting agar sistem tidak hanya berjalan secara teknis, tetapi juga sesuai dengan kebutuhan pengguna dan konteks operasional redaksi.

Berdasarkan hasil pengujian *black box*, proses perbaikan diarahkan pada aspek-aspek yang paling berpengaruh terhadap pengalaman pengguna dan ketepatan alur kerja, seperti pembatasan hak akses berdasarkan peran, penguncian tahapan workflow artikel, validasi input, dan penyesuaian tampilan antarmuka pada perangkat berbeda. Jika ditemukan kekurangan pada proses pengolahan artikel, maka perbaikan dilakukan pada lapisan yang sesuai, misalnya pada middleware, *policy*, model, atau komponen antarmuka yang terlibat. Mekanisme ini membuat proses perbaikan tetap terarah dan tidak mengganggu bagian sistem yang sudah berjalan dengan benar.

Hasil evaluasi menunjukkan bahwa solusi yang dikembangkan telah menjawab permasalahan utama yang diidentifikasi pada Bab I, yaitu kontrol akses yang belum optimal, workflow editorial yang belum terstruktur, dan koordinasi revisi yang belum terintegrasi. Dengan implementasi RBAC dan workflow berbasis sistem, proses pengelolaan berita menjadi lebih terkontrol dan terdokumentasi. Oleh karena itu, sistem dinyatakan telah memenuhi tujuan penelitian dan siap digunakan serta diserahkan kepada pihak redaksi Kabar Jogja di lingkungan RBTV sebagai perangkat CMS yang mendukung proses publikasi berita secara lebih terstruktur.
