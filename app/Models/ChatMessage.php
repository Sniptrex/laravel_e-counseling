<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model;
class ChatMessage extends Model{ protected $table='pesan_obrolan'; protected $primaryKey='id_pesan'; public $incrementing=true; protected $keyType='int'; protected $guarded=[]; }
