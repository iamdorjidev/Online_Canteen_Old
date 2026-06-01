<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PagesController extends Controller
{
    public function index(){
        return view('pages.index');
    }
    public function cart(){
        return view('pages.cart');
    }
     public function about(){
        return view('pages.about');
    }
     public function contact(){
        return view('pages.contact');
    }
     public function menu(){
        return view('pages.menu');
    }
    public function food(){
        return view('pages.food');
       
    }
}