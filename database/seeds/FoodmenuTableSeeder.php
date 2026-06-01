<?php

use Illuminate\Database\Seeder;

class FoodmenuTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $foodmenu = new \App\Foodmenu([
        	'name' =>'ama',
        	'category'=> 'breakfast',
        	'price'=>'20',
        	'photo'=>'1.jpg'
        ]);
        $foodmenu->save();

         $foodmenu = new \App\Foodmenu([
        	'name' =>'amad',
        	'category'=> 'lunch',
        	'price'=>'2045',
        	'photo'=>'2.jpg'
        ]);

        $foodmenu->save();
         $foodmenu = new \App\Foodmenu([
        	'name' =>'adga',
        	'category'=> 'dinner',
        	'price'=>'2022',
        	'photo'=>'3.jpg'
        ]);

        $foodmenu->save();
    }
}
