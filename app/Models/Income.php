<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Income extends Model { protected $fillable=['date','category','description','amount','unit_id','source_reference','created_by']; protected $casts=['date'=>'date','amount'=>'decimal:2']; public function unit(){return $this->belongsTo(Unit::class);} }
