<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRolesTransportDiary extends Model
{
    protected $table = 'b0486_diary';

    protected $fillable = ['entry_title', 'happened_on', 'entry_body', 'severity', 'cost_impact', 'diary_note'];

    protected $casts = ['happened_on' => 'date', 'cost_impact' => 'decimal:2'];
}
