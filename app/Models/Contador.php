<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contador extends Model
{
    protected $table = 'table_contador';

    protected $fillable = ['name', 'email', 'phone'];
}
