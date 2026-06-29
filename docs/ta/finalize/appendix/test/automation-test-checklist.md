# Checklist & Panduan Perubahan untuk Menjalankan Automation Test (Playwright)

Dokumen ini berisi daftar hal yang perlu dilakukan dan diubah jika Anda ingin menjalankan automation test menggunakan Playwright pada proyek Kabar Jogja.

**Script test**: `scratch/run_manual_scenarios.py`  
**Output screenshot**: `docs/screenshot/playwright/`

---

## 📋 Checklist Langkah Persiapan

- [ ] **1. Install Python Playwright**
  ```bash
  pip install playwright
  ```
  > Tidak perlu menjalankan `playwright install` karena script terhubung ke Chrome eksternal via CDP.

- [ ] **2. Pastikan Akun Pengguna Sudah Terdaftar di Database**
  | Role   | Email                     | Password    |
  |--------|---------------------------|-------------|
  | Admin  | `admin@rbtv.com`          | `admin123`  |
  | Editor | `editor-fairul@rbtv.com`  | `Editor123` |
  | Writer | `writer-fairul@rbtv.com`  | `Writer123` |

- [ ] **3. Jalankan Chrome dalam Mode Debugging (Windows Host)**
  1. Tutup semua jendela Chrome.
  2. Buka PowerShell/CMD, jalankan:
     ```powershell
     chrome.exe --remote-debugging-port=9222 --remote-allow-origins=*
     ```
  3. Verifikasi: Buka `http://localhost:9222/json/version` — harus menampilkan JSON.

- [ ] **4. Pastikan Aplikasi Web Berjalan di `http://localhost:8087`**

- [ ] **5. Ubah Output Directory Screenshot di Script**

---

## 🔧 Perubahan yang Perlu Dilakukan pada Script

### A. Ubah `ARTIFACTS_DIR` (Output Screenshot)

**File**: `scratch/run_manual_scenarios.py` — **baris 7**

| Sebelum (default lama) | Sesudah (ubah ke folder proyek) |
|------------------------|----------------------------------|
| `/home/muham/.gemini/antigravity/brain/...` | `docs/screenshot/playwright` |

**Contoh perubahan**:
```python
# Sebelum:
ARTIFACTS_DIR = "/home/muham/.gemini/antigravity/brain/9ca0a811-5669-4f95-8ee4-f9433f0f6e9e"

# Sesudah:
ARTIFACTS_DIR = "docs/screenshot/playwright"
```

### B. Ubah IP Address `connect_over_cdp` (Host Windows dari WSL)

**File**: `scratch/run_manual_scenarios.py` — **baris 74**

| Sebelum (IP lama) | Sesudah (IP gateway WSL saat ini) |
|-------------------|-----------------------------------|
| `http://172.18.240.1:9222` | `http://<IP_GATEWAY_WSL_BARU>:9222` |

**Cara mendapatkan IP gateway WSL**:
```bash
ip route show default | awk '{print $3}'
```
*(Contoh output: `172.18.240.1`)*

**Contoh perubahan**:
```python
# Sebelum:
browser = p.chromium.connect_over_cdp("http://172.18.240.1:9222")

# Sesudah (contoh jika IP gateway = 172.20.0.1):
browser = p.chromium.connect_over_cdp("http://172.20.0.1:9222")
```

---

## ⚠️ Setelah Laptop/Restart — Boot Routine Jaringan WSL2

Jika komputer dimatikan/dinyalakan ulang, lakukan langkah berikut:

| Langkah | Deskripsi | Command |
|---------|-----------|---------|
| **1** | Jalankan Chrome Debug Mode (Windows) | `chrome.exe --remote-debugging-port=9222 --remote-debugging-address=0.0.0.0 --user-data-dir="C:\chrome-debug-profile"` |
| **2** | Cek binding IP Chrome (Windows) | `netstat -ano \| findstr 9222` (catat IPv4 `127.0.0.1` atau IPv6 `[::1]`) |
| **3** | Dapatkan IP gateway WSL baru | `ip route show default \| awk '{print $3}'` |
| **4a** | Hapus aturan proxy lama (Admin PowerShell) | `netsh interface portproxy delete v4tov4 listenport=9222 listenaddress=0.0.0.0`<br>`netsh interface portproxy delete v4tov6 listenport=9222 listenaddress=0.0.0.0` |
| **4b** | Buat aturan proxy baru (IPv4) | `netsh interface portproxy add v4tov4 listenport=9222 listenaddress=0.0.0.0 connectport=9222 connectaddress=127.0.0.1` |
| **4b** | Atau jika Chrome pakai IPv6 | `netsh interface portproxy add v4tov6 listenport=9222 listenaddress=0.0.0.0 connectport=9222 connectaddress=::1` |
| **5** | Verifikasi koneksi dari WSL | `curl http://<IP_WSL_BARU>:9222/json/version` |
| **6** | Update IP di script | Ubah `connect_over_cdp` di `run_manual_scenarios.py` dengan IP baru |
| **7** | Jalankan test | `python3 scratch/run_manual_scenarios.py` |

---

## ▶️ Cara Menjalankan Test

Setelah semua konfigurasi selesai:

```bash
python3 scratch/run_manual_scenarios.py
```

Output screenshot akan tersimpan di: **`docs/screenshot/playwright/`**

---

## 📸 Daftar File Screenshot yang Akan Dihasilkan

| No | File Screenshot | Deskripsi |
|----|----------------|-----------|
| 1 | `MN-SEC-001.png` | Redirect Guest ke halaman login |
| 2 | `MN-SEC-002-writer.png` | Writer dilarang akses `/admin/users` (403) |
| 3 | `MN-SEC-002-editor.png` | Editor dilarang akses `/admin/users` (403) |
| 4 | `MN-SEC-003-admin.png` | Admin berhasil akses manajemen user |
| 5 | `MN-SEC-004-lockout.png` | Tombol hapus admin sendiri tidak aktif |
| 6 | `MN-MOD-001-slug.png` | Auto-generate slug naskah |
| 7 | `MN-MOD-002-visible.png` | Naskah Published tampil di portal |
| 8 | `MN-MOD-002-hidden.png` | Naskah Archived tidak tampil di portal |
| 9 | `MN-WRK-001-draft.png` | Naskah baru tersimpan sebagai Draft |
| 10 | `MN-WRK-002-isolation.png` | Writer dilarang edit naskah writer lain |
| 11 | `MN-WRK-003-submitted.png` | Naskah diajukan ke editor |
| 12 | `MN-WRK-004-review.png` | Editor memulai peninjauan |
| 13 | `MN-WRK-005-validation.png` | Validasi kolom revisi kosong |
| 14 | `MN-WRK-005-success.png` | Status berubah ke Revision Requested |
| 15 | `MN-WRK-006-approved.png` | Naskah disetujui editor |
| 16 | `MN-WRK-007-final-review.png` | Final Review oleh Admin |
| 17 | `MN-WRK-008-published.png` | Naskah dipublikasi Admin |
| 18 | `MN-WRK-009-archived.png` | Naskah diarsipkan Admin |
| 19 | `MN-WRK-010-no-publish.png` | Writer tidak punya opsi Published |

---

## 🔍 Catatan Penting

1. **Script HARUS** dijalankan dari **WSL/Linux**, bukan dari Windows langsung.
2. **Chrome HARUS** berjalan di **Windows Host** dengan port debugging `9222`.
3. Setiap restart WSL, **IP gateway berubah** — harus update `connect_over_cdp` di script.
4. Folder `docs/screenshot/playwright/` akan dibuat otomatis jika belum ada.
5. Aplikasi web harus berjalan di `http://localhost:8087` sebelum test dijalankan.