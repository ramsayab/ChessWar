# ♟️ Chess War

[![Laravel Version](https://img.shields.io/badge/Laravel-v12.x-FF2D20?logo=laravel&logoColor=white)](https://laravel.com)
[![PHP Version](https://img.shields.io/badge/PHP-v8.2-777BB4?logo=php&logoColor=white)](https://php.net)
[![Filament](https://img.shields.io/badge/Filament-v3.x-F59E0B?logo=laravel&logoColor=white)](https://filamentphp.com)
[![Docker](https://img.shields.io/badge/Docker-Enabled-2496ED?logo=docker&logoColor=white)](https://www.docker.com)

**Chess War** adalah aplikasi web permainan catur interaktif berbasis Laravel yang menghadirkan variasi catur unik dengan sistem **Power Draft**. Pemain dapat memilih kartu/kekuatan khusus (*power*) untuk mengubah mekanik permainan, lalu bertanding melawan komputer yang ditenagai oleh engine catur **WukongJS**.

---

## 👤 Identitas & Dokumentasi

Berikut adalah identitas pengembang beserta daftar laporan yang berada di direktori `docs/`:

* **Nama:** Ramsay Abelson
* **NIM:** 20240801042
* **Daftar Laporan & Dokumen:**
  * 📄 [Laporan Awal Project Akhir](docs/LAPORAN-AWAL-PROJECT-AKHIR.pdf)
  * 📄 [Business Requirements Document (BRD)](docs/BRD_ChessWar_fix.pdf)
  * 📄 [Product Requirements Document (PRD)](docs/PRD_ChessWar.pdf)
  * 📄 [Capstone Project ChessWar](docs/Capstone_ChessWar_fix.pdf)

---

## 📝 Deskripsi Project

Project ini menawarkan pengalaman bermain catur konvensional yang digabungkan dengan elemen permainan kartu taktis. Sebelum pertandingan dimulai, pemain akan melewati fase pemilihan kartu power (*power draft*) yang memberikan kemampuan spesial pada bidak catur tertentu.

Pada implementasi saat ini, aplikasi telah memiliki:
* Halaman Landing Page yang informatif mengenai variasi catur.
* Sistem Autentikasi Pengguna lengkap (Register, Login, Logout).
* Dashboard Pemain untuk memulai pertandingan.
* Papan permainan catur interaktif (*drag & drop*) yang terintegrasi dengan mesin catur.
* Panel Admin modern berbasis Filament 3 untuk manajemen data.

---

## 🚀 Fitur Utama Aplikasi

### 1. Landing Page (`/`)
Halaman interaktif untuk mengenalkan konsep **Random Power Draft Chess**:
* Deskripsi konsep visual dan alur permainan (*Shuffle -> Pick -> Active*).
* Penjelasan detail mengenai 6 variasi kartu power:
  * ⚡ **Blink Knight**
  * 🛡️ **Super Rook**
  * 👑 **Undying King**
  * 🌀 **Confused Pawn**
  * 🔮 **Omni Queen**
  * 🎭 **Grey Bishop**

### 2. Autentikasi Pengguna
* **Register (`/register`):** Pendaftaran akun baru dengan validasi data input lengkap serta penyimpanan password yang aman menggunakan hashing.
* **Login (`/login`):** Validasi credentials pengguna untuk masuk ke sistem.
* **Logout (`/logout`):** Penghapusan session aktif, regenerasi CSRF token untuk keamanan, dan pengalihan kembali ke halaman login.

### 3. Dashboard Pemain (`/dashboard`)
* Halaman khusus pengguna terautentikasi.
* Menampilkan informasi profil dan shortcut menu seperti **Play Now**, **Quick Match**, dan **Continue Playing**.

### 4. Papan Game Catur (`/game`)
* Papan catur berbasis web yang interaktif (mendukung *drag & drop* bidak).
* Terintegrasi dengan rules engine **Chess.js** dan visual board **Chessboard.js**.
* Lawan komputer ditenagai oleh engine **WukongJS** dengan delay pencarian langkah terbaik sekitar 1 detik.
* **Fitur Kontrol Match:**
  * `New Game` – Memulai ulang permainan.
  * `Force Move` – Memaksa engine catur untuk langsung melangkah.
  * `Undo Move` – Membatalkan langkah terakhir.
  * `Flip Board` – Membalik sudut pandang papan catur (Hitam/Putih).

### 5. Admin Panel (`/admin`)
Panel administratif berbasis **Filament 3** yang mencakup:
* Manajemen Pengguna melalui `UserResource`.
* Manajemen Role & Permission menggunakan **Filament Shield** (`super_admin` & `user`).
* Audit & Logging aktivitas menggunakan **Filament Logger**.
* Kustomisasi visual panel admin dengan plugin Filament tambahan.

### 6. Struktur Database Match
Aplikasi memiliki tabel `matches` untuk menyimpan riwayat pertandingan dengan kolom:
* `user_id` – Relasi ke pemain.
* `is_win` – Hasil akhir pertandingan.
* `total_time` – Durasi permainan.
* `power_type` – Kartu power yang aktif selama pertandingan.

---

## 🛠️ Teknologi & Stack

### Backend Stack
* **Language:** PHP 8.2+
* **Framework:** Laravel 12.x (dengan Laravel Blade)
* **Authentication:** Custom manual authentication via `AuthController`
* **Admin Panel:** Filament v3
* **Authorization:** Spatie Laravel Permission (via Filament Shield)
* **Database:** MariaDB 10.11

### Frontend Stack
* **Asset Bundler:** Vite
* **Styling:** CSS & Tailwind CSS (Bootstrap 4 khusus untuk halaman game)
* **Library:** jQuery, Chessboard.js, Chess.js
* **Chess Engine:** WukongJS (JavaScript Chess Engine)

### Dev & Ops Tools
* **Containerization:** Docker & Docker Compose
* **Web Server:** Nginx (PHP-FPM)
* **Package Manager:** Composer & NPM
* **Testing:** Pest Testing Framework
* **Code Style:** Laravel Pint

---

## 📂 Struktur Folder Utama

```text
chess_war/
├── docker-compose.yml     # Konfigurasi Docker Services
├── nginx/                 # Konfigurasi Web Server Nginx
├── php/                   # Dockerfile & Konfigurasi PHP
├── db/                    # Data Database Persistent (Local)
└── src/                   # Source Code Laravel
    ├── app/
    │   ├── Filament/      # Resource & Page Admin Panel
    │   ├── Http/
    │   │   └── Controllers/
    │   └── Models/        # Model Eloquent
    ├── database/
    │   ├── migrations/    # Migrasi Skema Database
    │   └── seeders/       # Seed Data Awal (User, Role)
    ├── public/
    │   ├── css/
    │   ├── js/
    │   └── vendor/        # Library Papan Catur & Engine
    ├── resources/
    │   └── views/         # Template Blade
    └── routes/            # Route HTTP Aplikasi
```

---

## 🛣️ Daftar Route Utama

| Method | Route | Fungsi | Keterangan |
| :--- | :--- | :--- | :--- |
| **GET** | `/` | Landing Page | Informasi produk & konsep power |
| **GET** | `/login` | Halaman Login | Form masuk akun |
| **POST**| `/login` | Proses Login | Validasi & pembuatan session |
| **GET** | `/register`| Halaman Daftar | Form pembuatan akun baru |
| **POST**| `/register`| Proses Daftar | Penyimpanan user baru |
| **POST**| `/logout` | Proses Keluar | Hancurkan session |
| **GET** | `/dashboard`| Dashboard | Menu & shortcut game (Auth) |
| **GET** | `/game` | Halaman Game | Area bertanding vs engine (Auth) |
| **GET** | `/admin` | Panel Admin | Manajemen Filament (Admin Only) |

---

## ⚙️ Panduan Menjalankan Project

Ikuti langkah-langkah di bawah ini untuk menjalankan project di lingkungan lokal menggunakan Docker:

### 1. Jalankan Container Docker
Pastikan service Docker sudah aktif di komputer Anda, lalu jalankan perintah berikut di root folder project:
```bash
docker compose up -d --build
```

### 2. Masuk ke Container PHP
Semua perintah Laravel Artisan dan package manager PHP harus dieksekusi di dalam container:
```bash
docker compose exec php bash
```

### 3. Pasang Dependensi Backend (PHP)
Di dalam container PHP, jalankan:
```bash
composer install
```

### 4. Pasang Dependensi Frontend (Node.js)
Di dalam container PHP, jalankan:
```bash
npm install
```

### 5. Konfigurasi Environment File
Jika file `.env` belum ada di dalam folder `src/`, salin template dari `.env.example` dan generate application key:
```bash
cp .env.example .env
php artisan key:generate
```

### 6. Inisialisasi Database & Seeder
Jalankan command khusus berikut untuk membersihkan, memigrasi, serta mengisi database dengan data awal secara otomatis:
```bash
php artisan project:init
```
*Perintah ini akan menjalankan migrasi database baru (`migrate:fresh`), meng-generate permissions Filament Shield, mengisi data seeder awal, dan membersihkan cache aplikasi.*

### 7. Build Asset Frontend
* **Development Mode (Hot Reload):**
  ```bash
  npm run dev
  ```
* **Production Mode (Compiled Assets):**
  ```bash
  npm run build
  ```

### 8. Akses Aplikasi Web
Buka peramban (browser) dan akses alamat berikut:
```text
https://chess_war.test
```
> 💡 **Tips:** Pastikan Anda telah menambahkan pemetaan domain `127.0.0.1 chess_war.test` pada file `hosts` sistem operasi lokal Anda.

---

## 🚀 Deploy ke Ubuntu Server dengan Cloudflare Tunnel

Panduan ini menjalankan aplikasi dengan Docker Compose. Nginx di container hanya bind ke `127.0.0.1:80`; Cloudflare Tunnel meneruskan trafik ke sana. Tidak perlu membuka port publik 80/443 di router atau firewall, dan tidak perlu Nginx kedua di host.

### 1. Siapkan host dan clone repository

Pasang Git, Docker Engine, dan Docker Compose plugin (lihat [panduan resmi Docker untuk Ubuntu](https://docs.docker.com/engine/install/ubuntu/)), lalu pastikan Docker aktif:

```bash
sudo systemctl enable --now docker
docker compose version
```

Pastikan akun deploy dapat menjalankan Docker. Keanggotaan grup `docker` setara akses root; jika tidak ingin memberikannya, jalankan perintah `docker compose` dengan `sudo`.

Clone repository, misalnya ke `/opt/chesswar`:

```bash
sudo install -d -o "$USER" -g "$USER" /opt/chesswar
git clone https://github.com/ramsayab/chess_war-2026.git /opt/chesswar
cd /opt/chesswar
```

Jika repository private, gunakan SSH deploy key atau metode autentikasi Git yang aman; jangan menaruh token di URL clone.

### 2. Buat environment production

File `.env` di root hanya untuk Docker Compose. `src/.env` adalah environment Laravel. Keduanya tidak boleh di-commit.

```bash
cp .env.example .env
cp src/.env.example src/.env
chmod 600 .env src/.env
openssl rand -base64 36
openssl rand -base64 36
```

Gunakan hasil acak yang berbeda untuk `DB_ROOT_PASSWORD` dan `DB_PASSWORD` di `.env` root. Atur `DB_USERNAME` sesuai pilihan Anda. Lalu edit `src/.env` dan tetapkan sekurangnya:

```dotenv
APP_NAME="Chess War"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://chesswar.my.id
ASSET_URL=https://chesswar.my.id
APP_TIMEZONE=Asia/Jakarta
LOG_LEVEL=warning

DB_CONNECTION=mariadb
DB_HOST=db
DB_PORT=3306
DB_DATABASE=chesswar
DB_USERNAME=chesswar_app
DB_PASSWORD=GUNAKAN_NILAI_DB_PASSWORD_DARI_ENV_ROOT

SESSION_DRIVER=database
SESSION_ENCRYPT=true
SESSION_SECURE_COOKIE=true
CACHE_STORE=database
QUEUE_CONNECTION=database
MAIL_MAILER=log
```

`DB_DATABASE` harus sama dengan `PROJECT_NAME` pada `.env` root, dan kredensial database Laravel harus sama dengan `DB_USERNAME`/`DB_PASSWORD` di sana. `APP_KEY` akan dibuat sekali pada langkah berikutnya. Jangan mengganti key itu setelah aplikasi berisi data/session. Jangan biarkan `APP_DEBUG=true` atau nilai kredensial contoh dari `src/.env.example`.

### 3. Inisialisasi aplikasi dan database

Pastikan hostname `chesswar.my.id` sudah diarahkan ke tunnel di Cloudflare Zero Trust. Mulai hanya database dan PHP dahulu; Nginx belum dibuka ke tunnel:

```bash
docker compose config -q
docker compose up -d --build db php
docker compose ps
docker compose exec php php artisan key:generate --force
docker compose exec php php artisan migrate --force
docker compose exec php php artisan shield:generate --all --panel=admin
docker compose exec php php artisan db:seed --force
docker compose exec php npm ci
docker compose exec php npm run build
docker compose exec php php artisan optimize
```

Seeder membuat akun demo yang password-nya diketahui (`admin@admin.com` / `admin123` dan `user@admin.com` / `password`). Sebelum membuka Nginx, ubah password admin melalui aplikasi atau `php artisan tinker`, atau ubah `UserSeeder` agar menggunakan akun/password milik Anda. Jangan gunakan akun demo di situs publik.

Contoh mengganti password admin sebelum Nginx dijalankan:

```bash
docker compose exec php php artisan tinker
```

Di prompt Tinker, jalankan:

```php
$user = App\Models\User::where('email', 'admin@admin.com')->firstOrFail();
$user->password = Illuminate\Support\Facades\Hash::make('GANTI-DENGAN-PASSWORD-PANJANG');
$user->save();
```

Sekarang mulai Nginx dan uji origin lokal:

```bash
docker compose up -d nginx
curl -I http://127.0.0.1/up
```

### 4. Arahkan Cloudflare Tunnel

Untuk hostname situs, konfigurasi ingress cloudflared harus menggunakan service berikut dan tetap diakhiri catch-all:

```yaml
ingress:
  - hostname: chesswar.my.id
    service: http://localhost:80
  - service: http_status:404
```

Gabungkan aturan ini dengan ingress lain yang sudah ada, jangan menimpa hostname lain. Restart service setelah mengubah konfigurasi:

```bash
sudo systemctl restart cloudflared
sudo systemctl status cloudflared
```

Origin memakai HTTP lokal; HTTPS berakhir di Cloudflare. Aplikasi sudah mempercayai forwarded headers dari proxy Laravel, dan `APP_URL` harus tetap memakai `https://chesswar.my.id`.

### 5. Aktifkan otomatis setelah reboot

Docker Compose mengatur `restart: unless-stopped` untuk ketiga container. Pastikan Docker aktif saat boot:

```bash
sudo systemctl enable --now docker
docker compose ps
```

Dengan Docker restart policy, container hidup kembali saat daemon/host reboot. Tidak perlu systemd unit aplikasi atau Nginx di host. Nginx aplikasi berjalan sebagai container dan hanya mendengarkan pada loopback port 80.

### 6. Redeploy

Sebelum perubahan database, buat backup. Jangan menjalankan `project:init` atau `migrate:fresh` pada database yang berisi data.

```bash
cd /opt/chesswar
docker compose exec -T php php artisan down
git pull --ff-only
docker compose up -d --build
docker compose exec -T php composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader
docker compose exec -T php npm ci
docker compose exec -T php npm run build
docker compose exec -T php php artisan optimize:clear
docker compose exec -T php php artisan migrate --force
docker compose exec -T php php artisan optimize
docker compose exec -T php php artisan up
docker compose ps
```

Jika redeploy gagal, periksa `docker compose logs --tail=100 php nginx db`. Jangan menjalankan `docker compose down -v`; database tersimpan di `db/data`, sedangkan konfigurasi dan key Laravel ada di `src/.env`.

### Environment dan secret

**Wajib disetel:**

| File | Variabel | Keterangan |
| --- | --- | --- |
| `.env` | `COMPOSE_PROJECT_NAME` | Prefix/nama container Compose |
| `.env` | `PROJECT_NAME` | Nama database yang dibuat di MariaDB |
| `.env` | `DB_ROOT_PASSWORD` | Password root database; rahasiakan |
| `.env` | `DB_USERNAME`, `DB_PASSWORD` | User aplikasi MariaDB; password rahasiakan |
| `src/.env` | `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` | Mode production dan URL publik HTTPS |
| `src/.env` | `APP_KEY` | Secret enkripsi Laravel, dibuat sekali dengan `key:generate` |
| `src/.env` | `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | Koneksi aplikasi ke service `db`; database/user/password harus cocok dengan root `.env` |

**Opsional, hanya jika fitur terkait digunakan:** `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, `GOOGLE_REDIRECT_URL` untuk login Google (`https://chesswar.my.id/auth/google/callback`); `GEMINI_API_KEY` untuk fitur AI; `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS` untuk SMTP; serta `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_BUCKET`, `AWS_DEFAULT_REGION` untuk storage S3. Nilai dummy/kosong dari template bukan kredensial production.

## 🧪 Panduan Pengujian (Testing)

Project ini dilengkapi dengan pengujian otomatis menggunakan **Pest**. Untuk menjalankan seluruh suite pengujian, jalankan perintah berikut di dalam container PHP:
```bash
php artisan test
```

---

## 📌 Akun Default Pengujian

Untuk mempermudah pengujian fitur, gunakan akun bawaan berikut setelah menjalankan database seeder:

| Role | Email | Password |
| :--- | :--- | :--- |
| **Super Admin** | `admin@admin.com` | `password` |
| **Pemain (User)**| `user@admin.com` | `password` |

---

## 📝 Catatan Implementasi & Pengembangan

* Konsep utama variasi power draft saat ini baru ditampilkan sebagai informasi di halaman landing page.
* Mekanik game pada route `/game` saat ini berjalan sebagai permainan catur standar melawan engine WukongJS. Pengembangan kartu power interaktif dapat ditambahkan sebagai fitur berkelanjutan.
* Tabel `matches` telah disiapkan untuk merekam data pertandingan, integrasi database ke frontend game dapat disesuaikan pada pengembangan tahap selanjutnya.
* Struktur `UserChessResource` pada panel Filament telah siap digunakan, kolom/tabel form dapat disesuaikan dengan kebutuhan administrasi data ke depan.
