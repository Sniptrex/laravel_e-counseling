<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model;
class Siswa extends Model{ protected $table='siswa'; protected $primaryKey='id_siswa'; public $incrementing=false; protected $keyType='string'; protected $guarded=[]; public function kuesioner(){return $this->hasMany(IsiKuesioner::class,'id_siswa','id_siswa');} public function booking(){return $this->hasMany(BookingJadwal::class,'id_siswa','id_siswa');} public function chatRooms(){return $this->hasMany(ChatRoom::class,'id_siswa','id_siswa');} }
