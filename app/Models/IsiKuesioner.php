<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model;
class IsiKuesioner extends Model{ protected $table='hasil_kuesioner'; protected $primaryKey='id_hasil_kuesioner'; public $incrementing=false; protected $keyType='string'; protected $guarded=[]; public function detail(){return $this->hasMany(DetailHasilKuesioner::class,'id_hasil_kuesioner','id_hasil_kuesioner');} }
