<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRolesTransportParty extends Model
{
    protected $table = 'b0486_party';

    protected $fillable = ['account_name', 'contact_name', 'credit_ok', 'due_on', 'window_end', 'sequence_no'];

    protected $casts = ['credit_ok' => 'boolean', 'due_on' => 'date', 'window_end' => 'datetime'];
}
