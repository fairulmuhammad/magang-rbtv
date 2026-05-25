# METODOLOGI PENELITIAN

## Objek Penelitian

Objek penelitian dalam tugas akhir ini adalah *Content Management System* (CMS) Portal Berita Kabar Jogja yang berada di bawah naungan PT Birama Media (RBTV). CMS tersebut digunakan sebagai sistem internal untuk mendukung proses pengelolaan konten berita, mulai dari penulisan, penyuntingan, revisi, hingga publikasi artikel ke portal berita Kabar Jogja. Penelitian difokuskan pada sisi *back-end* atau sistem administrasi CMS yang digunakan oleh pengguna dengan peran tertentu, seperti administrator, supervisor, dan penulis artikel. Fokus penelitian diarahkan pada analisis alur kerja pengelolaan berita, pembagian hak akses pengguna, serta proses workflow publikasi berita yang berjalan pada sistem saat ini.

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

Tahap pengumpulan data dilakukan melalui observasi dan wawancara. Observasi dilakukan terlebih dahulu untuk memahami proses pengelolaan berita pada sistem berjalan, mulai dari penulisan artikel hingga publikasi berita. Hasil observasi kemudian divalidasi dan diperdalam melalui wawancara dengan pihak yang terlibat dalam pengelolaan portal berita guna memperoleh informasi yang lebih detail mengenai kebutuhan sistem dan kendala yang dihadapi pengguna.

> (output tambahan data
> 1. Mecah tabel analisis permasalahan dari identifikasi masalah
> 2. data pengguna
> 3. alur pengelolaan sebelumnya)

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

Tahap implementasi sistem dilakukan setelah proses perancangan selesai. Pada tahap ini, hasil perancangan workflow, UML, dan wireframe diimplementasikan ke dalam bentuk aplikasi CMS Portal Berita Kabar Jogja berbasis web menggunakan Laravel 12 dan MySQL. Implementasi sistem mencakup fitur autentikasi pengguna, pengelolaan artikel, kategori, tag, manajemen pengguna, serta workflow editorial dengan penerapan *Role-Based Access Control* (RBAC) sesuai peran pengguna pada sistem.

1. Laravel
2. MySQL
3. PHP
4. Docker
5. Github
6. Vscode
7. Figma

d. **Pengujian**

e. **Maintenance**

#### Penyusunan Laporan

Tahap akhir dilakukan dengan menyusun laporan penelitian berdasarkan seluruh proses penelitian yang telah dilakukan mulai dari identifikasi masalah hingga hasil pengembangan dan pengujian sistem.

## Alat dan Bahan

(Isi bagian ini sesuai kebutuhan, belum tersedia dalam dokumen asli)
