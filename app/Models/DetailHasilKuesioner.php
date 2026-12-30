<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class DetailHasilKuesioner extends Model{ protected $table='detail_hasil_kuesioner'; protected $primaryKey='id_detail'; public $timestamps=false; protected $guarded=[]; public function hasil(){return $this->belongsTo(IsiKuesioner::class,'id_hasil_kuesioner','id_hasil_kuesioner');} public function pertanyaan(){return $this->belongsTo(KuesionerQuestion::class,'id_kuesioner','id_kuesioner');} }
