<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Budget extends Model { protected $fillable=['unit_id','fiscal_year','category','ceiling','realization']; protected $casts=['ceiling'=>'decimal:2','realization'=>'decimal:2']; public function unit(){return $this->belongsTo(Unit::class);} public function getRemainingAttribute(){return (float)$this->ceiling-(float)$this->realization;} }
