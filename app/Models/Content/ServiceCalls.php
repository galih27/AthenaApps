<?php

namespace App\Models\Content;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ServiceCalls extends Model
{
    use HasFactory;

    protected $table = 'service_calls';

    protected $fillable = [
        'kode_perusahaan', 'site', 'kategori', 'tanggal_pendaftaran', 'nomor_pendaftaran',
        'tanggal_service', 'nomor_antrian', 'nomor_service_call', 'jenis_layanan', 'jenis_garansi',
        'referensi_pembebasan_biaya', 'stock_in', 'status_confirm_stok', 'tipe_demand', 'status_service_call',
        'status_pembayaran', 'status_pending', 'status_cancel', 'nama_stnk', 'status',
        'biaya_komponen', 'biaya_jasa', 'biaya_lain_ppn', 'biaya_lain_non_ppn', 'total_biaya_servis',
        'total_diskon', 'total_biaya_setelah_diskon', 'total_biaya_servis_ppn', 'mata_uang', 'jaminan',
        'sisa_yang_harus_dibayar', 'metode_pembayaran', 'referensi_jaminan', 'nomor_seri', 'vin',
        'nomor_polisi', 'kode_customer_penagihan', 'nama_customer_penagihan', 'nomor_ktp', 'nama_ktp',
        'alamat_ktp', 'kelurahan_desa_ktp', 'kecamatan_ktp', 'kota_ktp', 'provinsi_ktp', 'nomor_npwp',
        'nama_npwp', 'alamat_npwp', 'kota_npwp', 'kode_toko_pemilik', 'nama_pemilik', 'alamat_pemilik',
        'kelurahan_desa_pemilik', 'kecamatan_pemilik', 'kota_pemilik', 'provinsi_pemilik', 'nomor_telepon',
        'nomor_hp', 'email', 'kelengkapan_produk', 'deskripsi_keluhan', 'kondisi_fisik', 'keterangan',
        'nomor_invoice', 'tanggal_invoice', 'status_pengerjaan', 'nik_teknisi', 'nama_teknisi',
        'produk_pengganti', 'nomor_seri_pengganti', 'dibuat_oleh', 'dibuat_pada', 'diubah_oleh', 'diubah_pada',
        'tanggal_serah_terima', 'alasan_diskon', 'total_persentase_diskon', 'pic_persetujuan_diskon',
        'invoice_ke_hit', 'usia_lso', 'photos', 'template_file'
    ];

    protected $casts = [
        'tanggal_service' => 'date',
        'tanggal_pendaftaran' => 'date',
        'tanggal_invoice' => 'date',
        'dibuat_pada' => 'datetime',
        'diubah_pada' => 'datetime',
        'tanggal_serah_terima' => 'datetime',
        'photos' => 'array',
        'biaya_komponen' => 'decimal:2',
        'biaya_jasa' => 'decimal:2',
        'biaya_lain_ppn' => 'decimal:2',
        'biaya_lain_non_ppn' => 'decimal:2',
        'total_biaya_servis' => 'decimal:2',
        'total_diskon' => 'decimal:2',
        'total_biaya_setelah_diskon' => 'decimal:2',
        'total_biaya_servis_ppn' => 'decimal:2',
        'jaminan' => 'decimal:2',
        'sisa_yang_harus_dibayar' => 'decimal:2',
    ];
}
