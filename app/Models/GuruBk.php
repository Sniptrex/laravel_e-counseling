<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model;
class GuruBk extends Model{ protected $table='guru_bk'; protected $primaryKey='id_guru'; public $incrementing=false; protected $keyType='string'; protected $guarded=[]; public function booking(){return $this->hasMany(BookingJadwal::class,'id_guru','id_guru');} public function chatRooms(){return $this->hasMany(ChatRoom::class,'id_guru','id_guru');} }
