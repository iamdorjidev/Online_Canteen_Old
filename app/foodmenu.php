<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class foodmenu extends Model
{
	protected $table = 'foodmenu';
    protected $fillable = ['name','category','price','photo'];
}
