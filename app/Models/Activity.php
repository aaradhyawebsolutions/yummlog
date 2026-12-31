<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = [
        'admin_id',
        'admin_name',
        'action',
        'module',
        'description',
    ];
}
