# Chapter 1 — Introduction

1.0 Executive consideration (concise)

- **Problem statement (short):** Current CMS allows authors to publish without enforced editorial workflow.
- **Goal (short):** Restructure the CMS to enforce editorial workflow using Role-Based Access Control (RBAC) in Laravel.
- **Scope (short):** Backend/admin side only; focus on RBAC, workflow enforcement, and functional testing.

---

## Latar Belakang

Kabar Jogja merupakan portal berita digital di bawah naungan PT Reksa Birama Media (RBTV) yang berfungsi sebagai sarana distribusi informasi kepada masyarakat [cite: 3]. Dalam operasionalnya, pengelolaan berita dilakukan secara berkelanjutan, mulai dari penulisan, penyuntingan, hingga publikasi konten [cite: 4]. Aktivitas tersebut menuntut adanya sistem yang mampu mendukung pengelolaan konten secara terstruktur agar proses redaksi dapat berjalan secara konsisten [cite: 5].

Untuk mendukung kebutuhan tersebut, Kabar Jogja memanfaatkan *Content Management System* (CMS) sebagai perangkat lunak untuk mengelola konten sekaligus mengatur alur kerja redaksional secara terintegrasi, mulai dari penulisan, penyuntingan, hingga publikasi tanpa perlu interaksi langsung dengan kode pemrograman (Hutahaean, 2022) [cite: 6]. Dalam praktiknya, alur kerja yang sistematis menjadi kunci untuk menjaga kualitas informasi melalui perencanaan liputan, pembagian tugas yang jelas antara penulis dan editor, serta pengawasan pada setiap tahapan produksi berita (Kusumadewi & Darmawan, 2025) [cite: 7]. Selain itu, konsistensi dalam penerapan alur kerja berperan penting dalam mencegah penyalahgunaan wewenang, termasuk melalui proses verifikasi guna memastikan keakuratan dan kelayakan informasi sebelum dipublikasikan (Yuliyani & Syahrinullah, 2025; Ningrum, dkk., 2024) [cite: 8].

Namun, berdasarkan hasil pengamatan dan wawancara, sistem CMS yang digunakan saat ini masih belum mampu mendukung pengendalian alur kerja secara optimal [cite: 9]. Role Penulis masih memiliki akses untuk mempublikasikan berita secara langsung tanpa melalui proses verifikasi oleh editor, sehingga tahapan kontrol redaksional dapat terlewati [cite: 10]. Kondisi tersebut menunjukkan bahwa sistem yang ada saat ini belum mampu mengakomodasi pengendalian alur kerja secara otomatis [cite: 11].

Permasalahan tersebut tidak dapat diselesaikan hanya melalui pendekatan administratif atau pengawasan personal, karena keterbatasannya dalam menjamin konsistensi penerapan pada aturan setiap proses redaksional [cite: 12]. Alternatif lain seperti pengetatan prosedur operasional melalui kebijakan internal atau pelatihan hanya bergantung pada kedisiplinan individu, sehingga berpotensi tidak berjalan secara konsisten [cite: 13]. Selain itu, penambahan fitur validasi seperti tahap notifikasi sebelum publikasi belum mampu mencegah pengguna melewati tahapan yang seharusnya karena tidak bersifat mengikat [cite: 14].

Oleh karena itu, diperlukan solusi yang mampu mengintegrasikan pengendalian alur kerja secara menyeluruh dan bersifat memaksa dalam sistem, yaitu melalui restrukturisasi CMS agar setiap tahapan redaksional menjadi aturan baku yang terintegrasi dan tidak dapat dilewati oleh pengguna [cite: 15]. Dalam perancangan solusi, diperlukan mekanisme pengaturan hak akses yang mampu membatasi tindakan pengguna sesuai dengan perannya [cite: 16]. Beberapa pendekatan yang umum digunakan antara lain *Discretionary Access Control* (DAC), *Mandatory Access Control* (MAC), serta *Attribute-Based Access Control* (ABAC) [cite: 17]. Namun, pendekatan tersebut cenderung kompleks dan kurang sesuai dengan kebutuhan organisasi media yang memiliki struktur peran relatif tetap [cite: 18].

Oleh karena itu, *Role-Based Access Control* (RBAC) dipilih karena mampu membatasi akses berdasarkan peran pengguna serta menciptakan pemisahan tugas yang jelas antara Administrator, Editor, dan Penulis [cite: 19]. Implementasi restrukturisasi CMS ini akan menggunakan framework Laravel yang memiliki ekosistem stabil serta dukungan fitur keamanan, seperti *middleware*, yang memudahkan penerapan kebijakan akses kontrol sistem (Samsudin & Alawiah, 2023) [cite: 21].

## Rumusan Masalah

Berdasarkan latar belakang tersebut, rumusan masalah dalam penelitian ini adalah bagaimana merancang dan membangun kembali CMS Portal Berita Kabar Jogja menggunakan framework Laravel dengan menerapkan metode *Role-Based Access Control* (RBAC) [cite: 23].

## Batasan Masalah

Guna menjaga fokus dan arah penelitian, maka ditetapkan beberapa batasan masalah dalam penelitian ini:
* **Objek Penelitian**: Fokus penelitian hanya pada sisi administrator (back-end) atau CMS portal berita Kabar Jogja, tidak membahas pengembangan sisi tampilan publik secara mendalam [cite: 26].
* **Teknologi**: Pengembangan sistem menggunakan framework Laravel sebagai landasan utama dan basis data MySQL, tanpa membandingkan atau mempertimbangkan penggunaan framework lain [cite: 27].
* **Hak Akses**: Mekanisme kontrol akses hanya menerapkan metode *Role-Based Access Control* (RBAC) dengan pembatasan pada tiga level peran, yaitu Administrator, Editor, dan Penulis [cite: 28].
* **Pengujian**: Pengujian sistem hanya dilakukan pada aspek fungsionalitas fitur menggunakan metode *Black Box Testing* untuk memastikan sistem berjalan sesuai rancangan, tanpa melakukan pengujian keamanan siber tingkat lanjut atau pengujian beban tinggi [cite: 29].

## Tujuan Penelitian

Adapun tujuan yang ingin dicapai dalam penelitian ini adalah sebagai berikut:
1.  Merancang desain antarmuka (UI/UX) CMS portal berita Kabar Jogja menggunakan alat bantu Figma [cite: 32].
2.  Membangun sistem CMS yang memiliki pembatasan hak akses berdasarkan peran pengguna menggunakan metode RBAC [cite: 33].
3.  Membuat fitur alur kerja berita yang menghubungkan peran Penulis, Editor, dan Administrator secara sistematis [cite: 34].
4.  Melakukan pengujian fungsional pada sistem [cite: 35].

## Manfaat Penelitian

Penelitian ini diharapkan dapat memberikan manfaat bagi Kabar Jogja dalam menyediakan pengaturan hak akses pengguna yang lebih terstruktur sesuai dengan peran dalam proses redaksional [cite: 37]. Selain itu, penelitian ini juga dapat membantu menghadirkan alur kerja pengelolaan konten yang lebih jelas melalui pembagian tahapan seperti pembuatan, penyuntingan, dan publikasi dalam satu sistem yang terintegrasi [cite: 38]. Dengan demikian, proses pengelolaan konten dalam CMS menjadi lebih terorganisir dan sesuai dengan kebutuhan operasional redaksi [cite: 39].
