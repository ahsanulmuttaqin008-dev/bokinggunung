<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_booking';
    protected $fillable = ['id_user', 'id_jalur', 'tgl_mendaki', 'jml_orang', 'total_bayar', 'status', 'qr_code'];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function jalur()
    {
        return $this->belongsTo(Jalur::class, 'id_jalur', 'id_jalur');
    }
}
