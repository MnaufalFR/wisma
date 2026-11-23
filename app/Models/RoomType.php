<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class RoomType extends Model {
 protected $guarded=[];
 public function wisma(){return $this->belongsTo(Wisma::class);} public function bookings(){return $this->hasMany(Booking::class);}
 public function available(string $in,string $out): int {$used=$this->bookings()->whereNotIn('status',['cancelled','expired'])->where('check_in','<',$out)->where('check_out','>',$in)->sum('rooms_count');return max(0,(int)$this->stock-(int)$used);}
}
