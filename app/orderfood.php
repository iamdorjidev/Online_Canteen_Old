<?php

namespace App;
use App\Order;
use Illuminate\Database\Eloquent\Model;

class Orderfood extends Model
{
	protected $table = 'orderfoods';
    protected $fillable = ['user_id','order','enrollment','date','time','year','total','payment_type'];
   

}
