<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable = ['nama', 'no_hp', 'alamat', 'keterangan'];

    // 1 supplier punya BANYAK hutang
    public function debts()
    {
        return $this->hasMany(Debt::class);
    }
}