<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessOperationsCrew extends Model
{
    protected $table = 'b0923_crew';

    protected $fillable = ['crew_name', 'role_title', 'shift_name', 'hourly_rate', 'review_on', 'overtime_ok'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'review_on' => 'date', 'overtime_ok' => 'boolean'];
}
