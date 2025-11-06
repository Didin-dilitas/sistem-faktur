<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perusahaan extends Model
{
    use HasFactory;
    protected $primaryKey = 'id_perusahaan';
    protected $fillable = ['nama_perusahaan', 'alamat', 'no_telp', 'fax'];

    public function fakturs()
    {
        return $this->hasMany(Faktur::class, 'id_perusahaan');
    }
}