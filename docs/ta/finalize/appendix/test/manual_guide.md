# Panduan Menjalankan Pengujian Manual Otomatis (`run_manual_scenarios.py`)

Panduan ini mendokumentasikan langkah-langkah untuk melakukan instalasi, konfigurasi, dan eksekusi skrip pengujian manual otomatis (`scratch/run_manual_scenarios.py`) yang mensimulasikan interaksi peramban (*browser*) riil pada portal berita Kabar Jogja. Skrip ini kini mendukung dua metode eksekusi untuk memastikan kompatibilitas yang tinggi di berbagai lingkungan pengembangan.

---

## 1. Persyaratan Sistem dan Dependensi

Skrip pengujian ditulis menggunakan bahasa pemrograman **Python 3** dengan pustaka otomasi peramban **Playwright**.

### A. Instalasi Pustaka Python
Instal pustaka Playwright untuk Python menggunakan manajer paket `pip`:
```bash
pip install playwright
```

### B. Kredensial Pengguna di Aplikasi
Skrip ini memerlukan akun pengguna berikut terdaftar di database aplikasi:
* **Admin**: `admin@rbtv.com` / `admin123`
* **Editor**: `editor-fairul@rbtv.com` / `Editor123`
* **Writer**: `writer-fairul@rbtv.com` / `Writer123`

---

## 2. Metode Eksekusi Pengujian

Anda dapat menjalankan skrip ini menggunakan salah satu dari dua metode di bawah ini. Skrip dikonfigurasi untuk mencoba **Metode 1** terlebih dahulu, dan secara otomatis beralih ke **Metode 2** jika koneksi gagal.

### METODE 1: Koneksi CDP ke Google Chrome (Windows Host)
Metode ini menghubungkan skrip di WSL2 dengan aplikasi Google Chrome yang berjalan pada Windows Host melalui *Chrome DevTools Protocol* (CDP). Sangat berguna agar Anda dapat melihat simulasi secara langsung di layar Windows Host Anda.

#### Langkah Konfigurasi:
1. Tutup semua instansi Google Chrome yang sedang aktif di Windows.
2. Buka **Command Prompt (CMD)** atau **PowerShell** pada Windows Host.
3. Jalankan Google Chrome dengan port debugging aktif (`9222`) menggunakan perintah berikut:
   ```cmd
   chrome.exe --remote-debugging-port=9222 --remote-allow-origins=*
   ```
4. Verifikasi bahwa server debugging berjalan dengan membuka alamat berikut di peramban Windows:
   `http://localhost:9222/json/version`
   (Harus menampilkan respons metadata berformat JSON).

> [!NOTE]
> Jika koneksi gagal setelah menyalakan ulang komputer, ikuti **Prosedur Boot Ulang Jaringan WSL2** di bagian akhir panduan ini untuk mengatur ulang port forwarding.

---

### METODE 2: Eksekusi Chromium Lokal (WSL2 / Linux)
Metode baru ini adalah metode mandiri (*standalone*) yang menjalankan Chromium langsung di dalam WSL2. Metode ini akan aktif secara otomatis jika koneksi CDP ke Windows Host (Metode 1) gagal terhubung. 

Untuk menggunakan metode ini, Anda harus menginstal biner Chromium dan dependensi sistemnya di dalam WSL2.

#### Langkah Konfigurasi:
1. Masuk ke terminal WSL2 Anda.
2. Unduh biner Chromium yang dibutuhkan oleh Playwright:
   ```bash
   playwright install chromium
   ```
3. Instal dependensi pustaka sistem (shared libraries) yang dibutuhkan agar peramban dapat berjalan di Linux:
   ```bash
   playwright install-deps chromium
   ```

#### Mode Eksekusi pada Metode 2:
* **Headed Mode (Default Fallback)**: Skrip akan mencoba membuka Chromium secara visual menggunakan XServer/GUI yang terinstal pada WSL2 Anda.
* **Headless Mode (Secondary Fallback)**: Jika lingkungan WSL2 Anda tidak mendukung GUI/X11, skrip akan mendeteksi kegagalan tersebut dan secara otomatis menjalankan peramban di latar belakang (*headless mode*) tanpa mematikan alur pengujian.

---

## 3. Konfigurasi Lingkungan Pengujian

Buka berkas `scratch/run_manual_scenarios.py` dan periksa beberapa variabel konfigurasi berikut:

* **Direktori Output Tangkapan Layar (`ARTIFACTS_DIR`)**:
  Secara default diarahkan ke folder dokumentasi formal di proyek Anda:
  ```python
  ARTIFACTS_DIR = "/home/muham/docker-laravel/magang/docs/screenshots"
  ```
  Bukti tangkapan layar akan disimpan di direktori ini dengan nama sesuai dengan skenario uji manual.

* **Alamat CDP Host (`connect_over_cdp`)**:
  Menghubungkan ke IP Windows Host di lingkungan WSL (secara default `172.18.240.1`):
  ```python
  browser = p.chromium.connect_over_cdp("http://172.18.240.1:9222")
  ```
  Sesuaikan alamat IP gateway Windows Host jika gateway WSL di sistem Anda berbeda.

---

## 4. Eksekusi Pengujian

Pastikan aplikasi web portal berita Kabar Jogja aktif di port lokal Anda (misalnya `http://localhost:8087`), lalu jalankan skrip pengujian menggunakan perintah:

```bash
python3 scratch/run_manual_scenarios.py
```

### Output Konsol yang Diharapkan:
Selama berjalan, skrip akan menampilkan tahapan proses pengujian alur secara urut beserta relasi asersi unit/fiturnya:

```text
Connecting to Chrome on Windows Host via CDP (http://172.18.240.1:9222)...
✗ CDP connection failed: BrowserType.connect_over_cdp: read ECONNRESET
Launching local Chromium for testing as fallback...
✓ Local Chromium launched successfully (headed)!

=== MN-SEC-001: Guest Redirect Check & Halaman Login ===
  [Korelasi Pengujian Otomatis: [BB-UI-RBAC-001] guest dialihkan ke login]
  - Performing logout...
  - Already logged out.
Current URL: http://localhost:8087/admin/login
✓ PASS: Guest successfully redirected to login page!
✓ Screenshot saved to: /home/muham/docker-laravel/magang/docs/screenshots/MN-SEC-001.png
✓ Screenshot saved to: /home/muham/docker-laravel/magang/docs/screenshots/1_halaman_login.png

=== Logging in as Admin & Dashboard / Add User / Article List ===
  - Ensuring language is Indonesian...
    - Current language switcher label: ID
    - Language is already Indonesian.
✓ Screenshot saved to: /home/muham/docker-laravel/magang/docs/screenshots/2_dashboard_admin_redaktur.png
✓ Screenshot saved to: /home/muham/docker-laravel/magang/docs/screenshots/3_halaman_tambah_pengguna.png
✓ Screenshot saved to: /home/muham/docker-laravel/magang/docs/screenshots/4_page_artikel_daftar.png
...
=== All manual scenarios executed successfully! ===
```

---

## 5. Hasil Tangkapan Layar (*Visual Evidence*)

Skrip pengujian akan menghasilkan berkas tangkapan layar (*screenshot*) secara otomatis pada folder target `docs/screenshots/` sebagai bukti fisik verifikasi dokumen TA/laporan magang Anda:

### Halaman & Status yang Ditangkap (Bahasa Indonesia):
1. **`1_halaman_login.png`**: Bukti antarmuka halaman login dalam Bahasa Indonesia.
2. **`2_dashboard_admin_redaktur.png`**: Halaman dashboard utama bagi Admin/Redaktur.
3. **`3_halaman_tambah_pengguna.png`**: Form tambah/registrasi pengguna baru di sistem.
4. **`4_page_artikel_daftar.png`**: Tabel daftar seluruh artikel di dashboard admin.
5. **`5_page_create_artikel_atas.png`**: Form bagian atas untuk pembuatan artikel baru (Judul, Slug, Kategori).
6. **`6_page_create_artikel_bawah.png`**: Form bagian bawah untuk pembuatan artikel baru (Rich Editor Content).
7. **`7_artikel_status_draft.png`**: Status artikel yang berhasil disimpan sebagai **Draf**.
8. **`8_artikel_status_submit.png`**: Status artikel setelah diserahkan ke Editor (**Submitted**).
9. **`9_page_review_editor.png`**: Halaman peninjauan artikel oleh Editor.
10. **`10_page_review_editor_metadata.png`**: Detil metadata dan riwayat transisi artikel pada halaman Editor.
11. **`11_status_meminta_revisi_editor.png`**: Bukti perubahan status artikel menjadi **Revision Requested** disertai catatan revisi.
12. **`12_status_review_disetujui.png`**: Status persetujuan awal setelah perbaikan diserahkan kembali.
13. **`13_status_approved_by_editor.png`**: Perubahan status menjadi disetujui oleh penyunting.
14. **`14_review_by_admin.png`**: Halaman peninjauan akhir oleh Admin sebelum dipublikasikan.

### Tangkapan Layar Pengujian Khusus (Korelasi Kode Uji):
* **`MN-SEC-001.png`**: Bukti pengalihan Guest ke login (`BB-UI-RBAC-001`).
* **`MN-SEC-002-writer.png`**: Bukti akses `/admin/users` diblokir (403) untuk Penulis (`BB-FT-RBAC-001`).
* **`MN-SEC-002-editor.png`**: Bukti akses `/admin/users` diblokir (403) untuk Penyunting (`BB-FT-RBAC-002`).
* **`MN-SEC-003-admin.png`**: Bukti akses manajemen user diizinkan untuk Admin (`BB-FT-RBAC-003`).
* **`MN-SEC-004-lockout.png`**: Bukti perlindungan lockout admin (tombol hapus akun sendiri tidak aktif) (`BB-UI-USR-001`).
* **`MN-MOD-001-slug.png`**: Bukti pengisian form dan pembuatan otomatis slug naskah (`WB-UT-MOD-001`).
* **`MN-MOD-002-visible.png`**: Bukti naskah *Published* tampil di halaman portal berita utama (`WB-UT-MOD-002`).
* **`MN-MOD-002-hidden.png`**: Bukti naskah *Archived* ditarik dan tidak lagi tampil di portal berita utama (`WB-UT-MOD-002`).
* **`MN-WRK-001-draft.png`**: Bukti penyimpanan naskah baru berstatus *Draft* (`BB-FT-ART-001`).
* **`MN-WRK-002-isolation.png`**: Bukti isolasi data (penulis dilarang mengedit naskah penulis lain) (`BB-FT-ART-002`).
* **`MN-WRK-003-submitted.png`**: Bukti pengajuan naskah oleh penulis (`BB-FT-ART-003`).
* **`MN-WRK-004-review.png`**: Bukti penyunting memulai peninjauan naskah (`BB-FT-ART-004`).
* **`MN-WRK-005-validation.png`**: Bukti validasi kolom catatan revisi jika dikosongkan (`BB-UI-ART-004`).
* **`MN-WRK-005-success.png`**: Bukti transisi naskah ke *Revision Requested* (`BB-FT-ART-005`).
* **`MN-WRK-006-approved.png`**: Bukti persetujuan naskah oleh penyunting (`BB-FT-ART-007`).
* **`MN-WRK-007-final-review.png`**: Bukti serah terima naskah ke tahap peninjauan akhir (`BB-FT-ART-008`).
* **`MN-WRK-008-published.png`**: Bukti publikasi naskah secara resmi oleh Admin (`BB-FT-ART-009`).
* **`MN-WRK-009-archived.png`**: Bukti pengarsipan naskah oleh Admin (`BB-FT-ART-010`).
* **`MN-WRK-010-no-publish.png`**: Bukti pembatasan hak penulis (tidak ada opsi status "Published" di dropdown) (`BB-UI-ART-003`).

---

## 6. Prosedur Boot Ulang Jaringan WSL2 (*Boot Routine*)

Ketika laptop/komputer dimatikan atau dinyalakan ulang, konfigurasi jaringan virtual antara WSL2 dan Windows Host akan diatur ulang secara dinamis. Jika Anda ingin menggunakan **Metode 1 (CDP)**, lakukan langkah-langkah pemulihan jembatan port proxy berikut:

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
Jika terminal membalas dengan respon data JSON yang valid, maka jembatan port proxy telah sukses terhubung dan Anda dapat menjalankan kembali skrip pengujian manual otomatis.
