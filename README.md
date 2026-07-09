# Konsline — Frontend

Platform tiket konser dan festival. Repo ini berisi skeleton **Laravel 12** lengkap (folder app, config, routes, dst) plus frontend Blade + Tailwind CSS + Alpine.js untuk halaman beranda.

> Catatan: folder `vendor/` dan `node_modules/` **tidak disertakan** (terlalu besar untuk dikirim langsung). Kamu tinggal jalankan `composer install` dan `npm install` di komputermu sendiri seperti project Laravel baru biasa.

## Cara jalankan di lokal

1. **Install dependency PHP**
   ```bash
   composer install
   ```

2. **Siapkan file environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Siapkan database (default pakai SQLite, paling simpel)**
   ```bash
   touch database/database.sqlite
   php artisan migrate
   ```
   Kalau mau pakai MySQL, edit `.env`: ganti `DB_CONNECTION=mysql` dan isi `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.

4. **Install dependency frontend**
   ```bash
   npm install
   ```

5. **Jalankan dev server (dua terminal, atau satu pakai `composer run dev`)**
   ```bash
   php artisan serve
   npm run dev
   ```
   Atau sekaligus:
   ```bash
   composer run dev
   ```

6. Buka `http://localhost:8000` di browser.

## Struktur penting

```
app/Http/Controllers/HomeController.php   -> kirim data event (masih dummy) ke view
resources/views/home.blade.php            -> halaman beranda
resources/views/layouts/app.blade.php     -> layout utama (head, font, @vite)
resources/views/partials/                 -> navbar, marquee ticker, footer
resources/views/components/event-card.blade.php -> komponen kartu tiket <x-event-card>
resources/css/app.css                     -> entry Tailwind + utility kustom (ticket-notch dll)
resources/js/app.js                       -> entry Alpine.js
tailwind.config.js                        -> token warna & font brand Konsline
```

## Yang masih dummy / belum jalan beneran

- Data event di `HomeController` masih array statis. Ganti dengan `Event::query()->...->get()` setelah model & migration Event dibuat.
- Form pencarian, kategori, dan newsletter di halaman beranda belum disambungkan ke route/controller manapun.
- Belum ada Auth (login/register), halaman detail event, dan checkout — ini baru frontend tahap awal sesuai permintaan.

## Rencana lanjutan (sesuai stack yang kamu sebut)

| Fitur                  | Kebutuhan Laravel               |
|-------------------------|----------------------------------|
| Login/registrasi pembeli | Laravel Breeze/Fortify atau bikin manual pakai Auth bawaan |
| Antrian beli tiket       | `Queue` + job, ditampilkan progresnya pakai polling Alpine atau broadcasting |
| Status pesanan real-time | `Notification` (database + broadcast) |
| Reminder H-1 event       | `Scheduler` (`php artisan schedule:run` via cron) |
| Kunci stok tiket         | Eloquent + DB transaction/lock saat checkout |
| Endpoint untuk app lain  | `API` resource route + `Middleware` auth (Sanctum) |

Bilang aja kalau mau lanjut ke halaman detail event + pilih tiket, atau mulai pasang Auth-nya.
