
PRODUCT REQUIREMENTS DOCUMENT
Dashboard Monitoring Petugas dan Lokasi Parkir
Unit Pengelola Perparkiran
Dinas Perhubungan DKI Jakarta Timur

Versi Dokumen	v1.0 (Draft)
Status	In Review
Dibuat untuk	Program Magang - Unit Pengelola Perparkiran
Tech Stack	Laravel + Blade + Tailwind CSS
Tanggal	2025

1. Ringkasan Eksekutif
Tujuan Sistem
Sistem ini dibangun untuk membantu Unit Pengelola Perparkiran Dishub DKI Jakarta Timur dalam melakukan pendataan juru parkir (jukir) liar dan setoran pendapatan parkir di wilayah Jakarta Timur. Sistem berfungsi sebagai platform pendataan (data collection) yang menjadi dasar seleksi dan prospek jukir liar untuk menjadi mitra parkir resmi.

Sistem bukan merupakan sistem transaksi real-time, melainkan sistem pendataan terstruktur yang mendukung pengambilan keputusan oleh pejabat Dishub dalam proses formalisasi perparkiran.

2. Latar Belakang dan Permasalahan
2.1 Konteks
•	Banyak juru parkir liar yang beroperasi tanpa izin resmi di wilayah Jakarta Timur.
•	Tidak ada sistem terpusat untuk mencatat data jukir liar, lokasi operasi, dan setoran yang mereka hasilkan.
•	Proses pendataan saat ini masih dilakukan secara manual (kertas/spreadsheet) oleh staf operasional di lapangan.
•	Data yang tidak terstruktur menyulitkan admin pusat untuk memantau perkembangan dan membuat laporan.

2.2 Solusi yang Diusulkan
Membangun sebuah dashboard berbasis web yang memungkinkan:
•	Staf operasional mencatat data jukir dan setoran secara digital dari lapangan.
•	Admin pusat memantau seluruh data secara real-time dari satu dashboard terpusat.
•	Data tersimpan terstruktur sebagai dasar prospek formalisasi mitra parkir resmi.

3. Tujuan dan Sasaran Produk
#	Tujuan	Indikator Keberhasilan
1	Digitalisasi pendataan jukir liar	100% data jukir tercatat dalam sistem, tidak ada pencatatan manual
2	Monitoring setoran pendapatan	Laporan setoran per lokasi dapat diakses kapan saja oleh admin
3	Mendukung seleksi mitra parkir resmi	Data riwayat jukir tersedia lengkap sebagai bahan evaluasi
4	Efisiensi pengawasan admin pusat	Admin dapat melihat ringkasan data tanpa harus ke lapangan

4. Ruang Lingkup (Scope)
4.1 Dalam Scope (In Scope)
•	Manajemen data juru parkir liar (CRUD)
•	Manajemen data lokasi parkir
•	Pencatatan setoran pendapatan per jukir per lokasi
•	Dashboard ringkasan untuk admin pusat
•	Manajemen pengguna (admin pusat dan staf operasional)
•	Laporan dan rekap data dalam format yang dapat dicetak/diekspor
•	Fitur pencarian dan filter data

4.2 Di Luar Scope (Out of Scope)
•	Sistem pembayaran atau transaksi keuangan online
•	Aplikasi mobile native (iOS/Android)
•	Integrasi dengan sistem pemerintah lainnya (SIAK, dll)
•	Notifikasi SMS/WhatsApp otomatis
•	Pelacakan GPS real-time jukir di lapangan

5. Pengguna dan Peran (User Roles)

Peran	Deskripsi	Tanggung Jawab Utama
Admin Pusat	Pejabat/pegawai di kantor Dishub Jakarta Timur yang bertugas mengawasi seluruh data masuk.	Melihat dashboard ringkasan, Memverifikasi data jukir, Mengelola akun staf, Mengakses laporan, Export data
Staf Operasional	Petugas lapangan yang bertugas langsung di lokasi parkir untuk melakukan pendataan.	Input data jukir baru, Input setoran harian/mingguan, Update status jukir, Kelola data lokasi parkir

Catatan Penting
Admin Pusat bersifat READ-HEAVY: tugas utamanya adalah monitoring dan verifikasi data, bukan input data. Staf Operasional bersifat WRITE-HEAVY: tugas utamanya adalah input dan update data di lapangan. Kedua role tidak dapat saling mengakses menu yang bukan wewenangnya.

6. Spesifikasi Fitur
6.1 Modul Autentikasi
F-01: Login
•	Pengguna login menggunakan email dan password.
•	Sistem mengarahkan ke dashboard sesuai role setelah login berhasil.
•	Terdapat fitur 'Lupa Password' dengan reset via email (opsional untuk MVP).
•	Session expire setelah periode tidak aktif (default: 8 jam).

F-02: Manajemen Akun (Admin Only)
•	Admin dapat membuat, mengedit, menonaktifkan akun staf operasional.
•	Admin tidak dapat menghapus akun permanen, hanya menonaktifkan.
•	Setiap akun memiliki: Nama lengkap, Email, Role, Status aktif/nonaktif, NIP (opsional).

6.2 Modul Data Juru Parkir (Jukir)
F-03: Pendataan Jukir Baru (Staf)
•	Staf dapat menambahkan data jukir baru dengan form terstruktur.
•	Field yang wajib diisi:
◦	Nama lengkap jukir
◦	NIK (Nomor Induk Kependudukan)
◦	Nomor HP aktif
◦	Alamat domisili
◦	Lokasi parkir yang dikelola
◦	Tanggal pendataan
◦	Foto jukir (upload gambar)
◦	Status: Aktif / Tidak Aktif / Prospek Mitra
◦	Catatan tambahan (opsional)

F-04: Edit dan Update Data Jukir (Staf)
•	Staf dapat mengedit data jukir yang pernah mereka input.
•	Setiap perubahan tercatat dalam log aktivitas (siapa, kapan, apa yang diubah).
•	Status jukir dapat diupdate: Aktif > Prospek Mitra > Mitra Resmi / Tidak Aktif.

F-05: Detail dan Riwayat Jukir (Admin & Staf)
•	Halaman detail menampilkan semua informasi jukir beserta foto.
•	Terdapat tab riwayat setoran yang pernah dilaporkan jukir tersebut.
•	Admin dapat melihat log perubahan data jukir.

6.3 Modul Data Lokasi Parkir
F-06: Kelola Lokasi Parkir (Staf & Admin)
•	Data lokasi parkir berisi:
◦	Nama lokasi / titik parkir
◦	Alamat lengkap
◦	Kelurahan / Kecamatan
◦	Kapasitas kendaraan (perkiraan)
◦	Jenis kendaraan: Motor / Mobil / Campuran
◦	Status lokasi: Aktif / Tidak Aktif
•	Satu lokasi dapat memiliki beberapa jukir yang beroperasi di sana.

6.4 Modul Pencatatan Setoran
F-07: Input Setoran (Staf)
•	Staf mencatat setoran pendapatan dari setiap jukir.
•	Field setoran:
◦	Jukir (pilih dari daftar)
◦	Lokasi parkir
◦	Tanggal setoran
◦	Jumlah setoran (Rupiah)
◦	Periode: Harian / Mingguan / Bulanan
◦	Catatan (opsional)
•	Staf tidak dapat menghapus data setoran yang sudah disubmit.
•	Admin dapat melakukan koreksi setoran dengan membuat entri koreksi (bukan hapus data).

F-08: Rekap Setoran (Admin & Staf)
•	Halaman rekap menampilkan total setoran per:
◦	Per jukir (bulanan/mingguan/harian)
◦	Per lokasi parkir
◦	Per staf yang menginput
◦	Rentang tanggal custom
•	Tersedia fitur export ke format Excel/CSV.

6.5 Modul Dashboard
F-09: Dashboard Admin Pusat
•	Statistik ringkasan (kartu angka besar):
◦	Total jukir terdaftar
◦	Total jukir aktif
◦	Total jukir prospek mitra
◦	Total lokasi parkir aktif
◦	Total setoran bulan berjalan
•	Grafik tren setoran per bulan (line chart / bar chart).
•	Tabel 10 setoran terbaru.
•	Tabel jukir yang baru didaftarkan (7 hari terakhir).

F-10: Dashboard Staf Operasional
•	Ringkasan aktivitas staf sendiri:
◦	Jumlah jukir yang ia daftarkan
◦	Jumlah setoran yang ia input hari ini
•	Shortcut tombol: Tambah Jukir Baru, Input Setoran.

6.6 Modul Laporan
F-11: Cetak dan Export Laporan (Admin)
•	Laporan Daftar Jukir (berdasarkan lokasi / status).
•	Laporan Rekap Setoran (per periode).
•	Laporan Prospek Mitra Parkir (jukir dengan status Prospek Mitra).
•	Format export: PDF (untuk cetak) dan Excel/CSV (untuk analisis).

7. Desain Database
Berikut adalah struktur tabel utama yang dibutuhkan sistem:

Tabel: users
Field	Type	Nullable	Keterangan
id	bigint (PK)	No	Primary key auto increment
name	varchar(255)	No	Nama lengkap pengguna
email	varchar(255)	No	Email unik untuk login
password	varchar(255)	No	Hash bcrypt
role	enum	No	admin / staf
nip	varchar(20)	Yes	Nomor Induk Pegawai
is_active	boolean	No	Status aktif akun (default: true)
created_at / updated_at	timestamp	Yes	Otomatis diisi Laravel

Tabel: jukirs (Juru Parkir)
Field	Type	Nullable	Keterangan
id	bigint (PK)	No	Primary key auto increment
nama_lengkap	varchar(255)	No	Nama lengkap jukir
nik	varchar(16)	No	NIK KTP, unik
no_hp	varchar(15)	No	Nomor HP aktif
alamat	text	No	Alamat domisili
lokasi_id	bigint (FK)	No	Relasi ke tabel lokasi_parkir
foto	varchar(255)	Yes	Path file foto jukir
status	enum	No	aktif / tidak_aktif / prospek_mitra / mitra_resmi
staf_id	bigint (FK)	No	Staf yang mendaftarkan
catatan	text	Yes	Catatan tambahan
created_at / updated_at	timestamp	Yes	Otomatis diisi Laravel

Tabel: lokasi_parkir
Field	Type	Nullable	Keterangan
id	bigint (PK)	No	Primary key auto increment
nama_lokasi	varchar(255)	No	Nama titik/area parkir
alamat	text	No	Alamat lengkap lokasi
kelurahan	varchar(100)	No	Kelurahan
kecamatan	varchar(100)	No	Kecamatan
kapasitas	integer	Yes	Estimasi kapasitas kendaraan
jenis_kendaraan	enum	No	motor / mobil / campuran
is_active	boolean	No	Status lokasi (default: true)
created_at / updated_at	timestamp	Yes	Otomatis diisi Laravel

Tabel: setorans
Field	Type	Nullable	Keterangan
id	bigint (PK)	No	Primary key auto increment
jukir_id	bigint (FK)	No	Relasi ke tabel jukirs
lokasi_id	bigint (FK)	No	Relasi ke tabel lokasi_parkir
staf_id	bigint (FK)	No	Staf yang menginput setoran
jumlah	decimal(12,2)	No	Nominal setoran (Rupiah)
tanggal_setoran	date	No	Tanggal setoran dilakukan
periode	enum	No	harian / mingguan / bulanan
catatan	text	Yes	Catatan tambahan
created_at / updated_at	timestamp	Yes	Otomatis diisi Laravel

8. Struktur Route dan Halaman

Method	Route	Role	Fungsi
GET	/login	Public	Halaman login
POST	/login	Public	Proses autentikasi
POST	/logout	Auth	Logout pengguna
GET	/dashboard	Auth	Dashboard (sesuai role)
GET	/jukir	Auth	Daftar semua jukir
GET	/jukir/create	Staf	Form tambah jukir baru
POST	/jukir	Staf	Simpan data jukir baru
GET	/jukir/{id}	Auth	Detail data jukir
GET	/jukir/{id}/edit	Staf	Form edit data jukir
PUT	/jukir/{id}	Staf	Update data jukir
GET	/lokasi	Auth	Daftar lokasi parkir
GET/POST	/lokasi/create	Auth	Form & simpan lokasi baru
GET	/setoran	Auth	Daftar & rekap setoran
GET/POST	/setoran/create	Staf	Form & simpan setoran
GET	/laporan	Admin	Halaman laporan & export
GET	/users	Admin	Manajemen akun pengguna
GET/POST	/users/create	Admin	Tambah akun staf baru

9. Tech Stack dan Arsitektur

Layer	Teknologi	Keterangan
Backend Framework	Laravel 11	PHP MVC framework. Gunakan fitur: Route, Controller, Model Eloquent, Middleware, Blade, Form Request Validation
Frontend Templating	Laravel Blade	Template engine bawaan Laravel untuk rendering HTML di server-side
CSS Framework	Tailwind CSS v3	Utility-first CSS. Compile via Vite + Laravel Mix. Warna utama: biru dishub
Database	MySQL 8.x	Relational database. Gunakan Laravel Migration untuk versioning skema
Autentikasi	Laravel Breeze / Auth	Gunakan guard dan middleware auth bawaan Laravel
File Upload	Laravel Storage	Foto jukir disimpan di storage/app/public, link via Storage::url()
Export PDF	DomPDF (barryvdh)	Package composer: barryvdh/laravel-dompdf untuk cetak laporan
Export Excel	Laravel Excel (Maatwebsite)	Package composer untuk export ke .xlsx / .csv
Charting	Chart.js	CDN di Blade view untuk grafik dashboard. Ambil data via endpoint JSON.

10. Struktur Direktori Laravel yang Direkomendasikan
Ikuti konvensi Laravel standard dengan penambahan berikut:

Path	Keterangan
app/Http/Controllers/Admin/	Controller khusus untuk fitur admin (UserController, LaporanController)
app/Http/Controllers/Staf/	Controller khusus untuk fitur staf (JukirController, SetoranController)
app/Http/Middleware/CheckRole.php	Middleware untuk cek role user (admin/staf) sebelum akses route
app/Models/Jukir.php	Model dengan relasi: belongsTo(LokasiParkir), belongsTo(User as staf), hasMany(Setoran)
app/Models/LokasiParkir.php	Model dengan relasi: hasMany(Jukir), hasMany(Setoran)
app/Models/Setoran.php	Model dengan relasi: belongsTo(Jukir), belongsTo(LokasiParkir), belongsTo(User as staf)
resources/views/layouts/app.blade.php	Layout utama dengan sidebar navigasi responsif Tailwind
resources/views/admin/	Semua view untuk halaman admin
resources/views/staf/	Semua view untuk halaman staf
resources/views/shared/	Komponen Blade yang dipakai bersama (tabel, pagination, alert)
database/migrations/	File migrasi: users, jukirs, lokasi_parkir, setorans
database/seeders/AdminSeeder.php	Seeder untuk membuat akun admin default saat pertama deploy

11. Panduan UI/UX
11.1 Layout Umum
•	Gunakan layout sidebar kiri + konten kanan (sidebar collapse di mobile).
•	Sidebar menampilkan menu sesuai role yang sedang login.
•	Header menampilkan nama pengguna, role, dan tombol logout.
•	Warna primer: Biru Dishub (#1E40AF atau sesuai pedoman visual Dishub DKI).

11.2 Komponen UI Utama
•	Kartu statistik (stat cards) di halaman dashboard dengan ikon dan angka besar.
•	Tabel data dengan pagination, kolom sortable, dan baris zebra stripe.
•	Form dengan validasi inline (tampilkan pesan error di bawah field).
•	Alert/toast notification untuk konfirmasi aksi berhasil atau gagal.
•	Badge status berwarna: Aktif (hijau), Tidak Aktif (merah), Prospek Mitra (kuning), Mitra Resmi (biru).
•	Modal konfirmasi sebelum aksi yang tidak bisa di-undo.

11.3 Responsivitas
•	Sistem WAJIB dapat diakses di desktop (utama) dan tablet.
•	Untuk mobile: tabel bisa di-scroll horizontal, sidebar collapse.

12. Aturan Bisnis (Business Rules)
1.	NIK jukir harus unik dalam sistem. Sistem menolak pendaftaran jukir jika NIK sudah terdaftar.
2.	Staf hanya dapat mengedit data jukir yang ia sendiri daftarkan (kecuali admin yang bisa edit semua).
3.	Data setoran yang sudah disubmit tidak bisa dihapus. Koreksi dilakukan dengan entri koreksi negatif.
4.	Jukir dengan status 'Mitra Resmi' tidak dapat dihapus dari sistem, hanya bisa dinonaktifkan.
5.	Akun admin pertama (super admin) dibuat via seeder, tidak bisa dihapus dari UI.
6.	Admin tidak dapat mengubah role dirinya sendiri.
7.	Satu lokasi parkir dapat memiliki lebih dari satu jukir aktif.
8.	Perubahan status jukir dari 'Prospek Mitra' ke 'Mitra Resmi' hanya dapat dilakukan oleh Admin.

13. Persyaratan Non-Fungsional
Aspek	Persyaratan
Performa	Halaman dashboard dan daftar data harus load dalam < 3 detik untuk 1000+ record (gunakan pagination, eager loading Eloquent).
Keamanan	Gunakan CSRF token pada semua form POST. Password di-hash dengan bcrypt. Role-based access control (RBAC) ketat via Middleware.
Validasi Data	Semua input form divalidasi di backend menggunakan Laravel Form Request. Validasi NIK: 16 digit numerik. Validasi nominal setoran: angka positif.
Backup	Database di-backup otomatis harian (konfigurasi di server, bukan scope aplikasi).
Browser Support	Chrome, Firefox, Edge versi terbaru (2 versi terakhir). Tidak perlu support IE.

14. Estimasi Milestone Pengerjaan (Magang)
#	Milestone	Deliverable	Durasi Est.
1	Setup & Fondasi	Instalasi Laravel, konfigurasi DB, migrasi tabel, seeder admin, layout Blade + Tailwind	3-4 hari
2	Autentikasi & RBAC	Login/logout, middleware role, redirect berdasarkan role, halaman dashboard kerangka	2-3 hari
3	Modul Lokasi Parkir	CRUD lokasi parkir, validasi, tampil daftar dengan filter	2-3 hari
4	Modul Data Jukir	CRUD jukir, upload foto, status badge, halaman detail + riwayat	4-5 hari
5	Modul Setoran	Form input setoran, daftar setoran, rekap per jukir/lokasi	3-4 hari
6	Dashboard & Grafik	Stat cards, Chart.js tren setoran, tabel ringkasan terbaru	2-3 hari
7	Laporan & Export	Export PDF (DomPDF) dan Excel (Maatwebsite), halaman cetak	3-4 hari
8	Manajemen User	Admin: CRUD akun staf, toggle aktif/nonaktif	2 hari
9	Testing & Polishing	Bug fix, validasi edge case, UI polish, dokumentasi penggunaan	3-4 hari

15. Glosarium
Istilah	Definisi
Jukir	Singkatan dari Juru Parkir. Orang yang mengelola/menjaga area parkir.
Jukir Liar	Juru parkir yang beroperasi tanpa izin resmi dari Dishub.
Mitra Parkir Resmi	Jukir yang telah diformalkan dan memiliki perjanjian kerja sama resmi dengan Dishub.
Setoran	Pendapatan yang dilaporkan dari hasil pengelolaan area parkir oleh jukir.
Prospek Mitra	Status jukir yang sedang dalam proses evaluasi untuk menjadi mitra resmi.
Admin Pusat	Pengguna sistem dengan role admin yang bertugas monitoring dan verifikasi.
Staf Operasional	Pengguna sistem dengan role staf yang bertugas input data di lapangan.
Dishub	Dinas Perhubungan DKI Jakarta.
NIK	Nomor Induk Kependudukan - nomor identitas nasional 16 digit.
CRUD	Create, Read, Update, Delete - operasi dasar manajemen data.
RBAC	Role-Based Access Control - sistem kontrol akses berdasarkan peran pengguna.

— Akhir Dokumen PRD —
Dokumen ini dibuat untuk keperluan program magang di Unit Pengelola Perparkiran Dishub DKI Jakarta Timur.
