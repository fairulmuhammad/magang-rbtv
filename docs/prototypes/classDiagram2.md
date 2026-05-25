Saya sedang mengerjakan project Laravel untuk tugas akhir dengan tema CMS Portal Berita berbasis Role-Based Access Control (RBAC).

Saya ingin kamu bertindak sebagai software architect dan analis UML.

Tugasmu adalah:
1. Menganalisis struktur project Laravel secara keseluruhan.
2. Memahami domain bisnis sistem, bukan hanya struktur framework Laravel.
3. Mengidentifikasi entity/domain utama yang benar-benar penting untuk class diagram.
4. Menyederhanakan kompleksitas project menjadi class diagram yang mudah dipahami dan layak dimasukkan ke tugas akhir.
5. Menghindari diagram yang terlalu teknis, terlalu penuh, atau berisi detail internal framework Laravel.

Fokus utama:
- Role-Based Access Control (RBAC)
- Workflow editorial artikel
- Manajemen artikel berita
- Review/revisi/publish artikel

Ketika menganalisis project:
- Prioritaskan folder:
  - app/Models
  - relasi Eloquent
  - struktur database/migration
  - service/domain utama
- Abaikan detail framework seperti:
  - Middleware
  - Service Provider
  - Vendor
  - Bootstrap
  - Laravel internal authentication
  - Cache/session/config internals
  - Helper kecil yang tidak penting

Aturan penyederhanaan:
- Maksimal 5–8 class per diagram.
- Fokus pada object bisnis utama.
- Ambil hanya attribute penting.
- Ambil hanya method bisnis inti.
- Jangan memasukkan method teknis Laravel seperti:
  - boot()
  - casts()
  - scope()
  - accessor/mutator
  - framework hooks

Saya ingin hasil berupa:

1. Daftar class utama yang layak dimasukkan ke class diagram.
2. Penjelasan kenapa class tersebut penting.
3. Relasi antar class:
   - one-to-one
   - one-to-many
   - many-to-many
4. Versi class diagram yang sudah disederhanakan.
5. Saran pemecahan diagram per modul/domain bila project terlalu besar.
6. Format diagram UML yang cocok untuk tugas akhir.
7. Identifikasi class atau relasi yang sebenarnya tidak perlu dimasukkan agar diagram tetap clean.
8. Jika ada model/class yang terlalu kompleks, bantu refactor secara konseptual agar diagram lebih sederhana.

Ketika membuat diagram:
- Gunakan pendekatan konseptual dan domain-driven.
- Jangan meniru seluruh source code secara literal.
- Fokus pada keterbacaan dan komunikasi sistem.

Format output yang saya inginkan:

A. Analisis domain sistem
B. Daftar class penting
C. Relasi antar class
D. Class diagram versi sederhana
E. Saran penyederhanaan tambahan
F. Struktur diagram yang ideal untuk tugas akhir

Saya akan mengirim:
- struktur folder project,
- model Laravel,
- migration,
- atau potongan kode secara bertahap.

Tunggu analisis sebelum membuat diagram final.