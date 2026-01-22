<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    //
   protected $fillable = [
    'asset_code', 
    'asset_name', 
    'category', 
    'location', 
    'status', 
    'condition', 
    'last_so_condition' // Tambahkan ini
];
}
