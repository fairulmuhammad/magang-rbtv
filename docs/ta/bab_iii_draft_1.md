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

2. **Perancangan Sistem**

3. **Implementasi Sistem**

4. **Pengujian Sistem**

5. **Evaluasi dan Perbaikan**
