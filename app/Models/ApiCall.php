<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApiCall extends Model
{
    protected $table = 'api_calls';

    protected $fillable = ['path', 'status_code', 'ms', 'at'];

    protected $casts = ['at' => 'datetime'];
}
