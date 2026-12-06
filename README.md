# Checksheet QR (CodeIgniter 4)

Aplikasi checksheet online berbasis QR code. Operator scan QR di mesin/area, isi form di HP, hasilnya masuk ke riwayat yang bisa difilter dan diexport.

**Isi paket ini hanya kode aplikasi (folder `app/` dan `public/assets/`), bukan framework CI4 lengkap.** Framework dipasang lewat Composer (langkah 1), lalu file paket ini ditimpa di atasnya (langkah 2).

## Syarat

- PHP 8.1 atau lebih baru, dengan ekstensi: `intl`, `mbstring`, `mysqlnd` (mysqli), `curl`, `json`, `fileinfo`
- MySQL 5.7+ / MariaDB 10.3+
- [Composer](https://getcomposer.org)
- Untuk dipakai sungguhan: Apache atau Nginx. Untuk uji coba cukup `php spark serve`.

> Windows: XAMPP atau Laragon sudah cukup. Aktifkan `extension=intl` di `php.ini` bila belum aktif.

## Pemasangan

### 1. Pasang CI4 dan library QR

```bash
composer create-project codeigniter4/appstarter checksheet
cd checksheet
composer require endroid/qr-code:^5.1
```

### 2. Salin isi paket ini ke project

Dari folder paket ini, salin folder `app` dan `public` ke dalam folder `checksheet` (pilih **Replace / Timpa** bila ditanya). Yang ditimpa hanya `app/Config/Routes.php`. File lain di `app/` bertambah, tidak ada yang hilang.

Salin juga `database.sql` ke mana saja kalau mau memakai cara import (langkah 4A).

### 3. Atur `.env`

```bash
cp env .env
```

Buka `.env`, lalu atur (hapus tanda `#` di depan barisnya):

```ini
CI_ENVIRONMENT = development

app.baseURL = 'http://localhost:8080/'
app.indexPage = ''
app.appTimezone = 'Asia/Jakarta'

database.default.hostname = localhost
database.default.database = checksheet
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```

**Penting soal `app.baseURL`:** alamat inilah yang ditanam di dalam QR code. Isi dengan alamat yang bisa dibuka dari HP operator, misalnya `http://192.168.1.20/` (IP server di jaringan kantor) atau `https://checksheet.perusahaan.com/`. Jangan `localhost` kalau QR akan discan dari HP. Pastikan sudah benar **sebelum mencetak QR**.

Saat dipakai sungguhan, ganti `CI_ENVIRONMENT = production`.

### 4. Buat database dan tabel (pilih salah satu)

**A. Import SQL** (paling mudah, lewat phpMyAdmin atau terminal):

```bash
mysql -u root -p < database.sql
```

File ini membuat database `checksheet`, semua tabel, akun admin, dan data contoh.

**B. Pakai migration CI4** (buat database kosong `checksheet` dulu):

```bash
mysql -u root -p -e "CREATE DATABASE checksheet CHARACTER SET utf8mb4"
php spark migrate
php spark db:seed AdminSeeder
php spark db:seed DemoSeeder     # opsional, data contoh
```

Jangan pakai A dan B bersamaan.

Login awal: **admin / admin123**. Segera ganti di menu Pengguna.

## Menjalankan

### Uji coba di komputer sendiri

```bash
php spark serve
```

Buka `http://localhost:8080`. Terminal harus tetap terbuka selama dipakai. Agar bisa dibuka dari HP di WiFi yang sama:

```bash
php spark serve --host 0.0.0.0
```

lalu set `app.baseURL` ke `http://IP-KOMPUTER-KAMU:8080/`.

### Dipakai sungguhan (disarankan, tanpa perintah apa pun)

Arahkan *document root* web server ke folder **`public`** di dalam project.

Apache (XAMPP/Laragon): pada virtual host, `DocumentRoot "C:/xampp/htdocs/checksheet/public"`, dengan `mod_rewrite` aktif (file `.htaccess` sudah disediakan CI4).

Nginx:

```nginx
server {
    listen 80;
    server_name checksheet.perusahaan.com;
    root /var/www/checksheet/public;
    index index.php;

    location / { try_files $uri $uri/ /index.php$is_args$args; }
    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_pass unix:/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }
}
```

Folder `writable/` harus bisa ditulis oleh web server (`chmod -R 775 writable` di Linux). Foto yang diunggah operator disimpan di `writable/uploads/`.

## Cara memakai

1. **Template**: menu *Template* → buat daftar item pemeriksaan. Tipe item: OK/NG, Angka (dengan batas min/maks, di luar batas otomatis NG), Teks, Foto. Item bisa diurutkan.
2. **Objek & QR**: menu *Objek & QR* → tambah mesin/area, pilih template-nya. QR muncul otomatis. Klik *Cetak* (satu objek) atau *Cetak semua QR* untuk label siap tempel.
3. **Operator**: scan QR dengan kamera HP → form terbuka (tanpa login) → isi nama dan item → *Kirim*.
4. **Pantau**: menu *Dashboard* dan *Riwayat* (filter tanggal/objek/status, klik *Detail* untuk melihat jawaban dan foto, *Export CSV* untuk dibuka di Excel).

Role: **admin** (semua menu) dan **supervisor** (hanya Dashboard dan Riwayat).

Link QR berbentuk `BASEURL/c/KODE-OBJEK`. Mengedit template tidak membuat QR perlu dicetak ulang, dan riwayat lama tetap utuh karena jawaban menyimpan salinan label item. Jangan mengubah *kode* objek bila QR sudah dicetak.

## Catatan

- **Foto**: batas aplikasi 8 MB. Batas server (`upload_max_filesize` dan `post_max_size` di `php.ini`) sering hanya 2 MB, naikkan ke minimal 10M agar foto HP bisa terunggah.
- **CSRF**: token berlaku 2 jam. Bila form dibiarkan terbuka lebih lama lalu dikirim, muncul error dan halaman perlu dimuat ulang.
- **Export CSV** memakai pemisah titik-koma agar langsung rapi di Excel versi Indonesia. Bila kolom menyatu, pakai *Data → From Text/CSV* dan pilih pemisah titik-koma.
- **Keamanan**: ganti password admin, pakai HTTPS bila diakses lewat internet, dan jangan biarkan folder `writable/` dan `.env` bisa diakses dari web (aman bila document root = `public`).
- Halaman scan QR sengaja tanpa login supaya cepat dipakai operator. Siapa pun yang punya link/QR bisa mengisi. Nama pengisi hanya isian bebas.

## Struktur kode

```
app/Config/Routes.php           semua rute
app/Controllers/                Auth, Check (form publik QR), AppController (guard login)
app/Controllers/Admin/          Dashboard, Assets, Templates, Submissions, Users, Photo
app/Models/                     User, Asset, Template, TemplateItem, Submission, Answer
app/Libraries/QrMaker.php       pembuat QR (SVG)
app/Database/Migrations/        4 migration
app/Database/Seeds/             AdminSeeder, DemoSeeder
app/Views/                      tampilan
public/assets/style.css         CSS (tanpa CDN, jalan di jaringan tanpa internet)
database.sql                    skema + data awal (alternatif migration)
```
