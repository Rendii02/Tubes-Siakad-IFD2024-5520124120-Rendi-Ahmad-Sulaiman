# Link Hosting
https://rendias.gt.tc/login

# Akun Admin
Email: admin@siakad.local
Password: password123

# Akun Mahasiswa:
Email: mahasiswa@siakad.local
Password: password123

# Dokumentasi Interface Aplikasi Sistem Manajemen Akademik

Aplikasi ini dibangun menggunakan **Laravel** dan berfungsi sebagai sistem manajemen akademik yang mengintegrasikan berbagai fitur untuk mengelola data dosen, mahasiswa, mata kuliah, jadwal, dan KRS (Kartu Rencana Studi).


# Daftar Interface

# 1. **Login** (`Login.png`)
Interface halaman masuk sistem. Pengguna dapat memasukkan kredensial (email/username dan password) untuk mengakses aplikasi. Terdapat kolom input untuk email dan password, serta tombol login dan link untuk lupa password.

# 2. **Akun** (`Akun.png`)
Halaman profil/pengaturan akun pengguna. Menampilkan informasi akun yang sedang digunakan, termasuk data pribadi dan opsi untuk memperbarui atau mengubah pengaturan akun seperti password.



# Dashboard

# 3. **Dashboard Admin** (`Dashboard Admin.png`)
Halaman utama untuk pengguna dengan role admin. Menampilkan ringkasan statistik sistem seperti jumlah mahasiswa, dosen, mata kuliah, jadwal, dan KRS. Biasanya dilengkapi dengan grafik atau widget untuk quick access ke berbagai modul.

# 4. **Dashboard Mahasiswa** (`Dashboard Mahasiswa.png`)
Halaman utama untuk pengguna dengan role mahasiswa. Menampilkan informasi akademik mahasiswa seperti daftar mata kuliah yang diambil, jadwal kuliah, IPK, dan status KRS.


# Manajemen Data Dosen

# 5. **Data Dosen** (`Data Dosen.png`)
Halaman untuk menampilkan daftar semua dosen. Menyajikan tabel berisi informasi dosen seperti NIP, nama, bidang studi/keahlian, dan status. Dilengkapi dengan tombol untuk menambah, mengedit, dan menghapus data dosen.

# 6. **Tambah Data Dosen** (`Tambah Data Dosen.png`)
Form untuk menambahkan dosen baru ke sistem. Berisi field input seperti NIP, nama dosen, email, no telepon, bidang keahlian, dan informasi lainnya yang relevan.

# 7. **Edit Data Dosen** (`Edit Data Dosen.png`)
Form untuk mengubah informasi dosen yang sudah ada. Serupa dengan form tambah dosen, namun field sudah terisi dengan data dosen sebelumnya.


# Manajemen Data Mahasiswa

# 8. **Data Mahasiswa** (`Data Mahasiswa.png`)
Halaman untuk menampilkan daftar semua mahasiswa. Menyajikan tabel berisi informasi mahasiswa seperti NPM, nama, email, no telepon, dan status akademik. Dilengkapi dengan fitur pencarian, filter, dan tombol aksi (tambah, edit, hapus, lihat detail).

#  9. **Tambah Data Mahasiswa** (`Tambah Data mahasiswa.png`)
Form untuk mendaftarkan mahasiswa baru ke sistem. Berisi field input seperti NPM, nama, email, no telepon, program studi, tahun masuk, dan informasi akademik lainnya.

#  10. **Edit Data Mahasiswa** (`Edit Data Mahasiswa.png`)
Form untuk mengubah informasi mahasiswa yang sudah terdaftar. Field sudah terisi dengan data mahasiswa sebelumnya dan dapat diupdate sesuai kebutuhan.

# 11. **Detail Data Mahasiswa** (`Detail Data Mahasiswa.png`)
Halaman untuk melihat informasi lengkap dari satu mahasiswa. Menampilkan data pribadi, akademik, jadwal kuliah yang diambil, nilai, dan riwayat akademik mahasiswa tersebut.


# Manajemen Data Mata Kuliah

# 12. **Data Mata Kuliah** (`Data Mata Kuliah.png`)
Halaman untuk menampilkan daftar semua mata kuliah. Menyajikan tabel berisi informasi mata kuliah seperti kode, nama, SKS, semester, dan dosen pengampu. Dilengkapi dengan tombol untuk menambah, mengedit, dan menghapus.

# 13. **Tambah Mata Kuliah** (`Tambah Mata Kuliah.png`)
Form untuk menambahkan mata kuliah baru ke sistem. Berisi field input seperti kode mata kuliah, nama, SKS (Satuan Kredit Semester), semester, deskripsi, dan dosen pengampu.

# 14. **Edit Mata Kuliah** (`Edit Mata Kuliah.png`)
Form untuk mengubah informasi mata kuliah yang sudah ada. Field sudah terisi dengan data mata kuliah sebelumnya.

# 15. **Detail Mata Kuliah** (`Detail Mata Kuliah.png`)
Halaman untuk melihat informasi lengkap dari satu mata kuliah. Menampilkan detail mata kuliah termasuk deskripsi, dosen pengampu, jadwal kelas, dan daftar mahasiswa yang mengambil mata kuliah tersebut.


# Manajemen Jadwal Kuliah

# 16. **Data Jadwal** (`Data Jadwal.png`)
Halaman untuk menampilkan daftar jadwal kuliah. Menyajikan tabel berisi informasi jadwal seperti mata kuliah, hari, jam, ruangan, dan dosen pengampu. Dilengkapi dengan fitur pencarian dan tombol untuk menambah, mengedit, dan menghapus jadwal.

# 17. **Tambah Jadwal** (`Tambah Jadwal.png`)
Form untuk menambahkan jadwal kuliah baru. Berisi field input seperti mata kuliah, hari dalam seminggu, jam mulai, jam selesai, ruangan, dosen pengampu, dan kapasitas kelas.

# 18. **Edit Jadwal** (`Edit Jadwal.png`)
Form untuk mengubah jadwal kuliah yang sudah ada. Field sudah terisi dengan data jadwal sebelumnya.

# 19. **Detail Jadwal** (`Detail Jadwal.png`)
Halaman untuk melihat informasi lengkap dari satu jadwal. Menampilkan detail jadwal termasuk mata kuliah, waktu, lokasi, dosen pengampu, dan daftar mahasiswa yang mengikuti kelas tersebut.


# Manajemen KRS (Kartu Rencana Studi)

# 20. **KRS Mahasiswa** (`KRS Mahasiswa.png`)
Halaman untuk mahasiswa membuat atau melihat KRS mereka. Menampilkan daftar mata kuliah yang tersedia beserta jadwalnya, dan memberikan opsi untuk memilih mata kuliah yang ingin diambil dengan validasi terhadap konflik jadwal dan beban maksimal SKS.

# 21. **KRS yang Diambil** (`KRS yang diambil.png`)
Halaman untuk melihat KRS yang telah dikonfirmasi/disetujui. Menampilkan daftar lengkap mata kuliah yang telah dipilih oleh mahasiswa, total SKS, jadwal, dan informasi status KRS (menunggu persetujuan, disetujui, dll).


# Teknologi yang Digunakan

- **Backend**: Laravel (PHP Framework)
- **Database**: MySQL/MariaDB
- **Frontend**: Blade Template Engine
- **Build Tool**: Vite
- **Styling**: CSS

---

# Catatan
Semua interface di atas dirancang untuk memberikan pengalaman pengguna yang intuitif dalam mengelola data akademik. Sistem ini mendukung multiple role (Admin dan Mahasiswa) dengan akses yang sesuai dengan hak mereka masing-masing.
