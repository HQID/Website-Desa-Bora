<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Statistic extends Model
{
    protected $fillable = [
        'group',
        'key',
        'label',
        'value',
        'sort_order',
    ];
}
