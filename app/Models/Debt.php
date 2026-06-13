<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Debt extends Model
{
    protected $fillable = ['supplier_id', 'jumlah', 'keterangan', 'tgl_ambil', 'tgl_jatuh_tempo', 'status', 'foto_nota'];

    // 1 hutang dimiliki 1 supplier
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}