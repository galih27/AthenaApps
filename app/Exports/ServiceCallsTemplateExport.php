<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Color;

class ServiceCallsTemplateExport implements FromArray, WithHeadings, WithStyles, ShouldAutoSize, WithEvents
{
    public function array(): array
    {
        // Return sample data row
        return [
            [
                // 1-10: Identitas Dasar
                'COMP001', // kode_perusahaan
                'Jakarta', // site
                'Service', // kategori
                '2026-06-01', // tanggal_pendaftaran
                'REG-001', // nomor_pendaftaran
                '2026-06-01', // tanggal_service
                'A001', // nomor_antrian
                'SC-2026-001', // nomor_service_call (WAJIB)
                'Perbaikan', // jenis_layanan
                'Resmi', // jenis_garansi
                
                // 11-20: Status & Referensi
                'REF-001', // referensi_pembebasan_biaya
                'Yes', // stock_in
                'Confirmed', // status_confirm_stok
                'Walk-in', // tipe_demand
                'Pending', // status_service_call
                'Lunas', // status_pembayaran
                'No', // status_pending
                'No', // status_cancel
                'Budi Santoso', // nama_stnk
                'active', // status
                
                // 21-35: Data Finansial
                500000, // biaya_komponen
                200000, // biaya_jasa
                50000, // biaya_lain_ppn
                30000, // biaya_lain_non_ppn
                780000, // total_biaya_servis
                50000, // total_diskon
                730000, // total_biaya_setelah_diskon
                803000, // total_biaya_servis_ppn
                'IDR', // mata_uang
                100000, // jaminan
                630000, // sisa_yang_harus_dibayar
                'Transfer', // metode_pembayaran
                'REF-JAM-001', // referensi_jaminan
                'SN123456789', // nomor_seri
                'VIN123456789', // vin
                
                // 36-60: Data Customer, KTP, NPWP & Pemilik
                'B 1234 XYZ', // nomor_polisi
                'CUST001', // kode_customer_penagihan
                'PT. Contoh', // nama_customer_penagihan
                '3201234567890123', // nomor_ktp
                'Budi Santoso', // nama_ktp
                'Jl. Contoh No. 123', // alamat_ktp
                'Kelurahan Contoh', // kelurahan_desa_ktp
                'Kecamatan Contoh', // kecamatan_ktp
                'Jakarta Selatan', // kota_ktp
                'DKI Jakarta', // provinsi_ktp
                '01.234.567.8-901.000', // nomor_npwp
                'PT. Contoh', // nama_npwp
                'Jl. NPWP No. 456', // alamat_npwp
                'Jakarta', // kota_npwp
                'TOKO001', // kode_toko_pemilik
                'Budi Santoso', // nama_pemilik
                'Jl. Pemilik No. 789', // alamat_pemilik
                'Kelurahan Pemilik', // kelurahan_desa_pemilik
                'Kecamatan Pemilik', // kecamatan_pemilik
                'Jakarta Barat', // kota_pemilik
                'DKI Jakarta', // provinsi_pemilik
                '021-12345678', // nomor_telepon
                '081234567890', // nomor_hp
                'budi@example.com', // email
                'Lengkap', // kelengkapan_produk
                
                // 61-85: Detail Teknis & Metadata
                'Mesin tidak menyala', // deskripsi_keluhan
                'Baik', // kondisi_fisik
                'Perlu penggantian spare part', // keterangan
                'INV-001', // nomor_invoice
                '2026-06-02', // tanggal_invoice
                'Proses', // status_pengerjaan
                'NIK001', // nik_teknisi
                'Ahmad Teknisi', // nama_teknisi
                '', // produk_pengganti
                '', // nomor_seri_pengganti
                'admin', // dibuat_oleh
                '2026-06-01 10:00:00', // dibuat_pada
                '', // diubah_oleh
                '', // diubah_pada
                '2026-06-03 15:00:00', // tanggal_serah_terima
                'Promo', // alasan_diskon
                '5%', // total_persentase_diskon
                'Manager', // pic_persetujuan_diskon
                '1', // invoice_ke_hit
                12, // usia_lso
                'active', // status
                '', // photos (JSON array, kosongkan atau isi: ["foto1.jpg","foto2.jpg"])
                '', // template_file
            ]
        ];
    }

    public function headings(): array
    {
        return [
            // 1-10: Identitas Dasar
            'kode_perusahaan',
            'site',
            'kategori',
            'tanggal_pendaftaran',
            'nomor_pendaftaran',
            'tanggal_service',
            'nomor_antrian',
            'nomor_service_call',
            'jenis_layanan',
            'jenis_garansi',
            
            // 11-20: Status & Referensi
            'referensi_pembebasan_biaya',
            'stock_in',
            'status_confirm_stok',
            'tipe_demand',
            'status_service_call',
            'status_pembayaran',
            'status_pending',
            'status_cancel',
            'nama_stnk',
            'status',
            
            // 21-35: Data Finansial
            'biaya_komponen',
            'biaya_jasa',
            'biaya_lain_ppn',
            'biaya_lain_non_ppn',
            'total_biaya_servis',
            'total_diskon',
            'total_biaya_setelah_diskon',
            'total_biaya_servis_ppn',
            'mata_uang',
            'jaminan',
            'sisa_yang_harus_dibayar',
            'metode_pembayaran',
            'referensi_jaminan',
            'nomor_seri',
            'vin',
            
            // 36-60: Data Customer, KTP, NPWP & Pemilik
            'nomor_polisi',
            'kode_customer_penagihan',
            'nama_customer_penagihan',
            'nomor_ktp',
            'nama_ktp',
            'alamat_ktp',
            'kelurahan_desa_ktp',
            'kecamatan_ktp',
            'kota_ktp',
            'provinsi_ktp',
            'nomor_npwp',
            'nama_npwp',
            'alamat_npwp',
            'kota_npwp',
            'kode_toko_pemilik',
            'nama_pemilik',
            'alamat_pemilik',
            'kelurahan_desa_pemilik',
            'kecamatan_pemilik',
            'kota_pemilik',
            'provinsi_pemilik',
            'nomor_telepon',
            'nomor_hp',
            'email',
            'kelengkapan_produk',
            
            // 61-85: Detail Teknis & Metadata
            'deskripsi_keluhan',
            'kondisi_fisik',
            'keterangan',
            'nomor_invoice',
            'tanggal_invoice',
            'status_pengerjaan',
            'nik_teknisi',
            'nama_teknisi',
            'produk_pengganti',
            'nomor_seri_pengganti',
            'dibuat_oleh',
            'dibuat_pada',
            'diubah_oleh',
            'diubah_pada',
            'tanggal_serah_terima',
            'alasan_diskon',
            'total_persentase_diskon',
            'pic_persetujuan_diskon',
            'invoice_ke_hit',
            'usia_lso',
            'status',
            'photos',
            'template_file',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Style header row
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4472C4']
                ]
            ],
            // Style sample data row
            2 => [
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'E7E6E6']
                ]
            ]
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                // Add comment to header row
                $event->sheet->getDelegate()->getComment('A1')->getText()->createTextRun(
                    "Template Import Service Calls\n\n" .
                    "KOLOM WAJIB:\n" .
                    "- nomor_service_call (Kolom H)\n\n" .
                    "FORMAT TANGGAL:\n" .
                    "- YYYY-MM-DD (contoh: 2026-06-01)\n" .
                    "- Atau format tanggal Excel\n\n" .
                    "BARIS 2: Contoh data (bisa dihapus)\n" .
                    "BARIS 3+: Isi data Anda di sini"
                );
                
                // Freeze first row
                $event->sheet->getDelegate()->freezePane('A2');
                
                // Set column H (nomor_service_call) background to yellow as required field
                $event->sheet->getDelegate()->getStyle('H1')->applyFromArray([
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'FFFF00']
                    ],
                    'font' => ['bold' => true]
                ]);
            }
        ];
    }
}
