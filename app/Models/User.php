<?php

namespace App\Models;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasAttributes;
use Laravel\Sanctum\HasApiTokens;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, SoftDeletes, HasRoles, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $guarded = [];

    public function projects (){
        return $this->hasMany(Project::class);
    }
    public function tssks (){
        return $this->hasMany(Task::class);
    }
// just a regular function
    public function initials(){
        return str($this->firstName)->
            substr(0,1)->
            upper()->
            toString()
            .'.'.
            str($this->lastName)->
            substr(0,1)->
            upper()->
            toString();
    }

   public function createdAt() : Attribute{
        return Attribute::make(
            get : fn($value) =>Carbon::parse($value)->format('d-m-Y')
        );
   }
    protected function firstName(): Attribute
    {
        return Attribute::make(
            get: fn (string $value) => ucfirst($value)
        );
    }
    protected function lastName(): Attribute
    {
        return Attribute::make(
            set : fn (string $value) => strtoupper($value)
        );
    }
    public function name() : Attribute
    {
        return Attribute::make(
            set : fn( $value) =>strtoupper($value)
        );
    }


    // magic method
    // when call it should be like : $user->full_name or fullName
    protected function getFullNameAttribute()
    {
        return $this->firstName . ' . ' . $this->lastName;
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'accept_terms' => 'datetime',
        ];
    }
}
