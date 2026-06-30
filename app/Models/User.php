<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'referral_code',
        'sponsor_id',
        'status',
        'rank',
        'joining_date',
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

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($user) {

            $lastUser = User::latest('id')->first();

            $nextId = $lastUser ? $lastUser->id + 1 : 1;

            $user->referral_code = 'VT' . str_pad($nextId, 6, '0', STR_PAD_LEFT);

            $user->joining_date = now();

        });
    }

public function referrals() { return $this->hasMany(User::class, 'sponsor_id'); }

public function kyc()
{
    return $this->hasOne(Kyc::class);
}

public function bankDetail()
{
    return $this->hasOne(BankDetail::class);
}

public function incomes()
{
    return $this->hasMany(Income::class);
}

}