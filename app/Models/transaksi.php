<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Support\Str;

class transaksi extends Model
{
    //
    use HasUuids, HasFactory, Notifiable;
    public $incrementing = false;
    protected $keyType = 'string';

    public static function uuid()
    {
        parent::uuid();
        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = Str::uuid();
            }
        });
    }

    protected $table = 'transaksis';
    protected $fillable = [
        'kode_transaksi',
        'cucian_id',
        'status_transaksi',
        'total_bayar',
        'created_by'
    ];

    public function cucian()
    {
        return $this->belongsTo(cucian::class, 'cucian_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
