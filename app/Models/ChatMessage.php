<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ChatMessage extends Model {protected $guarded=[];public function wisma(){return $this->belongsTo(Wisma::class);}public function customer(){return $this->belongsTo(User::class,'customer_id');}}
