<?php

namespace App\Imports;

use App\Models\Content\ServiceCalls;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Carbon\Carbon;

class ServiceCallsImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new ServiceCalls([
            'kode_perusahaan' => $row['kode_perusahaan'] ?? null,
            'site' => $row['site'] ?? null,
            'kategori' => $row['kategori'] ?? null,
            'tanggal_pendaftaran' => isset($row['tanggal_pendaftaran']) ? $this->parseDate($row['tanggal_pendaftaran']) : null,
            'nomor_pendaftaran' => $row['nomor_pendaftaran'] ?? null,
            'tanggal_service' => isset($row['tanggal_service']) ? $this->parseDate($row['tanggal_service']) : null,
            'nomor_antrian' => $row['nomor_antrian'] ?? null,
            'nomor_service_call' => $row['nomor_service_call'],
            'jenis_layanan' => $row['jenis_layanan'] ?? null,
            'jenis_garansi' => $row['jenis_garansi'] ?? null,
            'referensi_pembebasan_biaya' => $row['referensi_pembebasan_biaya'] ?? null,
            'stock_in' => $row['stock_in'] ?? null,
            'status_confirm_stok' => $row['status_confirm_stok'] ?? null,
            'tipe_demand' => $row['tipe_demand'] ?? null,
            'status_service_call' => $row['status_service_call'] ?? null,
            'status_pembayaran' => $row['status_pembayaran'] ?? null,
            'status_pending' => $row['status_pending'] ?? null,
            'status_cancel' => $row['status_cancel'] ?? null,
            'nama_stnk' => $row['nama_stnk'] ?? null,
            'biaya_komponen' => $row['biaya_komponen'] ?? 0,
            'biaya_jasa' => $row['biaya_jasa'] ?? 0,
            'biaya_lain_ppn' => $row['biaya_lain_ppn'] ?? 0,
            'biaya_lain_non_ppn' => $row['biaya_lain_non_ppn'] ?? 0,
            'total_biaya_servis' => $row['total_biaya_servis'] ?? 0,
            'total_diskon' => $row['total_diskon'] ?? 0,
            'total_biaya_setelah_diskon' => $row['total_biaya_setelah_diskon'] ?? 0,
            'total_biaya_servis_ppn' => $row['total_biaya_servis_ppn'] ?? 0,
            'mata_uang' => $row['mata_uang'] ?? 'IDR',
            'jaminan' => $row['jaminan'] ?? 0,
            'sisa_yang_harus_dibayar' => $row['sisa_yang_harus_dibayar'] ?? 0,
            'metode_pembayaran' => $row['metode_pembayaran'] ?? null,
            'referensi_jaminan' => $row['referensi_jaminan'] ?? null,
            'nomor_seri' => $row['nomor_seri'] ?? null,
            'vin' => $row['vin'] ?? null,
            'nomor_polisi' => $row['nomor_polisi'] ?? null,
            'kode_customer_penagihan' => $row['kode_customer_penagihan'] ?? null,
            'nama_customer_penagihan' => $row['nama_customer_penagihan'] ?? null,
            'nomor_ktp' => $row['nomor_ktp'] ?? null,
            'nama_ktp' => $row['nama_ktp'] ?? null,
            'alamat_ktp' => $row['alamat_ktp'] ?? null,
            'kelurahan_desa_ktp' => $row['kelurahan_desa_ktp'] ?? null,
            'kecamatan_ktp' => $row['kecamatan_ktp'] ?? null,
            'kota_ktp' => $row['kota_ktp'] ?? null,
            'provinsi_ktp' => $row['provinsi_ktp'] ?? null,
            'nomor_npwp' => $row['nomor_npwp'] ?? null,
            'nama_npwp' => $row['nama_npwp'] ?? null,
            'alamat_npwp' => $row['alamat_npwp'] ?? null,
            'kota_npwp' => $row['kota_npwp'] ?? null,
            'kode_toko_pemilik' => $row['kode_toko_pemilik'] ?? null,
            'nama_pemilik' => $row['nama_pemilik'] ?? null,
            'alamat_pemilik' => $row['alamat_pemilik'] ?? null,
            'kelurahan_desa_pemilik' => $row['kelurahan_desa_pemilik'] ?? null,
            'kecamatan_pemilik' => $row['kecamatan_pemilik'] ?? null,
            'kota_pemilik' => $row['kota_pemilik'] ?? null,
            'provinsi_pemilik' => $row['provinsi_pemilik'] ?? null,
            'nomor_telepon' => $row['nomor_telepon'] ?? null,
            'nomor_hp' => $row['nomor_hp'] ?? null,
            'email' => $row['email'] ?? null,
            'kelengkapan_produk' => $row['kelengkapan_produk'] ?? null,
            'deskripsi_keluhan' => $row['deskripsi_keluhan'] ?? null,
            'kondisi_fisik' => $row['kondisi_fisik'] ?? null,
            'keterangan' => $row['keterangan'] ?? null,
            'nomor_invoice' => $row['nomor_invoice'] ?? null,
            'tanggal_invoice' => isset($row['tanggal_invoice']) ? $this->parseDate($row['tanggal_invoice']) : null,
            'status_pengerjaan' => $row['status_pengerjaan'] ?? null,
            'nik_teknisi' => $row['nik_teknisi'] ?? null,
            'nama_teknisi' => $row['nama_teknisi'] ?? null,
            'produk_pengganti' => $row['produk_pengganti'] ?? null,
            'nomor_seri_pengganti' => $row['nomor_seri_pengganti'] ?? null,
            'dibuat_oleh' => $row['dibuat_oleh'] ?? null,
            'dibuat_pada' => isset($row['dibuat_pada']) ? $this->parseDate($row['dibuat_pada']) : null,
            'diubah_oleh' => $row['diubah_oleh'] ?? null,
            'diubah_pada' => isset($row['diubah_pada']) ? $this->parseDate($row['diubah_pada']) : null,
            'tanggal_serah_terima' => isset($row['tanggal_serah_terima']) ? $this->parseDate($row['tanggal_serah_terima']) : null,
            'alasan_diskon' => $row['alasan_diskon'] ?? null,
            'total_persentase_diskon' => $row['total_persentase_diskon'] ?? null,
            'pic_persetujuan_diskon' => $row['pic_persetujuan_diskon'] ?? null,
            'invoice_ke_hit' => $row['invoice_ke_hit'] ?? null,
            'usia_lso' => $row['usia_lso'] ?? null,
            'status' => $row['status'] ?? 'draft',
            'photos' => isset($row['photos']) && !empty($row['photos']) ? json_decode($row['photos'], true) : null,
            'template_file' => $row['template_file'] ?? null,
        ]);
    }

    public function rules(): array
    {
        return [
            'nomor_service_call' => 'required',
        ];
    }

    private function parseDate($date)
    {
        if (empty($date)) {
            return null;
        }

        // Handle Excel date serial number
        if (is_numeric($date)) {
            return Carbon::instance(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($date));
        }

        // Handle string dates
        try {
            return Carbon::parse($date);
        } catch (\Exception $e) {
            return null;
        }
    }
}
