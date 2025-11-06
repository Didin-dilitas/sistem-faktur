<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailFaktur extends Model
{
    use HasFactory;
    protected $fillable = ['no_faktur', 'id_produjk', 'qty', 'price'];

    // Non-aktifkan primary key auto-increment
    public $incrementing = false;
    protected $primaryKey = null; // Karena ini composite key

    public function faktur()
    {
        return $this->belongsTo(Faktur::class, 'no_faktur');
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produjk');
    }
}