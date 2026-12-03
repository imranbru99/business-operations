<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessOperationsCash extends Model
{
    protected $table = 'b0923_cash';

    protected $fillable = ['reference_code', 'chase_on', 'currency_code', 'late_fee', 'method_name', 'money_state'];

    protected $casts = ['chase_on' => 'date', 'late_fee' => 'decimal:2'];
}
