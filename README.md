# Praktikum 10: PHP OOP dan Framework Modular (`Lab10Web`)

**Nama:** Romy Satya Sutanto  
**NIM:** 312510122  
**Kelas:** I251A  
**Mata Kuliah:** Pemrograman Web  
**Universitas Pelita Bangsa**

---

## Deskripsi Project
Repository ini berisi hasil pengerjaan Praktikum 10 mengenai implementasi konsep *Object-Oriented Programming* (OOP) pada PHP serta pembangunan kerangka (*framework*) aplikasi web modular sederhana dengan sistem *routing* berbasis URL bersih (*clean URL*) menggunakan `.htaccess`.

## Struktur Folder
```text
lab10_php_oop/
├── .htaccess               # Konfigurasi URL Rewrite Apache
├── config.php              # Konfigurasi koneksi database MySQL
├── index.php               # Front Controller & Router utama
├── README.md               # Dokumentasi project & jawaban evaluasi
├── mobil.php               # Praktik Class & Object dasar
├── mahasiswa.php           # Latihan 1: Class Mahasiswa
├── form_input.php          # Latihan 2: Implementasi Class Form
├── tes_db.php              # Latihan 3: Pengujian Class Database
├── class/
│   ├── Database.php        # Class Library operasi CRUD MySQLi & Prepared Statement
│   └── Form.php            # Class Library pembuat form HTML dinamis
├── module/
│   └── artikel/
│       ├── index.php       # Modul tampil & hapus data artikel
│       ├── tambah.php      # Modul tambah data artikel
│       └── ubah.php        # Modul ubah data artikel
└── template/
    ├── header.php          # Template bagian atas & styling layout
    ├── sidebar.php         # Template menu navigasi samping
    └── footer.php          # Template bagian bawah halaman
```

## Daftar Route Aplikasi

| URL Route | File Tujuan | Fungsi |
| :--- | :--- | :--- |
| `/lab10_php_oop/artikel/index` | `module/artikel/index.php` | Menampilkan daftar artikel & aksi hapus |
| `/lab10_php_oop/artikel/tambah` | `module/artikel/tambah.php` | Menampilkan form & menyimpan artikel baru |
| `/lab10_php_oop/artikel/ubah?id={id}` | `module/artikel/ubah.php` | Menampilkan form & memperbarui artikel |
| `/{modul-tidak-terdaftar}` | `index.php` (HTTP 404) | Menampilkan pesan error 404 |

---

## Jawaban Pertanyaan Pemahaman

1. **Apa perbedaan mendasar antara `class` dan `object` dalam PHP?**  
   *Class* adalah cetak biru (*blueprint*) atau kerangka definisi yang berisi struktur atribut (*property*) dan perilaku (*method*), sedangkan *object* adalah perwujudan nyata (*instance*) yang dibuat dari *class* tersebut menggunakan kata kunci `new`.

2. **Mengapa `property` dalam `class` sebaiknya diberi modifier `private` atau `protected`?**  
   Untuk menerapkan prinsip enkapsulasi (*encapsulation*), yaitu melindungi data agar tidak dapat diakses atau diubah secara sembarangan dari luar *class*, sehingga integritas dan validasi data tetap terkontrol melalui *method* resmi.

3. **Apa fungsi `__construct()` dan kapan method tersebut dipanggil?**  
   `__construct()` adalah *method* khusus yang berfungsi untuk menginisialisasi nilai awal *property* atau menjalankan pengaturan awal (seperti membuka koneksi database) dan dipanggil secara otomatis tepat saat sebuah *object* baru dibuat dengan `new`.

4. **Bagaimana `class Form` membantu mengurangi duplikasi kode pada aplikasi web?**  
   `class Form` membungkus struktur tag HTML (`<form>`, `<table>`, `<input>`, `<select>`, `<textarea>`) ke dalam *method* `addField()` dan `displayForm()`, sehingga pengembang tidak perlu menulis ulang kode HTML form secara manual pada setiap halaman tambah atau ubah data.

5. **Apa keuntungan penggunaan `prepared statement` pada `class Database`?**  
   *Prepared statement* memisahkan struktur perintah SQL dari data input pengguna, sehingga efektif mencegah serangan *SQL Injection* serta meningkatkan efisiensi eksekusi kueri yang dijalankan berulang kali.

6. **Mengapa file konfigurasi database (`config.php`) dipisahkan dari file `Database.php`?**  
   Untuk memisahkan kredensial sensitif (host, username, password, nama database) dari logika kode program, sehingga memudahkan perubahan pengaturan lingkungan (lokal ke server produksi) tanpa mengubah kode inti *class*.

7. **Apa yang dimaksud dengan modularisasi dalam pengembangan aplikasi web?**  
   Modularisasi adalah teknik memecah aplikasi web menjadi bagian-bagian atau modul kecil yang independen berdasarkan fungsinya (seperti pemisahan logika database, tampilan template, dan fitur CRUD) agar kode lebih terstruktur, mudah dibaca, dan mudah dikelola.

8. **Mengapa file template dipisahkan menjadi `header.php`, `sidebar.php`, dan `footer.php`?**  
   Agar komponen antarmuka yang berulang di setiap halaman cukup ditulis satu kali dan dipanggil ulang, sehingga perubahan desain tata letak atau menu navigasi cukup dilakukan pada satu file saja.

9. **Jelaskan alur kerja routing dari browser hingga halaman modul ditampilkan!**  
   Browser meminta URL bersih (misal `/artikel/index`) -> `.htaccess` mengarahkan permintaan tersebut ke `index.php` -> `index.php` memecah segmen URL (`PATH_INFO`) menjadi nama modul dan halaman -> mencocokkannya dengan daftar `$routes` -> memuat `header.php`, file modul tujuan, dan `footer.php`.

10. **Apa fungsi `RewriteCond %{REQUEST_FILENAME} !-f` dan `!-d` pada file `.htaccess`?**  
    Kedua baris tersebut memberi tahu server Apache agar tidak mengalihkan permintaan ke `index.php` apabila URL yang diakses merujuk langsung pada file fisik yang benar-benar ada (`!-f`) atau direktori fisik yang ada (`!-d`), seperti file CSS, gambar, atau file latihan mandiri.

11. **Apa risiko keamanan jika routing menggunakan `include $_GET['page']` secara langsung tanpa whitelist?**  
    Berisiko tinggi terkena celah *Local File Inclusion* (LFI) atau *Directory Traversal*, di mana penyerang dapat memanipulasi parameter URL untuk menyisipkan dan mengeksekusi file sensitif sistem di luar folder modul yang semestinya.

12. **Mengapa output data dari database perlu dibungkus dengan `htmlspecialchars()` saat ditampilkan?**  
    Untuk mencegah serangan *Cross-Site Scripting* (XSS) dengan cara mengubah karakter khusus HTML (`<`, `>`, `&`, `"`) menjadi entitas teks biasa agar skrip berbahaya yang tersimpan di database tidak dieksekusi oleh browser.

13. **Bagaimana cara menambahkan modul baru (misalnya modul `produk`) ke dalam kerangka aplikasi ini?**  
    Buat folder baru `module/produk/` berisi file `index.php`, `tambah.php`, dan `ubah.php`, tambahkan *method* operasi tabel produk di `class/Database.php`, daftarkan rute barunya di array `$routes` pada `index.php`, serta tambahkan tautan menunya di `template/sidebar.php`.

14. **Apa kelebihan pendekatan modular OOP dibanding penulisan kode prosedural dalam satu file panjang?**  
    Kode jauh lebih rapi, komponen dapat digunakan ulang (*reusable*) di berbagai modul, proses pencarian dan perbaikan bug (*debugging*) lebih cepat karena terisolasi per bagian, serta memudahkan pengembangan fitur baru secara tim tanpa saling menimpa kode.


---

## Update Praktikum 11: Autentikasi dan Manajemen Sesi PHP

Pada tahap ini ditambahkan fitur autentikasi pengguna, pengelolaan sesi (`$_SESSION`), proteksi rute, dan pembatasan hak akses berbasis role (`user` dan `admin`).

### Penambahan File & Modul
- `class/Database.php`: Menambahkan method `findUserByEmail()` dan `registerUser()` menggunakan *prepared statement*.
- `class/Auth.php`: Class helper autentikasi (`check()`, `user()`, `requireLogin()`, dan `requireRole()`).
- `module/auth/`: Modul `register.php`, `login.php`, dan `logout.php`.
- `module/dashboard/index.php`: Halaman dashboard dan profil pengguna yang terproteksi login.
- `module/admin/kelola.php`: Halaman khusus yang hanya dapat diakses oleh role `admin`.
