<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class pelanggan extends Model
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

    protected $table = 'pelanggans';
    protected $fillable = [
        'kode_pelanggan',
        'nama_pelanggan',
        'no_telp',
        'alamat',
        'created_by'
    ];

    public function cucians()
    {
        return $this->hasMany(cucian::class, 'pelanggan_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
