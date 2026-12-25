# BLOCKCIPHER LAB

> *"Explore, Encrypt, Decrypt, and Compare Block Cipher Algorithms."*

**BLOCKCIPHER LAB** adalah aplikasi laboratorium pembelajaran dan simulasi kriptografi berbasis web yang mengintegrasikan tiga algoritma *block cipher* simetris — **AES-128**, **DES**, dan **Triple DES (3DES)** — ke dalam satu platform Laravel modern berdasarkan tiga jurnal penelitian **JIKUM (Jurnal Ilmu Komputer, Universitas Malikussaleh)**.

---

## Fitur Utama

1. **Dashboard** — Ringkasan arsitektur ketiga algoritma, ukuran blok, panjang kunci, status keamanan, dan penjelasan singkat block cipher.
2. **Simulasi AES-128 (Mode CBC)** — Enkripsi/dekripsi sesungguhnya dengan kunci 128-bit (16 byte), IV acak 16 byte, padding PKCS7, output Base64(`IV + Ciphertext`), opsi autentikasi **HMAC-SHA256 (Encrypt-then-MAC)**, sampel teks jurnal, serta visualisasi putaran Rijndael (`SubBytes`, `ShiftRows`, `MixColumns`, `AddRoundKey`).
3. **Simulasi DES (Mode CBC Simulasi)** — Implementasi blok 64-bit, kunci efektif 56-bit (8 byte eksternal), 16 putaran Feistel via `phpseclib3`, visualisasi jaringan Feistel, rumus `Li = Ri-1` & `Ri = Li-1 ⊕ f(Ri-1, Ki)`, serta **verifikasi live contoh baku Jurnal 1** (`M = 0123456789ABCDEF`, `K = 133457799BBCDFF1` → `C = 85E813540F0AB405`).
4. **Simulasi Triple DES / 3DES (Skema EDE)** — Mendukung varian **2-Key** (`K3 = K1`, 112-bit teoritis) dan **3-Key** (168-bit teoritis, efektif 112-bit akibat *Meet-in-the-Middle*), total 48 putaran DES, visualisasi alur EDE dan dekripsi terbalik (DED), serta penjelasan kerentanan *Sweet32* dan status *deprecated* NIST (2023).
5. **Compare Algorithms (Pengujian Aktual)** — Tabel perbandingan spesifikasi plus pengujian langsung menggunakan plaintext yang sama, pencatatan waktu aktual berbasis `hrtime(true)`, verifikasi kecocokan dekripsi, serta grafik interaktif **Chart.js**.
6. **Learn Block Cipher** — Panduan pemula berbahasa Indonesia lengkap dengan ilustrasi alur enkripsi/dekripsi, perbandingan *block cipher* vs *stream cipher*, dan evolusi DES → 3DES → AES.
7. **About Research** — Ringkasan terverifikasi dari ketiga jurnal penelitian JIKUM Universitas Malikussaleh, keterkaitan antar penelitian, tabel referensi literatur (Jurnal 1), serta catatan keputusan teknis.

---

## Teknologi

- **Backend**: Laravel 13 (PHP 8.4)
- **Frontend**: Laravel Blade, Tailwind CSS v4, Vite, JavaScript, Chart.js
- **Cryptography**:
  - `AES-128-CBC`: PHP OpenSSL (`aes-128-cbc`)
  - `DES-CBC` & `3DES-EDE-CBC`: `phpseclib/phpseclib` v3 (`3.0.*`) — menjamin kompatibilitas lintas platform pada OpenSSL 3 yang menonaktifkan `des-cbc` secara default
- **Database**: Stateless secara default (SQLite / file driver); konfigurasi MySQL tersedia pada `.env.example`
- **Testing**: PHPUnit 12
- **Deployment**: Docker (`Dockerfile`), Render (`render.yaml`), Railway (`railway.json`)

---

## Arsitektur & Struktur Proyek

```text
app/
├── Exceptions/CipherException.php
├── Http/
│   ├── Controllers/
│   │   ├── AesController.php
│   │   ├── ComparisonController.php
│   │   ├── DashboardController.php
│   │   ├── DesController.php
│   │   ├── PageController.php
│   │   └── TripleDesController.php
│   ├── Middleware/SecurityHeaders.php
│   └── Requests/
│       ├── CompareRequest.php
│       ├── DecryptRequest.php
│       └── EncryptRequest.php
└── Services/
    ├── Concerns/HandlesCipherKeys.php
    ├── AesEncryptionService.php
    ├── AlgorithmComparisonService.php
    ├── DesEncryptionService.php
    └── TripleDesEncryptionService.php
```

---

## Keamanan Aplikasi

- Plaintext dan secret key **tidak pernah disimpan ke database** maupun dicatat ke log server.
- Seluruh endpoint API dilindungi **CSRF protection Laravel**, validasi ketat `FormRequest`, dan **rate limiting** (`throttle:60,1`).
- IV selalu dibangkitkan dengan CSPRNG (`random_bytes()`).
- Menyediakan autentikasi **HMAC-SHA256 (Encrypt-then-MAC)** opsional karena mode CBC tidak memberikan jaminan integritas secara otomatis.
- Dilengkapi HTTP security headers (`X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`, dan `Cache-Control: no-store` untuk `/api/*`).
- Peringatan eksplisit bahwa **DES** dan **3DES** hanya ditujukan untuk simulasi & pembelajaran, bukan perlindungan data produksi.

---

## Instalasi & Menjalankan Secara Lokal

Prasyarat: PHP ≥ 8.3 (dengan `openssl`, `mbstring`, `zip`, `pdo_sqlite`), Composer, Node.js ≥ 20, npm.

```bash
# 1. Clone repository
git clone <URL_REPO_GITHUB_ANDA>
cd blockcipher-lab

# 2. Pasang dependency PHP dan JavaScript
composer install
npm install

# 3. Salin environment file dan generate APP_KEY
cp .env.example .env
php artisan key:generate

# Untuk pengembangan lokal HTTP, ubah di .env:
# APP_ENV=local
# APP_DEBUG=true
# APP_URL=http://127.0.0.1:8000
# SESSION_SECURE_COOKIE=false

# 4. Build asset frontend
npm run build

# 5. Jalankan server lokal
php artisan serve
```

Buka `http://127.0.0.1:8000` di browser.

---

## Menjalankan Pengujian Otomatis

```bash
php artisan test
```

Pengujian mencakup:
- Round-trip enkripsi/dekripsi AES-128 (teks pendek, campuran huruf, angka, karakter khusus, unicode, multi-blok).
- Keacakan IV (plaintext sama → ciphertext berbeda).
- Format kunci Text & Hex serta validasi panjang kunci.
- Deteksi manipulasi ciphertext menggunakan HMAC-SHA256.
- Verifikasi contoh baku DES Jurnal 1 (`0123456789ABCDEF` + `133457799BBCDFF1` = `85E813540F0AB405`).
- Varian 2-Key dan 3-Key 3DES serta ekuivalensi manual blok tunggal EDE `E(K3, D(K2, E(K1, P)))`.
- Seluruh 7 halaman web (`HTTP 200` + header keamanan) dan seluruh alur API JSON.

---

## Deployment Online (Render / Railway dengan Docker)

### 1. Push ke GitHub
```bash
git remote add origin https://github.com/<username>/blockcipher-lab.git
git branch -M main
git push -u origin main
```

> Pastikan file `.env` tidak pernah di-commit ke repository GitHub.

### 2. Deploy ke Render
1. Buka dashboard Render → **New** → **Blueprint**.
2. Hubungkan repository GitHub `blockcipher-lab`.
3. Render otomatis membaca `render.yaml` dan `Dockerfile`, termasuk menghasilkan `APP_KEY` secara aman serta health check `/up`.
4. Setelah build selesai, akses URL publik HTTPS dari Render dan uji seluruh halaman serta tombol enkripsi/dekripsi.

### 3. Deploy ke Railway
1. Buka Railway → **New Project** → **Deploy from GitHub Repo**.
2. Pilih repository `blockcipher-lab` (otomatis mendeteksi `Dockerfile` dan `railway.json`).
3. Tambahkan environment variables berikut di tab **Variables**:
   - `APP_NAME=BLOCKCIPHER LAB`
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_LOCALE=id`
   - `APP_KEY=base64:...` (hasil `php artisan key:generate --show`)
   - `DB_CONNECTION=sqlite`
   - `SESSION_DRIVER=file`
   - `SESSION_ENCRYPT=true`
   - `SESSION_SECURE_COOKIE=true`
   - `CACHE_STORE=file`
   - `LOG_CHANNEL=stderr`
4. Generate Public Domain HTTPS dari menu **Settings** → **Networking**.

---

## Sumber Jurnal Penelitian

1. **Azimah, N., Az Zuhra, F., Hasibuan, N. H., Syaf, R. N., Salsabila, N. A., & Akila, N. (2026).** *Eksplorasi Algoritma Data Encryption Standard (DES): Analisis Mekanisme Enkripsi dan Keterbatasan Keamanannya pada Pengamanan Dokumen Digital.* JIKUM (Jurnal Ilmu Komputer), Universitas Malikussaleh.
2. **Salsabila, N. A., Hasibuan, N. H., Akila, N., Az Zuhra, F., Azimah, N., & Syaf, R. N.** *Implementasi Algoritma Block Cipher AES-128 untuk Enkripsi dan Dekripsi Pesan Teks.* JIKUM (Jurnal Ilmu Komputer), Universitas Malikussaleh.
3. **Syaf, R. N., Akila, N., Salsabila, N. A., Hasibuan, N. H., Az Zuhra, F., & Azimah, N. (2026).** *Tinjauan Keamanan dan Efisiensi Algoritma Triple Data Encryption Standard (3DES) sebagai Penerus DES.* JIKUM (Jurnal Ilmu Komputer), Universitas Malikussaleh.
