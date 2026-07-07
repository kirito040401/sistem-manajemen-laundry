<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class list_cucian extends Model
{
    //
    use HasUuids, Notifiable, HasFactory;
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

    protected $table = 'list_cucians';

    protected $fillable = [
        'id',
        'kode_cucian',
        'nama_list',
    ];

    public function cucian()
    {
        return $this->hasMany(detail_cucian::class, 'list_cucian_id');
    }
}
