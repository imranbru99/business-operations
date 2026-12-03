<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessOperationsDiary extends Model
{
    protected $table = 'b0923_diary';

    protected $fillable = ['entry_title', 'happened_on', 'owner_name', 'location_name', 'severity', 'witness_name'];

    protected $casts = ['happened_on' => 'date'];
}
