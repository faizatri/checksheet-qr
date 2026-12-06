# Checksheet QR (CodeIgniter 4)

Aplikasi checksheet online berbasis QR code. Operator scan QR di mesin/area, isi form di HP, hasilnya masuk ke riwayat yang bisa difilter dan diexport.

## Pemasangan

Paket ini sudah lengkap (CodeIgniter 4.7 + library QR di folder `libs/`), jadi **tidak perlu Composer**.

Untuk orang awam di Windows, ikuti `PANDUAN-PASANG.txt` (XAMPP + `JALANKAN.bat`). Ringkasnya:

1. Pasang PHP 8.1+ (ekstensi `intl` aktif) dan MySQL, mis. lewat XAMPP / Laragon.
2. Extract paket ini.
3. Buat database: import `database.sql` (phpMyAdmin), **atau** buat database kosong `checksheet` lalu jalankan `php spark migrate` dan `php spark db:seed AdminSeeder`. Pilih salah satu.
4. Salin `env` menjadi `.env` (bila belum ada), lalu isi `app.baseURL`, `app.indexPage = ''` dan koneksi database (contoh isi ada di `PANDUAN-PASANG.txt`).
5. Jalankan `php spark serve --host 0.0.0.0` (atau klik `JALANKAN.bat`), buka `http://localhost:8080`, login **admin / admin123**.

**Penting soal `app.baseURL`:** alamat inilah yang ditanam di dalam QR code. Isi dengan alamat yang bisa dibuka dari HP operator, misalnya `http://192.168.1.20:8080/`. Jangan `localhost`. Pastikan benar **sebelum mencetak QR**.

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
libs/                           CodeIgniter-compatible library QR (endroid, bacon, dasprid) tanpa Composer
app/Database/Migrations/        4 migration
app/Database/Seeds/             AdminSeeder, DemoSeeder
app/Views/                      tampilan
public/assets/style.css         CSS (tanpa CDN, jalan di jaringan tanpa internet)
database.sql                    skema + data awal (alternatif migration)
```
