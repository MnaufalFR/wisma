<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
class User extends Authenticatable {
 use Notifiable;
 public const ROLE_ADMIN='admin', ROLE_VENDOR='vendor', ROLE_USER='user';
 protected $fillable=['name','email','password','role','phone']; protected $hidden=['password','remember_token'];
 protected function casts(): array {return ['email_verified_at'=>'datetime','password'=>'hashed'];}
 public function wisma(): HasOne {return $this->hasOne(Wisma::class);}
 public function wismas(): HasMany {return $this->hasMany(Wisma::class);}
 public function bookings(): HasMany {return $this->hasMany(Booking::class);}
 public function isAdmin(): bool{return $this->role===self::ROLE_ADMIN;} public function isVendor(): bool{return $this->role===self::ROLE_VENDOR;}
}
