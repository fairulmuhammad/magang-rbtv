# Laporan Analisis Kode Pengujian Otomatis dan Skenario Uji Manual

Dokumen ini berfungsi sebagai indeks untuk pemisahan laporan pengujian berdasarkan klasifikasi metodologis.

## Dokumen Terkait

1. [Black-box / Feature Test](blackbox-test/feature-test.md)
2. [White-box / Unit Test](whitebox-test/unit-test.md)

## Klasifikasi Penamaan Kode Uji

1. **Whitebox Testing (`WB-`)**:
   - `WB-UT-` untuk Unit Testing (menguji logika unit internal, misal model, policy, dll.).
   - `WB-PT-` untuk Path/Control Flow Testing (analisis jalur logika graf pada service).
2. **Blackbox Testing (`BB-`)**:
   - `BB-FT-` untuk Feature Testing (menguji rute HTTP, middleware, dan integrasi backend).
   - `BB-UI-` untuk UI/Antarmuka Testing (menguji visual halaman Filament CMS).
