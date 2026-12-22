<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Rkas extends Model { protected $fillable=['unit_id','fiscal_year','title','total_amount','status','submitted_at','notes']; protected $casts=['total_amount'=>'decimal:2','submitted_at'=>'datetime']; public function unit(){return $this->belongsTo(Unit::class);} }
