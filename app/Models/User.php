<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use Illuminate\Support\Str;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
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

    protected $table = 'pegawais';
    protected $fillable = [
        'username',
        'name',
        'email',
        'password',
        'photo_user',
        'level',
        'role_id',
        'cabanglandry_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function cabanglandry()
    {
        return $this->belongsTo(Cabanglandry::class, 'cabanglandry_id');
    }

    public function cucian()
    {
        return $this->hasMany(cucian::class, 'created_by');
    }

    public function pelanggan()
    {
        return $this->hasMany(pelanggan::class, 'created_by');
    }

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'created_by');
    }

    public function permissions()
    {
        if (!$this->role) {
            return collect();
        }

        return $this->role->permissions;
    }

    public function hasPermission($permission)
    {
        if (!$this->role) {
            return false;
        }

        return $this->role
            ->permissions()
            ->where('nama_permission', $permission)
            ->exists();
    }
}
