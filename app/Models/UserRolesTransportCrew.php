<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRolesTransportCrew extends Model
{
    protected $table = 'b0486_crew';

    protected $fillable = ['crew_name', 'role_title', 'phone_no', 'station_name', 'badge_code', 'crew_note'];

    protected $casts = [];
}
