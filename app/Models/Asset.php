<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Asset extends Model { protected $fillable=['bima_asset_id','name','unit_id','purchase_price','quantity','purchase_date','condition','source_sync_at']; protected $casts=['purchase_price'=>'decimal:2','purchase_date'=>'date','source_sync_at'=>'datetime']; public function unit(){return $this->belongsTo(Unit::class);} }
