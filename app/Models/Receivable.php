<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Receivable extends Model
{
    protected $fillable = ['nama_pelanggan', 'no_hp', 'total_hutang', 'sudah_dibayar', 'tgl_hutang', 'keterangan', 'foto_nota'];

    // 1 piutang punya BANYAK cicilan
    public function payments()
    {
        return $this->hasMany(ReceivablePayment::class);
    }
}