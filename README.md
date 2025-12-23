# Praktikum 13 & 14 — Implementasi

**Deskripsi singkat:**
- Praktikum ini mengimplementasikan 2 fitur utama: pencarian data dan pagination pada tampilan daftar barang.

**Fitur yang disertakan:**
- **Pencarian Data:** Form pencarian di halaman utama menggunakan klausa SQL LIKE untuk memfilter `nama` barang.
- **Pagination:** Hasil (atau hasil pencarian) dibagi per halaman menggunakan `LIMIT` dan `OFFSET`.

**File penting di project:**
- [index.php](index.php) : Halaman utama—menampilkan tabel, form pencarian, dan pagination.
- [koneksi.php](koneksi.php) : Koneksi MySQL (default: host=localhost, user=root, db=latihan1).
- [tambah.php](tambah.php) : Form + handler untuk menambahkan barang (upload gambar opsional).
- [edit.php](edit.php) : Form + handler untuk mengubah data barang.
- [hapus.php](hapus.php) : Handler untuk menghapus entri (juga menghapus file gambar jika ada).
- [inspect_db.php](inspect_db.php) : Skrip bantuan untuk menampilkan struktur/isi singkat tabel `data_barang`.

**Database / Struktur tabel (ringkas):**
- Database default: `latihan1` (lihat `koneksi.php`).
- Tabel utama: `data_barang` dengan kolom minimal:
    - `id_barang` (primary key)
    - `nama`, `kategori`, `harga_beli`, `harga_jual`, `stok`
- Kolom `gambar` bersifat opsional; jika ada, nama file disimpan dan image diletakkan di folder `img/`.

Contoh SQL untuk menambahkan kolom gambar (opsional):
```sql
ALTER TABLE data_barang ADD COLUMN gambar VARCHAR(255) NULL AFTER stok;
```

**Bagaimana fitur pencarian bekerja (singkat):**
- Form di `index.php` mengirim `q` via GET. Jika `q` ada, query menambahkan:
    `WHERE nama LIKE '{$q}%'` (mengambil nama yang dimulai dengan kata kunci).

**Bagaimana pagination bekerja (singkat):**
- Menghitung total baris dengan `SELECT COUNT(*)` lalu:
    - `per_page` = jumlah item per halaman
    - `offset = (page-1) * per_page`
    - query menambahkan `LIMIT {offset}, {per_page}`


**Catatan & keamanan singkat:**
- Saat ini project menggunakan `mysqli_real_escape_string()` di beberapa titik—untuk produksi, gunakan prepared statements.
- Upload gambar tidak membatasi tipe/ukuran di versi ini; sebaiknya tambahkan validasi (`mime-type`, ukuran max).

**Placeholder screenshot UI (silakan ganti dengan tangkapan layar Anda):**
- Halaman utama:
![](/docs/utama.png)
- Hasil pencarian:
![](/docs/hasilpencarian.png)
- Pagination / Form tambah:
![](/docs/tambah.png)

