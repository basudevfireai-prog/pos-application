<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'firstName',
        'lastName',
        'email',
        'mobile',
        'password',
        'otp',
    ];

    protected $attributes = [
        'otp' => '0',
    ];

    public function categories(){
        $this->hasMany(Category::class);
    }

    public function customers(){
        $this->hasMany(Customer::class);
    }

    public function products(){
        $this->hasMany(Product::class);
    }
}
