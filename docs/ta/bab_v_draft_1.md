# BAB V
# PENUTUP

## 5.1 KESIMPULAN

Berdasarkan hasil analisis, perancangan, implementasi, serta pengujian Sistem Informasi *Content Management System* (CMS) pada portal berita Kabar Jogja yang telah dilakukan, maka ditarik beberapa kesimpulan sebagai berikut:

1. Perancangan dan pembangunan arsitektur ulang *Content Management System* (CMS) menggunakan kerangka kerja (*framework*) Laravel telah berhasil diimplementasikan sepenuhnya (*Functional Suitability*). Hal ini menjawab rumusan masalah terkait kelemahan infrastruktur redaksi sebelumnya. Berdasarkan hasil tinjauan arsitektur di Bab IV, seluruh 18 tabel basis data (termasuk entitas esensial seperti `users`, `articles`, `categories`, dan tabel relasional) telah sukses direalisasikan dan selaras dengan pemodelan konseptual *Entity Relationship Diagram* (ERD) pada Bab III.

2. Pengembangan sistem CMS yang difokuskan pada pembatasan hak akses berhasil direalisasikan melalui integrasi metode *Custom Role-Based Access Control* (RBAC). Penerapan ini berhasil menegakkan prinsip *Separation of Duty* (SoD) dan menjawab tujuan penelitian dalam memisahkan fungsi operasional. Dibuktikan dari hasil uji kotak hitam (*Black Box Testing*) di Bab IV, upaya intrusi antar peran lintas otoritas dapat digagalkan secara mutlak (merujuk pada Skenario Uji FB-13, FB-14, FB-15), di mana sistem menerapkan 17 *permissions* spesifik yang menolak paksa setiap pergerakan akun secara ilegal (*403 Forbidden Access*).

3. Sistem ini terbukti efektif dalam memfasilitasi kelancaran koordinasi keredaksian melalui penciptaan fitur alur kerja (*workflow*) yang berstruktur hierarkis. Modul transisi alur kerja tersebut mampu menghindarkan anomali publikasi langsung secara sepihak oleh penulis lepas. Kondisi ini didukung oleh bukti kuantitatif dari pengujian kesesuaian sistem di Bab IV (Validasi Kesesuaian *State Diagram*, Tabel 4.9), di mana artikel dipaksa secara sistematis agar merambat melalui fase *Draft*, *Submitted*, *Under Review*, hingga *Published* secara berurutan, sekaligus mencetaknya ke dalam tabel `audit_logs` untuk memenuhi kriteria keamanan arsitektur perangkat lunak.

4. Validasi terhadap kualitas fungsionalitas dan keandalan sistem (*Reliability*) menunjukkan tingkat kesuksesan perangkat lunak yang unggul. Dari 20 kasus pengujian fungsional publik dan teknis otorisasi yang tertulis di Bab IV, seluruh tahapan berhasil mencatatkan kelulusan sebesar 100% (20/20 sukses dieksekusi). Adapun dalam parameter efisiensi (*Efficiency*), kinerja sistem tervalidasi sangat responsif, merujuk pada catatan rata-rata durasi respons halaman publik yang berada di kisaran ~115 ms dan dasbor manajerial kompleks di angka ~320 ms berkat penanaman arsitektur Laravel Octane dan FrankenPHP (Bab IV). Seluruh pencapaian perangkat lunak ini pun membuktikan efektivitas pengaplikasian siklus pengembangan perangkat lunak (SDLC) metodologi *Waterfall* secara disiplin sejak pendefinisian analisis hingga fasa uji akhir.


## 5.2 SARAN

Berlandaskan pada proses penciptaan perangkat lunak, evaluasi keberhasilan, maupun sejumlah kendala yang dihadapi selama penyusunan riset, maka diajukan beberapa saran membangun sebagai berikut:

1. Bagi peneliti dan perekayasa perangkat lunak selanjutnya, disarankan untuk mengimplementasikan pengujian beban komputasi tingkat tinggi (*Load/Stress Testing*) menggunakan instrumen seperti Apache JMeter atau k6. Hal ini diamanatkan oleh batasan penelitian (Bab I) dan rekapitulasi Bab IV yang hanya berfokus mendalam pada fungsionalitas (*Black Box Testing*), sehingga validasi skalabilitas penanggulangan lonjakan lalu-lintas (traffic) berita terkini (*breaking news*) pada lingkungan server terdistribusi belum diujikan sepenuhnya.

2. Diharapkan adanya inisiatif pengembangan lanjut demi mengekspansi fitur notifikasi internal sistem CMS (Filament Notifications) agar terintegrasi erat dengan *Application Programming Interface* (API) eksternal seperti WhatsApp Gateway atau Telegram Bot. Integrasi ini berpotensi memfasilitasi pergeseran kebiasaan staf dan redaktur Kabar Jogja yang sebelumnya terbiasa melakukan konfirmasi dan koreksi revisi teks melalui perangkat perpesanan eksternal (Bab III).

3. Sebaiknya dilakukan perancangan antarmuka pengguna khusus berbasis perangkat seluler (*Native Mobile App/Cross-platform App*). Mengacu pada batasan penelitian ini yang terpusat mutlak pada operasional administrasi berbasis peramban peranti desktop (Web CMS), kehadiran aplikasi *mobile* terdedikasi dinilai krusial untuk mendongkrak mobilitas serta kenyamanan jurnalis lapangan dalam proses menyusun naskah dan mengunggah aset fotografi langsung dari lokasi kejadian.

4. Disarankan untuk melengkapi prosedur validasi pengujian akhir (*User Acceptance Testing*) melalui pelibatan empiris seluruh staf Kabar Jogja menggunakan instrumen kuesioner kuantitatif khusus perangkat lunak (seperti *System Usability Scale* / SUS). Mengingat riset ini berfokus kuat pada parameter pembuktian fungsi spesifikasi teknik pemrograman, pengukuran tingkat keterbacaan atau kepuasan navigasi antarmuka (UI/UX *Usability*) oleh *end-user* belum direalisasikan secara akademis dalam skala yang komprehensif.
