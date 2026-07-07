<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jalur extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_jalur';
    protected $fillable = ['id_gunung', 'nama_jalur', 'kapasitas_max'];

    public function gunung()
    {
        return $this->belongsTo(Gunung::class, 'id_gunung', 'id_gunung');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'id_jalur', 'id_jalur');
    }
}
