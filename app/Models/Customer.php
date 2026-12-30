<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class Customer extends Authenticatable implements JWTSubject
{
    use Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'google_id',
        'apple_id',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'google_id',
        'apple_id',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active'         => 'boolean',
        'password'          => 'hashed',
    ];

    protected $appends = ['has_password', 'has_google', 'has_apple'];

      public function getHasAppleAttribute(): bool
    {
        return ! empty($this->attributes['apple_id']);
    }
    
    public function getHasPasswordAttribute(): bool
    {
        return ! empty($this->attributes['password']);
    }

    public function getHasGoogleAttribute(): bool
    {
        return ! empty($this->attributes['google_id']);
    }

    public function couponUsages()
    {
        return $this->hasMany(CouponUsage::class);
    }

    // JWTSubject zorunlu metodları
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        // Admin ve müşteri tokenlarının birbirine karışmaması için
        return ['role' => 'customer'];
    }
}