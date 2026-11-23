<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
class Wisma extends Model {
 public const STATUS_PENDING='pending', STATUS_APPROVED='approved', STATUS_REJECTED='rejected';
 protected $guarded=[]; protected $casts=['photos'=>'array','facilities'=>'array','latitude'=>'decimal:7','longitude'=>'decimal:7','is_active'=>'boolean','approved_at'=>'datetime','verified_at'=>'datetime'];
 protected static function booted(): void {static::creating(function($w){if(!$w->slug)$w->slug=Str::slug($w->name).'-'.Str::lower(Str::random(4));}); static::saving(function($w){$w->street=$w->street ?: $w->address;});}
 public function getRouteKeyName(): string{return 'slug';}
 public function vendor(){return $this->belongsTo(User::class,'user_id');}
 public function roomTypes(){return $this->hasMany(RoomType::class);}
 public function reviews(){return $this->hasMany(Review::class);}
 public function bookings(){return $this->hasMany(Booking::class);}
 public function chatMessages(){return $this->hasMany(ChatMessage::class);}
 public function transactions(){return $this->hasMany(Transaction::class);}
 public function scopeApproved($q){return $q->where('status','approved')->where(function($x){$x->whereNull('is_active')->orWhere('is_active',true);});}
 public function scopePending($q){return $q->where('status','pending');}
 public function getNamaAttribute(){return $this->name;} public function getAlamatAttribute(){return $this->address;} public function getDokumenKtpAttribute(){return $this->ktp_path;} public function getDokumenIzinAttribute(){return $this->izin_path;} public function getAlasanPenolakanAttribute(){return $this->rejection_note;} public function getLatAttribute(){return $this->latitude;} public function getLngAttribute(){return $this->longitude;}
 public function getKelengkapanAttribute(): array {$ktp=(bool)$this->ktp_path;$izin=(bool)$this->izin_path;$peta=(bool)$this->latitude && (bool)$this->longitude;return ['ktp'=>$ktp,'izin'=>$izin,'peta'=>$peta,'lengkap'=>$ktp&&$izin&&$peta];}
 public function getMinPriceAttribute(){return (int)$this->roomTypes->min('price');} public function getAvgRatingAttribute(){return round((float)$this->reviews->avg('rating'),1);}
 public static function url(?string $path): string { if(!$path) return 'https://placehold.co/800x500?text=WISMAPKU'; return Str::startsWith($path,['http://','https://','data:']) ? $path : asset('storage/'.$path); }
 public function getImageUrlAttribute(){return static::url($this->image);}
}
