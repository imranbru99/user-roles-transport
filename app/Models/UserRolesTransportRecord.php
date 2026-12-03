<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRolesTransportRecord extends Model
{
    protected $table = 'b0486_record';

    protected $fillable = ['unit_code', 'plate_no', 'delivered', 'opened_on', 'window_start', 'condition_note'];

    protected $casts = ['delivered' => 'boolean', 'opened_on' => 'date', 'window_start' => 'datetime'];
}
