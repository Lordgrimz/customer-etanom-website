<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Customer extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

     protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone_number',
        'password',
        'valid_id_path',
        'gender',
        'birthdate',
        'profile_picture_path',
        'email_verified_at',
        'google_id',
        'facebook_id',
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
    public function getProfilePicture()
    {
        // If the user uploaded a profile picture, use it
        if ($this->profile_picture_path && !str_starts_with($this->profile_picture_path, 'http')) {
            return asset('storage/' . $this->profile_picture_path);
        }

        // If no uploaded picture, check if the user has a social media avatar
        if (str_starts_with($this->profile_picture_path, 'http')) {
            return $this->profile_picture_path;
        }

        // Default fallback to a generic profile picture
        return asset('img/personal-profile.svg');
    }


}