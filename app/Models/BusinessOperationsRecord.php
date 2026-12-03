<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessOperationsRecord extends Model
{
    protected $table = 'b0923_record';

    protected $fillable = ['job_title', 'booked_for', 'charge_amt', 'location_name', 'source_name', 'sequence_no'];

    protected $casts = ['booked_for' => 'datetime', 'charge_amt' => 'decimal:2'];
}
