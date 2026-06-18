# Service Calls - Dokumentasi

## Fitur yang Tersedia

### 1. **Tampilan Data dengan DataTables**
- Menampilkan data service calls dalam tabel interaktif
- Pagination otomatis
- Sorting per kolom
- Responsive design dengan horizontal scroll

### 2. **Search Box Global**
- Kotak pencarian di atas tabel
- Mencari data dari semua kolom secara real-time
- Terintegrasi dengan server-side processing

### 3. **Upload Excel**
- Button "Upload Excel" di pojok kanan atas
- Modal upload dengan validasi file
- Support format: .xlsx dan .xls
- Maksimal ukuran file: 10MB
- Download template Excel tersedia dengan **83 kolom lengkap**

## Struktur Database

Total: **85 kolom**
- **83 kolom** untuk input user (tersedia di template Excel)
- **2 kolom** auto-generated: `id`, `created_at`, `updated_at`

## Cara Menggunakan

### Upload Data dari Excel

1. **Klik button "Upload Excel"** di pojok kanan atas halaman
2. **Download Template** (opsional):
   - Klik tombol "Download Template Excel" di dalam modal
   - Template berisi 83 kolom dengan header yang sesuai database
   - Baris pertama: Header (background biru)
   - Baris kedua: Contoh data (background abu-abu, bisa dihapus)
   - Kolom H (nomor_service_call) ditandai kuning sebagai kolom WAJIB
3. **Isi data di Excel**:
   - Baris pertama adalah header (jangan diubah)
   - Kolom wajib: `nomor_service_call` (Kolom H)
   - Isi data mulai dari baris ketiga (atau hapus baris 2 dan mulai dari baris 2)
4. **Upload file**:
   - Pilih file Excel yang sudah diisi
   - Klik tombol "Upload"
   - Tunggu proses import selesai
5. **Notifikasi**:
   - Sukses: Data berhasil diimport
   - Gagal: Akan muncul pesan error

### Daftar 83 Kolom Template Excel

#### 1-10: Identitas Dasar
1. kode_perusahaan
2. site
3. kategori
4. tanggal_pendaftaran
5. nomor_pendaftaran
6. tanggal_service
7. nomor_antrian
8. **nomor_service_call** ⚠️ WAJIB
9. jenis_layanan
10. jenis_garansi

#### 11-20: Status & Referensi
11. referensi_pembebasan_biaya
12. stock_in
13. status_confirm_stok
14. tipe_demand
15. status_service_call
16. status_pembayaran
17. status_pending
18. status_cancel
19. nama_stnk
20. status

#### 21-35: Data Finansial
21. biaya_komponen
22. biaya_jasa
23. biaya_lain_ppn
24. biaya_lain_non_ppn
25. total_biaya_servis
26. total_diskon
27. total_biaya_setelah_diskon
28. total_biaya_servis_ppn
29. mata_uang
30. jaminan
31. sisa_yang_harus_dibayar
32. metode_pembayaran
33. referensi_jaminan
34. nomor_seri
35. vin

#### 36-60: Data Customer, KTP, NPWP & Pemilik
36. nomor_polisi
37. kode_customer_penagihan
38. nama_customer_penagihan
39. nomor_ktp
40. nama_ktp
41. alamat_ktp
42. kelurahan_desa_ktp
43. kecamatan_ktp
44. kota_ktp
45. provinsi_ktp
46. nomor_npwp
47. nama_npwp
48. alamat_npwp
49. kota_npwp
50. kode_toko_pemilik
51. nama_pemilik
52. alamat_pemilik
53. kelurahan_desa_pemilik
54. kecamatan_pemilik
55. kota_pemilik
56. provinsi_pemilik
57. nomor_telepon
58. nomor_hp
59. email
60. kelengkapan_produk

#### 61-83: Detail Teknis & Metadata
61. deskripsi_keluhan
62. kondisi_fisik
63. keterangan
64. nomor_invoice
65. tanggal_invoice
66. status_pengerjaan
67. nik_teknisi
68. nama_teknisi
69. produk_pengganti
70. nomor_seri_pengganti
71. dibuat_oleh
72. dibuat_pada
73. diubah_oleh
74. diubah_pada
75. tanggal_serah_terima
76. alasan_diskon
77. total_persentase_diskon
78. pic_persetujuan_diskon
79. invoice_ke_hit
80. usia_lso
81. status
82. photos
83. template_file

**Catatan:** 
- Kolom `id`, `created_at`, dan `updated_at` otomatis diisi oleh sistem
- Kolom `photos` berisi JSON array (contoh: ["foto1.jpg","foto2.jpg"])

### Format Data

#### Format Tanggal
- Format: YYYY-MM-DD (contoh: 2026-06-01)
- Format datetime: YYYY-MM-DD HH:MM:SS (contoh: 2026-06-01 10:00:00)
- Atau gunakan format tanggal Excel standar

#### Format Angka
- Biaya/finansial: Gunakan angka tanpa pemisah ribuan (contoh: 500000)
- Desimal: Gunakan titik sebagai pemisah (contoh: 500000.50)

#### Format Text
- Text biasa untuk kolom string
- Kosongkan jika tidak ada data (akan diisi NULL)

### Contoh Data Excel

| kode_perusahaan | site | nomor_service_call | jenis_layanan | nama_pemilik | status |
|-----------------|------|-------------------|---------------|--------------|--------|
| COMP001 | Jakarta | SC-2026-001 | Perbaikan | Budi Santoso | active |
| COMP001 | Bandung | SC-2026-002 | Maintenance | Siti Aminah | active |

## Routes yang Tersedia

- `GET /servicecalls` - Halaman utama
- `GET /servicecalls/data` - API DataTables (AJAX)
- `POST /servicecalls/import` - Upload Excel
- `GET /servicecalls/template` - Download template Excel (83 kolom)

## Fitur Template Excel

1. **Header berwarna biru** - Mudah dibedakan
2. **Kolom wajib berwarna kuning** - nomor_service_call (Kolom H)
3. **Baris contoh data** - Background abu-abu untuk referensi
4. **Auto-size columns** - Lebar kolom otomatis menyesuaikan
5. **Freeze pane** - Baris header tetap terlihat saat scroll
6. **Comment di cell A1** - Instruksi lengkap

## Troubleshooting

### Data tidak muncul
- Pastikan sudah login
- Cek koneksi database di file `.env`
- Jalankan migration: `php artisan migrate`

### Upload gagal
- Pastikan file format .xlsx atau .xls
- Ukuran file maksimal 10MB
- Kolom `nomor_service_call` wajib diisi
- Pastikan header kolom sesuai dengan template (case-sensitive)

### Error saat import
- Periksa format tanggal (YYYY-MM-DD)
- Pastikan tidak ada karakter khusus yang tidak valid
- Cek log error di `storage/logs/laravel.log`
- Pastikan nomor_service_call unik (tidak duplikat)

### Template tidak sesuai
- Download ulang template dari sistem
- Jangan ubah nama kolom di header
- Jangan hapus atau pindah urutan kolom
