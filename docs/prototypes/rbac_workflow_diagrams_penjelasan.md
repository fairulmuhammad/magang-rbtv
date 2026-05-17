# Uraian Diagram UML RBAC dan Workflow CMS

Dokumen ini menjelaskan tiga belas diagram pada berkas [rbac_workflow_diagrams.md](rbac_workflow_diagrams.md) untuk kebutuhan penulisan tugas akhir. Seluruh uraian disusun dalam bahasa Indonesia formal dan berfokus pada implementasi panel administrasi berbasis Filament pada sistem manajemen konten portal berita.

## 1. Use Case Diagram Panel Filament CMS

Diagram use case menunjukkan batas sistem utama, yaitu **Panel Filament CMS**, serta relasi antara aktor dan fungsi yang tersedia di dalamnya. Aktor yang terlibat terdiri atas **Penulis**, **Supervisor**, **Redaktur**, dan **Pembaca**.

Penulis berperan dalam pembuatan draf artikel, penyimpanan draf, pengubahan artikel milik sendiri, dan pengiriman artikel ke supervisor. Supervisor berwenang melakukan peninjauan, meminta revisi, menyetujui artikel, meneruskan artikel ke redaktur, serta mengelola beberapa aspek konten seperti kategori, tag, iklan, audit log, dan alur kerja. Redaktur memiliki kewenangan yang lebih luas, meliputi publikasi artikel, pengarsipan artikel, pengelolaan pengguna, penetapan peran pengguna, serta pengelolaan modul administratif lainnya.

Keberadaan **Portal Publik** ditampilkan hanya sebagai konteks eksternal agar pembaca memahami bahwa artikel yang telah melalui proses persetujuan di panel CMS akan tampil kepada pembaca umum pada sisi publik.

## 2. Activity Diagram Workflow Artikel

Diagram aktivitas workflow artikel menggambarkan siklus hidup artikel dari tahap awal hingga publikasi. Alur dimulai dari penulis yang menyusun draf artikel. Pada tahap ini, penulis dapat memilih untuk menyimpan artikel sebagai draf tanpa mengubah status workflow, atau mengirimkan artikel untuk ditinjau.

Setelah artikel dikirim, sistem menyimpan perubahan status melalui layanan `ArticleWorkflowService`. Supervisor kemudian menerima artikel pada antrian peninjauan dan memutuskan apakah artikel layak dilanjutkan ke tahap tinjau, perlu revisi, atau langsung disetujui. Jika supervisor meminta revisi, artikel dikembalikan kepada penulis beserta catatan revisi. Penulis kemudian memperbaiki isi artikel dan mengirim ulang artikel melalui jalur revisi.

Apabila supervisor menyetujui artikel, artikel diteruskan ke redaktur untuk peninjauan akhir. Redaktur melakukan keputusan akhir dan, bila sesuai, mempublikasikan artikel. Diagram ini juga menampilkan peran sistem sebagai pengelola basis data, penetap timestamp workflow, dan pencatat log audit.

## 3. Activity Diagram Manajemen Pengguna dan RBAC

Diagram ini memfokuskan perhatian pada perspektif **Redaktur / Super Admin** dalam mengelola akun pengguna. Proses dimulai ketika redaktur membuka menu manajemen pengguna pada Panel Filament. Selanjutnya, redaktur mengisi data identitas pengguna, seperti nama, alamat surel, dan kata sandi, kemudian memilih peran yang akan diberikan kepada pengguna baru, yaitu Penulis, Supervisor, atau Redaktur.

Sistem memeriksa validitas data serta kewenangan redaktur sebelum menyimpan data pengguna ke dalam basis data. Setelah pengguna tersimpan, sistem menyinkronkan relasi peran dan hak akses sehingga akun yang baru dibuat dapat mengakses panel sesuai tingkat otorisasinya. Diagram ini juga mencerminkan alur pembaruan akses ketika redaktur membuka detail pengguna dan mengubah peran atau izin akses yang dimiliki pengguna.

## 4. State Machine Diagram Status Artikel

Diagram state machine menjelaskan perubahan status pada kolom `workflow_status` di model artikel. Status dimulai dari **Draft**, kemudian berpindah ke **Submitted** ketika penulis mengirim artikel ke supervisor. Dari sini artikel dapat masuk ke **UnderReview** ketika supervisor memulai peninjauan.

Jika supervisor meminta revisi, status berpindah ke **RevisionRequested**. Penulis kemudian dapat mengirim ulang artikel melalui jalur **Revised**. Dari tahap peninjauan atau revisi, supervisor dapat memberikan persetujuan lanjutan sehingga artikel berpindah ke **ApprovedByEditor**, lalu diteruskan ke **FinalReview** oleh redaktur. Tahap akhir adalah **Published**, yaitu status saat artikel telah diterbitkan dan tampil pada sisi publik.

Diagram juga memperlihatkan status **Archived** sebagai kondisi pengarsipan yang dapat dicapai dari berbagai tahap workflow. Dengan demikian, state machine ini menegaskan bahwa alur artikel bersifat bertahap, terdokumentasi, dan dikendalikan oleh hak akses berbasis peran.

## 5. Use Case Diagram Login dan Akses Panel

Diagram ini menegaskan bahwa autentikasi panel admin merupakan pintu awal bagi aktor internal sistem, yaitu admin, editor, dan writer. Setelah kredensial tervalidasi, sistem melakukan pemeriksaan hak akses panel melalui mekanisme otorisasi pengguna. Hanya aktor dengan peran administratif yang dapat diarahkan ke dashboard panel.

Pada sisi lain, reader tidak memiliki jalur operasional ke panel administrasi. Reader diposisikan sebagai pengguna portal publik sehingga tidak diberi kemampuan untuk mengelola konten maupun konfigurasi sistem.

## 6. Use Case Diagram Manajemen Artikel Berdasarkan Peran

Diagram ini memperjelas segmentasi tanggung jawab editorial. Writer bertanggung jawab pada penyusunan draf, penyuntingan artikel milik sendiri, dan pengiriman artikel ke supervisor. Editor mengelola proses verifikasi mutu konten melalui peninjauan, permintaan revisi, persetujuan, dan pengiriman artikel ke redaktur.

Admin memiliki kewenangan final dalam publikasi dan pengarsipan artikel, serta secara fungsional dapat mengambil alih sebagian aksi editorial jika dibutuhkan. Reader hanya berinteraksi dengan artikel yang sudah dipublikasikan pada portal publik.

## 7. Use Case Diagram Manajemen Advertisements

Diagram advertisements menunjukkan bahwa pengelolaan iklan merupakan domain admin dan editor pada panel CMS. Keduanya dapat melihat, membuat, dan memperbarui iklan. Namun, tindakan penghapusan berada pada tingkat otorisasi admin untuk menjaga kontrol perubahan yang bersifat kritikal.

Reader tidak berinteraksi langsung dengan modul administrasi iklan, tetapi menjadi penerima dampak dari hasil pengaturan iklan aktif pada sisi publik.

## 8. Use Case Diagram Manajemen Categories

Diagram kategori menggambarkan bahwa admin dan editor bertugas mengelola struktur klasifikasi konten melalui pembuatan, pembaruan, dan penghapusan kategori. Writer menggunakan kategori yang tersedia saat menulis artikel, sehingga konsistensi klasifikasi tetap terjaga.

Reader memanfaatkan kategori sebagai sarana navigasi untuk menelusuri artikel terbit, tanpa memiliki hak untuk memodifikasi data kategori.

## 9. Use Case Diagram Manajemen Pengguna dan Peran

Diagram ini menempatkan admin sebagai aktor utama dalam tata kelola identitas dan otorisasi pengguna. Aktivitas inti mencakup pembuatan akun, pembaruan data, penetapan peran, penghapusan akun, dan pengelolaan hak akses panel.

Editor, writer, dan reader berada pada sisi penerima kebijakan akses yang telah ditetapkan admin. Dengan struktur ini, prinsip pemisahan kewenangan dan kontrol terpusat terhadap RBAC dapat dipertahankan.

## 10. Activity Diagram Alur Kerja Admin atau Redaktur

Diagram aktivitas admin menunjukkan alur pengambilan keputusan pada tahap final review. Admin menilai kelayakan artikel, lalu memilih mempublikasikan atau mengarsipkan artikel sesuai kondisi konten. Setelah alur editorial final, admin melanjutkan ke fungsi administrasi sistem seperti manajemen pengguna, penetapan peran, serta pengelolaan kategori, tag, dan iklan.

Secara arsitektural, diagram ini menampilkan admin sebagai pengendali akhir proses publikasi sekaligus pengelola integritas data administratif.

## 11. Activity Diagram Alur Kerja Editor atau Supervisor

Diagram editor memotret siklus peninjauan konten menengah. Editor menerima artikel pada status submitted atau revised, kemudian menetapkan hasil evaluasi: meminta revisi atau menyetujui artikel. Jika disetujui, artikel diteruskan ke redaktur untuk keputusan akhir.

Diagram ini juga memperlihatkan fungsi editor sebagai penjaga kualitas konten sebelum publikasi, sekaligus pelaksana tugas operasional pada modul kategori, tag, iklan, dan audit log.

## 12. Activity Diagram Alur Kerja Writer atau Penulis

Diagram writer menitikberatkan pada proses produksi konten. Writer menyusun draf, melakukan penyuntingan terhadap artikel milik sendiri, lalu mengirim artikel ke supervisor saat siap ditinjau. Ketika menerima permintaan revisi, writer melakukan perbaikan dan mengirim ulang melalui jalur resubmisi.

Batasan kepemilikan artikel menjadi elemen penting pada diagram ini, karena writer tidak diberi kewenangan untuk mengubah artikel milik pengguna lain.

## 13. Activity Diagram Alur Kerja Reader atau Pembaca

Diagram reader menggambarkan interaksi pada portal publik. Reader membuka portal, menelusuri artikel terbit, melakukan pencarian berbasis kategori atau kata kunci, lalu membaca detail artikel. Sistem hanya menampilkan artikel yang telah memenuhi syarat publikasi.

Dengan demikian, diagram ini menegaskan pemisahan tegas antara alur konsumsi konten (reader) dan alur manajemen konten (admin, editor, writer).

## 14. Catatan Akademik

1. Diagram disusun berdasarkan implementasi kode pada resource Filament, policy, service workflow, dan enum status artikel.
2. Terminologi pada diagram menggunakan bahasa Indonesia formal agar sesuai untuk penulisan laporan tugas akhir.
3. Jika dokumen ini digunakan dalam bab analisis sistem, sebaiknya ditambahkan rujukan ke potongan kode yang menjadi dasar tiap transisi dan hak akses.

## 15. Kesimpulan

Seluruh diagram saling melengkapi sebagai representasi arsitektur fungsional dan kendali akses sistem CMS. Kelompok use case menegaskan relasi aktor dengan fitur per modul, activity diagram memperlihatkan alur proses operasional baik lintas peran maupun per peran, dan state machine menguraikan perubahan status artikel secara terstruktur.

Secara akademik, kombinasi ini memperkuat argumentasi bahwa restrukturisasi CMS berbasis RBAC tidak hanya mengubah struktur hak akses, tetapi juga memperjelas rantai tanggung jawab editorial, konsistensi proses bisnis, dan kontrol publikasi konten pada tingkat implementasi.