<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;
    protected $primaryKey = 'id_produjk';
    protected $fillable = ['nama_produk', 'price', 'jenis', 'stock'];

    public function detailFakturs()
    {
        return $this->hasMany(DetailFaktur::class, 'id_produjk');
    }
}