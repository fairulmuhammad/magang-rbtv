# BAB II: TINJAUAN PUSTAKA

## Literature Review
Beberapa penelitian terdahulu yang relevan dengan penelitian ini antara lain:
* **Permana et al. (2024)**: Menelaah penerapan platform CMS di Tribun News Solo yang menunjukkan bahwa CMS terintegrasi meningkatkan efisiensi operasional redaksi dan fitur pemantauan *workflow* mendukung kualitas berita [cite: 42, 44].
* **Mary dan Febriyani (2025)**: Membahas peningkatan keamanan sistem informasi berita berbasis Laravel 12 dengan RBAC, menunjukkan bahwa otorisasi berbasis peran meminimalkan risiko akses tidak sah [cite: 45, 47].
* **Firmansyah et al. (2025)**: Mengembangkan sistem administrasi berbasis web dengan RBAC menggunakan Laravel, menyimpulkan bahwa RBAC efektif membatasi hak akses sesuai peran fungsional [cite: 48, 50].
* **Yuricha dan Phan (2023)**: Menerapkan RBAC pada manajemen rantai pasok dengan Laravel dan library Spatie, membuktikan bahwa pembatasan modul relevan meningkatkan keamanan data [cite: 51, 53].
* **Nasich et al. (2025)**: Berfokus pada model RBAC granular dengan pendekatan *Scenario-Driven Role Engineering* (SDRE), yang mampu mereduksi total *permissions* hingga 43,06% [cite: 54, 55, 56].

Terdapat celah penelitian pada integrasi antara *workflow* CMS dan mekanisme RBAC, di mana penelitian sebelumnya belum menghubungkan pengaturan hak akses dengan tahapan proses kerja secara dinamis [cite: 63, 64]. Lebih khusus lagi, belum ada penelitian yang mengintegrasikan model *State Machine* sebagai fondasi teoretis alur kerja editorial dengan mekanisme RBAC dalam satu sistem CMS portal berita. Oleh karena itu, penelitian ini berfokus pada restrukturisasi CMS Kabar Jogja dengan mengintegrasikan *Custom RBAC* dan *State Machine Workflow* dalam satu sistem untuk mengendalikan alur kerja redaksional secara otomatis dan mencegah publikasi tanpa verifikasi [cite: 65].

## Landasan Teori

### Sistem Informasi
Sistem informasi merupakan kesatuan komponen yang saling berhubungan (perangkat keras, lunak, manusia, prosedur, basis data, jaringan) untuk mengolah data menjadi informasi yang bermanfaat bagi pengambilan keputusan (Purnawati et al., 2024) [cite: 69, 70]. Dalam konteks penelitian ini, sistem informasi berperan sebagai kerangka konseptual yang mendasari pengembangan CMS Kabar Jogja sebagai sistem pengelolaan konten berita yang terintegrasi.

### Content Management System (CMS)
CMS dirancang untuk mempermudah pengguna mengelola konten digital (membuat, mengedit, mempublikasi) secara efisien tanpa memerlukan keahlian teknis mendalam [cite: 72, 73]. Dalam penelitian ini, CMS berperan mendukung alur kerja redaksi (Ramadhani, 2021) [cite: 74].

### Portal Berita
Portal berita adalah pintu gerbang berbasis web yang digunakan untuk mengakses, mengelola, dan mendistribusikan informasi aktual kepada masyarakat secara cepat dan luas [cite: 77, 78].

### Framework Laravel 12
Laravel 12 adalah kerangka kerja PHP modern dengan arsitektur *Model-View-Controller* (MVC) [cite: 79, 80]. Penelitian ini juga menggunakan Laravel Octane dan runtime FrankenPHP untuk menjamin stabilitas dan kecepatan akses [cite: 81, 82].

### Implementasi Custom RBAC
*Role-Based Access Control* (RBAC) memberikan hak akses melalui peran tertentu (user, role, permission, session) [cite: 84, 86]. Penelitian ini menerapkan *Custom RBAC* menggunakan fitur inti Laravel:
* **Middleware Khusus**: Validasi peran pada tingkat route [cite: 88].
* **Laravel Policies**: Menentukan hak akses pada tingkat model (misal: siapa yang boleh mengubah artikel) [cite: 89].
* **Laravel Gates**: Otorisasi tindakan spesifik yang bersifat umum (misal: izin publikasi) [cite: 90].

Mekanisme ini menjamin prinsip *Separation of Duty* (SoD) untuk mencegah penyalahgunaan wewenang [cite: 91, 92].

#### Separation of Duty (SoD)
*Separation of Duty* (SoD) merupakan prinsip fundamental dalam keamanan sistem informasi yang mencegah terjadinya *fraud* dan kesalahan dengan mensyaratkan bahwa minimal dua orang atau lebih diperlukan untuk menyelesaikan suatu tugas sensitif (Li, Tripunitara, & Bizri, 2007; Sandhu et al., 1996) [cite: NEW-2, NEW-3]. Dalam model RBAC, SoD diimplementasikan melalui *Statically Mutually Exclusive Roles* (SMER) constraints yang membatasi keanggotaan user dalam role-role yang saling eksklusif.

Ferraiolo et al. (2001) dalam standar NIST RBAC menjelaskan bahwa SoD dapat diterapkan dalam dua bentuk:
1. **Static SoD (SSoD)**: User tidak diperbolehkan menjadi anggota dari role-role yang saling eksklusif secara bersamaan.
2. **Dynamic SoD (DSoD)**: User boleh menjadi anggota role eksklusif, namun tidak dapat mengaktifkannya secara simultan dalam satu sesi.

Pada penelitian ini, prinsip SoD diterapkan secara statis melalui pemisahan permission antara Penulis, Editor, dan Administrator. Penulis hanya memiliki permission `ARTICLE_CREATE` dan `ARTICLE_SUBMIT`; Editor memiliki `ARTICLE_REVIEW`, `ARTICLE_APPROVE`, dan `ARTICLE_REJECT`; sedangkan Administrator memiliki `ARTICLE_PUBLISH`, `USER_MANAGE`, dan `ROLE_MANAGE`. Pemisahan ini memastikan bahwa tidak ada satu user pun yang dapat menyelesaikan seluruh siklus editorial secara sendirian, sehingga mencegah publikasi artikel tanpa verifikasi.

### State Machine (Finite State Machine)
*State Machine* atau Mesin Keadaan Finite adalah model komputasi matematis yang digunakan untuk merepresentasikan perilaku sistem yang dapat berada dalam salah satu dari sejumlah keadaan (*state*) pada suatu waktu tertentu. Model ini terdiri dari kumpulan *state*, transisi antar-*state*, *event* yang memicu transisi, serta aksi yang dijalankan saat transisi terjadi (Harel, 1987; Sipser, 1997) [cite: NEW-4, NEW-5].

Dalam konteks pengembangan perangkat lunak, *State Machine* sering digunakan untuk memodelkan alur kerja (*workflow*) yang memiliki tahapan-tahapan terstruktur. Fowler (2010) menjelaskan bahwa pendekatan *State Machine* memungkinkan sistem untuk mengontrol perubahan status objek secara ketat, di mana setiap perubahan *state* hanya dapat terjadi melalui transisi yang telah didefinisikan sebelumnya [cite: NEW-6].

Pada penelitian ini, konsep *State Machine* diadopsi untuk memodelkan alur kerja editorial berita di CMS Kabar Jogja. Setiap artikel berita memiliki *lifecycle state* yang terdefinisi dengan jelas: **Draft → Submitted → Under Review → Approved → Published**. Transisi antar-*state* dikontrol secara ketat berdasarkan peran pengguna yang melakukan aksi, sehingga mencegah Penulis untuk langsung mempublikasikan artikel tanpa melalui tahapan verifikasi oleh Editor dan persetujuan Administrator.

Keuntungan penggunaan *State Machine* dalam *workflow* editorial meliputi:
1. **Kontrol Alur Kerja yang Ketat**: Setiap perubahan status harus melalui transisi yang valid dan tidak dapat dilakukan secara sembarangan.
2. **Audit Trail yang Jelas**: Setiap transisi *state* tercatat dengan *timestamp* dan aktor yang melakukan aksi, sehingga menciptakan jejak audit yang dapat diverifikasi.
3. **Pemisahan Tugas (SoD)**: *State transition* dikaitkan dengan *permission* spesifik per role, sehingga memperkuat penerapan prinsip *Separation of Duty*.
4. **Prediktabilitas**: Perilaku sistem dapat diprediksi berdasarkan *state* saat ini, sehingga memudahkan pengujian dan validasi alur kerja.

### Unified Modeling Language (UML)
UML adalah standar pemodelan sistem yang terdiri dari diagram struktur (seperti *class diagram*) dan diagram perilaku (seperti *use case* dan *activity diagram*) untuk mendokumentasikan kebutuhan dan merancang sistem secara sistematis [cite: 93, 95, 96, 98].

### Black Box Testing
Metode pengujian fungsional yang berfokus pada kesesuaian input dan output tanpa mengetahui struktur internal sistem [cite: 100]. Teknik yang digunakan meliputi *Equivalence Partitioning*, *Boundary Value Analysis*, dan lainnya untuk menjamin kualitas perangkat lunak [cite: 102, 104].

### Pest Testing
Pest PHP adalah framework pengujian berbasis PHP dengan sintaks yang lebih sederhana dan ekspresif untuk meningkatkan efisiensi proses testing aplikasi [cite: 107].
