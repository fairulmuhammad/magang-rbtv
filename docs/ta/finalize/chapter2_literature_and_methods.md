# Chapter 2 — Literature & Methods

2.0 Executive consideration (concise)

- **Focus (short):** The chapter reviews RBAC, CMS architectures, Laravel features, and testing methods (Pest PHP, Black Box Testing).
- **Gap note:** Add load-testing theory (k6) and audit-log integrity references for completeness.

---

The following is the full draft of Chapter 2 sourced from `Draft_1_Bab_2.md`.

## Literature Review

Beberapa penelitian terdahulu yang relevan dengan penelitian ini antara lain:
* **Permana et al. (2024)**: Menelaah penerapan platform CMS di Tribun News Solo yang menunjukkan bahwa CMS terintegrasi meningkatkan efisiensi operasional redaksi dan fitur pemantauan *workflow* mendukung kualitas berita [cite: 42, 44].
* **Mary dan Febriyani (2025)**: Membahas peningkatan keamanan sistem informasi berita berbasis Laravel 12 dengan RBAC, menunjukkan bahwa otorisasi berbasis peran meminimalkan risiko akses tidak sah [cite: 45, 47].
* **Firmansyah et al. (2025)**: Mengembangkan sistem administrasi berbasis web dengan RBAC menggunakan Laravel, menyimpulkan bahwa RBAC efektif membatasi hak akses sesuai peran fungsional [cite: 48, 50].
* **Yuricha dan Phan (2023)**: Menerapkan RBAC pada manajemen rantai pasok dengan Laravel dan library Spatie, membuktikan bahwa pembatasan modul relevan meningkatkan keamanan data [cite: 51, 53].
* **Nasich et al. (2025)**: Berfokus pada model RBAC granular dengan pendekatan *Scenario-Driven Role Engineering* (SDRE), yang mampu mereduksi total *permissions* hingga 43,06% [cite: 54, 55, 56].

Terdapat celah penelitian pada integrasi antara *workflow* CMS dan mekanisme RBAC, di mana penelitian sebelumnya belum menghubungkan pengaturan hak akses dengan tahapan proses kerja secara dinamis [cite: 63, 64]. Oleh karena itu, penelitian ini berfokus pada restrukturisasi CMS Kabar Jogja dengan mengintegrasikan RBAC ke dalam *workflow* redaksi [cite: 65].

## Landasan Teori

### Sistem Informasi
...

### Black Box Testing
...

### Pest Testing
...
