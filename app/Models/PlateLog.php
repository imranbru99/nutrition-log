<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlateLog extends Model
{
    protected $table = 'plate_logs';

    protected $fillable = ['meal', 'protein', 'plants', 'home_cooked', 'note'];

    protected $casts = ['plants' => 'boolean', 'home_cooked' => 'boolean'];
}
