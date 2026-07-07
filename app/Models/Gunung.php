<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gunung extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_gunung';
    protected $fillable = ['nama_gunung', 'wilayah', 'tarif_dasar', 'deskripsi'];

    public function jalurs()
    {
        return $this->hasMany(Jalur::class, 'id_gunung', 'id_gunung');
    }
}
