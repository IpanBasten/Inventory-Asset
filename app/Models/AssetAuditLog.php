<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssetAuditLog extends Model
{
    //
    protected $fillable = ['asset_code', 'asset_name', 'condition', 'auditor_name', 'period_name'];
}
