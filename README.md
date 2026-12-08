# PBO Praktikum Pertemuan 10 — Final dan Friend dalam PHP

Kumpulan kode praktikum Pemrograman Berorientasi Objek (PBO) pertemuan 10 tentang
**Final Class**, **Final Method**, dan **alternatif Friend** (akses melalui public method/getter) di PHP 8+.

## Struktur folder

| File | Materi |
|---|---|
| `01_class_biasa.php` | Inheritance dan overriding |
| `02_final_class.php` | Pembatasan inheritance dengan `final class` |
| `03_final_method.php` | Pembatasan overriding dengan `final public function` |
| `04_final_polymorphism.php` | Final method + polymorphism |
| `05_private_access.php` | Pembatasan akses property `private` |
| `06_friend_alternatif.php` | Interaksi antar-class melalui getter (alternatif Friend) |
| `07_integrasi_mahasiswa.php` | Integrasi seluruh konsep (data mahasiswa & UKT) |
| `08_tugas_pegawai.php` | Tugas mandiri — data pegawai |
| `eksperimen_lanjutan/` | Variasi kode untuk eksperimen lanjutan (sebagian sengaja memicu error) |

### Isi `eksperimen_lanjutan/`

| File | Hasil |
|---|---|
| `01b_mobil_tanpa_override.php` | Output: `Kendaraan sedang berjalan` |
| `02b_mewariskan_final_class.php` | Fatal error: *Class Mobil cannot extend final class Kendaraan* |
| `03b_override_final_method.php` | Fatal error: *Cannot override final method Mahasiswa::peraturan()* |
| `04b_tambah_sapi.php` | Menambah class `Sapi` tanpa mengubah fungsi `tampilkan()` |
| `05b_akses_private_langsung.php` | Error: *Cannot access private property Mahasiswa::$nilai* |
| `06b_dosen_akses_langsung.php` | Error: *Cannot access private property Mahasiswa::$nilai* |
| `07b_override_getNim.php` | Fatal error: *Cannot override final method Mahasiswa::getNim()* |
| `07c_mewariskan_laporan.php` | Fatal error: *Class LaporanKhusus cannot extend final class LaporanMahasiswa* |

## Cara menjalankan

1. Salin folder `PBO10_Final_Friend` ke `C:\xampp\htdocs\`.
2. Aktifkan **Apache** melalui XAMPP Control Panel (MySQL tidak diperlukan).
3. Buka di browser, contoh: `http://localhost/PBO10_Final_Friend/08_tugas_pegawai.php`

Atau tanpa XAMPP (PHP CLI):

```bash
php -S localhost:8000
# buka http://localhost:8000/08_tugas_pegawai.php
```

## Output tugas mandiri

| NIP | Nama | Jenis | Gaji |
|---|---|---|---|
| P001 | Andi | Tetap | Rp6.000.000 |
| P002 | Siti | Kontrak | Rp4.000.000 |
| P003 | Budi | Tetap | Rp6.000.000 |

Gaji pegawai tetap = gaji pokok Rp4.000.000 + tunjangan Rp2.000.000; pegawai kontrak = gaji pokok saja.
