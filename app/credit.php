<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Credit extends Model
{
    protected $table = 'credit';
    protected $fillable = ['name','enrollmentnumber','year','creditamount'];
}
