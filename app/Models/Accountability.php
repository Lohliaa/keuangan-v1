<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Accountability extends Model { protected $fillable=['unit_id','period_month','period_year','type','submitted_at','status','notes','submitted_by']; protected $casts=['submitted_at'=>'datetime']; public function unit(){return $this->belongsTo(Unit::class);} }
