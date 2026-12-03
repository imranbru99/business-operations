<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessOperationsParty extends Model
{
    protected $table = 'b0923_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'account_note', 'window_end', 'sequence_no'];

    protected $casts = ['window_end' => 'datetime'];
}
