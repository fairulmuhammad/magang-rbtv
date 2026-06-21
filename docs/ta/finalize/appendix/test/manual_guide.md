# Panduan Menjalankan Pengujian Manual Otomatis (`run_manual_scenarios.py`)

Panduan ini mendokumentasikan langkah-langkah untuk melakukan instalasi, konfigurasi, dan eksekusi skrip pengujian manual otomatis (`scratch/run_manual_scenarios.py`) yang mensimulasikan interaksi peramban (*browser*) riil pada portal berita Kabar Jogja.

---

## 1. Persyaratan Sistem dan Dependensi

Skrip pengujian ditulis menggunakan bahasa pemrograman **Python 3** dengan pustaka otomasi peramban **Playwright**.

### A. Dependensi Python
Instal pustaka Playwright untuk Python menggunakan manajer paket `pip`:
```bash
pip install playwright
```

*Catatan: Karena skrip terhubung ke instansi Google Chrome eksternal melalui protokol debugging (CDP), Anda tidak perlu menjalankan perintah `playwright install` untuk mengunduh browser biner lokal tambahan.*

### B. Kredensial Pengguna di Aplikasi
Skrip ini memerlukan akun pengguna berikut terdaftar di database aplikasi:
* **Admin**: `admin@rbtv.com` / `admin123`
* **Editor**: `editor-fairul@rbtv.com` / `Editor123`
* **Writer**: `writer-fairul@rbtv.com` / `Writer123`

---

## 2. Konfigurasi Google Chrome (Windows Host)

Skrip pengujian berjalan di lingkungan WSL/Linux namun berinteraksi langsung dengan aplikasi Google Chrome yang berjalan pada Windows Host melalui *Chrome DevTools Protocol* (CDP).

### Langkah Konfigurasi Chrome:
1. Tutup semua instansi Google Chrome yang sedang aktif di Windows.
2. Buka **Command Prompt (CMD)** atau **PowerShell** pada Windows Host.
3. Jalankan Google Chrome dengan port debugging aktif (`9222`) menggunakan perintah berikut:
   ```cmd
   chrome.exe --remote-debugging-port=9222 --remote-allow-origins=*
   ```
4. Verifikasi bahwa server debugging berjalan dengan membuka alamat berikut di peramban Windows:
   `http://localhost:9222/json/version`
   (Harus menampilkan respons metadata berformat JSON).

---

## 3. Konfigurasi Lingkungan Pengujian

Buka berkas `scratch/run_manual_scenarios.py` dan periksa beberapa variabel konfigurasi berikut:

* **Direktori Output Tangkapan Layar (`ARTIFACTS_DIR`)**:
  Secara default diarahkan ke folder penyimpanan percakapan aktif:
  ```python
  /home/muham/.gemini/antigravity/brain/a8f17f15-40cb-4ac8-950c-465aa2088c05
  ARTIFACTS_DIR = "/home/muham/docker-laravel/magang/docs/screenshots"
  ```
  Jalur ini dapat disesuaikan ke direktori lokal di mesin Linux Anda (misalnya `./screenshots`) jika ingin menyimpan bukti tangkapan layar di tempat lain.

* **Alamat CDP Host (`connect_over_cdp`)**:
  Secara default menghubungkan ke IP Windows Host di lingkungan WSL (`172.18.240.1`):
  ```python
  browser = p.chromium.connect_over_cdp("http://172.18.240.1:9222")
  ```
  Sesuaikan alamat IP gateway Windows Host jika gateway WSL di sistem Anda berbeda.

---

## 4. Eksekusi Pengujian

Setelah Chrome berjalan dalam mode debugging dan aplikasi web portal berita Kabar Jogja aktif di `http://localhost:8087`, jalankan skrip pengujian menggunakan perintah:

```bash
python3 scratch/run_manual_scenarios.py
```

### Output Konsol yang Diharapkan (Terselaraskan dengan Uji Otomatis):
Selama berjalan, skrip akan menampilkan tahapan proses pengujian alur secara urut beserta relasi asersi unit/fiturnya:

```text
Connecting to Chrome on Windows Host via CDP (http://172.18.240.1:9222)...
✓ Connected to Windows Chrome successfully!

=== MN-SEC-001: Guest Redirect Check ===
  [Korelasi Pengujian Otomatis: [BB-UI-RBAC-001] guest dialihkan ke login]
  - Performing logout...
  - Already logged out.
Current URL: http://localhost:8087/admin/login
✓ PASS: Guest successfully redirected to login page!
✓ Screenshot saved to: /home/muham/.gemini/antigravity/brain/a8f17f15-40cb-4ac8-950c-465aa2088c05/MN-SEC-001.png

=== Logging in as Writer ===
URL after Writer login: http://localhost:8087/admin/articles

=== MN-WRK-001 & MN-MOD-001: Create Article as Draft ===
  [Korelasi Pengujian Otomatis:
   - [WB-UT-MOD-001] boot method secara otomatis meng-generate slug
   - [BB-FT-ART-001] writer menyimpan naskah baru dengan status draft secara default]
Moving focus to Excerpt field to trigger slug generation...
Auto-generated Slug: skenario-uji-manual-penulis-1781375045
✓ PASS: MN-MOD-001 - Slug generated automatically! (Tervalidasi di WB-UT-MOD-001)
Filling Content...
✓ ProseMirror filled successfully.
Selecting Category...
✓ Screenshot saved to: /home/muham/.gemini/antigravity/brain/a8f17f15-40cb-4ac8-950c-465aa2088c05/MN-MOD-001-slug.png

...

=== All manual scenarios executed successfully! ===
```

---

## 5. Hasil Tangkapan Layar (*Visual Evidence*)

Skrip pengujian akan menghasilkan berkas tangkapan layar (*screenshot*) secara otomatis pada folder target (`/home/muham/.gemini/antigravity/brain/a8f17f15-40cb-4ac8-950c-465aa2088c05/`) sebagai bukti fisik verifikasi manual:

1. **`MN-SEC-001.png`**: Bukti pengalihan Guest ke login (`BB-UI-RBAC-001`).
2. **`MN-SEC-002-writer.png`**: Bukti akses `/admin/users` diblokir (403) untuk Penulis (`BB-FT-RBAC-001`/`BB-UI-RBAC-002`).
3. **`MN-SEC-002-editor.png`**: Bukti akses `/admin/users` diblokir (403) untuk Penyunting (`BB-FT-RBAC-002`/`BB-UI-RBAC-003`).
4. **`MN-SEC-003-admin.png`**: Bukti akses manajemen user diizinkan untuk Admin (`BB-FT-RBAC-003`/`BB-UI-RBAC-006`).
5. **`MN-SEC-004-lockout.png`**: Bukti perlindungan lockout admin (tombol hapus akun sendiri tidak aktif) (`BB-UI-USR-001`).
6. **`MN-MOD-001-slug.png`**: Bukti pengisian form dan pembuatan otomatis slug naskah (`WB-UT-MOD-001`).
7. **`MN-MOD-002-visible.png`**: Bukti naskah *Published* tampil di halaman portal berita utama (`WB-UT-MOD-002`).
8. **`MN-MOD-002-hidden.png`**: Bukti naskah *Archived* ditarik dan tidak lagi tampil di portal berita utama (`WB-UT-MOD-002`).
9. **`MN-WRK-001-draft.png`**: Bukti penyimpanan naskah baru berstatus *Draft* (`BB-FT-ART-001`).
10. **`MN-WRK-002-isolation.png`**: Bukti isolasi data (penulis dilarang mengedit naskah penulis lain) (`BB-FT-ART-002`/`WB-UT-POL-005`).
11. **`MN-WRK-003-submitted.png`**: Bukti pengajuan naskah oleh penulis (`BB-FT-ART-003`/`WB-PT-M1-P2`).
12. **`MN-WRK-004-review.png`**: Bukti penyunting memulai peninjauan naskah (`BB-FT-ART-004`/`WB-PT-M1-P3`).
13. **`MN-WRK-005-validation.png`**: Bukti validasi kolom catatan revisi jika dikosongkan (`BB-UI-ART-004`).
14. **`MN-WRK-005-success.png`**: Bukti transisi naskah ke *Revision Requested* (`BB-FT-ART-005`/`WB-PT-M1-P4`).
15. **`MN-WRK-006-approved.png`**: Bukti persetujuan naskah oleh penyunting (`BB-FT-ART-007`/`WB-PT-M1-P6`).
16. **`MN-WRK-007-final-review.png`**: Bukti serah terima naskah ke tahap peninjauan akhir (`BB-FT-ART-008`).
17. **`MN-WRK-008-published.png`**: Bukti publikasi naskah secara resmi oleh Admin (`BB-FT-ART-009`/`WB-PT-M1-P7`).
18. **`MN-WRK-009-archived.png`**: Bukti pengarsipan naskah oleh Admin (`BB-FT-ART-010`/`WB-PT-M1-P8`).
19. **`MN-WRK-010-no-publish.png`**: Bukti pembatasan hak penulis (tidak ada opsi status "Published" di dropdown) (`BB-UI-ART-003`).

---

## 6. Prosedur Boot Ulang Jaringan WSL2 (*Boot Routine*)

Ketika laptop/komputer dimatikan atau dinyalakan ulang, konfigurasi jaringan virtual antara WSL2 dan Windows Host akan diatur ulang secara dinamis. Untuk memulihkan koneksi debugging peramban (*browser port proxy bridge*), lakukan langkah-langkah berikut:

### Masalah yang Terjadi saat Sistem Dinyalakan Ulang:
1. **IP Dinamis WSL**: WSL2 tidak menggunakan IP statis. Setiap kali Windows dinyalakan ulang, switch jaringan virtual WSL dihancurkan dan dibuat ulang dengan IP segmen baru.
2. **Reset Bendera Chrome**: Chrome yang dibuka secara normal tidak akan mengaktifkan remote debugging port `9222`.
3. **Pilihan Protokol IPv4/IPv6**: Chrome secara acak dapat mengikat (*bind*) port ke IPv4 (`127.0.0.1`) atau IPv6 (`[::1]`).

---

### Langkah Pemulihan Koneksi (*Relaunch & Proxy Rebuild*):

#### Langkah 1: Jalankan Chrome Mode Debugging (Windows Host)
Tutup semua jendela Chrome yang sedang aktif di Windows, lalu buka PowerShell di Windows dan jalankan:
```powershell
& "C:\Program Files\Google\Chrome\Application\chrome.exe" --remote-debugging-port=9222 --remote-debugging-address=0.0.0.0 --user-data-dir="C:\chrome-debug-profile"
```

#### Langkah 2: Periksa Pengikatan IP Chrome (Windows Host)
Jalankan perintah ini di PowerShell Windows untuk mengetahui apakah Chrome mengikat ke IPv4 atau IPv6 saat dijalankan:
```powershell
netstat -ano | findstr 9222
```
* **IPv4**: Jika menampilkan alamat `127.0.0.1:9222`.
* **IPv6**: Jika menampilkan alamat `[::1]:9222`.

#### Langkah 3: Dapatkan IP Gateway WSL Baru (Terminal WSL2)
Buka terminal WSL2 Anda dan dapatkan IP gateway Windows yang aktif saat ini:
```bash
ip route show default | awk '{print $3}'
```
* Salin alamat IP yang muncul (misalnya `172.18.240.1`). IP inilah yang menjadi alamat host baru untuk parameter `connect_over_cdp` pada berkas `scratch/run_manual_scenarios.py`.

#### Langkah 4: Atur Ulang Port Proxy Windows (Admin PowerShell Windows)
Buka PowerShell Windows **sebagai Administrator** (*Run as Administrator*), kemudian hapus aturan proxy yang lama dan daftarkan yang baru:

1. Hapus aturan proxy lama:
   ```powershell
   netsh interface portproxy delete v4tov4 listenport=9222 listenaddress=0.0.0.0
   netsh interface portproxy delete v4tov6 listenport=9222 listenaddress=0.0.0.0
   ```

2. Buat aturan baru berdasarkan jenis pengikatan IP yang terdeteksi di Langkah 2:
   * **Jika Chrome menggunakan IPv4 (`127.0.0.1`)**:
     ```powershell
     netsh interface portproxy add v4tov4 listenport=9222 listenaddress=0.0.0.0 connectport=9222 connectaddress=127.0.0.1
     ```
   * **Jika Chrome menggunakan IPv6 (`[::1]`)**:
     ```powershell
     netsh interface portproxy add v4tov6 listenport=9222 listenaddress=0.0.0.0 connectport=9222 connectaddress=::1
     ```

#### Langkah 5: Verifikasi Akhir (Terminal WSL2)
Ketik perintah berikut di terminal WSL Anda menggunakan IP gateway baru yang didapatkan pada Langkah 3:
```bash
curl http://<IP_WSL_BARU>:9222/json/version
```
Jika terminal membalas dengan respon data JSON yang valid, maka jembatan port proxy telah sukses terhubung dan Anda dapat menjalankan kembali perintah pengujian manual otomatis:
```bash
python3 scratch/run_manual_scenarios.py
```
