<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model;
class StatusProgress extends Model{ protected $table='status_progress'; protected $primaryKey='id_status'; public $incrementing=false; protected $keyType='string'; protected $guarded=[]; }
