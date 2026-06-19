

<!-- PAGE 1 -->


[PLACEHOLDER GAMBAR: Halaman 1 berisi 1 gambar/diagram]

 
 
 
 RESTRUKTURISASI CMS PORTAL BERITA KABAR JOGJA 
DENGAN ROLE-BASED ACCESS CONTROL (RBAC)  
 
 
TUGAS AKHIR 
Diajukan untuk memenuhi salah satu syarat mencapai derajat Diploma 
Program Studi Teknik Informatika 
 
 
 
 
disusun oleh 
ADHMININGSIH (23.01.5068)  
MUHAMMAD FAIRUL IMRON JALAYASI (23.01.5071)  
 
 
  
kepada 
FAKULTAS ILMU KOMPUTER 
 UNIVERSITAS AMIKOM YOGYAKARTA 
YOGYAKARTA 
2025



<!-- PAGE 2 -->


[PLACEHOLDER GAMBAR: Halaman 2 berisi 1 gambar/diagram]

i 
 
RESTRUKTURISASI CMS PORTAL BERITA KABAR JOGJA 
DENGAN ROLE-BASED ACCESS CONTROL (RBAC) 
  
 
HALAMAN JUDUL 
TUGAS AKHIR 
untuk memenuhi salah satu syarat mencapai derajat Diploma 
Program Studi Teknik Informatika 
 
 
 
 
disusun oleh 
ADHMININGSIH (23.01.5068)  
MUHAMMAD FAIRUL IMRON JALAYASI (23.01.5071)  
 
 
  
Kepada 
FAKULTAS ILMU KOMPUTER 
 UNIVERSITAS AMIKOM YOGYAKARTA 
YOGYAKARTA 
2025 



<!-- PAGE 3 -->


[PLACEHOLDER GAMBAR: Halaman 3 berisi 1 gambar/diagram]

 
 
ii 
 
HALAMAN PERSETUJUAN 
 
TUGAS AKHIR 
 
RESTRUKTURISASI CMS PORTAL BERITA KABAR JOGJA DENGAN 
ROLE-BASED ACCESS CONTROL (RBAC)  
 
yang disusun dan diajukan oleh 
Adhminingsih 
23.01.5068 
  
 
telah disetujui oleh Dosen Pembimbing Tugas Akhir 
pada tanggal <tanggal ujian> 
  
 
Dosen Pembimbing, 
 
 
 
 
Firman Asharudin, S.Kom., M.Kom.  
NIK. 190302315 
 
 



<!-- PAGE 4 -->


[PLACEHOLDER GAMBAR: Halaman 4 berisi 1 gambar/diagram]

 
 
iii 
 
HALAMAN PENGESAHAN 
 
TUGAS AKHIR 
 
RESTRUKTURISASI CMS PORTAL BERITA KABAR JOGJA DENGAN 
ROLE-BASED ACCESS CONTROL (RBAC)  
 
 
yang disusun dan diajukan oleh 
Adhminingsih 
23.01.5068 
Telah dipertahankan di depan Dewan Penguji 
pada tanggal  <tanggal ujian> 
 
Susunan Dewan Penguji 
Nama Penguji 
 
  Tanda Tangan 
 
 
Nama dan Gelar Penguji 1 
 
 
 
_________________ 
NIK. 190302xxx 
 
 
Nama dan Gelar Penguji 2                        
 
_________________ 
NIK. 190302xxx 
 
 
 
 
Tugas Akhir ini telah diterima sebagai salah satu persyaratan 
untuk memperoleh gelar Ahli Madya Komputer 
Tanggal < tanggal lulus ujian > 
 
 
DEKAN FAKULTAS ILMU KOMPUTER 
 
 
 
 
 
Prof. Dr. Kusrini, S.Kom., M.Kom. 
NIK. 190302106 



<!-- PAGE 5 -->

 
 
iv 
 
HALAMAN PERNYATAAN KEASLIAN TUGAS AKHIR 
 
Yang bertandatangan di bawah ini, 
 
Nama mahasiswa : Adhminingsih  
NIM 
: 23.01.5068 
 
Menyatakan bahwa Tugas Akhir dengan judul berikut: 
 
Restrukturisasi CMS Portal Berita Kabar Jogja dengan Role-Based Access 
Control (RBAC) 
 
Dosen Pembimbing   : Firman Asharudin, S.Kom., M.Kom. 
 
 
1. Karya tulis ini adalah benar-benar ASLI dan BELUM PERNAH diajukan untuk 
mendapatkan gelar akademik, baik di Universitas AMIKOM Yogyakarta 
maupun di Perguruan Tinggi lainnya. 
2. Karya tulis ini merupakan gagasan, rumusan dan penelitian SAYA sendiri, 
tanpa bantuan pihak lain kecuali arahan dari Dosen Pembimbing. 
3. Dalam karya tulis ini tidak terdapat karya atau pendapat orang lain, kecuali 
secara tertulis dengan jelas dicantumkan sebagai acuan dalam naskah dengan 
disebutkan nama pengarang dan disebutkan dalam Daftar Pustaka pada karya 
tulis ini. 
4. Perangkat lunak yang digunakan dalam penelitian ini sepenuhnya menjadi 
tanggung jawab SAYA, bukan tanggung jawab Universitas AMIKOM 
Yogyakarta. 
5. Pernyataan ini SAYA buat dengan sesungguhnya, apabila di kemudian hari 
terdapat penyimpangan dan ketidakbenaran dalam pernyataan ini, maka SAYA 
bersedia menerima SANKSI AKADEMIK dengan pencabutan gelar yang 
sudah diperoleh, serta sanksi lainnya sesuai dengan norma yang berlaku di 
Perguruan Tinggi. 
 
Yogyakarta, <tanggal lulus ujian tugas akhir> 
Yang Menyatakan, 
 
 
Meterai Asli (Fisik/Digital) 
Rp 10.000,- 
 
 
Adhminingsih 
 
 



<!-- PAGE 6 -->

 
 
v 
 
HALAMAN PERSEMBAHAN 
 
(Bila ada) Halaman ini berisi kepada siapa tugas akhir dipersembahkan. 
Ditulis dengan singkat, resmi, sederhana, tidak terlalu banyak, serta tidak menjurus 
ke penulisan informal sehingga mengurangi sifat resmi laporan ilmiah. 
 
 
 



<!-- PAGE 7 -->

 
 
vi 
 
KATA PENGANTAR 
Puji syukur penulis panjatkan kehadirat Tuhan Yang Maha Esa, yang telah 
melimpahkan rahmat, hidayah, serta karunia-Nya, sehingga penulis dapat 
menyelesaikan laporan tugas akhir ini dengan lancar. Tugas akhir ini disusun untuk 
memenuhi salah satu syarat kelulusan Program Diploma 3 pada Fakultas Ilmu 
Komputer Universitas Amikom Yogyakarta. 
Selain itu penulis dengan segala kerendahan hati ingin menyampaikan rasa 
terima kasih kepada semua pihak yang telah berjasa memberikan dukungan dan 
bantuan untuk menyelesaikan laporan tugas akhir ini. Untuk itu penulis 
mengucapkan terima kasih kepada : 
1. <Bapak/Ibu Nama Rektor Universitas Amikom Yogyakarta beserta gelar> 
selaku Rektor Universitas Amikom Yogyakarta 
2. <Bapak/Ibu Nama Dekan Fakultas Ilmu Komputer beserta gelar> selaku 
Dekan Program Fakultas Ilmu Komputer  
3. <Bapak/Ibu Nama Ketua Program Studi Sistem Informasi beserta gelar> 
selaku Ketua Program Studi [Nama Program Studi]. 
4. <Bapak/Ibu Nama Dosen Pembimbing beserta gelar> selaku dosen 
pembimbing yang memberikan arahan, saran, dan motivasi terhadap penulis 
5. <opsional> Kedua orang tua, keluarga besar, dan teman-teman tercinta 
yang memberikan semangat dan doa kepada penulis. 
6. Dan lain-lain yang ingin disebutkan 
 
Yogyakarta, < tanggal disetujui daftar ujian > 
Penulis 
 



<!-- PAGE 8 -->

 
 
vii 
 
DAFTAR ISI 
 
HALAMAN JUDUL 
i 
HALAMAN PERSETUJUAN 
ii 
HALAMAN PENGESAHAN 
iii 
HALAMAN PERNYATAAN KEASLIAN TUGAS AKHIR 
iv 
HALAMAN PERSEMBAHAN 
v 
KATA PENGANTAR 
vi 
DAFTAR TABEL 
ix 
DAFTAR GAMBAR 
x 
DAFTAR LAMPIRAN 
xi 
DAFTAR LAMBANG DAN SINGKATAN 
xii 
DAFTAR ISTILAH 
xiii 
INTISARI 
xiv 
ABSTRACT 
xv 
BAB I PENDAHULUAN 
1 
1.1. 
Latar Belakang Masalah 
1 
1.2. 
Rumusan Masalah 
2 
1.3. 
Batasan Masalah 
2 
1.4. 
Tujuan Penelitian 
3 
1.5. 
Manfaat Penelitian 
3 
1.6. 
Sistematika Penulisan 
3 
BAB II TINJAUAN PUSTAKA 
5 
2.1. 
Studi Literatur 
5 
2.2. 
Dasar Teori 
10 
BAB III METODE PENELITIAN 
16 
3.1. 
Objek Penelitian 
16 
3.2. 
Alur Penelitian 
16 
3.3. 
Alat dan Bahan 
49 
BAB IV HASIL DAN PEMBAHASAN 
51 
4.1. 
Implementasi Sistem 
51 
4.2. 
Pengujian 
66 



<!-- PAGE 9 -->

 
 
viii 
 
BAB V PENUTUP 
71 
5.1. 
Kesimpulan 
71 
5.2. 
Saran 
71 
BAB VI REFERENSI 
72 
BAB VII LAMPIRAN 
74 
 
 
 
 
 
 
 



<!-- PAGE 10 -->

 
 
ix 
 
GAMBAR 2. 1 MODEL WORKFLOW MANAGEMENT DALAM PROSES KERJA (DIADAPTASI DARI SCHÄL, 1998) ......... 12 
Tabel 3. 1 Analisis permasalahan sistem berjalan 
21 
TABEL 3.2 STRUKTUR PERAN PENGGUNA CMS KABAR JOGJA ....................................................................... 23 
TABEL 3.4 ALUR OPERASIONAL DALAM PENULISAN HINGGA PUBLIKASI ARTIKEL ................................................. 24 
TABEL 3.5 KEBUTUHAN FUNGSIONAL....................................................................................................... 25 
TABEL 3.6 KEBUTUHAN NON-FUNGSIONAL ............................................................................................... 28 
TABEL 3.7 RANCANGAN DATABASE ......................................................................................................... 35 
TABEL 3.8 RANCANGAN MVC SISTEM ..................................................................................................... 37 
TABEL 3.9 RANCANGAN ROLE PENGGUNA ................................................................................................. 38 
TABEL 3.10 PEMBAGIAN HAK AKSES PENGGUNA ........................................................................................ 38 
TABEL 3.11 RENCANA PENGUJIAN SISTEM USULAN ..................................................................................... 46 
TABEL 3.12 PERENCANAN MAINTENANCE SISTEM USULAN ........................................................................... 48 
 
DAFTAR TABEL 
Tabel 2.1. Perbandingan metode  
10 
Tabel 2.2. Rangkuman Tinjauan Pustaka 
11 
 
 
 
 
 
 
 
 



<!-- PAGE 11 -->

 
 
x 
 
GAMBAR 2. 1 MODEL WORKFLOW MANAGEMENT DALAM PROSES KERJA (DIADAPTASI DARI SCHÄL, 1998) ......... 12 
DAFTAR GAMBAR 
 
GAMBAR 3.1 ALUR PENELITIAN 
ERROR! BOOKMARK NOT DEFINED. 
No table of figures entries found. 
Gamber 2.1. Skema Diagram 
10 
Gamber 2.2. Skema Diagram Alir 
11 
 
 
 
 
 



<!-- PAGE 12 -->

 
 
xi 
 
DAFTAR LAMPIRAN 
 
Lampiran 1. Profil obyek Penelitian 
10 
Lampiran 2. Dokumentasi Penelitian 
11 
 
 
 



<!-- PAGE 13 -->

 
 
xii 
 
DAFTAR LAMBANG DAN SINGKATAN 
 
Ω 
 
Tahanan Listrik 
µ 
 
Konstanta gesekan 
ANFIS  
Adaptive Network Fuzzy Inference System 
SVM  
Support Vector Machines 
 
 
 



<!-- PAGE 14 -->

 
 
xiii 
 
DAFTAR ISTILAH 
 
Vektor  
 
besaran yang mempunyai arah 
Eigen Value akar akar persamaan  
 
 
 
 



<!-- PAGE 15 -->

 
 
xiv 
 
INTISARI 
 
Intisari 
merupakan 
outline 
dari 
sebuah 
hasil 
penelitian/karya 
ilmiah/naskah/proyek resmi yang memerlukan deskripsi secara singkat. Intisari 
disusun dengan kalimat yang singkat, jelas, runtut, dan sistematis dan dapat 
menggambarkan isi laporan secara keseluruhan. Intisari disusun dalam bahasa 
Indonesia, disusun menjadi 1 alinea, tidak lebih dari 1 halaman, berkisar 
antara 150-250 kata, diketik dengan jarak 1 spasi.  
Intisari Tugas Akhir memuat masalah apa yang terjadi dan dampak dari 
masalah terhadap lingkungan. Metode apa yang dilakukan peneliti dalam 
menyelesaikan masalah? Bagaimana hasil akhir penelitian, dan siapa yang dapat 
memanfaatkan hasil penelitian ini. Jika disajikan dalam 3 Alinea (paragraph), maka 
alinea pertama dalam intisari berisi masalah penelitian dan dampak dari masalah 
tersebut. Alinea kedua berisi metode penelitian (langkah-langkah penyelesaian 
masalah). Alinea ketiga mengungkapkan hasil dari penelitian (secara singkat), 
kontribusi penelitian, dan siapa yang dapat memanfaatkan hasil penelitian tersebut. 
Jika belum mencapai 250 kata, dapat ditambahkan penelitian lebih lanjut yang 
dapat direkomendasikan. 
Di bagian bawah intisari dituliskan kata-kata kunci, bisa berupa kata-kata 
penting dalam intisari atau kata yang sering muncul, berjumlah maksimal 5 (lima) 
kata. 
 
Kata kunci: satu, dua, tiga, empat, lima. 
 
 
 



<!-- PAGE 16 -->

 
 
xv 
 
ABSTRACT 
 
Abstract merupakan hasil terjemahan Intisari dalam versi Bahasa Inggris. 
Tata cara penulisan dan ketentuan bisa melihat bagian Intisari. 
. 
 
Keyword: one, two, three, Four, Five 



<!-- PAGE 17 -->

1 
 
1 
 
BAB I  
PENDAHULUAN 
 
Latar Belakang Masalah 
Kabar Jogja merupakan portal berita digital milik PT Reksa Birama Media 
(RBTV) yang berfungsi sebagai sarana distribusi informasi kepada masyarakat [1]. 
Dalam operasionalnya, pengelolaan berita dilakukan mulai dari penulisan, 
penyuntingan, hingga publikasi konten, secara terus-menerus untuk memenuhi 
kebutuhan informasi masyarakat [2]. Proses tersebut menuntut adanya sistem yang 
mampu mendukung pengelolaan konten secara terstruktur agar aktivitas 
redaksional dapat berjalan secara konsisten dan terorganisasi dengan baik [3].  
Untuk mendukung kebutuhan tersebut, Content Management System 
(CMS) digunakan untuk mengelola pembuatan, pembaruan, dan publikasi konten 
tanpa perlu berinteraksi langsung dengan kode pemrograman [3]. Dalam media 
berita online, pengelolaan konten menuntut pengumpulan informasi, verifikasi, 
penyuntingan, dan publikasi berita secara sistematis [4]. Kebutuhan tersebut sejalan 
dengan karakteristik jurnalistik online yang mencakup pengumpulan, penulisan, 
penyuntingan, dan penyebarluasan berita secara berkelanjutan [2]. 
Berdasarkan hasil pengamatan dan wawancara, CMS yang digunakan saat 
ini belum mampu mengendalikan alur kerja karena Role Penulis masih dapat 
mempublikasikan berita tanpa verifikasi Editor. Kondisi tersebut menyebabkan 
tahapan kontrol redaksional berpotensi terlewati. Permasalahan tersebut tidak dapat 
diselesaikan melalui pendekatan administratif semata karena bergantung pada 
integritas dan kompetensi individu yang menjalankannya [5]. Oleh karena itu, 
diperlukan restrukturisasi CMS agar setiap tahapan redaksional menjadi aturan 
baku yang tidak dapat dilewati oleh pengguna. 
Untuk 
mewujudkan 
restrukturisasi 
CMS, 
diperlukan 
mekanisme 
pengaturan hak akses sesuai peran pengguna. Beberapa model kontrol akses seperti 
DAC, MAC, dan ABAC telah digunakan dalam berbagai sistem, namun kurang 
Commented [a1]: Kayak e ono celah nggo pertanyaan 
kenapa harus restrukturisasi? 



<!-- PAGE 18 -->

2 
 
 
 
sesuai dengan kebutuhan organisasi media yang memiliki struktur peran tetap. Oleh 
karena itu, RBAC dipilih karena mampu mengatasi permasalahan pada CMS Kabar 
Jogja melalui pembatasan akses berdasarkan peran serta pemisahan tugas antara 
Administrator, Editor, dan Penulis [6]. 
Rumusan Masalah 
Berdasarkan latar belakang, rumusan masalah dalam penelitian ini adalah 
bagaimana merancang dan membangun kembali CMS Portal Berita Kabar Jogja 
menggunakan framework Laravel dengan menerapkan metode Role-Based Access 
Control (RBAC).  
Batasan Masalah 
Penelitian ini dibatasi pada beberapa hal berikut: 
1. Penelitian dilakukan pada CMS Portal Berita Kabar Jogja sebagai sistem 
internal pengelolaan berita. 
2. Pengembangan sistem difokuskan pada modul pengelolaan artikel, 
workflow editorial, manajemen pengguna, dan pengaturan hak akses, tanpa 
membahas aspek keamanan lanjutan, integrasi dengan sistem eksternal, 
maupun pengujian performa dan skalabilitas sistem. 
3. Penerapan Role-Based Access Control (RBAC) hanya melibatkan tiga peran 
pengguna, yaitu Administrator, Editor, dan Penulis. 
4. Workflow yang dibahas meliputi proses pembuatan artikel, review, revisi, 
persetujuan, dan publikasi artikel. 
5. Penelitian hanya mencakup pengembangan CMS pada sisi administrasi 
(back-end), tidak membahas pengembangan portal berita sisi pembaca 
(front-end website). 
6. Implementasi RBAC menggunakan mekanisme custom RBAC pada 
framework Laravel tanpa menggunakan package pihak ketiga. 
7. Pengujian sistem dibatasi pada pengujian fungsional menggunakan unit 
testing, feature testing, dan black box testing. 
8. Penelitian tidak mencakup migrasi data dari CMS WordPress yang 



<!-- PAGE 19 -->

3 
 
 
 
digunakan sebelumnya. 
Tujuan Penelitian 
Tujuan yang akan dicapai oleh peneliti dalam penelitiannya adalah sebagai berikut: 
1. Merancang desain antarmuka (UI/UX) CMS Portal Berita Kabar Jogja 
menggunakan alat bantu Figma. 
2. Membangun sistem CMS yang memiliki pembatasan hak akses 
berdasarkan peran pengguna menggunakan metode RBAC. 
3. Membuat fitur alur kerja berita yang menghubungkan peran Penulis, 
Editor, dan Administrator secara sistematis. 
4. Melakukan pengujian fungsional pada sistem. 
Manfaat Penelitian 
Penelitian ini diharapkan dapat memberikan manfaat bagi Kabar Jogja 
dalam menyediakan pengaturan hak akses pengguna yang lebih terstruktur sesuai 
dengan peran dalam proses redaksional. Selain itu, penelitian ini juga dapat 
membantu menghadirkan alur kerja pengelolaan konten yang lebih jelas melalui 
pembagian tahapan seperti pembuatan, penyuntingan, dan publikasi dalam satu 
sistem yang terintegrasi. Dengan demikian, proses pengelolaan konten dalam CMS 
menjadi lebih terorganisir dan sesuai dengan kebutuhan operasional redaksi. 
Sistematika Penulisan 
 
Sistematika penulisan tugas akhir ini disusun unttuk memberikan gambaran 
mengenai struktur dan isi pembahasan yang terdapat dalam penelitian. Adapun 
sistematika enulisan tugas akhir ini terdiri dari lima bab sebagai berikut: 
BAB I PENDAHULUAN, berisi latar belakang, rumusan masalah, batasan 
masalah, tujuan penelitian, manfaat penelitian, dan sistematika penulisan. 
BAB II TINJAUAN PUSTAKA, menguraikan penelitian terdahulu serta teori-teori 
yang mendukung penelitian, seperti CMS, portal berita, workflow management, 
Separation of Duties (SoD), Role-Based Access Control (RBAC), UML, dan 



<!-- PAGE 20 -->

4 
 
 
 
metode Waterfall. 
 
BAB III METODE PENELITIAN, menjelaskan tahapan penelitian yang dilakukan, 
mulai dari pengumpulan data, analisis kebutuhan, perancangan sistem, 
implementasi, pengujian, hingga pemeliharaan sistem. 
BAB IV HASIL DAN PEMBAHASAN, menyajikan hasil implementasi sistem, 
penerapan mekanisme RBAC dan workflow editorial, serta hasil pengujian yang 
dilakukan terhadap sistem. 
BAB V PENUTUP, membahas kesimpulan yang diperoleh dari hasil penelitian 
serta saran untuk pengembangan sistem dan penelitian selanjutnya.



<!-- PAGE 21 -->

5 
 
5 
 
BAB II  
TINJAUAN PUSTAKA 
 
Studi Literatur 
Penelitian oleh Permana et al. (2024) menelaah peneerapan platform CMS 
dalam roses penulisan berita di media lokal Tribun News Solo. Metode yang 
digunakan adalah pendekatan kualitatif deskriptif melalui wawancara, observasi, 
dan dokumentasi terhadap aktivitas redaksi. Hasil penelitian menunjukkan bahwa 
CMS yang terintegrasi secara signifikan meningkatkan efisiensi operasional 
redaksi, serta fitur pemantauan workflow memungkinkan editor melakukan 
peninjauan dan pengeditan konten secara real-time, sehingga mendukung kualitas 
dan akurasi berita [7].   
Arifin et al. (2026) meneliti penerapan workflow editorial berbasis peran 
pada newsroom digital Batam Pos yang melibatkan reporter, editor, dan 
administrator dalam proses pembuatan, verifikasi, hingga publkasi berita. 
Penelitian menggunakan metode deskriptif kualitatif dengan pendekatan Rapid 
Application Development (RAD). Hasil penelitian menunjukkan bahwa pembagian 
tanggung jawab yang jelas pada setiap peran mampu meningkatkan koordinasi, 
transparansi proses editorial, serta mengurangi keterlambatan publikasi berita. 
Selain itu, penerapan workflow yang terstruktur membantu memperjelas batas 
tugas dan alur persetujuan artikel pada setiap tahapan editorial. Namun, penelitian 
tersebut belum membahas mekanisme pengendalian hak akses secara garnular pada 
setiap fitur sistem. Oleh karena itu, penelitian ini mengembangkan pengelitian 
sebelumnya melalui penerapan Role-Based Access Control (RBAC) untuk 
mengatur hak akses pengguna sesuai peran dan tahapan workflow editorial pada 
CMS Portal Berita Kabar Jogja [8].  
Selanjutnya, penelitian yang dilakukan oleh Mary dan Febriyani (2025) 
membahas peningkatan keamanan sistem informasi berita berbasis Laravel 12 
dengan mengimplementasikan fitur rate limiting dan Role-Based Access Control 



<!-- PAGE 22 -->

6 
 
 
 
(RBAC). Metode yang digunakan adalah pendekatan evaluatif dengan 
membandingkan kondisi sistem sebelum dan sesudah penerapan RBAC melalui 
pengujian dan analisis kode. Hasil penelitian menunjukkan bahwa penggunaan 
sistem otorisasi berbasis peran memungkinkan setiap pengguna hanya dapat 
mengakses data dan fitur sesuai kewenangannya, sehingga mampu meminimalkan 
risiko akses tidak sah terhadap data dan fitur dalam sistem informasi [9].  
Penelitian lain oleh Firmansyah et al. (2025) mengembangkan sistem 
informasi layanan administrasi berbasis web dengan mengintegrasikan metode 
RBAC menggunakan PHP dan Laravel untuk mengatur hak akses pengguna. 
Metode yang digunakan adalah pendekatan kualitatif yang meliputi analisis 
kebutuhan, perancangan sistem, implementasi, serta pengujian fungsional. Hasil 
penelitian menunjukkan bahwa RBAC efektif dalam membatasi hak akses sesuai 
peran fungsional pengguna, mulai dari staf administrasi hingga pimpinan, serta 
mampu meningkatkan keamanan data dan mendukung digitalisasi proses 
administrasi [10]. 
Selain itu, Yuricha dan Phan (2023) berfokus pada penerapan RBAC dalam 
sistem manajemen rantai pasok berbasis cloud menggunakan framework Laravel 
dan library Spatie. Metode yang digunakan adalah SDLC model Waterfall yang 
mencakup tahapan analisis kebutuhan, desain implementasi, pengujian, dan 
pemeliharaan. Hasil penelitian menunjukkan bahwa setiap peran dalam sistem 
hanya dapat mengakses modul yang relevan dengan tugasnya, sehingga 
meningkatkan keamanan data dan menjaga integritas akses dalam lingkungan 
multi-user [11]. 
Penelitian Nasich et al. (2025) berfokus pada perancangan model RBAC 
yang lebih granular dalam sistem informasi manajemen pelanggan berbasis web 
menggunakan library Spatie pada framework Laravel. Penelitian ini menggunakan 
pendekatan Scenario-Driven Role Engineering (SDRE) untuk membangun role 
berdasarkan skenario kerja, serta pengujian sistem dan analisis keamanan. Hasil 
penelitian menunjukkan bahwa penerapan RBAC mampu mereduksi total 
permissions yang tidak diperlukan hingga rata-rata 43,06%, yang mencerminkan 



<!-- PAGE 23 -->

7 
 
 
 
penerapan least privilege serta mampu meminimalkan potensi kolusi data [12].



<!-- PAGE 24 -->

 
 
8 
 
Tabel 2.1 Keaslian Penelitian (tidak wajib) 
No 
Judul penelitian 
Nama Penulis 
Tahun Publikasi 
Hasil Penelitian 
Perbandingan 
Penelitian 
1 
Bagaimana Penerapan 
CMS Platform Content 
Management dalam 
Penulisan Berita di 
Tribun News Solo 
Permana, Hassan, dan 
Kusnadi 
2024 
CMS meningkatkan 
efisiensi penulisan dan 
publikasi berita 
Belum menerapkan 
RBAC pada workflow 
editorial 
2 
Implementating Fast 
Content Management 
to Accelerate Editorial 
Workflows in a Digital 
Newsroom 
Arifin et al. 
2026 
Workflow editorial 
reporter-editor-
administrator menjadi 
lebih terstruktur dan 
efisien  
Belum mengatur hak 
akses pengguna secara 
granular 
menggunakan RBAC 
3 
Peningkatan 
Keamanan Sistem 
Informasi Berbasis 
Laravel 12 dengan 
Rate Limiting dan 
Role-Based Access 
Control (RBAC)  
Mary dan Febriyani 
2025 
RBAC meningkatkan 
keamanan dan 
membatasi akses 
sesuai peran pengguna 
Tidak diterapkan pada 
CMS dan workflow 
portal berita 
4 
Implementasi Role-
Based Access Control 
pada Sistem Infromasi 
Layanan Administrasi 
Berbasis Web 
 
 
 
Firmansyah et al. 
2025 
RBAC meningkatkan 
keamanan dan 
pengelolaan hak akses 
pengguna 
Objek penelitian 
berupa sistem 
administrasi, bukan 
CMS portal berita 



<!-- PAGE 25 -->

 
 
9 
 
No 
Judul penelitian 
Nama Penulis 
Tahun Publikasi 
Hasil Penelitian 
Perbandingan 
Penelitian 
5 
Penerapan Role-Based 
Access Control dalam 
Sistem Supply Chain 
Management Berbasis 
Cloud 
Yuricha dan Phan 
2024 
RBAC menjaga 
integritas akses dan 
keamanan sistem 
multi-user 
Diterpakan pada 
sistem SCM, bukan 
workflow editorial 
berita 
6 
Implementasi Role-
Based Access (RBAC) 
dalam Sistem 
Informasi Manajemen 
Pelanggan dan 
Pembayaran 
Nasich, Wicaksono, 
dan Saputra 
2025 
Role Engineering 
menghasilkan 
pengaturan role dan 
permission yang lebih 
granular 
Tidak membahas 
integritas RBAC 
dengan workflow 
editoriak CMS 



<!-- PAGE 26 -->

10 
 
 
 
Dasar Teori  
Untuk mendukung proses restrukturisasi CMS Portal Berita Kabar Jogja 
dengan RBAC digunakan landasan teori sebagai acuan dalam pengembangan 
sistem.  
2.2.1. Portal Berita 
Portal menurut KBBI adalah pintu gerbang yang menjadi akses 
masuk ke suatu tempat, sedangkan berita adalah cerita atau keterangan 
menegani kejadian atau persitiwa aktual, serta dapat berupa laporan, 
pemberitahuan, atau infrormasi terkait suatu peristiwa. Berdasarkan 
pengertian tersebut, portal berita yang dimaksud dalam penelitian ini dapat 
disimpulakn sebagai sebuah gerbang berbasis web yang digunakan sebagai 
media penyampaian informasi kepada masyarakat.  
Portal berita termasuk dalam kategori media online yang 
menyajikan informasi secara digital dan dapat diakses kapan saja melalui 
perangkat yang terhubung dengan internet. Berbeda dengan media cetak, 
portal berita memiliki karakteristik berupa aktualitas informasi, kecepatan 
publikasi, kemudahan pembaruan konten, interaktivitas [2]. Dalam 
operasionalnya, portal berita melibatkan serangkaian proses mulai dari 
pengumpulan informasi, penulisan berita, penyuntingan, verifikasi, hingga 
publikasi kepada pembaca. Proses tersebut umumnya dikelola melalui suatu 
sistem yang memungkinkan kolaborasi berbagai peran, seperti penulis, 
editor, dan administrator untuk menjaga kualitas dan konsisten informasi 
yang dipublikasikan [13].  
2.2.2. Content Management System (CMS) 
Konten (content) merupakan proses editorial dan ditujukan untuk 
dipublikasikan 
kepada 
pengguna. 
Pengelolaan 
konten 
(content 
management) meliputi berbagai aktivitas yang bertujuan mengatur, 
memelihara, dan mengendalikan konten sehingga dapat digunakan secara 
optimal. Untuk mendukung proses tersebut, digunakan content management 



<!-- PAGE 27 -->

11 
 
 
 
system (CMS), yaitu sistem yang menyediakan sarana untuk mengelola 
konyen secara terstruktur sehingga proses pembuatan, pengelolaan, 
perubahan, dan publikasi informasi dapat dilakukan dengan lebih 
terorganisasi [14].  
CMS berfungsi untuk mendukung pengelolaan konten melalui 
berbagai mekanisme seperti penyimpanan dan pengorganisasian konten, 
pengendalian versi, pengelolaan alur kerja (workflow), proses persetujuan 
(approval), serta publikasi informasi. Namun, CMS tidak bertujuan untuk 
menggantikan keputusan editorial, menjamin kualitas konten, maupun 
mengotomatisasi seluruh proses bisnis organisasi. Untuk menjalankan 
fungsi tersebut, CMS terdiri atas beberapa komponen utama yang saling 
terintegrasi, meliputi content repository sebagai penyimpanan konten, 
content modeling untuk mendefinisikan struktur konten, editorial tools 
sebagai sarana pembuatan dan penyuntingan konten, workflow and 
approval untuk mengatur alur pengelolaan dan persetujuan konten, 
publishing system untuk mendistribusikan konten kepada pengguna, serta 
permissions yang mengendalikan hak akses pengguna terhadap sistem. 
Komponen-komponen tersebut mendukung proses pengelolaan konten agar 
berlangsung secara terstruktur, konsisten, dan selaras dengan kebutuhan 
organisasi [14].  
2.2.3. Workflow Management 
Workflow management merupakan pendekatan yang digunakan 
untuk mengelola aliran komunikasi, infromasi, dan data dalam suatu proses 
kerja agar aktivitas yang saling berkaitan dapat berjalan secara terintegrasi. 
Pendekatan ini menggabungkan prosedur organisasi, pengelolaan proses, 
dan penanganan pengecualian (exception handling) untuk mendukung 
pelaksanaan pekerjaan secara terkoordinasi dan terstruktur. Melalui 
pendekatan ini, tugas dan informasi dapat didistribusikan kepada pihak yang 
berwenang sesuai tahapan proses yang telah ditetapkan [15]. 



<!-- PAGE 28 -->


[PLACEHOLDER GAMBAR: Halaman 28 berisi 1 gambar/diagram]

12 
 
 
 
 
Gambar 2. 1 Model Workflow Management dalam proses kerja (Diadaptasi 
dari Schäl, 1998) 
Berdasarkan Gambar 2.1, workflow management mengatur 
keterhubungan antar aktivitas melalui aliran tugas dan informasi yang 
berlangsung secara berurutan dalam suatu proses kerja. Setiap aktivitas 
menghasilkan keluaran yang menjadi masukan bagi aktivitas berikutnya 
sehingga keseluruhan proses dapat berjalan secara terkoordinasi [15]. 
Konsep tersebut selaras dengan mekanisme workflow dalam CMS untuk 
mendukung pengelolaan konten secara terstruktur. Dalam mekanisme 
tersebut, setiap aktivitas pengelolaan konten dilaksanakan pada tahapan 
yang berbeda dan melibatkan pihak yang berbeda sesuai tanggung jawabnya 
[14]. Oleh karena itu, workflow management berfungsi sebagai sarana 
koordinasi yang mengatur perpindahan pekerjaan, informasi, dan tanggung 
jawab antar aktivitas dalam suatu proses pengelolaan konten.   
2.2.4. Role-Based Access Control (RBAC) 
Role-Based 
Access 
Control 
(RBAC) 
merupakan 
model 
pengendalian akses yang mengelola otorisasi berdasarkan peran (role) 
dalam organisasi. Pada model ini, pengguna (user) tidak diberikan hak akses 
secara langsung, melainkan ditemoatkan ke dalam satu atau lebih peran 
yang merepresentasikan kompetensi, otoritas, dan tanggung jawab tertentu. 
Hubungan antara pengguna, peran, dan izin (permission) membentuk 
struktur inti RBAC, dimana pengguna memperoleh hak akses melalui peran 



<!-- PAGE 29 -->

13 
 
 
 
yang dimilikanya, sedangkan peran menjadi penghubung antara pengguna 
dan izin yang diberikan dalam sistem [16]. 
Dalam RBAC, permission merupakan otorisasi yang diberikan 
kepada peran untuk mengatur tindakan yang dapat dilakukan dalam sistem. 
RBAC juga mengenal session sebagai aktivasi peran oleh pengguna saat 
mengakses sistem serta menyediakan mekanisme pembatasan untuk 
mendukung pengendalian akses dan pemisahan tanggung jawab dalam 
organisasi [16].  
2.2.5. Separation of Duty (SoD) 
Penerapan prinsip pengendalian dalam suatu organisasi digunakan 
untuk membagi tanggung jawab dan kewenangan ke dalam beberapa peran 
guna mengurangi risiko kesalahan maupun penyalahgunaan wewenang 
dalam suatu organisasi. Separation of Duty (SoD) mencegah konflik 
kepentingan (conflict of interest), yaitu kondisi ketika satu pihak memiliki 
kendali terhadap seluruh tahapan proses yang seharusnya melibatkan lebih 
dari satu peran. Dalam model RBAC, prinsip tersebut diwujudkan melalui 
mekanisme constraint yang membatasi hubungan antara pengguna, peran, 
dan izin sehingga pengendalian hak akses dapat mendukung integritas 
proses organisasi. 
Penerapan SoD dalam RBAC dapat dilakukan melalui pembatasan 
pada tahap penugasan peran maupun pada tahap aktivitasi peran. 
Pembatasan pada penugasan peran dikenal sebagai Static of Duty (SSD), 
sedangkan pembatasan pada penggunaan peran selama sesi akses dikenal 
sebagai Dynamic Separaion of Duty (DSD). Kedua mekanisme tersebut 
digunakan untuk memastikan bahwa kewenangan yang berpotensi 
menimbukan konflik tidak dijalankan oleh pengguna yang sama dalam 
kondisi yang tidak diperbolehkan.  



<!-- PAGE 30 -->

14 
 
 
 
2.2.6. State Machine 
State Machine merupakan model yang digunakan untuk 
merepresentasikan perilaku sistem melalui sekumpulan state, event, dan 
transition. Dalam model ini, sistem berada pada suatu state tertentu dan 
dapat berpindah ke state lain ketika menerima event yang sesuai dengan 
aturan transisi yang telah ditetapkan. Setiap state dapat memiliki aksi yang 
dijalankan 
saat 
state 
tersebut 
aktif, 
sehingga 
perilaku 
sistem 
direpresentasikan sebagai rangkaian perpindahan state yang terjadi 
berdasarkan urutan peristiwa tertentu. Pendekatan ini digunakan untuk 
memodelkan alur proses secara terstruktur dengan mendefinisikan keadaan, 
transisi, dan respons yang dapat terjadi pada sistem [17]. 
2.2.7. PestPHP 
Pest PHP merupakan framework pengujian untuk PHP yang 
dibangun di atas PHPUnit dan dirancang untuk mendukung proses 
pengujian perangkat lunak melalui sintaks yang lebih ringkas dan mudah 
dipahami. Dengan memanfaatkan infrastruktur PHPUnit, Pest mendukung 
pelaksanaan pengujian unit maupun pengujian fitur serta menyediakan 
mekanisme untuk memverifikasi perilaku dan fungsionalitas aplikasi. 
Karakteristik tersebut memungkinkan pengujian dilakukan secara 
terstruktur sehingga kesesuaian hasil implementasi dengan kebutuhan 
sistem dapat dievaluasi secara lebih efektif [18]. 
2.2.8. Black Box Testing  
Black Box Testing merupakan metode pengujian perangkat lunak 
yang berfokus pada pemeriksaan fungsionalitas sistem berdasarkan 
masukan dan keluaran yang dihasilkan tanpa memperhatikan struktur 
internal maupun kode program. Pengujian ini bertujuan untuk memastikan 
bahwa setiap fungsi bekerja sesuai dengan kebutuhan dan spesifikasi yang 
telah ditetapkan. Dalam penerapannya, Black Box Testing dapat dilakukan 
pada tingkat unit untuk memverifikasi fungsi atau komponen secara 
individual maupun pada tingkat integrasi untuk menguji kesesuaian 



<!-- PAGE 31 -->

15 
 
 
 
interaksi antar komponen dalam sistem. Dengan pendektan tersebut, 
perilaku dan fungsionalitas perangkat lunak dapat divalidasi secara 
sistematis sesuai dengan kebutuhan pengguna [19]. 
2.2.9. Metode Waterfall 
Metode waterfall merupakan model pengembangan perangkat lunak 
yang dilakukan secara berurutan, dimana setiap tahapan harus diseleksaikan 
terlebih dahulu sebelum melanjutkan ke tahap berikutnya. Model ini terdiri 
atas tahap analisis kebutuhan, desain, pembuatan kode program, pengujian, 
serta pendukung atau pemeliharaan. Tahap analisis kebutuhan dilakukan 
untuk mengidentifikasi kebutuhan sistem secara lengkap, kemudian 
dilanjutkan dengan perancangan sistem yang mencakup struktur data, 
arsitektur perangkat lunak, antarmuka, dan prosedur program. Hasil 
perancangan diimplementasikan ke dalam kode program dan selanjutnya 
dilakukan pengujian untuk memastikan fungsi sistem berjalan sesuai 
kebutuhan. Setelah sistem digunakan, tahap pendukung atau pemeliharaan 
dilakukan untuk menangani penyesuaian maupun perbaikan yang 
diperlukan selama operasional sistem [20] . 



<!-- PAGE 32 -->

 
16 
 
BAB III  
METODE PENELITIAN 
Objek Penelitian 
 
Portal Berita Kabar Jogja memiliki Content Management System 
(CMS) yang berada di bawah naungan PT Birama Media (RBTV). CMS tersebut 
digunakan sebagai sistem internal untuk mendukung proses pengelolaan konten 
berita, mulai dari penulisan, penyuntingan, revisi, hingga publikasi artikel ke portal 
berita Kabar Jogja. Penelitian difokuskan pada sisi back-end atau sistem 
administrasi CMS yang digunakan oleh pengguna dengan peran tertentu, seperti 
administrator, supervisor, dan penulis artikel. Fokus penelitian diarahkan pada 
analisis alur kerja pengelolaan berita, pembagian hak akses pengguna, serta proses 
workflow publikasi berita yang berjalan pada sistem saat ini. 
Alur Penelitian 
Pelaksanaan penelitian dilakukan melalui beberapa tahapan yang saling 
berkaitan untuk mendukung proses pengembangan kembali CMS Portal Berita 
Kabar Jogja. Penelitian diawali dengan identifikasi permasalahan dan pengumpulan 
data melalui observasi dan wawancara untuk memahami kondisi sistem dan 
kebutuhan pengguna. Data yang diperoleh kemudian dianalisis sebagai dasar 
perancangan workflow sistem usulan, perancangan sistem menggunakan UML, 
serta perancangan antarmuka pengguna. Hasil perancangan selanjutnya 
diimplementasikan ke dalam bentuk sistem dan dilanjutkan dengan proses 
pengujian. Alur langkah penelitian dapat dilihat pada Gambar 3.1 berikut. 



<!-- PAGE 33 -->


[PLACEHOLDER GAMBAR: Halaman 33 berisi 1 gambar/diagram]

17 
 
 
 
 
Gambar 3. 1 Alur penelitian 
Penjelasan lebih lanjut mengenai tahapan dalam alur penelitian tersebut adalah 
sebagai berikut:  
1. Identifikasi masalah 
Tahap 
identifikasi 
masalah 
dilakukan 
untuk 
menentukan 
permasalahan utama pada CMS Portal Berita Kabar Jogja yang menjadi dasar 
pengembangan sistem. Pada tahap ini peneliti meninjau proses pengelolaan 
berita dan pengaturan hak akses pengguna pada sistem yang sedang digunakan. 
Hasil identifikasi menunjukkan bahwa pengelolaan hak akses pengguna belum 
diterapkan secara optimal berdasarkan peran masing-masing pengguna 
sehingga diperlukan pengembangan CMS yang mampu mengelola akses 
pengguna secara lebih terstruktur. 



<!-- PAGE 34 -->


[PLACEHOLDER GAMBAR: Halaman 34 berisi 1 gambar/diagram]

18 
 
 
 
a. Observasi 
Observasi dilakukan dengan mengamati secara langsung proses 
pengelolaan berita CMS Portal Berita Kabar Jogja. Kegiatan observasi 
difokuskan pada alur kerja pengelolaan berita mulai dari proses penulisan, 
revisi, supervisi, hingga publikasi artikel.  
Berdasarkan hasil observasi yang dilakukan pada sistem 
pengelolaan Portal Berita Kabar Jogja, sistem yang digunakan saat ini 
merupakan Content Management System (CMS) berbasis WordPress. 
Sistem tersebut digunakan dalam proses pengelolaan berita mulai dari 
penulisan artikel hingga publikasi berita. CMS yang digunakan telah 
mendukung beberapa kebutuhan utama redaksi seperti pembuatan artikel, 
preview artikel, pengelolaan kategori berita, dan pengelolaan iklan.  
Alur kerja pengelolaan berita dimulai dengan artikel berita yang 
berasal dari hasil peliputan ditulis ke dalam CMS oleh penulis, setelah 
artikel selesai dibuat, berita masuk ke tahap review oleh supervisor sebelum 
diteruskan kepada redaktur untuk dipublikasikan atau ditolak. Dalam 
pelaksanaannya, alur kerja yang diamati mengikuti pola kerja yang sudah 
digunakan selama ini di lingkungan redaksi. Untuk memperjelas tahapan 
workflow pengelolaan berita pada sistem yang berjalan, alur proses tersebut 
ditunjukkan pada Gambar 3.2 berikut. 
 
Gambar 3. 2 Workflow sistem eksisting 



<!-- PAGE 35 -->


[PLACEHOLDER GAMBAR: Halaman 35 berisi 1 gambar/diagram]

19 
 
 
 
Penggunaan grup WhatsApp terihat dalam koordinasi proses 
pengelolaan berita antar pengguna. Koordinasi tersebut dilakukan selama 
proses review dan publikasi artike berlangsung. Selain itu, CMS terlihat 
dapat diakses melalui perangkat mobile dengan tampilan yang responsif. 
Namun, pada proses review artikel yang diamati, koordinasi revisi artikel 
masih dilakukan melalui WhatsApp dibandingkan melalui CMS. 
Dalam operasional sistem, teradapat tiga peran pengguna, yaitu 
admin atau redaktur, editor atau supervisor, dan penulis. Admin atau 
redaktur melakukan final review terhadap artikel sebelum dipublikasikan, 
editor atau supervisor melakukan validasi atau review artikel, sedangkan 
penulis bertugas mencari informasi dan menulis berita ke dalam CMS. 
Aktivitas masing-masing pengguna diamati sesuai dengan peran yang 
digunakan pada sistem. Aktivitas pengguna daam mengelola berita 
digambarkan melalui Gambar 3.3 berikut. 
 
Gambar 3. 3 Activity diagram sistem eksisting 
Pada penggunaan sistem, belum terlihat adanya batasan alur 
kerja yang jelas antar pengguna. Hak akses admin lebih berfokus pada 
pengelolaan pengguna, dan belum terlihat fitur pengendalian atau 
pembatasan tindakan otomatis pada sistem. Dalam salah satu proses berita 
yang diamati, penulis masih dapat melakukan publikasi artikel secara 
langsung melalui CMS. 



<!-- PAGE 36 -->

20 
 
 
 
b. Wawancara 
Wawancara dilakukan kepada pihak yang terlibat dalam 
pengelolaan CMS Portal Berita Kabar Jogja, yaitu admnisitrator, editor, dan 
penulis. Wawancara ini bertujuan untuk memvalidasi hasil observasi sistem 
berjalan yang sebelumnya telah dilakukan serta guna mendapat informasi 
lebih mendalam, terutama terkait alur kerja pengelolaan berita, pembagian 
hak akses pengguna, proses koordinasi antar pengguna, serta kendala 
penggunaan sistem.  
Berdasarkan hasil wawancraa, alur pengelolaan berita dimulai 
dari penulis membuat artikel, kemudian artikel diperiksa oleh supervisor 
apakah lanjut ke redaktur atau dikembalikan ke penulis untuk diperbaiki 
sebelum disetujui redaktur untuk dipublikasikan. Dalam prosesnya. 
Koordinasi revisi dan persetujuan masih banyak dilakukan melalui 
WhataApp.  
Narasumber menjelaskan bahwa sistem telah memiliki 
pembagian peran seperti penulis, supervisor, dan redaktur. Namun, 
pembatasan aktivitas pengguna di dalam CMS belum sepenuhnya 
diterapkan sesuai peran tersebut. Dalam kondisi tertentu, penulis masih 
dapat mengunggah atau mempublikasikan artikel setelah memperoleh 
persetujuan melalui komunikasi eksternal.  
Selain itu, sistem belum menyediakan fitur revisi atau 
komunikasi internal secara langsung di dalam CMS. Proses revisi masih 
dilakukan secara manual melalui media eksternal. Penggunaan CMS 
melalui perangkat mobile masih kurang nyaman dan penanganan error 
sistem masih bergantung pada pihak teknis. Secara umum, hasil wawancara 
menunjukkan bahwa CMS telah digunakan untuk mendukung proses 
publikasi berita, namun beberapa proses kerja dan koordinasi masih 
dilakukan di luar sistem. 
c. Analisis Permasalahan Sistem Berjalan 
Berdasarkan hasil observasi dan wawancara yang telah 
dilakukan, ditemukan beberapa permasalahan pada sistem CMS Portal 



<!-- PAGE 37 -->

21 
 
 
 
Berita Kabar Jogja. Permasalahan tersebut dianalisis sebagai dasar dalam 
menentukan kebutuhan pengembangan sistem yang akan dibangun. Hasil 
analisi permasalahan sistem berjalan ditunjukkan pada Tabel 3.1 berikut. 
Tabel 3. 1 Analisis permasalahan sistem berjalan 
Permasalah 
Penyebab 
Dampak 
Kebutuhan 
Sistem 
Workflow 
pengelolaan 
berita 
belum 
terkontrol 
otomatis 
Sistem belum 
memiliki 
mekanisme 
workflow 
enforcement 
dan penguncian 
tahapan proses 
Tahapan kerja 
dapat dilewati 
dan proses 
validasi masih 
bergantung 
pada 
komunikasi 
manual 
Sistem 
workflow 
terstruktur 
yang mampu 
mengontrol 
tahapan proses 
berita secara 
otomatis 
Pembatasan 
hak akses 
pengguna 
belum 
berjalan 
optimal    
Hak akses 
pengguna 
belum dibatasi 
secara ketat 
berdasarkan 
role dan status 
proses artikel 
Pengguna 
masih dapat 
melakukan 
tindakan di luar 
tanggung jawab 
perannya 
Penerapan 
RBAC sesuai 
dengan tugas 
dan tanggung 
jawab pengguna  
Proses 
koordinasi 
dan revisi 
artikel 
belum 
terintegrasi 
Sistem belum 
menyediakan 
fitur 
komunikasi, 
revisi, dan 
dokumentasi 
workflow secara 
internal 
Riwayat 
revisi sulit 
dilacak dan 
koordinasi 
kerja 
dilakukan 
melalui 
WhatsApp 
Fitur 
komunikasi, 
revisi, dan 
dokuemntasi 
workflow di 
dalam CMS 
 



<!-- PAGE 38 -->

22 
 
 
 
Permasalah 
Penyebab 
Dampak 
Kebutuhan 
Sistem 
Penggunaan 
sistem pada 
perangkat 
mobile 
belum 
optimal 
Antarmuka 
sistem kurang 
optimal untuk 
proses review 
dan 
pengelolaan 
artikel melalui 
perangkat 
mobile. 
Penggunaan 
lebih sering 
menggunakan 
media eksternal 
Antarmuka 
sistem yang 
lebih fleksibel 
dan mobile-
friendly 
 
Dari berbagai permasalahan yang ditemukan, penelitian ini 
difokuskan pada pengembangan workflow management dan RBAC pada 
CMS Portal Berita Kabar Jogja. Fokus tersebut dipilih karena pengendalian 
tahapan kerja dan pembatasan akses pengguna menjadi bagian yang 
berpengaruh terhadap proses pengelolaan berita secara keseluruhan. 
Melalui pengembangan tersebut, sistem diharapkan mampu mendukung 
proses pengelolaan berita yang lebih terstruktur, terkontrol, dan sesuai 
dengan peran masing-masing pengguna. 
2. Studi literatur 
Studi literatur dilakukan dengan mempelajari berbagai referensi 
yang berkaitan dengan CMS, portal berita, workflow management, RBAC, 
Laravel, dan metode pengembangan waterfall yang tertuang dalam Bab II. Studi 
literatur digunakan sebagai dasar pendukung dalam proses analisis dan 
pengembangan sistem. 
3. Pengumpulan data 
Pengumpulan data dilakukan melalui observasi terhadap aktivitas 
operasional redaksi dan wawancara pengguna yang terlibat dalam pengelolaan 
berita. Kegiatan tersebut bertujuan untuk memperoleh pemahaman mengenai 



<!-- PAGE 39 -->

23 
 
 
 
proses pengelolaan artikel serta pembagian hak akses berdasarkan peran 
pengguna. Data yang diperoleh menunjukkan adanya pembagian peran dan 
tanggung jawab yang membentuk alur kerja serta koordinasi dalam sistem. 
Struktur peran pengguna yang terlibat dalam operasional portal berita disajikan 
pada Tabel 3.2. 
Tabel 3.2 Struktur peran pengguna CMS Kabar Jogja 
Peran 
Organisasi 
Hierarki 
Organisasi 
Peran 
Sistem 
Tanggung 
Jawab 
Hak Akses 
Sistem 
Manajemen Pengelola 
sistem dan 
pimpinan 
editorial 
Admin 
Melakukan 
persetujuan akhir 
(final review) dan 
mempublikasikan 
atau 
mengarsipkan 
artikel berita 
Mengelola 
pengguna, 
mengatur peran, 
dan 
mengakses 
seluruh 
fitur 
pengelolaan 
artikel 
Supervisor 
Pengawasan 
dan 
penyunting 
konten 
Editor 
Validasi konten, 
review 
artikel, 
cek 
fakta 
& 
sumber, 
penyuntingan 
Mengubah status 
artikel ke tahap 
review, 
memberikan 
revisi, 
dan 
mengembalikan 
artikel 
kepada 
penulis. 
Wartawan 
Pelaksana 
liputan dan 
penulisan 
Penulis Peliputan 
di 
lapangan, 
penulisan artikel, 
pengiriman untuk 
review, revisi 
Membuat, 
mengubah, 
menyimpan, dan 
mengajukan 
artikel 
hasil 
laporannya 
ke 
sistem workflow. 



<!-- PAGE 40 -->

24 
 
 
 
Pemahaman terhadap sistem yang berjalan tidak hanya diperoleh 
dari pembagian peran pengguna, tetapi juga dari bagaimana setiap proses 
dilaksanakan dalam kegiatan operasional sehari-hari. Alur operasional yang 
diterapkan beserta kendala yang menyertai pelaksanaannya disajikan pada 
Tabel 3.3. 
Tabel 3.3 Alur operasional dalam penulisan hingga publikasi artikel 
Tahapan 
Pelaku 
Aktivitas 
Media 
Catatan 
Penulisan 
Penulis 
Menulis 
draf 
artikel 
berdasarkan hasil 
peliputan 
lapangan 
dan 
menyimpannya 
CMS 
WordPress 
Penulis dapat 
mempublikasi
kan 
artikel 
tanpa 
pembatasan 
sistem 
Peninjauan 
Supervisor Memeriksa 
draf 
artikel 
dari 
penulis 
sebelum 
meneruskannya 
ke 
tahapan 
persetujuan 
redaktur 
CMS 
Wordpress 
& 
WhatsApp 
Koordinasi 
revisi di luar 
CMS, 
menyulitkan 
pelacakan 
proses 
Persetujuan Redaktur 
Melakukan 
pengecekan 
terakhir, 
menyetujui, 
mempublikasikan 
artikel ke portal 
berita 
CMS 
WordPress 
& 
WhatsApp 
Jejak 
rekan 
persetujuan 
tidak tercatat 
otomatis 
dalam 
log 
sistem 
 



<!-- PAGE 41 -->

25 
 
 
 
4. Pengembangan sistem 
Metode pengembangan sistem yang digunakan dalam penelitian ini 
adalah metode Waterfall. Metode ini dipilih karena kebutuhan pengembangan 
CMS Portal Berita Kabar Jogja telah ditentukan sejak tahap analisis, terutama 
pada pengelolaan hak akses pengguna dan workflow artikel, sehingga proses 
pengembangan dapat dilakukan secara bertahap dan terarah. 
a. Analisis 
Berdasarkan data yang telah terkumpul, dilakukan penyusunan 
kebutuhan sistem sebagai dasar dalam restrukturisasi CMS Portal Berita 
Kabar Jogja dengan RBAC. Kebutuhan fungsional yang disusun 
berdasarkan proses pengelolaan berita dan pembagian hak akses pengguna 
sesuai kebutuhan operasional. Rincian kebutuhan tersebut disajikan pada 
Tabel 3.4. 
Tabel 3.4 Kebutuhan Fungsional 
No. 
Aktor 
Kebutuhan 
Fungsional 
Deskripsi 
1. 
Semua User 
Login sistem 
Sistem 
melakukan 
autentikasi 
pengguna 
menggunakan akun terdaftar 
2. 
Semua User 
Logout sistem 
Pengguna dapat keluar dari 
sistem 
setelah 
selesai 
menggunakan CMS 
3. 
Semua User 
Membuat artikel 
Pengguna dapat membuat 
dan menyimpan artikel berita 
4. 
Semua User 
Mengubah 
artikel 
Pengguna dapat mengubah 
artikel sesuai kewenangan 
dan status workflow artikel 
 
 



<!-- PAGE 42 -->

26 
 
 
 
No. 
Aktor 
Kebutuhan 
Fungsional 
Deskripsi 
5. 
Semua User 
Melihat 
status 
workflow artikel 
Sistem menampilkan status 
workflow artikel yang sedang 
diproses 
6. 
Semua User 
Melihat riwayat 
aktivitas artikel 
Sistem menampilkan riwayat 
revisi, 
approval, 
dan 
publikasi artikel 
7. 
Semua User 
Memberikan 
komentar 
atau 
feedback  
Sistem menyediakan fitur 
komentar atau catatan pada 
artikel  
8. 
Semua User 
Menerima 
notifikasi 
workflow 
Sistem 
memberikan 
notifikasi terkait perubahan 
status artikel 
9. 
Penulis  
Mengirim artikel 
Penulis 
dapat 
mengirim 
artikel 
ke 
tahap 
review 
supervisor 
10. 
Penulis 
Melihat 
hasil 
review artikel 
Penulis dapat melihat hasil 
revisi/atau catatan perbaikan 
artikel 
11. 
Supervisor 
Review artikel 
Supervisor dapat memeriksa 
artikel yang dikirim oleh 
penulis 
12. 
Supervisor 
Memberikan 
revisi artikel 
Supervisor 
dapat 
memberikan 
revisi 
dan 
mengembalikan 
artikel 
kepada penulis 
 
 



<!-- PAGE 43 -->

27 
 
 
 
No. 
Aktor 
Kebutuhan 
Fungsional 
Deskripsi 
13. 
Supervisor 
Menyetujui 
artikel  
Supervisor 
dapat 
memberikan approval artikel 
sebelum 
diteruskan 
ke 
redaktur 
14. 
Supervisor 
Follow up artikel Supervisor menindaklanjuti 
artikel yang telah disetujui 
untuk diteruskan ke redaktur 
15. 
Redaktur 
Final 
approval 
artikel 
Redaktur dapat melakukan 
persetujuan akhir terhadap 
artikel 
16. 
Redaktur 
Publikasi artikel 
Redaktur 
dapat 
mempublikasikan 
artikel 
yang telah melewati seluruh 
tahapan 
17. 
Redaktur 
Kelola 
data 
pengguna 
Redaktur dapat menambah, 
mengubah, dan menghapus 
data pengguna sistem 
18. 
Redaktur 
Kelola role/hak 
akses 
Redaktur dapat mengatur 
hak akses pengguna 
19. 
Redaktur 
Monitoring 
aktivitas 
pengguna 
Redaktur dapat memantau 
aktivitas 
pengguna 
dan 
proses workflow artikel 
20. 
Sistem 
Validasi 
workflow artikel 
Sistem memastikan artikel 
melewati tahapan workflow 
sesuai urutan proses yang 
ditetapkan 
 



<!-- PAGE 44 -->

28 
 
 
 
No. 
Aktor 
Kebutuhan 
Fungsional 
Deskripsi 
21. 
Sistem 
Penguncian 
tahapan 
workflow 
Sistem mencegah pengguna 
melewati 
tahapan 
tanpa 
validasi 
22. 
Sistem 
Pembatasan hak 
akses 
berbasis 
role 
Sistem membatasi akses fitur 
dan 
tindakan 
pengguna 
berdasarkan role masing-
masing 
23. 
Sistem 
Pembatasan 
publikasi artikel 
Sistem hanya mengizinkan 
role 
redaktur 
yang 
melakukan publikasi artikel 
Selain kebutuhan fungsional, pengembangan sistem CMS Portal 
Berita Kabar Jogja dengan RBAC ini turut mengidentifikasi kebutuhan non-
fungsional sebagai acuan yang menitikberatkan pada aspek kinerja, 
keamanan, kemudahan penggunaan, dan lingkungan operasional. Uraian 
kebutuhan non-fungsional disajikan pada Tabel 3.5. 
Tabel 3.5 Kebutuhan Non-Fungsional 
No. 
Kebutuhan Non 
Fungsional 
Deskripsi 
1. 
Keamanan sistem 
Akses pengguna dibatasai sesuai role dan 
hak akses masing-masing 
2. 
Kontrol workflow 
Proses pengelolaan berita berjalan sesuai 
tahapan workflow yang telah ditentukan 
3. 
Kemudahan 
penggunaan 
Tampilan 
dan 
fitur 
sistem 
mudah 
digunakan oleh pengguna 
4. 
Responsivitas sistem Sistem perlu mendukung penggunaan 
multi-perangkat secara optimal 
 



<!-- PAGE 45 -->

29 
 
 
 
No. 
Kebutuhan Non 
Fungsional 
Deskripsi 
5. 
Integrasi sistem 
Proses 
pengelolaan 
berita 
dilakukan 
dalam satu sistem terintegrasi 
6. 
Dokumentasi 
aktivitas 
Aktivitas seperti revisi, approval, dan 
publikasi tersimpan dalam sistem  
7. 
Efisiensi sistem 
Sistem membantu megurangi koordinasi 
manual di luar CMS 
8. 
Kontrol 
aktivitas 
pengguna 
Aktivitas pengguna dikontrol berdasarkan 
role dan tahapan workflow artikel 
9. 
Keandalan sistem 
Sistem dapat digunakan dengan stabil 
selama 
proses 
pengelolaan 
berita 
berlangsung 
 
b. Desain 
Tahap perancangan sistem dilakukan berdasarkan hasil analisis 
kebutuhan yang telah diperoleh sebelumnya. Pada tahap ini dilakukan 
perancangan workflow sistem usulan, perancangan struktur dan alur sistem 
menggunakan UML, serta perancangan antarmuka sistem. Hasil 
perancangan tersebut digunakan sebagai acuan dalam proses implementasi 
sistem. 
1) Workflow Usulan 
Flowchart 
workflow 
usulan 
menggambarkan 
alur 
pengelolaan artikel pada CMS Portal Berita Kabar Jogja mulai dari 
proses penulisan hingga publikasi. Alur dimulai ketika penulis menulis 
dan melengkapi data artikel, kemudian mengajukannya untuk ditinjau. 
Setelah artikel dikirim, sistem memperbarui status artikel dan 
meneruskannya kepada editor untuk dilakukan peninjuan. Pada tahap 
ini, editor menentukan apakah artikel perlu direvisi atau dapat 
dilanjutkan ke tahap persetujuan redaktur. Jika diperlukan perbaikan, 
artikel dikembalikan kepada penulis disertai catatan revisi untuk 



<!-- PAGE 46 -->


[PLACEHOLDER GAMBAR: Halaman 46 berisi 1 gambar/diagram]

30 
 
 
 
diajukan kembali. Apabila artikel dinyatakan layak, redaktur melakukan 
verifikasi akhir sebelum artikel dipublikasikan atau diarsipkan. 
Gambaran workflow tersebut disajikan pada Gambar 3.4. 
Gambar 3.4 Workflow yang diusulkan 
2) Use case Diagram – Manajemen Pengguna 
Pengelolaan akun dan hak akses pengguna pada CMS Portal 
Berita Kabar Jogja dimodelkan untuk menunjukkan pembagian 
kewenangan dalam pengoperasian sistem. Gambar 3.5. memperlihatkan 
bahwa pengelolaan pengguna dipusatkan pada Admin/Redaktur. 
Kewenangan yang diberikan meliputi pembuatan akun, pembaruan data 
pengguna, pengaturan peran, penghapusan akun, dan pengelolaan akses 
sistem. 



<!-- PAGE 47 -->


[PLACEHOLDER GAMBAR: Halaman 47 berisi 2 gambar/diagram]

31 
 
 
 
Gambar 3.5 Use case diagram – manajemen pengguna 
3) Use case Diagram – Manajemen Artikel 
Proses pengelolaan artikel pada CMS Portal Berita Kabar 
Jogja dirancang dengan pembagian hak akses dan tanggung jawab yang 
berbeda pada setiap pengguna. Diagram pada Gambar 3.6, 
menunjukkan 
interaksi 
antara Penulis, 
Editor/Supervisor, 
dan 
Admin/Redaktur terhadap fitur-fitur yang tersedia pada sistem sesuai 
dengan peran masing-masing. Penulis bertugas membuat artikel, 
Editor/Supervisor melakukan peninjauan dan verifikasi konten, 
Admin/Readaktur menangani publikasi dan pengarsipan artikel. 
 
Gambar 3.6 Use case diagram – manajemen artikel 
4) Activity diagram – Manajemen Artikel 
Activity diagram manajemen artikel dirancang untuk 
menggambarkan alur pengelolaan artikel pada CMS mulai dari proses 
penulisan draf, pengiriman artikel untuk ditinjau, proses revisi, hingga 



<!-- PAGE 48 -->


[PLACEHOLDER GAMBAR: Halaman 48 berisi 1 gambar/diagram]

32 
 
 
 
publikasi artikel. Diagram pada Gambar 3.7 menunjukkan perpindahan 
status workflow artikel antar peran selama proses editorial berlangsung. 
Perubahan status, pencatatan waktu, penyimpanan data, dan log audit 
dikelola oleh sistem pada setiap aktivitas. 
 
Gambar 3.7 Activity diagram – manajemen artikel 
5) Activity diagram – Manajemen Pengguna 
Activity diagram manajemen pengguna dirancang untuk 
menggambarkana alur pengelolaan akun dan hak akses pengguna pada 
CMS Portal Berita Kabar Jogja. Diagram pada Gambar 3.8, di bawah 
ini menunjukkan proses penambahan pengguna baru, validasi data dan 
kewenangan akses oleh sistem, hingga sinkronisasi peran dan hak akses 
pengguna ke dalam basis data. Selain itu, diagram ini juga 
menggambarkan proses pembaruan peran atau izin akses pengguna yang 
dilakukan oleh redaktur atau super admin melalui panel manajemen 
pengguna. 



<!-- PAGE 49 -->


[PLACEHOLDER GAMBAR: Halaman 49 berisi 1 gambar/diagram]

33 
 
 
 
Gambar 3.8 Activity diagram – manajemen pengguna 
6) Sequence diagram Workflow Artikel 
Urutan interaksi antara pengguna dan sistem dalam proses 
pengelolaan 
artikel 
dimodelkan 
untuk 
menggambarkan 
aliran 
komunikasi pada setiap tahapan workflow editorial. Gambar 3.9 
menunjukkan interaksi antara Penulis, Supervisor, Redaktur, sistem 
CMS, dan basis data mulai dari proses pengiriman artikel, peninjauan, 
pemberian revisi, persetujuan, hingga publikasi artikel. Diagram 
tersebut juga memperlihatkan respons sistem dalam menyimpan 
perubahan status artikel ke basis data serta mengirimkan notifikasi 
kepada pengguna pada setiap tahapan proses. 



<!-- PAGE 50 -->


[PLACEHOLDER GAMBAR: Halaman 50 berisi 1 gambar/diagram]

34 
 
 
 
Gambar 3.9 Sequence diagram – workflow artikel 
7) Class diagram 
Class diagram pada Gambar 3.10 merepresentasikan struktur 
sistem CMS Portal Berita Kabar Jogja, mencakup hubungan antar-class 
yang menopang workflow editorial dan pengelolaan hak akses. Class 
User berperan sebagai aktor utama yang dapat memiliki lebih dari satu 
role sesuai kebutuhan akses. Konfigurasi hak akses dikelola melalui 
relasi User, Role, dan Permission dengan menerapkan mekanisme Role-
Based Access Control (RBAC). 
Class Article menempati posisi inti dalam sistem, berfungsi 
menyimpan atribut berita meliputi judul, isi, kategori, dan status 
workflow. Class ini berelasi dengan User dalam tiga kapasitas berbeda; 
penulis, reviewer, dan approver, sesuai tahapan proses editorial dari 
penulisan hingga publikasi. Pengelompokkan konten difasilitasi melalui 
relasi Article dengan Category dan Tag, yang memungkinkan klasifikasi 
berita berdasarkan topik tertentu. Status proses artikel dalam workflow 
editorial direpresentasikan oleh WorkflowStatus bertipe enum, dengan 
nilai draft, submitted, review approved, hingga published. 



<!-- PAGE 51 -->


[PLACEHOLDER GAMBAR: Halaman 51 berisi 1 gambar/diagram]

35 
 
 
 
Gambar 3. 10 Rancangan class diagram 
8) Rancangan Database 
Perancangan basis data dilakukan untuk menggambarkan 
struktur data yang dibutuhkan oleh CMS Portal Berita Kabar Jogja. 
Rancangan ini mengacu pada struktur data sistem yang telah digunakan 
sebelumnya dan disesuaikan dengan kebutuhan workflow pengelolaan 
berita serta mekanisme Role-Based Access Control (RBAC) pada sistem 
usulan. Hasil perancangan mencakup entitas, atribut, dan relasi antar 
data yang menjadi dasar penyusunan struktur tabel pada tahap 
implementasi sistem. Rancangan basis data yang diusulkan ditunjukkan 
pada Tabel 3.6. 
Tabel 3.6 Rancangan Database 
Nama 
Tabel 
Deskripsi 
Kolom 
Utama 
Relasi 
users 
Menyimpan 
kredensial 
dan 
data 
autentikasi 
pengguna sistem 
id, 
name, 
email, 
password 
articles (1:N), 
audit_logs 
(1:N),  



<!-- PAGE 52 -->

36 
 
 
 
Nama 
Tabel 
Deskripsi 
Kolom 
Utama 
Relasi 
role (N:M 
melalui 
user_role) 
permiss
ions 
Berisi daftar izin akses 
terperinci 
untuk 
mengendalikan 
pelaksanaan 
fungsi 
tertentu  
id, 
name, 
slug 
roles (N:M 
melalui 
role_permissio
n) 
user_ro
le 
Tabel 
pivot 
relasional 
untuk menugaskan satu 
atau banyak peran kepada 
seorang pengguna (basis 
struktur custom RBAC) 
user_id, 
role_id 
Foreign key 
merujuk ke 
users(id) dan 
roles(id) 
articles 
Entitas primer pencatat 
naskah berita, klasifikasi 
konten, 
dan 
status 
workflow 
secara 
real-
time 
id, 
title, 
slug, 
content, 
status, 
workflow_st
atus, 
author_id, 
published_a
t 
users – author 
(N:1), 
categories & 
tags (M:N) 
audit_l
og 
Pencatat 
riwayat 
pergerakan 
workflow, 
penolakan/revisi, 
dan 
jejak aktivitas (audit trail) 
id, 
id_article, 
user_id, 
action, 
notes, 
created_at 
articles (N:1), 
users (N:1) 
 



<!-- PAGE 53 -->

37 
 
 
 
9) Rancangan arsitektur sistem (MVC) 
Pemrograman sistem portal berita dibangun di atas pondasi 
framework Laravel 12 yang mengadopsi pola arsitektur Model View 
Controller (MVC). Pendekatan MVC digunakan untuk memisahkan 
logika basis data, tata letak antarmuka, dan logika bisnis agar struktur 
kode lebih modular, mudah diperlihara, dan aman dari penetrasi data 
secara langsung. Rancangan arsitektur MVC yang akan digunakan, telah 
dijabarkan pada Tabel 3.7. 
Tabel 3.7 Rancangan MVC sistem 
Layer 
Komponen 
Implementasi 
Deskripsi 
Model 
user, 
article, 
role, 
permissions 
Menyusun representasi data 
dan relasi antar entitas yang 
dibutuhkan dalam mendukung 
pengelolaan 
artikel 
serta 
penerapan RBAC 
View 
Halaman Dashboard, 
Manajemen 
Artikel, 
Workflow 
Review, 
dan 
Manajemen 
Pengguna 
Menyediakan 
rancangan 
antarmuka 
yang 
akan 
digunakan 
oleh 
pengguna 
sesuai peran dan hak akses 
masing-masing 
Controller Pengelolaan Artikel, 
Pengelolaan 
Pengguna, 
Pengelolaan 
Hak 
Akses, dan Workflow 
Editorial 
Mengendalikan proses bisnis 
sistem, 
validasi 
data, 
pengaturan hak akses, serta 
perpindahan status artikel pada 
workflow editorial 
 



<!-- PAGE 54 -->

38 
 
 
 
10) Rancangan penerapan role-based access control (RBAC) 
Mekanisme RBAC pada sistem usulan dirancang dengan 
memanfaatkan fitur inti Laravel tanpa menggunakan pustaka pihak 
ketiga. Pendekatan ini dipilih agar mekanisme otorisasi dapat 
disesuaikan secara langsung dengan kebutuhan workflow editorial 
Portal Berita Kabar Jogja, khususnya dalam mendukung pembagian 
tugas antara penulis, reviewer, dan editor sesuai prinsip Separation of 
Duties (SoD). Pada Tabel 3.8 dijelaskan perancangan role pengguna 
Tabel 3.8 Rancangan role pengguna 
Role 
Deskripsi 
Administrator 
Pengguna dengan hak akses tertinggi yang 
bertanggung jawab terhadap pengelolaan sistem, 
pengguna, dan publikasi artikel 
Editor 
Pengguna yang bertugas melakukan peninjauan, 
evaluasi, dan pemeberian keputusan terhadap artikel 
yang diajukan penulis 
Penulis 
Pengguna yang bertugas membuat, mengubah, dan 
mengirimkan artikel untuk diproses pada workflow 
editorial 
Setiap peran dalam sistem memiliki hak akses yang berbeda 
terhadap fitur yang tersedia sesuai dengan tanggung jawabnya dalam 
proses editorial. Perancangan hak akses ini menjadi dasar penerapan 
mekanisme Role-Based Access Control (RBAC) untuk mengendalikan 
penggunaan fitur dan mendukung pemisahan tugas antar pengguna. 
Rincian hak akses setiap peran ditunjukkan pada Tabel 3.9. 
Tabel 3.9 Pembagian hak akses pengguna 
Fitur Sistem 
Administrator 
Editor 
Penulis 
Melihat dashboard 
✓ 
✓ 
✓ 
Membuat artikel 
✓ 
 
✓ 



<!-- PAGE 55 -->


[PLACEHOLDER GAMBAR: Halaman 55 berisi 1 gambar/diagram]

39 
 
 
 
Fitur Sistem 
Administrator 
Editor 
Penulis 
Mengubah artikel sendiri 
✓ 
 
✓ 
Menghapus artikel 
✓ 
 
✓ 
Mengirim artikel ke review 
✓ 
 
✓ 
Melakukan review artikel 
✓ 
✓ 
 
Memberikan catatan revisi 
✓ 
✓ 
 
Menyutujui artikel 
✓ 
✓ 
 
Mempublikasikan artikel 
✓ 
 
 
Mengelola pengguna 
✓ 
 
 
 
11) Wireframe Tampilan CMS 
a) Tampilan Halaman Login 
Halaman Login berfungsi sebagai gerbang autentikasi 
sebelum pengguna mengakses sistem CMS. Halaman ini memuat 
komponen input untuk username/email dan password, dilengkapi 
tombol aksi untuk memulai sesi. Rancangan halaman login 
ditampilkan pada Gambar 3.11. 
 
Gambar 3.11 Rancangan tampilan halaman login 
 



<!-- PAGE 56 -->


[PLACEHOLDER GAMBAR: Halaman 56 berisi 1 gambar/diagram]

40 
 
 
 
 
b) Tampilan Halaman Dashboard 
Wireframe halaman Dashboard merepresentasikan tampilan 
utama yang dijumpai pengguna setelah autentikasi berhasil. Struktur 
halaman mencakup sidebar navigasi, kartu ringkasan statistik 
sistem, tabel artikel terbaru, fitur pencarian, dan visualisasi data 
publikasi artikel. Perancangan layout halaman dashboard dapat 
dilihat pada Gambar 3.12. 
 
Gambar 3.12 Rancangan tampilan halaman Dashboard 
c) Tampilan Halaman Kelola Artikel 
Halaman indeks Artikel dirancang untuk membantu 
pengguna dalam mengelola data berita pada sistem CMS Portal 
Berita Kabar Jogja. Halaman ini menyajikan daftar berita dalam 
format tabel yang memuat atribut judul, kategori, penulis, status, dan 
tanggal publikasi. Fitur pencarian, navigasi halaman, serta tombol 



<!-- PAGE 57 -->


[PLACEHOLDER GAMBAR: Halaman 57 berisi 1 gambar/diagram]

41 
 
 
 
untuk menambah dan mengelola entri artikel turut disertakan. 
Rancangan halaman ini dapat dilihat pada Gambar 3.13. 
 
Gambar 3.13 Rancangan tampilan halaman indeks kelola artikel 
Halaman tambah Article dirancang untuk mendukung proses 
input berita sebelum memasuki workflow sistem. Formulir input 
mencakup judul, ringkasan, editor konten, unggah gambar, kategori, 
tag, status artikel, dan pengaturan publikasi. Tombol aksi tersedia 
untuk menyimpan draft atau meneruskan artikel ke tahap 
berikutnya, sebagaimana ditampilkan pada Gambar 3.14. 



<!-- PAGE 58 -->


[PLACEHOLDER GAMBAR: Halaman 58 berisi 2 gambar/diagram]

42 
 
 
 
 
Gambar 3.14 Rancangan tampilan halaman tambah artikel 
d) Tampilan Halaman Kelola Pengguna 
Halaman indeks Users dirancang untuk mengelola data akun 
pada sistem CMS Portal Berita Kabar Jogja. Halaman ini 
menampilkan daftar pengguna dalam bentuk tabel yang memuat 
informasi akun dan hak akses setiap pengguna. Selain itu, terdapat 
fitur pencarian, navigasi halaman, serta tombol aksi untuk 
menambah dan mengelola data pengguna. Rancangan halaman 
beranda Users dapat dilihat pada Gambar 3.15. 
Gambar 3.15 Rancangan tampilan halaman indeks Users 
Halaman tembah pengguna dirancang sebagai media untuk 
menambahkan akun baru ke dalam sistem. Pada halaman ini 



<!-- PAGE 59 -->


[PLACEHOLDER GAMBAR: Halaman 59 berisi 1 gambar/diagram]

43 
 
 
 
direncanakan terdapat komponen input mencakup data identitas 
pengguna dan konfigurasi hak akses, dengan tombol aksi untuk 
menyimpan atau membatalkan proses pendaftaran. Rancangan 
halaman ini dapat dilihat pada Gambar 3.16 berikut. 
Gambar 3.16 Rancangan tampilan halaman tambah user 
 
c. Implementasi 
Tahap implementasi dijalankan setelah seluruh proses perancangan 
diselesaikan. Hasil perancangan workflow, diagram UML, dan wireframe 
direalisasikan ke dalam perangkat lunak CMS Portal Berita Kabar Jogja. 
Pembangunan sistem difokuskan pada modul autentikasi, pengelolaan 
artikel, menajemen pengguna, dan workflow editorial terpusat berbasis 
Role-Based Access Control (RBAC) sesuai desain pembatasan kewenangan 
yang telah ditetapkan. Dalam mengeksekusi tahapan ini, pengembangan 
ditunjang oleh sejumlah teknologi sebagai berikut: 
1) Figma 
Perancangan antarmuka sistem dilakukan menggunakan Figma 
untuk memvisualisasikan tata letak dan alur interaksi pengguna pada 
setiap modul sistem. Rancangan yang dihasilkan mencakup dashboard, 
pengelolaan artikel, manajemen pengguna, dan fitur pendukung 



<!-- PAGE 60 -->

44 
 
 
 
workflow editorial, yang selanjutnya digunakan sebagai acuan pada 
tahap implementasi sistem. 
2) Docker 
Docker digunakan untuk membangun lingkungan kontainerisasi 
aplikasi. Penggunaannya bertujuan menjaga standar konfigurasi antara 
lingkungan 
pengembangan, 
produksi, 
dan 
pengujian. 
Dengan 
pendekatan ini, perbedaan konfigurasi sistem dapat diminimalkan 
sehingga proses deployment menjadi lebih terkontrol. 
3) PHP 8.2 
PHP versi 8.2 digunakan sebagai bahasa pemrograman sisi 
server (back-end) yang menangani seluruh logika sistem CMS. Versi ini 
dipilih karena kompatibel dengan kerangka kerja Laravel 12 dan 
mendukung penerapan paradigma Object-Oriented Programming 
(OOP). 
4) Laravel 12 
Laravel 12 digunakan sebagai framework utama dalam 
pengembangan CMS Portal berita Kabar Jogja. Framework ini 
menerapkan arsitektur Model View Controller (MVC) yang mendukung 
pemisahan logika aplikasi, antarmuka pengguna, dan pengelolaan data. 
Fitur bawaan seperti migrasi basis data, autentikasi, dan middleware 
dimanfaatkan untuk mendukung pengelolaan workflow artikel serta 
penerapan RBAC. 
5) MySQL 
MySQL digunakan sebagai sistem manajemen basis dara 
relasional untuk menyimpan dan mengelola data aplikasi. Basis data ini 
menangani penyimpanan artikel, riwayat revisi, serta data pengguna. 
Relasi antar entitas dikelola untuk menjaga konsistensi dan integritas 
data selama sistem beroperasi. 
 



<!-- PAGE 61 -->

45 
 
 
 
6) Visual Studio Code 
Visual 
Studi 
Code 
digunakan 
sebagai 
lingkungan 
pengembangan utama dalam proses implementasi sistem. Aplikasi 
editor ini dimanfaatkan untuk penulisan, pengujian, dan pemeliharaan 
kode program. Dukungan terminal terintegrasi, ekstensi pengembangan, 
serta integrasi dengan repositori proyek membantu pelaksanaan proses 
pengembangan secara lebih terorganisir. 
7) Github 
GitHub digunakan sebagai sistem manajemen kendali versi 
(Version Control System) untuk menyimpan dan memantau riwayat 
perubahan kode sumber secara terpusat. Pencatatan revisi dan perbaikan 
kesalahan pada modul workflow dilakukan melalui platform ini, 
sekaligus membuka kemungkinan alih kelola proyek di masa 
mendatang. 
d. Pengujian 
Setelah tahap implementasi diselesaikan, sistem diuji menggunakan 
PHPUnit dengan tools Pest PHP secara otomatis dan terstruktur. Skema 
otomasi ini diterapkan atas permintaan institusi mitra (RBTV) untuk 
menjaga integritas kode, mengurangi kelalaian verifikasi manual, dan 
mencegah regression pada fitur workflow akibat pembaruan sistem di masa 
mendatang. 
Skenario pengujian dikelompokkan berdasarkan lapisan arsitektur 
sistem. Unit Testing digunakan untuk menguji logika secara terisolasi, 
khususnya mekanisme RBAC. Feature Testing digunakan untuk 
memvalidasi interaksi antarmodul, termasuk siklus workflow dari 
pengiriman draf hingga persetujuan redaktur. Black Box Testing dilakukan 
untuk memverifikasi kesesuaian keluaran antarmuka dari perspektif 
pengguna. Kerangka pengujian disajikan pada Tabel 3.10, sedangkan hasil 
dan tingkat keberhasilan pengujian didokumentasikan pada Bab IV. 



<!-- PAGE 62 -->

46 
 
 
 
Tabel 3.10 Rencana pengujian sistem usulan 
No 
Fitur/Unit 
yang Diuji 
Skenario 
Pengujian 
Hasil yang 
Diharapkan 
Status 
Otomatisasi 
1 
Autentikasi 
Pengguna 
Pengguna 
memverifikasi 
jalur otentikasi 
menggunakan 
isian kredensial 
sah, 
serta 
simulasi injeksi 
kredensial 
rekayasa. 
Sistem 
menjamin rute 
akses (dasbor) 
bagi masukan 
sah 
dan 
menetralisasi 
(menolak) 
upaya masukan 
tidak terdaftar. 
Otomatis 
(PHPUnit/Pest) 
2 
Pembatasan 
Hak Akses 
Berbasis 
Peran 
(RBAC) 
Intervensi 
silang; misalnya 
Penulis 
melakukan 
penetrasi akses 
paksa terhadap 
instrumen 
fungsional 
Redaktur. 
Kebijakan 
Authorization 
Exception akan 
berlakon 
menangkis 
upaya 
akses 
lintas 
kewenangan 
yang tidak sah. 
Otomatis 
(PHPUnit/Pest) 
3 
Fungsionalit
as 
Pengelolaan 
Artikel 
Pengguna 
membuat 
draf 
artikel, 
memanipulasi 
kategori 
informasi, 
menyimpan 
dan/atau 
Data 
fungsional 
dikelola 
melalui 
relasi 
basis data dan 
mekanisme 
perubahan 
otomatis. 
Otomatis 
(PHPUnit/Pest) 



<!-- PAGE 63 -->

47 
 
 
 
No 
Fitur/Unit 
yang Diuji 
Skenario 
Pengujian 
Hasil yang 
Diharapkan 
Status 
Otomatisasi 
mengirimkanny
a. 
status workflo
w. 
4 
Kestabilan 
Workflow 
dan 
Dokumentas
i Revisi 
Aktor 
Supervisor 
memandu 
interaksi 
transisi workflo
w, 
memulangkan 
struktur 
dokumen, 
dan 
menorehkan 
pesan 
revisi 
terkait artikel. 
Sistem 
mengelola 
perubahan 
status 
artikel, 
menyimpan 
riwayat revisi, 
serta 
menghasilkan 
notifikasi pada 
setiap tahapan 
proses. 
Otomatis 
(PHPUnit/Pest) 
5 
Publikasi 
Artikel 
Resmi 
Redaktur 
melakukan 
verifikasi akhir 
terhadap artikel 
sebelum 
mengubah 
statusnya 
ke 
tahap publikasi. 
Artikel 
yang 
telah disetujui 
dipublikasikan 
oleh 
sistem, 
disertai 
pencatatan 
waktu 
publikasi pada 
basis data. 
Otomatis 
(PHPUnit/Pest 
 
e. Maintenance 
Tahap akhir pengembangan mencakup perancangan prosedur 
pemeliharaan sistem (maintenance) untuk menjaga keberlangsungan 
operasional CMS Portal Berita Kabar Jogja dalam jangka panjang. Prosedur 
ini juga berfungsi sebagai respons teknis terhadap perubahan kebutuhan 



<!-- PAGE 64 -->

48 
 
 
 
operasional redaksi. Pelaksanaan pemeliharaan dilimpahkan kepada tim 
teknis internal RBTV. 
Arsitektur pemeliharaan didasarkan pada tiga mekanisme: korektif, 
adaptif, dan perfektif. Pemeliharaan korektif diterapkan untuk menangani 
kerusakan sistem yang bersifat insidental (bug-fix). Pemeliharaan adaptif 
mencakup penyesuaian sistem terhadap pembaruan dependensi dan 
komponen pihak ketiga. Pemeliharaan perfektif diarahkan pada peningkatan 
kualitas sistem secara berkelanjutan, meliputi optimasi basis data dan 
penambahan fitur berdasarkan hasil evaluasi pengguna. Rincian aktivitas 
pemeliharaan disajikan pada Tabel 3.11. 
Tabel 3.11 Perencanan maintenance sistem usulan 
Jenis 
Maintenance 
Frekuensi 
Aktivitas 
Pelaksana 
Korektif 
Insidental 
(Situasional 
manakala terjadi 
distorsi fungsi 
Reparasi urgensi dari 
temuan 
kode 
bermasalah (bug fix), 
intervensi 
kendala 
antarmuka minor, serta 
perbaikan 
anomali 
teknis 
proses run-
time produksi. 
Tim 
Teknis 
RBTV 
Adaptif 
Semesteran 
(Penyesuaian 
transisi 
/ 
per 
semester) 
Pembaruan 
versi 
dependensi 
aplikasi, 
penyesuaian konfigurasi 
sistem, dan pelaksanaan 
pencadangan 
data 
secara berkala. 
Tim 
Teknis 
RBTV 
Perfektif 
Tahunan 
(Evaluasi tutup 
tahun) 
Optimasi 
performa 
sistem, 
pemeliharaan 
integritas indeks basis 
Tim 
Teknis 
RBTV 



<!-- PAGE 65 -->

49 
 
 
 
Jenis 
Maintenance 
Frekuensi 
Aktivitas 
Pelaksana 
data, dan penambahan 
fitur 
dilaksanakan 
berdasarkan 
hasil 
evaluasi 
pengguna 
redaksi 
 
1.1.3 Penyusunan Laporan 
Tahap penutup siklus pengembangan sistem adalah penyusunan laporan 
ilmiah yang mendokumentasikan seluruh proses penelitian secara naratif. 
Cakupan dokumentasi meliputi identifikasi masalah, perancangan metode, 
pembangunan sistem, hingga analisis hasil pengujian. Dokumen berisi lampiran 
berupa cuplikan kode sumber, rekapitulasi keluaran pengujian otomatis, dan 
tangkapan layar antarmuka sistem.  
Alat dan Bahan 
 
Penelitian 
ini 
menggunakan 
sejumlah 
sarana 
penunjang 
yang 
dikelompokkan ke dalam dua bagian utama, yaitu data penelitian serta alat atau 
instrumen penelitian. 
1. Data Penelitian 
Data yang diperoleh secara langsung melalui metode observasi 
terhadap alur kerja operasional pengelolaan berita di redaksi Kabar 
Jogja. Selain itu, data juga didapatkan dari hasil wawancara mendalam 
dengan pihak yang terlibat langsung (penulis, editor, dan redaktur) guna 
menggali informasi detail terkait kendala operasional dan kebutuhan 
pembatasan hak akses berbasis peran (RBAC) yang telah tertuang dalam 
Bab II. 
 
 



<!-- PAGE 66 -->

50 
 
 
 
2. Alat Penelitian  
Alat atau instrumen penelitian mencakup seluruh perangkat 
yang digunakan untuk memproses data, merancang wireframe, 
menyusun kode sumber, serta menguji kinerja sistem aplikasi CMS. 
Instrumen ini diklasifikasikan menjadi perangkat keras (hardware) dan 
perangkat lunak (software) dengan rincian spesifikasi dan fungsionalitas 
sebagaimana diuraikan pada Tabel 3.5 berikut. 
Tabel 3. 12 Daftar alat yang digunakan dalam penelitian 
Kategori 
Nama 
Spesifikasi/Fungsi 
Hardware 
Laptop / PC 
Intel Core i5 / AMD Ryzen 5, RAM 
8 GB, SSD 256 GB 
Hardware 
Server / Cloud 
Hosting 
Ubuntu Server 24.04 LTS, Nginx, 
PHP 8.2 
Software 
Laravel 
Versi 12 
Software 
PHP 
Versi 8.2 
Software 
MySQL 
Versi 8.4 
Software 
Docker 
Versi 29.5 
Software 
Visual Studio 
Code 
Versi 1.22 
Software 
Figma 
Versi website 
Software 
GitHub 
GitHub Cloud Repository 



<!-- PAGE 67 -->

 
51 
 
BAB IV  
HASIL DAN PEMBAHASAN 
Implementasi Sistem 
Implementasi sistem dilakukan dengan merealisasikan rancangan 
workflow editorial dan mekanisme hak akses berbasis Custom Role-Based Access 
Control (RBAC) ke dalam CMS Portal Berita Kabar Jogja. Hasil implementasi ini 
menjadi dasar dalam mendukung pengelolaan konten yang lebih terstruktur sesuai 
peran dan kewenangan pengguna. 
4.1.1. Implementasi Workflow Editorial 
Workflow editorial pada CMS Kabar Jogja diimplementasikan 
berdasarkan rancangan yang telah dimodelkan pada Bab III. Implementasi 
dilakukan melalui mekanisme transisi status artikel yang mengatur alur 
kerja antara Penulis, Editor, dan Admnistrator. Realisasi setiap tahapan 
workflow ditunjukkan melalui fitur operasional yang mendukung proses 
pengelolaan artikel secara terstruktur.  
1. Implementasi modul penulisan artikel 
Pada halaman indeks fitur Articles, meralisasikan use case 
manajemen artikel sebagai titil awal aktivitsa Penulis/Writer dalam 
mengelola naskah. Artikel ditampilkan dalam bentuk daftar untuk 
mendukung proses pemantauan dan pengelolaan secara terpusat. 
Implementasi ini merepresentasikan kondisi awal pada activity diagram 
saat Penulis/Writer mengakses modul artikel untuk membuat atau 
melanjutkan penyusunan naskah. Daftar artikel memuat informasi 
identitas artikel, kategori, penulis, status workflow, dan waktu 
pembaruan sehingga perkembangan naskah dapat ditelusuri dengan 
mudah. Selain itu, sistem menyediakan fitur penambahan artikel baru 
sebagai awal proses penyusunan artikel sesuai alur yang telah dirancang. 
Realisasi halaman tersebut ditunjukkan pada Gambar 4.1 



<!-- PAGE 68 -->


[PLACEHOLDER GAMBAR: Halaman 68 berisi 2 gambar/diagram]

52 
 
 
 
 
Gambar 4.1 Halaman daftar artikel 
Gambar 4.2 menunjukkan implementasi tahap pengisian 
informasi dasar artikel yang merealisasikan aktivitas input data awal 
pada activity diagram penulisan artikel. Pada tahap ini, Penulis mengisi 
judul, slug, dan kutipan sebagai identitas utama naskah sebelum 
menyusun konten artikel melalui fitur editor yang terintegrasi dalam 
CMS. Fitur editor mendukung proses penulisan secara langsung dengan 
fasilitas pemformatan teks dan pengaturan struktur tulisan sesuai 
kebutuhan publikasi. 
Aktivitas ini merepresentasikan tahapan 
penyusunan konten dalam workflow editorial, sementara setiap 
perubahan yang dilakukan dapat dikelola dan disimpan secara 
terstruktur oleh sistem.  
Gambar 4.2 Fitur penulisan artikel oleh Penulis 
Pengelolaan metadata artikel dilakukan melalui pengaturan 
kategori, tag, gambar terkait, prioritas tampilan, dan atribut publikasi 



<!-- PAGE 69 -->


[PLACEHOLDER GAMBAR: Halaman 69 berisi 1 gambar/diagram]

53 
 
 
 
lainnya sebelum artikel disimpan sebagai draft. Aktivitas ini melengkapi 
informasi pendukung yang diperlukan dalam pengelolaan konten. 
Kategori dan tag digunakan untuk mengelompokkan artikel, sedangkan 
gambar berfungsi sebagai representasi visual pada halaman publik. 
Implementasi tersebut menunjukkan bahwa sistem telah mendukung 
pengelolaan metadata untuk kebutuhan klasifikasi, pencarian, dan 
publikasi artikel. Tampilan hasil implementasi ditunjukkan pada 
Gambar 4.3. 
Gambar 4.3 Fitur metadata artikel 
Artikel yang telah disimpan akan ditampilkan pada daftar 
artikel dengan status Draft, yang menunjukkan bahwa naskah masih 
berada pada tahap penyusunan dan belum memasuki proses review. 
Kondisi ini merealisasikan keluaran akhir pada activity diagram 
penulisan artikel, yaitu penyimpanan artikel sebagai draft setelah proses 
pengisian data dan konten selesai dilakukan. Status tersebut berfungsi 
sebagai penanda posisi artikel yang masih dikerjakan dengan artikel 
yang 
telah 
memasuki 
tahapan 
berikutnya. 
Implementasi 
ini 
menunjukkan bahwa proses pembuatan artikel, penyimpanan data, dan 
hasil implementasi ditunjukkan pada Gambar 4.4. 



<!-- PAGE 70 -->


[PLACEHOLDER GAMBAR: Halaman 70 berisi 2 gambar/diagram]

54 
 
 
 
Gambar 4.4 Artikel berstatus draft 
2. Implementasi Pengajuan Artikel ke Tahap Review 
Implementasi pengajuan artikel merealisasikan activity 
diagram submit article dan sequence diagram submit article yang telah 
dirancang sebelumnya. Proses submit mengubah status artikel dari draft 
menjadi submitted serta menempatkan artikel pada antrean pemeriksaan 
editor. Perubahan status tersebut menandakan bahwa artikel telah 
memasuki proses evaluasi redaksional sesuai alur workflow yang 
dirancang. Hasil implementasi ditunjukkan pada Gambar 4.5. 
Gambar 4.5 Artikel memiliki status Submitted 
3. Implementasi review dan revisi artikel 
Proses validasi artikel dilakukan setelah naskah diajukan 
oleh Penulis ke tahap review. Editor dapat mengakses informasi artikel, 
termausk Workflow Status, Revision Notes, isi konten sebagai dasar 
evaluasi sebelum menetapkan keuputusan editorial. Revision Note 
digunakan untuk menyampikan hasil peninjauan kepada Penulis apabila 
diperlukan perbaikan. Implementasi ini merealisasikan aktivitas review 
artikel pada workflow editorial dan activity diagram submit article, 
dimana sistem menampilkan artikel yang telah diajukan dan menunggu 
keputusan Editor. Selain itu, implementasi tersebut juga menunjukkan 
realisasi sequence diagram submit article melalui proses pengambilan 
data asrtikel dari basis data, penyajian informasi kepasa Editor. 
Tampilan hasil implementasi ditunjukkan pada Gambar 4.6.  



<!-- PAGE 71 -->


[PLACEHOLDER GAMBAR: Halaman 71 berisi 2 gambar/diagram]

55 
 
 
 
 
Gambar 4.6 Halaman review artikel oleh Editor 
Mekanisme pengembalian artikel kepada Penulis dilakukan 
melalui fitur Request Revisions ketika hasil review menunjukkan bahwa 
artikel masih memerlukan perbaikan. Aksi ini menyebabkan sistem 
menyimpan catatan revisi, mencatat keputusan Editor, dan mengubah 
status workflow sesuai alur yang didefinisikan pada activity diagram 
review dan revisi artikel. Perubahan status tersebut menandakan bahwa 
tanggung jawab pengelolaan artikel kembali kepada Penulis. 
Implementasi ini juga merealisasikan sequence diagram review artikel 
melalui proses pencatatan revisi, pembaruan status workflow, dan 
penyimpanan perubahan ke basis data. Dengan demikian, proses revisi 
dapat berlangsung secara terstruktur dan terdokumentasi. Tampilan 
hasil implementasi ditunjukkan pada Gambar 4.7. 
 
Gambar 4.7 Metadata artikel dan permintaan untuk revisi artikel 
Sistem mengubah status artikel menjadi revision_requested 
dan mengembalikannya kepada Penulis untuk diperbaiki. Implementasi 



<!-- PAGE 72 -->


[PLACEHOLDER GAMBAR: Halaman 72 berisi 2 gambar/diagram]

56 
 
 
 
tersebut menunjukkan bahwa proses umpan balik redaksional yang 
dirancang pada workflow editorial telah berhasil direalisasikan. Hasil 
implementasi status revisi ditunjukkan pada Gambar 4.8. 
 
Gambar 4.8 Status revisi dari editor ke penulis 
4. Implementasi persetujuan artikel 
Tahap persetujuan artikel merealisasikan workflow approval 
yang telah dirancang pada Bab III. Artikel yang telah memenuhi 
ketentuan editorial akan memperoleh status Approved by Supervisor dan 
dapat 
diteruskan 
ke 
tahap 
berikutnya. 
Implementasi 
ini 
merepresentasikan aktivitas persetujuan pada activity diagram serta 
interaksi pembaruan status artikel yang telah dimodelkan pada sequence 
diagram. Hasil implementasi persetujuan artikel ditunjukkan pada 
Gambar 4.9. 
Gambar 4.9 Status artikel setelah disetujui oleh Editor 
5. Implementasi publikasi artikel 
Gambar 4.10 menunjukkan implementasi artikel yang telah 
memasuki tahap Final Review by Redaktur. Status tersebut menandakan 
bahwa artikel telah melewati proses review dan persetujuan Editor. 
Kondisi ini merealisasikan transisi workflow menuju tahapan publikasi 
sesuai rancangan sistem. Pada tahap ini, tanggung jawab evaluasi 
berpindah dari Editor kepada Redaktur. Informasi status ditampilkan 
sebagai mekanisme kontrol terhadap posisi artikel dalam alur editorial. 
Implementasi tersebut merepresentasikan aktivitas publish article yang 
diawali dengan pemeriksaan akhir sebelum keputusan publikasi 
ditetapkan. Alur ini juga menunjukkan realisasi use case publikasi 
artikel yang menempatkan Redaktur sebagai aktor utama. Sequence 



<!-- PAGE 73 -->


[PLACEHOLDER GAMBAR: Halaman 73 berisi 1 gambar/diagram]

57 
 
 
 
diagram direalisasikan melalui proses pengambilan data artikel dan 
penyajian status terkini kepada Redaktur. Hasil implementasi 
menunjukkan bahwa artikel yang telah disetujui Editor tidak dapat 
langsung dipublikasikan tanpa melalui validasi akhir oleh Redaktur. 
Gambar 4.10 Status artikel saat direview oleh Redaktur 
Gambar 
4.11 
menunjukkan 
implementasi 
proses 
pengambilan keputusan publikasi oleh Redaktur. Halaman ini 
menampilkan metadata artikel yang digunakan sebagai dasar evaluasi 
akhir. Fasilitas Publish digunakan untuk menyetujui artikel dan 
menerbitkannya ke sistem. Keputusan tersebut menyebabkan status 
artikel berubah menjadi Published pada akun Penulis. Artikel yang 
berstatus Published dapat ditampilkan pada halaman publikasi sesuai 
konfigurasi yang ditetapkan. Sebaliknya, tombol Archive digunakan 
untuk menghentikan proses publikasi artikel. Pemilihan aksi tersebut 
menyebabkan status artikel berubah menjadi Archived sehingga artikel 
tidak diterbitkan kepada pembaca. Implementasi ini merealisasikan jalur 
keputusan pada activity diagram publikasi artikel. Use case publikasi 
artikel direalisasikan melalui kewenangan Redaktur dalam menetapkan 
status akhir naskah. Sequence diagram direpresentasikan melalui proses 
pencatatan keputusan, pembaruan status workflow, dan penyimpanan 
hasil keputusan ke basis data. Implementasi tersebut memastikan bahwa 
publikasi artikel hanya dilakukan setelah memperoleh persetujuan akhir 
dari Redaktur. 



<!-- PAGE 74 -->


[PLACEHOLDER GAMBAR: Halaman 74 berisi 1 gambar/diagram]

58 
 
 
 
 
Gambar 4.11 Halaman review dan keputusan publikasi artikel oleh 
Redaktur 
4.1.2. Implementasi Manajemen Pengguna dan RBAC 
Implementasi manajemen pengguna dan Role Based Access 
Control (RBAC) dilakukan untuk memastikan setiap aktor hanya 
memperoleh akses sesuai kewenangannya. Mekanisme ini merealisasikan 
use case manajemen pengguna, activity diagram manajemen pengguna, 
serta rancangan RBAC yang telah disusun pada Bab III. Hak akses 
diterapkan berdasarkan role yang dimiliki pengguna sehingga setiap fungsi 
sistem hanya dapat dijalankan oleh aktor yang berwenang. Hasil 
implementasi mencakup pengelolaan akun pengguna, pengaturan role, serta 
pembatasan akses terhadap fitur editorial dan administrasi sistem. 
1. Implementasi pengelolaan pengguna 
Implementasi 
pembuatan 
akun 
pengguna 
oleh 
Admin/Redaktur melalui sistem ditunjukkan Gambar 4.12. Aktivitas ini 
dilakukan oleh Redaktur sebagai aktor yang memiliki kewenangan 
pengelolaan akun sesuai rancangan hak akses yang telah ditetapkan. 
Informasi pengguna dicatat melalui formulir terintegrasi sebelum akun 
disimpan ke basis data. Pemilihan role pada saat pembuatan akun 
menjadi mekanisme awal dalam penetapan kewenangan pengguna 
terhadap fitur sistem. Implementasi ini merepresentasikan aktivitas 
penambahan pengguna pada activity diagram manajemen pengguna. 
Setiap akun dibentuk dengan identitas dan peran yang telah ditentukan 



<!-- PAGE 75 -->


[PLACEHOLDER GAMBAR: Halaman 75 berisi 1 gambar/diagram]

59 
 
 
 
sejak awal sehingga pengelolaan pengguna dapat dilakukan secara 
terstruktur.  
Gambar 4.12 Halaman tambah pengguna 
2. Implementasi penerapan RBAC 
Distribusi permission yang berbeda pada setiap peran 
mendukung implementasi RBAC. Setiap peran diberikan seperangkat 
hak askes yang disesuaikan dengan tanggung jawab operasionalnya 
sehingga proses otorisasi dapat dilakukan secara terstruktur dan 
konsisten pada seluruh modul sistem. Pemetaan role dan permission 
yang diterapkan pada sistem ditunjukkan pada Tabel 4.1. 
Role 
Daftar Permission  
Deskripsi 
Admini
strator 
article_publish, 
article_view_all, 
user_manage, 
role_manage, 
article_delete, 
article_archive, 
category_manage, 
tag_manage, 
system_config, 
audit_view 
Akses puncak yang membentangi 
seluruh siklus CMS, termasuk 
wewenang penetapan kebijakan 
keamanan akun, finalisasi artikel 
(Published / Archived), 
pengelolaan 
kategori 
dan tag, 
konfigurasi 
sistem, 
serta 
akses audit log. 



<!-- PAGE 76 -->

60 
 
 
 
 
Role 
Daftar Permission  
Deskripsi 
Editor 
article_view_all, 
article_approve, 
article_reject, 
article_edit_any, 
comment_manage 
Akses fungsional tingkat menengah 
yang memfokuskan tindakan pada 
fungsi koreksi redaksional, validasi 
literatur, 
pengembalian 
revisi 
konten 
lintas 
Penulis, 
serta 
pengelolaan komentar revisi. 
Penulis 
article_create, 
article_update_own, 
article_submit, 
article_delete_own, 
comment_view 
Akses fungsional akar. Terisolasi 
hanya 
untuk 
pengelolaan 
naskahnya sendiri (Ownership) dan 
intervensi awal memulai mesin alur 
kerja 
(Submit), 
serta 
melihat 
komentar revisi. 
 
Sistem ini mengimplementasikan 17 permission spesifik 
yang terdistribusi pada tiga tingkat peran, menciptakan pemisahan tugas 
yang jelas sesuai prinsip Separation of Duty (SoD). Daftar lengkap 17 
permission tertuang dalam Tabel 4.2 di bawah ini.  
Tabel 4.1 Permissions 
No. 
Permissions 
Fungsi 
1. 
article_create 
Membuat artikel baru 
2. 
article_update_own 
Mengubah artikel milik sendiri 
3. 
article_delete_own 
Menghapus artikel milik sendiri 
4. 
article_submit 
Mengajukan 
artikel 
ke 
tahap review 
5. 
article_view_all 
Melihat seluruh artikel (lintas 
Penulis) 
6. 
article_edit_any 
Mengubah artikel apa pun (Editor 
7. 
article_approve 
Menyetujui artikel (Editor) 



<!-- PAGE 77 -->

61 
 
 
 
 
No. 
Permissions 
Fungsi 
8. 
article_reject  
Menolak/mengembalikan artikel 
(Editor) 
9. 
article_publish 
Mempublikasikan 
artikel 
(Administrator) 
10. article_delete 
Menghapus artikel apa pun 
(Administrator) 
11. article_archive 
Mengarsipkan 
artikel 
(Administrator) 
12. category_manage 
Mengelola 
kategori 
berita 
(Administrator) 
13. tag_manage 
Mengelola tag berita 
(Administrator) 
14. user_manage 
Mengelola 
data 
pengguna 
(Administrator) 
15. role_manage 
Mengelola 
peran 
dan permission (Administrator) 
16. system_config 
Mengkonfigurasi 
parameter 
sistem (Administrator) 
17. audit_view 
Melihat log 
audit (Administrator) 
 
Implementasi hak akses pengguna berdasarkan mekanisme 
RBAC juga ditunjukkan pada Gambar 4.13. Redaktur memperoleh 
akses terhadap menu Articles, Categories, Tags, dan Users disertai 
Redaktur Queue untuk mengelola proses publikasi artikel. Hak akses 
tersebut berbeda dengan Editor yang tidak memperoleh akses ke menu 
Users dan difokuskan pada proses review dan persetujuan artikel. Role 
Penulis memperoleh hak akses menu lebih terbatas yaitu Articles dan 
Tags untuk mendukung aktivitas penulisan dan revisi artikel. Penerapan 



<!-- PAGE 78 -->


[PLACEHOLDER GAMBAR: Halaman 78 berisi 1 gambar/diagram]

62 
 
 
 
RBAC tidak hanya membatasi akses menu, tetapi juga tindakan yang 
dapat dijalankan pada setiap tahapan workflow editorial. Kewenangan 
Penulis direalisasikan melalui fitur penyusunan artikel yang ditunjukkan 
pada Gambar 4.4. Kewenangan Editor direalisasikan melalui fitur 
Request Revisions pada proses review artikel sebagaimana ditunjukkan 
pada Gambar 4.8. Kewenangan Administrator sebagai Redaktur 
direalisasikan melalui fitur publikasi dan pengarsipan artikel yang 
ditunjukkan pada Gambar 4.12. Hasil implementasi menunjukkan 
bahwa pembatasan akses telah diterapkan pada tingkat menu, 
dashboard, dan aksi sistem sesuai rancangan RBAC yang disusun pada 
tahap perancangan 
Gambar 4.13 Dashboard Admin 
4.1.3. Implementasi Arsitektur Sistem 
Implementasi mencakup struktur basis data, pola Model View 
Controller (MVC), serta integrasi antarkomponen sistem yang mendukung 
proses workflow editorial dan penerapan RBAC. Seluruh komponen 
dibangun menggunakan Laravel 12 dan MySQL sehingga fungsi 
pengelolaan artikel, manajemen pengguna, dan pengendalian akses dapat 
berjalan secara terintegrasi. 
 
 



<!-- PAGE 79 -->

63 
 
 
 
1. Implementasi struktur database 
Implementasi basis data dilakukan berdasarkan Entity 
Relationship Diagram (ERD) yang telah dirancang pada Bab III. 
Struktur basis data dibangun untuk mendukung pengelolaan artikel, 
pengguna, peran, permission, kategori, tag, serta pencatatan aktivitas 
sistem. Relasi antarentitas direalisasikan menggunakan foreign key 
sehingga integritas data dapat dipertahankan selama proses operasional 
berlangsung. Hasil implementasi struktur basis data ditunjukkan pada 
Tabel 4.3. 
Nama 
Tabel 
Deskripsi 
Kolom 
Utama 
Relasi 
users 
Menyimpan 
kredensial dan data 
autentikasi pengguna 
sistem 
id, name, 
email, 
password, 
created_at 
articles (1:N), 
audit_logs (1:N),  
role (N:M melalui 
user_role) 
roles 
Data induk peran 
(role) 
yang 
mendefinisikan 
tingkat 
akses 
pengguna  
id, name, 
slug, 
created_at 
 
 
 
users (N:M), 
permissions (N:M) 
 
Implementasi relasi antarentitas dilakukan sesuai dengan 
model konseptual yang telah dirancang pada ERD. Entitas users 
terhubung dengan articles melalui relasi kepemilikan artikel, sedangkan 
mekanisme RBAC direalisasikan melalui hubungan antara entitas users, 
roles, dan permissions. Struktur relasi tersebut memungkinkan proses 
pengelolaan artikel dan pengendalian akses berjalan secara konsisten 
sesuai kebutuhan sistem. Hasil implementasi ERD basis data 
ditunjukkan pada Gambar 4.14. 



<!-- PAGE 80 -->


[PLACEHOLDER GAMBAR: Halaman 80 berisi 2 gambar/diagram]

64 
 
 
 
Gambar 4.14 Relasi Database 
2. Implementasi struktur MVC 
Implementasi komponen Model dilakukan untuk mengelola 
interaksi antara aplikasi dan basis data. Setiap entitas utama seperti 
User, Article, Role, Permission, Category, dan Tag direpresentasikan 
dalam bentuk model yang mengatur proses penyimpanan, pengambilan, 
dan pengolahan data. Struktur model yang digunakan dalam sistem 
ditunjukkan pada Gambar 4.15. 
 
Gambar 4.15 Struktur folder Model 
Implementasi komponen Controller dilakukan untuk 
menangani logika bisnis dan proses yang terjadi pada setiap modul 
sistem. Controller bertugas menghubungkan data yang dikelola model 



<!-- PAGE 81 -->


[PLACEHOLDER GAMBAR: Halaman 81 berisi 2 gambar/diagram]

65 
 
 
 
dengan antarmuka yang digunakan pengguna sehingga setiap proses 
dapat berjalan sesuai alur yang telah dirancang. Struktur controller yang 
digunakan dalam sistem ditunjukkan pada Gambar 4.16. 
 
Gambar 4.16 Struktur folder Controller 
Implementasi komponen View dilakukan untuk menyajikan 
antarmuka yang digunakan oleh Administrator, Editor, dan Penulis. 
Antarmuka dibangun menggunakan Blade Template dan Filament 
sehingga proses pengelolaan artikel serta manajemen pengguna dapat 
dilakukan melalui halaman yang terintegrasi. Struktur komponen view 
yang digunakan dalam sistem ditunjukkan pada Gambar 4.17. 
 
Gambar 4.17 Struktur folder View 
3. Implementasi antarmuka  
Implementasi halaman login dilakukan sebagai gerbang 
autentikasi pengguna sebelum mengakses sistem. Halaman ini 
merealisasikan mekanisme autentikasi yang menghubungkan kredensial 



<!-- PAGE 82 -->


[PLACEHOLDER GAMBAR: Halaman 82 berisi 1 gambar/diagram]

66 
 
 
 
pengguna dengan data akun yang tersimpan pada basis data. Proses 
validasi identitas tersebut menjadi lapisan awal pengamanan sistem 
sebelum pengguna memperoleh akses terhadap fitur yang tersedia sesuai 
perannya. Hasil implementasi halaman login ditunjukkan pada Gambar 
4.18. 
 
Gambar 4.18 Halaman Login 
Pengujian 
Pelaksanaan uji kelayakan sistem dieksekusi menggunakan 
pengujian otomatis berbasis framework Pest PHP. Fokus validasi 
membedah fungsionalitas stabilitas Article Workflow Machine dan kekuatan 
pertahanan autentikasi Custom Role-Based Access Control (RBAC). 
Berdasarkan log hasil eksekusi pengujian, sistem telah melewati 20 skenario 
pengujian terstruktur yang mencakup Unit Testing pada Tabel 4.2, Feature 
Testing pada Tabel 4.3, dan Black-Box Testing yang tertuang dalam Tabel 
4.4 dengan predikat keberhasilan 100% berhasil. 
 



<!-- PAGE 83 -->

 
67 
 
Tabel 4.2 Hasil pengujian unit testing 
Kode Uji 
Fungs yang Diuji 
Skenario Evaluasi Input 
Hasil Analisis 
Status 
UT-USR-001 
User::isAdmin() 
Pemanggilan 
fungsi 
dari 
representasi akun Administrator. 
Parameter 
logika 
mengembalikan nilai true. 
Berhasil 
UT-USR-003 
User::hasPermission() 
Simulasi Administrator menguji 
kapabilitas ARTICLE_PUBLISH 
Mengembalikan nilai otorisasi 
Omnipresent privilege sah (true). 
Berhasil 
UT-USR-004 
User::hasPermission() 
Simulasi 
Penulis 
menguji 
kapabilitas 
Administrator 
ARTICLE_PUBLISH. 
Memblokir 
upaya 
privilege 
escalation 
secara 
eksplisit 
(false). 
Berhasil 
UT-POL-002 
ArticlePolicy::view() 
Subjek 
Penulis 
A 
memaksa 
meninjau Naskah milik Penulis B. 
Sistem melarang dan menjaga 
integritas hak privasi tulisan 
(false). 
Berhasil 
UT-POL-007 
ArticlePolicy::submit() 
Subjek Editor menekan aksi Submit 
paksa di draf Penulis. 
Otoritas hak cipta menolak 
perampasan komando tahapan 1 
(false). 
Berhasil 
UT-MOD-002 Article::scopePublished() Eksekusi kueri agregat database di 
rute umum (publik). 
 
Query 
Builder 
membuang 
seluruh relasi yang berstatus 
Draft. 
Berhasil 
UT-AUD-001 AuditLog::create() 
Simulasi transisi state oleh Editor. 
Log tercatat dengan article_id, 
user_id, action, dan timestamp. 
Berhasil 
UT-NOT-001 Notification::send() 
Trigger 
notifikasi 
saat 
status 
berubah. 
Notifikasi 
terkirim 
ke 
user 
terkait. 
Berhasil 



<!-- PAGE 84 -->

68 
 
 
 
Tabel 4.3 Hasil pengujian integrasi dan fitur 
Kode Uji 
Rute Uji & Tindakan 
Aktor 
Ekspektasi Transisi Modul 
Status 
FT-RBAC-001 GET 
/admin/users 
(Akses 
Manajemen Sistem) 
Penulis 
Akses ditolak oleh middleware dengan respons 
HTTP 403 Forbidden 
Berhasil 
FT-RBAC-004 DELETE 
/admin/users/2 
(Penghapusan User) 
Administrator Sistem berhasil memproses aksi administratif 
dan data pengguna terhapus dari sistem 
Berhasil 
FT-ART-003 
PATCH Workflow (Draft → 
Submitted) 
Penulis 
Sistem mengubah status workflow menjadi 
submitted setelah artikel diajukan oleh Penulis 
Berhasil 
FT-ART-005 
PATCH Workflow (Review → 
Revision) 
Editor 
Penolakan 
naskah; 
Catatan 
dimasukkan, 
workflow_status beralih revision_requested. 
Berhasil 
FT-ART-009 
PATCH Workflow (Final 
Review → Published) 
Admnistrator 
Publikasi akhir; workflow_status tervalidasi 
published, penanda waktu tersimpan. 
Berhasil 
FT-ART-011 
PATCH Workflow (Bypass 
Draft → Published) 
Penulis 
Upaya bypass otorisasi melalui HTTP langsung 
berhasil diblokir oleh AuthorizationException 
Berhasil 
FT-NOT-001 
POST /articles/{id}/notify 
Editor 
Editor memberikan notifikasi revisi; sistem 
mengirim trigger notifikasi ke Penulis. 
Berhasil 
FT-AUD-001 
GET /admin/audit-logs 
Administrator Administrator mengakses riwayat workflow 
melalui log audit 
Berhasil 
 



<!-- PAGE 85 -->

69 
 
 
 
Tabel 4.4 Hasil pengujian Blackbox  
Kode Uji 
Skenario Pengujian 
Ekspektasi Respon Antarmuka 
Status 
BB-RBAC-001 
Pengunjung (Guest) tanpa identitas 
mengetik rute internal CMS (/admin). 
Terlempar kembali (Redirect otomatis) 
ke halaman pengisian /admin/login. 
Berhasil 
BB-RBAC-002 
Pengguna 
Penulis 
sengaja 
memanipulasi parameter antarmuka 
ke User Management. 
Menu tidak ditampilkan dan akses tidak 
sah ditolak dengan respons 403 
Berhasil 
BB-ART-001 
Penulis lalai / mengosongkan teks 
judul artikel sewaktu menekan 
Simpan. 
Pengiriman 
form 
ditolak, 
layar 
menerbitkan 
peringatan 
Validation 
Error: Title is required. 
Berhasil 
BB-ART-004 
Editor menolak (Reject/Revision) 
suatu tulisan tanpa menyisipkan 
catatan alasan. 
Interupsi 
akuntabilitas; 
Validation 
Error: 
Revision 
notes 
required 
mengunci operasi form 
Berhasil 
BB-USR-001 
Administratif tertinggi menekan 
tombol Hapus Akun (Delete) di baris 
datanya sendiri. 
Sistem mencegah eksekusi perintah 
untuk 
menghindari 
penguncian 
permanen. 
Berhasil 
 
 



<!-- PAGE 86 -->

 
70 
 
 
Berdasarkan 
hasil 
pengujian 
yang 
telah 
dilakukan, 
restruktutirsasi CMS Portal Berita melalui penerapan workflow editorial dan 
mekanisme Custom Role-Based Access Control (RBAC) berhasil berjalan. 
Hasil pengujian menunjukkan bahwa sistem mampu mengendalikan alur 
kerja editorial serta menerapkan pembatasan akses secara konsisten pada 
setiap peran pengguna.  
1. Pengujian unit pada Tabel 4.2, menunjukkan bahwa mekanisme kontrol 
akses pada tingkat sistem, termasuk middleware, policy, dan validasi 
permission, berfungsi sesuai kebutuhan. Seluruh lapisan pengamanan 
mampu membatasi akses pengguna berdasarkan hak akses yang dimiliki 
tanpa menimbulkan konflik antarmodul. 
2. Pengujian fitur dan integrasi pada Tabel 4.3, membuktikan bahwa 
workflow editorial berjalan sesuai alur yang telah dirancang. Mekanisme 
workflow enforcement berhasil memastikan setiap artikel melewatu 
tahapan yang telah ditentukan, sehingga Penulis tidak dapat melewati 
proses 
review 
dan 
persetujuan 
yang 
menjadi 
kewenangan 
Editor/Supervisor maupun Admin/Redaktur. 
3. Pengujian black-box pada Tabel 4.4, menunjukkan bahwa sistem mamu 
merespons berbagai kondisi penggunaan dengan baik. Kesalahan input 
atau data yang tidak memenuhi validasi ditangani melalui pesan 
kesalahan yang informatif, sehingga proses tetap berjalan secara 
terkendali tanpa menyebabkan gangguan pada sistem maupun basis 
data.  
 
 



<!-- PAGE 87 -->

 
71 
 
BAB V  
PENUTUP 
Kesimpulan 
Berdasarkan hasil perancangan, implementasi, dan pengujian sistem, diperoleh 
kesimulan sebagai berikut: 
1. Desain antarmuka CMS Portal Berita Kabar Jogja berhasil dirancang 
menggunakan Figma dan direalisasikan ke dalam alikasi berbasis Laravel. 
Imlementasi antarmuka menunjukkan kesesuaian antara rancangan visual 
dengan fitur yang digunakan pada proses pengelolaan artikel, manajemen 
pengguna, dan workflow editorial. 
2. Sistem CMS Portal Berita Kabar Jogja behasil dibangun menggunakan 
framework Laravel dengan menerapkan metode Role-Based Access Control 
(RBAC). Penerapan RBAC menghasilkan pembatasan akses berdasarkan 
peran pengguna sehingga kewenangan Penulis, Editor, dan Administrator 
dapat dipisahkan sesuai tugas masing-masing. 
3. Fitur workflow editorial berhasil diterapkan untuk menghubungkan aktivitas 
Penulis, Editor, dan Admin dalam satu alur kerja terstruktur. Proses 
penulisan, pengajuan artikel, review, revisi, persetujuan, dan publikasi 
dapat dilakukan melalui mekanisme status yang terintegrasi pada sistem. 
4. Pengujian fungsional menunjukkan bahwa seluruh fitur utama sistem dapat 
berjalan sesuai kebutuhan yang telah dirancang. Fungsi pengelolaan artikel, 
manajemen pengguna, workflow editorial, serta pembatasan hak akses 
menghasilkan keluaran yang sesuai dengan skenario pengujian yang 
ditetapkan. 
Saran 
Berdasarkan batasan masalah yang telah diuraikan pada Bab I, analisis 
permasalahan pada Bab III, serta hasil penelitian yang diperoleh, maka diajukan 
saran pengembangan berupa peningkatan adaptivitas antarmuka sistem terhadap 
perangkat seluler. Pengembangan ini diharapkan dapat mendukung fleksibilitas 
pengelolaan artikel bagi pengguna yang bekerja di luar lingkungan desktop. 



<!-- PAGE 88 -->

 
72 
 
BAB VI REFERENSI 
[1] 
RBTV, “Kabar Jogja.” Accessed: Mar. 09, 2026. [Online]. Available: 
https://kabarjogja.rbtvjogja.tv/ 
[2] 
A. S. M. Romli, Jurnalistik Online: Panduan Mengelola Media Online, 
Edisi kedu. Bandung: Nuansa Cendekia, 2018. [Online]. Available: 
https://play.google.com/store/books/details?id=Df7_DwAAQBAJ 
[3] 
A. F. K. Sibero, Web Programming Power Pack, Cetakan I. Yogyakarta: 
MediaKom, 2013. [Online]. Available: 
https://www.goodreads.com/book/show/26156180-web-programming-
power-pack 
[4] 
D. Kusumadewi and F. Darmawan, “Strategi Media Berita Online dalam 
Menjaga Akurasi Pemberitaan,” Bandung Conf. Ser. Journal., vol. 5, no. 2, 
pp. 85–94, 2025, doi: doi.org/10.29313/bcsj.v5i2.21318. 
[5] 
Munifah, Pengendalian Internal Sistem Informasi. Semarang: Yayasan 
Prima Agus Teknik, 2023. 
[6] 
Asrianda, Pengaturan Kontrol Akses bagi Pendataan Data, Cetakan Pe. 
Lhokseumawe: Unimal Press, Universitas Malikussaleh, 2016. 
[7] 
C. G. B. Permana, S. S. F. Hassan, and H. F. N. Kusnadi, “Bagaimana 
Penerapan CMS Platform Content Management dalam Penulisan Berita di 
Tribun New Solo,” RELASI J. Penelit. Komun., vol. 04, no. 04, pp. 49–55, 
2024. 
[8] 
N. Y. Arifin, G. P. Suri, T. B. Atmojo, Indra, M. N. Riswandha, and S. 
Agustini, “Implementing Fast Content Management to Accelerate Editorial 
Workflows in a Digital Newsroom,” Sink. J. dan Penelit. Tek. Informat, 
vol. 10, no. 1, pp. 792–800, 2026, doi: 10.33395/sinkron.v10i1.15911. 
[9] 
V. No, J. Hal, T. Mary, and N. Febriyani, “Peningkatan Keamanan Sistem 
Informasi Berbasis Laravel 12 dengan Rate Limiting dan Role-Based 
Access Control ( RBAC ),” vol. 7, no. 3, pp. 473–481, 2025. 
[10] M. Firmansyah, Mustika, and Pujianto, “Implementasi Role-Based Access 
Control pada Sistem Informasi Layanan Administrasi,” JMIK (JURNAL 
Mhs. ILMU KOMPUTER), vol. 6, no. 2, pp. 113–122, 2025. 
[11] I. K. Phan, “The Implementation of Role Based Access Control in a Cloud-
Based Supply Chain Management System Penerapan Role Based Access 
Control dalam Sistem Supply Chain Management Berbasis Cloud,” vol. 3, 
no. October, pp. 339–348, 2023. 
[12] A. K. Nasich, S. A. Wicaksono, and M. C. Saputra, “Implementasi Role 
Based Access Control (RBAC) dalam Sistem Informasi Manajemen 
Pelanggan dan Pembayaran Air Berbasis Web (studi pada PT Tirta Wangi 
Sejahtera),” J. Pengemb. Teknol. Inf. dan Ilmu Komput., vol. 9, pp. 1–9, 
2025. 



<!-- PAGE 89 -->

 
 
73 
 
[13] S. M. Amin, Jurnalistik; Teori dan Praktik. Yogyakarta: Biti Djaya, 2018. 
[14] D. Barker, Web Content Management: Systems, Features, and Best 
Practices, Edisi 1. Sebastopol, California, USA: O’Reilly Media, 2016. 
[Online]. Available: https://archive.org/details/webcontentmanage0000bark 
[15] T. Schäl, Workflow Management Systems for Process Organisations, First 
Edit. Berlin; New York: Springer-Verlag, 1998. doi: 10.1007/978-3-642-
72024-1. 
[16] D. F. Ferraiolo, D. R. Kuhn, and R. Chandramouli, Role-Based Access 
Control Second Edition, 2nd ed. Boston, Massachusetts: Artech House, 
2007. 
[17] M. Fowler, Domain-Specific Languages, Edisi 1. Upper Saddle River, New 
Jersey, USA: Addison-Wesley Professional, 2011. 
[18] Pest PHP Team, “Pest Documentation,” Pest PHP Official Documentation. 
Accessed: Apr. 01, 2026. [Online]. Available: https://pestphp.com/docs 
[19] S. R. Wicaksono, Pengujian Perangkat Lunak, Edisi 1. Malang, Jawa 
Timur, Indonesia: CV. Bintang Perkasa, 2023. [Online]. Available: CV. 
Seribu Bintang 
[20] A. S. Rosa and M. Salahuddin, Rekayasa Perangkat Lunak (Terstruktur 
dan Berorientasi Objek), Edisi Revi. Bandung: Informatika Bandung, 2018. 
 
 
 



<!-- PAGE 90 -->

 
 
74 
 
BAB VII LAMPIRAN 
 
 
 
