<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class detail_cucian extends Model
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
    protected $table = 'detail_cucians';

    protected $fillable = [
        'cucian_id',
        'list_cucian_id',
        'jumlah_pakaian',
    ];

    public function cucian()
    {
        return $this->belongsTo(cucian::class, 'cucian_id');
    }

    public function list_cucian()
    {
        return $this->belongsTo(list_cucian::class, 'list_cucian_id');
    }
}
