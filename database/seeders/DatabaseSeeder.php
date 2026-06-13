<?php
namespace Database\Seeders;

use App\Models\User;
use App\Models\Supplier;
use App\Models\Debt;
use App\Models\Receivable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ============================================================
        // AKUN LOGIN (password plain text, sesuai pilihanmu)
        // ============================================================
        User::create([
            'username'     => 'admin',
            'password'     => 'admin123',
            'nama_lengkap' => 'Pemilik Toko',
        ]);

        // ============================================================
        // SUPPLIER (12 distributor)
        // Disimpan ke array $sup[id] supaya hutang bisa menunjuk
        // supplier-nya dengan jelas (mis. $sup[1]->id)
        // ============================================================
        $sup = [];
        $sup[1]  = Supplier::create(['nama'=>'Indofood Distribusi',     'no_hp'=>'081234567890','alamat'=>'Jl. Raya Industri No. 12, Surabaya','keterangan'=>'Mie instan, kecap, saus, bumbu']);
        $sup[2]  = Supplier::create(['nama'=>'Wings Group Mitra',       'no_hp'=>'082398765432','alamat'=>'Jl. Mastrip No. 88, Surabaya','keterangan'=>'Deterjen, sabun, shampo, pewangi']);
        $sup[3]  = Supplier::create(['nama'=>'Sari Roti Jawa Timur',    'no_hp'=>'081711223344','alamat'=>'Jl. Rungkut Industri No. 5, Surabaya','keterangan'=>'Roti tawar, roti manis']);
        $sup[4]  = Supplier::create(['nama'=>'Unilever Laris',          'no_hp'=>'085644332211','alamat'=>'Jl. Ahmad Yani No. 100, Surabaya','keterangan'=>'Pepsodent, Sunlight, Royco']);
        $sup[5]  = Supplier::create(['nama'=>'Toko Grosir Pasar Turi',  'no_hp'=>'081355667788','alamat'=>'Pasar Turi Blok C No. 22, Surabaya','keterangan'=>'Gula, beras, minyak goreng']);
        $sup[6]  = Supplier::create(['nama'=>'Nestle Agen Timur',       'no_hp'=>'081299887766','alamat'=>'Jl. Kalianak No. 45, Surabaya','keterangan'=>'Susu, kopi, sereal, Milo']);
        $sup[7]  = Supplier::create(['nama'=>'Mayora Distributor',      'no_hp'=>'082144556677','alamat'=>'Jl. Margomulyo No. 7, Surabaya','keterangan'=>'Biskuit, kopi, permen, wafer']);
        $sup[8]  = Supplier::create(['nama'=>'CV Sumber Pangan',        'no_hp'=>'081677889900','alamat'=>'Jl. Demak No. 33, Surabaya','keterangan'=>'Telur, tepung, gula pasir']);
        $sup[9]  = Supplier::create(['nama'=>'Frisian Flag Mitra',      'no_hp'=>'085733221100','alamat'=>'Jl. Tanjung Perak No. 9, Surabaya','keterangan'=>'Susu kental manis, susu bubuk']);
        $sup[10] = Supplier::create(['nama'=>'ABC Distribusi Surabaya', 'no_hp'=>'081844332211','alamat'=>'Jl. Kedung Cowek No. 18, Surabaya','keterangan'=>'Kecap, saus sambal, sirup']);
        $sup[11] = Supplier::create(['nama'=>'Toko Beras Cap Jempol',   'no_hp'=>'082155443322','alamat'=>'Pasar Wonokromo Blok A, Surabaya','keterangan'=>'Beras premium, beras medium']);
        $sup[12] = Supplier::create(['nama'=>'Agen Minyak Sejahtera',   'no_hp'=>'081966554433','alamat'=>'Jl. Dupak No. 56, Surabaya','keterangan'=>'Minyak goreng curah & kemasan']);

        // ============================================================
        // HUTANG SUPPLIER (18 transaksi)
        // Tanggal relatif terhadap HARI INI → fitur jatuh tempo langsung terlihat.
        // subDays = mundur (lewat), addDays = maju (akan datang)
        // ============================================================

        // --- SUDAH LEWAT JATUH TEMPO (belum) → merah ---
        Debt::create(['supplier_id'=>$sup[1]->id, 'jumlah'=>3200000,'keterangan'=>'Mie instan 50 dus, kecap 20 lusin','tgl_ambil'=>Carbon::now()->subDays(25),'tgl_jatuh_tempo'=>Carbon::now()->subDays(10),'status'=>'belum']);
        Debt::create(['supplier_id'=>$sup[7]->id, 'jumlah'=>1450000,'keterangan'=>'Biskuit & wafer 30 dus','tgl_ambil'=>Carbon::now()->subDays(20),'tgl_jatuh_tempo'=>Carbon::now()->subDays(3),'status'=>'belum']);

        // --- MENDEKATI JATUH TEMPO (<=7 hari, belum) → kuning ---
        Debt::create(['supplier_id'=>$sup[2]->id, 'jumlah'=>1800000,'keterangan'=>'Deterjen Rinso 30 dus, sabun 15 dus','tgl_ambil'=>Carbon::now()->subDays(10),'tgl_jatuh_tempo'=>Carbon::now()->addDays(2),'status'=>'belum']);
        Debt::create(['supplier_id'=>$sup[5]->id, 'jumlah'=>5000000,'keterangan'=>'Beras 1 ton, gula 200 kg, minyak 100 L','tgl_ambil'=>Carbon::now()->subDays(5),'tgl_jatuh_tempo'=>Carbon::now()->addDays(4),'status'=>'belum']);
        Debt::create(['supplier_id'=>$sup[11]->id,'jumlah'=>4200000,'keterangan'=>'Beras premium 800 kg','tgl_ambil'=>Carbon::now()->subDays(4),'tgl_jatuh_tempo'=>Carbon::now()->addDays(6),'status'=>'belum']);

        // --- MASIH LAMA (belum) → normal ---
        Debt::create(['supplier_id'=>$sup[3]->id, 'jumlah'=>750000, 'keterangan'=>'Roti tawar & roti manis stok mingguan','tgl_ambil'=>Carbon::now()->subDays(3),'tgl_jatuh_tempo'=>Carbon::now()->addDays(12),'status'=>'belum']);
        Debt::create(['supplier_id'=>$sup[6]->id, 'jumlah'=>2300000,'keterangan'=>'Susu kotak 40 dus, Milo 15 dus','tgl_ambil'=>Carbon::now()->subDays(2),'tgl_jatuh_tempo'=>Carbon::now()->addDays(18),'status'=>'belum']);
        Debt::create(['supplier_id'=>$sup[9]->id, 'jumlah'=>1650000,'keterangan'=>'Susu kental manis 25 dus','tgl_ambil'=>Carbon::now()->subDays(1),'tgl_jatuh_tempo'=>Carbon::now()->addDays(20),'status'=>'belum']);
        Debt::create(['supplier_id'=>$sup[10]->id,'jumlah'=>980000, 'keterangan'=>'Kecap & saus sambal 20 dus','tgl_ambil'=>Carbon::now()->subDays(6),'tgl_jatuh_tempo'=>Carbon::now()->addDays(14),'status'=>'belum']);
        Debt::create(['supplier_id'=>$sup[12]->id,'jumlah'=>3600000,'keterangan'=>'Minyak goreng 200 L','tgl_ambil'=>Carbon::now()->subDays(3),'tgl_jatuh_tempo'=>Carbon::now()->addDays(10),'status'=>'belum']);
        Debt::create(['supplier_id'=>$sup[8]->id, 'jumlah'=>1250000,'keterangan'=>'Telur 50 kg, tepung 30 kg','tgl_ambil'=>Carbon::now()->subDays(2),'tgl_jatuh_tempo'=>Carbon::now()->addDays(9),'status'=>'belum']);

        // --- SUDAH LUNAS → hijau ---
        Debt::create(['supplier_id'=>$sup[4]->id, 'jumlah'=>2400000,'keterangan'=>'Pepsodent, Sunlight, Royco bulanan','tgl_ambil'=>Carbon::now()->subDays(30),'tgl_jatuh_tempo'=>Carbon::now()->subDays(16),'status'=>'lunas']);
        Debt::create(['supplier_id'=>$sup[1]->id, 'jumlah'=>2750000,'keterangan'=>'Bumbu instan & saus 40 dus','tgl_ambil'=>Carbon::now()->subDays(35),'tgl_jatuh_tempo'=>Carbon::now()->subDays(21),'status'=>'lunas']);
        Debt::create(['supplier_id'=>$sup[5]->id, 'jumlah'=>4500000,'keterangan'=>'Beras & gula stok bulan lalu','tgl_ambil'=>Carbon::now()->subDays(40),'tgl_jatuh_tempo'=>Carbon::now()->subDays(25),'status'=>'lunas']);
        Debt::create(['supplier_id'=>$sup[2]->id, 'jumlah'=>1600000,'keterangan'=>'Sabun & shampo 25 dus','tgl_ambil'=>Carbon::now()->subDays(28),'tgl_jatuh_tempo'=>Carbon::now()->subDays(14),'status'=>'lunas']);
        Debt::create(['supplier_id'=>$sup[7]->id, 'jumlah'=>890000, 'keterangan'=>'Permen & kopi sachet 15 dus','tgl_ambil'=>Carbon::now()->subDays(33),'tgl_jatuh_tempo'=>Carbon::now()->subDays(19),'status'=>'lunas']);
        Debt::create(['supplier_id'=>$sup[6]->id, 'jumlah'=>2100000,'keterangan'=>'Sereal & susu bubuk 20 dus','tgl_ambil'=>Carbon::now()->subDays(38),'tgl_jatuh_tempo'=>Carbon::now()->subDays(24),'status'=>'lunas']);
        Debt::create(['supplier_id'=>$sup[12]->id,'jumlah'=>3000000,'keterangan'=>'Minyak goreng kemasan 150 L','tgl_ambil'=>Carbon::now()->subDays(31),'tgl_jatuh_tempo'=>Carbon::now()->subDays(17),'status'=>'lunas']);

        // ============================================================
        // PIUTANG PELANGGAN (12 pelanggan)
        // sisa = total_hutang - sudah_dibayar (dihitung nanti di view)
        // ============================================================

        // --- MASIH BERHUTANG (sebagian / belum bayar) ---
        Receivable::create(['nama_pelanggan'=>'Bu Aminah',  'no_hp'=>'081566778899','total_hutang'=>500000,'sudah_dibayar'=>200000,'tgl_hutang'=>Carbon::now()->subDays(22),'keterangan'=>'Beras 25kg, minyak 10L, telur 5kg']);
        Receivable::create(['nama_pelanggan'=>'Pak Karno',  'no_hp'=>'082233445566','total_hutang'=>150000,'sudah_dibayar'=>0,     'tgl_hutang'=>Carbon::now()->subDays(15),'keterangan'=>'Gula 10kg, kopi, teh']);
        Receivable::create(['nama_pelanggan'=>'Pak Hadi',   'no_hp'=>'085677889900','total_hutang'=>80000, 'sudah_dibayar'=>50000, 'tgl_hutang'=>Carbon::now()->subDays(3), 'keterangan'=>'Rokok, kopi sachet']);
        Receivable::create(['nama_pelanggan'=>'Bu Sumiati', 'no_hp'=>'081344556677','total_hutang'=>320000,'sudah_dibayar'=>100000,'tgl_hutang'=>Carbon::now()->subDays(12),'keterangan'=>'Sembako mingguan']);
        Receivable::create(['nama_pelanggan'=>'Pak Joko',   'no_hp'=>'082788990011','total_hutang'=>250000,'sudah_dibayar'=>0,     'tgl_hutang'=>Carbon::now()->subDays(8), 'keterangan'=>'Beras 20kg, minyak 5L']);
        Receivable::create(['nama_pelanggan'=>'Bu Wati',    'no_hp'=>'081455667788','total_hutang'=>175000,'sudah_dibayar'=>75000, 'tgl_hutang'=>Carbon::now()->subDays(18),'keterangan'=>'Gula, tepung, telur']);
        Receivable::create(['nama_pelanggan'=>'Mbak Sari',  'no_hp'=>'085899001122','total_hutang'=>90000, 'sudah_dibayar'=>30000, 'tgl_hutang'=>Carbon::now()->subDays(5), 'keterangan'=>'Snack & minuman warung']);
        Receivable::create(['nama_pelanggan'=>'Pak Bambang','no_hp'=>'081266778800','total_hutang'=>420000,'sudah_dibayar'=>200000,'tgl_hutang'=>Carbon::now()->subDays(25),'keterangan'=>'Stok warung kecil']);

        // --- SUDAH LUNAS (sudah_dibayar = total_hutang) ---
        Receivable::create(['nama_pelanggan'=>'Bu Yanti',   'no_hp'=>'081399887766','total_hutang'=>320000,'sudah_dibayar'=>320000,'tgl_hutang'=>Carbon::now()->subDays(30),'keterangan'=>'Belanja bulanan warung']);
        Receivable::create(['nama_pelanggan'=>'Pak Slamet', 'no_hp'=>'082177665544','total_hutang'=>150000,'sudah_dibayar'=>150000,'tgl_hutang'=>Carbon::now()->subDays(28),'keterangan'=>'Beras & minyak']);
        Receivable::create(['nama_pelanggan'=>'Bu Endang',  'no_hp'=>'085733445566','total_hutang'=>200000,'sudah_dibayar'=>200000,'tgl_hutang'=>Carbon::now()->subDays(35),'keterangan'=>'Sembako lebaran']);
        Receivable::create(['nama_pelanggan'=>'Pak Rudi',   'no_hp'=>'081588990033','total_hutang'=>110000,'sudah_dibayar'=>110000,'tgl_hutang'=>Carbon::now()->subDays(20),'keterangan'=>'Kopi, gula, rokok']);
    }
}