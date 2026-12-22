<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Unit extends Model { protected $fillable=['name','code','type','is_active']; protected $casts=['is_active'=>'boolean']; public function budgets(){return $this->hasMany(Budget::class);} }
