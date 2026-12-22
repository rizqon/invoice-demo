<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $casts = ['items' => 'array', 'issued_at' => 'date'];
}
