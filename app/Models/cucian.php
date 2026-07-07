<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class cucian extends Model
{
    //
    use HasUuids, HasFactory, Notifiable;
    public $incrementing = false;
    protected $keyType = 'string';

    protected $table = 'cucians';

    protected $fillable = [
        'kode_cucian',
        'pelanggan_id',
        'paket_cucian_id',
        'tanggal_masuk',
        'tanggal_keluar',
        'status',
        'berat_pakaian',
        'total_harga',
        'created_by',
    ];

    protected static function boot()
    {
        parent::boot();

        // Generate UUID otomatis
        static::creating(function ($model) {

            if (empty($model->{$model->getKeyName()})) {

                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });

        // Hapus transaksi ketika cucian dihapus
        static::deleting(function ($cucian) {

            $cucian->transaksi()->delete();

            // jika ingin detail_cucian ikut terhapus
            $cucian->detail_cucian()->delete();
        });
    }

    public function pelanggan()
    {
        return $this->belongsTo(pelanggan::class, 'pelanggan_id');
    }

    public function paket_cucian()
    {
        return $this->belongsTo(paket_cucian::class, 'paket_cucian_id');
    }

    public function cucian_pesanan_plus()
    {
        return $this->hasMany(cucian_pesanan_plus::class, 'cucian_id', 'id');
    }

    public function detail_cucian()
    {
        return $this->hasMany(detail_cucian::class, 'cucian_id');
    }

    // relasi transaksi
    public function transaksi()
    {
        return $this->hasOne(Transaksi::class, 'cucian_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
