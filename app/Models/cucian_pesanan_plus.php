<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class cucian_pesanan_plus extends Model
{
    //
    use HasUuids, HasFactory, Notifiable;
    public $incrementing = false;
    public $keyType = 'string';

    public static function uuid()
    {
        parent::uuid();
        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = Str::uuid();
            }
        });
    }

    protected $table = 'cucian_pesanan_pluses';
     protected $fillable=[
        'cucian_id',
        'pesanan_plus_id',
        'jumlah_pesanan_plus',
        'harga_pesanan_plus',
        'total_harga_pesanan_plus'
    ];

    public function cucian()
    {
        return $this->belongsTo(cucian::class, 'cucian_id');
    }

    public function pesanan_plus()
    {
        return $this->belongsTo(pesanan_plus::class, 'pesanan_plus_id');
    }
}
