<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // tambah_stok_barang: stok bertambah saat detail pembelian ditambah
        DB::unprepared('
            CREATE TRIGGER `tambah_stok_barang`
            AFTER INSERT ON `detail_pembelians`
            FOR EACH ROW
            BEGIN
                UPDATE barangs SET stok = stok + NEW.jumlah WHERE id = NEW.barang_id;
            END
        ');

        // kurang_stok_barang: stok berkurang saat detail pembelian dihapus
        DB::unprepared('
            CREATE TRIGGER `kurang_stok_barang`
            AFTER DELETE ON `detail_pembelians`
            FOR EACH ROW
            BEGIN
                UPDATE barangs SET stok = stok - OLD.jumlah WHERE id = OLD.barang_id;
            END
        ');

        // update_totalHarga_after_insert: total harga pembelian diperbarui saat detail ditambah
        DB::unprepared('
            CREATE TRIGGER `update_totalHarga_after_insert`
            AFTER INSERT ON `detail_pembelians`
            FOR EACH ROW
            BEGIN
                DECLARE new_total INT;
                SET new_total = (SELECT SUM(subTotal) FROM detail_pembelians WHERE pembelian_id = NEW.pembelian_id);
                UPDATE pembelians SET totalHarga = new_total WHERE id = NEW.pembelian_id;
            END
        ');

        // update_totalHarga_after_delete: total harga pembelian diperbarui saat detail dihapus
        DB::unprepared('
            CREATE TRIGGER `update_totalHarga_after_delete`
            AFTER DELETE ON `detail_pembelians`
            FOR EACH ROW
            BEGIN
                DECLARE new_total INT;
                SET new_total = (SELECT SUM(subTotal) FROM detail_pembelians WHERE pembelian_id = OLD.pembelian_id);
                UPDATE pembelians SET totalHarga = new_total WHERE id = OLD.pembelian_id;
            END
        ');

        // update_stok_after_insert: stok berkurang saat retur dibuat
        DB::unprepared('
            CREATE TRIGGER `update_stok_after_insert`
            AFTER INSERT ON `returs`
            FOR EACH ROW
            BEGIN
                UPDATE barangs SET stok = stok - NEW.jumlah WHERE id = NEW.barang_id;
            END
        ');

        // kurang_stok_barang_retur: stok dikembalikan sebagian saat retur dihapus
        DB::unprepared('
            CREATE TRIGGER `kurang_stok_barang_retur`
            AFTER DELETE ON `returs`
            FOR EACH ROW
            BEGIN
                UPDATE barangs SET stok = stok + (OLD.jumlah - OLD.kembali) WHERE id = OLD.barang_id;
            END
        ');

        // tambah_stok_barang_detail_retur: stok bertambah saat detail retur ditambah
        DB::unprepared('
            CREATE TRIGGER `tambah_stok_barang_detail_retur`
            AFTER INSERT ON `detail_returs`
            FOR EACH ROW
            BEGIN
                UPDATE barangs SET stok = stok + NEW.kembali WHERE id = NEW.barang_id;
            END
        ');

        // kurang_stok_barang_detail_retur: stok berkurang saat detail retur dihapus
        DB::unprepared('
            CREATE TRIGGER `kurang_stok_barang_detail_retur`
            AFTER DELETE ON `detail_returs`
            FOR EACH ROW
            BEGIN
                UPDATE barangs SET stok = stok - OLD.kembali WHERE id = OLD.barang_id;
            END
        ');

        // update_kembali_after_insert: total kembali di tabel retur diperbarui saat detail retur ditambah
        DB::unprepared('
            CREATE TRIGGER `update_kembali_after_insert`
            AFTER INSERT ON `detail_returs`
            FOR EACH ROW
            BEGIN
                DECLARE new_total INT;
                SET new_total = (SELECT SUM(kembali) FROM detail_returs WHERE retur_id = NEW.retur_id);
                UPDATE returs SET kembali = new_total WHERE id = NEW.retur_id;
            END
        ');

        // update_kembali_agter_delete: total kembali di tabel retur diperbarui saat detail retur dihapus
        DB::unprepared('
            CREATE TRIGGER `update_kembali_agter_delete`
            AFTER DELETE ON `detail_returs`
            FOR EACH ROW
            BEGIN
                DECLARE new_total INT;
                SET new_total = (SELECT SUM(kembali) FROM detail_returs WHERE retur_id = OLD.retur_id);
                UPDATE returs SET kembali = new_total WHERE id = OLD.retur_id;
            END
        ');

        // update_stok_dtpj: stok berkurang saat detail penjualan ditambah
        DB::unprepared('
            CREATE TRIGGER `update_stok_dtpj`
            AFTER INSERT ON `detail_penjualans`
            FOR EACH ROW
            BEGIN
                UPDATE barangs SET stok = stok - NEW.jumlah WHERE id = NEW.barang_id;
            END
        ');
    }

    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS `tambah_stok_barang`');
        DB::unprepared('DROP TRIGGER IF EXISTS `kurang_stok_barang`');
        DB::unprepared('DROP TRIGGER IF EXISTS `update_totalHarga_after_insert`');
        DB::unprepared('DROP TRIGGER IF EXISTS `update_totalHarga_after_delete`');
        DB::unprepared('DROP TRIGGER IF EXISTS `update_stok_after_insert`');
        DB::unprepared('DROP TRIGGER IF EXISTS `kurang_stok_barang_retur`');
        DB::unprepared('DROP TRIGGER IF EXISTS `tambah_stok_barang_detail_retur`');
        DB::unprepared('DROP TRIGGER IF EXISTS `kurang_stok_barang_detail_retur`');
        DB::unprepared('DROP TRIGGER IF EXISTS `update_kembali_after_insert`');
        DB::unprepared('DROP TRIGGER IF EXISTS `update_kembali_agter_delete`');
        DB::unprepared('DROP TRIGGER IF EXISTS `update_stok_dtpj`');
    }
};
