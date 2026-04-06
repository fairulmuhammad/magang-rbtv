# BAB I PENDAHULUAN
## Restrukturisasi CMS Portal Berita Kabar Jogja dengan Role-Based Access Control (RBAC)

### 1.1 Latar Belakang
Perkembangan media digital mendorong organisasi berita untuk menerbitkan informasi secara cepat, konsisten, dan akurat. Dalam konteks ini, Content Management System (CMS) berperan sebagai pusat pengelolaan artikel, alur editorial, dan distribusi konten. Namun, tuntutan kecepatan publikasi sering kali berhadapan dengan kebutuhan kontrol internal yang ketat, terutama terkait siapa yang berhak membuat, meninjau, menyetujui, dan memublikasikan berita.

Pada kondisi awal portal berita Kabar Jogja, pengendalian akses masih berorientasi role sederhana dan belum sepenuhnya granular. Pola tersebut berisiko menimbulkan ketidaksesuaian kewenangan, inkonsistensi proses editorial, serta lemahnya akuntabilitas aktivitas pengguna. Di sisi lain, kebutuhan operasional redaksi menuntut adanya alur kerja bertahap yang terstruktur, mulai dari draft, review, approval, hingga publish, dengan aturan transisi yang jelas untuk setiap peran.

Selain aspek otorisasi, kebutuhan audit trail juga menjadi faktor penting. Aktivitas kritis seperti perubahan status artikel, persetujuan publikasi, dan perubahan hak akses pengguna harus dapat ditelusuri secara objektif. Tanpa mekanisme pencatatan yang baik, proses evaluasi operasional dan pembuktian keamanan sistem menjadi lemah.

Berdasarkan permasalahan tersebut, penelitian ini difokuskan pada restrukturisasi CMS portal berita Kabar Jogja dengan pendekatan Role-Based Access Control (RBAC) yang lebih formal, granular, dan teruji. Restrukturisasi dilakukan pada level data, logika otorisasi, workflow editorial, serta pengujian, sehingga sistem tidak hanya berfungsi secara fungsional, tetapi juga memiliki kontrol akses yang konsisten dan dapat dibuktikan.

### 1.2 Rumusan Masalah
Berdasarkan latar belakang di atas, rumusan masalah pada penelitian ini adalah sebagai berikut:
1. Bagaimana merestrukturisasi arsitektur CMS portal berita Kabar Jogja agar pengelolaan hak akses berubah dari model role sederhana menjadi model RBAC berbasis role-permission yang lebih granular?
2. Bagaimana menerapkan dan menegakkan workflow editorial bertahap pada CMS sehingga setiap transisi status artikel tervalidasi oleh peran yang berwenang?
3. Bagaimana membangun mekanisme audit trail dan pengujian yang dapat membuktikan bahwa kontrol akses RBAC berjalan konsisten pada operasi-operasi kritis sistem?

### 1.3 Batasan Masalah
Penelitian ini dibatasi pada restrukturisasi modul internal CMS portal berita Kabar Jogja yang berkaitan langsung dengan manajemen artikel, manajemen pengguna, serta pengaturan role dan permission. Fokus utama implementasi adalah perubahan model kontrol akses dari role tunggal menuju RBAC berbasis role-permission, tanpa membahas pengembangan fitur eksternal di luar kebutuhan inti otorisasi sistem.

Ruang lingkup teknis penelitian dibatasi pada penerapan workflow editorial artikel dalam tahapan status yang terdefinisi, yaitu draft, submitted, reviewed, revisions, approved, published, dan archived. Penelitian tidak membahas rekayasa ulang seluruh proses bisnis redaksi di luar alur ini, serta tidak mencakup optimasi organisasi non-teknis seperti kebijakan SDM atau manajemen konten tingkat perusahaan.

Pembuktian hasil penelitian dibatasi pada pengujian fungsional dan pengujian kontrol akses terhadap skenario positif-negatif per peran, termasuk pencatatan aktivitas kritis pada audit log. Penelitian ini tidak membahas pengujian beban skala besar, audit keamanan eksternal, maupun integrasi keamanan lanjutan seperti zero-trust penuh atau tata kelola kepatuhan tingkat enterprise.

### 1.4 Tujuan Penelitian
Tujuan penelitian ini disusun agar selaras dengan tahapan metode, analisis sistem, implementasi, dan penarikan kesimpulan, yaitu:
1. Merancang dan mengimplementasikan restrukturisasi CMS portal berita Kabar Jogja menuju arsitektur RBAC berbasis role-permission yang terstruktur dan terukur.
2. Merancang dan mengimplementasikan workflow editorial bertahap beserta aturan transisi status artikel berbasis kewenangan peran pengguna.
3. Membangun mekanisme audit trail untuk mencatat aktivitas kritis sistem sebagai dasar akuntabilitas operasional.
4. Melakukan pengujian kontrol akses dan workflow untuk memverifikasi bahwa mekanisme RBAC berjalan konsisten sesuai kebijakan yang dirancang.
5. Menghasilkan bukti teknis before-after restrukturisasi sebagai landasan analisis hasil, kesimpulan, dan intisari/abstrak penelitian.

### 1.5 Manfaat Penelitian
Manfaat penelitian ini dibagi menjadi manfaat teoritis dan manfaat praktis.

Secara teoritis, penelitian ini memberikan kontribusi pada penerapan konsep RBAC dalam domain CMS portal berita, khususnya pada integrasi antara model role-permission, validasi transisi workflow editorial, dan audit trail. Hasil penelitian dapat menjadi referensi untuk kajian rekayasa perangkat lunak yang menekankan konsistensi otorisasi backend, keterukuran kontrol akses, dan pembuktian implementasi melalui pengujian.

Secara praktis bagi objek penelitian, restrukturisasi ini meningkatkan keamanan dan tata kelola CMS portal berita Kabar Jogja melalui pembatasan hak akses yang lebih presisi, alur editorial yang lebih disiplin, serta pencatatan aktivitas kritis yang dapat diaudit. Bagi peneliti selanjutnya, penelitian ini menyediakan baseline implementasi dan artefak evaluasi yang dapat dikembangkan lebih lanjut, misalnya pada aspek analitik keamanan, otomasi kepatuhan akses, atau perluasan model otorisasi ke modul lain.
