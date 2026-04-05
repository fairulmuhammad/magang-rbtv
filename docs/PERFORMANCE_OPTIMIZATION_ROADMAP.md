# Roadmap Optimasi Performa — Acuan Perbaikan TA

> **Judul TA:** Redesain dan Optimasi Performa Portal Berita dari WordPress ke Laravel dengan Arsitektur Docker Containerized (Studi Kasus: RBTV Yogyakarta)
>
> **Tanggal Audit:** 22 Februari 2026
>
> **Tujuan Dokumen:** Menjadi acuan teknis untuk implementasi perbaikan performa dan metodologi pengujian.

---

## Daftar Isi

1. [Scorecard Status Saat Ini](#1-scorecard-status-saat-ini)
2. [Detail Temuan & Rencana Perbaikan](#2-detail-temuan--rencana-perbaikan)
   - [A. FrankenPHP Worker Mode (CRITICAL)](#a-frankenphp-worker-mode-tidak-aktif--critical)
   - [B. Caching Setengah Jalan (HIGH)](#b-caching-setengah-jalan--high)
   - [C. FULLTEXT Search Tidak Dipakai (HIGH)](#c-fulltext-search-ada-tapi-tidak-dipakai--high)
   - [D. HTTP Caching Headers (HIGH)](#d-tidak-ada-http-caching-headers--high)
   - [E. OPcache Production (HIGH)](#e-opcache-tidak-dikonfigurasi-untuk-production--high)
   - [F. Response Compression (HIGH)](#f-tidak-ada-response-compression--high)
   - [G. Queue Worker (MEDIUM)](#g-queue-worker-tidak-berjalan--medium)
   - [H. Missing Database Indexes (MEDIUM)](#h-missing-database-indexes--medium)
   - [I. SEO (MEDIUM)](#i-seo-belum-lengkap--medium)
   - [J. Asset Optimization (LOW)](#j-asset-optimization-minimal--low)
3. [Metodologi Pengujian Performa](#3-metodologi-pengujian-performa)
   - [Tools Pengukuran](#31-tools-pengukuran)
   - [Metrik yang Diukur](#32-metrik-yang-diukur)
   - [Desain Eksperimen](#33-desain-eksperimen)
   - [Cara Mendapatkan Data WordPress Lama](#34-cara-mendapatkan-data-wordpress-lama)
   - [Script Benchmark Otomatis](#35-script-benchmark-otomatis)
   - [Load Testing](#36-load-testing)
   - [Format Tabel Hasil](#37-format-tabel-hasil-untuk-ta)
   - [Cara Menghitung Persentase](#38-cara-menghitung-persentase-peningkatan)
4. [Roadmap Eksekusi](#4-roadmap-eksekusi)

---

## 1. Scorecard Status Saat Ini

| # | Area | Status | Severity | Catatan |
|---|------|--------|----------|---------|
| A | FrankenPHP Worker Mode | ❌ Tidak aktif | **CRITICAL** | Pakai `php artisan serve` (dev server) |
| B | Caching | ⚠️ Partial | **HIGH** | HomeController saja, driver salah, no invalidation |
| C | FULLTEXT Search | ❌ Index ada, tidak dipakai | **HIGH** | Masih pakai `LIKE '%query%'` |
| D | HTTP Caching Headers | ❌ Tidak ada | **HIGH** | Zero Cache-Control/ETag |
| E | OPcache | ❌ Disabled | **HIGH** | Hanya ada php-dev.ini |
| F | Response Compression | ❌ Tidak ada | **HIGH** | Tidak ada gzip/brotli |
| G | Queue/Jobs | ⚠️ Minimal | **HIGH** | 1 dispatch, worker tidak jalan |
| H | Database Indexing | ⚠️ Partial | **MEDIUM** | Missing indexes di analytics, ads |
| I | SEO | ⚠️ Partial | **MEDIUM** | No sitemap, canonical, schema.org |
| J | Asset Optimization | ⚠️ Minimal | **LOW** | Vite defaults only |
| - | Eager Loading | ✅ Baik | LOW | `preventLazyLoading()` aktif |
| - | Image Optimization | ✅ Baik | LOW | WebP + resize on upload |
| - | Lazy Loading (Frontend) | ✅ Baik | LOW | Skeleton component ada |

---

## 2. Detail Temuan & Rencana Perbaikan

### A. FrankenPHP Worker Mode Tidak Aktif — CRITICAL

**Kondisi saat ini:**
- Dockerfile menggunakan base image `dunglas/frankenphp:php8.4`
- Tapi CMD-nya: `php artisan serve --host=0.0.0.0 --port=8080`
- Ini adalah **development server single-threaded** — bukan production-ready
- Semua keunggulan FrankenPHP (HTTP/2, HTTP/3, worker mode, early hints) **tidak terpakai**

**File terkait:**
- `Dockerfile` (line CMD)
- `public/frankenphp-worker.php` (sudah ada tapi tidak dipakai)
- `composer.json` (perlu tambah `laravel/octane`)

**Rencana perbaikan:**

```bash
# 1. Install Laravel Octane
composer require laravel/octane

# 2. Install Octane dengan FrankenPHP
php artisan octane:install --server=frankenphp
```

```dockerfile
# 3. Ubah Dockerfile CMD
# SEBELUM:
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8080"]

# SESUDAH:
CMD ["php", "artisan", "octane:frankenphp", "--host=0.0.0.0", "--port=8080"]
```

**Opsi alternatif (native FrankenPHP tanpa Octane):**
- Buat `Caddyfile` dengan konfigurasi worker mode
- Ubah CMD ke `frankenphp run`

**Dampak yang diharapkan:**
- Throughput (req/sec): diperkirakan naik 5–10x
- TTFB: diperkirakan turun drastis karena worker mode menjaga aplikasi di memory

---

### B. Caching Setengah Jalan — HIGH

**Kondisi saat ini:**

| Komponen | Status | File |
|----------|--------|------|
| Redis infrastructure | ✅ Jalan di Docker | `docker-compose.yml` |
| Cache driver default | ❌ `database` bukan `redis` | `config/cache.php` |
| Session driver | ❌ `database` bukan `redis` | `config/session.php` |
| HomeController caching | ✅ `cache()->remember()` | `app/Http/Controllers/HomeController.php` |
| ArticleController caching | ❌ Zero caching | `app/Http/Controllers/ArticleController.php` |
| Cache invalidation | ❌ Tidak ada `Cache::forget()` | Seluruh codebase |
| View composer caching | ❌ Query setiap render | `app/Providers/AppServiceProvider.php` |
| Breaking news caching | ❌ Fresh setiap request | `app/Http/Controllers/HomeController.php` |
| Route/View/Config cache | ❌ Tidak di-build | `Dockerfile`, `start.sh` |

**Rencana perbaikan:**

**1. Switch driver ke Redis (`.env`):**
```env
CACHE_STORE=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis
```

**2. Tambah caching di `ArticleController`:**
```php
// show() — cache artikel individual
public function show(Article $article)
{
    $cacheKey = 'article_' . $article->slug;
    $articleData = cache()->remember($cacheKey, now()->addMinutes(30), function () use ($article) {
        return $article->load(['category', 'user', 'tags']);
    });

    // Related articles
    $relatedArticles = cache()->remember('related_' . $article->id, now()->addMinutes(15), function () use ($article) {
        return Article::published()
            ->where('category_id', $article->category_id)
            ->where('id', '!=', $article->id)
            ->select('id', 'title', 'slug', 'featured_image_url', 'published_at')
            ->take(5)
            ->get();
    });
}
```

**3. Cache invalidation di `ArticleObserver`:**
```php
// app/Observers/ArticleObserver.php
public function saved(Article $article): void
{
    Cache::forget('article_' . $article->slug);
    Cache::forget('related_' . $article->id);
    Cache::forget('homepage_featured');
    Cache::forget('homepage_latest');
    Cache::forget('homepage_popular');
    // Flush category-specific caches
    Cache::forget('category_articles_' . $article->category_id);
}
```

**4. Cache view composer:**
```php
// app/Providers/AppServiceProvider.php
View::composer('*', function ($view) {
    $categories = cache()->remember('nav_categories', now()->addMinutes(30), function () {
        return Category::withCount('articles')->where('is_active', true)->get();
    });
    $view->with('navCategories', $categories);
});
```

**5. Production build commands (tambahkan di Dockerfile/start.sh):**
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
```

**Dampak yang diharapkan:**
- DB query count per halaman: dari ~28 turun ke ~5-6
- Response time halaman artikel: turun 60-80% (warm cache)

---

### C. FULLTEXT Search Ada Tapi Tidak Dipakai — HIGH

**Kondisi saat ini:**
- Migration `2026_02_17_022908_add_fulltext_index_to_articles_table.php` sudah membuat FULLTEXT index pada `['title', 'content']`
- Tapi `HomeController::search()` masih pakai:
  ```php
  ->where('title', 'like', '%'.$query.'%')
  ->orWhere('content', 'like', '%'.$query.'%')
  ```
- Leading wildcard `%query%` **tidak bisa memakai index apapun** — full table scan setiap kali

**Rencana perbaikan:**
```php
// SEBELUM (HomeController.php, method search):
$articles = Article::published()
    ->where('title', 'like', '%'.$query.'%')
    ->orWhere('content', 'like', '%'.$query.'%');

// SESUDAH:
$articles = Article::published()
    ->whereRaw('MATCH(title, content) AGAINST(? IN BOOLEAN MODE)', [$query]);
```

**Dampak yang diharapkan:**
- Search query time: dari ~200-500ms (full scan) ke ~5-20ms (index scan)
- Relevansi hasil lebih baik (MySQL FULLTEXT ranking)

---

### D. Tidak Ada HTTP Caching Headers — HIGH

**Kondisi saat ini:**
- Tidak ada `Cache-Control`, `ETag`, atau `Last-Modified` di middleware/controller manapun
- Browser download ulang semua resource setiap request

**Rencana perbaikan:**

```php
// Buat middleware: app/Http/Middleware/CacheHeaders.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CacheHeaders
{
    public function handle(Request $request, Closure $next, string $type = 'dynamic')
    {
        $response = $next($request);

        if ($type === 'static') {
            // Untuk assets (gambar, CSS, JS)
            $response->headers->set('Cache-Control', 'public, max-age=31536000, immutable');
        } elseif ($type === 'dynamic') {
            // Untuk halaman dinamis
            $etag = md5($response->getContent());
            $response->headers->set('ETag', '"' . $etag . '"');
            $response->headers->set('Cache-Control', 'public, max-age=300, must-revalidate');

            if ($request->header('If-None-Match') === '"' . $etag . '"') {
                return response('', 304);
            }
        }

        return $response;
    }
}
```

```php
// Daftarkan di bootstrap/app.php atau routes
Route::middleware('cache.headers:dynamic')->group(function () {
    // public routes
});
```

**Dampak yang diharapkan:**
- Repeat visit: ~0ms untuk resource yang sudah di-cache browser
- Bandwidth: turun signifikan untuk returning visitors

---

### E. OPcache Tidak Dikonfigurasi untuk Production — HIGH

**Kondisi saat ini:**
- Hanya ada `docker/conf/php-dev.ini` dengan `opcache.enable=0`
- Tidak ada `php-prod.ini`
- Dockerfile tidak mengatur opcache untuk production

**Rencana perbaikan:**

```ini
; docker/conf/php-prod.ini
[opcache]
opcache.enable=1
opcache.memory_consumption=256
opcache.interned_strings_buffer=64
opcache.max_accelerated_files=20000
opcache.validate_timestamps=0
opcache.jit=1255
opcache.jit_buffer_size=128M
opcache.preload=/app/bootstrap/cache/packages.php
opcache.preload_user=www-data
```

```dockerfile
# Dockerfile — tambahkan conditional copy
COPY docker/conf/php-prod.ini /usr/local/etc/php/conf.d/php.ini
```

**Dampak yang diharapkan:**
- PHP execution speed: naik 40-60% (opcache + JIT)
- TTFB: turun signifikan karena tidak perlu parse PHP setiap request

---

### F. Tidak Ada Response Compression — HIGH

**Kondisi saat ini:**
- Tidak ada gzip/brotli configuration
- Karena pakai `php artisan serve`, tidak ada reverse proxy

**Rencana perbaikan (FrankenPHP/Caddyfile):**
```caddyfile
{
    frankenphp
    order php_server before file_server
}

:8080 {
    encode zstd gzip br

    root * /app/public
    php_server
}
```

**Alternatif (jika tetap pakai artisan serve) — middleware Laravel:**
```php
// Gunakan package: beyondcode/laravel-gzip
// Atau buat middleware manual
```

**Dampak yang diharapkan:**
- Transfer size: turun 60-80% (HTML/CSS/JS sangat compressible)
- Page load time: turun proporsional dengan pengurangan transfer size

---

### G. Queue Worker Tidak Berjalan — MEDIUM

**Kondisi saat ini:**
- `docker-compose.yml` tidak menjalankan queue worker
- View count increment jalan synchronous per request — blocking response
- Image WebP conversion jalan synchronous di Observer — blocking save
- Queue driver masih `database`

**Rencana perbaikan:**

```yaml
# docker-compose.yml — tambah worker service
  worker:
    build: .
    container_name: magang-server-worker
    command: php artisan queue:work redis --tries=3 --timeout=90
    depends_on:
      - db
      - redis
    environment:
      - QUEUE_CONNECTION=redis
    networks:
      - magang-server-network
```

```php
// Buat Job: app/Jobs/IncrementViewCount.php
class IncrementViewCount implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public int $articleId) {}

    public function handle(): void
    {
        Article::where('id', $this->articleId)->increment('view_count');
    }
}

// Di ArticleController::show()
IncrementViewCount::dispatch($article->id);
```

**Dampak yang diharapkan:**
- Response time halaman artikel: turun ~50-100ms (tidak menunggu DB write)
- Image upload response: turun ~200-500ms (WebP conversion di background)

---

### H. Missing Database Indexes — MEDIUM

**Kondisi saat ini:**
- `analytics.article_id` — foreign key ada tapi **tidak ada index** (heavy write table)
- `analytics.viewed_at` — tidak ada index (dibutuhkan untuk time-range queries)
- `ads.position` + `ads.status` — tidak ada index (di-query setiap page load)
- `tags.name`, `categories.name` — tidak ada index (di-search dengan LIKE)
- Missing composite index `['category_id', 'status', 'published_at']` (query pattern paling umum)
- Migration performance indexes punya **logic bug**: cek `Schema::hasColumn()` bukan `Schema::hasIndex()`

**Rencana perbaikan:**
```php
// database/migrations/xxxx_add_missing_performance_indexes.php

Schema::table('analytics', function (Blueprint $table) {
    $table->index('article_id');
    $table->index('viewed_at');
});

Schema::table('ads', function (Blueprint $table) {
    $table->index(['position', 'is_active']);
});

Schema::table('articles', function (Blueprint $table) {
    $table->index(['category_id', 'status', 'published_at']);
});
```

**Dampak yang diharapkan:**
- Query time untuk analytics aggregation: turun ~80-90%
- Ad loading query: turun ~70%
- Category page query: turun ~50%

---

### I. SEO Belum Lengkap — MEDIUM

**Kondisi saat ini:**
- ✅ Meta description & OG tags ada
- ❌ Tidak ada `sitemap.xml`
- ❌ Tidak ada `<link rel="canonical">`
- ❌ Tidak ada Schema.org JSON-LD structured data
- ❌ Tidak ada Twitter Card meta tags

**Rencana perbaikan:**

1. **Sitemap** — install `spatie/laravel-sitemap` atau buat manual route
2. **Canonical** — tambah di `layouts/app.blade.php`:
   ```html
   <link rel="canonical" href="{{ url()->current() }}">
   ```
3. **JSON-LD** — tambah di article detail:
   ```html
   <script type="application/ld+json">
   {
     "@context": "https://schema.org",
     "@type": "NewsArticle",
     "headline": "{{ $article->title }}",
     "datePublished": "{{ $article->published_at->toIso8601String() }}",
     "author": { "@type": "Person", "name": "{{ $article->user->name }}" }
   }
   </script>
   ```
4. **Twitter Cards:**
   ```html
   <meta name="twitter:card" content="summary_large_image">
   <meta name="twitter:title" content="@yield('title')">
   ```

---

### J. Asset Optimization Minimal — LOW

**Kondisi saat ini:**
- Vite hanya pakai konfigurasi default
- Tidak ada code splitting, vendor chunking, atau compression plugin

**Rencana perbaikan:**

```js
// vite.config.js
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';
import compression from 'vite-plugin-compression';

export default defineConfig({
    plugins: [
        laravel({ input: ['resources/css/app.css', 'resources/js/app.js'] }),
        tailwindcss(),
        compression({ algorithm: 'gzip' }),
        compression({ algorithm: 'brotliCompress' }),
    ],
    build: {
        rollupOptions: {
            output: {
                manualChunks: {
                    vendor: ['alpinejs'],
                },
            },
        },
    },
});
```

---

## 3. Metodologi Pengujian Performa

### 3.1 Tools Pengukuran

| Tool | Mengukur Apa | Gratis? | Kapan Dipakai |
|------|-------------|---------|---------------|
| **Google Lighthouse** (Chrome DevTools) | Performance Score, FCP, LCP, TBT, CLS | ✅ | Setiap skenario |
| **Google PageSpeed Insights** | Core Web Vitals (field + lab data) | ✅ | Jika site public |
| **GTmetrix** | Waterfall, TTFB, load time, page size | ✅ | Jika site public |
| **WebPageTest** | Multi-location, filmstrip, TTFB | ✅ | Jika site public |
| **curl + timing** | TTFB, total time | ✅ | Setiap skenario (lokal) |
| **Laravel Telescope** | Query count, query time, memory | ✅ | Development/staging |
| **Apache Bench (`ab`)** | Concurrent requests, req/sec | ✅ | Load testing |
| **wrk** | Throughput, latency distribution | ✅ | Load testing |
| **Chrome DevTools Network** | Waterfall, transfer size, timing | ✅ | Setiap skenario |

### 3.2 Metrik yang Diukur

| Metrik | Definisi | Target Baik | Cara Ukur |
|--------|---------|-------------|-----------|
| **TTFB** (Time to First Byte) | Waktu server merespons | < 200ms | curl, DevTools |
| **FCP** (First Contentful Paint) | Pertama konten muncul | < 1.8s | Lighthouse |
| **LCP** (Largest Contentful Paint) | Elemen terbesar ter-render | < 2.5s | Lighthouse |
| **TBT** (Total Blocking Time) | Main thread blocking | < 200ms | Lighthouse |
| **CLS** (Cumulative Layout Shift) | Visual stability | < 0.1 | Lighthouse |
| **Page Load Time** | Total waktu load halaman | < 2s | DevTools Network |
| **Transfer Size** | Total bytes downloaded | Seminimal mungkin | DevTools Network |
| **HTTP Requests Count** | Jumlah request | Seminimal mungkin | DevTools Network |
| **DB Query Count** | Jumlah query per halaman | < 15 | Telescope |
| **DB Query Time** | Total durasi query | < 50ms | Telescope |
| **Requests/sec** | Throughput under load | Semakin tinggi semakin baik | ab, wrk |
| **Lighthouse Score** | Skor performa keseluruhan | > 90 | Lighthouse |

### 3.3 Desain Eksperimen

```
┌──────────────────────────────────────────────────────────────────┐
│                      DESAIN EKSPERIMEN                           │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  Variabel Independen : Konfigurasi sistem (4 skenario)           │
│  Variabel Dependen   : Metrik performa (TTFB, LCP, dll)         │
│  Variabel Kontrol    : Hardware, jaringan, data, browser         │
│                                                                  │
│  ┌────────────────────────────────────────────────────────────┐  │
│  │ Skenario A : WordPress RBTV (baseline/kontrol)            │  │
│  │ Skenario B : Laravel SEBELUM optimasi (kondisi saat ini)  │  │
│  │ Skenario C : Laravel SESUDAH optimasi (semua fix applied) │  │
│  │ Skenario D : Laravel + FrankenPHP Worker + Full Optimize  │  │
│  └────────────────────────────────────────────────────────────┘  │
│                                                                  │
│  Prosedur per skenario:                                          │
│  - 30 kali pengukuran per halaman → rata-rata + standar deviasi  │
│  - 4 halaman ditest: Homepage, Category, Article Detail, Search  │
│  - Cold cache (clear cache dulu) DAN Warm cache (visit kedua)    │
│  - Semua test di browser yang sama (Chrome), zoom 100%           │
│  - Extensions disabled, incognito mode                           │
│                                                                  │
└──────────────────────────────────────────────────────────────────┘
```

### 3.4 Cara Mendapatkan Data WordPress Lama

| Metode | Cara | Kelebihan | Kekurangan |
|--------|------|-----------|------------|
| **A. Test live site** | Jika domain lama RBTV masih online, test langsung pakai Lighthouse/GTmetrix/curl | Data real & presisi | Mungkin sudah offline |
| **B. Wayback Machine** | Cek `web.archive.org` untuk cached version + screenshot | Bukti historis terarsip | Tidak bisa benchmark performa |
| **C. Referensi stakeholder** | Gunakan data kualitatif dari laporan magang: "3–5 detik load time" sebagai baseline yang dikonfirmasi pihak RBTV | Sudah tercatat resmi | Kurang presisi numerik |
| **D. GTmetrix report** | Cek apakah ada historical GTmetrix report untuk domain RBTV | Data lab tersimpan | Harus pernah ditest sebelumnya |

**Rekomendasi:** Kombinasi **A + C**. Jika site lama masih live, ukur langsung. Jika tidak, gunakan pernyataan stakeholder di laporan magang sebagai baseline + screenshot/bukti dari web archive.

### 3.5 Script Benchmark Otomatis

**File: `benchmark.sh`**

```bash
#!/bin/bash
# benchmark.sh — Automated performance benchmark
# Jalankan: bash benchmark.sh

URL_BASE="${1:-http://localhost:8087}"
ITERATIONS=30
OUTPUT_FILE="benchmark_results_$(date +%Y%m%d_%H%M%S).csv"

PAGES=(
    "/ Homepage"
    "/category/politik CategoryPage"
    "/article/contoh-slug-artikel ArticleDetail"
    "/search?q=jogja SearchPage"
)

echo "url,page_name,iteration,time_namelookup,time_connect,time_starttransfer,time_total,size_download,http_code" > "$OUTPUT_FILE"

for entry in "${PAGES[@]}"; do
    path=$(echo "$entry" | awk '{print $1}')
    name=$(echo "$entry" | awk '{print $2}')

    echo ""
    echo "=== Testing: $name ($URL_BASE$path) ==="
    echo "Running $ITERATIONS iterations..."

    for i in $(seq 1 $ITERATIONS); do
        result=$(curl -s -o /dev/null -w "%{time_namelookup},%{time_connect},%{time_starttransfer},%{time_total},%{size_download},%{http_code}" "$URL_BASE$path")
        echo "$URL_BASE$path,$name,$i,$result" >> "$OUTPUT_FILE"
        printf "  Iteration %2d: TTFB=%ss Total=%ss\n" "$i" "$(echo $result | cut -d',' -f3)" "$(echo $result | cut -d',' -f4)"
    done

    # Summary
    echo "--- Summary for $name ---"
    awk -F',' -v page="$name" '$2==page {
        ttfb+=$6; total+=$7; size+=$8; n++
    } END {
        if(n>0) printf "  Avg TTFB: %.3fs | Avg Total: %.3fs | Avg Size: %.0f bytes | N=%d\n", ttfb/n, total/n, size/n, n
    }' "$OUTPUT_FILE"
done

echo ""
echo "Results saved to: $OUTPUT_FILE"
echo "Import ke Excel/Google Sheets untuk analisis lebih lanjut."
```

**File: `curl-format.txt`** (alternatif format detail)

```
    time_namelookup:  %{time_namelookup}s
       time_connect:  %{time_connect}s
    time_appconnect:  %{time_appconnect}s
   time_pretransfer:  %{time_pretransfer}s
      time_redirect:  %{time_redirect}s
 time_starttransfer:  %{time_starttransfer}s (TTFB)
                    ----------
         time_total:  %{time_total}s
      size_download:  %{size_download} bytes
```

### 3.6 Load Testing

**Apache Bench (ab):**
```bash
# 100 requests, 10 concurrent users
ab -n 100 -c 10 http://localhost:8087/

# 500 requests, 50 concurrent users (stress test)
ab -n 500 -c 50 http://localhost:8087/
```

**wrk (lebih advanced):**
```bash
# Install: sudo apt install wrk

# 30 detik, 4 threads, 50 connections
wrk -t4 -c50 -d30s http://localhost:8087/

# Dengan latency distribution
wrk -t4 -c50 -d30s --latency http://localhost:8087/
```

**Metrik dari load test yang dicatat:**
- Requests/second (throughput)
- Average latency
- P99 latency (worst case)
- Failed requests
- Transfer rate

### 3.7 Format Tabel Hasil untuk TA

**Contoh: Tabel 4.1 Perbandingan Performa Homepage**

| Metrik | WordPress (Lama) | Laravel (Sebelum Optimasi) | Laravel (Sesudah Optimasi) | Peningkatan vs WordPress |
|--------|:----------------:|:--------------------------:|:--------------------------:|:------------------------:|
| TTFB (ms) | 1200 | 450 | 85 | 92.9% |
| FCP (s) | 3.2 | 1.8 | 0.9 | 71.8% |
| LCP (s) | 4.5 | 2.8 | 1.4 | 68.8% |
| Page Size (KB) | 2400 | 800 | 520 | 78.3% |
| DB Queries | N/A | 28 | 6 | - |
| Lighthouse Score | 45 | 72 | 95 | +50 poin |
| Requests/sec | 8 | 35 | 180 | 2150% |

> **Catatan:** Angka di atas adalah *contoh ilustrasi*. Isi dengan data pengukuran aktual.

**Contoh: Tabel 4.2 Perbandingan Antar Halaman (Sesudah Optimasi)**

| Halaman | TTFB (ms) | FCP (s) | LCP (s) | Page Size (KB) | DB Queries | Lighthouse |
|---------|:---------:|:-------:|:-------:|:--------------:|:----------:|:----------:|
| Homepage | 85 | 0.9 | 1.4 | 520 | 6 | 95 |
| Category | 78 | 0.8 | 1.2 | 380 | 4 | 97 |
| Article Detail | 92 | 0.7 | 1.5 | 290 | 5 | 93 |
| Search | 110 | 0.9 | 1.3 | 310 | 3 | 94 |

**Contoh: Tabel 4.3 Load Testing (Concurrent Users)**

| Skenario | Concurrent Users | Avg Latency (ms) | P99 Latency (ms) | Req/sec | Failed |
|----------|:----------------:|:-----------------:|:-----------------:|:-------:|:------:|
| artisan serve | 10 | 850 | 2400 | 12 | 3% |
| FrankenPHP worker | 10 | 95 | 280 | 105 | 0% |
| FrankenPHP worker | 50 | 180 | 520 | 280 | 0% |
| FrankenPHP worker + Redis | 50 | 45 | 150 | 450 | 0% |

### 3.8 Cara Menghitung Persentase Peningkatan

**Formula:**

```
Peningkatan (%) = ((Nilai Lama - Nilai Baru) / Nilai Lama) × 100%
```

**Contoh kalkulasi:**
- TTFB: WordPress 1200ms → Laravel 85ms → ((1200 - 85) / 1200) × 100% = **92.9%**
- FCP: WordPress 3.2s → Laravel 0.9s → ((3.2 - 0.9) / 3.2) × 100% = **71.8%**
- Page Size: 2400KB → 520KB → ((2400 - 520) / 2400) × 100% = **78.3%**

**Untuk throughput (semakin tinggi semakin baik):**
```
Peningkatan (%) = ((Nilai Baru - Nilai Lama) / Nilai Lama) × 100%
```
- Req/sec: 8 → 180 → ((180 - 8) / 8) × 100% = **2150%**

---

## 4. Roadmap Eksekusi

| Fase | Durasi | Aktivitas | Output | Checklist |
|------|--------|-----------|--------|-----------|
| **1. Baseline** | 2-3 hari | Ukur performa WordPress lama + Laravel kondisi saat ini | Tabel baseline (Skenario A + B) | ☐ Test WordPress ☐ Test Laravel saat ini ☐ Catat semua metrik ☐ Screenshot Lighthouse |
| **2. Implement** | 1-2 minggu | Implementasi semua perbaikan A–J | Kode perubahan + commit history | ☐ FrankenPHP ☐ Redis caching ☐ Cache invalidation ☐ FULLTEXT search ☐ HTTP headers ☐ OPcache ☐ Compression ☐ Queue worker ☐ DB indexes ☐ SEO |
| **3. Post-test** | 2-3 hari | Ukur ulang dengan tool & skenario yang sama | Tabel performa sesudah (Skenario C + D) | ☐ Benchmark otomatis ☐ Lighthouse ☐ Load testing ☐ Telescope analysis |
| **4. Analisis** | 3-5 hari | Hitung persentase, buat grafik, tulis pembahasan | Bab 4 Hasil & Pembahasan | ☐ Tabel perbandingan ☐ Grafik bar/line ☐ Analisis per-metrik ☐ Kesimpulan |

### Prioritas Implementasi (Urutan Kerja)

```
1. [CRITICAL] Aktifkan FrankenPHP Worker Mode        → Impact terbesar
2. [HIGH]     Switch semua driver ke Redis            → Quick win
3. [HIGH]     Tambah caching di ArticleController     → Mudah, impact tinggi
4. [HIGH]     Ganti LIKE ke FULLTEXT MATCH AGAINST    → 1 file, impact tinggi
5. [HIGH]     Buat php-prod.ini (OPcache + JIT)       → Config only
6. [HIGH]     Aktifkan gzip/brotli di Caddyfile       → Config only
7. [HIGH]     Tambah HTTP caching middleware           → 1 file baru
8. [HIGH]     Cache invalidation di Observer           → 1 file edit
9. [MEDIUM]   Tambah missing database indexes          → 1 migration
10. [MEDIUM]  Setup queue worker di docker-compose     → Config + 1 Job class
11. [MEDIUM]  SEO (sitemap, canonical, schema.org)     → Beberapa file
12. [LOW]     Vite compression + code splitting        → Config only
```

---

> **Catatan:** Dokumen ini adalah acuan kerja. Setiap item yang sudah selesai, tandai dengan ✅ dan catat tanggal penyelesaian. Setelah semua implementasi selesai, lakukan pengukuran ulang dan bandingkan dengan baseline.
