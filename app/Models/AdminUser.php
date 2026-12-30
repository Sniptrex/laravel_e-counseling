<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model;
class AdminUser extends Model{ protected $table='admin'; protected $primaryKey='id_admin'; public $incrementing=false; protected $keyType='string'; protected $guarded=[]; }
