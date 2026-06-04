# BAB V
# PENUTUP

## 5.1 KESIMPULAN

Berdasarkan hasil analisis, perancangan, implementasi, serta pengujian Sistem Informasi *Content Management System* (CMS) pada portal berita Kabar Jogja yang telah dilakukan, maka ditarik beberapa kesimpulan sebagai berikut:

1. Perancangan dan pembangunan arsitektur ulang *Content Management System* (CMS) menggunakan kerangka kerja (*framework*) Laravel telah berhasil diimplementasikan sepenuhnya (*Functional Suitability*). Hal ini menjawab rumusan masalah terkait kelemahan infrastruktur redaksi sebelumnya. Berdasarkan hasil tinjauan arsitektur di Bab IV, seluruh 18 tabel basis data (termasuk entitas esensial seperti `users`, `articles`, `categories`, dan tabel relasional) telah sukses direalisasikan dan selaras dengan pemodelan konseptual *Entity Relationship Diagram* (ERD) pada Bab III.

2. Pengembangan sistem CMS yang difokuskan pada pembatasan hak akses berhasil direalisasikan melalui integrasi metode *Custom Role-Based Access Control* (RBAC). Penerapan ini berhasil menegakkan prinsip *Separation of Duty* (SoD) dan menjawab tujuan penelitian dalam memisahkan fungsi operasional. Dibuktikan dari hasil uji kotak hitam (*Black Box Testing*) di Bab IV, upaya intrusi antar peran lintas otoritas dapat digagalkan secara mutlak (merujuk pada Skenario Uji `FT-RBAC-001` (akses manajemen sistem), `FT-ART-011` (prevention *bypass workflow*), dan `BB-RBAC-002` (manipulasi parameter antarmuka)), di mana sistem menerapkan 17 *permissions* spesifik yang menolak paksa setiap pergerakan akun secara ilegal (*403 Forbidden Access*).

3. Sistem ini terbukti efektif dalam memfasilitasi kelancaran koordinasi keredaksian melalui penciptaan fitur alur kerja (*workflow*) yang berstruktur hierarkis berbasis *State Machine* (Harel, 1987). Modul transisi alur kerja tersebut mampu menghindarkan anomali publikasi langsung secara sepihak oleh Penulis. Kondisi ini didukung oleh bukti kuantitatif dari pengujian kesesuaian sistem di Bab IV (Validasi Kesesuaian *Workflow State Machine*, Tabel 4.5 (Rekapitulasi Hasil Pengujian Fitur & Transisi *Workflow*)), di mana artikel dipaksa secara sistematis agar merambat melalui fase *Draft*, *Submitted*, *Under Review*, hingga *Published* secara berurutan, sekaligus mencetaknya ke dalam tabel `audit_logs` untuk memenuhi kriteria keamanan arsitektur perangkat lunak.

4. Validasi terhadap kualitas fungsionalitas dan keandalan sistem (*Reliability*) menunjukkan tingkat kesuksesan perangkat lunak yang unggul. Dari 20 kasus pengujian fungsional publik dan teknis otorisasi yang tertulis di Bab IV, seluruh tahapan berhasil mencatatkan kelulusan sebesar 100% (20/20 sukses dieksekusi). Skenario pengujian terdiri dari 8 *Unit Tests* (Tabel 4.4), 8 *Feature Tests* (Tabel 4.5), dan 6 *Black-Box Tests* (Tabel 4.6). Seluruh pencapaian perangkat lunak ini membuktikan efektivitas pengaplikasian siklus pengembangan perangkat lunak (SDLC) metodologi *Waterfall* secara disiplin sejak pendefinisian analisis hingga fasa uji akhir.


## 5.2 SARAN

Berlandaskan pada proses penciptaan perangkat lunak, evaluasi keberhasilan, maupun sejumlah kendala yang dihadapi selama penyusunan riset, maka diajukan beberapa saran membangun sebagai berikut:

1. Bagi peneliti dan perekayasa perangkat lunak selanjutnya, disarankan untuk mengimplementasikan pengujian beban komputasi tingkat tinggi (*Load/Stress Testing*) menggunakan instrumen seperti Apache JMeter atau k6. Hal ini di luar batasan penelitian ini yang hanya berfokus pada pengujian fungsionalitas, namun diperlukan untuk memvalidasi skalabilitas sistem apabila CMS Kabar Jogja mengalami lonjakan *traffic* berita terkini (*breaking news*) di masa mendatang.

2. Diharapkan adanya inisiatif pengembangan lanjut demi mengekspansi fitur notifikasi internal sistem CMS (Filament Notifications) agar terintegrasi erat dengan *Application Programming Interface* (API) eksternal seperti WhatsApp Gateway atau Telegram Bot. Integrasi ini berpotensi memfasilitasi pergeseran kebiasaan staf dan redaktur Kabar Jogja yang sebelumnya terbiasa melakukan konfirmasi dan koreksi revisi teks melalui perangkat perpesanan eksternal (Bab III).

3. Sebaiknya dilakukan perancangan antarmuka pengguna yang lebih responsif untuk perangkat seluler (*mobile-responsive UI*). Mengacu pada batasan penelitian ini yang terpusat pada operasional administrasi berbasis desktop, optimalisasi tampilan *mobile* dapat mendongkrak mobilitas jurnalis lapangan. Pengembangan aplikasi *mobile native* merupakan rekomendasi untuk penelitian lanjut di luar *scope* tugas akhir ini.

4. Disarankan untuk melengkapi prosedur validasi pengujian akhir (*User Acceptance Testing*) melalui pelibatan empiris seluruh staf Kabar Jogja menggunakan instrumen kuesioner kuantitatif khusus perangkat lunak (seperti *System Usability Scale* / SUS). Mengingat riset ini berfokus kuat pada parameter pembuktian fungsi spesifikasi teknik pemrograman, pengukuran tingkat keterbacaan atau kepuasan navigasi antarmuka (UI/UX *Usability*) oleh *end-user* belum direalisasikan secara akademis dalam skala yang komprehensif.
