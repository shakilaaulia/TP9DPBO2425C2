# TP9DPBO2425C2

## JANJI
Saya Shakila Aulia dengan NIM 2403086 mengerjakan Tugas Praktikum 8 dalam mata kuliah Desain dan Pemograman Berorientasi Objek untuk keberkahanNya maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin
## Desain Program

Proyek ini adalah implementasi operasi CRUD (Create, Read, Update, Delete) untuk entitas Pembalap dan Sirkuit menggunakan PHP dengan pola arsitektur **Model-View-Presenter (MVP)**.

### 1. Model
Bertanggung jawab penuh atas manajemen data dan interaksi dengan database.
* **DB.php** Kelas dasar untuk mengelola koneksi database MySQL menggunakan PDO.
* **TabelPembalap.php & TabelSirkuit.php** Berisi query SQL (`SELECT`, `INSERT`, `UPDATE`, `DELETE`) untuk memanipulasi data di tabel database.
* **Pembalap.php & Sirkuit.php** Kelas entitas (objek) yang merepresentasikan satu baris data dari database.

### 2. View
Bertanggung jawab untuk menyajikan data kepada pengguna. Lapisan ini tidak boleh mengandung logika bisnis atau query database.

* **KontrakView.php** Interface yang menjamin setiap View memiliki metode standar untuk menampilkan data.
* **ViewPembalap.php & ViewSirkuit.php** Menerima data matang dari Presenter, memuat template HTML, dan mengganti *placeholder* dengan data asli.
* **templates/*.html** File HTML murni (seperti `skin.html`, `form.html`) yang berisi desain antarmuka.

### 3. Presenter
Bertindak sebagai "otak" atau perantara. Presenter mengambil data dari Model, memprosesnya, dan memerintahkan View untuk menampilkannya.

* **KontrakPresenter.php** Interface yang mendefinisikan metode wajib (CRUD) yang harus dimiliki setiap Presenter.
* **PresenterPembalap.php & PresenterSirkuit.php** Mengatur alur kerja. Menerima input dari `index.php`, memanggil Model untuk ambil data, lalu mengirim data tersebut ke View.

---

## Alur Program

### A. Tampilan Awal (Index / Read)

Pengguna mengakses `index.php`. Sistem mengecek parameter `modul` (default: pembalap).

1.  **Routing:** `index.php` menginisialisasi Model, View, dan Presenter yang sesuai.
2.  **Presenter:** Metode `tampilkanPembalap()` atau `prosesTampilList()` dipanggil.
3.  **Model:** Menjalankan query `SELECT *` dan mengembalikan array data.
4.  **View:** Menerima list data, merendernya ke dalam tabel HTML, dan mengembalikannya sebagai string ke `index.php` untuk ditampilkan.

### B. Proses Tambah Data (Create)

1.  **Permintaan Form:** Pengguna mengklik tombol "Tambah". `index.php` meminta Presenter menampilkan form kosong lewat View.
2.  **Input Data:** Pengguna mengisi data dan menekan tombol Submit (POST).
3.  **Routing:** `index.php` mendeteksi `$_POST['action'] == 'add'`.
4.  **Presenter:** Menerima data input, lalu memanggil Model (`addPembalap` atau `addSirkuit`).
5.  **Model:** Menjalankan query `INSERT INTO` ke database.
6.  **Redirect:** Setelah sukses, halaman dialihkan kembali ke daftar utama (`header("Location: index.php")`).

### C. Alur Pembaruan Data (Update / Edit)

Proses ini melibatkan pengambilan data lama dan penyimpanan data baru.

1.  **Permintaan Form Edit (GET):** Pengguna mengklik "Edit" pada tabel (`index.php?screen=edit&id=1`).
2.  **Presenter:** Meminta Model mengambil data spesifik berdasarkan ID (`getById`).
3.  **View:** Presenter mengirim data tersebut ke View. View mengisi kolom input pada form dengan data lama.
4.  **Proses Update (POST):** Pengguna mengubah isian dan klik "Simpan".
5.  **Routing:** `index.php` mendeteksi `$_POST['action'] == 'edit'`.
6.  **Presenter:** Meminta Model untuk memperbarui data (`updatePembalap` atau `updateSirkuit`).
7.  **Model:** Menjalankan query `UPDATE` ke database.
8.  **Redirect:** Kembali ke halaman daftar utama.

### D. Alur Penghapusan Data (Delete)

1.  **Permintaan Delete:** Pengguna mengklik tombol "Hapus" (`index.php?action=delete&id=1`).
2.  **Routing:** `index.php` mendeteksi parameter delete.
3.  **Presenter:** Memanggil metode hapus (`hapusPembalap` atau `prosesHapus`).
4.  **Model:** Menjalankan query `DELETE FROM` di database.
5.  **Redirect:** Sistem mengembalikan pengguna ke halaman daftar utama.

---

## Dokumentasi

### Page Pembalap (CRUD)
![pembalap-ezgif com-video-to-gif-converter](https://github.com/user-attachments/assets/7b899997-7200-474c-87de-8066cc4ac1ef)


### Page Sirkuit (CRUD)
![Sirkuit-ezgif com-video-to-gif-converter](https://github.com/user-attachments/assets/f9141be1-bf23-45ce-8334-852fe972c0ff)

