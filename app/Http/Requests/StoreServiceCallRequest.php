<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreServiceCallRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Pastikan user diizinkan melakukan ini
    }

    public function rules(): array
    {
        return [
            // Identitas & Pendaftaran
            'kode_perusahaan' => 'nullable|string|max:255',
            'site' => 'nullable|string|max:255',
            'kategori' => 'nullable|string|max:255',
            'tanggal_pendaftaran' => 'nullable|date',
            'nomor_pendaftaran' => 'nullable|string|max:255',
            'tanggal_service' => 'nullable|date',
            'nomor_antrian' => 'nullable|string|max:255',
            'nomor_service_call' => 'required|string|max:255',
            'jenis_layanan' => 'nullable|string|max:255',
            'jenis_garansi' => 'nullable|string|max:255',
            'referensi_pembebasan_biaya' => 'nullable|string|max:255',
            'stock_in' => 'nullable|string|max:255',
            'status_confirm_stok' => 'nullable|string|max:255',
            'tipe_demand' => 'nullable|string|max:255',
            'status_service_call' => 'nullable|string|max:255',
            'status_pembayaran' => 'nullable|string|max:255',
            'status_pending' => 'nullable|string|max:255',
            'status_cancel' => 'nullable|string|max:255',
            'nama_stnk' => 'nullable|string|max:255',

            // Finansial
            'biaya_komponen' => 'required|numeric|min:0',
            'biaya_jasa' => 'required|numeric|min:0',
            'biaya_lain_ppn' => 'required|numeric|min:0',
            'biaya_lain_non_ppn' => 'required|numeric|min:0',
            'total_biaya_servis' => 'required|numeric|min:0',
            'total_diskon' => 'required|numeric|min:0',
            'total_biaya_setelah_diskon' => 'required|numeric|min:0',
            'total_biaya_servis_ppn' => 'required|numeric|min:0',
            'mata_uang' => 'required|string|max:50',
            'jaminan' => 'required|numeric|min:0',
            'sisa_yang_harus_dibayar' => 'required|numeric|min:0',
            'metode_pembayaran' => 'nullable|string|max:255',
            'referensi_jaminan' => 'nullable|string|max:255',

            // Data Produk & Teknis
            'nomor_seri' => 'nullable|string|max:255',
            'vin' => 'nullable|string|max:255',
            'nomor_polisi' => 'nullable|string|max:255',
            'kode_customer_penagihan' => 'nullable|string|max:255',
            'nama_customer_penagihan' => 'required|string|max:255',
            'nomor_ktp' => 'nullable|string|max:255',
            'nama_ktp' => 'nullable|string|max:255',
            'alamat_ktp' => 'nullable|string',
            'kelurahan_desa_ktp' => 'nullable|string|max:255',
            'kecamatan_ktp' => 'nullable|string|max:255',
            'kota_ktp' => 'nullable|string|max:255',
            'provinsi_ktp' => 'nullable|string|max:255',
            'nomor_npwp' => 'nullable|string|max:255',
            'nama_npwp' => 'nullable|string|max:255',
            'alamat_npwp' => 'nullable|string',
            'kota_npwp' => 'nullable|string|max:255',
            'kode_toko_pemilik' => 'nullable|string|max:255',
            'nama_pemilik' => 'nullable|string|max:255',
            'alamat_pemilik' => 'nullable|string',
            'kelurahan_desa_pemilik' => 'nullable|string|max:255',
            'kecamatan_pemilik' => 'nullable|string|max:255',
            'kota_pemilik' => 'nullable|string|max:255',
            'provinsi_pemilik' => 'nullable|string|max:255',
            'nomor_telepon' => 'nullable|string|max:255',
            'nomor_hp' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'kelengkapan_produk' => 'nullable|string',
            'deskripsi_keluhan' => 'nullable|string',
            'kondisi_fisik' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
            'nomor_invoice' => 'nullable|string|max:255',
            'tanggal_invoice' => 'nullable|date',
            'status_pengerjaan' => 'nullable|string|max:255',
            'nik_teknisi' => 'nullable|string|max:255',
            'nama_teknisi' => 'nullable|string|max:255',
            'produk_pengganti' => 'nullable|string|max:255',
            'nomor_seri_pengganti' => 'nullable|string|max:255',
            'dibuat_oleh' => 'nullable|string|max:255',
            'dibuat_pada' => 'nullable|date_format:Y-m-d H:i:s',
            'diubah_oleh' => 'nullable|string|max:255',
            'diubah_pada' => 'nullable|date_format:Y-m-d H:i:s',
            'tanggal_serah_terima' => 'nullable|date_format:Y-m-d H:i:s',
            'alasan_diskon' => 'nullable|string',
            'total_persentase_diskon' => 'nullable|string|max:50',
            'pic_persetujuan_diskon' => 'nullable|string|max:255',
            'invoice_ke_hit' => 'nullable|string|max:255',
            'usia_lso' => 'nullable|integer',
            'status' => 'required|string|max:255',
            'photos' => 'nullable|json',
            'template_file' => 'nullable|string|max:255',
        ];
    }
}
