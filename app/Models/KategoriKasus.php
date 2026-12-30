<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model;
class KategoriKasus extends Model{ protected $table='kategori_kasus'; protected $primaryKey='id_kategori'; public $incrementing=false; protected $keyType='string'; protected $guarded=[]; }
