<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model;
class KuesionerQuestion extends Model{ protected $table='data_kuesioner'; protected $primaryKey='id_kuesioner'; public $incrementing=false; protected $keyType='string'; protected $guarded=[]; }
