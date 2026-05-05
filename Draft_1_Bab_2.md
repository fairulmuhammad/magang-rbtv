# BAB II: TINJAUAN PUSTAKA

## Literature Review
Beberapa penelitian terdahulu yang relevan dengan penelitian ini antara lain:
* **Permana et al. (2024)**: Menelaah penerapan platform CMS di Tribun News Solo yang menunjukkan bahwa CMS terintegrasi meningkatkan efisiensi operasional redaksi dan fitur pemantauan *workflow* mendukung kualitas berita [cite: 42, 44].
* **Mary dan Febriyani (2025)**: Membahas peningkatan keamanan sistem informasi berita berbasis Laravel 12 dengan RBAC, menunjukkan bahwa otorisasi berbasis peran meminimalkan risiko akses tidak sah [cite: 45, 47].
* **Firmansyah et al. (2025)**: Mengembangkan sistem administrasi berbasis web dengan RBAC menggunakan Laravel, menyimpulkan bahwa RBAC efektif membatasi hak akses sesuai peran fungsional [cite: 48, 50].
* **Yuricha dan Phan (2023)**: Menerapkan RBAC pada manajemen rantai pasok dengan Laravel dan library Spatie, membuktikan bahwa pembatasan modul relevan meningkatkan keamanan data [cite: 51, 53].
* **Nasich et al. (2025)**: Berfokus pada model RBAC granular dengan pendekatan *Scenario-Driven Role Engineering* (SDRE), yang mampu mereduksi total *permissions* hingga 43,06% [cite: 54, 55, 56].

Terdapat celah penelitian pada integrasi antara *workflow* CMS dan mekanisme RBAC, di mana penelitian sebelumnya belum menghubungkan pengaturan hak akses dengan tahapan proses kerja secara dinamis [cite: 63, 64]. Oleh karena itu, penelitian ini berfokus pada restrukturisasi CMS Kabar Jogja dengan mengintegrasikan RBAC ke dalam *workflow* redaksi [cite: 65].

## Landasan Teori

### Sistem Informasi
Sistem informasi merupakan kesatuan komponen yang saling berhubungan (perangkat keras, lunak, manusia, prosedur, basis data, jaringan) untuk mengolah data menjadi informasi yang bermanfaat bagi pengambilan keputusan (Purnawati et al., 2024) [cite: 69, 70].

### Content Management System (CMS)
CMS dirancang untuk mempermudah pengguna mengelola konten digital (membuat, mengedit, mempublikasi) secara efisien tanpa memerlukan keahlian teknis mendalam [cite: 72, 73]. Dalam penelitian ini, CMS berperan mendukung alur kerja redaksi (Ramadhani, 2021) [cite: 74].

### Portal Berita
Portal berita adalah pintu gerbang berbasis web yang digunakan untuk mengakses, mengelola, dan mendistribusikan informasi aktual kepada masyarakat secara cepat dan luas [cite: 77, 78].

### Framework Laravel 12
Laravel 12 adalah kerangka kerja PHP modern dengan arsitektur *Model-View-Controller* (MVC) [cite: 79, 80]. Penelitian ini juga menggunakan Laravel Octane dan runtime Franken PHP untuk menjamin stabilitas dan kecepatan akses [cite: 81, 82].

### Implementasi Custom RBAC
*Role-Based Access Control* (RBAC) memberikan hak akses melalui peran tertentu (user, role, permission, session) [cite: 84, 86]. Penelitian ini menerapkan *Custom RBAC* menggunakan fitur inti Laravel:
* **Middleware Khusus**: Validasi peran pada tingkat route [cite: 88].
* **Laravel Policies**: Menentukan hak akses pada tingkat model (misal: siapa yang boleh mengubah artikel) [cite: 89].
* **Laravel Gates**: Otorisasi tindakan spesifik yang bersifat umum (misal: izin publikasi) [cite: 90].

Mekanisme ini menjamin prinsip *Separation of Duty* (SoD) untuk mencegah penyalahgunaan wewenang [cite: 91, 92].

### Unified Modeling Language (UML)
UML adalah standar pemodelan sistem yang terdiri dari diagram struktur (seperti *class diagram*) dan diagram perilaku (seperti *use case* dan *activity diagram*) untuk mendokumentasikan kebutuhan dan merancang sistem secara sistematis [cite: 93, 95, 96, 98].

### Black Box Testing
Metode pengujian fungsional yang berfokus pada kesesuaian input dan output tanpa mengetahui struktur internal sistem [cite: 100]. Teknik yang digunakan meliputi *Equivalence Partitioning*, *Boundary Value Analysis*, dan lainnya untuk menjamin kualitas perangkat lunak [cite: 102, 104].

### Pest Testing
Pest PHP adalah framework pengujian berbasis PHP dengan sintaks yang lebih sederhana dan ekspresif untuk meningkatkan efisiensi proses testing aplikasi [cite: 107].
