<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class paket_cucian extends Model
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

    protected $table = 'paket_cucians';
    protected $fillable = [
        'nama_paket',
        'harga',
        'deskripsi',
    ];

    public function cucian()
    {
        return $this->hasMany(cucian::class, 'paket_cucian_id');
    }
}
