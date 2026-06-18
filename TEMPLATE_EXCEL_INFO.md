# Template Excel Service Calls - 83 Kolom

## Informasi Template

Template Excel untuk import data Service Calls berisi **83 kolom** yang sesuai dengan struktur database (dari total 85 kolom, 2 kolom auto-generated: `id`, `created_at`, `updated_at`).

### Fitur Template

✅ **83 kolom lengkap** sesuai dengan database  
✅ **Header berwarna biru** untuk kemudahan identifikasi  
✅ **Kolom wajib (nomor_service_call) berwarna kuning**  
✅ **Baris contoh data** dengan background abu-abu  
✅ **Auto-size columns** untuk kemudahan membaca  
✅ **Freeze pane** pada baris header  
✅ **Comment instruksi** di cell A1  

### Cara Download Template

1. Login ke aplikasi
2. Buka halaman Service Calls (`/servicecalls`)
3. Klik button **"Upload Excel"** di pojok kanan atas
4. Di dalam modal, klik **"Download Template Excel"**
5. File `template_service_calls.xlsx` akan terdownload

### Struktur Template

```
Baris 1: HEADER (81 kolom) - Background Biru
Baris 2: CONTOH DATA - Background Abu-abu (bisa dihapus)
Baris 3+: ISI DATA ANDA DI SINI
```

### Kolom Wajib

⚠️ **nomor_service_call** (Kolom H) - Ditandai dengan background kuning

### Kategori Kolom (83 Total)

#### Identitas Dasar (10 kolom)
- kode_perusahaan, site, kategori
- tanggal_pendaftaran, nomor_pendaftaran
- tanggal_service, nomor_antrian
- **nomor_service_call** ⚠️
- jenis_layanan, jenis_garansi

#### Status & Referensi (10 kolom)
- referensi_pembebasan_biaya, stock_in
- status_confirm_stok, tipe_demand
- status_service_call, status_pembayaran
- status_pending, status_cancel
- nama_stnk, status

#### Data Finansial (15 kolom)
- biaya_komponen, biaya_jasa
- biaya_lain_ppn, biaya_lain_non_ppn
- total_biaya_servis, total_diskon
- total_biaya_setelah_diskon, total_biaya_servis_ppn
- mata_uang, jaminan
- sisa_yang_harus_dibayar, metode_pembayaran
- referensi_jaminan, nomor_seri, vin

#### Data Customer & Pemilik (25 kolom)
- nomor_polisi, kode_customer_penagihan, nama_customer_penagihan
- nomor_ktp, nama_ktp, alamat_ktp
- kelurahan_desa_ktp, kecamatan_ktp, kota_ktp, provinsi_ktp
- nomor_npwp, nama_npwp, alamat_npwp, kota_npwp
- kode_toko_pemilik, nama_pemilik, alamat_pemilik
- kelurahan_desa_pemilik, kecamatan_pemilik, kota_pemilik, provinsi_pemilik
- nomor_telepon, nomor_hp, email, kelengkapan_produk

#### Detail Teknis & Metadata (23 kolom)
- deskripsi_keluhan, kondisi_fisik, keterangan
- nomor_invoice, tanggal_invoice, status_pengerjaan
- nik_teknisi, nama_teknisi
- produk_pengganti, nomor_seri_pengganti
- dibuat_oleh, dibuat_pada, diubah_oleh, diubah_pada
- tanggal_serah_terima, alasan_diskon
- total_persentase_diskon, pic_persetujuan_diskon
- invoice_ke_hit, usia_lso, status, photos, template_file

### Format Data

#### Tanggal
```
Format: YYYY-MM-DD
Contoh: 2026-06-01
```

#### Datetime
```
Format: YYYY-MM-DD HH:MM:SS
Contoh: 2026-06-01 10:00:00
```

#### Angka/Finansial
```
Tanpa pemisah ribuan: 500000
Dengan desimal: 500000.50
```

#### Text
```
Text biasa
Kosongkan jika tidak ada data
```

#### Photos (JSON)
```
Format: JSON array string
Contoh: ["foto1.jpg","foto2.jpg","foto3.jpg"]
Kosongkan jika tidak ada foto
```

### Tips Penggunaan

1. **Jangan ubah nama kolom** di baris header
2. **Jangan hapus atau pindah kolom**
3. **Isi minimal kolom nomor_service_call** (wajib)
4. **Hapus baris contoh** (baris 2) sebelum upload jika tidak diperlukan
5. **Pastikan format tanggal benar** (YYYY-MM-DD)
6. **Gunakan angka tanpa pemisah** untuk kolom finansial
7. **Simpan sebagai .xlsx atau .xls**

### Validasi

Sistem akan memvalidasi:
- ✅ Format file (.xlsx atau .xls)
- ✅ Ukuran file (max 10MB)
- ✅ Kolom wajib (nomor_service_call)
- ✅ Format tanggal
- ✅ Tipe data

### Contoh Pengisian Minimal

| nomor_service_call | tanggal_service | nama_pemilik | status |
|--------------------|-----------------|--------------|--------|
| SC-2026-001        | 2026-06-01      | Budi         | active |

### Contoh Pengisian Lengkap

Lihat baris 2 di template Excel yang sudah didownload untuk contoh pengisian lengkap semua 83 kolom.

---

**Catatan:** 
- Kolom `id`, `created_at`, dan `updated_at` akan otomatis diisi oleh sistem saat import
- Kolom `photos` berisi JSON array untuk menyimpan nama file foto
