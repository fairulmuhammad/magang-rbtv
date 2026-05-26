# METODOLOGI PENELITIAN

## Objek Penelitian

Objek penelitian dalam tugas akhir ini adalah *Content Management System* (CMS) Portal Berita Kabar Jogja yang berada di bawah naungan PT Birama Media (RBTV). CMS tersebut digunakan sebagai sistem internal untuk mendukung proses pengelolaan konten berita, mulai dari penulisan, penyuntingan, revisi, hingga publikasi artikel ke portal berita Kabar Jogja. Penelitian difokuskan pada sisi *back-end* atau sistem administrasi CMS yang digunakan oleh pengguna dengan peran tertentu, seperti administrator, supervisor, dan penulis artikel. Fokus penelitian diarahkan pada analisis alur kerja pengelolaan berita, pembagian hak akses pengguna, serta proses workflow publikasi berita yang berjalan pada sistem saat ini.

## Alat dan Bahan

Penelitian ini menggunakan sejumlah sarana penunjang yang dikelompokkan ke dalam dua bagian utama, yaitu data penelitian serta alat atau instrumen penelitian.

### 1. Data Penelitian
Data penelitian merupakan informasi yang digunakan sebagai landasan dalam menganalisis permasalahan dan merumuskan spesifikasi kebutuhan sistem CMS Portal Berita Kabar Jogja. Data yang dikumpulkan dalam penelitian ini berupa:
- **Data Primer:** Diperoleh secara langsung melalui metode observasi terhadap alur kerja operasional pengelolaan berita di redaksi Kabar Jogja. Selain itu, data juga didapatkan dari hasil wawancara mendalam dengan pihak yang terlibat langsung (penulis, editor, dan redaktur) guna menggali informasi detail terkait kendala operasional dan kebutuhan pembatasan hak akses berbasis peran (RBAC).
- **Data Sekunder:** Bersumber dari tinjauan studi literatur, jurnal ilmiah terdahulu, dokumentasi teknis teknologi yang digunakan, serta buku panduan akademik yang menjadi acuan dalam penguatan landasan teori dan format baku penyusunan struktur laporan akhir.

### 2. Alat dan Instrumen Penelitian
Alat atau instrumen penelitian mencakup seluruh perangkat yang digunakan untuk memproses data, merancang *wireframe*, menyusun kode sumber, serta menguji kinerja sistem aplikasi CMS. Instrumen ini diklasifikasikan menjadi perangkat keras (*hardware*) dan perangkat lunak (*software*) dengan rincian spesifikasi dan fungsionalitas sebagaimana diuraikan pada Tabel 3.1 berikut.

**Tabel 3.1 Alat dan Instrumen Penelitian**

| Kategori | Nama Instrumen | Spesifikasi / Fungsi |
|---|---|---|
| Hardware | Laptop / PC | Media utama untuk pengembangan aplikasi, perancangan desain, dan penyusunan naskah laporan penelitian |
| Hardware | Server / Cloud Hosting | Lingkungan *deployment* untuk kebutuhan uji coba (*testing*) dan operasional implementasi sistem portal berita |
| Software | Laravel 12 & PHP 8.2 | *Framework* utama dan bahasa pemrograman *back-end* yang bertugas membina kerangka logika aplikasi, kontrol *workflow*, dan konfigurasi keamanan RBAC |
| Software | MySQL | Sistem Manajemen Basis Data (DBMS) fungsional guna menyimpan serta melacak rekam jejak data pengguna dan artikel secara relasional |
| Software | Docker | Platform kontainerisasi (diselaraskan dengan Laravel Octane) untuk memastikan stabilitas lingkungan operasional dan konsistensi infrastruktur pengembangan |
| Software | Visual Studio Code | *Integrated Development Environment* (IDE) yang difungsikan untuk menulis, menyunting, dan menyusun kode baris sistem aplikasi |
| Software | Figma | Perangkat perancangan arsitektur antarmuka yang ditujukan untuk meramu desain tata letak *wireframe* dan prototipe UI/UX |
| Software | GitHub | Platform sistem kendali versi (*Version Control System*) yang digunakan untuk mencadangkan kode, kolaborasi, dan menelusuri rekaman histori perubahan repositori |

## Alur Penelitian

Alur penelitian ini disusun sebagai tahapan yang digunakan dalam proses penelitian dan pengembangan kembali CMS Portal Berita Kabar Jogja secara terstruktur. Penelitian diawali dengan identifikasi permasalahan dan pengumpulan data melalui observasi dan wawancara untuk memahami kondisi sistem dan kebutuhan pengguna. Data yang diperoleh kemudian dianalisis sebagai dasar perancangan workflow sistem usulan, perancangan sistem menggunakan UML, serta perancangan antarmuka pengguna. Hasil perancangan selanjutnya diimplementasikan ke dalam bentuk sistem dan dilanjutkan dengan proses pengujian.

### Flowchart Penelitian

Langkah penelitian dalam pengembangan CMS portal berita dilakukan secara bertahap mulai dari identifikasi masalah hingga penyusunan laporan penelitian. Alur langkah penelitian dapat dilihat pada *[Gambar x.x.]*

Berdasarkan flowchart tersebut, tahapan penelitian yang dilakukan meliputi:

#### Identifikasi Masalah

Tahap identifikasi masalah dilakukan untuk menentukan permasalahan utama pada CMS Portal Berita Kabar Jogja yang menjadi dasar pengembangan sistem. Pada tahap ini peneliti meninjau proses pengelolaan berita dan pengaturan hak akses pengguna pada sistem yang sedang digunakan. Hasil identifikasi menunjukkan bahwa pengelolaan hak akses pengguna belum diterapkan secara optimal berdasarkan peran masing-masing pengguna sehingga diperlukan pengembangan CMS yang mampu mengelola akses pengguna secara lebih terstruktur.

1. **Observasi**

Observasi dilakukan dengan mengamati secara langsung proses pengelolaan berita CMS Portal Berita Kabar Jogja. Kegiatan observasi difokuskan pada alur kerja pengelolaan berita mulai dari proses penulisan, revisi, supervisi, hingga publikasi artikel.

Berdasarkan hasil observasi yang dilakukan pada sistem pengelolaan Portal Berita Kabar Jogja, sistem yang digunakan saat ini merupakan Content Management System (CMS) berbasis WordPress. Sistem tersebut digunakan dalam proses pengelolaan berita mulai dari penulisan artikel hingga publikasi berita. CMS yang digunakan telah mendukung beberapa kebutuhan utama redaksi seperti pembuatan artikel, preview artikel, pengelolaan kategori berita, dan pengelolaan iklan.

Alur kerja pengelolaan berita dimulai dengan artikel berita yang berasal dari hasil peliputan ditulis ke dalam CMS oleh penulis, setelah artikel selesai dibuat, berita masuk ke tahap review oleh supervisor sebelum diteruskan kepada redaktur untuk dipublikasikan atau ditolak. Dalam pelaksanaannya, alur kerja yang diamati mengikuti pola kerja yang sudah digunakan selama ini di lingkungan redaksi. Untuk memperjelas tahapan workflow pengelolaan berita pada sistem yang berjalan, alur proses tersebut ditunjukkan pada Gambar x.x berikut.

![](media/image1.png){width="5.513888888888889in" height="3.4160695538057744in"}

Penggunaan grup WhatsApp terlihat dalam koordinasi proses pengolahan berita antar pengguna. Koordinasi tersebut dilakukan selama proses review dan publikasi artikel berlangsung. Selain itu, CMS terlihat dapat diakses melalui perangkat mobile dengan tampilan yang responsif. Namun, pada proses review artikel yang diamati, koordinasi revisi artikel masih dilakukan melalui WhatsApp dibandingkan melalui CMS.

Dalam operasional sistem, terdapat tiga peran pengguna, yaitu admin atau redaktur, editor atau supervisor, dan penulis. Admin atau redaktur melakukan final review terhadap artikel sebelum dipublikasikan, editor atau supervisor melakukan validasi atau review artikel, sedangkan penulis bertugas mencari informasi dan menulis berita ke dalam CMS. Aktivitas pengguna dalam mengelola berita digambarkan melalui *[Gambar x.x]* berikut. ![](media/image2.png){width="5.513888888888889in" height="3.1546030183727036in"}

Pada penggunaan sistem, alur kerja antar pengguna belum memiliki pembatasan yang jelas sesuai workflow berita. Berdasarkan proses yang diamati, penulis masih dapat melakukan publikasi artikel secara langsung tanpa melalui tahapan pemeriksaan Supervisor dan persetujuan Redaktur. Kondisi tersebut menunjukkan bahwa pengaturan hak akses dan alur proses pada sistem masih belum terstruktur sesuai pembagian peran pengguna.

2. **Wawancara**

Wawancara dilakukan kepada pihak yang terlibat dalam pengelolaan CMS Portal Berita Kabar Jogja. Wawancara ini bertujuan untuk memvalidasi hasil observasi sistem berjalan yang sebelumnya telah dilakukan serta guna mendapat informasi lebih mendalam, terutama terkait alur kerja pengelolaan berita, pembagian hak akses pengguna, proses koordinasi antar pengguna, serta kendala penggunaan sistem.

Berdasarkan hasil wawancara, alur pengelolaan berita dimulai dari penulis membuat artikel, kemudian artikel diperiksa oleh supervisor apakah lanjut ke redaktur atau dikembalikan ke penulis untuk diperbaiki sebelum disetujui redaktur untuk dipublikasikan. Dalam prosesnya. Koordinasi revisi dan persetujuan masih banyak dilakukan melalui WhatsApp.

Narasumber menjelaskan bahwa sistem telah memiliki pembagian peran seperti penulis, supervisor, dan redaktur. Namun, pembatasan aktivitas pengguna di dalam CMS belum sepenuhnya diterapkan sesuai peran tersebut. Dalam kondisi tertentu, penulis masih dapat mengunggah atau mempublikasikan artikel setelah memperoleh persetujuan melalui komunikasi eksternal.

Selain itu, sistem belum menyediakan fitur revisi atau komunikasi internal secara langsung di dalam CMS. Proses revisi masih dilakukan secara manual melalui media eksternal. Narasumber juga menyampaikan bahwa penggunaan CMS melalui perangkat mobile masih kurang nyaman dan penanganan error sistem masih bergantung pada pihak teknis.

Berdasarkan hasil wawancara, sistem CMS Portal Berita Kabar Jogja telah memiliki pembagian peran pengguna seperti penulis, supervisor, dan redaktur. Namun, penerapan hak akses pada sistem masih belum sepenuhnya membatasi aktivitas pengguna sesuai perannya.

3. **Analisis Permasalahan Sistem Berjalan**

Berdasarkan hasil observasi dan wawancara yang telah dilakukan, ditemukan beberapa permasalahan pada sistem CMS Portal Berita Kabar Jogja. Permasalahan tersebut dianalisis sebagai dasar dalam menentukan kebutuhan pengembangan sistem yang akan dibangun. Hasil analisis permasalahan sistem berjalan ditunjukkan pada Tabel x.x berikut

| No. | Permasalahan | Penyebab | Dampak | Kebutuhan Sistem |
|-----|--------------|----------|--------|------------------|
| 1. | Workflow pengelolaan berita belum terkontrol otomatis | Sistem belum memiliki mekanisme workflow enforcement dan penguncian tahapan proses | Tahapan kerja dapat dilewati dan proses validasi masih bergantung pada komunikasi manual | Sistem workflow terstruktur yang mampu mengontrol tahapan proses berita secara otomatis |
| 2. | Pembatasan hak akses pengguna belum berjalan optimal | Hak akses pengguna belum dibatasi secara ketat berdasarkan role dan status proses artikel | Pengguna masih dapat melakukan tindakan di luar tanggung jawab perannya | Penerapan RBAC sesuai dengan tugas dan tanggung jawab pengguna |
| 3. | Proses koordinasi dan revisi artikel belum terintegrasi | Sistem belum menyediakan fitur komunikasi, revisi, dan dokumentasi workflow secara internal | Riwayat revisi sulit dilacak dan koordinasi kerja dilakukan melalui WhatsApp | Fitur komunikasi, revisi, dan dokumentasi workflow di dalam CMS |
| 4. | Penggunaan sistem pada perangkat mobile belum optimal | Antarmuka sistem kurang fleksibel untuk proses review dan pengelolaan artikel melalui perangkat mobile, terutama penggunaan di lapangan | Penggunaan lebih sering menggunakan media eksternal | Antarmuka sistem yang lebih fleksibel dan *mobile-friendly* |

Dari berbagai permasalahan yang ditemukan, penelitian ini difokuskan pada pengembangan workflow management dan RBAC pada CMS Portal Berita Kabar Jogja. Fokus tersebut dipilih karena pengendalian tahapan kerja dan pembatasan akses pengguna menjadi bagian yang berpengaruh terhadap proses pengelolaan berita secara keseluruhan. Melalui pengembangan tersebut, sistem diharapkan mampu mendukung proses pengelolaan berita yang lebih terstruktur, terkontrol, dan sesuai dengan peran masing-masing pengguna.

#### Studi Literatur

Studi literatur dilakukan dengan mempelajari berbagai referensi yang berkaitan dengan CMS, portal berita, workflow management, RBAC, Laravel, dan metode pengembangan waterfall. Studi literatur digunakan sebagai dasar pendukung dalam proses analisis dan pengembangan sistem.

#### Pengumpulan Data

Tahap pengumpulan data merupakan langkah krusial untuk memperoleh pemahaman komprehensif mengenai mekanisme pengelolaan berita yang tengah berjalan pada Portal Berita Kabar Jogja. Tahapan ini dilakukan secara terpadu melalui metode observasi langsung terhadap alur operasional redaksi, dilanjutkan dengan wawancara mendalam bersama pihak-pihak yang terlibat langsung dalam penggunaan sistem. Hasil dari pendekatan ini tidak hanya memvalidasi kondisi aktual di lapangan, namun juga mengidentifikasi secara spesifik kendala dan kebutuhan fungsional pengguna dalam mengelola konten berita harian.

Berdasarkan data yang terkumpul, diperoleh gambaran terperinci mengenai celah pada sistem berjalan yang menjadi dasar utama perancangan solusi restrukturisasi. Fokus utama perbaikan diarahkan pada penguatan kontrol akses (RBAC) dan tata kelola *workflow* yang lebih sistematis. Hasil pengumpulan data tersebut kemudian dianalisis dan dirangkum ke dalam beberapa tabel identifikasi. Tabel 3.2 menguraikan analisis permasalahan utama yang ditemukan, Tabel 3.3 memetakan struktur peran pengguna, dan Tabel 3.4 menjelaskan alur operasional sistem sebelumnya beserta kendalanya.

**Tabel 3.2 Analisis Hasil Identifikasi Masalah**

| No | Jenis Masalah | Temuan di Lapangan | Sumber Data (Observasi/Wawancara) | Kebutuhan Sistem |
|---|---|---|---|---|
| 1 | *Workflow* pengelolaan berita belum terkontrol secara otomatis | Penulis masih dapat mempublikasikan artikel secara langsung tanpa harus melalui tahapan validasi *supervisor*. | Observasi dan Wawancara | Sistem *workflow* terstruktur yang mampu mengontrol tahapan proses pengelolaan berita secara otomatis |
| 2 | Pembatasan hak akses pengguna belum berjalan optimal | Pengguna dapat melakukan tindakan di luar tanggung jawab perannya karena tidak ada pembatasan fitur berbasis peran. | Wawancara | Penerapan *Role-Based Access Control* (RBAC) yang membatasi hak akses sesuai peran dan tugas pengguna |
| 3 | Proses koordinasi dan revisi artikel tidak terintegrasi | Proses persetujuan dan revisi artikel dilakukan melalui media komunikasi eksternal (WhatsApp), sehingga riwayat revisi sulit dilacak. | Observasi | Fitur komunikasi, catatan revisi, dan dokumentasi tahapan *workflow* yang terintegrasi di dalam CMS |
| 4 | Penggunaan sistem pada perangkat *mobile* belum optimal | Antarmuka kurang responsif untuk menunjang kegiatan *review* atau unggah artikel di lapangan, penanganan *error* sangat bergantung pada tim teknis. | Wawancara | Antarmuka sistem yang lebih responsif, *mobile-friendly*, dan penanganan *error* yang baik |

**Tabel 3.3 Data Pengguna (Role)**

| Nama Peran (Role) | Jumlah Pengguna (Estimasi) | Tugas Utama dalam Workflow | Hak Akses yang Dibutuhkan |
|---|---|---|---|
| Admin / Redaktur | 1-2 | Melakukan persetujuan akhir (*final review*) dan mempublikasikan atau mengarsipkan artikel berita. | Mengelola data pengguna, mengatur peran, serta hak akses penuh terhadap seluruh siklus pengelolaan artikel. |
| Editor / Supervisor | 2-3 | Melakukan peninjauan awal (*review*), memvalidasi konten, dan memberikan catatan revisi sebelum tahap publikasi. | Mengubah status artikel ke tahap *review*, memberikan revisi, dan mengembalikan artikel kepada penulis. |
| Penulis | 5-10 | Mencari informasi di lapangan, menulis draf artikel, dan mengirimkannya untuk ditinjau oleh editor. | Membuat, mengubah, menyimpan, dan mengajukan artikel hasil laporannya ke sistem *workflow*. |

**Tabel 3.4 Alur Workflow Sistem Sebelumnya**

| Tahapan | Pelaku | Aktivitas | Tools/Media yang Digunakan | Catatan (Kendala) |
|---|---|---|---|---|
| Penulisan | Penulis | Menulis draf artikel berdasarkan hasil peliputan lapangan dan menyimpannya. | CMS WordPress | Penulis memiliki akses fungsional ke fitur publikasi secara mandiri tanpa penguncian sistem. |
| Peninjauan | Supervisor | Memeriksa draf artikel dari penulis sebelum meneruskannya ke tahapan persetujuan redaktur. | CMS WordPress & WhatsApp | Koordinasi dan pemberian catatan revisi sering dilakukan di luar CMS sehingga sulit dilacak sistem. |
| Persetujuan | Redaktur | Melakukan pengecekan terakhir, menyetujui, dan mempublikasikan artikel ke portal berita. | CMS WordPress & WhatsApp | Jejak rekam persetujuan tidak tercatat otomatis dalam log sistem. |

#### Pengembangan Sistem

Tahap pengembangan sistem dilakukan dengan membangun CMS portal berita berbasis web menggunakan metode Waterfall. Sistem dikembangkan dengan menerapkan fitur workflow artikel dan mekanisme RBAC agar proses pengelolaan berita menjadi lebih terstruktur dan hak akses pengguna dapat dibatasi sesuai peran masing-masing.

Metode pengembangan sistem yang digunakan dalam penelitian ini adalah metode Waterfall. Metode ini dipilih karena kebutuhan pengembangan CMS Portal Berita Kabar Jogja telah ditentukan sejak tahap analisis, terutama pada pengelolaan hak akses pengguna dan workflow artikel, sehingga proses pengembangan dapat dilakukan secara bertahap dan terarah. Tahapan waterfall yang digunakan pada penelitian ini meliputi analisis, desain, implementasi, pengujian, dan maintenance. Alur metode waterfall dapat dilihat pada *[Gambar x.x]* berikut.

![](media/image3.png){width="4.166453412073491in" height="2.0799529746281715in"}

Berdasarkan flowchart tersebut, tahapan pengembangan sistem yang dilakukan meliputi:

a. **Analisis**

Hasil analisis permasalahan pada sistem berjalan menjadi dasar dalam penyusunan kebutuhan sistem pada pengembangan CMS Portal Berita Kabar jogja. Kebutuhan sistem terdiri dari kebutuhan fungsional dan kebutuhan non-fungsional, seperti yang terlihat pada *[Tabel x.x]*, yang disusun berdasarkan kebutuhan workflow pengelolaan berita dan pembatasan pengguna pada sistem.

| No. | Aktor | Kebutuhan Fungsional | Deskripsi |
|-----|-------|----------------------|------------|
| 1. | Semua User | Login sistem | Sistem melakukan autentikasi pengguna menggunakan akun terdaftar |
| 2. | Semua User | Logout sistem | Pengguna dapat keluar dari sistem setelah selesai menggunakan CMS |
| 3. | Semua User | Membuat artikel | Pengguna dapat membuat dan menyimpan artikel berita |
| 4. | Semua User | Mengubah artikel | Pengguna dapat mengubah artikel sesuai kewenangan dan status workflow artikel |
| 5. | Semua User | Melihat status workflow artikel | Sistem menampilkan status workflow artikel yang sedang diproses |
| 6. | Semua User | Melihat riwayat aktivitas artikel | Sistem menampilkan riwayat revisi, approval, dan publikasi artikel |
| 7. | Semua User | Memberikan komentar atau feedback | Sistem menyediakan fitur komentar atau catatan pada artikel |
| 8. | Semua User | Menerima notifikasi workflow | Sistem memberikan notifikasi terkait perubahan status artikel |
| 9. | Penulis | Mengirim artikel | Penulis dapat mengirim artikel ke tahap review supervisor |
| 10. | Penulis | Melihat hasil review artikel | Penulis dapat melihat hasil revisi/atau catatan perbaikan artikel |
| 11. | Supervisor | Review artikel | Supervisor dapat memeriksa artikel yang dikirim oleh penulis |
| 12. | Supervisor | Memberikan revisi artikel | Supervisor dapat memberikan revisi dan mengembalikan artikel kepada penulis |
| 13. | Supervisor | Menyetujui artikel | Supervisor dapat memberikan approval artikel sebelum diteruskan ke redaktur |
| 14. | Supervisor | Follow up artikel | Supervisor menindaklanjuti artikel yang telah disetujui untuk diteruskan ke redaktur |
| 15. | Redaktur | Final approval artikel | Redaktur dapat melakukan persetujuan akhir terhadap artikel |
| 16. | Redaktur | Publikasi artikel | Redaktur dapat mempublikasikan artikel yang telah melewati seluruh tahapan |
| 17. | Redaktur | Kelola data pengguna | Redaktur dapat menambah, mengubah, dan menghapus data pengguna sistem |
| 18. | Redaktur | Kelola role/hak akses | Redaktur dapat mengatur hak akses pengguna |
| 19. | Redaktur | Monitoring aktivitas pengguna | Redaktur dapat memantau aktivitas pengguna dan proses workflow artikel |
| 20. | Sistem | Validasi workflow artikel | Sistem memastikan artikel melewati tahapan workflow sesuai urutan proses yang ditetapkan |
| 21. | Sistem | Penguncian tahapan workflow | Sistem mencegah pengguna melewati tahapan tanpa validasi |
| 22. | Sistem | Pembatasan hak akses berbasis role | Sistem membatasi akses fitur dan tindakan pengguna berdasarkan role masing-masing |
| 23. | Sistem | Pembatasan publikasi artikel | Sistem hanya mengizinkan role redaktur yang melakukan publikasi artikel |

Selain kebutuhan fungsional, dalam mengembangkan sistem CMS Portal Berita Kabar Jogja dengan RBAC ini juga memetakan kebutuhan non-fungsional sebagai acuan kebutuhan yang menitikberatkan pada perilaku, kinerja, keamanan, dan batasan lingkungan yang mendukung beroperasinya sistem. Kebutuhan non-fungsional ini akan dirangkum dalam *[Tabel x.x]* berikut.

| No. | Kebutuhan Non Fungsional | Deskripsi |
|-----|---------------------------|------------|
| 1. | Keamanan sistem | Akses pengguna dibatasi sesuai role dan hak akses masing-masing |
| 2. | Kontrol workflow | Proses pengelolaan berita berjalan sesuai tahapan workflow yang telah ditentukan |
| 3. | Kemudahan penggunaan | Tampilan dan fitur sistem mudah digunakan oleh pengguna |
| 4. | Responsivitas sistem | Sistem perlu mendukung penggunaan multi-perangkat secara optimal |
| 5. | Integrasi sistem | Proses pengelolaan berita dilakukan dalam satu sistem terintegrasi |
| 6. | Dokumentasi aktivitas | Aktivitas seperti revisi, approval, dan publikasi tersimpan dalam sistem |
| 7. | Efisiensi sistem | Sistem membantu mengurangi koordinasi manual di luar CMS |
| 8. | Kontrol aktivitas pengguna | Aktivitas pengguna dikontrol berdasarkan role dan tahapan workflow artikel |
| 9. | Keandalan sistem | Sistem dapat digunakan dengan stabil selama proses pengelolaan berita berlangsung |

b. **Desain**

Tahap perancangan sistem dilakukan berdasarkan hasil analisis kebutuhan yang telah diperoleh sebelumnya. Pada tahap ini dilakukan perancangan workflow sistem usulan, perancangan struktur dan alur sistem menggunakan UML, serta perancangan antarmuka sistem. Hasil perancangan tersebut digunakan sebagai acuan dalam proses implementasi sistem.

1) **Workflow Usulan**

Flowchart workflow usulan pada *[Gambar x.x]* menggambarkan alur pengelolaan artikel pada CMS Portal Berita Kabar Jogja mulai dari proses penulisan hingga publikasi artikel. Alur dimulai ketika penulis membuat artikel dan melengkapi data artikel sebelum mengajukan artikel untuk ditinjau. Setelah artikel dikirim, sistem mengubah status artikel dan meneruskannya ke editor untuk proses review. Editor kemudian menentukan apakah artikel perlu direvisi atau dapat dilanjutkan ke tahap persetujuan redaktur. Jika revisi diperlukan, artikel dikembalikan kepada penulis beserta catatan perbaikan untuk diajukan kembali. Apabila artikel disetujui, redaktur melakukan verifikasi akhir sebelum artikel dipublikasikan atau diarsipkan. Selain itu, sistem juga mengelola perubahan status artikel, pengiriman notifikasi, dan pencatatan waktu publikasi selama workflow berlangsung.

![](media/image4.png){width="5.513888888888889in" height="3.757924321959755in"}

2) **Use Case Diagram Article**

Use case diagram manajemen artikel dirancang untuk menggambarkan pembagian hak akses dan tanggung jawab pengguna dalam proses pengelolaan artikel pada CMS Portal Berita Kabar Jogja. Diagram pada *[Gambar x.x]*, menunjukkan interaksi antara Penulis, Editor/Supervisor, dan Admin/Redaktur terhadap fitur-fitur yang tersedia pada sistem sesuai dengan peran masing-masing. Penulis bertugas membuat artikel, Editor/Supervisor melakukan peninjauan dan verifikasi konten, Admin/Redaktur menangani publikasi dan pengarsipan artikel.

![](media/image5.png){width="5.513888888888889in" height="2.4790201224846893in"}

3) **Use Case Diagram User**

Use case diagram manajemen user dirancang untuk menggambarkan proses pengelolaan pengguna dan pembagian hak akses pada CMS Portal Berita Kabar Jogja. Diagram pada *[Gambar x.x]* menunjukkan bahwa Admin/Redaktur berperan sebagai aktor utama dalam pembuatan akun, pembaruan data pengguna, pengaturan peran, penghapusan akun, serta pengelolaan hak akses panel sistem. Sementara itu, Editor/Supervisor dan Penulis menerima hak akses sesuai peran yang telah ditetapkan.

![](media/image6.png){width="5.513888888888889in" height="2.537247375328084in"}

4) **Activity Diagram Article**

Activity diagram manajemen artikel dirancang untuk menggambarkan alur pengelolaan artikel pada CMS mulai dari proses penulisan draf, pengiriman artikel untuk ditinjau, proses revisi, hingga publikasi artikel. Diagram pada *[Gambar x.x]* menunjukkan perpindahan status workflow artikel antara Penulis, Supervisor, dan Redaktur selama proses editorial berlangsung. Selain itu, diagram ini juga menggambarkan peran sistem dalam mengelola perubahan status artikel, penyimpanan data, pencatatan timestamp workflow, serta log audit pada setiap aktivitas pengelolaan artikel.

![](media/image7.png){width="5.513888888888889in" height="3.4645964566929135in"}

5) **Activity Diagram User**

Activity diagram manajemen Users dirancang untuk menggambarkan alur pengelolaan akun dan hak akses pengguna pada CMS Portal Berita Kabar Jogja. Diagram pada *[Gambar x.x]* di bawah ini menunjukkan proses penambahan pengguna baru, validasi data dan kewenangan akses oleh sistem, hingga sinkronisasi peran dan hak akses pengguna ke dalam basis data. Selain itu, diagram ini juga menggambarkan proses pembaruan peran atau izin akses pengguna yang dilakukan oleh redaktur atau super admin melalui panel manajemen pengguna.

![](media/image8.png){width="5.513888888888889in" height="3.5092629046369206in"}

6) **Sequence Diagram Article**

Sequence diagram article workflow dirancang untuk menggambarkan interaksi antara penulis, sistem CMS, supervisor, redaktur, dan basis data selama proses pengelolaan artikel berlangsung. Diagram pada *[Gambar x.x]* menunjukkan bagaimana setiap pengguna berkomunikasi dengan sistem dalam proses pengiriman artikel, peninjauan artikel, pemberian revisi, persetujuan artikel, hingga publikasi artikel. Selain itu, diagram ini juga memperlihatkan interaksi sistem dengan basis data dalam proses penyimpanan perubahan status artikel serta pengiriman notifikasi kepada pengguna pada setiap tahapan workflow editorial.

![](media/image9.png){width="5.513888888888889in" height="3.42920384951881in"}

7) **Class Diagram**

Class diagram pada *[Gambar x.x]* menggambarkan struktur utama sistem CMS Portal Berita Kabar Jogja beserta hubungan antar class yang mendukung proses workflow editorial dan pengelolaan hak akses pengguna. Pada diagram ini, User berperan sebagai aktor sistem yang dapat memiliki lebih dari satu role sesuai kebutuhan akses. Pengaturan hak akses dilakukan melalui relasi antara User, Role, dan Permission menggunakan konsep *Role-Based Access Control* (RBAC).

Article menjadi entitas utama dalam sistem karena digunakan untuk menyimpan data berita, seperti judul, isi artikel, kategori, serta status workflow artikel. Selain itu, artikel juga memiliki relasi dengan penulis, reviewer, dan approver sebagai bahan dari proses editorial mulai dari penulisan, review, revisi, hingga publikasi.

Untuk mendukung pengelompokkan konten, artikel terhubung dengan Category dan Tag sehingga berita dapat diklasifikasikan berdasarkan kategori dan topik tertentu. Diagram ini juga menggunakan WorkflowStatus berupa enum yang berfungsi sebagai representasi status artikel dalam workflow editorial, seperti draft, submitted, review approved, hingga published.

8) **Wireframe**

Pada tahap perancangan antarmuka, wireframe digunakan untuk menggambarkan struktur tampilan, navigasi, dan penempatan elemen pada setiap halaman sistem sebelum proses implementasi dilakukan. Perancangan dilakukan menggunakan Figma untuk memvisualisasikan alur dan kebutuhan fitur secara sederhana agar mudah dipahami dan dapat dikembangkan lebih lanjut ke dalam bentuk prototype yang sesuai dengan workflow pengguna pada CMS Portal Berita Kabar Jogja.

a) **Tampilan Halaman Login**

Halaman Login dirancang sebagai media autentikasi pengguna sebelum mengakses sistem CMS Portal Berita Kabar Jogja. Pada halaman ini direncanakan terdapat komponen input untuk memasukkan username atau email dan password pengguna. Selain itu, halaman ini juga menyediakan button untuk proses masuk ke dalam sistem. Rancangan halaman login dapat dilihat pada Gambar x.x berikut.

![](media/image10.png){width="5.481894138232721in" height="3.8978379265091863in"}

b) **Tampilan Halaman Dashboard**

Wireframe halaman dashboard dirancang untuk menggambarkan struktur tampilan utama pada CMS Portal Berita Kabar Jogja setelah pengguna berhasil masuk ke dalam sistem. Halaman ini direncanakan memiliki sidebar navigasi untuk mengakses fitur pengelolaan konten, ringkasan statistik sistem dalam bentuk kartu informasi, tabel artikel terbaru, fitur pencarian, serta visualisasi statistik publikasi artikel. Perancangan layout halaman dashboard dapat dilihat pada Gambar x.x

![](media/image11.png){width="4.205705380577428in" height="4.939453193350831in"}

c) **Tampilan Halaman Kelola Artikel**

Halaman beranda Artikel dirancang untuk membantu pengguna dalam mengelola data berita pada sistem CMS Portal Berita Kabar Jogja. Halaman ini menampilkan struktur berupa tabel artikel yang memuat informasi seperti judul artikel, kategori, penulis, status, tanggal publikasi. Selain itu, halaman ini juga direncanakan memiliki fitur pencarian, navigasi halaman, serta tombol aksi untuk menambah dan mengelola data artikel. Rancangan halaman beranda artikel dapat dilihat pada Gambar x.x.

![](media/image12.png){width="5.503652668416448in" height="4.7583858267716534in"}

Halaman tambah Artikel dirancang untuk mendukung proses input berita sebelum diproses dalam workflow sistem. Pada halaman ini direncanakan terdapat beberapa komponen input, seperti judul artikel, ringkasan, editor konten, unggah gambar, kategori, tag, status artikel, serta pengaturan publikasi. Selain itu, halaman ini juga menyediakan tombol aksi untuk menyimpan draft atau mengirim artikel ke tahap berikutnya. Rancangan halaman tambah artikel dapat dilihat pada Gambar x.x berikut.

![](media/image13.png){width="5.503583770778652in" height="4.150145450568679in"}

d) **Tampilan halaman kelola Users**

Halaman beranda Users dirancang untuk mengelola data akun pada sistem CMS Portal Berita Kabar Jogja. Halaman ini menampilkan daftar pengguna dalam bentuk tabel yang memuat informasi akun dan hak akses pengguna. Selain itu, terdapat fitur pencarian, navigasi halaman, serta tombol aksi untuk menambah dan mengelola data pengguna. Rancangan halaman beranda Users dapat dilihat pada Gambar x.x.

![](media/image14.png){width="5.482676071741032in" height="3.1175218722659666in"}

Halaman tambah pengguna dirancang sebagai media untuk menambahkan akun baru ke dalam sistem. Pada halaman ini direncanakan terdapat komponen input untuk memasukkan data pengguna dan pengaturan hak akses. Selain itu, halaman ini juga menyediakan tombol aksi untuk menyimpan atau membatalkan proses input data. Rancangan halaman tambah Users dapat dilihat pada Gambar x.x berikut.

![](media/image15.png){width="5.505685695538058in" height="3.1399245406824146in"}

c. **Implementasi**

Tahap implementasi sistem dilakukan setelah proses perancangan selesai. Pada tahap ini, hasil perancangan *workflow*, diagram UML, dan *wireframe* direalisasikan secara utuh ke dalam bentuk aplikasi perangkat lunak CMS Portal Berita Kabar Jogja. Implementasi berfokus pada pembangunan fitur autentikasi, manajemen data artikel (kategori dan tag), manajemen pengguna, serta logika *workflow* editorial terpusat dengan dukungan penuh *Role-Based Access Control* (RBAC) agar sesuai dengan desain pembatasan kewenangan pada sistem. Dalam mengeksekusi tahapan ini, pengembangan ditunjang oleh sejumlah teknologi terintegrasi, yang dirincikan sebagai berikut:

**1. Laravel 12**
Laravel versi 12 dipilih sebagai *framework* fondasi pengembangan arsitektur CMS ini. Sistem kerangka kerja berbasis MVC (*Model-View-Controller*) ini menyediakan fleksibilitas bawaan yang krusial bagi sistem, seperti migrasi basis data struktur artikel/pengguna dan pemrosesan keamanan otentikasi. Terlebih lagi, *middleware* Laravel sangat mendukung integrasi fungsi *Role-Based Access Control* secara presisi untuk menekan celah pelanggaran pembatasan kewenangan antarpengguna.

**2. MySQL**
MySQL digunakan sebagai peranti sistem manajemen basis data relasional (*Relational Database Management System* / RDBMS). Peran MySQL sangat vital untuk mengelola, menghubungkan, dan menyimpan berbagai kumpulan data dinamis (artikel, relasi kategori-tag, notifikasi, riwayat revisi dan status *workflow* pengguna) agar tetap sinkron dan aman dari kerusakan relasional.

**3. PHP 8.2**
PHP versi 8.2 difungsikan sebagai bahasa pemrograman utama (bahasa server / *back-end*) yang memproses logika seluruh sistem CMS. Kompatibilitasnya terhadap kerangka kerja Laravel 12 memastikan pemrosesan kode yang responsif, stabil, dan jauh lebih efisien, sekaligus memaksimalkan struktur *Object-Oriented Programming* (OOP) modern.

**4. Docker**
Docker, diimplementasikan bersamaan dengan konfigurasi Laravel Octane, digunakan untuk menciptakan lingkungan kontainerisasi aplikasi. Kehadiran Docker menjamin standardisasi kondisi lingkungan komputasi, memastikan tidak terjadinya inkonsistensi operasi dari tahap *development* awal menuju peluncuran (*deployment*) ke dalam server *production* stasiun redaksi.

**5. GitHub**
GitHub diutilisasikan sebagai perangkat manajemen kendali versi (*Version Control System*). Fasilitas ini berguna secara aktif untuk mencadangkan kode sumber secara terpusat, memantau riwayat revisi dan perbaikan galat kode seputar *workflow*, serta membuka kemungkinan kolaborasi atau transisi tongkat estafet pengerjaan teknis di masa mendatang secara sistematis.

**6. Visual Studio Code**
Visual Studio Code (VSCode) diposisikan sebagai aplikasi editor (*Integrated Development Environment* / IDE) utama untuk penyusunan deret program aplikasi. Alat ini dipergunakan guna mendukung proses rekayasa sistem yang mulus melalui antarmukanya yang ringan dan kemudahan untuk terhubung dengan lintasan terminal, ekstensi, dan basis repositori proyek yang menunjang efisiensi waktu.

**7. Figma**
Figma memainkan peran dominan di ranah *prototyping* dan perancangan *User Interface/User Experience* (UI/UX). Aplikasi desain kolaboratif ini dipergunakan untuk memetakan alur, peletakan fungsional elemen interaktif *wireframe* CMS (dasbor, form pengelolaan artikel, dsb), sebelum dialihbahasakan seutuhnya menjadi representasi halaman sistem yang hidup.

d. **Pengujian**

Setelah penyelesaian tahapan implementasi, sistem yang dibangun akan melalui tahapan pengujian perangkat lunak secara ketat dan terukur. Pelaksanaan pengujian perangkat lunak sistem pada penelitian ini akan dilakukan secara **otomatis** dan terstruktur menggunakan *framework* pengujian **PHPUnit** dengan kakas **Pest PHP**. Penerapan skema otomasi ini diformulasikan berdasarkan permintaan institusi redaksi (RBTV) untuk menjamin bahwa CMS memiliki integritas kode jangka panjang, mengurangi kelalaian verifikasi manual, dan yang terutama, mencegah terjadinya *regression* (kerusakan fitur *workflow* eksisting) apabila CMS menerima pembaruan berkala nantinya.

Skenario rancangan pengujian dikelompokkan ke dalam beberapa spektrum pengujian sesuai lapisan arsitektur. *Unit Testing* digunakan secara intensif guna menguji kemandirian fungsi logika kunci, semisal verifikasi kewenangan pembatasan fitur berbasis peran (RBAC). Pada level selanjutnya, diimplementasikan metode *Feature Testing* atau *Integration Testing* untuk memastikan validitas jalur interaksi antar-modul, misalnya pada kelancaran siklus tahapan *workflow* dari pengiriman draf penulis ke proses persetujuan oleh redaktur akhir. Sistem ini juga tidak lepas dari parameter *Black-box Testing* guna memeriksa kesesuaian output antarmuka fungsional dari simulasi sudut pandang pengguna aktual.

Rancangan rinci terkait kerangka penyusunan seluruh instrumen pengujian disajikan pada Tabel 3.5. Detail pencatatan hasil beserta tingkat keberhasilan jalannya pengujian kemudian akan didokumentasikan dan dipaparkan lebih lanjut pada penjabaran Bab IV.

**Tabel 3.5 Rancangan Pengujian Sistem**

| No Test | Fitur / Unit yang Diuji | Skenario Pengujian | Hasil yang Diharapkan | Status Otomatisasi |
|---|---|---|---|---|
| 1 | Autentikasi Pengguna | Pengguna memverifikasi jalur otentikasi menggunakan isian kredensial sah, serta simulasi injeksi kredensial rekayasa. | Sistem menjamin rute akses (dasbor) bagi masukan sah dan menetralisasi (menolak) upaya masukan tidak terdaftar. | Otomatis (PHPUnit/Pest) |
| 2 | Pembatasan Hak Akses Berbasis Peran (RBAC) | Intervensi silang; misalnya Penulis melakukan penetrasi akses paksa terhadap instrumen fungsional Redaktur. | Kebijakan *Authorization Exception* akan berlakon menangkis upaya akses lintas kewenangan yang tidak sah. | Otomatis (PHPUnit/Pest) |
| 3 | Fungsionalitas Pengelolaan Artikel | Pengguna membuat draf artikel, memanipulasi kategori informasi, menyimpan dan/atau mengirimkannya. | Data fungsional direkam presisi ke dalam relasi entitas tabel basis data dan menata otomatis perubahan status *workflow*. | Otomatis (PHPUnit/Pest) |
| 4 | Kestabilan *Workflow* dan Dokumentasi Revisi | Aktor Supervisor memandu interaksi transisi *workflow*, memulangkan struktur dokumen, dan menorehkan pesan revisi terkait artikel. | Sistem merespons interaksi dengan modifikasi nilai status komprehensif, mencadangkan log revisi, serta melahirkan *notification trigger*. | Otomatis (PHPUnit/Pest) |
| 5 | Publikasi Artikel Resmi | Aktor Redaktur memverifikasi persetujuan purnakonten pada simpul puncak sistem lalu mengubah transisi ke tahapan akhir. | Artikel bermigrasi menjadi karya operasional dan dipublikasikan; sistem membekukan waktu pencatatan (timestamp) secara final. | Otomatis (PHPUnit/Pest) |

e. **Maintenance**

Tahapan purnapengembangan diakhiri dengan formulasi fase *maintenance* atau prosedur pemeliharaan sistem. Perancangan skema keberlanjutan ini dimaksudkan untuk terus memupuk umur pakai jangka panjang dari CMS Portal Berita Kabar Jogja, serta sebagai upaya penanggulangan teknis manakala muncul pergeseran dinamis dari tuntutan ritme redaksional. Realisasi kebijakan teknis pemeliharaan akan dikomandokan dan dilimpahkan langsung pada entitas kepengurusan Tim Teknis internal dari RBTV.

Arsitektur pemeliharaan berdasar atas tiga metode penanganan utama: klasifikasi korektif, adaptif, dan perfektif. Mekanisme korektif difokuskan seputar tanggapan insidental guna menebas rintangan cacat sistem tak terduga (*bug-fix*). Mekanisme adaptif bergulir sebagai penyesuaian stabilitas, melingkupi pembaruan dukungan parameter sistem pihak luar. Serta pada tingkatan selanjutnya, mekanisme perfektif ditujukan untuk senantiasa memperhalus kualitas sistem (optimalisasi basis data / penambahan instrumen logis baru) berbasis hasil evaluasi utilitas pemakai. Perancangan penjabaran aktivitas pemeliharaan tertera secara padat melalui Tabel 3.6 di bawah ini.

**Tabel 3.6 Rencana Aktivitas Pemeliharaan Sistem**

| Jenis Maintenance | Frekuensi | Aktivitas | Penanggung Jawab |
|---|---|---|---|
| Korektif | Insidental (Situasional manakala terjadi distorsi fungsi) | Reparasi urgensi dari temuan kode bermasalah (*bug fix*), intervensi kendala antarmuka minor, serta perbaikan anomali teknis proses *run-time* produksi. | Tim Teknis RBTV |
| Adaptif | Semesteran (Penyesuaian transisi / per semester) | Refaktor pemutakhiran standar versi konfigurasi modul dependensi program, rekam medis pencadangan data periodik (*Backup Protocol*). | Tim Teknis RBTV |
| Perfektif | Tahunan (Evaluasi tutup tahun) | Pembersihan celah performa lambat, rekalkulasi integritas indeks sistem basis data, serta injeksi pemutakhiran elemen baru sesuai evaluasi staf redaksi. | Tim Teknis RBTV |

#### Penyusunan Laporan

Tahapan paripurna yang menutup keseluruhan rantai siklus rekayasa perangkat lunak CMS Portal Berita Kabar Jogja bermuara pada fase penyusunan naskah pelaporan keilmuan akademis. Prosesi kompilasi dokumentasi ilmiah ini merupakan bentuk perwujudan konkret secara naratif terhadap setiap jengkal tindak operasional; diawali dari ekskavasi masalah, pemetaan metode logis terstruktur, pembangunan sintaks perangkat lunak, hingga penelaahan statistik hasil pengujian komprehensif.

Tata format penyusunan dokumen akan mengacu secara definitif pada instrumen panduan penyusunan naskah Tesis atau Tugas Akhir sarjana yang dipersyaratkan oleh institusi akademis yang bernaung. Turut didalamnya akan dijabarkan sejumlah arsip keilmuan pelengkap dalam wujud lampiran—mencakup rincian fundamental dari cuplikan kode (*source code*), lembar rekapitulasi data keluaran fase otomasi tes pengujian, serta rangkuman potret citra (antarmuka implementasi aplikasi sistem dan bagan rekayasa sistem). Dokumentasi terintegrasi ini diproyeksikan selain sebagai justifikasi penutup riset, juga disematkan agar berfungsi mulus menjadi jembatan panduan komprehensif bagi penelitian akademik serupa di masa yang akan datang.
