<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRolesTransportCash extends Model
{
    protected $table = 'b0486_cash';

    protected $fillable = ['money_title', 'payer_name', 'due_on', 'receipt_sent', 'late_fee', 'approved_flag'];

    protected $casts = ['due_on' => 'date', 'receipt_sent' => 'boolean', 'late_fee' => 'decimal:2', 'approved_flag' => 'boolean'];
}
