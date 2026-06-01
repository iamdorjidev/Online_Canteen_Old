<?php

namespace App\models;

use Illuminate\Database\Eloquent\Model;

class Foodmenu extends Model
{
    protected $table = 'foodmenu';
    protected $fillable = ['name','catagory','price','photo'];
}
