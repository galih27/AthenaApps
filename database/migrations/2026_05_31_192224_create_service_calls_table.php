<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_calls', function (Blueprint $table) {
            $table->id();
            
            // Informasi Dasar
            $table->string('kode_perusahaan')->nullable();
            $table->string('site')->nullable();
            $table->string('kategori')->nullable();
            $table->date('tanggal_pendaftaran')->nullable();
            $table->string('nomor_pendaftaran')->nullable();
            $table->date('tanggal_service')->nullable();
            $table->string('nomor_antrian')->nullable();
            $table->string('nomor_service_call')->index(); // Index ditambahkan untuk performa
            
            // Detail Layanan
            $table->string('jenis_layanan')->nullable();
            $table->string('jenis_garansi')->nullable();
            $table->string('referensi_pembebasan_biaya')->nullable();
            $table->string('stock_in')->nullable();
            $table->string('status_confirm_stok')->nullable();
            $table->string('tipe_demand')->nullable();
            $table->string('status_service_call')->nullable();
            $table->string('status_pembayaran')->nullable();
            $table->string('status_pending')->nullable();
            $table->string('status_cancel')->nullable();
            $table->string('nama_stnk')->nullable();
            
            // Finansial
            $table->decimal('biaya_komponen', 15, 2)->default(0.00);
            $table->decimal('biaya_jasa', 15, 2)->default(0.00);
            $table->decimal('biaya_lain_ppn', 15, 2)->default(0.00);
            $table->decimal('biaya_lain_non_ppn', 15, 2)->default(0.00);
            $table->decimal('total_biaya_servis', 15, 2)->default(0.00);
            $table->decimal('total_diskon', 15, 2)->default(0.00);
            $table->decimal('total_biaya_setelah_diskon', 15, 2)->default(0.00);
            $table->decimal('total_biaya_servis_ppn', 15, 2)->default(0.00);
            $table->string('mata_uang', 50)->default('IDR');
            $table->decimal('jaminan', 15, 2)->default(0.00);
            $table->decimal('sisa_yang_harus_dibayar', 15, 2)->default(0.00);
            $table->string('metode_pembayaran')->nullable();
            $table->string('referensi_jaminan')->nullable();
            
            // Produk & Pelanggan
            $table->string('nomor_seri')->nullable();
            $table->string('vin')->nullable();
            $table->string('nomor_polisi')->nullable();
            $table->string('kode_customer_penagihan')->nullable();
            $table->string('nama_customer_penagihan')->nullable();
            $table->string('nomor_ktp')->nullable();
            $table->string('nama_ktp')->nullable();
            $table->text('alamat_ktp')->nullable();
            $table->string('kelurahan_desa_ktp')->nullable();
            $table->string('kecamatan_ktp')->nullable();
            $table->string('kota_ktp')->nullable();
            $table->string('provinsi_ktp')->nullable();
            $table->string('nomor_npwp')->nullable();
            $table->string('nama_npwp')->nullable();
            $table->text('alamat_npwp')->nullable();
            $table->string('kota_npwp')->nullable();
            $table->string('kode_toko_pemilik')->nullable();
            $table->string('nama_pemilik')->nullable();
            $table->text('alamat_pemilik')->nullable();
            $table->string('kelurahan_desa_pemilik')->nullable();
            $table->string('kecamatan_pemilik')->nullable();
            $table->string('kota_pemilik')->nullable();
            $table->string('provinsi_pemilik')->nullable();
            $table->string('nomor_telepon')->nullable();
            $table->string('nomor_hp')->nullable();
            $table->string('email')->nullable();
            
            // Keluhan & Keterangan
            $table->text('kelengkapan_produk')->nullable();
            $table->text('deskripsi_keluhan')->nullable();
            $table->string('kondisi_fisik')->nullable();
            $table->text('keterangan')->nullable();
            
            // Invoice & Teknis
            $table->string('nomor_invoice')->nullable();
            $table->date('tanggal_invoice')->nullable();
            $table->string('status_pengerjaan')->nullable();
            $table->string('nik_teknisi')->nullable();
            $table->string('nama_teknisi')->nullable();
            $table->string('produk_pengganti')->nullable();
            $table->string('nomor_seri_pengganti')->nullable();
            $table->string('dibuat_oleh')->nullable();
            $table->datetime('dibuat_pada')->nullable();
            $table->string('diubah_oleh')->nullable();
            $table->datetime('diubah_pada')->nullable();
            $table->datetime('tanggal_serah_terima')->nullable();
            $table->text('alasan_diskon')->nullable();
            $table->string('total_persentase_diskon', 50)->nullable();
            $table->string('pic_persetujuan_diskon')->nullable();
            $table->string('invoice_ke_hit')->nullable();
            $table->integer('usia_lso')->nullable();
            
            // Status & Lain-lain
            $table->string('status')->default('draft');
            $table->json('photos')->nullable();
            $table->string('template_file')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_calls');
    }
};