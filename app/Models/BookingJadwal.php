<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model;
class BookingJadwal extends Model{ protected $table='booking_jadwal'; protected $primaryKey='id_booking'; public $incrementing=false; protected $keyType='string'; protected $guarded=[]; protected $casts=['tgl_rencana_pertemuan'=>'datetime']; public function siswa(){return $this->belongsTo(Siswa::class,'id_siswa','id_siswa');} public function guru(){return $this->belongsTo(GuruBk::class,'id_guru','id_guru');} public function kuesioner(){return $this->belongsTo(IsiKuesioner::class,'id_hasil_kuesioner','id_hasil_kuesioner');} }
