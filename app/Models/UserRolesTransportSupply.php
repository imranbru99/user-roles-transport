<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRolesTransportSupply extends Model
{
    protected $table = 'b0486_supply';

    protected $fillable = ['supplier_name', 'item_name', 'lead_days', 'min_order', 'quality_ok', 'warehouse_name'];

    protected $casts = ['quality_ok' => 'boolean'];
}
