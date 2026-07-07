<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class pesanan_plus extends Model
{
    //
    use HasFactory, HasUuids, Notifiable;
    public $incrementing = false;
    public $keyType = 'string';

    public static function boot()
    {
        parent::boot();
        self::creating(function ($model) {
            $model->id = (string) Str::orderedUuid();
        });
    }

    protected $table = 'pesanan_pluses';
    protected $fillable = [
        'kode_pesanan_plus',
        'nama_pesanan_plus',
        'harga_pesanan_plus',
        'deskripsi_pesanan_plus',
    ];

    public function cucian_pesanan_plus()
    {
        return $this->hasMany(cucian_pesanan_plus::class, 'pesanan_plus_id', 'id');
    }
}
